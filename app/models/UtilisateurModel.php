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

    /** Role change protected against self-edits and removal of the last active admin. */
    public function changeRoleSafely(int $id, string $role, int $actorId): string
    {
        if (!in_array($role, ['ADMIN', 'GESTIONNAIRE', 'UTILISATEUR'], true)) {
            return 'invalid_role';
        }
        if ($id === $actorId) {
            return 'self_change';
        }
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT role, actif FROM UTILISATEUR WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $target = $stmt->fetch();
            if (!$target) {
                $this->db->rollBack();
                return 'not_found';
            }
            if ($target['role'] === 'ADMIN' && (int)$target['actif'] === 1 && $role !== 'ADMIN') {
                $admins = $this->db->query("SELECT id FROM UTILISATEUR WHERE role = 'ADMIN' AND actif = 1")->fetchAll();
                $count = count($admins);
                if ($count <= 1) {
                    $this->db->rollBack();
                    return 'last_admin';
                }
            }
            $update = $this->db->prepare('UPDATE UTILISATEUR SET role = :role WHERE id = :id');
            $update->execute([':role' => $role, ':id' => $id]);
            $this->db->commit();
            return 'ok';
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /** Account state change with self and last-admin protections. */
    public function setActiveSafely(int $id, bool $active, int $actorId): string
    {
        if (!$active && $id === $actorId) return 'self_change';
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT role, actif FROM UTILISATEUR WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $target = $stmt->fetch();
            if (!$target) {
                $this->db->rollBack();
                return 'not_found';
            }
            if (!$active && $target['role'] === 'ADMIN' && (int)$target['actif'] === 1) {
                $admins = $this->db->query("SELECT id FROM UTILISATEUR WHERE role = 'ADMIN' AND actif = 1")->fetchAll();
                $count = count($admins);
                if ($count <= 1) {
                    $this->db->rollBack();
                    return 'last_admin';
                }
            }
            $update = $this->db->prepare('UPDATE UTILISATEUR SET actif = :actif WHERE id = :id');
            $update->execute([':actif' => $active ? 1 : 0, ':id' => $id]);
            $this->db->commit();
            return 'ok';
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function updateRole(int $id, string $role): bool
    {
        if (!in_array($role, ['ADMIN', 'GESTIONNAIRE', 'UTILISATEUR'], true)) {
            return false;
        }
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

    /** Liste destinée aux gestionnaires : aucune adresse e-mail ni donnée de compte sensible. */
    public function gestionList(): array
    {
        return $this->db->query(
            "SELECT u.id, u.nom, u.prenom, u.role, u.actif,
                    COUNT(f.id) AS nombre_films
             FROM UTILISATEUR u
             LEFT JOIN FILM f ON f.id_utilisateur = u.id AND f.est_supprime = 0
             GROUP BY u.id, u.nom, u.prenom, u.role, u.actif
             ORDER BY u.nom, u.prenom"
        )->fetchAll();
    }

    /** Admin-only account overview for the existing user-management page. */
    public function accountSummary(): array
    {
        $summary = [
            'actifs' => 0,
            'desactives' => 0,
            'roles' => ['ADMIN' => 0, 'GESTIONNAIRE' => 0, 'UTILISATEUR' => 0],
        ];
        $rows = $this->db->query(
            'SELECT role, actif, COUNT(*) AS total
             FROM UTILISATEUR
             GROUP BY role, actif'
        )->fetchAll();
        foreach ($rows as $row) {
            $total = (int)$row['total'];
            if ((int)$row['actif'] === 1) {
                $summary['actifs'] += $total;
            } else {
                $summary['desactives'] += $total;
            }
            if (isset($summary['roles'][$row['role']])) {
                $summary['roles'][$row['role']] += $total;
            }
        }
        return $summary;
    }
}
