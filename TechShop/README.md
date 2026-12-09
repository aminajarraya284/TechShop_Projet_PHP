# TechShop — Mini-projet e-commerce PHP
Projet pédagogique en PHP natif, MySQL/MariaDB, HTML, CSS et JavaScript, sans framework. Prix TTC en dinars tunisiens. Les commentaires PHP expliquent le rôle des instructions et quelques passages sont expliqués en derja.

## Installation (XAMPP sous Windows)
1. Décompresser le ZIP, puis copier le dossier `TechShop` dans `C:\xampp\htdocs\` (ou `www` avec WampServer).
2. Démarrer Apache et MySQL dans XAMPP.
3. Ouvrir `http://localhost/phpmyadmin/`, onglet Importer, sélectionner `database.sql`, puis Exécuter. La base `techshop_php` et les exemples sont créés.
4. Ouvrir `http://localhost/TechShop/public/`.
5. Administration : login `admin`, mot de passe `admin123` (compte de démonstration, ne pas publier sur Internet).

Prérequis : PHP 8+, extension pdo_mysql, MySQL/MariaDB. Si port ou identifiants différents, modifier `app/Core/Config.php`. Le port par défaut de MySQL est 3306. Si Apache utilise un port différent, modifier l'URL. Alternative : depuis TechShop, `php -S localhost:8000 -t public` et ouvrir `http://localhost:8000/` (MySQL doit fonctionner).

## Fonctionnalités
- Catalogue et détail, filtre par catégorie et recherche AJAX, avec solution GET sans JavaScript.
- Panier en session : ajouter, modifier, retirer, vider ; calcul du total.
- Commande : validation nom/email, enregistrement en base, décrémentation du stock et historique ; aucun paiement réel.
- Cookie facultatif : mémoriser le nom du client 30 jours.
- Admin : connexion, CRUD produits et liste des commandes.

## Architecture MVC
Navigateur → public/index.php → Controller → Model → PDO/MySQL → Controller → View → navigateur.
`public/index.php` est le contrôleur frontal. L'URL `?controller=produit&action=detail&id=2` appelle la méthode detail() de ProduitController. Une liste blanche limite les routes.
- `app/Core` : Config (constantes), Database (Singleton).
- `app/Models` : Produit (entité), Panier (logique), ProduitModel / CommandeModel / UtilisateurModel (PDO).
- `app/Controllers` : lecture de GET/POST, validation, redirections, choix de la vue ; héritage de Controller.
- `app/Views` : HTML et affichage PHP ; pas de SQL.
- `app/init.php` : démarrage session et autoloading.
- `app/fonctions.php` : fonctions communes (échappement, validation, messages).
- `public/assets` : CSS et AJAX.

## Sources pédagogiques et notions
Dossier de cours PHP de Mme Nouha Baccour Sellami (ENIS, 2026–2027) : chapitres 1 à 5, exercices panier, refactoring POO/PDO. Les principaux chapitres ont été consultés. Il s'agit d'un projet original inspiré des notions du cours, non d'une reproduction des TP.

| Notion | Où la retrouver |
|---|---|
| Variables, constantes, types, tableaux associatifs, conditions, foreach | Config.php, Panier.php, catalogue.php |
| Fonctions, paramètres, retour, opérateurs, concaténation | fonctions.php, Produit.php |
| GET, POST, champs cachés, validation | ProduitController.php, AdminController.php, form.php |
| Session, isset, unset | init.php, Panier.php, AdminController.php |
| Cookie, setcookie, time | CommandeController.php |
| POO : attributs privés, constructeur, getters, this, new | Produit.php |
| Héritage, classe abstraite, protected | Controller.php et contrôleurs enfants |
| static, self, Singleton | Database.php |
| Autoload, require_once | init.php |
| PDO, query, prepare, execute, fetch, fetchAll, try/catch | ProduitModel.php, Database.php, public/index.php |
| CRUD, jointures | ProduitModel.php |
| Transactions, lastInsertId | CommandeModel.php |
| MVC, routage, render, extract | public/index.php, Controller.php |
| AJAX, fetch, async/await, JSON, DOM | recherche.js, ProduitController::recherche() |
| Sécurité : htmlspecialchars, password_verify, CSRF | fonctions.php, UtilisateurModel.php, init.php |

## Ordre de lecture conseillé
1. `database.sql` : comprendre les tables.
2. `public/index.php` et `app/init.php` : comprendre la route et la session.
3. `ProduitModel.php`, `ProduitController.php`, `catalogue.php` : suivre une page de bout en bout.
4. `Produit.php`, `Panier.php` : comprendre les objets et les sessions.
5. `AdminController.php` : suivre un formulaire CRUD.
6. `recherche.js` : expliquer AJAX, puis `CommandeModel.php` pour les transactions.

## Scénario de démonstration au professeur
1. Afficher le catalogue, sélectionner Accessoires : seuls les accessoires apparaissent, sans rechargement.
2. Ouvrir Souris sans fil, ajouter 2 unités, vérifier 110,000 DT ; modifier à 3 puis retirer ou revenir à 2.
3. Commander avec nom et email fictifs, cocher mémorisation ; vérifier confirmation et panier vide.
4. Se connecter à l'administration : vérifier la commande et le stock (20 → 18 après achat de deux souris sur une base neuve).
5. Ajouter un produit test, modifier son prix, le supprimer, puis se déconnecter.
6. Tenter d'ouvrir l'administration sans être connecté : redirection vers la connexion.

## Vérification et limites
Projet local pédagogique, sans paiement, livraison, inscription client ni déploiement public. Le compte de démonstration est volontairement simple. Les tests de syntaxe sont exécutés avec PHP CLI ; la validation complète MySQL doit être effectuée sur XAMPP car l'environnement de création ne possède pas pdo_mysql ni un serveur MySQL. Voir `TESTS.md`.
