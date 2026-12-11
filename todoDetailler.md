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

- [X] Page Connexion (`/login`)
- [X] Page Inscription (`/inscription`)
- [X] Page Mot de passe oublié (`/mot-de-passe-oublie`)
- [X] Page Réinitialisation du mot de passe (`/reinitialiser-mot-de-passe`)

## 1.1. Inscription

Fichier concerné : page Inscription.

Backend à développer :

- [X] Récupérer le nom.
- [X] Récupérer le prénom.
- [X] Récupérer l'adresse e-mail.
- [X] Récupérer le mot de passe.
- [X] Vérifier que les champs obligatoires sont remplis.
- [X] Vérifier le format de l'adresse e-mail.
- [X] Vérifier que l'adresse e-mail n'existe pas déjà.
- [X] Vérifier la confirmation du mot de passe si ce champ existe.
- [X] Hasher le mot de passe avec `password_hash()`.
- [X] Insérer l'utilisateur dans UTILISATEUR.
- [X] Créer automatiquement ses paramètres dans PARAMETRE.
- [ ] Connecter automatiquement l'utilisateur après inscription si le fonctionnement prévu le demande.
- [X] Rediriger vers la page Dashboard.
- [X] Afficher un message de succès ou d'erreur.

## 1.2. Connexion

Fichier concerné : page Connexion.

Backend à développer :

- [X] Récupérer l'adresse e-mail et le mot de passe.
- [ ] Rechercher l'utilisateur par e-mail.
- [ ] Vérifier le mot de passe avec `password_verify()`.
- [X] Vérifier que le compte est actif.
- [X] Créer la session utilisateur.
- [X] Régénérer l'identifiant de session après connexion.
- [X] Enregistrer dans la session l'identifiant, le nom, le prénom et le rôle.
- [X] Rediriger l'administrateur vers son espace.
- [X] Rediriger l'utilisateur normal vers son Dashboard.
- [X] Afficher un message si la connexion échoue.

## 1.3. Déconnexion

Route concernée : `/deconnexion`.

Backend à développer :

- [X] Détruire la session.
- [X] Supprimer les données de session.
- [X] Détruire le cookie de session si nécessaire.
- [X] Rediriger vers la page Connexion.

La déconnexion doit être effectuée avec une requête POST.

## 1.4. Mot de passe oublié

Pages concernées :

- Mot de passe oublié.
- Réinitialisation du mot de passe.

Backend à développer :

- [X] Recevoir l'adresse e-mail.
- [X] Vérifier si un compte correspond.
- [ ] Prévoir un mécanisme sécurisé de réinitialisation avec un jeton temporaire.
- [ ] Vérifier l'expiration du jeton.
- [X] Autoriser la définition d'un nouveau mot de passe.
- [X] Hasher le nouveau mot de passe.
- [ ] Invalider le jeton après utilisation.

Si l'envoi d'e-mails n'est pas encore configuré, préparer le fonctionnement sans prétendre qu'un e-mail a été envoyé.

---

# BESOIN 2 — AUTORISATION

## Pages concernées

- [X] Toutes les pages accessibles après connexion.
- [X] Dashboard administrateur.
- [X] Gestion des utilisateurs.
- [X] Profil.
- [X] Bibliothèque.
- [X] Détail d'un film.
- [X] Formulaires d'ajout et de modification.
- [X] Catégories.
- [ ] Corbeille.

## Tâches

- [X] Vérifier qu'un utilisateur est connecté avant d'accéder aux pages privées.
- [X] Empêcher un visiteur d'accéder au Dashboard.
- [X] Empêcher un utilisateur connecté d'accéder aux pages de connexion et d'inscription si cela est prévu.
- [X] Vérifier le rôle ADMIN pour les routes administrateur.
- [X] Empêcher un utilisateur normal d'accéder à la gestion des utilisateurs.
- [X] Vérifier que chaque film appartient à l'utilisateur connecté.
- [X] Vérifier la propriété d'un film avant modification.
- [ ] Vérifier la propriété d'un film avant suppression.
- [ ] Vérifier la propriété d'un film avant restauration.
- [ ] Ne jamais faire confiance à un identifiant utilisateur envoyé par le formulaire.
- [X] Récupérer l'identifiant utilisateur depuis la session.

Règle importante :

Un utilisateur ne doit jamais pouvoir consulter, modifier ou supprimer le film d'un autre utilisateur simplement en changeant son identifiant dans l'URL.

---

# BESOIN 3 — NAVIGATION

## Pages concernées

- [X] Accueil (`/`)
- [X] Dashboard (`/dashboard`)
- [X] Bibliothèque (`/bibliotheque`)
- [X] Détail d'un film (`/film/@id`)
- [X] Pages de connexion et inscription.
- [X] Pages administrateur.
- [X] Page 404.

## Tâches

- [ ] Faire fonctionner toutes les routes existantes.
- [ ] Vérifier que chaque lien mène vers une page existante.
- [X] Rediriger `/` vers le Dashboard si l'utilisateur est connecté.
- [X] Afficher l'accueil public aux visiteurs ; rediriger les connectes vers `/dashboard`.
- [ ] Adapter les redirections selon le rôle.
- [ ] Afficher un menu adapté à l'administrateur ou à l'utilisateur.
- [X] Conserver les filtres et recherches lors des retours vers la bibliothèque.
- [X] Gérer les identifiants inexistants.
- [X] Afficher la page 404 pour les routes inconnues.

---

# BESOIN 4 — LISTE

## Pages concernées

- [X] Bibliothèque (`/bibliotheque`)
- [X] Liste des catégories (`/categories`)
- [X] Liste des utilisateurs (`/admin/utilisateurs`)
- [X] Corbeille (`/corbeille`)

## 4.1. Bibliothèque

Backend à développer :

- [X] Récupérer les films de l'utilisateur connecté.
- [ ] Exclure les films supprimés.
- [X] Afficher les films et les séries.
- [X] Récupérer le nom de la catégorie associée.
- [X] Ajouter une recherche par titre.
- [X] Ajouter un filtre par type FILM ou SERIE.
- [X] Ajouter un filtre par statut.
- [X] Ajouter un filtre par catégorie.
- [X] Ajouter un tri par titre, année ou date d'ajout.
- [X] Ajouter une pagination.
- [X] Afficher un message si aucun film n'est disponible.

## 4.2. Liste des catégories

Backend à développer :

- [X] Récupérer toutes les catégories.
- [X] Afficher le nombre de films associés si l'interface le prévoit.
- [ ] Préparer les actions de modification et suppression.
- [X] Gérer le cas d'une liste vide.

## 4.3. Liste des utilisateurs

Page concernée : `/admin/utilisateurs`.

Backend à développer :

- [X] Vérifier le rôle ADMIN.
- [X] Récupérer les utilisateurs.
- [X] Afficher leur nom et prénom.
- [X] Afficher leur e-mail.
- [X] Afficher leur rôle.
- [X] Afficher leur état actif ou désactivé.
- [X] Ajouter une recherche.
- [X] Ajouter une pagination si nécessaire.

## 4.4. Corbeille

Backend à développer :

- [ ] Récupérer les films dont `est_supprime = TRUE`.
- [ ] Afficher uniquement les films de l'utilisateur connecté.
- [ ] Afficher leur date de suppression.
- [ ] Préparer les actions de restauration et de suppression définitive.

---

# BESOIN 5 — DETAIL

## Pages concernées

- [X] Détail d'un film (`/film/@id`).
- [X] Détail d'un utilisateur (`/admin/utilisateurs/@id`).

## 5.1. Détail d'un film

Backend à développer :

- [X] Récupérer le film à partir de son identifiant.
- [X] Vérifier qu'il appartient à l'utilisateur connecté.
- [X] Récupérer son titre.
- [X] Récupérer sa description.
- [X] Récupérer son image.
- [X] Récupérer son année.
- [X] Récupérer son type.
- [X] Récupérer son statut.
- [X] Récupérer sa note.
- [X] Récupérer sa catégorie.
- [X] Afficher les informations dans la page existante.
- [ ] Préparer les actions Modifier et Supprimer.
- [X] Afficher une erreur si le film n'existe pas.

## 5.2. Détail d'un utilisateur

Page concernée : `/admin/utilisateurs/@id`.

Backend à développer :

- [X] Vérifier que l'utilisateur connecté est ADMIN.
- [X] Récupérer les informations de l'utilisateur sélectionné.
- [X] Afficher ses informations principales.
- [X] Afficher son rôle.
- [X] Afficher son état.
- [ ] Préparer les actions Désactiver et Réactiver.

---

# BESOIN 6 — FORMULAIRE

## Pages concernées

- [X] Ajout d'un film (`/film/ajouter`).
- [X] Modification d'un film (`/film/@id/modifier`).
- [X] Ajout d'une catégorie (`/categories/ajouter`).
- [ ] Modification d'une catégorie.
- [X] Profil (`/profil`).
- [X] Changement de mot de passe.
- [X] Paramètres (`/parametres`).

## 6.1. Ajout d'un film

Backend à développer :

- [X] Récupérer les catégories depuis la base.
- [X] Remplir le menu déroulant des catégories.
- [X] Récupérer les champs du formulaire.
- [X] Vérifier le titre.
- [X] Vérifier l'année si elle est renseignée.
- [X] Vérifier la note entre 0 et 10.
- [X] Vérifier le type FILM ou SERIE.
- [X] Vérifier le statut.
- [X] Vérifier que la catégorie existe.
- [X] Associer automatiquement le film à l'utilisateur connecté.
- [X] Insérer le film dans FILM.
- [X] Rediriger vers la bibliothèque ou le détail.
- [X] Afficher un message de confirmation.

Pour l'image, gérer l'upload uniquement si le formulaire existant propose cette fonctionnalité. Vérifier le type et la taille du fichier.

## 6.2. Modification d'un film

Backend à développer :

- [X] Récupérer le film.
- [X] Vérifier son propriétaire.
- [X] Préremplir les champs du formulaire.
- [X] Récupérer les catégories.
- [X] Valider les nouvelles données.
- [X] Mettre à jour le film.
- [X] Afficher un message de confirmation.

## 6.3. Gestion des catégories

Backend à développer :

- [X] Ajouter une catégorie.
- [X] Vérifier que son nom n'est pas vide.
- [X] Vérifier qu'elle n'existe pas déjà.
- [ ] Modifier une catégorie.
- [X] Vérifier que la catégorie existe.
- [ ] Gérer les erreurs de suppression.

Les catégories sont communes à tous les utilisateurs dans la base actuelle.

## 6.4. Profil

Page concernée : `/profil`.

Backend à développer :

- [X] Récupérer les informations de l'utilisateur connecté.
- [X] Préremplir le formulaire.
- [X] Modifier le nom.
- [X] Modifier le prénom.
- [X] Modifier l'adresse e-mail.
- [X] Vérifier que l'e-mail n'est pas déjà utilisé.
- [X] Enregistrer les modifications.
- [X] Ne jamais autoriser la modification du rôle depuis cette page.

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

- [X] Vérifier que l'utilisateur est connecté.
- [X] Vérifier que le film lui appartient.
- [ ] Mettre `est_supprime = TRUE`.
- [ ] Enregistrer `date_suppression`.
- [ ] Ne pas supprimer physiquement la ligne.
- [X] Rediriger vers la bibliothèque.
- [X] Afficher un message de confirmation.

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

- [X] Dashboard utilisateur (`/dashboard`).
- [X] Dashboard administrateur si une interface dédiée existe.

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

- [X] Les informations affichées correspondent à l'utilisateur connecté.
- [X] Les modifications sont enregistrées en base.
- [X] Les paramètres sont associés au bon utilisateur.
- [X] Un utilisateur ne peut pas modifier les paramètres d'un autre.
- [X] Le rôle ne peut pas être modifié depuis le profil.
- [X] Le changement de mot de passe exige la vérification de l'ancien mot de passe.
- [X] Les préférences restent enregistrées après déconnexion.

---

# BESOIN 10 — RETOUR UTILISATEUR

## Pages concernées

Toutes les pages comportant une action :

- [X] Connexion.
- [X] Inscription.
- [X] Mot de passe oublié.
- [X] Dashboard.
- [X] Bibliothèque.
- [X] Détail d'un film.
- [X] Ajout et modification.
- [X] Catégories.
- [X] Corbeille.
- [X] Profil.
- [X] Paramètres.
- [X] Gestion des utilisateurs.

## Tâches

- [X] Afficher un message après une inscription réussie.
- [X] Afficher un message après une connexion réussie.
- [X] Afficher un message en cas d'identifiants incorrects.
- [X] Afficher un message après ajout d'un film.
- [X] Afficher un message après modification.
- [ ] Afficher un message après suppression.
- [ ] Afficher un message après restauration.
- [ ] Afficher un message après suppression définitive.
- [X] Afficher un message après modification du profil.
- [X] Afficher un message après modification des paramètres.
- [ ] Afficher un message après chaque action administrateur.
- [X] Afficher les erreurs de validation à proximité des champs concernés.
- [X] Afficher un état vide lorsque la bibliothèque ne contient aucun film.
- [X] Afficher un état vide lorsque la corbeille est vide.
- [ ] Afficher un état de chargement si une opération le nécessite.
- [X] Ne jamais afficher directement les erreurs SQL ou les exceptions PHP à l'utilisateur.

Utiliser des messages temporaires en session pour les redirections.

---

# 11. MODIFICATION DES PAGES EXISTANTES

IMPORTANT :
Les pages HTML/CSS sont déjà créées. Il faut uniquement connecter leurs éléments au backend.

Pour chaque page :

- [X] Remplacer les données fictives par les données provenant de MySQL.
- [X] Remplacer les valeurs statiques par des variables PHP.
- [X] Relier les formulaires aux routes POST.
- [X] Relier les boutons aux bonnes routes.
- [X] Ajouter les messages de succès et d'erreur.
- [X] Afficher les états vides.
- [X] Afficher les données selon le rôle et l'utilisateur connecté.
- [X] Conserver les classes CSS et la structure visuelle existantes.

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

- [X] Utiliser PDO et les requêtes préparées.
- [X] Utiliser password_hash() pour enregistrer les mots de passe.
- [X] Utiliser password_verify() pour les connexions.
- [X] Ne jamais stocker les mots de passe en clair.
- [X] Ne jamais faire confiance aux identifiants envoyés par le navigateur.
- [X] Vérifier les droits côté serveur.
- [X] Vérifier la propriété des films.
- [X] Vérifier les données reçues des formulaires.
- [ ] Protéger les formulaires contre les requêtes CSRF.
- [ ] Échapper les données affichées dans les vues avec htmlspecialchars().
- [X] Ne pas afficher les erreurs SQL aux utilisateurs.
- [X] Utiliser des messages d'erreur compréhensibles.
- [X] Limiter les tentatives de connexion.
- [X] Vérifier les fichiers envoyés pour les images.
- [X] Éviter les doubles soumissions de formulaires.
- [X] Vérifier que les comptes désactivés ne peuvent plus se connecter.

---

# 14. TESTS FONCTIONNELS

## Authentification

- [X] Inscription d'un nouvel utilisateur.
- [X] Inscription avec un e-mail déjà utilisé.
- [X] Connexion avec des identifiants corrects.
- [X] Connexion avec un mauvais mot de passe.
- [X] Déconnexion.
- [X] Accès au Dashboard sans connexion.
- [X] Connexion avec un compte désactivé.

## Autorisation

- [X] Accès à une route administrateur avec un compte normal.
- [X] Tentative de modification du film d'un autre utilisateur.
- [X] Tentative de suppression du film d'un autre utilisateur.
- [X] Tentative d'accès à un profil qui ne lui appartient pas.

## Films

- [X] Ajouter un film.
- [X] Ajouter une série.
- [X] Modifier un film.
- [X] Consulter un film.
- [ ] Supprimer un film.
- [ ] Restaurer un film.
- [ ] Supprimer définitivement un film.

## Catégories

- [X] Ajouter une catégorie.
- [X] Ajouter une catégorie déjà existante.
- [X] Modifier une catégorie.
- [ ] Supprimer une catégorie.

## Bibliothèque

- [X] Rechercher un film.
- [X] Filtrer par catégorie.
- [X] Filtrer par type.
- [X] Filtrer par statut.
- [X] Trier les résultats.
- [X] Tester la pagination.
- [X] Vérifier l'affichage d'une liste vide.

## Profil et paramètres

- [X] Modifier le nom.
- [X] Modifier le prénom.
- [X] Modifier l'e-mail.
- [X] Changer le mot de passe.
- [ ] Modifier la langue.
- [X] Modifier les notifications.

## Administration

- [X] Afficher les utilisateurs.
- [X] Consulter un utilisateur.
- [X] Désactiver un utilisateur.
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
- [X] Autorisation et rôles.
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
