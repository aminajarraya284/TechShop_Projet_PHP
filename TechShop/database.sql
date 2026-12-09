-- Importer ce fichier dans phpMyAdmin. Les prix sont en dinars TTC.
CREATE DATABASE IF NOT EXISTS techshop_php CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techshop_php;
CREATE TABLE IF NOT EXISTS categorie (
 id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS produit (
 id INT AUTO_INCREMENT PRIMARY KEY, designation VARCHAR(100) NOT NULL,
 marque VARCHAR(80) NOT NULL, prix DECIMAL(10,3) NOT NULL,
 stock INT NOT NULL, categorie_id INT NOT NULL,
 FOREIGN KEY (categorie_id) REFERENCES categorie(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS utilisateur (
 id INT AUTO_INCREMENT PRIMARY KEY, login VARCHAR(60) UNIQUE NOT NULL, mot_de_passe VARCHAR(255) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS commande (
 id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL,
 total DECIMAL(12,3) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS ligne_commande (
 id INT AUTO_INCREMENT PRIMARY KEY, commande_id INT NOT NULL, designation VARCHAR(100) NOT NULL,
 prix DECIMAL(10,3) NOT NULL, quantite INT NOT NULL,
 FOREIGN KEY (commande_id) REFERENCES commande(id)
) ENGINE=InnoDB;
-- Jeu de démonstration ; INSERT IGNORE évite de réécraser les lignes existantes.
INSERT IGNORE INTO categorie(id,nom) VALUES (1,'Informatique'),(2,'Bureautique'),(3,'Accessoires');
INSERT IGNORE INTO produit(id,designation,marque,prix,stock,categorie_id) VALUES
 (1,'PC portable','Lenovo',1850,5,1),(2,'Imprimante','Canon',450,8,2),
 (3,'Écran 24 pouces','Samsung',420,7,1),(4,'Souris sans fil','Logitech',55,20,3),
 (5,'Clavier USB','HP',65,12,3),(6,'Casque audio','JBL',120,9,3);
-- Compte local de démonstration : admin / admin123 (hash bcrypt).
INSERT IGNORE INTO utilisateur(id,login,mot_de_passe) VALUES (1,'admin','$2y$12$N/RbcS2tEDgmWADsHk0mCeklk3TGr3AVoGfkpadb4KD4xMyv2cgiy');
