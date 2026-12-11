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

    public function all(): array
    {
        $stmt = $this->db->query(
            "SELECT c.*, (SELECT COUNT(*) FROM FILM f WHERE f.id_categorie = c.id AND f.est_supprime = 0) as nb
             FROM CATEGORIE c ORDER BY c.nom ASC"
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM CATEGORIE WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findByName(string $nom): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM CATEGORIE WHERE nom = :nom");
        $stmt->execute([':nom' => $nom]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $nom): int
    {
        $stmt = $this->db->prepare("INSERT INTO CATEGORIE (nom) VALUES (:nom)");
        $stmt->execute([':nom' => $nom]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, string $nom): bool
    {
        $stmt = $this->db->prepare("UPDATE CATEGORIE SET nom = :nom WHERE id = :id");
        return $stmt->execute([':nom' => $nom, ':id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM CATEGORIE WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function filmsByCategorie(int $id, int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT id, titre, annee, type FROM FILM WHERE id_categorie = :id AND id_utilisateur = :user_id AND est_supprime = 0 ORDER BY titre ASC"
        );
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        return $stmt->fetchAll();
    }
    public function getNamesOnly(): array
    {
        return $this->db->query("SELECT id, nom FROM CATEGORIE ORDER BY nom ASC")->fetchAll();
    }
}
