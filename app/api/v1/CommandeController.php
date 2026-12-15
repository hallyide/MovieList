<?php

declare(strict_types=1);

namespace app\api\v1;

use app\models\CommandeModel;
use app\controllers\BaseController;
use app\api\v1\Response;
use Flight;

final class CommandeController extends BaseController
{
    public function __construct(
        private CommandeModel $commandeModel
    ) {
    }

   private function getJsonInput(): ?array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

    if (!str_contains(strtolower($contentType), 'application/json')) {
        Response::unsupportedMediaType();
        return null;
    }

    try {
        $data = json_decode(
            file_get_contents('php://input'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    } catch (\JsonException $e) {
        Response::badRequest('Le JSON envoyé est invalide.');
        return null;
    }

    if (!is_array($data)) {
        Response::badRequest('Le corps JSON doit être un objet.');
        return null;
    }

    return $data;
}

    // Vérifier les données
    private function validate(array $data): array
    {
        $errors = [];

        if (
            !isset($data['client']) ||
            !is_string($data['client']) ||
            trim($data['client']) === ''
        ) {
            $errors['client'] = 'Le client est obligatoire.';
        }

        if (
            !isset($data['montant']) ||
            !is_numeric($data['montant']) ||
            (float) $data['montant'] < 0
        ) {
            $errors['montant'] = 'Le montant doit être un nombre positif ou nul.';
        }

        if (
            !isset($data['statut']) ||
            !is_string($data['statut']) ||
            trim($data['statut']) === ''
        ) {
            $errors['statut'] = 'Le statut est obligatoire.';
        }

        return $errors;
    }

    // GET : Toutes les commandes
    public function commandes(): void
    {
        try {
            $commandes = $this->commandeModel->all();

            Response::success(
                'Liste des commandes récupérée avec succès.',
                ['commandes' => $commandes]
            );

        } catch (\Throwable $e) {
            $this->logError($e);
            Response::serverError();
        }
    }

    // GET : Une commande
    public function trouver(string $id): void
    {
        try {
            if ($id <= 0) {
                Response::badRequest('L’identifiant doit être supérieur à zéro.');
                return;
            }

            $commande = $this->commandeModel->find((int) $id);

            if ($commande === null) {
                Response::notFound('La commande demandée est introuvable.');
                return;
            }

            Response::success(
                'Commande récupérée avec succès.',
                ['commande' => $commande]
            );

        } catch (\Throwable $e) {
            $this->logError($e);
            Response::serverError();
        }
    }

    // POST : Créer une commande
    public function creer(): void
    {
        try {
            $data = $this->getJsonInput();

            if ($data === null) {
                return;
            }

            if (isset($data['_response_error'])) {
                return;
            }

            if (!empty($errors = $this->validate($data))) {
                Response::validationError(
                    'Les données fournies sont invalides.',
                    $errors
                );
                return;
            }

            $id = $this->commandeModel->create($data);

            Response::created(
                'Commande créée avec succès.',
                ['id' => $id]
            );

        } catch (\Throwable $e) {
            $this->logError($e);
            Response::serverError();
        }
    }

    // PUT : Modifier une commande
    public function modifier(string $id): void
    {
        try {
            if ($id <= 0) {
                Response::badRequest('Identifiant invalide.');
                return;
            }

            $commande = $this->commandeModel->find((int) $id);

            if ($commande === null) {
                Response::notFound('La commande à modifier est introuvable.');
                return;
            }

            $data = $this->getJsonInput();
            
            if ($data === null) {
                return;
            }

            if (!empty($errors = $this->validate($data))) {
                Response::validationError(
                    'Les données fournies sont invalides.',
                    $errors
                );
                return;
            }

            $data['date_cmd'] = $data['date_cmd'] ?? $commande['date_cmd'];

            $this->commandeModel->update($id, $data);

            Response::success('Commande modifiée avec succès.');

        } catch (\Throwable $e) {
            $this->logError($e);
            Response::serverError();
        }
    }

    // DELETE : Supprimer une commande
    public function supprimer(string $id): void
    {
        try {
            if ($id <= 0) {
                Response::badRequest('Identifiant invalide.');
                return;
            }

            $deleted = $this->commandeModel->delete((int) $id);

            if (!$deleted) {
                Response::notFound('La commande à supprimer est introuvable.');
                return;
            }

            Response::success('Commande supprimée avec succès.');

        } catch (\Throwable $e) {
            $this->logError($e);
            Response::serverError();
        }
    }
}
