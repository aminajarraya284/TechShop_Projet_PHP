<?php
class CategorieController extends Controller {
 public function index(): void { exigerAdmin(); $this->render('categories',['titre'=>'Catégories','categories'=>(new CategorieModel())->toutes()]); }
 public function form(): void {
  exigerAdmin(); $id=entier($_GET,'id');
  $c=$id>0 ? (new CategorieModel())->trouver($id) : ['id'=>0,'code'=>'','nom'=>'','description'=>''];
  if (!$c) { http_response_code(404); exit('Catégorie introuvable.'); }
  $this->render('categorie_form',['titre'=>'Fiche catégorie','c'=>$c,'erreur'=>'']);
 }
 public function save(): void {
  exigerAdmin(); verifierPost();
  $c=['id'=>entier($_POST,'id'),'code'=>texte($_POST,'code'),'nom'=>texte($_POST,'nom'),'description'=>texte($_POST,'description')]; $erreur='';
  if (!preg_match('/^[A-Za-z0-9_-]{1,30}$/D',$c['code']) || !texteValide($c['nom'],60) || ($c['description']!=='' && !texteValide($c['description'],1000))) $erreur='Vérifiez le code (lettres, chiffres, tirets), le nom et la description.';
  if ($c['id']>0 && !(new CategorieModel())->trouver($c['id'])) { http_response_code(404); exit('Catégorie introuvable.'); }
  if (!$erreur) {
   try { (new CategorieModel())->sauver($c); flash('Catégorie enregistrée.'); redirect('controller=categorie'); }
   catch (PDOException $e) { if ($e->getCode()!=='23000') throw $e; $erreur='Ce code ou ce nom existe déjà.'; }
  }
  $this->render('categorie_form',['titre'=>'Fiche catégorie','c'=>$c,'erreur'=>$erreur]);
 }
 public function delete(): void {
  exigerAdmin(); verifierPost();
  try { (new CategorieModel())->supprimer(entier($_POST,'id')); flash('Catégorie supprimée.'); }
  catch (PDOException $e) { if ($e->getCode()!=='23000') throw $e; flash('Cette catégorie contient des produits : déplacez-les avant de la supprimer.'); }
  redirect('controller=categorie');
 }
}
