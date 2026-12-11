<<<<<<< HEAD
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
=======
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
>>>>>>> 08fff17bb9a90c3a81471f2b41b6d411da384970
