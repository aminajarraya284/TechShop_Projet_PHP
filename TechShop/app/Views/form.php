<h1>
<?= $p['id'] ? 'Modifier un produit' : 'Ajouter un produit' ?>
</h1>
<div class="panel">
<?php if ($erreur): ?>
<p class="error">
<?= e($erreur) ?>
</p>
<?php endif; ?>
<!-- Même vue pour INSERT et UPDATE : la présence de id distingue les deux. -->
<form class="stack" method="post" enctype="multipart/form-data" action="index.php?controller=admin&action=save">
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<input type="hidden" name="id" value="<?= e($p['id']) ?>">
<label>Référence<input name="reference" maxlength="40" pattern="[A-Za-z0-9_-]+" value="<?= e($p['reference']) ?>" required></label>
<label>Désignation<input name="designation" maxlength="100" value="<?= e($p['designation']) ?>" required>
</label>
<label>Marque<input name="marque" maxlength="80" value="<?= e($p['marque']) ?>" required>
</label>
<label>Prix TTC (DT)<input type="number" name="prix" min="0.001" max="9999999.999" step="0.001" value="<?= e($p['prix']) ?>" required>
</label>
<label>Stock<input type="number" name="stock" min="0" max="100000" value="<?= e($p['stock']) ?>" required>
</label>
<label>Catégorie<select name="categorie_id" required>
<option value="">Choisir</option>
<?php foreach ($categories as $c): ?>
<option value="<?= e($c['id']) ?>" <?= $p['categorie_id'] == $c['id'] ? 'selected' : '' ?>>
<?= e($c['nom']) ?>
</option>
<?php endforeach; ?>
</select>
</label>
<label>Description<textarea name="description" maxlength="2000" rows="4"><?= e($p['description']) ?></textarea></label>
<img class="product-photo" src="<?= e($p['photo']) ?>" alt="Photo actuelle du produit">
<label>Photo (JPG, PNG, WebP, 2 Mo maximum)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
<label class="check"><input type="checkbox" name="disponible" value="1" <?= $p['disponible'] ? 'checked' : '' ?>> Disponible à la vente</label>
<label class="check"><input type="checkbox" name="promotion" value="1" <?= $p['promotion'] ? 'checked' : '' ?>> En promotion</label>
<button>Enregistrer</button>
<a href="index.php?controller=admin">Annuler</a>
</form>
</div>
