<?php

declare(strict_types=1);

namespace App\Administration;

use App\Access\AccessDirectory;
use App\Api\ApiProblem;
use App\Api\IdempotencyKey;
use App\Api\OpenApiContract;
use App\Security\AccessIdentity;
use App\Security\Permission;
use App\Security\StockUser;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/** Store changes never delete assignments, quantities, movements or inventories. */
final class StoreAdministration
{
    public function __construct(private readonly Connection $db, private readonly AccessIdentity $identity,
        private readonly AccessDirectory $directory, private readonly OpenApiContract $contract,
        private readonly IdempotencyKey $keys, #[Autowire('%kernel.secret%')] private readonly string $secret) {}

    public function get(StockUser $actor, string $id): array
    {
        $this->identity->requireRole($actor, Permission::STORES_ADMIN);
        $result=$this->directory->store($actor,$id);
        if($this->db->fetchOne('SELECT deleted_at FROM stores WHERE id=?',[$id])!==null) {throw new ApiProblem(404,'store_deleted','Magasin supprimé.');}
        return $result;
    }

    public function create(StockUser $actor, \stdClass $body, string $key): array
    {
        $this->identity->requireRole($actor, Permission::STORES_ADMIN);
        $this->validate($body, 'StoreCreate');
        if (!preg_match('/^[A-Za-z0-9._:-]{8,160}$/D', $key)) { throw new ApiProblem(422, 'invalid_idempotency_key', 'Clé de création invalide.'); }
        $fingerprint = hash_hmac('sha256', $this->keys->fingerprint($actor->id, 'POST', '/api/v1/stores', $body), $this->secret);
        try {
            return $this->db->transactional(function () use ($actor, $body, $key, $fingerprint): array {
                $this->lockAndAuthorize($actor);
                $previous = $this->db->fetchAssociative('SELECT request_fingerprint, response FROM store_creation_requests WHERE actor_id = ? AND request_key = ?', [$actor->id, $key]);
                if ($previous) {
                    if (!hash_equals($previous['request_fingerprint'], $fingerprint)) { throw new ApiProblem(409, 'idempotency_conflict', 'Cette clé a déjà servi pour une autre création.'); }
                    return json_decode($previous['response'], true, flags: JSON_THROW_ON_ERROR);
                }
                $id = $this->db->fetchOne('INSERT INTO stores (code, name, description, address, active) VALUES (?, ?, ?, ?, ?) RETURNING id',
                    [trim($body->code), trim($body->name), $body->description ?? '', $this->address($body->address ?? null), $body->active ?? true],
                    [\Doctrine\DBAL\ParameterType::STRING, \Doctrine\DBAL\ParameterType::STRING, \Doctrine\DBAL\ParameterType::STRING, \Doctrine\DBAL\ParameterType::STRING, \Doctrine\DBAL\ParameterType::BOOLEAN]);
                if($body->reels_enabled??false) {$this->db->executeStatement('UPDATE stores SET reels_enabled=true WHERE id=?',[$id]);}
                if($body->ca_enabled??false) {$this->db->executeStatement('UPDATE stores SET ca_enabled=true WHERE id=?',[$id]);}
                $response = $this->directory->store($actor, $id);
                $this->audit($actor, $id, 'store.created', ['code', 'name', 'description', 'address', 'active']);
                $this->db->executeStatement('INSERT INTO store_creation_requests (actor_id, request_key, request_fingerprint, store_id, response) VALUES (?, ?, ?, ?, ?::jsonb)', [$actor->id, $key, $fingerprint, $id, json_encode($response, JSON_THROW_ON_ERROR)]);
                return $response;
            });
        } catch (UniqueConstraintViolationException) { throw new ApiProblem(409, 'store_code_already_used', 'Ce code de magasin est déjà utilisé, y compris par un magasin désactivé.'); }
    }

    public function update(StockUser $actor, string $id, \stdClass $body): array
    {
        $this->identity->requireRole($actor, Permission::STORES_ADMIN);
        $this->validate($body, 'StorePatch');
        try {
        return $this->db->transactional(function () use ($actor, $id, $body): array {
            $this->lockAndAuthorize($actor);
            $before = $this->get($actor, $id)['data'];
            // Shared lock order: users then stores. Future inventory transitions lock their store first.
            $this->db->fetchOne('SELECT id FROM stores WHERE id = ? FOR UPDATE', [$id]);
            $next = array_replace($before, get_object_vars($body));
            $next['code'] = trim($next['code']); $next['name'] = trim($next['name']); $next['address'] = $this->address($next['address']);
            if ($before['active'] && !$next['active'] && $this->db->fetchOne("SELECT 1 FROM inventories WHERE store_id = ? AND status IN ('in_progress', 'pending_validation') LIMIT 1", [$id])) {
                throw new ApiProblem(409, 'inventory_in_progress', 'Terminez ou annulez l’inventaire avant de désactiver ce magasin.');
            }
            if($before['active'] && !$next['active']) {$this->requireNoToolLoan($id);}
            $changed = [];
            foreach (get_object_vars($body) as $field => $value) { if ($before[$field] !== $next[$field]) { $changed[] = $field; } }
            if ($changed !== []) {
                if(in_array('reels_enabled',$changed,true)) {$this->db->executeStatement('UPDATE stores SET reels_enabled=? WHERE id=?',[$next['reels_enabled'],$id],[\Doctrine\DBAL\ParameterType::BOOLEAN,\Doctrine\DBAL\ParameterType::STRING]);}
                if(in_array('ca_enabled',$changed,true)) {$this->db->executeStatement('UPDATE stores SET ca_enabled=? WHERE id=?',[$next['ca_enabled'],$id],[\Doctrine\DBAL\ParameterType::BOOLEAN,\Doctrine\DBAL\ParameterType::STRING]);}
                $this->db->executeStatement('UPDATE stores SET code = ?, name = ?, description = ?, address = ?, active = ?, updated_at = clock_timestamp() WHERE id = ?',
                    [$next['code'], $next['name'], $next['description'], $next['address'], $next['active'], $id],
                    [\Doctrine\DBAL\ParameterType::STRING, \Doctrine\DBAL\ParameterType::STRING, \Doctrine\DBAL\ParameterType::STRING, \Doctrine\DBAL\ParameterType::STRING, \Doctrine\DBAL\ParameterType::BOOLEAN, \Doctrine\DBAL\ParameterType::STRING]);
                $action = in_array('active', $changed, true) ? ($next['active'] ? 'store.reactivated' : 'store.archived') : 'store.updated';
                $this->audit($actor, $id, $action, $changed);
            }
            return $this->directory->store($actor, $id);
        });
        } catch (UniqueConstraintViolationException) {throw new ApiProblem(409,'store_code_already_used','Ce code de magasin est déjà utilisé, y compris par un magasin désactivé.');}
    }

    public function delete(StockUser $actor,string $id): void
    {
        $this->db->transactional(function() use($actor,$id): void {
            $this->lockAndAuthorize($actor);
            $this->directory->store($actor,$id);
            $row=$this->db->fetchAssociative('SELECT * FROM stores WHERE id=? FOR UPDATE',[$id]);
            if($row['deleted_at']!==null) {return;}
            if($this->db->fetchOne('SELECT 1 FROM stock_levels WHERE store_id=? AND quantity<>0 LIMIT 1',[$id])) {throw new ApiProblem(409,'store_not_empty','Transférez ou sortez tout le stock avant de supprimer ce magasin.');}
            if($this->db->fetchOne("SELECT 1 FROM inventories WHERE store_id=? AND status NOT IN ('closed','cancelled') LIMIT 1",[$id])) {throw new ApiProblem(409,'inventory_in_progress','Terminez ou annulez l’inventaire avant de supprimer ce magasin.');}
            $this->requireNoToolLoan($id);
            $this->db->executeStatement('UPDATE stores SET active=false,deleted_at=clock_timestamp(),updated_at=clock_timestamp() WHERE id=?',[$id]);
            $this->db->executeStatement('UPDATE users SET favorite_store_id=NULL WHERE favorite_store_id=?',[$id]);
            $this->db->executeStatement('DELETE FROM user_stores WHERE store_id=?',[$id]);
            $this->audit($actor,$id,'store.deleted',['active','deleted_at']);
        });
    }

    private function requireNoToolLoan(string $id): void
    {
        if($this->db->fetchOne("SELECT to_regclass('tool_loans')") && $this->db->fetchOne('SELECT 1 FROM tool_loans WHERE store_id=? AND returned_at IS NULL',[$id])) {throw new ApiProblem(409,'store_tool_loans','Les outils empruntés doivent être rendus avant de fermer ce magasin.');}
    }
    private function lockAndAuthorize(StockUser $actor): void
    {
        // Same order as account administration; serializes replay keys and protects actor revocation.
        $this->db->executeStatement('LOCK TABLE users IN SHARE ROW EXCLUSIVE MODE');
        $this->identity->requireRole($actor, Permission::STORES_ADMIN);
        $this->db->executeStatement('LOCK TABLE stores IN SHARE ROW EXCLUSIVE MODE');
    }
    private function validate(\stdClass $body, string $schema): void
    {
        foreach (get_object_vars($body) as $value) {
            if (is_string($value) && (!preg_match('//u', $value) || str_contains($value, "\0"))) {
                throw new ApiProblem(422, 'invalid_text', 'Les champs texte doivent être en UTF-8 et sans caractère nul.');
            }
        }
        if (!$this->contract->valid($body, ['$ref' => '#/components/schemas/'.$schema])
            || (isset($body->code) && trim($body->code) === '') || (isset($body->name) && trim($body->name) === '')) {
            throw new ApiProblem(422, 'validation_failed', 'Vérifiez les champs obligatoires et les valeurs autorisées.');
        }
    }
    private function address(?string $address): ?string { return $address === null || trim($address) === '' ? null : trim($address); }
    private function audit(StockUser $actor, string $id, string $action, array $fields): void
    {
        $this->db->executeStatement("INSERT INTO audit_logs (actor_id, store_id, action, target_type, target_id, context) VALUES (?, ?, ?, 'store', ?, ?::jsonb)", [$actor->id, $id, $action, $id, json_encode(['fields' => $fields], JSON_THROW_ON_ERROR)]);
    }
}
