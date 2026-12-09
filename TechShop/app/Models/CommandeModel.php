<?php
class CommandeModel {
    private $pdo;
    public function __construct() { $this->pdo = Database::getConnection(); }
    public function creer(string $nom, string $email, array $lignes, int $clientId): int {
        if (!$lignes) throw new RuntimeException('Le panier est vide.');
        // Transaction : commande + lignes + stock réussissent ensemble, ou rien.
        $this->pdo->beginTransaction();
        try {
            $total = 0; $details = [];
            foreach ($lignes as $ligne) {
                // Verrouille le produit jusqu'à la fin de la transaction.
                $stmt = $this->pdo->prepare('SELECT * FROM produit WHERE id=? FOR UPDATE');
                $stmt->execute([$ligne['id']]); $p = $stmt->fetch();
                $qte = $ligne['quantite'];
                if (!$p || !$p['disponible'] || $qte < 1 || $p['stock'] < $qte) throw new RuntimeException('Stock insuffisant ou produit indisponible : vérifiez le panier.');
                $total += round($p['prix'] * $qte, 3);
                $details[] = [$p, $qte];
            }
            // La colonne total accepte neuf chiffres avant la virgule et trois décimales.
            $total = round($total, 3);
            if ($total > 999999999.999) throw new RuntimeException('Le total dépasse la limite de ' . prix(999999999.999) . ' par commande.');
            $this->pdo->prepare('INSERT INTO commande(nom,email,total,client_id) VALUES (?,?,?,?)')->execute([$nom,$email,$total,$clientId]);
            $id = (int)$this->pdo->lastInsertId();
            foreach ($details as $detail) {
                [$p,$qte] = $detail;
                // Copie le nom et le prix : l'historique reste juste après une modification.
                $this->pdo->prepare('INSERT INTO ligne_commande(commande_id,designation,prix,quantite) VALUES (?,?,?,?)')->execute([$id,$p['designation'],$p['prix'],$qte]);
                $this->pdo->prepare('UPDATE produit SET stock=stock-? WHERE id=?')->execute([$qte,$p['id']]);
            }
            $this->pdo->commit(); return $id;
        } catch (Throwable $e) { $this->pdo->rollBack(); throw $e; }
    }
    public function findAll(): array { return $this->pdo->query('SELECT * FROM commande ORDER BY id DESC')->fetchAll(); }
    public function pourClient(int $id): array { $q=$this->pdo->prepare('SELECT * FROM commande WHERE client_id=? ORDER BY id DESC'); $q->execute([$id]); return $q->fetchAll(); }
    public function detail(int $id) {
        $q=$this->pdo->prepare('SELECT * FROM commande WHERE id=?'); $q->execute([$id]); $c=$q->fetch();
        if (!$c) return false;
        $q=$this->pdo->prepare('SELECT * FROM ligne_commande WHERE commande_id=?'); $q->execute([$id]); $c['lignes']=$q->fetchAll();
        $q=$this->pdo->prepare('SELECT * FROM notification WHERE commande_id=?'); $q->execute([$id]); $c['notification']=$q->fetch(); return $c;
    }
    public function valider(int $id, string $date): void {
        $d=DateTimeImmutable::createFromFormat('!Y-m-d',$date);
        if (!$d || $d->format('Y-m-d')!==$date || $date<date('Y-m-d')) throw new RuntimeException('Indiquez une date de livraison valide, à partir d’aujourd’hui.');
        $this->pdo->beginTransaction();
        try {
            $q=$this->pdo->prepare('SELECT * FROM commande WHERE id=? FOR UPDATE'); $q->execute([$id]); $c=$q->fetch();
            if (!$c) throw new RuntimeException('Commande introuvable.');
            if ($c['statut']==='en_attente') {
                $this->pdo->prepare("UPDATE commande SET statut='validee',livraison_prevue=?,validee_at=NOW() WHERE id=?")->execute([$date,$id]);
                $contenu="Bonjour ".$c['nom'].",\n\nVotre commande n°".$id." est validée.\nLivraison prévue le ".$d->format('d/m/Y').".\nMontant : ".prix($c['total']).".\n\nMerci de votre confiance.\nTechShop";
                $this->pdo->prepare('INSERT INTO notification(commande_id,destinataire,sujet,contenu) VALUES (?,?,?,?)')->execute([$id,$c['email'],'Validation de votre commande TechShop n°'.$id,$contenu]);
            }
            $this->pdo->commit();
        } catch (Throwable $e) { $this->pdo->rollBack(); throw $e; }
    }
    public function notifier(int $id): string {
        $this->pdo->beginTransaction();
        try {
            // Le verrou interdit deux envois concurrents pour la même notification.
            $q=$this->pdo->prepare('SELECT * FROM notification WHERE commande_id=? FOR UPDATE'); $q->execute([$id]); $n=$q->fetch();
            if (!$n) throw new RuntimeException('Validez d’abord la commande.');
            if ($n['statut']==='envoye') { $this->pdo->commit(); return 'E-mail déjà transmis au serveur de messagerie.'; }
            try { $statut=Mailer::envoyer($n); }
            catch (Throwable $e) { error_log('Notification commande '.$id.': '.$e->getMessage()); $statut='erreur'; }
            $this->pdo->prepare("UPDATE notification SET statut=?,tentatives=tentatives+1,envoyee_at=CASE WHEN ?='envoye' THEN NOW() ELSE NULL END WHERE id=?")->execute([$statut,$statut,$n['id']]);
            $this->pdo->commit();
            return match($statut) {
                'envoye'=>'E-mail transmis au serveur de messagerie.',
                'local'=>'Mode local : e-mail consultable ci-dessous, sans envoi externe.',
                default=>'Échec de l’envoi. La commande reste validée ; configurez la messagerie puis réessayez.'
            };
        } catch (Throwable $e) { if ($this->pdo->inTransaction()) $this->pdo->rollBack(); throw $e; }
    }
}
