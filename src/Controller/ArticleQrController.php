<?php
declare(strict_types=1);
namespace App\Controller;
use App\Access\CatalogDirectory;
use App\Api\ApiProblem;
use App\Security\{AccessIdentity,Permission,StockUser};
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request,Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Csrf\{CsrfToken,CsrfTokenManagerInterface};
final class ArticleQrController extends AbstractController
{
    #[Route('/articles/etiquettes-qr',name:'catalog_qr_labels',priority:30,methods:['GET','POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('APP_CATALOG_EDIT')]
    public function labels(Request $request,CatalogDirectory $catalog,AccessIdentity $identity,CsrfTokenManagerInterface $csrf): Response
    {
        $actor=$this->getUser();if(!$actor instanceof StockUser) {throw $this->createAccessDeniedException();}
        $identity->requireRole($actor,Permission::CATALOG_EDIT);
        $selection=[];$labels=[];$error=null;$status=200;$copies='1';
        $filters=['page'=>1,'limit'=>100];if($request->query->getString('q')!=='') {$filters['q']=$request->query->getString('q');}
        $result=$catalog->listing($actor,'article',$filters);
        $initial=$request->query->getString('article_id');
        if($initial!=='') {try {$article=$catalog->get($actor,'article',$initial)['data'];}catch(ApiProblem $e) {throw new \Symfony\Component\HttpKernel\Exception\HttpException($e->status,$e->getMessage(),$e);}if($article['deleted_at']!==null) {throw $this->createNotFoundException();}$selection=[$article['id']];if(!in_array($article['id'],array_column($result['data'],'id'),true)) {$result['data'][]=$article;}}
        if($request->isMethod('POST')) {try {
            if(strlen($request->getContent())>65536||$request->files->count()) {throw new ApiProblem(422,'invalid_form','Sélection trop volumineuse.');}
            if(!$csrf->isTokenValid(new CsrfToken('article_labels',$request->request->getString('_csrf_token')))) {throw new ApiProblem(403,'invalid_csrf_token','Rechargez le formulaire avant de réessayer.');}
            $selection=$request->request->all('article_ids');$copies=$request->request->getString('copies');
            if(!preg_match('/^[1-9][0-9]{0,2}$/D',$copies)||$selection===[]||count($selection)>100||count(array_unique($selection,SORT_REGULAR))!==count($selection)||count($selection)*(int)$copies>300) {throw new ApiProblem(422,'invalid_labels','Choisissez des articles et un nombre d’exemplaires de 1 à 300, avec au plus 300 étiquettes par planche.');}
            foreach($selection as $id) {if(!is_string($id)) {throw new ApiProblem(422,'invalid_article','Article invalide.');}$article=$catalog->get($actor,'article',$id)['data'];if($article['deleted_at']!==null) {throw new ApiProblem(404,'article_deleted','Cet article a été supprimé.');}for($i=0;$i<(int)$copies;$i++) {$labels[]=$article;}}
        }catch(ApiProblem $e) {$labels=[];$error=$e->getMessage();$status=$e->status;}}
        return $this->render('catalog/labels.html.twig',['articles'=>$result['data'],'total'=>$result['meta']['total'],'selection'=>$selection,'copies'=>$copies,'labels'=>$labels,'error'=>$error,'query'=>$filters['q']??''],new Response(status:$status));
    }
}
