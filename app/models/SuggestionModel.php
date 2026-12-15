<?php

namespace app\models;

use PDO;

class SuggestionModel
{
    public const OK         = 'ok';
    public const NOT_FOUND  = 'not_found';   // inexistante ou déjà traitée
    public const DUPLICATE  = 'duplicate';   // la catégorie existe déjà

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(int $userId, string $nom): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO SUGGESTION_CATEGORIE (nom, id_utilisateur) VALUES (:nom, :uid)"
        );
        $stmt->execute([':nom' => $nom, ':uid' => $userId]);
        return (int) $this->db->lastInsertId();
    }

    /** Atomically rejects duplicate categories and duplicate pending submissions. */
    public function submit(int $userId, string $nom): string
    {
        $this->db->beginTransaction();
        try {
            // Serializes concurrent submissions by the same account.
            $lock = $this->db->prepare('SELECT id FROM UTILISATEUR WHERE id = :uid');
            $lock->execute([':uid' => $userId]);
            if (!$lock->fetchColumn()) {
                $this->db->rollBack();
                return 'user_missing';
            }

            $category = $this->db->prepare('SELECT 1 FROM CATEGORIE WHERE nom = :nom LIMIT 1');
            $category->execute([':nom' => $nom]);
            if ($category->fetchColumn()) {
                $this->db->rollBack();
                return 'category_exists';
            }

            $pending = $this->db->prepare(
                "SELECT 1 FROM SUGGESTION_CATEGORIE
                 WHERE id_utilisateur = :uid AND nom = :nom AND statut = 'EN_ATTENTE'
                 LIMIT 1"
            );
            $pending->execute([':uid' => $userId, ':nom' => $nom]);
            if ($pending->fetchColumn()) {
                $this->db->rollBack();
                return 'already_pending';
            }

            $insert = $this->db->prepare(
                "INSERT INTO SUGGESTION_CATEGORIE (nom, id_utilisateur) VALUES (:nom, :uid)"
            );
            $insert->execute([':nom' => $nom, ':uid' => $userId]);
            $this->db->commit();
            return 'ok';
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function pendingExists(int $userId, string $nom): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM SUGGESTION_CATEGORIE
             WHERE id_utilisateur = :uid AND nom = :nom AND statut = 'EN_ATTENTE'"
        );
        $stmt->execute([':uid' => $userId, ':nom' => $nom]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Uniquement les suggestions de l'utilisateur connecté. */
    public function getByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT id, nom, statut, motif_refus, date_creation, date_traitement
             FROM SUGGESTION_CATEGORIE
             WHERE id_utilisateur = :uid
             ORDER BY date_creation DESC"
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    /** Côté gestionnaire : pas d'e-mail, seulement le prénom et le nom. */
    public function getPending(): array
    {
        return $this->db->query(
            "SELECT s.id, s.nom, s.date_creation, u.prenom, u.nom AS nom_utilisateur
             FROM SUGGESTION_CATEGORIE s
             JOIN UTILISATEUR u ON u.id = s.id_utilisateur
             WHERE s.statut = 'EN_ATTENTE'
             ORDER BY s.date_creation ASC"
        )->fetchAll();
    }

    /** Crée la catégorie et clôt la suggestion, dans une seule transaction. */
    public function accept(int $id, int $traitantId): array
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                "SELECT * FROM SUGGESTION_CATEGORIE
                 WHERE id = :id AND statut = 'EN_ATTENTE'"
            );
            $stmt->execute([':id' => $id]);
            $sugg = $stmt->fetch();

            if (!$sugg) {
                $this->db->rollBack();
                return [self::NOT_FOUND, null];
            }

            $check = $this->db->prepare("SELECT COUNT(*) FROM CATEGORIE WHERE nom = :nom");
            $check->execute([':nom' => $sugg['nom']]);
            if ((int) $check->fetchColumn() > 0) {
                $this->db->rollBack();
                return [self::DUPLICATE, $sugg['nom']];
            }

            $this->db->prepare("INSERT INTO CATEGORIE (nom) VALUES (:nom)")
                     ->execute([':nom' => $sugg['nom']]);

            $this->db->prepare(
                "UPDATE SUGGESTION_CATEGORIE
                 SET statut = 'ACCEPTEE', id_traitant = :t, date_traitement = CURRENT_TIMESTAMP
                 WHERE id = :id"
            )->execute([':t' => $traitantId, ':id' => $id]);

            $this->db->commit();
            return [self::OK, $sugg['nom']];
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function refuse(int $id, int $traitantId, string $motif): array
    {
        $stmt = $this->db->prepare(
            "UPDATE SUGGESTION_CATEGORIE
             SET statut = 'REFUSEE', motif_refus = :motif,
                 id_traitant = :t, date_traitement = CURRENT_TIMESTAMP
             WHERE id = :id AND statut = 'EN_ATTENTE'"
        );
        $stmt->execute([':motif' => $motif, ':t' => $traitantId, ':id' => $id]);

        if ($stmt->rowCount() === 0) {
            return [self::NOT_FOUND, null];
        }
        $n = $this->db->prepare("SELECT nom FROM SUGGESTION_CATEGORIE WHERE id = :id");
        $n->execute([':id' => $id]);
        return [self::OK, $n->fetchColumn()];
    }
}
