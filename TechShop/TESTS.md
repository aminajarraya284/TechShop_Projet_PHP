# Vérifications

## Tests exécutés sur la version adaptée

- Syntaxe PHP applicative : `php -l`, sans erreur. JavaScript : `node --check public/assets/recherche.js`, sans erreur.
- Tests HTTP avec PHP 8.3 et MariaDB 11.4, sur une base temporaire distincte : installation neuve, migration répétée, catalogue/API, filtres, promotions, disponibilité, erreurs 404/405, routes protégées et CSRF.
- Catégories : création, modification, doublon refusé, suppression et refus de suppression si utilisée.
- Produits : ajout, modification, suppression, photo valide acceptée, faux fichier image refusé, indisponibilité respectée dans le panier.
- Clients : inscription, e-mail unique, connexion valide/invalide, déconnexion, affichage échappé et isolation des historiques.
- Panier/commande : quantités, montant, achat client, stock décrémenté, panier vidé, confirmation invitée refusée. Un stock réduit entre l'ajout et la confirmation bloque l'achat sans enregistrer de commande ; une seconde soumission du panier vidé ne crée pas de doublon.
- Suivi : date passée refusée, validation, notification locale, validation répétée sans deuxième notification et historique client mis à jour.
- SMTP : échec correctement signalé, réessai accepté par un serveur SMTP local et absence de nouvel envoi après succès. Aucun e-mail envoyé à un service externe.
- Edge : catalogue ordinateur/mobile (390 px), Fetch, inscription, catégories et fiche produit admin. Aucun débordement horizontal mobile ni erreur JavaScript.
- Migration de la base locale existante réussie, données antérieures conservées.

## Sur l'hébergement

Configurer le vrai SMTP et vérifier l'arrivée d'un message dans une boîte de test. Vérifier racine `public/`, permissions `uploads/` et HTTPS. Ces vérifications nécessitent les accès à l'hébergement et à la messagerie.
