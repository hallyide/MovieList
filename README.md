# MovieList
Gestion de film

## Lancer le projet

```bash
composer install
composer start          # http://localhost:8000
# ou :
php -S localhost:8081 -t public
```

Prérequis : PHP 8.x + MySQL (base `movielist`, config dans `app/config/config.php`).

## Comptes de test

Crée / réinitialise les comptes (mot de passe connu) :

```bash
php scripts/seed_comptes.php
```

| Rôle         | Email                      | Mot de passe | Accès                                     |
|--------------|----------------------------|--------------|-------------------------------------------|
| ADMIN        | admin@movielist.com        | Admin1234    | `/admin/utilisateurs`, `/admin/journal`   |
| GESTIONNAIRE | gestionnaire@movielist.com | Gesti1234    | `/gestion/*` (stats, users, suggestions)  |
| UTILISATEUR  | utilisateur@movielist.com  | User1234     | `/dashboard`, bibliothèque, profil…       |
| VISITEUR     | —                          | —            | Pas de compte : visiteur **non connecté** (page `/`) |

Connectez-vous sur **`/login`** avec l'un de ces comptes. Un visiteur reste simplement
déconnecté pour voir l'accueil public ; il peut aussi s'inscrire sur `/inscription`
(crée un compte UTILISATEUR).
