<?php
// FRONT CONTROLLER : le seul point d'entrée public de l'application.
require __DIR__ . '/../app/init.php';
$controllerName = texte($_GET,'controller') ?: 'produit';
$action = texte($_GET,'action') ?: 'index';
// Liste blanche explicite : impossible d'appeler une méthode interne via l'URL.
$routes = [
    'produit'=>['index','detail','recherche'],
    'panier'=>['index','ajouter','modifier','vider'],
    'commande'=>['index','save'],
    'admin'=>['index','login','logout','form','save','delete','commandes','commande','valider','notifier'],
    'client'=>['inscription','login','logout','commandes'],
    'categorie'=>['index','form','save','delete']
];
if (!isset($routes[$controllerName]) || !in_array($action,$routes[$controllerName],true)) { http_response_code(404); exit('Page introuvable.'); }
try {
    $classe = ucfirst($controllerName) . 'Controller';
    $controller = new $classe(); // Ex. new ProduitController()
    $controller->$action();      // Ex. $controller->index()
} catch (PDOException $e) {
    error_log($e->getMessage()); // Ne pas afficher les informations internes au client.
    http_response_code(500);
    if ($controllerName==='produit' && $action==='recherche') { header('Content-Type: application/json'); echo json_encode(['erreur'=>'Base inaccessible']); }
    else echo 'Erreur de base de données. Vérifiez MySQL, database.sql et app/Core/Config.php.';
}
