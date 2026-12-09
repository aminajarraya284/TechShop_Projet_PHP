<h1><?= $c['id'] ? 'Modifier la catégorie' : 'Nouvelle catégorie' ?></h1><div class="panel">
<?php if ($erreur): ?><p class="error" role="alert"><?= e($erreur) ?></p><?php endif; ?>
<form class="stack" method="post" action="index.php?controller=categorie&action=save">
<input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= e($c['id']) ?>">
<label>Code<input name="code" maxlength="30" pattern="[A-Za-z0-9_-]+" value="<?= e($c['code']) ?>" required></label>
<label>Nom<input name="nom" maxlength="60" value="<?= e($c['nom']) ?>" required></label>
<label>Description<textarea name="description" maxlength="1000" rows="4"><?= e($c['description']) ?></textarea></label>
<button>Enregistrer</button><a href="index.php?controller=categorie">Annuler</a></form></div>
