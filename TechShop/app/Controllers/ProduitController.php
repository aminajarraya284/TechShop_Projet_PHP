<?php
class ProduitController extends Controller {
    public function index(): void {
        $model = new ProduitModel();
        $q = texte($_GET,'q'); $cat = entier($_GET,'cat');
        $this->render('catalogue', ['titre'=>'Catalogue', 'produits'=>$model->findAll($q,$cat), 'categories'=>$model->categories(), 'q'=>$q, 'cat'=>$cat]);
    }
    public function detail(): void {
        $p = (new ProduitModel())->find(entier($_GET,'id'));
        if (!$p) { http_response_code(404); exit('Produit introuvable.'); }
        $this->render('detail', ['titre'=>'Détail produit','p'=>$p]);
    }
    public function recherche(): void {
        // AJAX : même modèle, mais la réponse est du JSON, pas une page HTML.
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode((new ProduitModel())->findAll(texte($_GET,'q'),entier($_GET,'cat')), JSON_UNESCAPED_UNICODE);
    }
}
