<?php
class AdminController extends Controller {
    public function login(): void {
        $erreur = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifierPost();
            if ((new UtilisateurModel())->verifier(texte($_POST,'login'),texte($_POST,'password'))) {
                session_regenerate_id(true); $_SESSION['admin'] = true;
                redirect('controller=admin');
            }
            $erreur = 'Identifiants incorrects.';
        }
        $this->render('login',['titre'=>'Connexion admin','erreur'=>$erreur]);
    }
    public function logout(): void { verifierPost(); unset($_SESSION['admin']); session_regenerate_id(true); redirect('controller=produit'); }
    public function index(): void {
        exigerAdmin(); $this->render('admin',['titre'=>'Gestion des produits','produits'=>(new ProduitModel())->findAll()]);
    }
    public function form(): void {
        exigerAdmin(); $model = new ProduitModel(); $id = entier($_GET,'id');
        $p = $id > 0 ? $model->find($id) : ['id'=>0,'designation'=>'','marque'=>'','prix'=>'','stock'=>'','categorie_id'=>0];
        if (!$p) { http_response_code(404); exit('Produit introuvable.'); }
        $this->render('form',['titre'=>'Fiche produit','p'=>$p,'categories'=>$model->categories(),'erreur'=>'']);
    }
    public function save(): void {
        exigerAdmin(); verifierPost(); $model = new ProduitModel();
        $p = ['id'=>entier($_POST,'id'),'designation'=>texte($_POST,'designation'),'marque'=>texte($_POST,'marque'),
            'prix'=>texte($_POST,'prix'),'stock'=>texte($_POST,'stock'),'categorie_id'=>entier($_POST,'categorie_id')];
        $categories = $model->categories(); $ids = array_column($categories,'id');
        $stock = filter_var($p['stock'],FILTER_VALIDATE_INT);
        // Les contrôles HTML ne suffisent pas : on vérifie aussi côté serveur.
        $erreur = '';
        // Les limites de la désignation et de la marque s'expriment en caractères.
        if (!texteValide($p['designation'],100) || !texteValide($p['marque'],80) ||
            !preg_match('/^\d{1,7}(\.\d{1,3})?$/D',$p['prix']) || (float)$p['prix']<=0 || $stock===false || $stock<0 || $stock>100000 || !in_array($p['categorie_id'],array_map('intval',$ids),true)) $erreur='Vérifiez les champs du produit.';
        if ($p['id'] > 0 && !$model->find($p['id'])) $erreur='Produit introuvable.';
        if ($erreur === '') { $model->save($p); flash('Produit enregistré.'); redirect('controller=admin'); }
        $this->render('form',['titre'=>'Fiche produit','p'=>$p,'categories'=>$categories,'erreur'=>$erreur]);
    }
    public function delete(): void { exigerAdmin(); verifierPost(); (new ProduitModel())->delete(entier($_POST,'id')); flash('Produit supprimé.'); redirect('controller=admin'); }
    public function commandes(): void { exigerAdmin(); $this->render('commandes',['titre'=>'Commandes reçues','commandes'=>(new CommandeModel())->findAll()]); }
}
