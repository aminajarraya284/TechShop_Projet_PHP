<div class="panel narrow mx-auto">
<small>ESPACE CLIENT</small><h1><?= e($titre) ?></h1>
<?php if ($erreur): ?><p class="error" role="alert"><?= e($erreur) ?></p><?php endif; ?>
<form class="stack" method="post">
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<?php if ($inscription): ?><label>Nom complet<input name="nom" maxlength="100" autocomplete="name" value="<?= e($nom) ?>" required></label><?php endif; ?>
<label>Adresse e-mail<input type="email" name="email" maxlength="150" autocomplete="email" value="<?= e($email) ?>" required></label>
<label>Mot de passe<input type="password" name="password" minlength="8" maxlength="72" autocomplete="<?= $inscription ? 'new-password' : 'current-password' ?>" required></label>
<?php if ($inscription): ?><label>Confirmer le mot de passe<input type="password" name="confirmation" minlength="8" maxlength="72" autocomplete="new-password" required></label><?php endif; ?>
<button><?= $inscription ? 'Créer mon compte' : 'Me connecter' ?></button>
</form>
<p class="mt-3"><a href="index.php?controller=client&action=<?= $inscription ? 'login' : 'inscription' ?>"><?= $inscription ? 'Déjà client ? Me connecter' : 'Nouveau client ? Créer un compte' ?></a></p>
</div>
