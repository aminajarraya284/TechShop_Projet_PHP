<?php
class CommandeController extends Controller {
    public function index(): void {
        $panier = new Panier(); $lignes = $panier->lignes();
        if (!$lignes) { flash('Ajoutez un produit avant de commander.'); redirect('controller=panier'); }
        // Le cookie contient seulement un prénom/nom facultatif, jamais un mot de passe.
        $this->render('commande',['titre'=>'Commander','total'=>$panier->total($lignes),'nom'=>texte($_COOKIE,'client_nom'),'email'=>'','erreur'=>'']);
    }
    public function save(): void {
        verifierPost(); $panier = new Panier(); $lignes = $panier->lignes();
        if (!$lignes) redirect('controller=panier');
        $nom = texte($_POST,'nom'); $email = texte($_POST,'email'); $erreur = '';
        // Le nom peut contenir jusqu'à 100 caractères, accents compris.
        if (!texteValide($nom,100) || strlen($email)>150 || !filter_var($email,FILTER_VALIDATE_EMAIL)) $erreur = 'Nom ou email invalide.';
        if ($erreur === '') {
            try {
                $id = (new CommandeModel())->creer($nom,$email,$lignes);
                if (isset($_POST['memoriser'])) setcookie('client_nom',$nom,['expires'=>time()+86400*30,'httponly'=>true,'samesite'=>'Lax']);
                else setcookie('client_nom','',['expires'=>time()-3600,'httponly'=>true,'samesite'=>'Lax']);
                $panier->vider(); flash('Commande n°' . $id . ' enregistrée avec succès !');
                redirect('controller=produit');
            } catch (PDOException $e) { error_log($e->getMessage()); $erreur = 'Impossible d’enregistrer la commande.'; }
            catch (RuntimeException $e) { $erreur = $e->getMessage(); }
        }
        $this->render('commande',['titre'=>'Commander','total'=>$panier->total($lignes),'nom'=>$nom,'email'=>$email,'erreur'=>$erreur]);
    }
}
