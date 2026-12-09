# Vérifications
## Exécutées dans l'environnement de création
- Syntaxe PHP : 25 fichiers validés par `php -l` (PHP 8.4).
- Syntaxe JavaScript : `node --check public/assets/recherche.js` OK.
- Tests CLI : ajout et cumul des quantités, retrait, vidage, sous-total et total du panier : OK.
- Serveur PHP local : page de connexion 200, route inconnue 404, accès admin non connecté 302, modification en GET 405, POST sans CSRF 403.
- En l'absence du pilote PDO MySQL, la page catalogue répond 500 avec un message de configuration compréhensible.

## À exécuter sur XAMPP avec MySQL (non testés ici)
1. Importer database.sql et charger le catalogue (6 produits au premier import).
2. Filtrer et rechercher par AJAX, ouvrir les détails.
3. Ajouter 2 souris au panier, modifier et vérifier le total ; tester quantité supérieure au stock.
4. Commander : vérifier les tables commande et ligne_commande, le stock et le panier vide.
5. Tester le cookie avec une deuxième commande, puis décocher mémorisation.
6. Tester identifiants incorrects, puis admin/admin123 ; tester ajout/modification/suppression et commandes.
7. Vérifier les données invalides (email incorrect, prix négatif), et deux commandes simultanées sur stock limité.

Le serveur MySQL et le pilote pdo_mysql sont absents de l'environnement de création : aucun parcours dépendant de la base n'a été exécuté. Le projet est prévu pour un environnement local de TP, pas un déploiement public.
