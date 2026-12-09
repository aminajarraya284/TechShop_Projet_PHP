<?php
// Haka n7amyou l'affichage : le texte utilisateur ne devient pas du HTML (XSS).
function e($valeur): string { return htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8'); }
function prix($valeur): string { return number_format((float)$valeur, 3, ',', ' ') . ' DT'; }
// Lire uniquement une chaîne (un tableau envoyé à la place est refusé).
function texte(array $source, string $cle): string {
    return isset($source[$cle]) && is_string($source[$cle]) ? trim($source[$cle]) : '';
}
// Le mode UTF-8 compte chaque caractère accentué une seule fois, comme MySQL.
function texteValide(string $valeur, int $maximum): bool {
    return preg_match('/\A.{1,' . $maximum . '}\z/us', $valeur) === 1;
}
function entier(array $source, string $cle): int {
    $n = filter_var($source[$cle] ?? null, FILTER_VALIDATE_INT);
    return $n === false ? 0 : $n;
}
function redirect(string $route): void { header('Location: index.php?' . $route); exit; }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function csrf(): string { return e($_SESSION['csrf']); }
function verifierPost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Méthode POST obligatoire.'); }
    if (!hash_equals($_SESSION['csrf'], texte($_POST, 'csrf'))) { http_response_code(403); exit('Formulaire invalide.'); }
}
function admin(): bool { return !empty($_SESSION['admin']); }
function exigerAdmin(): void { if (!admin()) redirect('controller=admin&action=login'); }
function client(): bool { return !empty($_SESSION['client']['id']); }
function exigerClient(): void { if (!client()) { $_SESSION['apres_connexion']='commande'; flash('Connectez-vous ou créez un compte pour continuer.'); redirect('controller=client&action=login'); } }
function option(string $nom, $defaut='') {
    static $config;
    if ($config===null) { $fichier=__DIR__.'/../config.local.php'; $config=is_file($fichier) ? require $fichier : []; }
    $valeur=getenv($nom); return $valeur===false ? ($config[$nom] ?? $defaut) : $valeur;
}
