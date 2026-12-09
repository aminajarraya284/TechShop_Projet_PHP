<?php
// Une entité représente un produit : attributs privés + constructeur + getters.
class Produit {
    private $id;
    private $designation;
    private $prix;
    public function __construct(int $id, string $designation, float $prix) {
        $this->id = $id; $this->designation = $designation; $this->prix = $prix;
    }
    public function getId(): int { return $this->id; }
    public function getDesignation(): string { return $this->designation; }
    public function getPrix(): float { return $this->prix; }
    // Le prix en base est TTC : pas besoin de recalculer la TVA.
    public function sousTotal(int $quantite): float { return round($this->prix * $quantite, 3); }
}
