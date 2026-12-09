<?php
// session_start doit être appelé AVANT le HTML : le panier reste côté serveur.
// Le navigateur réserve le cookie aux échanges HTTP et limite son envoi depuis un autre site.
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
// Autoloading : PHP charge automatiquement une classe lors du premier new.
spl_autoload_register(function ($classe) {
    foreach (['Core', 'Models', 'Controllers'] as $dossier) {
        $fichier = __DIR__ . '/' . $dossier . '/' . $classe . '.php';
        if (is_file($fichier)) { require_once $fichier; return; }
    }
});
require_once __DIR__ . '/fonctions.php';
date_default_timezone_set(option('TECHSHOP_TIMEZONE','Africa/Tunis'));
// Token aléatoire utilisé pour vérifier l'origine des formulaires POST (CSRF).
if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
