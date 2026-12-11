<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class UtilisateurModel
{
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM UTILISATEUR WHERE email = :email'
        );
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nom, prenom, email, role, actif, date_creation FROM UTILISATEUR WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findByIdWithPassword(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM UTILISATEUR WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM UTILISATEUR WHERE email = :email';
        $params = [':email' => $email];
        if ($excludeId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO UTILISATEUR (nom, prenom, email, mot_de_passe, role, actif)
             VALUES (:nom, :prenom, :email, :mot_de_passe, :role, :actif)'
        );
        $stmt->execute([
            ':nom'        => $data['nom'],
            ':prenom'     => $data['prenom'],
            ':email'      => $data['email'],
            ':mot_de_passe' => $data['mot_de_passe'],
            ':role'       => 'UTILISATEUR',
            ':actif'      => 1,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [':id' => $id];

        if (isset($data['nom'])) {
            $fields[] = 'nom = :nom';
            $params[':nom'] = $data['nom'];
        }
        if (isset($data['prenom'])) {
            $fields[] = 'prenom = :prenom';
            $params[':prenom'] = $data['prenom'];
        }
        if (isset($data['email'])) {
            $fields[] = 'email = :email';
            $params[':email'] = $data['email'];
        }

        if (empty($fields)) {
            return false;
        }

        $sql = 'UPDATE UTILISATEUR SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function changePassword(int $id, string $hash): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE UTILISATEUR SET mot_de_passe = :mot_de_passe WHERE id = :id'
        );
        return $stmt->execute([
            ':mot_de_passe' => $hash,
            ':id' => $id,
        ]);
    }

    public function setActif(int $id, bool $actif): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE UTILISATEUR SET actif = :actif WHERE id = :id'
        );
        return $stmt->execute([
            ':actif' => $actif ? 1 : 0,
            ':id' => $id,
        ]);
    }

    public function updateRole(int $id, string $role): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE UTILISATEUR SET role = :role WHERE id = :id'
        );
        return $stmt->execute([
            ':role' => $role,
            ':id' => $id,
        ]);
    }

    public function all(?string $search = null, int $offset = 0, int $limit = 20): array
    {
        $sql = 'SELECT id, nom, prenom, email, role, actif, date_creation FROM UTILISATEUR';
        $params = [];

        if ($search !== null && $search !== '') {
            $sql .= ' WHERE nom LIKE :search OR prenom LIKE :search OR email LIKE :search';
            $params[':search'] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY date_creation DESC LIMIT :limit OFFSET :offset';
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

    public function countAll(?string $search = null): int
    {
        $sql = 'SELECT COUNT(*) FROM UTILISATEUR';
        $params = [];
        if ($search !== null && $search !== '') {
            $sql .= ' WHERE nom LIKE :search OR prenom LIKE :search OR email LIKE :search';
            $params[':search'] = '%' . $search . '%';
        }
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
