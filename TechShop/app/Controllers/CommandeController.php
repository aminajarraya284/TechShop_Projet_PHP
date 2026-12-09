<?php
class CommandeController extends Controller {
    public function index(): void {
        exigerClient();
        $panier = new Panier(); $lignes = $panier->lignes();
        if (!$lignes) { flash('Ajoutez un produit avant de commander.'); redirect('controller=panier'); }
        // Le cookie contient seulement un prénom/nom facultatif, jamais un mot de passe.
        $this->render('commande',['titre'=>'Commander','total'=>$panier->total($lignes),'nom'=>$_SESSION['client']['nom'],'email'=>$_SESSION['client']['email'],'erreur'=>'']);
    }
    public function save(): void {
        exigerClient(); verifierPost(); $panier = new Panier(); $lignes = $panier->lignes();
        if (!$lignes) redirect('controller=panier');
        $nom = texte($_POST,'nom'); $email = texte($_POST,'email'); $erreur = '';
        // Le nom peut contenir jusqu'à 100 caractères, accents compris.
        if (!texteValide($nom,100) || strlen($email)>150 || !filter_var($email,FILTER_VALIDATE_EMAIL)) $erreur = 'Nom ou email invalide.';
        if ($erreur === '') {
            try {
                $id = (new CommandeModel())->creer($nom,$email,$lignes,(int)$_SESSION['client']['id']);
                if (isset($_POST['memoriser'])) setcookie('client_nom',$nom,['expires'=>time()+86400*30,'httponly'=>true,'samesite'=>'Lax']);
                else setcookie('client_nom','',['expires'=>time()-3600,'httponly'=>true,'samesite'=>'Lax']);
                $panier->vider(); flash('Commande n°' . $id . ' enregistrée avec succès !');
                redirect('controller=client&action=commandes');
            } catch (PDOException $e) { error_log($e->getMessage()); $erreur = 'Impossible d’enregistrer la commande.'; }
            catch (RuntimeException $e) { $erreur = $e->getMessage(); }
        }
        $this->render('commande',['titre'=>'Commander','total'=>$panier->total($lignes),'nom'=>$nom,'email'=>$email,'erreur'=>$erreur]);
    }
}
