<?php

use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// Toutes les routes du groupe passent par SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

    // ------------------------------------------------------------------
    // Accueil
    // ------------------------------------------------------------------
    $router->get('/', function() use ($app) {
        $app->redirect('/dashboard');
    });

    // ------------------------------------------------------------------
    // Module authentification (Marouane)
    // ------------------------------------------------------------------
    $router->get('/login', function() use ($app) {
        $app->render('authentification/login');
    });
    $router->post('/login', function() use ($app) {
        // TODO : logique de connexion
        $app->redirect('/dashboard');
    });

    $router->get('/inscription', function() use ($app) {
        $app->render('authentification/register');
    });
    $router->post('/inscription', function() use ($app) {
        // TODO : logique d'inscription
        $app->redirect('/login');
    });

    $router->get('/mot-de-passe-oublie', function() use ($app) {
        $app->render('authentification/forgot_password');
    });
    $router->post('/mot-de-passe-oublie', function() use ($app) {
        // TODO : vérification de l'email
        $app->redirect('/reinitialiser-mot-de-passe');
    });

    $router->get('/reinitialiser-mot-de-passe', function() use ($app) {
        $app->render('authentification/reset_password');
    });
    $router->post('/reinitialiser-mot-de-passe', function() use ($app) {
        // TODO : réinitialisation du mot de passe
        $app->redirect('/login');
    });

    $router->get('/deconnexion', function() use ($app) {
        // TODO : détruire la session
        $app->redirect('/login');
    });

    // ------------------------------------------------------------------
    // Module utilisateur (Marouane)
    // ------------------------------------------------------------------
    $router->get('/profil', function() use ($app) {
        $app->render('utilisateur/profil');
    });
    $router->post('/profil', function() use ($app) {
        // TODO : mise à jour du profil
        $app->redirect('/profil');
    });
    $router->post('/profil/mot-de-passe', function() use ($app) {
        // TODO : changement du mot de passe
        $app->redirect('/profil');
    });

    $router->get('/parametres', function() use ($app) {
        $app->render('utilisateur/parametres');
    });
    $router->post('/parametres', function() use ($app) {
        // TODO : enregistrement des préférences
        $app->redirect('/parametres');
    });

    // ------------------------------------------------------------------
    // Administration des utilisateurs (ADMIN)
    // ------------------------------------------------------------------
    $router->group('/admin/utilisateurs', function(Router $router) use ($app) {

        $router->get('', function() use ($app) {
            $app->render('utilisateur/admin_liste');
        });

        $router->get('/@id:[0-9]+', function($id) use ($app) {
            $app->render('utilisateur/admin_edit', ['id' => $id]);
        });
        $router->post('/@id:[0-9]+', function($id) use ($app) {
            // TODO : modification de l'utilisateur
            $app->redirect('/admin/utilisateurs/' . $id);
        });

        $router->post('/@id:[0-9]+/desactiver', function($id) use ($app) {
            // TODO : désactivation du compte
            $app->redirect('/admin/utilisateurs');
        });
        $router->post('/@id:[0-9]+/reactiver', function($id) use ($app) {
            // TODO : réactivation du compte
            $app->redirect('/admin/utilisateurs');
        });
    });

    // ------------------------------------------------------------------
    // Module film (Idealy)
    // ------------------------------------------------------------------
    $router->get('/dashboard', function() use ($app) {
        $app->render('film/dashboard');
    });

    $router->get('/bibliotheque', function() use ($app) {
        $app->render('film/bibliotheque');
    });

    $router->group('/film', function(Router $router) use ($app) {

        // Ajout
        $router->get('/ajouter', function() use ($app) {
            $app->render('film/form');
        });
        $router->post('/ajouter', function() use ($app) {
            // TODO : enregistrement du film
            $app->redirect('/bibliotheque');
        });

        // Détail
        $router->get('/@id:[0-9]+', function($id) use ($app) {
            $app->render('film/detail', ['id' => $id]);
        });

        // Modification
        $router->get('/@id:[0-9]+/modifier', function($id) use ($app) {
            $app->render('film/form', ['id' => $id]);
        });
        $router->post('/@id:[0-9]+/modifier', function($id) use ($app) {
            // TODO : mise à jour du film
            $app->redirect('/film/' . $id);
        });

        // Suppression logique
        $router->post('/@id:[0-9]+/supprimer', function($id) use ($app) {
            // TODO : suppression logique
            $app->redirect('/bibliotheque');
        });
    });

    // ------------------------------------------------------------------
    // Catégories (Idealy)
    // ------------------------------------------------------------------
    $router->group('/categories', function(Router $router) use ($app) {

        $router->get('', function() use ($app) {
            $app->render('categorie/index');
        });

        $router->post('/ajouter', function() use ($app) {
            // TODO : ajout de la catégorie
            $app->redirect('/categories');
        });
        $router->post('/@id:[0-9]+/modifier', function($id) use ($app) {
            // TODO : modification de la catégorie
            $app->redirect('/categories');
        });
        $router->post('/@id:[0-9]+/supprimer', function($id) use ($app) {
            // TODO : suppression de la catégorie
            $app->redirect('/categories');
        });
    });

    // ------------------------------------------------------------------
    // Corbeille (Idealy)
    // ------------------------------------------------------------------
    $router->group('/corbeille', function(Router $router) use ($app) {

        $router->get('', function() use ($app) {
            $app->render('corbeille/index');
        });

        $router->post('/@id:[0-9]+/restaurer', function($id) use ($app) {
            // TODO : restauration du film
            $app->redirect('/corbeille');
        });
        $router->post('/@id:[0-9]+/supprimer-definitivement', function($id) use ($app) {
            // TODO : suppression définitive
            $app->redirect('/corbeille');
        });
    });

}, [ SecurityHeadersMiddleware::class ]);

// ----------------------------------------------------------------------
// Page 404 (déclarée hors du groupe, à placer à la fin du fichier)
// ----------------------------------------------------------------------
$app->map('notFound', function() use ($app) {
    $app->response()->status(404);
    $app->render('erreur/404');
});