-- Importer ce fichier dans phpMyAdmin. Les prix sont en dinars TTC.
CREATE DATABASE IF NOT EXISTS techshop_php CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techshop_php;
CREATE TABLE IF NOT EXISTS categorie (
 id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(60) NOT NULL UNIQUE,
 code VARCHAR(30) NOT NULL UNIQUE, description VARCHAR(1000) NOT NULL DEFAULT ''
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS produit (
 id INT AUTO_INCREMENT PRIMARY KEY, designation VARCHAR(100) NOT NULL,
 marque VARCHAR(80) NOT NULL, prix DECIMAL(10,3) NOT NULL,
 stock INT NOT NULL, categorie_id INT NOT NULL,
 reference VARCHAR(40) NOT NULL UNIQUE,
 photo VARCHAR(255) NOT NULL DEFAULT 'assets/produit.svg',
 description VARCHAR(2000) NOT NULL DEFAULT '',
 disponible TINYINT(1) NOT NULL DEFAULT 1, promotion TINYINT(1) NOT NULL DEFAULT 0,
 FOREIGN KEY (categorie_id) REFERENCES categorie(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS utilisateur (
 id INT AUTO_INCREMENT PRIMARY KEY, login VARCHAR(60) UNIQUE NOT NULL, mot_de_passe VARCHAR(255) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS client (
 id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE, mot_de_passe VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS commande (
 id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL,
 total DECIMAL(12,3) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 client_id INT NULL, statut VARCHAR(20) NOT NULL DEFAULT 'en_attente',
 livraison_prevue DATE NULL, validee_at DATETIME NULL,
 CONSTRAINT fk_commande_client FOREIGN KEY (client_id) REFERENCES client(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS ligne_commande (
 id INT AUTO_INCREMENT PRIMARY KEY, commande_id INT NOT NULL, designation VARCHAR(100) NOT NULL,
 prix DECIMAL(10,3) NOT NULL, quantite INT NOT NULL,
 FOREIGN KEY (commande_id) REFERENCES commande(id)
) ENGINE=InnoDB;
-- Jeu de démonstration ; INSERT IGNORE évite de réécraser les lignes existantes.
CREATE TABLE IF NOT EXISTS notification (
 id INT AUTO_INCREMENT PRIMARY KEY, commande_id INT NOT NULL UNIQUE,
 destinataire VARCHAR(150) NOT NULL, sujet VARCHAR(200) NOT NULL, contenu TEXT NOT NULL,
 statut VARCHAR(20) NOT NULL DEFAULT 'en_attente', tentatives INT NOT NULL DEFAULT 0,
 envoyee_at DATETIME NULL, FOREIGN KEY (commande_id) REFERENCES commande(id)
) ENGINE=InnoDB;
INSERT IGNORE INTO categorie(id,nom,code,description) VALUES (1,'Informatique','INFO','Ordinateurs et écrans'),(2,'Bureautique','BUREAU','Équipement de bureau'),(3,'Accessoires','ACC','Périphériques et accessoires');
INSERT IGNORE INTO produit(id,designation,marque,prix,stock,categorie_id,reference,promotion,photo) VALUES
 (1,'PC portable','Lenovo',1850,5,1,'TS-00001',0,'assets/produits-demo/pc-portable.webp'),
 (2,'Imprimante','Canon',450,8,2,'TS-00002',0,'assets/produits-demo/imprimante.webp'),
 (3,'Écran 24 pouces','Samsung',420,7,1,'TS-00003',0,'assets/produits-demo/ecran-24-pouces.webp'),
 (4,'Souris sans fil','Logitech',55,20,3,'TS-00004',1,'assets/produits-demo/souris-sans-fil.webp'),
 (5,'Clavier USB','HP',65,12,3,'TS-00005',0,'assets/produits-demo/clavier-usb.webp'),
 (6,'Casque audio','JBL',120,9,3,'TS-00006',1,'assets/produits-demo/casque-audio.webp');
-- Compte local de démonstration : admin / admin123 (hash bcrypt).
INSERT IGNORE INTO utilisateur(id,login,mot_de_passe) VALUES (1,'admin','$2y$12$N/RbcS2tEDgmWADsHk0mCeklk3TGr3AVoGfkpadb4KD4xMyv2cgiy');
