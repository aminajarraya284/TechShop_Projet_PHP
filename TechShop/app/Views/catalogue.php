<section class="hero">
<small>MINI BOUTIQUE INFORMATIQUE</small>
<h1>Tout pour votre bureau.</h1>
<p>Découvrez nos produits, choisissez vos articles et préparez votre commande.</p>
</section>
<h2>Nos produits</h2>
<!-- GET : les filtres apparaissent dans l'URL. Sans JS, le formulaire fonctionne aussi. -->
<form class="filters" method="get" action="index.php" id="filtres">
<input type="hidden" name="controller" value="produit">
<label>Rechercher<input name="q" id="q" placeholder="Souris, Canon..." value="<?= e($q) ?>">
</label>
<label>Catégorie<select name="cat" id="cat">
<option value="0">Toutes les catégories</option>
<?php foreach ($categories as $c): ?>
<option value="<?= e($c['id']) ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>>
<?= e($c['nom']) ?>
</option>
<?php endforeach; ?>
</select>
</label>
<label class="check"><input type="checkbox" id="promo" name="promo" value="1" <?= $promo ? 'checked' : '' ?>> En promotion</label>
<label class="check"><input type="checkbox" id="dispo" name="dispo" value="1" <?= $dispo ? 'checked' : '' ?>> Disponibles uniquement</label>
<button>Filtrer</button>
</form>
<p id="ajax-message" role="status">
</p>
<div id="produits" class="grid">
<?php foreach ($produits as $p): ?>
<article class="product">
<img class="product-photo" loading="lazy" src="<?= e($p['photo']) ?>" alt="<?= e($p['designation']) ?>">
<?php if ($p['promotion']): ?><span class="badge text-bg-warning mb-2">En promotion</span><?php endif; ?>
<span class="tag">
<?= e($p['categorie']) ?>
</span>
<h3>
<?= e($p['designation']) ?>
</h3>
<p>
<?= e($p['marque']) ?>
</p>
<strong class="price">
<?= prix($p['prix']) ?>
</strong>
<p>
<?= !$p['disponible'] ? 'Indisponible à la vente' : ($p['stock'] > 0 ? e($p['stock']) . ' en stock' : 'Rupture de stock') ?>
</p>
<a class="button" href="index.php?controller=produit&action=detail&id=<?= e($p['id']) ?>">Voir le produit</a>
</article>
<?php endforeach; ?>
<?php if (empty($produits)): ?>
<p>Aucun produit trouvé.</p>
<?php endif; ?>
</div>
<script src="assets/recherche.js">
</script>
