<?php

namespace app\models;

use PDO;

class JournalModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Ne doit jamais bloquer l'action principale : on avale les erreurs. */
    public function log(?int $userId, string $action, ?string $details = null): void
    {
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO JOURNAL (id_utilisateur, action, details)
                 VALUES (:uid, :action, :details)"
            );
            $stmt->execute([
                ':uid'     => $userId,
                ':action'  => mb_substr($action, 0, 100),
                ':details' => $details !== null ? mb_substr($details, 0, 255) : null,
            ]);
        } catch (\Throwable $e) {
            error_log('[MovieList] Journal : ' . $e->getMessage());
        }
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM JOURNAL')->fetchColumn();
    }

    public function getPage(int $offset, int $limit): array
    {
        $stmt = $this->db->prepare(
            'SELECT j.id, j.action, j.details, j.date_creation,
                    u.id AS utilisateur_id, u.nom, u.prenom
             FROM JOURNAL j
             LEFT JOIN UTILISATEUR u ON u.id = j.id_utilisateur
             ORDER BY j.date_creation DESC, j.id DESC
             LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Track failures by an irreversible email fingerprint, without storing the address. */
    public function recordLoginFailure(string $email): void
    {
        $fingerprint = hash('sha256', mb_strtolower(trim($email), 'UTF-8'));
        $details = 'sha256:' . $fingerprint;
        $this->log(null, 'ECHEC_CONNEXION', $details);

        try {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM JOURNAL
                 WHERE action = 'ECHEC_CONNEXION' AND details = :details
                   AND date_creation >= datetime('now', '-15 minutes')"
            );
            $stmt->execute([':details' => $details]);
            if ((int)$stmt->fetchColumn() === 5) {
                $this->log(null, 'ECHECS_CONNEXION_REPETES', '5 échecs en 15 min ; ' . $details);
            }
        } catch (\Throwable $e) {
            error_log('[MovieList] Impossible de vérifier les échecs de connexion : ' . $e->getMessage());
        }
    }
}
