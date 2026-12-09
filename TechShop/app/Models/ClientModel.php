<?php
class ClientModel {
 public function inscrire(string $nom, string $email, string $password): int {
  $pdo=Database::getConnection();
  $pdo->prepare('INSERT INTO client(nom,email,mot_de_passe) VALUES (?,?,?)')->execute([$nom,strtolower($email),password_hash($password,PASSWORD_DEFAULT)]);
  return (int)$pdo->lastInsertId();
 }
 public function verifier(string $email, string $password) {
  $q=Database::getConnection()->prepare('SELECT * FROM client WHERE email=?');
  $q->execute([strtolower($email)]); $c=$q->fetch();
  return $c && password_verify($password,$c['mot_de_passe']) ? $c : false;
 }
}
