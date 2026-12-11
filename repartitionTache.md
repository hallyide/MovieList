# TODO – MOVIELIST

## Binome et ETU

| Membre | Role | ETU |
|---|---|---|
| hallyide (Idealy) | Binome 1 | ETU004269 |
| Randriambola Mamisoa | Binome 2 / compte GitHub | ETU003339 |

## Finalisation du backend et de la logique métier

### 0. OBJECTIF DU TRAVAIL

Les interfaces sont déjà développées :
- Pages HTML/PHP.
- CSS.
- JavaScript.
- Formulaires.
- Tableaux et cartes.
- Menus et navigation.

Il ne faut donc pas recommencer le frontend.

Le travail restant consiste à :
1. Connecter l'application à la base de données MySQL.
2. Remplacer les données fictives dans les vues par les données réelles.
3. Ajouter les traitements PHP derrière chaque formulaire et chaque bouton.
4. Protéger les routes selon le rôle de l'utilisateur.
5. Gérer les sessions.
6. Ajouter les validations côté serveur.
7. Gérer les messages de succès et d'erreur.
8. Vérifier que les 10 besoins fondamentaux sont fonctionnels.

Technologies :
- PHP
- FlightPHP
- MySQL
- PDO
- HTML/CSS/JavaScript déjà existants

IMPORTANT :
Les vues doivent principalement afficher les données reçues depuis les routes. La logique métier et les requêtes SQL doivent être placées dans des fichiers dédiés, et non directement dans les vues.

---

# 1. PRÉPARATION DU BACKEND

## 1.1. Connexion MySQL

- [ ] Vérifier que MySQL fonctionne.
- [ ] Vérifier que l'extension PHP `pdo_mysql` est installée.
- [ ] Configurer les paramètres MySQL dans `config.php`.
- [ ] Utiliser PDO pour toutes les requêtes SQL.
- [ ] Configurer PDO avec :
  - ERRMODE_EXCEPTION.
  - FETCH_ASSOC.
  - EMULATE_PREPARES désactivé.
- [ ] Initialiser la connexion PDO une seule fois au démarrage de Flight.
- [ ] Rendre la connexion accessible aux routes et aux modèles via Flight.
- [ ] Tester la connexion avec une requête `SELECT DATABASE()`.

Ne pas créer une nouvelle connexion PDO à chaque requête SQL.

## 1.2. Organisation des fichiers backend

Créer une organisation similaire à celle-ci :

```text
app/
├── config/
│   └── config.php
│
├── controllers/
│   ├── AuthController.php
│   ├── UtilisateurController.php
│   ├── FilmController.php
│   ├── CategorieController.php
│   ├── DashboardController.php
│   └── CorbeilleController.php
│
├── models/
│   ├── UtilisateurModel.php
│   ├── ParametreModel.php
│   ├── FilmModel.php
│   └── CategorieModel.php
│
├── middlewares/
│   ├── SecurityHeadersMiddleware.php
│   ├── AuthMiddleware.php
│   ├── GuestMiddleware.php
│   └── AdminMiddleware.php
│
├── helpers/
│   ├── SessionHelper.php
│   ├── FlashHelper.php
│   └── ValidationHelper.php
│
├── views/
│   └── ... (pages déjà créées)
│
└── routes/
    └── web.php
```

Les modèles s'occupent des interactions avec MySQL.

Les contrôleurs s'occupent des traitements :
- Récupération des données envoyées.
- Validation.
- Appel des modèles.
- Préparation des données à transmettre aux vues.
- Redirection après traitement.

Les middlewares contrôlent les accès aux routes.

Les helpers regroupent les petites fonctions communes.

---

# 2. BESOIN 1/10 : AUTHENTIFICATION

Responsable : MAROUANE (Randriambola Mamisoa, ETU003339)

Pages existantes :
- `authentification/login.php`
- `authentification/register.php`
- `authentification/forgot_password.php`
- `authentification/reset_password.php`

## 2.1. Inscription

Route :
- GET `/inscription`
- POST `/inscription`

Traitements à réaliser :

- [ ] Récupérer les informations envoyées par le formulaire.
- [ ] Vérifier que les champs obligatoires sont remplis.
- [ ] Vérifier le format de l'adresse e-mail.
- [ ] Vérifier que l'e-mail n'existe pas déjà.
- [ ] Vérifier la confirmation du mot de passe si le formulaire la contient.
- [ ] Vérifier la longueur minimale du mot de passe.
- [ ] Hasher le mot de passe avec `password_hash()`.
- [ ] Insérer le nouvel utilisateur dans MySQL.
- [ ] Attribuer automatiquement le rôle `UTILISATEUR`.
- [ ] Créer ses paramètres par défaut.
- [ ] Rediriger vers la connexion avec un message de succès.

IMPORTANT :
Le rôle ne doit jamais être récupéré depuis le formulaire d'inscription. Un utilisateur ne doit pas pouvoir s'inscrire lui-même en ADMIN.

## 2.2. Connexion

Route :
- GET `/login`
- POST `/login`

- [ ] Récupérer l'e-mail et le mot de passe.
- [ ] Rechercher l'utilisateur par son e-mail.
- [ ] Vérifier le mot de passe avec `password_verify()`.
- [ ] Vérifier que le compte est actif.
- [ ] Refuser la connexion si les informations sont incorrectes.
- [ ] Afficher un message générique en cas d'erreur.
- [ ] Créer la session utilisateur.
- [ ] Stocker dans la session :
  - ID utilisateur.
  - Nom.
  - Prénom.
  - E-mail.
  - Rôle.
- [ ] Régénérer l'identifiant de session après connexion.
- [ ] Rediriger vers `/dashboard`.

Ne jamais stocker le mot de passe dans la session.

## 2.3. Déconnexion

Route :
- GET ou POST `/deconnexion`

- [ ] Vérifier que l'utilisateur est connecté.
- [ ] Détruire les données de session.
- [ ] Supprimer le cookie de session si nécessaire.
- [ ] Détruire la session PHP.
- [ ] Rediriger vers `/login`.

Il est préférable d'utiliser POST pour la déconnexion et de protéger cette action contre les requêtes CSRF.

## 2.4. Mot de passe oublié

Routes :
- GET `/mot-de-passe-oublie`
- POST `/mot-de-passe-oublie`

- [ ] Récupérer l'adresse e-mail.
- [ ] Vérifier le format.
- [ ] Rechercher l'utilisateur.
- [ ] Générer un jeton de réinitialisation aléatoire.
- [ ] Enregistrer son empreinte en base de données avec une date d'expiration.
- [ ] Prévoir l'envoi d'un lien de réinitialisation par e-mail.
- [ ] Afficher un message générique pour ne pas révéler si un compte existe.

Pour une version locale sans service d'e-mail, prévoir un mécanisme de test clairement séparé de la version finale.

## 2.5. Réinitialisation du mot de passe

Routes :
- GET `/reinitialiser-mot-de-passe`
- POST `/reinitialiser-mot-de-passe`

- [ ] Récupérer le jeton.
- [ ] Vérifier qu'il existe.
- [ ] Vérifier qu'il n'est pas expiré.
- [ ] Vérifier que le nouveau mot de passe est valide.
- [ ] Hasher le nouveau mot de passe.
- [ ] Mettre à jour le mot de passe de l'utilisateur.
- [ ] Invalider le jeton.
- [ ] Rediriger vers `/login`.

---

# 3. BESOIN 2/10 : AUTORISATION

Responsable : MAROUANE (ETU003339)

Objectif : empêcher un utilisateur d'accéder aux pages ou aux données auxquelles il n'a pas droit.

Rôles :
- ADMIN
- UTILISATEUR

## 3.1. AuthMiddleware

Verifie le 11/12/2026 ; commit 3aba13f (auteur configure : ETU003339).


- [x] Vérifier si une session utilisateur existe.
- [x] Si aucune session n'existe, rediriger vers `/login`.
- [x] Protéger les pages nécessitant une connexion.
- [x] Empêcher l'accès direct à une URL protégée.

## 3.2. GuestMiddleware

- [x] Autoriser uniquement les visiteurs non connectés.
- [x] Empêcher un utilisateur connecté de revenir sur `/login` ou `/inscription`.
- [x] Rediriger les utilisateurs connectés vers `/dashboard`.

## 3.3. AdminMiddleware

- [x] Vérifier que l'utilisateur est connecté.
- [x] Vérifier que son rôle est `ADMIN`.
- [x] Refuser l'accès aux utilisateurs classiques.
- [x] Protéger toutes les routes `/admin/...`.

## 3.4. Contrôle de propriété des données

C'est un point très important.

Un utilisateur ne doit pouvoir consulter, modifier ou supprimer que ses propres films.

Exemple :

Lorsqu'on consulte `/film/15`, ne pas faire uniquement :

```sql
SELECT * FROM FILM WHERE id = 15;
```

Faire plutôt :

```sql
SELECT *
FROM FILM
WHERE id = :id
AND id_utilisateur = :id_utilisateur
AND est_supprime = 0;
```

- [ ] Vérifier la propriété lors de l'affichage du détail.
- [ ] Vérifier la propriété lors de la modification.
- [ ] Vérifier la propriété lors de la suppression.
- [ ] Vérifier la propriété lors de la restauration.
- [ ] Vérifier la propriété lors de la suppression définitive.

Ne jamais considérer qu'un identifiant reçu dans l'URL donne automatiquement le droit d'accéder à l'enregistrement.

---

# 4. BESOIN 3/10 : NAVIGATION

Responsables : MAROUANE + IDEALY

Les pages et les menus existent déjà.

Il reste à connecter correctement les routes.

## 4.1. Navigation générale

- [x] Vérifier que `/` redirige vers `/dashboard` si connecté.
- [x] Afficher l’accueil public aux visiteurs et proposer `/login` et `/inscription`.
- [ ] Vérifier tous les liens du menu.
- [ ] Vérifier les liens de retour.
- [ ] Vérifier les redirections après chaque formulaire.
- [ ] Vérifier les URLs contenant des identifiants.
- [ ] Vérifier que les pages inexistantes affichent la 404.

## 4.2. Navigation selon le rôle

- [ ] Afficher les liens administrateur uniquement aux ADMIN.
- [ ] Masquer les liens d'administration aux UTILISATEUR.
- [ ] Conserver les contrôles d'autorisation côté serveur.
- [ ] Alimenter le nom et le rôle affichés dans le layout depuis la session.

ATTENTION :
Masquer un lien dans le menu ne suffit pas. Les routes doivent également être protégées.

---

# 5. BESOIN 4/10 : LISTE

Responsable : IDEALY

Page :
- `film/bibliotheque.php`

Objectif : afficher les films et séries de l'utilisateur connecté.

## 5.1. Récupération des films

- [ ] Supprimer les tableaux de données fictives dans la vue.
- [ ] Récupérer les films depuis MySQL.
- [ ] Afficher uniquement les films de l'utilisateur connecté.
- [ ] Exclure les films supprimés.
- [ ] Récupérer le nom de la catégorie avec une jointure SQL.
- [ ] Afficher les informations dans les cartes ou tableaux existants.

Exemple de requête :

```sql
SELECT
    f.*,
    c.nom AS categorie
FROM FILM f
LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
WHERE f.id_utilisateur = :id_utilisateur
AND f.est_supprime = 0
ORDER BY f.date_creation DESC;
```

## 5.2. Recherche

- [ ] Récupérer le texte de recherche.
- [ ] Rechercher par titre.
- [ ] Utiliser une requête préparée.
- [ ] Conserver le texte recherché dans le champ de recherche.
- [ ] Afficher un message si aucun résultat n'est trouvé.

## 5.3. Filtres

- [ ] Filtrer par type : FILM ou SERIE.
- [ ] Filtrer par statut :
  - A_REGARDER.
  - EN_COURS.
  - TERMINE.
- [ ] Filtrer par catégorie.
- [ ] Permettre de combiner les filtres.
- [ ] Vérifier que les filtres ne permettent pas d'accéder aux données d'autres utilisateurs.

## 5.4. Tri et pagination

- [ ] Ajouter le tri par titre.
- [ ] Ajouter le tri par année.
- [ ] Ajouter le tri par date d'ajout.
- [ ] Ajouter la pagination.
- [ ] Limiter le nombre de résultats par page.
- [ ] Conserver les filtres et la recherche lors du changement de page.

Ne pas charger toute la bibliothèque si elle contient beaucoup de données.

---

# 6. BESOIN 5/10 : DÉTAIL

Responsable : IDEALY

Page :
- `film/detail.php`

Route :
- GET `/film/@id`

- [ ] Récupérer l'identifiant du film depuis l'URL.
- [ ] Rechercher le film dans MySQL.
- [ ] Vérifier qu'il appartient à l'utilisateur connecté.
- [ ] Vérifier qu'il n'est pas supprimé.
- [ ] Récupérer sa catégorie.
- [ ] Afficher toutes les informations disponibles :
  - Titre.
  - Description.
  - Type.
  - Année.
  - Catégorie.
  - Statut.
  - Note personnelle.
  - Date d'ajout.
  - Date de modification.
- [ ] Afficher les actions possibles.
- [ ] Ajouter un lien de retour vers la bibliothèque.
- [ ] Afficher une page 404 si le film n'existe pas ou n'est pas accessible.

Ne pas afficher les informations d'un autre utilisateur.

---

# 7. BESOIN 6/10 : FORMULAIRE

Responsable : IDEALY

Page :
- `film/form.php`

Routes :
- GET `/film/ajouter`
- POST `/film/ajouter`
- GET `/film/@id/modifier`
- POST `/film/@id/modifier`

## 7.1. Ajout d'un film ou d'une série

- [ ] Récupérer les catégories depuis MySQL.
- [ ] Alimenter automatiquement la liste déroulante des catégories.
- [ ] Récupérer les données du formulaire.
- [ ] Vérifier le titre.
- [ ] Vérifier le type.
- [ ] Vérifier le statut.
- [ ] Vérifier l'année.
- [ ] Vérifier que la note est comprise entre 0 et 10.
- [ ] Vérifier que la catégorie existe.
- [ ] Insérer les données en base.
- [ ] Associer automatiquement le film à l'utilisateur connecté.
- [ ] Définir `est_supprime = 0`.
- [ ] Définir les dates de création et de modification.
- [ ] Rediriger vers la bibliothèque avec un message de succès.

L'identifiant utilisateur ne doit pas être envoyé librement par le formulaire. Il doit provenir de la session.

## 7.2. Modification

- [ ] Récupérer le film à modifier.
- [ ] Vérifier qu'il appartient à l'utilisateur connecté.
- [ ] Charger ses informations dans les champs du formulaire.
- [ ] Charger les catégories existantes.
- [ ] Valider les nouvelles valeurs côté serveur.
- [ ] Mettre à jour uniquement les champs autorisés.
- [ ] Actualiser la date de modification.
- [ ] Rediriger vers le détail du film.

Ne pas permettre à un utilisateur de modifier :
- L'identifiant du propriétaire.
- Le rôle d'un utilisateur.
- Les informations internes de suppression.

---

# 8. BESOIN 7/10 : SUPPRESSION ET CORBEILLE

Responsable : IDEALY

Pages :
- `corbeille/index.php`

Routes :
- POST `/film/@id/supprimer`
- POST `/corbeille/@id/restaurer`
- POST `/corbeille/@id/supprimer-definitivement`

## 8.1. Suppression logique

- [ ] Vérifier que le film existe.
- [ ] Vérifier qu'il appartient à l'utilisateur connecté.
- [ ] Demander confirmation dans l'interface.
- [ ] Mettre `est_supprime = 1`.
- [ ] Enregistrer `date_suppression`.
- [ ] Ne pas supprimer physiquement l'enregistrement.
- [ ] Rediriger vers la bibliothèque.

## 8.2. Affichage de la corbeille

- [ ] Récupérer uniquement les films supprimés de l'utilisateur connecté.
- [ ] Afficher leur titre.
- [ ] Afficher leur type.
- [ ] Afficher leur date de suppression.
- [ ] Afficher les actions de restauration et de suppression définitive.
- [ ] Afficher un message si la corbeille est vide.

## 8.3. Restauration

- [ ] Vérifier que le film appartient à l'utilisateur connecté.
- [ ] Vérifier qu'il est bien supprimé.
- [ ] Mettre `est_supprime = 0`.
- [ ] Mettre `date_suppression = NULL`.
- [ ] Rediriger vers la corbeille avec un message de succès.

## 8.4. Suppression définitive

- [ ] Demander une confirmation.
- [ ] Vérifier les droits.
- [ ] Vérifier que le film est bien dans la corbeille.
- [ ] Supprimer définitivement l'enregistrement.
- [ ] Rediriger vers la corbeille.

Attention aux données liées : vérifier les clés étrangères et les éventuelles dépendances avant de supprimer définitivement.

---

# 9. BESOIN 8/10 : TABLEAU DE BORD

Responsables : IDEALY

Page :
- `film/dashboard.php`

Route :
- GET `/dashboard`

Objectif : remplacer les chiffres fictifs par des statistiques réelles.

## 9.1. Statistiques

- [ ] Compter le nombre total de films et séries actifs.
- [ ] Compter le nombre de films.
- [ ] Compter le nombre de séries.
- [ ] Compter les éléments à regarder.
- [ ] Compter les éléments en cours.
- [ ] Compter les éléments terminés.

Toutes les statistiques doivent concerner uniquement l'utilisateur connecté et exclure les éléments supprimés.

## 9.2. Derniers ajouts

- [ ] Récupérer les derniers films ajoutés.
- [ ] Limiter le nombre de résultats.
- [ ] Afficher les cartes déjà présentes dans l'interface.
- [ ] Permettre d'ouvrir le détail.

## 9.3. Répartition

- [ ] Calculer le nombre de films par statut.
- [ ] Calculer le nombre de films par catégorie.
- [ ] Alimenter les graphiques existants avec ces données si l'interface en possède.

Ne pas ajouter de calculs complexes ou de graphiques inutiles.

---

# 10. BESOIN 9/10 : PROFIL ET PARAMÈTRES

Responsable : MAROUANE

Pages :
- `utilisateur/profil.php`
- `utilisateur/parametres.php`

## 10.1. Profil

Route :
- GET `/profil`
- POST `/profil`

- [ ] Récupérer les informations de l'utilisateur connecté.
- [ ] Afficher son nom.
- [ ] Afficher son prénom.
- [ ] Afficher son adresse e-mail.
- [ ] Permettre la modification des informations autorisées.
- [ ] Vérifier les champs envoyés.
- [ ] Vérifier l'unicité de l'e-mail si celui-ci peut être modifié.
- [ ] Mettre à jour la base.
- [ ] Actualiser les informations de session.
- [ ] Afficher un message de succès.

Ne jamais autoriser la modification du rôle depuis le profil.

## 10.2. Changement de mot de passe

Route :
- POST `/profil/mot-de-passe`

- [ ] Récupérer l'ancien mot de passe.
- [ ] Vérifier l'ancien mot de passe avec `password_verify()`.
- [ ] Vérifier le nouveau mot de passe.
- [ ] Vérifier la confirmation.
- [ ] Hasher le nouveau mot de passe.
- [ ] Mettre à jour la base.
- [ ] Afficher un message de succès ou d'erreur.

## 10.3. Paramètres

Routes :
- GET `/parametres`
- POST `/parametres`

- [ ] Récupérer les paramètres de l'utilisateur connecté.
- [ ] Afficher les préférences existantes.
- [ ] Permettre leur modification.
- [ ] Valider les valeurs.
- [ ] Enregistrer les préférences dans MySQL.
- [ ] Recharger les préférences lors des prochaines connexions.

Les paramètres doivent rester enregistrés après la déconnexion.

---

# 11. ADMINISTRATION DES UTILISATEURS

Responsable : MAROUANE

Pages :
- `utilisateur/admin_liste.php`
- `utilisateur/admin_edit.php`

Toutes les routes doivent être protégées par AdminMiddleware.

## 11.1. Liste des utilisateurs

Route :
- GET `/admin/utilisateurs`

- [ ] Récupérer les utilisateurs depuis MySQL.
- [ ] Afficher leur nom.
- [ ] Afficher leur prénom.
- [ ] Afficher leur e-mail.
- [ ] Afficher leur rôle.
- [ ] Afficher leur statut actif/inactif.
- [ ] Ajouter une recherche.
- [ ] Ajouter une pagination si nécessaire.

## 11.2. Modification

Routes :
- GET `/admin/utilisateurs/@id`
- POST `/admin/utilisateurs/@id`

- [ ] Récupérer l'utilisateur.
- [ ] Afficher ses informations.
- [ ] Permettre la modification des champs autorisés.
- [ ] Vérifier les données.
- [ ] Enregistrer les modifications.

## 11.3. Désactivation et réactivation

Routes :
- POST `/admin/utilisateurs/@id/desactiver`
- POST `/admin/utilisateurs/@id/reactiver`

- [ ] Désactiver un compte.
- [ ] Empêcher un compte désactivé de se connecter.
- [ ] Réactiver un compte.
- [ ] Empêcher un administrateur de désactiver accidentellement son propre compte si cela compromet l'administration.

---

# 12. BESOIN 10/10 : RETOUR UTILISATEUR

Responsables : MAROUANE + IDEALY

Objectif : aucune action ne doit se terminer sans retour visible.

## 12.1. Messages flash

Créer un système de messages flash en session.

Exemples :
- Succès : Film ajouté avec succès.
- Succès : Film modifié avec succès.
- Succès : Film déplacé dans la corbeille.
- Succès : Film restauré.
- Erreur : Impossible d'enregistrer le film.
- Erreur : Vous n'avez pas accès à cette ressource.
- Erreur : Informations incorrectes.

## 12.2. Gestion des erreurs

- [ ] Ne jamais afficher directement les erreurs SQL à l'utilisateur.
- [ ] Enregistrer les erreurs techniques dans les logs.
- [ ] Afficher un message compréhensible.
- [ ] Afficher une page 404 pour les ressources inexistantes.
- [ ] Afficher une page 403 ou un message adapté en cas d'accès interdit.
- [ ] Conserver les valeurs du formulaire après une erreur de validation.

## 12.3. États d'affichage

- [ ] Afficher un message lorsque la bibliothèque est vide.
- [ ] Afficher un message lorsque la recherche ne donne aucun résultat.
- [ ] Afficher un message lorsque la corbeille est vide.
- [ ] Afficher un message après chaque action réussie.
- [ ] Prévoir les indicateurs de chargement si une action JavaScript nécessite du temps.

---

# 13. MODIFICATIONS À FAIRE DANS LES VUES EXISTANTES

Les vues contiennent actuellement des tableaux fictifs.

Exemple :

```php
$films = [
    ['id' => 1, 'titre' => 'Inception'],
    ['id' => 2, 'titre' => 'Interstellar']
];
```

Ces données doivent être supprimées.

À la place, la route doit récupérer les données depuis le contrôleur ou le modèle, puis les transmettre à la vue.

Exemple de principe :

```php
$films = $filmController->getBibliotheque($idUtilisateur);

$app->render('film/bibliotheque', [
    'films' => $films
]);
```

Dans la vue :

```php
<?php foreach ($films as $film): ?>
    <h3><?= e($film['titre']) ?></h3>
<?php endforeach; ?>
```

À faire dans les pages suivantes :

- [ ] `film/dashboard.php` : supprimer les statistiques fictives.
- [ ] `film/bibliotheque.php` : supprimer les films fictifs.
- [ ] `film/detail.php` : supprimer les informations fictives.
- [ ] `film/form.php` : remplacer les catégories fictives par les catégories MySQL.
- [ ] `categorie/index.php` : récupérer les catégories depuis MySQL.
- [ ] `corbeille/index.php` : récupérer les films supprimés depuis MySQL.
- [ ] `utilisateur/profil.php` : afficher les données de session et de MySQL.
- [ ] `utilisateur/parametres.php` : afficher les paramètres réels.
- [ ] `utilisateur/admin_liste.php` : afficher les utilisateurs réels.
- [ ] `utilisateur/admin_edit.php` : afficher les informations réelles.

Ne pas écrire de requêtes SQL dans les vues.

---

# 14. MODIFICATIONS À FAIRE DANS LES ROUTES FLIGHTPHP

Fichier :
- `routes/web.php`

La route actuelle contient principalement des appels `$app->render()` et des commentaires TODO.

Il faut maintenant connecter chaque route à son contrôleur.

## 14.1. Exemple de transformation

AVANT :

```php
$router->get('/dashboard', function() use ($app) {
    $app->render('film/dashboard');
});
```

APRÈS, principe attendu :

```php
$router->get('/dashboard', function() use ($app) {
    $controller = new DashboardController();
    $controller->index();
});
```

Le contrôleur récupère les données et appelle la vue.

## 14.2. Routes à modifier

### Authentification

- [ ] POST `/login` → AuthController::login()
- [ ] POST `/inscription` → AuthController::register()
- [ ] POST `/mot-de-passe-oublie` → AuthController::forgotPassword()
- [ ] POST `/reinitialiser-mot-de-passe` → AuthController::resetPassword()
- [ ] POST `/deconnexion` → AuthController::logout()

### Profil et paramètres

- [ ] GET `/profil` → UtilisateurController::profil()
- [ ] POST `/profil` → UtilisateurController::updateProfil()
- [ ] POST `/profil/mot-de-passe` → UtilisateurController::changePassword()
- [ ] GET `/parametres` → UtilisateurController::parametres()
- [ ] POST `/parametres` → UtilisateurController::updateParametres()

### Administration

- [ ] GET `/admin/utilisateurs` → UtilisateurController::adminListe()
- [ ] GET `/admin/utilisateurs/@id` → UtilisateurController::adminDetail()
- [ ] POST `/admin/utilisateurs/@id` → UtilisateurController::adminUpdate()
- [ ] POST `/admin/utilisateurs/@id/desactiver` → UtilisateurController::desactiver()
- [ ] POST `/admin/utilisateurs/@id/reactiver` → UtilisateurController::reactiver()

### Films

- [ ] GET `/dashboard` → DashboardController::index()
- [ ] GET `/bibliotheque` → FilmController::index()
- [ ] GET `/film/ajouter` → FilmController::create()
- [ ] POST `/film/ajouter` → FilmController::store()
- [ ] GET `/film/@id` → FilmController::show()
- [ ] GET `/film/@id/modifier` → FilmController::edit()
- [ ] POST `/film/@id/modifier` → FilmController::update()
- [ ] POST `/film/@id/supprimer` → FilmController::delete()

### Catégories

- [ ] GET `/categories` → CategorieController::index()
- [ ] POST `/categories/ajouter` → CategorieController::store()
- [ ] POST `/categories/@id/modifier` → CategorieController::update()
- [ ] POST `/categories/@id/supprimer` → CategorieController::delete()

### Corbeille

- [ ] GET `/corbeille` → CorbeilleController::index()
- [ ] POST `/corbeille/@id/restaurer` → CorbeilleController::restore()
- [ ] POST `/corbeille/@id/supprimer-definitivement` → CorbeilleController::forceDelete()

IMPORTANT :
Les noms de méthodes ci-dessus représentent l'organisation souhaitée. Ils devront correspondre exactement aux méthodes réellement créées dans les contrôleurs.

---

# 15. SÉCURITÉ À VÉRIFIER

- [ ] Toutes les requêtes SQL utilisent PDO et des requêtes préparées.
- [ ] Tous les formulaires POST sont protégés contre les requêtes CSRF.
- [ ] Les mots de passe sont hashés.
- [ ] Les sessions sont correctement configurées.
- [ ] Les pages privées nécessitent une connexion.
- [ ] Les pages administrateur nécessitent le rôle ADMIN.
- [ ] Les utilisateurs ne peuvent pas accéder aux films des autres.
- [ ] Les identifiants reçus dans les URL sont vérifiés.
- [ ] Les données affichées sont échappées avec `htmlspecialchars()`.
- [ ] Les erreurs techniques ne sont pas exposées.
- [ ] Les actions de suppression nécessitent une confirmation.

---

# 16. TESTS FONCTIONNELS

Créer deux comptes de test :
- Un ADMIN.
- Un UTILISATEUR.

## Tests d'authentification

- [ ] Inscription d'un nouvel utilisateur.
- [ ] Refus d'un e-mail déjà utilisé.
- [ ] Connexion correcte.
- [ ] Refus d'un mauvais mot de passe.
- [ ] Déconnexion.
- [ ] Accès interdit au dashboard sans connexion.
- [ ] Réinitialisation du mot de passe.

## Tests d'autorisation

- [ ] Un utilisateur ne peut pas accéder à l'administration.
- [ ] Un utilisateur ne peut pas modifier le film d'un autre.
- [ ] Un utilisateur ne peut pas supprimer le film d'un autre.
- [ ] Un utilisateur ne peut pas restaurer le film d'un autre.

## Tests des films

- [ ] Ajouter un film.
- [ ] Ajouter une série.
- [ ] Afficher la bibliothèque.
- [ ] Rechercher un film.
- [ ] Filtrer par statut.
- [ ] Filtrer par catégorie.
- [ ] Consulter un détail.
- [ ] Modifier un film.
- [ ] Supprimer un film.
- [ ] Restaurer un film.
- [ ] Supprimer définitivement un film.

## Tests du dashboard

- [ ] Vérifier les statistiques.
- [ ] Vérifier les derniers ajouts.
- [ ] Vérifier que les statistiques changent après un ajout ou une suppression.

## Tests du profil

- [ ] Modifier le profil.
- [ ] Changer le mot de passe.
- [ ] Modifier les paramètres.
- [ ] Vérifier que les paramètres restent enregistrés après déconnexion.

## Tests du retour utilisateur

- [ ] Vérifier les messages de succès.
- [ ] Vérifier les messages d'erreur.
- [ ] Vérifier les listes vides.
- [ ] Vérifier les pages 404.
- [ ] Vérifier les accès interdits.

---

# 17. RÉPARTITION FINALE DU TRAVAIL

## MAROUANE - Randriambola Mamisoa (ETU003339)

Responsable des besoins 1, 2, 3, 9 et 10 pour ses modules.

À réaliser :

- AuthController.
- UtilisateurController.
- UtilisateurModel.
- ParametreModel.
- AuthMiddleware.
- GuestMiddleware.
- AdminMiddleware.
- SessionHelper.
- FlashHelper.
- ValidationHelper.
- Authentification.
- Gestion des sessions.
- Autorisation.
- Profil.
- Paramètres.
- Administration des utilisateurs.
- Messages de retour pour ses modules.
- Tests de ses fonctionnalités.

## IDEALY - hallyide (ETU004269)

Responsable des besoins 4, 5, 6, 7 et 8 pour ses modules.

À réaliser :

- FilmController.
- CategorieController.
- DashboardController.
- CorbeilleController.
- FilmModel.
- CategorieModel.
- Bibliothèque.
- Recherche.
- Filtres.
- Pagination.
- Détail.
- Ajout et modification.
- Suppression logique.
- Corbeille.
- Restauration.
- Suppression définitive.
- Statistiques du dashboard.
- Messages de retour pour ses modules.
- Tests de ses fonctionnalités.

## TRAVAIL COMMUN

- Connexion MySQL.
- Structure de la base de données.
- Organisation des routes.
- Convention des noms des variables et méthodes.
- Intégration des contrôleurs.
- Tests de sécurité.
- Tests finaux.

---

# 18. ORDRE DE RÉALISATION CONSEILLÉ

Ne pas commencer tous les modules simultanément sans avoir défini les conventions communes.

Ordre recommandé :

1. Connexion MySQL et PDO.
2. Vérification de la base et des tables.
3. Organisation des modèles et contrôleurs.
4. Système de session.
5. Authentification.
6. Middlewares d'autorisation.
7. CRUD des films.
8. Gestion des catégories.
9. Bibliothèque, recherche et filtres.
10. Détail et modification.
11. Suppression et corbeille.
12. Dashboard.
13. Profil et paramètres.
14. Administration des utilisateurs.
15. Messages de retour.
16. Tests complets.

FIN DU TODO.
