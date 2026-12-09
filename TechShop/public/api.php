<?php
require __DIR__.'/../app/init.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
try {
 if ($_SERVER['REQUEST_METHOD']!=='GET') { header('Allow: GET'); http_response_code(405); echo json_encode(['erreur'=>'Méthode non autorisée']); exit; }
 $route=trim($_SERVER['PATH_INFO'] ?? '', '/');
 if ($route==='produits') $data=(new ProduitModel())->findAll(texte($_GET,'q'),entier($_GET,'cat'),entier($_GET,'promo')===1,entier($_GET,'dispo')===1);
 elseif (preg_match('~^produits/([1-9][0-9]*)$~D',$route,$m)) {
  $data=(new ProduitModel())->find((int)$m[1]);
  if (!$data) { http_response_code(404); $data=['erreur'=>'Produit introuvable']; }
 } elseif ($route==='categories') $data=(new CategorieModel())->toutes();
 else { http_response_code(404); $data=['erreur'=>'Ressource introuvable']; }
 echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
} catch (Throwable $e) { error_log($e->getMessage()); http_response_code(500); echo json_encode(['erreur'=>'Service temporairement indisponible']); }
