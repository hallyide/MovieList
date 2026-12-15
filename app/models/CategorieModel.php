<?php

declare(strict_types=1);
namespace app\models;

use PDO;

class CategorieModel
{
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        return $this->db->query("SELECT * FROM CATEGORIE ORDER BY nom ASC")->fetchAll();
    }

    public function all(): array
    {
        return $this->getAll();
    }

    public function getNamesOnly(): array
    {
        return $this->db->query("SELECT id, nom FROM CATEGORIE ORDER BY nom ASC")->fetchAll();
    }

    /** Liste avec le nombre de films ACTIFS de l'utilisateur connecté. */
    public function getAllWithCount(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT c.*, COUNT(f.id) AS nb_films
             FROM CATEGORIE c
             LEFT JOIN FILM f ON f.id_categorie = c.id
                              AND f.id_utilisateur = :uid
                              AND f.est_supprime = 0
             GROUP BY c.id
             ORDER BY c.nom ASC"
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM CATEGORIE WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function exists(int $id): bool
    {
        return $this->findById($id) !== null;
    }

    public function nameExists(string $nom, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM CATEGORIE WHERE nom = :nom";
        $params = [':nom' => $nom];
        if ($excludeId !== null) {
            $sql .= " AND id <> :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(string $nom): int
    {
        $stmt = $this->db->prepare("INSERT INTO CATEGORIE (nom) VALUES (:nom)");
        $stmt->execute([':nom' => $nom]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $nom): bool
    {
        $stmt = $this->db->prepare("UPDATE CATEGORIE SET nom = :nom WHERE id = :id");
        return $stmt->execute([':nom' => $nom, ':id' => $id]);
    }

    /** ON DELETE SET NULL conserve les films sans catégorie. */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM CATEGORIE WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
