ùm# Kifech tfasser projet TechShop lel prof

## 1. MVC
- Model : houwa elli yet3amel m3a base de données (SQL/PDO).
- View : juste affichage HTML + PHP, ma famech SQL.
- Controller : ye9ra les données GET/POST, yverifi, y3ayet lel Model, w ya5tar el View.ln
- Front controller index.php : houwa el porte d'entrée. Par exemple `controller=produit&action=detail&id=2` : ya3mel objet ProduitController, ya3yet detail(), w l'action ta9ra id=2.

## 2. PDO
`prepare()` t7adher la requête, `execute()` t3addi les valeurs, `fetch()` trajja3 ligne, `fetchAll()` trajja3 les lignes lkol. Ma n7ottouch les valeurs directement fel SQL : haka n7amyou men SQL injection.

## 3. POO
Produit : classe (plan), objet : instance (produit précis). `private` ya3ni attribut accessible mel classe. `__construct` initialise, `$this` ychîr lel objet actuel. `extends Controller` ya3ni les contrôleurs ywarثou la méthode render(). Singleton ya3ni connexion PDO wa7da pendant chaque requête PHP.

## 4. Session vs cookie
Session : données fel serveur, le panier tableau associatif `id => quantité`. Cookie : données fel navigateur, ici juste nom facultatif pour préremplir le formulaire. `session_start()` et `setcookie()` avant HTML.

## 5. CRUD
Create = INSERT, Read = SELECT, Update = UPDATE, Delete = DELETE. L'admin utilise le même formulaire pour ajouter et modifier : id=0 veut dire ajout, id positif veut dire modification.

## 6. AJAX
Ki nbadel catégorie, JavaScript y3ayet fetch() lel serveur, PHP yjib les produits mel base puis json_encode(), JS ya9ra response.json() w ybadel juste zone produits fel DOM, sans recharger page kemla.

## 7. Commande
Nverifi stock, nsejjel commande w lignes w nna9es stock. Transaction : soit les opérations lkol réussissent (commit), soit on annule (rollback). Ma nesta3mlouch prix jey mel navigateur, le serveur ya9rah mel base.

## Questions possibles
- Pourquoi MVC ? Séparation des responsabilités, code organisé, réutilisable.
- Pourquoi POST pour supprimer ? Action qui modifie les données ; vérifier aussi token CSRF.
- Pourquoi htmlspecialchars ? Empêche l'interprétation des données utilisateur comme HTML.
- Pourquoi password_verify ? Vérifie le mot de passe sans le stocker en clair.
- GET vs POST ? GET pour lecture et filtres ; POST pour actions et formulaires modifiant les données.
- Comment fonctionne le panier ? Tableau associatif sauvegardé dans $_SESSION.
