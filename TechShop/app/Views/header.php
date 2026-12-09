<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>
<?= e($titre) ?> — TechShop</title>
<link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="top">
<nav>
<a class="logo" href="index.php">Tech<span>Shop</span>
</a>
<div class="links">
<a href="index.php">Catalogue</a>
<a href="index.php?controller=panier">Panier (<?= array_sum($_SESSION['panier'] ?? []) ?>)</a>
<?php if (client()): ?>
<a href="index.php?controller=client&action=commandes">Mon compte</a>
<form method="post" action="index.php?controller=client&action=logout"><input type="hidden" name="csrf" value="<?= csrf() ?>"><button class="secondary">Déconnexion client</button></form>
<?php else: ?>
<a href="index.php?controller=client&action=login">Connexion</a>
<a href="index.php?controller=client&action=inscription">Inscription</a>
<?php endif; ?>
<a href="index.php?controller=admin">Administration</a>
<?php if (admin()): ?><a href="index.php?controller=categorie">Catégories</a><?php endif; ?>
<?php if (admin()): ?>
<form method="post" action="index.php?controller=admin&action=logout">
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<button class="secondary">Déconnexion</button>
</form>
<?php endif; ?>
</div>
</nav>
</header>
<main>
<?php // Message flash : visible une seule fois, après une redirection. ?>
<?php if ($message !== ''): ?>
<p class="notice" role="status">
<?= e($message) ?>
</p>
<?php endif; ?>
