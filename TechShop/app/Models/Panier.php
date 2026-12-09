<?php
// Panier : tableau associatif id produit => quantité, gardé dans $_SESSION.
class Panier {
    public function __construct() {
        if (!isset($_SESSION['panier'])) $_SESSION['panier'] = [];
    }
    public function quantite(int $id): int { return $_SESSION['panier'][$id] ?? 0; }
    public function modifier(int $id, int $qte): void {
        if ($qte <= 0) unset($_SESSION['panier'][$id]); // supprimer une case
        else $_SESSION['panier'][$id] = $qte;
    }
    public function ajouter(int $id, int $qte): void { $this->modifier($id, $this->quantite($id) + $qte); }
    public function vider(): void { $_SESSION['panier'] = []; }
    public function lignes(): array {
        $model = new ProduitModel(); $lignes = [];
        foreach ($_SESSION['panier'] as $id => $qte) {
            $p = $model->find($id);
            if (!$p) { $this->modifier($id, 0); continue; }
            // On crée un objet Produit et on appelle sa méthode métier.
            $objet = new Produit($p['id'], $p['designation'], $p['prix']);
            $p['quantite'] = $qte; $p['sousTotal'] = $objet->sousTotal($qte);
            $lignes[] = $p;
        }
        return $lignes;
    }
    public function total(array $lignes): float {
        $total = 0;
        foreach ($lignes as $ligne) $total += $ligne['sousTotal'];
        return round($total, 3);
    }
}
