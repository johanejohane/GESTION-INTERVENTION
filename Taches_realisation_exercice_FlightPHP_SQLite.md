# Liste des tâches --- Application de gestion des demandes d'intervention

**Technologies :** Flight PHP · PHP · SQLite avec PDO_SQLITE\
**Sujet associé :** `Exercice_FlightPHP_SQLite.pdf`

Coche les tâches au fur et à mesure. Une fonctionnalité est terminée
lorsque son cas normal, ses erreurs et ses contrôles d'autorisation ont
été testés.

## 0. Préparation

-   [ ] Vérifier la version PHP et l'extension `pdo_sqlite`.
-   [ ] Créer le projet et installer/configurer Flight PHP.
-   [ ] Organiser les dossiers : `public/`, `src/Controllers/`,
    `src/Services/`, `src/Views/`, `config/`, `database/`, `storage/`.
-   [ ] Configurer le point d'entrée public et le serveur web.
-   [ ] Configurer le chemin de la base SQLite.
-   [ ] Ajouter `.gitignore` pour la base locale, les logs et les
    fichiers sensibles.
-   [ ] Préparer le README.

## 1. Base de données SQLite

-   [ ] Concevoir les tables `users`, `requests`, `comments`,
    `request_history`, `password_resets`, `user_settings`.
-   [ ] Définir clés primaires, clés étrangères et contraintes
    `NOT NULL`, `UNIQUE`, `CHECK`.
-   [ ] Ajouter les dates et la suppression logique (`deleted_at`).
-   [ ] Activer `PRAGMA foreign_keys = ON` à chaque connexion.
-   [ ] Créer une connexion PDO réutilisable.
-   [ ] Utiliser des requêtes préparées.
-   [ ] Écrire un script d'initialisation/migration.
-   [ ] Créer des comptes de démonstration pour les trois rôles et des
    demandes de test.

## 2. Structure Flight PHP

-   [ ] Déclarer les routes.
-   [ ] Créer les contrôleurs Auth, Requests, Dashboard, Profile et
    Admin.
-   [ ] Créer les helpers de session, permissions, redirections et
    messages flash.
-   [ ] Créer un layout commun et les vues.
-   [ ] Gérer les erreurs 403, 404 et 500 sans exposer les détails
    techniques.

## 3. Authentification

-   [ ] Créer l'inscription et valider les champs côté serveur.
-   [ ] Vérifier l'unicité de l'e-mail.
-   [ ] Hacher les mots de passe avec `password_hash()`.
-   [ ] Créer la connexion avec `password_verify()`.
-   [ ] Utiliser un message générique en cas d'identifiants invalides.
-   [ ] Régénérer l'identifiant de session après connexion.
-   [ ] Implémenter la déconnexion.
-   [ ] Limiter les tentatives de connexion.
-   [ ] Ajouter la réinitialisation par jeton aléatoire, stocké haché et
    limité dans le temps.
-   [ ] Prévoir un mode de test local du jeton sans envoi réel d'e-mail.

## 4. Autorisation et sécurité

-   [ ] Définir les rôles `demandeur`, `technicien`, `admin`.
-   [ ] Créer les contrôles d'authentification et de rôle.
-   [ ] Protéger toutes les routes privées côté serveur.
-   [ ] Vérifier la propriété d'une demande avant lecture/modification.
-   [ ] Interdire à l'utilisateur de modifier son rôle.
-   [ ] Vérifier les permissions du technicien et de l'administrateur.
-   [ ] Ajouter une protection CSRF aux formulaires.
-   [ ] Échapper les données affichées dans les vues.
-   [ ] Configurer les cookies de session (`HttpOnly`, `SameSite`,
    `Secure` en HTTPS).
-   [ ] Ne pas committer les secrets.

## 5. Navigation

-   [ ] Créer la page d'accueil.
-   [ ] Créer un menu adapté au rôle.
-   [ ] Ajouter les liens vers tableau de bord, demandes, profil et
    administration.
-   [ ] Ajouter les liens de retour et un fil d'Ariane si nécessaire.
-   [ ] Créer les pages 403 et 404.
-   [ ] Conserver les paramètres de recherche, filtres et pagination au
    retour.
-   [ ] Vérifier tous les liens.

## 6. Formulaires de demandes

-   [ ] Créer le formulaire de demande (titre, description, catégorie,
    priorité).
-   [ ] Valider les champs côté serveur.
-   [ ] Enregistrer la demande avec son propriétaire et son statut
    initial.
-   [ ] Créer le formulaire de modification.
-   [ ] Appliquer les règles de modification selon le rôle et le statut.
-   [ ] Conserver la saisie en cas d'erreur.
-   [ ] Afficher les erreurs près des champs concernés.
-   [ ] Empêcher les doubles soumissions.
-   [ ] Ajouter les jetons CSRF.

## 7. Liste, recherche et pagination

-   [ ] Créer la liste des demandes.
-   [ ] Adapter les résultats au rôle.
-   [ ] Ajouter la recherche par numéro ou titre.
-   [ ] Ajouter les filtres par statut et priorité.
-   [ ] Ajouter le tri par date, priorité ou statut.
-   [ ] Ajouter la pagination SQL avec `LIMIT` et `OFFSET`.
-   [ ] Utiliser une liste blanche pour les colonnes de tri.
-   [ ] Conserver les filtres dans les liens de pagination.
-   [ ] Afficher un message si aucun résultat.
-   [ ] Tester avec un volume de données important.

## 8. Détail et historique

-   [ ] Créer la page de détail.
-   [ ] Afficher les informations et personnes associées.
-   [ ] Afficher les commentaires.
-   [ ] Ajouter un formulaire de commentaire.
-   [ ] Enregistrer les changements de statut dans `request_history`.
-   [ ] Afficher l'historique chronologique.
-   [ ] Gérer les identifiants inconnus avec une 404.
-   [ ] Vérifier les droits avant d'afficher les données.
-   [ ] Éviter les requêtes répétitives inutiles.

## 9. Technicien et administration

-   [ ] Permettre au technicien de prendre en charge une demande.
-   [ ] Définir les transitions de statut autorisées.
-   [ ] Permettre à l'administrateur d'attribuer une demande.
-   [ ] Créer la liste des utilisateurs pour l'administrateur.
-   [ ] Permettre la gestion des comptes.
-   [ ] Empêcher la création d'un administrateur depuis l'inscription
    publique.
-   [ ] Journaliser les actions importantes.

## 10. Suppression et corbeille

-   [ ] Permettre l'annulation d'une demande encore en attente.
-   [ ] Demander une confirmation.
-   [ ] Utiliser `deleted_at` plutôt qu'un effacement immédiat.
-   [ ] Exclure les demandes supprimées des listes normales.
-   [ ] Créer la corbeille réservée à l'administrateur.
-   [ ] Ajouter la restauration.
-   [ ] Ajouter la suppression définitive contrôlée.
-   [ ] Vérifier les relations avec commentaires et historique.
-   [ ] Journaliser suppression et restauration.

## 11. Tableau de bord

-   [ ] Créer un tableau de bord selon le rôle.
-   [ ] Calculer les demandes ouvertes, en cours et terminées.
-   [ ] Afficher la répartition par statut.
-   [ ] Afficher l'évolution par période.
-   [ ] Ajouter le choix 7, 30 ou 90 jours.
-   [ ] Adapter les statistiques aux droits.
-   [ ] Vérifier la cohérence avec les listes.
-   [ ] Utiliser les agrégations SQL pour les indicateurs.

## 12. Profil et paramètres

-   [ ] Afficher les informations du compte.
-   [ ] Permettre la modification du nom.
-   [ ] Permettre le changement de mot de passe.
-   [ ] Vérifier l'ancien mot de passe.
-   [ ] Enregistrer langue et préférences de notification dans SQLite.
-   [ ] Vérifier le changement d'e-mail.
-   [ ] Interdire la modification du rôle depuis le profil.

## 13. Retours utilisateur

-   [ ] Créer les messages flash de succès et d'erreur.
-   [ ] Afficher les erreurs de validation près des champs.
-   [ ] Ajouter un indicateur de chargement.
-   [ ] Désactiver le bouton pendant l'envoi.
-   [ ] Ajouter les états vides.
-   [ ] Ne pas afficher les erreurs SQL/PHP.
-   [ ] Garder les messages assez longtemps pour être lus.
-   [ ] Ne pas utiliser uniquement la couleur pour signaler un état.

## 14. Tests fonctionnels et sécurité

-   [ ] Tester inscription, connexion, déconnexion et réinitialisation.
-   [ ] Tester une page privée sans connexion.
-   [ ] Tester chaque rôle sur les routes sensibles.
-   [ ] Tenter d'accéder à la demande d'un autre utilisateur en
    changeant l'ID.
-   [ ] Tester formulaires vides et valeurs invalides.
-   [ ] Tester les e-mails déjà utilisés.
-   [ ] Tester recherche, filtres, tri et pagination.
-   [ ] Tester identifiants inexistants et routes inconnues.
-   [ ] Tester annulation, corbeille, restauration et suppression
    définitive.
-   [ ] Vérifier les statistiques.
-   [ ] Tester les jetons CSRF absents/invalides.
-   [ ] Tester les risques XSS et injection SQL.
-   [ ] Vérifier qu'aucune erreur sensible n'est affichée.

## 15. Livraison

-   [ ] Nettoyer et organiser le code.
-   [ ] Documenter installation et configuration Flight PHP.
-   [ ] Documenter l'initialisation SQLite.
-   [ ] Documenter les comptes de démonstration (identifiants de test
    uniquement).
-   [ ] Fournir des données de démonstration reproductibles.
-   [ ] Ajouter des captures d'écran.
-   [ ] Documenter rôles, permissions, routes et tables.
-   [ ] Vérifier l'installation en suivant uniquement le README.

## Vérification finale --- les dix besoins

-   [ ] 1. Authentification : inscription, connexion, déconnexion,
    récupération.
-   [ ] 2. Autorisation : rôles, routes protégées, propriété des
    données.
-   [ ] 3. Navigation : menu, routes, accueil, 403/404.
-   [ ] 4. Liste : tableau, tri, recherche, filtres, pagination.
-   [ ] 5. Détail : contexte, données liées, historique, actions.
-   [ ] 6. Formulaire : saisie, validation serveur, erreurs,
    enregistrement.
-   [ ] 7. Suppression : confirmation, suppression logique, corbeille,
    restauration.
-   [ ] 8. Tableau de bord : indicateurs, graphiques, période et
    raccourcis.
-   [ ] 9. Profil et paramètres : informations, mot de passe,
    préférences.
-   [ ] 10. Retour utilisateur : succès, erreurs, chargement, états
    vides, notifications.

**Conseil :** réalise les tâches dans l'ordre, et teste chaque
fonctionnalité avant de passer à la suivante.
