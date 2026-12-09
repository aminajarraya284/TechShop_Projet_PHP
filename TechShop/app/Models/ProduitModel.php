<?php
// MODEL : ici uniquement les données et les requêtes, jamais de HTML.
class ProduitModel {
    private $pdo;
    public function __construct() { $this->pdo = Database::getConnection(); }
    public function findAll(string $q = '', int $categorie = 0, bool $promotion = false, bool $disponible = false): array {
        // Tableau de paramètres : la recherche n'est jamais concaténée au SQL.
        $sql = 'SELECT p.*, c.nom AS categorie FROM produit p JOIN categorie c ON p.categorie_id=c.id WHERE 1=1';
        $params = [];
        if ($q !== '') { $sql .= ' AND (p.designation LIKE ? OR p.marque LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
        if ($categorie > 0) { $sql .= ' AND p.categorie_id = ?'; $params[] = $categorie; }
        if ($promotion) $sql .= ' AND p.promotion=1';
        if ($disponible) $sql .= ' AND p.disponible=1 AND p.stock>0';
        $stmt = $this->pdo->prepare($sql . ' ORDER BY p.id');
        $stmt->execute($params);
        return $stmt->fetchAll(); // Tableau de tableaux associatifs.
    }
    public function categories(): array {
        // query() suffit ici : aucun paramètre utilisateur.
        return $this->pdo->query('SELECT * FROM categorie ORDER BY nom')->fetchAll();
    }
    public function find(int $id) {
        $stmt = $this->pdo->prepare('SELECT * FROM produit WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(); // Un tableau associatif ou false.
    }
    public function save(array $p): void {
        // CRUD : si id existe, UPDATE ; sinon INSERT.
        $params = [$p['designation'], $p['marque'], $p['prix'], $p['stock'], $p['categorie_id'], $p['reference'], $p['photo'], $p['description'], $p['disponible'], $p['promotion']];
        if ($p['id'] > 0) {
            $sql = 'UPDATE produit SET designation=?, marque=?, prix=?, stock=?, categorie_id=?, reference=?, photo=?, description=?, disponible=?, promotion=? WHERE id=?';
            $params[] = $p['id'];
        } else { $sql = 'INSERT INTO produit(designation,marque,prix,stock,categorie_id,reference,photo,description,disponible,promotion) VALUES (?,?,?,?,?,?,?,?,?,?)'; }
        $this->pdo->prepare($sql)->execute($params);
    }
    public function delete(int $id): void {
        $this->pdo->prepare('DELETE FROM produit WHERE id=?')->execute([$id]);
    }
}
