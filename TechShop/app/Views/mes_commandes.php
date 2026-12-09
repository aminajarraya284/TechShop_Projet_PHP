<small>MON COMPTE</small><h1>Bonjour <?= e($_SESSION['client']['nom']) ?></h1>
<h2>Mes commandes</h2>
<?php if (!$commandes): ?><div class="panel"><p>Vous n’avez pas encore passé de commande.</p><a class="button" href="index.php">Parcourir le catalogue</a></div><?php endif; ?>
<?php foreach ($commandes as $c): ?>
<article class="panel"><div class="d-flex justify-content-between flex-wrap gap-3"><h2>Commande n°<?= e($c['id']) ?></h2><span class="tag"><?= $c['statut']==='validee' ? 'Validée' : 'En attente de validation' ?></span></div>
<p>Passée le <?= e($c['created_at']) ?> · <?= prix($c['total']) ?></p>
<?php if ($c['livraison_prevue']): ?><p>Livraison prévue le <?= e($c['livraison_prevue']) ?>.</p><?php endif; ?>
</article><?php endforeach; ?>
