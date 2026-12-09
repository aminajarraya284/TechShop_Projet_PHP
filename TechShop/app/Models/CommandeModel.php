<?php
class CommandeModel {
    private $pdo;
    public function __construct() { $this->pdo = Database::getConnection(); }
    public function creer(string $nom, string $email, array $lignes): int {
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
                if (!$p || $qte < 1 || $p['stock'] < $qte) throw new RuntimeException('Stock insuffisant : vérifiez le panier.');
                $total += round($p['prix'] * $qte, 3);
                $details[] = [$p, $qte];
            }
            // La colonne total accepte neuf chiffres avant la virgule et trois décimales.
            $total = round($total, 3);
            if ($total > 999999999.999) throw new RuntimeException('Le total dépasse la limite de ' . prix(999999999.999) . ' par commande.');
            $this->pdo->prepare('INSERT INTO commande(nom,email,total) VALUES (?,?,?)')->execute([$nom,$email,$total]);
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
}
