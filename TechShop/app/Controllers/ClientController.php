<?php
class ClientController extends Controller {
 public function inscription(): void {
  $nom=texte($_POST,'nom'); $email=texte($_POST,'email'); $erreur='';
  if ($_SERVER['REQUEST_METHOD']==='POST') {
   verifierPost(); $password=texte($_POST,'password');
   if (!texteValide($nom,100) || strlen($email)>150 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8 || strlen($password)>72 || $password!==texte($_POST,'confirmation')) $erreur='Vérifiez le nom, l’e-mail et les mots de passe identiques (8 à 72 octets).';
   else {
    try { $id=(new ClientModel())->inscrire($nom,$email,$password); $this->connecter(['id'=>$id,'nom'=>$nom,'email'=>strtolower($email)]); }
    catch (PDOException $e) { if ($e->getCode()!=='23000') throw $e; $erreur='Cette adresse e-mail est déjà utilisée.'; }
   }
  }
  $this->render('client_auth',compact('nom','email','erreur')+['titre'=>'Créer mon compte','inscription'=>true]);
 }
 public function login(): void {
  $email=texte($_POST,'email'); $erreur='';
  if ($_SERVER['REQUEST_METHOD']==='POST') {
   verifierPost(); $client=(new ClientModel())->verifier($email,texte($_POST,'password'));
   if ($client) $this->connecter($client);
   $erreur='Adresse e-mail ou mot de passe incorrect.';
  }
  $this->render('client_auth',['titre'=>'Connexion client','nom'=>'','email'=>$email,'erreur'=>$erreur,'inscription'=>false]);
 }
 private function connecter(array $c): void {
  session_regenerate_id(true);
  $_SESSION['client']=['id'=>(int)$c['id'],'nom'=>$c['nom'],'email'=>$c['email']];
  $route=($_SESSION['apres_connexion'] ?? '')==='commande' ? 'controller=commande' : 'controller=client&action=commandes';
  unset($_SESSION['apres_connexion']); redirect($route);
 }
 public function logout(): void { verifierPost(); unset($_SESSION['client']); session_regenerate_id(true); redirect('controller=produit'); }
 public function commandes(): void {
  exigerClient(); $this->render('mes_commandes',['titre'=>'Mes commandes','commandes'=>(new CommandeModel())->pourClient((int)$_SESSION['client']['id'])]);
 }
}
