<h1>Connexion administrateur</h1>
<section class="panel narrow">
<p>Compte de démonstration local : <code>admin</code> / <code>admin123</code>
</p>
<?php if ($erreur): ?>
<p class="error">
<?= e($erreur) ?>
</p>
<?php endif; ?>
<form class="stack" method="post" action="index.php?controller=admin&action=login">
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<label>Identifiant<input name="login" required autocomplete="username">
</label>
<label>Mot de passe<input name="password" type="password" required autocomplete="current-password">
</label>
<button>Se connecter</button>
</form>
</section>
