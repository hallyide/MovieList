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

/** @var Router $router */
/** @var Engine $app */

$db = $app->db();
$utilisateurModel = new UtilisateurModel($db);
$parametreModel = new ParametreModel($db);
$filmModel = new FilmModel($db);
$categorieModel = new CategorieModel($db);

$authController = new AuthController($app, $utilisateurModel, $parametreModel);
$userController = new UtilisateurController($app, $utilisateurModel, $parametreModel);
$dashboardController = new DashboardController($app, $filmModel);
$filmController = new FilmController($app, $filmModel, $categorieModel);
$categorieController = new CategorieController();
$corbeilleController = new CorbeilleController();

$router->group('', function (Router $router) use (
    $app,
    $authController,
    $userController,
    $dashboardController,
    $filmController,
    $categorieController,
    $corbeilleController
) {
    $router->get('/', function () use ($app) {
        if (\app\helpers\RoleHelper::current() !== 'VISITEUR') {
            $app->redirect('/dashboard');
            return;
        }

        $app->render('accueil');
    });

    $router->get('/decouvrir', [$categorieController, 'publicList']);

    $router->get('/login', [$authController, 'login'])->addMiddleware(GuestMiddleware::class);
    $router->post('/login', [$authController, 'doLogin'])->addMiddleware(GuestMiddleware::class);
    $router->get('/inscription', [$authController, 'register'])->addMiddleware(GuestMiddleware::class);
    $router->post('/inscription', [$authController, 'doRegister'])->addMiddleware(GuestMiddleware::class);
    $router->get('/mot-de-passe-oublie', [$authController, 'forgotPassword'])->addMiddleware(GuestMiddleware::class);
    $router->post('/mot-de-passe-oublie', [$authController, 'doForgotPassword'])->addMiddleware(GuestMiddleware::class);
    $router->get('/reinitialiser-mot-de-passe', [$authController, 'resetPassword'])->addMiddleware(GuestMiddleware::class);
    $router->post('/reinitialiser-mot-de-passe', [$authController, 'doResetPassword'])->addMiddleware(GuestMiddleware::class);
    $router->post('/deconnexion', [$authController, 'logout'])->addMiddleware(AuthMiddleware::class);

    $router->get('/profil', [$userController, 'profil'])->addMiddleware(AuthMiddleware::class);
    $router->post('/profil', [$userController, 'updateProfil'])->addMiddleware(AuthMiddleware::class);
    $router->post('/profil/mot-de-passe', [$userController, 'changePassword'])->addMiddleware(AuthMiddleware::class);
    $router->get('/parametres', [$userController, 'parametres'])->addMiddleware(AuthMiddleware::class);
    $router->post('/parametres', [$userController, 'updateParametres'])->addMiddleware(AuthMiddleware::class);

    $router->group('/admin/utilisateurs', function (Router $router) use ($userController) {
        $router->get('', [$userController, 'adminListe']);
        $router->get('/@id:[0-9]+', [$userController, 'adminDetail']);
        $router->post('/@id:[0-9]+', [$userController, 'adminUpdate']);
        $router->post('/@id:[0-9]+/desactiver', [$userController, 'desactiver']);
        $router->post('/@id:[0-9]+/reactiver', [$userController, 'reactiver']);
    }, [AuthMiddleware::class, AdminMiddleware::class]);

    $router->get('/dashboard', [$dashboardController, 'index'])->addMiddleware(AuthMiddleware::class);
    $router->get('/bibliotheque', [$filmController, 'index'])->addMiddleware(AuthMiddleware::class);

    $router->group('/film', function (Router $router) use ($filmController) {
        $router->get('/ajouter', [$filmController, 'create']);
        $router->post('/ajouter', [$filmController, 'store']);
        $router->get('/@id:[0-9]+', [$filmController, 'show']);
        $router->get('/@id:[0-9]+/modifier', [$filmController, 'edit']);
        $router->post('/@id:[0-9]+/modifier', [$filmController, 'update']);
        $router->post('/@id:[0-9]+/supprimer', [$filmController, 'delete']);
    }, [AuthMiddleware::class]);

    $router->group('/categories', function (Router $router) use ($categorieController) {
        $router->get('', [$categorieController, 'index']);
        $router->post('/ajouter', [$categorieController, 'store']);
        $router->post('/@id:[0-9]+/modifier', [$categorieController, 'update']);
        $router->post('/@id:[0-9]+/supprimer', [$categorieController, 'delete']);
    }, [AuthMiddleware::class]);

    $router->group('/corbeille', function (Router $router) use ($corbeilleController) {
        $router->get('', [$corbeilleController, 'index']);
        $router->post('/@id:[0-9]+/restaurer', [$corbeilleController, 'restore']);
        $router->post('/@id:[0-9]+/supprimer-definitivement', [$corbeilleController, 'forceDelete']);
    }, [AuthMiddleware::class]);
}, [SecurityHeadersMiddleware::class]);

$app->map('notFound', function () use ($app) {
    $app->response()->status(404);
    $app->render('erreur/404');
});
