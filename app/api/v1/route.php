
<?php

use app\api\v1\CommandeController;
use app\models\CommandeModel;
use flight\Engine;
use flight\net\Router;

/** @var Router $router */
/** @var Engine $app */

$db = $app->db();

$commandeController = new CommandeController(
    new CommandeModel($db)
);

$router->group('/api/v1', function (Router $router) use ($commandeController) {

    $router->get('/commandes', [$commandeController, 'commandes']);
    $router->get('/commandes/@id:[0-9]+', [$commandeController, 'trouver']);

    $router->post('/commandes', [$commandeController, 'creer']);
    $router->put('/commandes/@id:[0-9]+', [$commandeController, 'modifier']);
    $router->delete('/commandes/@id:[0-9]+', [$commandeController, 'supprimer']);

});
