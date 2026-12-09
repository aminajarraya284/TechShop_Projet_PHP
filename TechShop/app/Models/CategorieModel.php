<?php
class CategorieModel {
 public function toutes(): array { return Database::getConnection()->query('SELECT * FROM categorie ORDER BY nom')->fetchAll(); }
 public function trouver(int $id) { $q=Database::getConnection()->prepare('SELECT * FROM categorie WHERE id=?'); $q->execute([$id]); return $q->fetch(); }
 public function sauver(array $c): void {
  $params=[$c['code'],$c['nom'],$c['description']];
  if ($c['id']>0) { $sql='UPDATE categorie SET code=?,nom=?,description=? WHERE id=?'; $params[]=$c['id']; }
  else $sql='INSERT INTO categorie(code,nom,description) VALUES (?,?,?)';
  Database::getConnection()->prepare($sql)->execute($params);
 }
 public function supprimer(int $id): void { Database::getConnection()->prepare('DELETE FROM categorie WHERE id=?')->execute([$id]); }
}
