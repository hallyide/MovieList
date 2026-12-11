<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class FilmModel
{
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findAllByUser(int $userId, array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $sql = "SELECT f.*, c.nom AS categorie
                FROM FILM f
                LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
                WHERE f.id_utilisateur = :user_id AND f.est_supprime = 0";
        $params = [':user_id' => $userId];

        if (!empty($filters['q'])) {
            $sql .= " AND f.titre LIKE :q";
            $params[':q'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['type'])) {
            $sql .= " AND f.type = :type";
            $params[':type'] = $filters['type'];
        }
        if (!empty($filters['statut'])) {
            $sql .= " AND f.statut = :statut";
            $params[':statut'] = $filters['statut'];
        }
        if (!empty($filters['categorie'])) {
            $sql .= " AND f.id_categorie = :categorie";
            $params[':categorie'] = (int)$filters['categorie'];
        }

        $orderBy = "f.date_creation DESC";
        if (!empty($filters['tri'])) {
            switch ($filters['tri']) {
                case 'titre_asc': $orderBy = "f.titre ASC"; break;
                case 'titre_desc': $orderBy = "f.titre DESC"; break;
                case 'annee_desc': $orderBy = "f.annee DESC"; break;
                case 'annee_asc': $orderBy = "f.annee ASC"; break;
                case 'date_desc': $orderBy = "f.date_creation DESC"; break;
            }
        }

        $sql .= " ORDER BY $orderBy LIMIT :limit OFFSET :offset";
        $params[':limit'] = $limit;
        $params[':offset'] = $offset;

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            if ($key === ':limit' || $key === ':offset') {
                $stmt->bindValue($key, (int)$value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $value);
            }
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countByUser(int $userId, array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM FILM f WHERE f.id_utilisateur = :user_id AND f.est_supprime = 0";
        $params = [':user_id' => $userId];

        if (!empty($filters['q'])) {
            $sql .= " AND f.titre LIKE :q";
            $params[':q'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['type'])) {
            $sql .= " AND f.type = :type";
            $params[':type'] = $filters['type'];
        }
        if (!empty($filters['statut'])) {
            $sql .= " AND f.statut = :statut";
            $params[':statut'] = $filters['statut'];
        }
        if (!empty($filters['categorie'])) {
            $sql .= " AND f.id_categorie = :categorie";
            $params[':categorie'] = (int)$filters['categorie'];
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function findByIdForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT f.*, c.nom AS categorie
             FROM FILM f
             LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
             WHERE f.id = :id AND f.id_utilisateur = :user_id AND f.est_supprime = 0"
        );
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        return $stmt->fetch() ?: null;
    }

    public function findDeletedByIdForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT f.*, c.nom AS categorie
             FROM FILM f
             LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
             WHERE f.id = :id AND f.id_utilisateur = :user_id AND f.est_supprime = 1"
        );
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO FILM (titre, description, image, annee, type, statut, note, est_supprime, id_utilisateur, id_categorie)
             VALUES (:titre, :description, :image, :annee, :type, :statut, :note, 0, :id_utilisateur, :id_categorie)"
        );
        $stmt->execute([
            ':titre'         => $data['titre'],
            ':description'   => $data['description'],
            ':image'         => $data['image'],
            ':annee'         => $data['annee'],
            ':type'          => $data['type'],
            ':statut'        => $data['statut'],
            ':note'          => $data['note'],
            ':id_utilisateur' => $data['id_utilisateur'],
            ':id_categorie'  => $data['id_categorie'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE FILM SET titre = :titre, description = :description, image = :image, annee = :annee,
                    type = :type, statut = :statut, note = :note, id_categorie = :id_categorie
             WHERE id = :id AND id_utilisateur = :user_id AND est_supprime = 0"
        );
        return $stmt->execute([
            ':titre'        => $data['titre'],
            ':description'  => $data['description'],
            ':image'        => $data['image'],
            ':annee'        => $data['annee'],
            ':type'         => $data['type'],
            ':statut'       => $data['statut'],
            ':note'         => $data['note'],
            ':id_categorie' => $data['id_categorie'],
            ':id'           => $id,
            ':user_id'      => $userId,
        ]);
    }

    public function softDelete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE FILM SET est_supprime = 1, date_suppression = NOW()
             WHERE id = :id AND id_utilisateur = :user_id AND est_supprime = 0"
        );
        return $stmt->execute([':id' => $id, ':user_id' => $userId]);
    }

    public function restore(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE FILM SET est_supprime = 0, date_suppression = NULL
             WHERE id = :id AND id_utilisateur = :user_id AND est_supprime = 1"
        );
        return $stmt->execute([':id' => $id, ':user_id' => $userId]);
    }

    public function forceDelete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM FILM WHERE id = :id AND id_utilisateur = :user_id AND est_supprime = 1"
        );
        return $stmt->execute([':id' => $id, ':user_id' => $userId]);
    }

    public function deletedByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT f.*, c.nom AS categorie
             FROM FILM f
             LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
             WHERE f.id_utilisateur = :user_id AND f.est_supprime = 1
             ORDER BY f.date_suppression DESC"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function statsForUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT 
                SUM(CASE WHEN type = 'FILM' THEN 1 ELSE 0 END) as films,
                SUM(CASE WHEN type = 'SERIE' THEN 1 ELSE 0 END) as series,
                SUM(CASE WHEN statut = 'A_REGARDER' THEN 1 ELSE 0 END) as a_regarder,
                SUM(CASE WHEN statut = 'EN_COURS' THEN 1 ELSE 0 END) as en_cours,
                SUM(CASE WHEN statut = 'TERMINE' THEN 1 ELSE 0 END) as termine,
                COUNT(*) as total
             FROM FILM WHERE id_utilisateur = :user_id AND est_supprime = 0"
        );
        $stmt->execute([':user_id' => $userId]);
        $row = $stmt->fetch() ?: [];
        return [
            'films'      => (int)($row['films'] ?? 0),
            'series'     => (int)($row['series'] ?? 0),
            'a_regarder' => (int)($row['a_regarder'] ?? 0),
            'en_cours'   => (int)($row['en_cours'] ?? 0),
            'termine'    => (int)($row['termine'] ?? 0),
            'total'      => (int)($row['total'] ?? 0),
        ];
    }

    public function latestByUser(int $userId, int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT f.*, c.nom AS categorie
             FROM FILM f
             LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
             WHERE f.id_utilisateur = :user_id AND f.est_supprime = 0
             ORDER BY f.date_creation DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
