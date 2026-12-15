<?php

declare(strict_types=1);

namespace app\api\v1;


use app\models\CommandeModel;
use app\controllers\BaseController;
use Flight;

final class CommandeController extends BaseController
{
    
    private CommandeModel $commandeModel;

    public function __construct(
        
        CommandeModel $commandeModel
    ) {
        
        $this->commandeModel = $commandeModel;
    }
    public function commandes(): void
    {
        try {
            $commandes = $this->commandeModel->all();
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de charger la liste des commandes.');
            $commandes = [];
        }

        Flight::json(['commandes' => $commandes]);
    }

    
}
