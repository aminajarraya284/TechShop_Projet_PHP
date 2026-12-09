<h1>Valider ma commande</h1>
<section class="panel">
<h2>Total : <?= prix($total) ?>
</h2>
<p>Commande de démonstration, sans paiement en ligne.</p>
<?php if ($erreur): ?>
<p class="error">
<?= e($erreur) ?>
</p>
<?php endif; ?>
<form class="stack" method="post" action="index.php?controller=commande&action=save">
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<label>Nom complet<input name="nom" maxlength="100" value="<?= e($nom) ?>" required>
</label>
<label>Email<input type="email" name="email" maxlength="150" value="<?= e($email) ?>" required>
</label>
<label class="check">
<input type="checkbox" name="memoriser" value="1" <?= isset($_COOKIE['client_nom']) ? 'checked' : '' ?>> Mémoriser mon nom pendant 30 jours (cookie)</label>
<button>Confirmer la commande</button>
</form>
</section>
