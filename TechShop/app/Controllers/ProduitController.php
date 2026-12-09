<?php
class ProduitController extends Controller {
    public function index(): void {
        $model = new ProduitModel();
        $q = texte($_GET,'q'); $cat = entier($_GET,'cat');
        $promo=entier($_GET,'promo')===1; $dispo=entier($_GET,'dispo')===1;
        $this->render('catalogue', ['titre'=>'Catalogue', 'produits'=>$model->findAll($q,$cat,$promo,$dispo), 'categories'=>$model->categories(), 'q'=>$q, 'cat'=>$cat,'promo'=>$promo,'dispo'=>$dispo]);
    }
    public function detail(): void {
        $p = (new ProduitModel())->find(entier($_GET,'id'));
        if (!$p) { http_response_code(404); exit('Produit introuvable.'); }
        $this->render('detail', ['titre'=>'Détail produit','p'=>$p]);
    }
    public function recherche(): void {
        // AJAX : même modèle, mais la réponse est du JSON, pas une page HTML.
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode((new ProduitModel())->findAll(texte($_GET,'q'),entier($_GET,'cat'),entier($_GET,'promo')===1,entier($_GET,'dispo')===1), JSON_UNESCAPED_UNICODE);
    }
}
