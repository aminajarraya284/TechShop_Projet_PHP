<h1>Mon panier</h1>
<?php if (!$lignes): ?>
<div class="panel">
<p>Votre panier est vide.</p>
<a class="button" href="index.php">Découvrir les produits</a>
</div>
<?php else: ?>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Produit</th>
<th>Prix unitaire</th>
<th>Quantité</th>
<th>Sous-total</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php foreach ($lignes as $p): ?>
<tr>
<td>
<?= e($p['designation']) ?>
<?php if (!$p['disponible']): ?><p class="error">Produit indisponible : retirez-le pour commander.</p><?php endif; ?>
<?php if ($p['quantite'] > $p['stock']): ?>
<p class="error">Stock disponible : <?= e($p['stock']) ?>
</p>
<?php endif; ?>
</td>
<td>
<?= prix($p['prix']) ?>
</td>
<td>
<form class="inline" method="post" action="index.php?controller=panier&action=modifier">
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<input type="hidden" name="id" value="<?= e($p['id']) ?>">
<input aria-label="Quantité" type="number" name="quantite" min="0" max="<?= e($p['stock']) ?>" value="<?= e($p['quantite']) ?>" required>
<button>OK</button>
</form>
</td>
<td>
<?= prix($p['sousTotal']) ?>
</td>
<td>
<form method="post" action="index.php?controller=panier&action=modifier">
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<input type="hidden" name="id" value="<?= e($p['id']) ?>">
<input type="hidden" name="quantite" value="0">
<button class="danger">Retirer</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<div class="panel">
<h2>Total : <?= prix($total) ?>
</h2>
<div class="inline">
<a class="button" href="index.php?controller=commande">Commander</a>
<form method="post" action="index.php?controller=panier&action=vider">
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<button class="secondary">Vider le panier</button>
</form>
</div>
</div>
<?php endif; ?>
