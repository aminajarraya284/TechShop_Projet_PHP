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
        $p = $id > 0 ? $model->find($id) : ['id'=>0,'designation'=>'','marque'=>'','prix'=>'','stock'=>'','categorie_id'=>0,'reference'=>'','photo'=>'assets/produit.svg','description'=>'','disponible'=>1,'promotion'=>0];
        if (!$p) { http_response_code(404); exit('Produit introuvable.'); }
        $this->render('form',['titre'=>'Fiche produit','p'=>$p,'categories'=>$model->categories(),'erreur'=>'']);
    }
    public function save(): void {
        exigerAdmin(); verifierPost(); $model = new ProduitModel();
        $p = ['id'=>entier($_POST,'id'),'designation'=>texte($_POST,'designation'),'marque'=>texte($_POST,'marque'),
            'prix'=>texte($_POST,'prix'),'stock'=>texte($_POST,'stock'),'categorie_id'=>entier($_POST,'categorie_id'),
            'reference'=>texte($_POST,'reference'),'description'=>texte($_POST,'description'),
            'disponible'=>isset($_POST['disponible']) ? 1 : 0,'promotion'=>isset($_POST['promotion']) ? 1 : 0];
        $existant=$p['id']>0 ? $model->find($p['id']) : false;
        $p['photo']=$existant['photo'] ?? 'assets/produit.svg';
        $categories = $model->categories(); $ids = array_column($categories,'id');
        $stock = filter_var($p['stock'],FILTER_VALIDATE_INT);
        // Les contrôles HTML ne suffisent pas : on vérifie aussi côté serveur.
        $erreur = '';
        // Les limites de la désignation et de la marque s'expriment en caractères.
        if (!texteValide($p['designation'],100) || !texteValide($p['marque'],80) ||
            !preg_match('/^\d{1,7}(\.\d{1,3})?$/D',$p['prix']) || (float)$p['prix']<=0 || $stock===false || $stock<0 || $stock>100000 || !in_array($p['categorie_id'],array_map('intval',$ids),true)) $erreur='Vérifiez les champs du produit.';
        if ($p['id'] > 0 && !$model->find($p['id'])) $erreur='Produit introuvable.';
        if (!preg_match('/^[A-Za-z0-9_-]{1,40}$/D',$p['reference']) || ($p['description']!=='' && !texteValide($p['description'],2000))) $erreur='Référence ou description invalide.';
        if ($erreur === '') {
            $nouvellePhoto=$p['photo'];
            try {
                $nouvellePhoto=Photo::recevoir($p['photo']); $p['photo']=$nouvellePhoto; $model->save($p);
                if ($existant && $existant['photo']!==$nouvellePhoto) Photo::supprimer($existant['photo']);
                flash('Produit enregistré.'); redirect('controller=admin');
            }
            catch (PDOException $e) {
                if ($nouvellePhoto!==($existant['photo'] ?? 'assets/produit.svg')) { Photo::supprimer($nouvellePhoto); $p['photo']=$existant['photo'] ?? 'assets/produit.svg'; }
                if ($e->getCode()!=='23000') throw $e; $erreur='Cette référence existe déjà.';
            }
            catch (RuntimeException $e) { $erreur=$e->getMessage(); }
        }
        $this->render('form',['titre'=>'Fiche produit','p'=>$p,'categories'=>$categories,'erreur'=>$erreur]);
    }
    public function delete(): void {
        exigerAdmin(); verifierPost(); $model=new ProduitModel(); $p=$model->find(entier($_POST,'id'));
        if ($p) { $model->delete((int)$p['id']); Photo::supprimer($p['photo']); }
        flash('Produit supprimé.'); redirect('controller=admin');
    }
    public function commandes(): void { exigerAdmin(); $this->render('commandes',['titre'=>'Commandes reçues','commandes'=>(new CommandeModel())->findAll()]); }
    public function commande(): void {
        exigerAdmin(); $model=new CommandeModel(); $c=$model->detail(entier($_GET,'id'));
        if (!$c) { http_response_code(404); exit('Commande introuvable.'); }
        $this->render('commande_admin',['titre'=>'Suivi de commande','c'=>$c]);
    }
    public function valider(): void {
        exigerAdmin(); verifierPost(); $id=entier($_POST,'id');
        try { (new CommandeModel())->valider($id,texte($_POST,'livraison_prevue')); flash('Commande validée. '.(new CommandeModel())->notifier($id)); }
        catch (PDOException $e) { throw $e; }
        catch (RuntimeException $e) { flash($e->getMessage()); }
        redirect('controller=admin&action=commande&id='.$id);
    }
    public function notifier(): void {
        exigerAdmin(); verifierPost(); $id=entier($_POST,'id');
        try { flash((new CommandeModel())->notifier($id)); }
        catch (PDOException $e) { throw $e; }
        catch (RuntimeException $e) { flash($e->getMessage()); }
        redirect('controller=admin&action=commande&id='.$id);
    }
}
