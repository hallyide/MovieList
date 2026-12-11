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
}