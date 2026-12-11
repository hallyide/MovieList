<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class ParametreModel
{
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByUtilisateur(int $idUtilisateur): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM PARAMETRE WHERE id_utilisateur = :id_utilisateur'
        );
        $stmt->execute([':id_utilisateur' => $idUtilisateur]);
        return $stmt->fetch() ?: null;
    }

    public function createDefault(int $idUtilisateur): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO PARAMETRE (langue, notifications, id_utilisateur)
             VALUES (:langue, :notifications, :id_utilisateur)'
        );
        return $stmt->execute([
            ':langue'         => 'fr',
            ':notifications'  => 1,
            ':id_utilisateur' => $idUtilisateur,
        ]);
    }

    public function update(int $idUtilisateur, array $data): bool
    {
        $fields = [];
        $params = [':id_utilisateur' => $idUtilisateur];

        if (isset($data['langue'])) {
            $fields[] = 'langue = :langue';
            $params[':langue'] = $data['langue'];
        }
        if (isset($data['notifications'])) {
            $fields[] = 'notifications = :notifications';
            $params[':notifications'] = $data['notifications'] ? 1 : 0;
        }

        if (empty($fields)) {
            return false;
        }

        $sql = 'UPDATE PARAMETRE SET ' . implode(', ', $fields) . ' WHERE id_utilisateur = :id_utilisateur';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
}
