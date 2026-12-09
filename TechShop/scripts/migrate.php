<?php
// Migration additive : aucune table ni commande existante n'est supprimée.
require_once __DIR__ . '/../app/init.php';
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
$pdo = Database::getConnection();
$pdo->exec("CREATE TABLE IF NOT EXISTS client (
 id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE, mot_de_passe VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
$colonnes = [
 'categorie'=>['code'=>"VARCHAR(30) NULL", 'description'=>"VARCHAR(1000) NOT NULL DEFAULT ''"],
 'produit'=>['reference'=>"VARCHAR(40) NULL", 'photo'=>"VARCHAR(255) NOT NULL DEFAULT 'assets/produit.svg'", 'description'=>"VARCHAR(2000) NOT NULL DEFAULT ''", 'disponible'=>'TINYINT(1) NOT NULL DEFAULT 1', 'promotion'=>'TINYINT(1) NOT NULL DEFAULT 0'],
 'commande'=>['client_id'=>'INT NULL', 'statut'=>"VARCHAR(20) NOT NULL DEFAULT 'en_attente'", 'livraison_prevue'=>'DATE NULL', 'validee_at'=>'DATETIME NULL']
];
foreach ($colonnes as $table=>$champs) {
 foreach ($champs as $nom=>$definition) {
  $q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?');
  $q->execute([$table,$nom]);
  if (!$q->fetchColumn()) $pdo->exec("ALTER TABLE `$table` ADD `$nom` $definition");
 }
}
$pdo->exec("UPDATE categorie SET code=CONCAT('CAT-',id) WHERE code IS NULL");
$pdo->exec("UPDATE produit SET reference=CONCAT('TS-',LPAD(id,5,'0')) WHERE reference IS NULL");
foreach (['categorie'=>['code','uq_categorie_code'], 'produit'=>['reference','uq_produit_reference']] as $table=>[$col,$index]) {
 $q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND INDEX_NAME=?');
 $q->execute([$table,$index]);
 if (!$q->fetchColumn()) $pdo->exec("ALTER TABLE `$table` ADD UNIQUE KEY `$index` (`$col`)");
 $pdo->exec("ALTER TABLE `$table` MODIFY `$col` VARCHAR(" . ($col==='code' ? 30 : 40) . ') NOT NULL');
}
$q=$pdo->query("SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='commande' AND CONSTRAINT_NAME='fk_commande_client'");
if (!$q->fetchColumn()) $pdo->exec('ALTER TABLE commande ADD CONSTRAINT fk_commande_client FOREIGN KEY (client_id) REFERENCES client(id)');
$pdo->exec("CREATE TABLE IF NOT EXISTS notification (
 id INT AUTO_INCREMENT PRIMARY KEY, commande_id INT NOT NULL UNIQUE,
 destinataire VARCHAR(150) NOT NULL, sujet VARCHAR(200) NOT NULL, contenu TEXT NOT NULL,
 statut VARCHAR(20) NOT NULL DEFAULT 'en_attente', tentatives INT NOT NULL DEFAULT 0,
 envoyee_at DATETIME NULL, FOREIGN KEY (commande_id) REFERENCES commande(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
$pdo->exec(file_get_contents(__DIR__ . '/photos-demo.sql'));
echo "Migration terminée.\n";
