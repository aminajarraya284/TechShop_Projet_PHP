<h1>Administration</h1>
<p>Créer, consulter, modifier et supprimer les produits (CRUD).</p>
<div class="inline">
<a class="button" href="index.php?controller=admin&action=form">+ Ajouter un produit</a>
<a class="button secondary" href="index.php?controller=admin&action=commandes">Voir les commandes</a>
<a class="button secondary" href="index.php?controller=categorie">Gérer les catégories</a>
</div>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Référence</th>
<th>Désignation</th>
<th>Marque</th>
<th>Prix</th>
<th>Stock</th>
<th>Catégorie</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($produits as $p): ?>
<tr>
<td>
<?= e($p['reference']) ?>
</td>
<td>
<?= e($p['designation']) ?>
<br><small><?= $p['disponible'] ? 'Disponible' : 'Indisponible' ?><?= $p['promotion'] ? ' · Promotion' : '' ?></small>
</td>
<td>
<?= e($p['marque']) ?>
</td>
<td>
<?= prix($p['prix']) ?>
</td>
<td>
<?= e($p['stock']) ?>
</td>
<td>
<?= e($p['categorie']) ?>
</td>
<td>
<div class="inline">
<a href="index.php?controller=admin&action=form&id=<?= e($p['id']) ?>">Modifier</a>
<form method="post" action="index.php?controller=admin&action=delete" onsubmit="return confirm('Supprimer ce produit ?')">
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<input type="hidden" name="id" value="<?= e($p['id']) ?>">
<button class="danger">Supprimer</button>
</form>
</div>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
