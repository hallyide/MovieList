<?php

namespace app\controllers;

use Flight;
use app\models\CategorieModel;
use app\models\JournalModel;
use app\models\SuggestionModel;

class SuggestionController extends BaseController
{
    private function model(): SuggestionModel
    {
        return new SuggestionModel(Flight::db());
    }

    private function journal(string $action, string $details): void
    {
        (new JournalModel(Flight::db()))->log($this->userId(), $action, $details);
    }

    // ------------------------------------------------------------
    // UTILISATEUR
    // ------------------------------------------------------------

    // POST /categories/suggerer
    public function store(): void
    {
        $nom = trim((string) ($_POST['nom'] ?? ''));

        if ($nom === '' || mb_strlen($nom) > 100) {
            $this->flash('error', 'Le nom de la catégorie est obligatoire (100 caractères maximum).');
            $this->redirect('/categories');
            return;
        }

        try {
            if ((new CategorieModel(Flight::db()))->nameExists($nom)) {
                $this->flash('error', 'Cette catégorie existe déjà.');
            } elseif ($this->model()->pendingExists($this->userId(), $nom)) {
                $this->flash('error', 'Tu as déjà suggéré cette catégorie : elle est en attente.');
            } else {
                $this->model()->create($this->userId(), $nom);
                $this->flash('success', "Ta suggestion « $nom » a été envoyée au gestionnaire.");
                $this->redirect('/categories/mes-suggestions');
                return;
            }
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', "Impossible d'envoyer la suggestion.");
        }
        $this->redirect('/categories');
    }

    // GET /categories/mes-suggestions
    public function mine(): void
    {
        try {
            $suggestions = $this->model()->getByUser($this->userId());
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de charger tes suggestions.');
            $suggestions = [];
        }
        Flight::render('categorie/mes_suggestions', ['suggestions' => $suggestions]);
    }

    // ------------------------------------------------------------
    // GESTIONNAIRE + ADMIN (routes sous RoleMiddleware)
    // ------------------------------------------------------------

    // GET /gestion/suggestions
    public function pending(): void
    {
        try {
            $suggestions = $this->model()->getPending();
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de charger les suggestions.');
            $suggestions = [];
        }
        Flight::render('gestion/suggestions', ['suggestions' => $suggestions]);
    }

    // POST /gestion/suggestions/@id/accepter
    public function accept(int $id): void
    {
        try {
            [$status, $nom] = $this->model()->accept($id, $this->userId());

            if ($status === SuggestionModel::OK) {
                $this->journal('SUGGESTION_ACCEPTEE', "#$id : $nom");
                $this->flash('success', "La catégorie « $nom » a été créée.");
            } elseif ($status === SuggestionModel::DUPLICATE) {
                $this->flash('error', "La catégorie « $nom » existe déjà. Refuse la suggestion avec un motif.");
            } else {
                $this->flash('error', 'Cette suggestion a déjà été traitée ou n\'existe pas.');
            }
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', "Impossible d'accepter la suggestion.");
        }
        $this->redirect('/gestion/suggestions');
    }

    // POST /gestion/suggestions/@id/refuser
    public function refuse(int $id): void
    {
        $motif = trim((string) ($_POST['motif'] ?? ''));

        if ($motif === '' || mb_strlen($motif) > 255) {
            $this->flash('error', 'Le motif du refus est obligatoire (255 caractères maximum).');
            $this->redirect('/gestion/suggestions');
            return;
        }

        try {
            [$status, $nom] = $this->model()->refuse($id, $this->userId(), $motif);

            if ($status === SuggestionModel::OK) {
                $this->journal('SUGGESTION_REFUSEE', "#$id : $nom");
                $this->flash('success', "La suggestion « $nom » a été refusée.");
            } else {
                $this->flash('error', 'Cette suggestion a déjà été traitée ou n\'existe pas.');
            }
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de refuser la suggestion.');
        }
        $this->redirect('/gestion/suggestions');
    }
}