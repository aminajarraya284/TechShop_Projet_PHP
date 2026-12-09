<h1>Commandes reçues</h1>
<a href="index.php?controller=admin">← Gestion des produits</a>
<?php if (!$commandes): ?>
<p>Aucune commande pour le moment.</p>
<?php else: ?>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>N°</th>
<th>Client</th>
<th>Email</th>
<th>Total</th>
<th>Date</th>
<th>Suivi</th>
</tr>
</thead>
<tbody>
<?php foreach ($commandes as $c): ?>
<tr>
<td>
<?= e($c['id']) ?>
</td>
<td>
<?= e($c['nom']) ?>
</td>
<td>
<?= e($c['email']) ?>
</td>
<td>
<?= prix($c['total']) ?>
</td>
<td>
<?= e($c['created_at']) ?>
</td>
<td><span class="tag"><?= $c['statut']==='validee' ? 'Validée' : 'En attente' ?></span> <a href="index.php?controller=admin&action=commande&id=<?= e($c['id']) ?>">Consulter / valider</a></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
