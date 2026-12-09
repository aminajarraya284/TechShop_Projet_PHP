<a href="index.php">← Retour au catalogue</a>
<section class="panel">
<small>FICHE PRODUIT</small>
<figure class="product-figure">
<img class="product-photo" src="<?= e($p['photo']) ?>" alt="<?= e($p['designation']) ?>">
<?php if (str_starts_with($p['photo'], 'assets/produits-demo/')): ?>
<figcaption class="small text-secondary mt-2">Visuel d’illustration</figcaption>
<?php endif; ?>
</figure>
<h1>
<?= e($p['designation']) ?>
</h1>
<p>Référence : <?= e($p['reference']) ?></p>
<?php if ($p['promotion']): ?><span class="badge text-bg-warning">En promotion</span><?php endif; ?>
<p><?= nl2br(e($p['description'])) ?></p>
<p>Marque : <?= e($p['marque']) ?>
</p>
<p class="price">
<?= prix($p['prix']) ?>
</p>
<p>Stock disponible : <?= e($p['stock']) ?>
</p>
<?php if ($p['stock'] > 0 && $p['disponible']): ?>
<!-- POST : on modifie la session. L'identifiant est envoyé par champ caché. -->
<form method="post" action="index.php?controller=panier&action=ajouter" class="stack">
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<input type="hidden" name="id" value="<?= e($p['id']) ?>">
<label>Quantité<input type="number" name="quantite" min="1" max="<?= e($p['stock']) ?>" value="1" required>
</label>
<button>Ajouter au panier</button>
</form>
<?php else: ?>
<p>Ce produit est indisponible.</p>
<?php endif; ?>
</section>
