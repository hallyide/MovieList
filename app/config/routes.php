<<<<<<< HEAD
<?php

use app\controllers\AuthController;
use app\controllers\CategorieController;
use app\controllers\CorbeilleController;
use app\controllers\DashboardController;
use app\controllers\FilmController;
use app\controllers\UtilisateurController;
use app\controllers\SuggestionController;
use app\controllers\StatistiqueController;
use app\middlewares\RoleMiddleware;   // Marouane
use app\middlewares\AdminMiddleware;
use app\middlewares\AuthMiddleware;
use app\middlewares\GuestMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use app\models\CategorieModel;
use app\models\FilmModel;
use app\models\ParametreModel;
use app\models\UtilisateurModel;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

$db = $app->db();
$utilisateurModel = new UtilisateurModel($db);
$parametreModel   = new ParametreModel($db);
$filmModel        = new FilmModel($db);
$categorieModel   = new CategorieModel($db);

$authController      = new AuthController($app, $utilisateurModel, $parametreModel);
$userController      = new UtilisateurController($app, $utilisateurModel, $parametreModel);
$dashboardController = new DashboardController($app, $filmModel);
$filmController      = new FilmController($app, $filmModel, $categorieModel);
$categorieController = new CategorieController($app, $categorieModel);
$corbeilleController = new CorbeilleController($app, $filmModel);

$router->group('', function(Router $router) use (
    $app, $authController, $userController, $dashboardController,
    $filmController, $categorieController, $corbeilleController
) {

    $router->get('/', function() use ($app) {
        \app\helpers\SessionHelper::init();
        if (\app\helpers\SessionHelper::isConnected()) {
            $app->redirect('/dashboard');
        }
        $app->redirect('/login');
    });

    // Auth
    $router->get('/login', [$authController, 'login'])->addMiddleware(GuestMiddleware::class);
    $router->post('/login', [$authController, 'doLogin'])->addMiddleware(GuestMiddleware::class);
    $router->get('/inscription', [$authController, 'register'])->addMiddleware(GuestMiddleware::class);
    $router->post('/inscription', [$authController, 'doRegister'])->addMiddleware(GuestMiddleware::class);
    $router->get('/mot-de-passe-oublie', [$authController, 'forgotPassword'])->addMiddleware(GuestMiddleware::class);
    $router->post('/mot-de-passe-oublie', [$authController, 'doForgotPassword'])->addMiddleware(GuestMiddleware::class);
    $router->get('/reinitialiser-mot-de-passe', [$authController, 'resetPassword'])->addMiddleware(GuestMiddleware::class);
    $router->post('/reinitialiser-mot-de-passe', [$authController, 'doResetPassword'])->addMiddleware(GuestMiddleware::class);
    $router->post('/deconnexion', [$authController, 'logout'])->addMiddleware(AuthMiddleware::class);

    // Utilisateur
    $router->get('/profil', [$userController, 'profil'])->addMiddleware(AuthMiddleware::class);
    $router->post('/profil', [$userController, 'updateProfil'])->addMiddleware(AuthMiddleware::class);
    $router->post('/profil/mot-de-passe', [$userController, 'changePassword'])->addMiddleware(AuthMiddleware::class);
    $router->get('/parametres', [$userController, 'parametres'])->addMiddleware(AuthMiddleware::class);
    $router->post('/parametres', [$userController, 'updateParametres'])->addMiddleware(AuthMiddleware::class);

    $router->group('/categories', function(Router $router) {

        // Tout utilisateur connecté
        $router->get('', function() { (new CategorieController())->index(); });
        $router->post('/suggerer', function() { (new SuggestionController())->store(); });
        $router->get('/mes-suggestions', function() { (new SuggestionController())->mine(); });
    
        // GESTIONNAIRE + ADMIN
        $router->group('', function(Router $router) {
            $router->post('/ajouter', function() { (new CategorieController())->store(); });
            $router->post('/@id:[0-9]+/modifier', function($id) {
                (new CategorieController())->update((int) $id);
            });
            $router->post('/@id:[0-9]+/supprimer', function($id) {
                (new CategorieController())->delete((int) $id);
            });
        }, [ RoleMiddleware::class ]);
    
    }, [ AuthMiddleware::class ]);


    $router->group('/gestion', function(Router $router) {

        $router->get('/suggestions', function() {
            (new SuggestionController())->pending();
        });
        $router->post('/suggestions/@id:[0-9]+/accepter', function($id) {
            (new SuggestionController())->accept((int) $id);
        });
        $router->post('/suggestions/@id:[0-9]+/refuser', function($id) {
            (new SuggestionController())->refuse((int) $id);
        });
    
        $router->get('/statistiques', function() {
            (new StatistiqueController())->index();
        });
    
    }, [ AuthMiddleware::class, RoleMiddleware::class ]);


    // Admin
    $router->group('/admin/utilisateurs', function(Router $router) use ($userController) {
        $router->get('', [$userController, 'adminListe'])->addMiddleware(AdminMiddleware::class);
        $router->get('/@id:[0-9]+', [$userController, 'adminDetail'])->addMiddleware(AdminMiddleware::class);
        $router->post('/@id:[0-9]+', [$userController, 'adminUpdate'])->addMiddleware(AdminMiddleware::class);
        $router->post('/@id:[0-9]+/desactiver', [$userController, 'desactiver'])->addMiddleware(AdminMiddleware::class);
        $router->post('/@id:[0-9]+/reactiver', [$userController, 'reactiver'])->addMiddleware(AdminMiddleware::class);
    });

    // Film (Idealy)
    $router->get('/dashboard', [$dashboardController, 'index'])->addMiddleware(AuthMiddleware::class);
    $router->get('/bibliotheque', [$filmController, 'index'])->addMiddleware(AuthMiddleware::class);

    $router->group('/film', function(Router $router) use ($filmController) {
        $router->get('/ajouter', [$filmController, 'create'])->addMiddleware(AuthMiddleware::class);
        $router->post('/ajouter', [$filmController, 'store'])->addMiddleware(AuthMiddleware::class);
        $router->get('/@id:[0-9]+', [$filmController, 'show'])->addMiddleware(AuthMiddleware::class);
        $router->get('/@id:[0-9]+/modifier', [$filmController, 'edit'])->addMiddleware(AuthMiddleware::class);
        $router->post('/@id:[0-9]+/modifier', [$filmController, 'update'])->addMiddleware(AuthMiddleware::class);
        $router->post('/@id:[0-9]+/supprimer', [$filmController, 'delete'])->addMiddleware(AuthMiddleware::class);
    });

    // // Catégories
    // $router->group('/categories', function(Router $router) use ($categorieController) {
    //     $router->get('', [$categorieController, 'index'])->addMiddleware(AuthMiddleware::class);
    //     $router->post('/ajouter', [$categorieController, 'store'])->addMiddleware(AuthMiddleware::class);
    //     $router->post('/@id:[0-9]+/modifier', [$categorieController, 'update'])->addMiddleware(AuthMiddleware::class);
    //     $router->post('/@id:[0-9]+/supprimer', [$categorieController, 'delete'])->addMiddleware(AuthMiddleware::class);
    // });

    // Corbeille
    $router->group('/corbeille', function(Router $router) use ($corbeilleController) {
        $router->get('', [$corbeilleController, 'index'])->addMiddleware(AuthMiddleware::class);
        $router->post('/@id:[0-9]+/restaurer', [$corbeilleController, 'restore'])->addMiddleware(AuthMiddleware::class);
        $router->post('/@id:[0-9]+/supprimer-definitivement', [$corbeilleController, 'forceDelete'])->addMiddleware(AuthMiddleware::class);
    });

}, [ SecurityHeadersMiddleware::class ]);

$app->map('notFound', function() use ($app) {
    $app->response()->status(404);
    $app->render('erreur/404');
});
=======
<?php

use app\controllers\AuthController;
use app\controllers\CategorieController;
use app\controllers\CorbeilleController;
use app\controllers\DashboardController;
use app\controllers\FilmController;
use app\controllers\UtilisateurController;
use app\middlewares\AdminMiddleware;
use app\middlewares\AuthMiddleware;
use app\middlewares\GuestMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use app\models\CategorieModel;
use app\models\FilmModel;
use app\models\ParametreModel;
use app\models\UtilisateurModel;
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

$db = $app->db();
$utilisateurModel = new UtilisateurModel($db);
$parametreModel   = new ParametreModel($db);
$filmModel        = new FilmModel($db);
$categorieModel   = new CategorieModel($db);

$authController      = new AuthController($app, $utilisateurModel, $parametreModel);
$userController      = new UtilisateurController($app, $utilisateurModel, $parametreModel);
$dashboardController = new DashboardController($app, $filmModel);
$filmController      = new FilmController($app, $filmModel, $categorieModel);
$categorieController = new CategorieController($app, $categorieModel);
$corbeilleController = new CorbeilleController($app, $filmModel);

$router->group('', function(Router $router) use (
    $app, $authController, $userController, $dashboardController,
    $filmController, $categorieController, $corbeilleController
) {

    $router->get('/', function() use ($app) {
        \app\helpers\SessionHelper::init();
        if (\app\helpers\SessionHelper::isConnected()) {
            $app->redirect('/dashboard');
        }
        $app->redirect('/login');
    });

    // Auth
    $router->get('/login', [$authController, 'login'])->addMiddleware(GuestMiddleware::class);
    $router->post('/login', [$authController, 'doLogin'])->addMiddleware(GuestMiddleware::class);
    $router->get('/inscription', [$authController, 'register'])->addMiddleware(GuestMiddleware::class);
    $router->post('/inscription', [$authController, 'doRegister'])->addMiddleware(GuestMiddleware::class);
    $router->get('/mot-de-passe-oublie', [$authController, 'forgotPassword'])->addMiddleware(GuestMiddleware::class);
    $router->post('/mot-de-passe-oublie', [$authController, 'doForgotPassword'])->addMiddleware(GuestMiddleware::class);
    $router->get('/reinitialiser-mot-de-passe', [$authController, 'resetPassword'])->addMiddleware(GuestMiddleware::class);
    $router->post('/reinitialiser-mot-de-passe', [$authController, 'doResetPassword'])->addMiddleware(GuestMiddleware::class);
    $router->post('/deconnexion', [$authController, 'logout'])->addMiddleware(AuthMiddleware::class);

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

$app->map('notFound', function() use ($app) {
    $app->response()->status(404);
    $app->render('erreur/404');
});
>>>>>>> 08fff17bb9a90c3a81471f2b41b6d411da384970
