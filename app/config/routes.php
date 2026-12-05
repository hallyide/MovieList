<?php

use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

use app\middlewares\AuthMiddleware;          // Marouane
use app\controllers\FilmController;
use app\controllers\CategorieController;
use app\controllers\DashboardController;
use app\controllers\CorbeilleController;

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
    $router->get('/dashboard', function() {
        (new DashboardController())->index();
    })
    // ->addMiddleware(AuthMiddleware::class)
    ;

    $router->get('/bibliotheque', function() {
        (new FilmController())->index();
    })
    // ->addMiddleware(AuthMiddleware::class)
    ;


    $router->group('/film', function(Router $router) {

        // Ajout
        $router->get('/ajouter',  function() { (new FilmController())->create(); });
        $router->post('/ajouter', function() { (new FilmController())->store(); });


        // Détail
        $router->get('/@id:[0-9]+', function($id) {
            (new FilmController())->show((int) $id);
        });

        // Modification
        $router->get('/@id:[0-9]+/modifier', function($id) {
            (new FilmController())->edit((int) $id);
        });
        $router->post('/@id:[0-9]+/modifier', function($id) {
            (new FilmController())->update((int) $id);
        });

        // Suppression logique
        $router->post('/@id:[0-9]+/supprimer', function($id) {
            (new FilmController())->delete((int) $id);
        });
    }
    // , [ AuthMiddleware::class ]
    );

    // ------------------------------------------------------------------
    // Catégories (Idealy)
    // ------------------------------------------------------------------
    $router->group('/categories', function(Router $router) {

        $router->get('', function() { (new CategorieController())->index(); });

        $router->post('/ajouter', function() { (new CategorieController())->store(); });
        $router->post('/@id:[0-9]+/modifier', function($id) {
            (new CategorieController())->update((int) $id);
        });
        $router->post('/@id:[0-9]+/supprimer', function($id) {
            (new CategorieController())->delete((int) $id);
        });

    }
    // , [ AuthMiddleware::class ]
    );

    // ------------------------------------------------------------------
    // Corbeille (Idealy)
    // ------------------------------------------------------------------
    $router->group('/corbeille', function(Router $router) {

        $router->get('', function() { (new CorbeilleController())->index(); });

        $router->post('/@id:[0-9]+/restaurer', function($id) {
            (new CorbeilleController())->restore((int) $id);
        });
        $router->post('/@id:[0-9]+/supprimer-definitivement', function($id) {
            (new CorbeilleController())->forceDelete((int) $id);
        });

    }
    // , [ AuthMiddleware::class ]
    );

}, [ SecurityHeadersMiddleware::class ]);

// ----------------------------------------------------------------------
// Page 404 (déclarée hors du groupe, à placer à la fin du fichier)
// ----------------------------------------------------------------------
$app->map('notFound', function() use ($app) {
    $app->response()->status(404);
    $app->render('erreur/404');
});