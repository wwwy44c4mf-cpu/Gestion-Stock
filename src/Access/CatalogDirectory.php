<?php

declare(strict_types=1);

namespace App\Access;

use App\Api\ApiProblem;
use App\Api\Pagination;
use App\Security\AccessIdentity;
use App\Security\Permission;
use App\Security\StockUser;
use Doctrine\DBAL\Connection;

/** Descriptive catalogue; manager scope is the union of assigned active store/article pairs. */
final class CatalogDirectory
{
    public function __construct(private readonly Connection $db, private readonly AccessIdentity $identity,private readonly \App\Security\AccessPolicy $policy) {}
    public function listing(StockUser $actor, string $kind, array $filters = []): array
    {
        $this->identity->requireRole($actor, Permission::CATALOG_READ); $table = $this->table($kind);
        $where = [$kind === 'article' ? 'r.deleted_at IS NULL' : 'TRUE']; $parameters = [];
        if($kind==='article') {$scope=$this->managerScope($actor,'r.id');$where[]=$scope->condition;$parameters=$scope->parameters;}
        if($kind==='article'&&isset($filters['store_id'])) {
            $this->policy->assert($actor,Permission::STOCK_READ,\App\Security\AccessTarget::store($filters['store_id']));
            $where[]=StoreArticles::condition('r.id','?');array_push($parameters,$filters['store_id'],$filters['store_id'],$filters['store_id'],$filters['store_id']);
        }
        if (isset($filters['status'])) {
            if (!in_array($filters['status'], ['active','inactive'], true)) { $this->invalid(); }
            $where[] = $filters['status'] === 'active' ? 'r.active' : 'NOT r.active';
        }
        if ($kind === 'article' && isset($filters['category_id'])) {
            $this->uuid($filters['category_id']); $where[] = 'r.category_id = ?'; $parameters[] = $filters['category_id'];
        }
        if ($kind === 'article' && isset($filters['q'])) {
            $q = trim($filters['q']); if ($q === '' || mb_strlen($q) > 160 || str_contains($q, "\0") || !preg_match('//u', $q)) { $this->invalid(); }
            $where[] = '(strpos(lower(r.sku),lower(?)) > 0 OR strpos(lower(r.name),lower(?)) > 0)'; $parameters[] = $q; $parameters[] = $q;
        }
        $sorts = $kind === 'article' ? ['sku','name','created_at','category','status'] : ['name']; $sort = $filters['sort'] ?? $sorts[0]; $order = $filters['order'] ?? 'asc';
        if (!in_array($sort, $sorts, true) || !in_array($order, ['asc','desc'], true)) { $this->invalid(); }
        $sortExpression = match ($sort) { 'category' => '(SELECT c.name FROM categories c WHERE c.id = r.category_id)', 'status' => 'r.active', default => 'r.'.$sort };
        $pagination = new Pagination($filters['page'] ?? 1, $filters['limit'] ?? 25); $condition = implode(' AND ', $where);
        $total = (int) $this->db->fetchOne('SELECT count(*) FROM '.$table.' r WHERE '.$condition, $parameters);
        $rows = $this->db->fetchAllAssociative('SELECT r.* FROM '.$table.' r WHERE '.$condition.' ORDER BY '.$sortExpression.' '.strtoupper($order).', r.id LIMIT '.$pagination->limit.' OFFSET '.$pagination->offset(), $parameters);
        return $pagination->response(array_map(fn(array $row) => $this->resource($kind, $row), $rows), $total);
    }
    public function get(StockUser $actor, string $kind, string $id,bool $scopeManager=true): array
    {
        $this->identity->requireRole($actor, Permission::CATALOG_READ); $this->uuid($id);
        $row = $this->db->fetchAssociative('SELECT * FROM '.$this->table($kind).' WHERE id = ?', [$id]);
        if ($row && $kind==='article' && $scopeManager) {$this->assertArticleScope($actor,$id);}
        if (!$row) { throw new ApiProblem(404, 'catalog_resource_not_found', 'Ressource du catalogue introuvable.'); }
        return ['data' => $this->resource($kind, $row)];
    }
    public function resolveCode(StockUser $actor, string $code): array
    {
        $this->identity->requireRole($actor, Permission::CATALOG_READ);
        $code = ArticleCodes::one($code);
        if(str_starts_with($code,'gstock:article:')) {
            $id=substr($code,15);$this->uuid($id);
            if(!$this->db->fetchOne('SELECT 1 FROM articles WHERE id=? AND deleted_at IS NULL',[$id])) {throw new ApiProblem(404,'unknown_scan_code','Cet article a été supprimé ou ce QR code est inconnu.');}
            return $this->get($actor,'article',$id);
        }
        $id = $this->db->fetchOne('SELECT article_id FROM article_scan_codes WHERE code = ?', [$code]);
        if (!$id) { throw new ApiProblem(404, 'unknown_scan_code', 'Code inconnu. Sélectionnez l’article manuellement, puis faites associer ce code au catalogue.'); }
        return $this->get($actor, 'article', $id);
    }
    public function categoryOptions(StockUser $actor): array
    {
        $this->identity->requireRole($actor, Permission::CATALOG_READ);
        return $this->db->fetchAllAssociative('SELECT id,name,parent_id,active FROM categories ORDER BY name,id');
    }
    /** Descriptive global options only; the engine rechecks active status on submission. */
    public function activeArticleOptions(StockUser $actor): array
    {
        $this->identity->requireRole($actor, Permission::CATALOG_READ);
        $scope=$this->managerScope($actor,'a.id');return $this->db->fetchAllAssociative('SELECT a.id,a.sku,a.name FROM articles a WHERE a.active AND a.deleted_at IS NULL AND ('.$scope->condition.') ORDER BY a.sku,a.id',$scope->parameters);
    }
    /** Adjustments may rectify the remaining balance of an archived article. */
    public function articleOptions(StockUser $actor): array
    {
        $this->identity->requireRole($actor, Permission::ADJUSTMENT_CREATE);
        $scope=$this->managerScope($actor,'a.id');return $this->db->fetchAllAssociative('SELECT a.id,a.sku,a.name,a.active FROM articles a WHERE a.deleted_at IS NULL AND ('.$scope->condition.') ORDER BY a.sku,a.id',$scope->parameters);
    }
    public function managerScope(StockUser $actor,string $article): \App\Security\SqlScope
    {
        if($actor->role!=='MANAGER') {return new \App\Security\SqlScope('TRUE',[]);}
        $scope=$this->policy->storeScope($actor);
        return new \App\Security\SqlScope('EXISTS(SELECT 1 FROM stores s WHERE s.deleted_at IS NULL AND ('.$scope->condition.') AND '.StoreArticles::condition($article,'s.id').')',$scope->parameters);
    }
    public function assertArticleScope(StockUser $actor,string $id): void
    {
        $scope=$this->managerScope($actor,'a.id');
        if(!$this->db->fetchOne('SELECT 1 FROM articles a WHERE a.id=? AND ('.$scope->condition.')',[$id,...$scope->parameters])) {throw new ApiProblem(404,'article_not_found','Article introuvable dans vos magasins autorisés.');}
    }
    private function table(string $kind): string { return match ($kind) { 'article' => 'articles', 'category' => 'categories', default => throw new \InvalidArgumentException('Invalid catalogue kind.') }; }
    private function resource(string $kind, array $row): array
    {
        if ($kind === 'category') { return ['id'=>$row['id'],'name'=>$row['name'],'parent_id'=>$row['parent_id'],'active'=>(bool)$row['active']]; }
        return ['scan_codes'=>json_decode($row['scan_codes'] ?? '[]',true,flags:JSON_THROW_ON_ERROR),'id'=>$row['id'],'sku'=>$row['sku'],'name'=>$row['name'],'description'=>$row['description'],'category_id'=>$row['category_id'],'unit_code'=>$row['unit_code'],'active'=>(bool)$row['active'],'deleted_at'=>$row['deleted_at'] === null ? null : (new \DateTimeImmutable($row['deleted_at']))->format(DATE_RFC3339),'version'=>(int)$row['version'],'created_at'=>(new \DateTimeImmutable($row['created_at']))->format(DATE_RFC3339)];
    }
    private function uuid(string $id): void { if (!preg_match('/^[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}$/iD', $id)) { throw new ApiProblem(404, 'catalog_resource_not_found', 'Ressource du catalogue introuvable.'); } }
    private function invalid(): never { throw new ApiProblem(422, 'invalid_query', 'Paramètre de recherche invalide.'); }
}
