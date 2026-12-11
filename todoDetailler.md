# TODO – MOVIELIST

## Finalisation du backend avec FlightPHP et MySQL

## OBJECTIF GENERAL

Les interfaces frontend sont déjà réalisées.

Le travail restant consiste à développer toute la logique backend nécessaire pour rendre l'application fonctionnelle en utilisant :

- PHP
- FlightPHP
- MySQL
- PDO
- Sessions PHP

IMPORTANT :

- Ne pas recréer les pages.
- Ne pas modifier inutilement le design existant.
- Ne pas remplacer les interfaces déjà réalisées.
- Relier les pages existantes à la base de données.
- Remplacer les données fictives par des données réelles.
- Respecter les 10 besoins fondamentaux d'une application.
- Garder une logique métier simple.
- Utiliser des requêtes préparées PDO.
- Centraliser les traitements dans les contrôleurs et modèles.

---

# 0. PREPARATION DU BACKEND

## Objectif

Préparer une architecture backend claire avant de développer les fonctionnalités.

### Tâches

- [ ] Configurer la connexion MySQL avec PDO.
- [ ] Utiliser la base de données `movielist`.
- [ ] Configurer les sessions PHP.
- [ ] Préparer un système de messages temporaires (flash messages).
- [ ] Préparer les fonctions de validation des formulaires.
- [ ] Préparer les middlewares de sécurité.
- [ ] Organiser les contrôleurs.
- [ ] Organiser les modèles.
- [ ] Vérifier que FlightPHP peut charger les contrôleurs et modèles.

### Architecture indicative

app/
├── config/
│   └── config.php
├── controllers/
│   ├── AuthController.php
│   ├── FilmController.php
│   ├── CategorieController.php
│   ├── DashboardController.php
│   ├── ProfilController.php
│   ├── ParametreController.php
│   └── AdminController.php
├── models/
│   ├── UtilisateurModel.php
│   ├── FilmModel.php
│   ├── CategorieModel.php
│   └── ParametreModel.php
├── middlewares/
│   ├── AuthMiddleware.php
│   ├── GuestMiddleware.php
│   ├── AdminMiddleware.php
│   └── SecurityHeadersMiddleware.php
└── helpers/
    ├── SessionHelper.php
    ├── FlashHelper.php
    └── ValidationHelper.php

routes/
└── web.php

IMPORTANT :
Cette architecture est indicative. Conserver les dossiers et conventions déjà présents dans le projet si leur organisation est différente.

---

# BESOIN 1 — AUTHENTIFICATION

## Pages concernées

- [ ] Page Connexion (`/login`)
- [ ] Page Inscription (`/inscription`)
- [ ] Page Mot de passe oublié (`/mot-de-passe-oublie`)
- [ ] Page Réinitialisation du mot de passe (`/reinitialiser-mot-de-passe`)

## 1.1. Inscription

Fichier concerné : page Inscription.

Backend à développer :

- [ ] Récupérer le nom.
- [ ] Récupérer le prénom.
- [ ] Récupérer l'adresse e-mail.
- [ ] Récupérer le mot de passe.
- [ ] Vérifier que les champs obligatoires sont remplis.
- [ ] Vérifier le format de l'adresse e-mail.
- [ ] Vérifier que l'adresse e-mail n'existe pas déjà.
- [ ] Vérifier la confirmation du mot de passe si ce champ existe.
- [ ] Hasher le mot de passe avec `password_hash()`.
- [ ] Insérer l'utilisateur dans UTILISATEUR.
- [ ] Créer automatiquement ses paramètres dans PARAMETRE.
- [ ] Connecter automatiquement l'utilisateur après inscription si le fonctionnement prévu le demande.
- [ ] Rediriger vers la page Dashboard.
- [ ] Afficher un message de succès ou d'erreur.

## 1.2. Connexion

Fichier concerné : page Connexion.

Backend à développer :

- [ ] Récupérer l'adresse e-mail et le mot de passe.
- [ ] Rechercher l'utilisateur par e-mail.
- [ ] Vérifier le mot de passe avec `password_verify()`.
- [ ] Vérifier que le compte est actif.
- [ ] Créer la session utilisateur.
- [ ] Régénérer l'identifiant de session après connexion.
- [ ] Enregistrer dans la session l'identifiant, le nom, le prénom et le rôle.
- [ ] Rediriger l'administrateur vers son espace.
- [ ] Rediriger l'utilisateur normal vers son Dashboard.
- [ ] Afficher un message si la connexion échoue.

## 1.3. Déconnexion

Route concernée : `/deconnexion`.

Backend à développer :

- [ ] Détruire la session.
- [ ] Supprimer les données de session.
- [ ] Détruire le cookie de session si nécessaire.
- [ ] Rediriger vers la page Connexion.

La déconnexion doit être effectuée avec une requête POST.

## 1.4. Mot de passe oublié

Pages concernées :

- Mot de passe oublié.
- Réinitialisation du mot de passe.

Backend à développer :

- [ ] Recevoir l'adresse e-mail.
- [ ] Vérifier si un compte correspond.
- [ ] Prévoir un mécanisme sécurisé de réinitialisation avec un jeton temporaire.
- [ ] Vérifier l'expiration du jeton.
- [ ] Autoriser la définition d'un nouveau mot de passe.
- [ ] Hasher le nouveau mot de passe.
- [ ] Invalider le jeton après utilisation.

Si l'envoi d'e-mails n'est pas encore configuré, préparer le fonctionnement sans prétendre qu'un e-mail a été envoyé.

---

# BESOIN 2 — AUTORISATION

## Pages concernées

- [ ] Toutes les pages accessibles après connexion.
- [ ] Dashboard administrateur.
- [ ] Gestion des utilisateurs.
- [ ] Profil.
- [ ] Bibliothèque.
- [ ] Détail d'un film.
- [ ] Formulaires d'ajout et de modification.
- [ ] Catégories.
- [ ] Corbeille.

## Tâches

- [ ] Vérifier qu'un utilisateur est connecté avant d'accéder aux pages privées.
- [ ] Empêcher un visiteur d'accéder au Dashboard.
- [ ] Empêcher un utilisateur connecté d'accéder aux pages de connexion et d'inscription si cela est prévu.
- [ ] Vérifier le rôle ADMIN pour les routes administrateur.
- [ ] Empêcher un utilisateur normal d'accéder à la gestion des utilisateurs.
- [ ] Vérifier que chaque film appartient à l'utilisateur connecté.
- [ ] Vérifier la propriété d'un film avant modification.
- [ ] Vérifier la propriété d'un film avant suppression.
- [ ] Vérifier la propriété d'un film avant restauration.
- [ ] Ne jamais faire confiance à un identifiant utilisateur envoyé par le formulaire.
- [ ] Récupérer l'identifiant utilisateur depuis la session.

Règle importante :

Un utilisateur ne doit jamais pouvoir consulter, modifier ou supprimer le film d'un autre utilisateur simplement en changeant son identifiant dans l'URL.

---

# BESOIN 3 — NAVIGATION

## Pages concernées

- [ ] Accueil (`/`)
- [ ] Dashboard (`/dashboard`)
- [ ] Bibliothèque (`/bibliotheque`)
- [ ] Détail d'un film (`/film/@id`)
- [ ] Pages de connexion et inscription.
- [ ] Pages administrateur.
- [ ] Page 404.

## Tâches

- [ ] Faire fonctionner toutes les routes existantes.
- [ ] Vérifier que chaque lien mène vers une page existante.
- [ ] Rediriger `/` vers le Dashboard si l'utilisateur est connecté.
- [ ] Rediriger `/` vers la connexion si l'utilisateur n'est pas connecté.
- [ ] Adapter les redirections selon le rôle.
- [ ] Afficher un menu adapté à l'administrateur ou à l'utilisateur.
- [ ] Conserver les filtres et recherches lors des retours vers la bibliothèque.
- [ ] Gérer les identifiants inexistants.
- [ ] Afficher la page 404 pour les routes inconnues.

---

# BESOIN 4 — LISTE

## Pages concernées

- [ ] Bibliothèque (`/bibliotheque`)
- [ ] Liste des catégories (`/categories`)
- [ ] Liste des utilisateurs (`/admin/utilisateurs`)
- [ ] Corbeille (`/corbeille`)

## 4.1. Bibliothèque

Backend à développer :

- [ ] Récupérer les films de l'utilisateur connecté.
- [ ] Exclure les films supprimés.
- [ ] Afficher les films et les séries.
- [ ] Récupérer le nom de la catégorie associée.
- [ ] Ajouter une recherche par titre.
- [ ] Ajouter un filtre par type FILM ou SERIE.
- [ ] Ajouter un filtre par statut.
- [ ] Ajouter un filtre par catégorie.
- [ ] Ajouter un tri par titre, année ou date d'ajout.
- [ ] Ajouter une pagination.
- [ ] Afficher un message si aucun film n'est disponible.

## 4.2. Liste des catégories

Backend à développer :

- [ ] Récupérer toutes les catégories.
- [ ] Afficher le nombre de films associés si l'interface le prévoit.
- [ ] Préparer les actions de modification et suppression.
- [ ] Gérer le cas d'une liste vide.

## 4.3. Liste des utilisateurs

Page concernée : `/admin/utilisateurs`.

Backend à développer :

- [ ] Vérifier le rôle ADMIN.
- [ ] Récupérer les utilisateurs.
- [ ] Afficher leur nom et prénom.
- [ ] Afficher leur e-mail.
- [ ] Afficher leur rôle.
- [ ] Afficher leur état actif ou désactivé.
- [ ] Ajouter une recherche.
- [ ] Ajouter une pagination si nécessaire.

## 4.4. Corbeille

Backend à développer :

- [ ] Récupérer les films dont `est_supprime = TRUE`.
- [ ] Afficher uniquement les films de l'utilisateur connecté.
- [ ] Afficher leur date de suppression.
- [ ] Préparer les actions de restauration et de suppression définitive.

---

# BESOIN 5 — DETAIL

## Pages concernées

- [ ] Détail d'un film (`/film/@id`).
- [ ] Détail d'un utilisateur (`/admin/utilisateurs/@id`).

## 5.1. Détail d'un film

Backend à développer :

- [ ] Récupérer le film à partir de son identifiant.
- [ ] Vérifier qu'il appartient à l'utilisateur connecté.
- [ ] Récupérer son titre.
- [ ] Récupérer sa description.
- [ ] Récupérer son image.
- [ ] Récupérer son année.
- [ ] Récupérer son type.
- [ ] Récupérer son statut.
- [ ] Récupérer sa note.
- [ ] Récupérer sa catégorie.
- [ ] Afficher les informations dans la page existante.
- [ ] Préparer les actions Modifier et Supprimer.
- [ ] Afficher une erreur si le film n'existe pas.

## 5.2. Détail d'un utilisateur

Page concernée : `/admin/utilisateurs/@id`.

Backend à développer :

- [ ] Vérifier que l'utilisateur connecté est ADMIN.
- [ ] Récupérer les informations de l'utilisateur sélectionné.
- [ ] Afficher ses informations principales.
- [ ] Afficher son rôle.
- [ ] Afficher son état.
- [ ] Préparer les actions Désactiver et Réactiver.

---

# BESOIN 6 — FORMULAIRE

## Pages concernées

- [ ] Ajout d'un film (`/film/ajouter`).
- [ ] Modification d'un film (`/film/@id/modifier`).
- [ ] Ajout d'une catégorie (`/categories/ajouter`).
- [ ] Modification d'une catégorie.
- [ ] Profil (`/profil`).
- [ ] Changement de mot de passe.
- [ ] Paramètres (`/parametres`).

## 6.1. Ajout d'un film

Backend à développer :

- [ ] Récupérer les catégories depuis la base.
- [ ] Remplir le menu déroulant des catégories.
- [ ] Récupérer les champs du formulaire.
- [ ] Vérifier le titre.
- [ ] Vérifier l'année si elle est renseignée.
- [ ] Vérifier la note entre 0 et 10.
- [ ] Vérifier le type FILM ou SERIE.
- [ ] Vérifier le statut.
- [ ] Vérifier que la catégorie existe.
- [ ] Associer automatiquement le film à l'utilisateur connecté.
- [ ] Insérer le film dans FILM.
- [ ] Rediriger vers la bibliothèque ou le détail.
- [ ] Afficher un message de confirmation.

Pour l'image, gérer l'upload uniquement si le formulaire existant propose cette fonctionnalité. Vérifier le type et la taille du fichier.

## 6.2. Modification d'un film

Backend à développer :

- [ ] Récupérer le film.
- [ ] Vérifier son propriétaire.
- [ ] Préremplir les champs du formulaire.
- [ ] Récupérer les catégories.
- [ ] Valider les nouvelles données.
- [ ] Mettre à jour le film.
- [ ] Afficher un message de confirmation.

## 6.3. Gestion des catégories

Backend à développer :

- [ ] Ajouter une catégorie.
- [ ] Vérifier que son nom n'est pas vide.
- [ ] Vérifier qu'elle n'existe pas déjà.
- [ ] Modifier une catégorie.
- [ ] Vérifier que la catégorie existe.
- [ ] Gérer les erreurs de suppression.

Les catégories sont communes à tous les utilisateurs dans la base actuelle.

## 6.4. Profil

Page concernée : `/profil`.

Backend à développer :

- [ ] Récupérer les informations de l'utilisateur connecté.
- [ ] Préremplir le formulaire.
- [ ] Modifier le nom.
- [ ] Modifier le prénom.
- [ ] Modifier l'adresse e-mail.
- [ ] Vérifier que l'e-mail n'est pas déjà utilisé.
- [ ] Enregistrer les modifications.
- [ ] Ne jamais autoriser la modification du rôle depuis cette page.

## 6.5. Changement de mot de passe

Page concernée : formulaire de changement de mot de passe du profil.

Backend à développer :

- [ ] Récupérer l'ancien mot de passe.
- [ ] Vérifier l'ancien mot de passe.
- [ ] Récupérer le nouveau mot de passe.
- [ ] Vérifier sa confirmation si elle existe.
- [ ] Hasher le nouveau mot de passe.
- [ ] Enregistrer le nouveau hash.

## 6.6. Paramètres

Page concernée : `/parametres`.

Backend à développer :

- [ ] Récupérer les paramètres de l'utilisateur connecté.
- [ ] Afficher la langue.
- [ ] Afficher l'état des notifications.
- [ ] Modifier la langue.
- [ ] Modifier les notifications.
- [ ] Enregistrer les modifications dans PARAMETRE.
- [ ] Conserver les paramètres après déconnexion.

---

# BESOIN 7 — SUPPRESSION

## Pages concernées

- [ ] Bibliothèque.
- [ ] Détail d'un film.
- [ ] Corbeille.
- [ ] Liste des catégories.

## 7.1. Suppression logique d'un film

Route concernée : `/film/@id/supprimer`.

Backend à développer :

- [ ] Vérifier que l'utilisateur est connecté.
- [ ] Vérifier que le film lui appartient.
- [ ] Mettre `est_supprime = TRUE`.
- [ ] Enregistrer `date_suppression`.
- [ ] Ne pas supprimer physiquement la ligne.
- [ ] Rediriger vers la bibliothèque.
- [ ] Afficher un message de confirmation.

## 7.2. Restauration

Route concernée : `/corbeille/@id/restaurer`.

Backend à développer :

- [ ] Vérifier que le film appartient à l'utilisateur.
- [ ] Vérifier qu'il est dans la corbeille.
- [ ] Mettre `est_supprime = FALSE`.
- [ ] Remettre `date_suppression = NULL`.
- [ ] Afficher un message de confirmation.

## 7.3. Suppression définitive

Route concernée : `/corbeille/@id/supprimer-definitivement`.

Backend à développer :

- [ ] Vérifier que le film appartient à l'utilisateur.
- [ ] Vérifier qu'il est déjà supprimé.
- [ ] Supprimer définitivement la ligne.
- [ ] Afficher un message de confirmation.

## 7.4. Suppression d'une catégorie

Backend à développer :

- [ ] Vérifier que la catégorie existe.
- [ ] Demander confirmation.
- [ ] Supprimer la catégorie.
- [ ] Grâce à ON DELETE SET NULL, conserver les films associés sans catégorie.
- [ ] Afficher un message de confirmation.

---

# BESOIN 8 — TABLEAU DE BORD

## Pages concernées

- [ ] Dashboard utilisateur (`/dashboard`).
- [ ] Dashboard administrateur si une interface dédiée existe.

## 8.1. Dashboard utilisateur

Backend à développer :

- [ ] Compter le nombre total de films et séries non supprimés.
- [ ] Compter les éléments à regarder.
- [ ] Compter les éléments en cours.
- [ ] Compter les éléments terminés.
- [ ] Récupérer les derniers films ajoutés.
- [ ] Récupérer les éléments récemment modifiés si l'interface le prévoit.
- [ ] Récupérer les statistiques par type.
- [ ] Récupérer les statistiques par catégorie si un graphique existe.
- [ ] Fournir les données aux composants déjà présents.
- [ ] Vérifier que tous les chiffres concernent uniquement l'utilisateur connecté.

## 8.2. Dashboard administrateur

Si une page Dashboard administrateur existe :

- [ ] Compter les utilisateurs.
- [ ] Compter les utilisateurs actifs.
- [ ] Compter les utilisateurs désactivés.
- [ ] Afficher les statistiques globales si elles sont prévues dans l'interface.

Ne pas ajouter de graphiques ou d'indicateurs qui ne sont pas présents dans les pages existantes.

---

# BESOIN 9 — PROFIL ET PARAMETRES

## Pages concernées

- [ ] Profil (`/profil`).
- [ ] Changement de mot de passe.
- [ ] Paramètres (`/parametres`).

Ce besoin est réalisé à travers les formulaires du profil et des paramètres.

### Vérifications supplémentaires

- [ ] Les informations affichées correspondent à l'utilisateur connecté.
- [ ] Les modifications sont enregistrées en base.
- [ ] Les paramètres sont associés au bon utilisateur.
- [ ] Un utilisateur ne peut pas modifier les paramètres d'un autre.
- [ ] Le rôle ne peut pas être modifié depuis le profil.
- [ ] Le changement de mot de passe exige la vérification de l'ancien mot de passe.
- [ ] Les préférences restent enregistrées après déconnexion.

---

# BESOIN 10 — RETOUR UTILISATEUR

## Pages concernées

Toutes les pages comportant une action :

- [ ] Connexion.
- [ ] Inscription.
- [ ] Mot de passe oublié.
- [ ] Dashboard.
- [ ] Bibliothèque.
- [ ] Détail d'un film.
- [ ] Ajout et modification.
- [ ] Catégories.
- [ ] Corbeille.
- [ ] Profil.
- [ ] Paramètres.
- [ ] Gestion des utilisateurs.

## Tâches

- [ ] Afficher un message après une inscription réussie.
- [ ] Afficher un message après une connexion réussie.
- [ ] Afficher un message en cas d'identifiants incorrects.
- [ ] Afficher un message après ajout d'un film.
- [ ] Afficher un message après modification.
- [ ] Afficher un message après suppression.
- [ ] Afficher un message après restauration.
- [ ] Afficher un message après suppression définitive.
- [ ] Afficher un message après modification du profil.
- [ ] Afficher un message après modification des paramètres.
- [ ] Afficher un message après chaque action administrateur.
- [ ] Afficher les erreurs de validation à proximité des champs concernés.
- [ ] Afficher un état vide lorsque la bibliothèque ne contient aucun film.
- [ ] Afficher un état vide lorsque la corbeille est vide.
- [ ] Afficher un état de chargement si une opération le nécessite.
- [ ] Ne jamais afficher directement les erreurs SQL ou les exceptions PHP à l'utilisateur.

Utiliser des messages temporaires en session pour les redirections.

---

# 11. MODIFICATION DES PAGES EXISTANTES

IMPORTANT :
Les pages HTML/CSS sont déjà créées. Il faut uniquement connecter leurs éléments au backend.

Pour chaque page :

- [ ] Remplacer les données fictives par les données provenant de MySQL.
- [ ] Remplacer les valeurs statiques par des variables PHP.
- [ ] Relier les formulaires aux routes POST.
- [ ] Relier les boutons aux bonnes routes.
- [ ] Ajouter les messages de succès et d'erreur.
- [ ] Afficher les états vides.
- [ ] Afficher les données selon le rôle et l'utilisateur connecté.
- [ ] Conserver les classes CSS et la structure visuelle existantes.

Ne pas modifier le design sans nécessité.

---

# 12. MODIFICATION DES ROUTES FLIGHTPHP

Le fichier routes/web.php existe déjà.

Il faut modifier les routes pour qu'elles appellent les méthodes des contrôleurs au lieu de simplement afficher les vues.

## Routes à connecter

### Authentification

- GET /login
- POST /login
- GET /inscription
- POST /inscription
- GET /mot-de-passe-oublie
- POST /mot-de-passe-oublie
- GET /reinitialiser-mot-de-passe
- POST /reinitialiser-mot-de-passe
- POST /deconnexion

### Utilisateur

- GET /profil
- POST /profil
- POST /profil/mot-de-passe
- GET /parametres
- POST /parametres

### Administration

- GET /admin/utilisateurs
- GET /admin/utilisateurs/@id:[0-9]+
- POST /admin/utilisateurs/@id:[0-9]+
- POST /admin/utilisateurs/@id:[0-9]+/desactiver
- POST /admin/utilisateurs/@id:[0-9]+/reactiver

### Films

- GET /dashboard
- GET /bibliotheque
- GET /film/ajouter
- POST /film/ajouter
- GET /film/@id:[0-9]+
- GET /film/@id:[0-9]+/modifier
- POST /film/@id:[0-9]+/modifier
- POST /film/@id:[0-9]+/supprimer

### Catégories

- GET /categories
- POST /categories/ajouter
- POST /categories/@id:[0-9]+/modifier
- POST /categories/@id:[0-9]+/supprimer

### Corbeille

- GET /corbeille
- POST /corbeille/@id:[0-9]+/restaurer
- POST /corbeille/@id:[0-9]+/supprimer-definitivement

## Règles pour les routes

- Les routes doivent appeler les contrôleurs.
- Les routes privées doivent utiliser AuthMiddleware.
- Les routes réservées à l'administration doivent utiliser AdminMiddleware.
- Les pages de connexion et d'inscription doivent utiliser GuestMiddleware si nécessaire.
- Les routes POST doivent vérifier un jeton CSRF.
- Les routes de suppression ne doivent pas utiliser GET.
- Conserver le middleware SecurityHeadersMiddleware.
- Garder le gestionnaire 404 à la fin du fichier.

Exemple de principe :

$router->post('/film/ajouter', function() {
    $controller = new FilmController();
    $controller->store();
});

Adapter cet exemple aux conventions et au système de chargement du projet.

---

# 13. SECURITE ET QUALITE DU BACKEND

- [ ] Utiliser PDO et les requêtes préparées.
- [ ] Utiliser password_hash() pour enregistrer les mots de passe.
- [ ] Utiliser password_verify() pour les connexions.
- [ ] Ne jamais stocker les mots de passe en clair.
- [ ] Ne jamais faire confiance aux identifiants envoyés par le navigateur.
- [ ] Vérifier les droits côté serveur.
- [ ] Vérifier la propriété des films.
- [ ] Vérifier les données reçues des formulaires.
- [ ] Protéger les formulaires contre les requêtes CSRF.
- [ ] Échapper les données affichées dans les vues avec htmlspecialchars().
- [ ] Ne pas afficher les erreurs SQL aux utilisateurs.
- [ ] Utiliser des messages d'erreur compréhensibles.
- [ ] Limiter les tentatives de connexion.
- [ ] Vérifier les fichiers envoyés pour les images.
- [ ] Éviter les doubles soumissions de formulaires.
- [ ] Vérifier que les comptes désactivés ne peuvent plus se connecter.

---

# 14. TESTS FONCTIONNELS

## Authentification

- [ ] Inscription d'un nouvel utilisateur.
- [ ] Inscription avec un e-mail déjà utilisé.
- [ ] Connexion avec des identifiants corrects.
- [ ] Connexion avec un mauvais mot de passe.
- [ ] Déconnexion.
- [ ] Accès au Dashboard sans connexion.
- [ ] Connexion avec un compte désactivé.

## Autorisation

- [ ] Accès à une route administrateur avec un compte normal.
- [ ] Tentative de modification du film d'un autre utilisateur.
- [ ] Tentative de suppression du film d'un autre utilisateur.
- [ ] Tentative d'accès à un profil qui ne lui appartient pas.

## Films

- [ ] Ajouter un film.
- [ ] Ajouter une série.
- [ ] Modifier un film.
- [ ] Consulter un film.
- [ ] Supprimer un film.
- [ ] Restaurer un film.
- [ ] Supprimer définitivement un film.

## Catégories

- [ ] Ajouter une catégorie.
- [ ] Ajouter une catégorie déjà existante.
- [ ] Modifier une catégorie.
- [ ] Supprimer une catégorie.

## Bibliothèque

- [ ] Rechercher un film.
- [ ] Filtrer par catégorie.
- [ ] Filtrer par type.
- [ ] Filtrer par statut.
- [ ] Trier les résultats.
- [ ] Tester la pagination.
- [ ] Vérifier l'affichage d'une liste vide.

## Profil et paramètres

- [ ] Modifier le nom.
- [ ] Modifier le prénom.
- [ ] Modifier l'e-mail.
- [ ] Changer le mot de passe.
- [ ] Modifier la langue.
- [ ] Modifier les notifications.

## Administration

- [ ] Afficher les utilisateurs.
- [ ] Consulter un utilisateur.
- [ ] Désactiver un utilisateur.
- [ ] Réactiver un utilisateur.
- [ ] Vérifier les statistiques administrateur.

---

# 15. REPARTITION DU TRAVAIL

## MAROUANE

Responsable des fonctionnalités liées aux comptes et à l'administration.

- [X] Authentification.
- [X] Inscription.
- [X] Connexion.
- [X] Déconnexion.
- [X] Mot de passe oublié.
- [ ] Autorisation et rôles.
- [X] Middleware d'authentification.
- [X] Middleware administrateur.
- [X] Profil.
- [X] Changement de mot de passe.
- [X] Paramètres.
- [ ] Gestion des utilisateurs.
- [ ] Désactivation et réactivation des comptes.

## IDEALY

Responsable des fonctionnalités liées aux films et à la bibliothèque.

- [X] Connexion PDO et vérification de la base.
- [X] Modèle Film.
- [X] Modèle Catégorie.
- [X] Bibliothèque.
- [X] Recherche et filtres.
- [ ] Tri et pagination.
- [X] Détail d'un film.
- [X] Ajout d'un film.
- [X] Modification d'un film.
- [ ] Suppression logique.
- [ ] Corbeille.
- [ ] Restauration.
- [ ] Suppression définitive.
- [ ] Gestion des catégories.
- [ ] Dashboard utilisateur.

## TRAVAIL COMMUN

- [X] Vérifier la structure de la base.
- [X] Définir les conventions de nommage.
- [X] Connecter les routes aux contrôleurs.
- [X] Tester les fonctionnalités ensemble.
- [ ] Vérifier les accès et les droits.
- [ ] Corriger les erreurs d'intégration.

---

# 16. ORDRE DE REALISATION CONSEILLE

1. Connexion MySQL et PDO.
2. Organisation des modèles et contrôleurs.
3. Inscription et connexion.
4. Sessions et middlewares.
5. Autorisation.
6. Ajout et affichage des films.
7. Bibliothèque, recherche et filtres.
8. Détail et modification des films.
9. Catégories.
10. Suppression et corbeille.
11. Dashboard.
12. Profil et paramètres.
13. Gestion des utilisateurs.
14. Messages de retour utilisateur.
15. Tests complets.

---

# REGLE FINALE

Le projet possède déjà ses interfaces.

Le travail consiste à rendre chaque page réellement fonctionnelle grâce à FlightPHP et MySQL.

Chaque fonctionnalité doit être reliée à :

- Une route.
- Un contrôleur.
- Un modèle si nécessaire.
- Une requête SQL.
- Une vue existante.
- Une vérification de sécurité.
- Un retour utilisateur.

Ne pas inventer de nouvelles fonctionnalités et ne pas compliquer inutilement la logique métier.
