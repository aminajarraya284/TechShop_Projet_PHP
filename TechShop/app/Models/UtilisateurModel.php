<?php
class UtilisateurModel {
    public function verifier(string $login, string $motDePasse): bool {
        $stmt = Database::getConnection()->prepare('SELECT mot_de_passe FROM utilisateur WHERE login=?');
        $stmt->execute([$login]);
        $u = $stmt->fetch();
        // Le mot de passe n'est pas enregistré en clair dans MySQL.
        return $u && password_verify($motDePasse, $u['mot_de_passe']);
    }
}
