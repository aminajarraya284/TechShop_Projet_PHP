# TechShop — Boutique en ligne MVC

Projet pédagogique GI2 / Techniques et Langages Internet 2, 2026–2027. Front office : catalogue public, comptes clients, panier et commande. Back office : authentification administrateur, produits, catégories et validation des commandes avec notification. Prix TTC en dinars tunisiens, sans paiement bancaire.

## Installation

Prérequis : PHP 8.2+, extensions `pdo_mysql`, `fileinfo` et `openssl` pour SMTP chiffré ; MySQL 8 ou MariaDB ; Composer pour PHPMailer. Bootstrap 5.3.8 est fourni localement, sans CDN à l'affichage.

### Nouvelle base

1. Démarrer MySQL/MariaDB dans WampServer ou XAMPP.
2. Importer `database.sql` dans phpMyAdmin : base `techshop_php`, tables et six produits de démonstration.
3. Dans le dossier `TechShop`, exécuter `composer install`.
4. Copier éventuellement `config.local.example.php` en `config.local.php`, puis adapter la connexion. Ce fichier est ignoré par Git. Les variables d'environnement portant les mêmes noms prennent priorité.
5. Démarrer `php -S 127.0.0.1:8000 -t public`, puis ouvrir <http://127.0.0.1:8000/>. Vérifier les extensions avec `php -m`. Avec Wamp, sélectionner son `php.exe` plutôt qu'un autre PHP installé.

Avec Apache : placer le projet sous `www`/`htdocs`, puis ouvrir `http://localhost/TechShop/public/`. En hébergement, définir `public/` comme racine web pour garder la configuration et les scripts hors accès public. Le dossier `public/uploads/` doit être accessible en écriture par PHP.

### Base TechShop déjà existante

Ne pas réimporter le nouveau SQL sur l'ancien schéma. Sauvegarder la base, puis exécuter :

```powershell
php scripts/migrate.php
composer install
```

La migration ajoute les champs, références, codes, clients et notifications sans supprimer les commandes ni changer les stocks ou prix. Elle peut être réexécutée. Les anciennes commandes conservent un `client_id` nul et restent visibles par l'administrateur. Les promotions existantes sont conservées ; une nouvelle base contient deux produits en promotion.

## Utilisation

- Visiteur : consulter, rechercher, filtrer, voir les détails et préparer un panier. Confirmer l'achat exige une connexion client.
- Client : inscription avec adresse e-mail unique, connexion, panier, commande et historique limité à ses propres achats.
- Administration : `admin` / `admin123` sur la base de démonstration. Remplacer ce compte avant hébergement public.
- Produit : référence unique, désignation, marque, prix, stock, catégorie, description, photo, disponibilité et promotion. Le drapeau promotion ne calcule pas de remise automatique.
- Photo : les six produits de démonstration ont des visuels générés fournis avec le projet. L’administrateur peut importer un JPG, PNG ou WebP de 2 Mo maximum. Pour les autres produits sans photo, la fiche affiche « Photo à ajouter ».
- Catégorie : code unique, nom unique et description. Une catégorie utilisée ne peut pas être supprimée.
- Commande : le serveur relit les prix et contrôle le stock et la disponibilité dans une transaction avec verrouillage. Le stock est réservé à la création, pas une seconde fois à la validation.
- Suivi : liste, lignes et total ; validation avec date de livraison et notification. Une validation répétée conserve la date d'origine et ne crée pas de notification supplémentaire.

## Notification par e-mail

Mode par défaut `local` : message enregistré dans la table `notification`, consultable dans le suivi administrateur, **sans envoi externe**. Ce mode ne prétend pas livrer un e-mail.

Pour envoyer réellement, installer les dépendances puis renseigner `config.local.php` :

```php
<?php
return [
    'TECHSHOP_MAIL_TRANSPORT' => 'smtp',
    'TECHSHOP_MAIL_FROM' => 'boutique@votre-domaine.tld',
    'TECHSHOP_SMTP_HOST' => 'smtp.votre-fournisseur.tld',
    'TECHSHOP_SMTP_PORT' => 587,
    'TECHSHOP_SMTP_SECURITY' => 'tls',
    'TECHSHOP_SMTP_USER' => 'votre-utilisateur',
    'TECHSHOP_SMTP_PASSWORD' => 'votre-secret',
];
```

Utiliser les paramètres du service de messagerie. L'hébergeur doit autoriser la connexion SMTP sortante. Le transport `mail` utilise la configuration PHP du serveur, si disponible. Un hébergement PHP/MySQL gratuit ne garantit pas de service d'e-mail sortant.

En cas d'échec, la commande reste validée, la notification est marquée en erreur et peut être réessayée. Un envoi accepté par le serveur SMTP n'est pas répété par les soumissions suivantes. Cette acceptation ne prouve pas la livraison dans la boîte du destinataire.

## API REST en JSON

API de lecture publique, utilisée par Fetch :

| Méthode | Ressource | Résultat |
|---|---|---|
| GET | `api.php/produits` | Liste des produits |
| GET | `api.php/produits?cat=3&promo=1&dispo=1&q=Souris` | Filtres combinables |
| GET | `api.php/produits/4` | Détail d'un produit |
| GET | `api.php/categories` | Catégories |

Identifiant ou chemin inconnu : 404 ; autre méthode : 405 ; problème de base : 500 sans exposer les identifiants. L'ancienne route `index.php?controller=produit&action=recherche` reste disponible. Les opérations privées utilisent les contrôleurs, sessions et protections CSRF.

## Architecture et vérification

`public/index.php` → contrôleur → modèle → PDO → vue. `public/api.php` utilise les mêmes modèles. `app/Core` contient la connexion, la messagerie et le traitement des photos.

Voir [CONCEPTION](docs/CONCEPTION.md), [CONFORMITE](docs/CONFORMITE.md), [TESTS](TESTS.md) et [DEMONSTRATION](docs/DEMONSTRATION.md). Bibliothèques : [PHPMailer](https://github.com/PHPMailer/PHPMailer), [Bootstrap](https://getbootstrap.com/docs/5.3/).
