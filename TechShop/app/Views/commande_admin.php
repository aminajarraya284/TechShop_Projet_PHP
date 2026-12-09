<a href="index.php?controller=admin&action=commandes">← Toutes les commandes</a><h1>Commande n°<?= e($c['id']) ?></h1>
<div class="row g-4"><section class="col-lg-7"><div class="panel mt-0"><span class="tag"><?= $c['statut']==='validee' ? 'Validée' : 'En attente' ?></span><h2><?= e($c['nom']) ?></h2><p><?= e($c['email']) ?> · <?= e($c['created_at']) ?></p>
<div class="table-wrap"><table class="table mb-0"><thead><tr><th>Produit</th><th>Prix</th><th>Qté</th><th>Montant</th></tr></thead><tbody>
<?php foreach ($c['lignes'] as $l): ?><tr><td><?= e($l['designation']) ?></td><td><?= prix($l['prix']) ?></td><td><?= e($l['quantite']) ?></td><td><?= prix($l['prix']*$l['quantite']) ?></td></tr><?php endforeach; ?>
</tbody></table></div><h2>Total : <?= prix($c['total']) ?></h2>
<?php if ($c['statut']==='en_attente'): ?><form class="stack" method="post" action="index.php?controller=admin&action=valider"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= e($c['id']) ?>"><label>Livraison prévue<input type="date" name="livraison_prevue" min="<?= date('Y-m-d') ?>" required></label><button>Valider et notifier le client</button></form>
<?php else: ?><p>Livraison prévue : <?= e($c['livraison_prevue']) ?></p><?php endif; ?></div></section>
<aside class="col-lg-5"><div class="panel mt-0"><h2>Notification au client</h2>
<?php $n=$c['notification']; if ($n): ?>
<p>État : <strong><?= e(['local'=>'Aperçu local — aucun envoi externe','envoye'=>'Transmis au serveur de messagerie','erreur'=>'Échec — réessai possible','en_attente'=>'En attente'][$n['statut']] ?? $n['statut']) ?></strong></p>
<p>Destinataire : <?= e($n['destinataire']) ?></p><p><?= e($n['sujet']) ?></p><pre class="mail-preview"><?= e($n['contenu']) ?></pre>
<?php if ($n['statut']!=='envoye'): ?><form method="post" action="index.php?controller=admin&action=notifier"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= e($c['id']) ?>"><button>Réessayer la notification</button></form><?php endif; ?>
<?php else: ?><p>La notification sera créée à la validation.</p><?php endif; ?></div></aside></div>
