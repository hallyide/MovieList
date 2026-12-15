<?php
use app\api\v1\CommandeController;
use flight\Engine;
use flight\net\Router;
use app\models\CommandeModel;

/** @var Router $router */
/** @var Engine $app */

$db = $app->db();
$commandeController = new CommandeController(new CommandeModel($db));

$router->group('/api/v1', function (Router $router) use ($commandeController) {
        $router->get('/commandes', [$commandeController, 'commandes']);
    });


?>
