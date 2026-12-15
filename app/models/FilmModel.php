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
            "INSERT INTO FILM (titre, description, image, annee, type, statut, note, prix, est_supprime, id_utilisateur, id_categorie)
             VALUES (:titre, :description, :image, :annee, :type, :statut, :note, :prix, 0, :id_utilisateur, :id_categorie)"
        );
        $stmt->execute([
            ':titre'         => $data['titre'],
            ':description'   => $data['description'],
            ':image'         => $data['image'],
            ':annee'         => $data['annee'],
            ':type'          => $data['type'],
            ':statut'        => $data['statut'],
            ':note'          => $data['note'],
            ':prix'          => $data['prix'],
            ':id_utilisateur' => $data['id_utilisateur'],
            ':id_categorie'  => $data['id_categorie'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $data): bool
    {
        $stmt = $this->db->prepare(
                "UPDATE FILM SET titre = :titre, description = :description, image = :image, annee = :annee,
                    type = :type, statut = :statut, note = :note, prix = :prix, id_categorie = :id_categorie,
                    date_modification = CURRENT_TIMESTAMP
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
            ':prix'         => $data['prix'],
            ':id_categorie' => $data['id_categorie'],
            ':id'           => $id,
            ':user_id'      => $userId,
        ]);
    }

    public function softDelete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE FILM SET est_supprime = 1, date_suppression = CURRENT_TIMESTAMP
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

    public function getDeleted(int $userId): array
    {
        return $this->deletedByUser($userId);
    }

    public function findDeletedForUser(int $id, int $userId): ?array
    {
        return $this->findDeletedByIdForUser($id, $userId);
    }

    public function getByCategorie(int $categoryId, int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM FILM
             WHERE id_categorie = :category_id AND id_utilisateur = :user_id AND est_supprime = 0
             ORDER BY titre ASC"
        );
        $stmt->execute([':category_id' => $categoryId, ':user_id' => $userId]);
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

    public function availableForPurchase(int $userId, array $filters = []): array
    {
        $sql = "SELECT f.*, c.nom AS categorie, u.prenom AS vendeur_prenom, u.nom AS vendeur_nom
                FROM FILM f
                LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
                JOIN UTILISATEUR u ON u.id = f.id_utilisateur
                WHERE f.est_supprime = 0 AND u.role IN ('GESTIONNAIRE', 'ADMIN') AND f.id_utilisateur <> :user_id
                  AND NOT EXISTS (SELECT 1 FROM achats a WHERE a.id_film = f.id AND a.id_utilisateur = :buyer_id)";
        $params = [':user_id' => $userId, ':buyer_id' => $userId];
        if (!empty($filters['q'])) {
            $sql .= ' AND f.titre LIKE :q';
            $params[':q'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['categorie'])) {
            $sql .= ' AND f.id_categorie = :categorie';
            $params[':categorie'] = (int)$filters['categorie'];
        }
        $sql .= ' ORDER BY f.date_creation DESC, f.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function purchasedByUser(int $userId, array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $sql = "SELECT f.*, c.nom AS categorie, a.id_commande, cf.prix AS prix_achat
                FROM achats a
                JOIN FILM f ON f.id = a.id_film
                LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
                JOIN commande_films cf ON cf.id_commande = a.id_commande AND cf.id_film = a.id_film
                WHERE a.id_utilisateur = :user_id AND f.est_supprime = 0";
        $params = [':user_id' => $userId];
        if (!empty($filters['q'])) {
            $sql .= ' AND f.titre LIKE :q';
            $params[':q'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['categorie'])) {
            $sql .= ' AND f.id_categorie = :categorie';
            $params[':categorie'] = (int)$filters['categorie'];
        }
        $sql .= ' ORDER BY a.id_commande DESC LIMIT :limit OFFSET :offset';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        foreach ([':q', ':categorie'] as $key) {
            if (array_key_exists($key, $params)) {
                $stmt->bindValue($key, $params[$key]);
            }
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countPurchasedByUser(int $userId, array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM achats a JOIN FILM f ON f.id = a.id_film
                WHERE a.id_utilisateur = :user_id AND f.est_supprime = 0";
        $params = [':user_id' => $userId];
        if (!empty($filters['q'])) {
            $sql .= ' AND f.titre LIKE :q';
            $params[':q'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['categorie'])) {
            $sql .= ' AND f.id_categorie = :categorie';
            $params[':categorie'] = (int)$filters['categorie'];
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function findPurchasedById(int $filmId, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT f.*, c.nom AS categorie, cf.prix AS prix_achat
             FROM achats a JOIN FILM f ON f.id = a.id_film
             JOIN commande_films cf ON cf.id_commande = a.id_commande AND cf.id_film = a.id_film
             LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
             WHERE f.id = :film_id AND a.id_utilisateur = :user_id AND f.est_supprime = 0"
        );
        $stmt->execute([':film_id' => $filmId, ':user_id' => $userId]);
        return $stmt->fetch() ?: null;
    }

    public function purchase(int $filmId, int $userId, string $clientEmail): string
    {
        $this->db->beginTransaction();
        try {
            $filmQuery = $this->db->prepare(
                                "SELECT f.id, f.prix FROM FILM f JOIN UTILISATEUR u ON u.id = f.id_utilisateur
                                 WHERE f.id = :id AND f.est_supprime = 0 AND u.role IN ('GESTIONNAIRE', 'ADMIN')
                                     AND f.id_utilisateur <> :user_id"
            );
            $filmQuery->execute([':id' => $filmId, ':user_id' => $userId]);
            $film = $filmQuery->fetch();
            if (!$film) {
                $this->db->rollBack();
                return 'not_found';
            }

            $existing = $this->db->prepare('SELECT 1 FROM achats WHERE id_utilisateur = :user_id AND id_film = :film_id');
            $existing->execute([':user_id' => $userId, ':film_id' => $filmId]);
            if ($existing->fetchColumn()) {
                $this->db->rollBack();
                return 'already_owned';
            }

            $price = (int)$film['prix'];
            $order = $this->db->prepare(
                "INSERT INTO commandes (client, montant, statut, date_cmd) VALUES (:client, :montant, 'payee', :date_cmd)"
            );
            $order->execute([
                ':client' => $clientEmail,
                ':montant' => $price,
                ':date_cmd' => date('Y-m-d'),
            ]);
            $orderId = (int)$this->db->lastInsertId();
            $this->db->prepare('INSERT INTO commande_films (id_commande, id_film, prix) VALUES (:order_id, :film_id, :price)')
                ->execute([':order_id' => $orderId, ':film_id' => $filmId, ':price' => $price]);
            $this->db->prepare('INSERT INTO achats (id_utilisateur, id_film, id_commande) VALUES (:user_id, :film_id, :order_id)')
                ->execute([':user_id' => $userId, ':film_id' => $filmId, ':order_id' => $orderId]);
            $this->db->commit();
            return 'ok';
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function purchasedStatsForUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total,
                    SUM(CASE WHEN f.type = 'FILM' THEN 1 ELSE 0 END) AS films,
                    SUM(CASE WHEN f.type = 'SERIE' THEN 1 ELSE 0 END) AS series
             FROM achats a JOIN FILM f ON f.id = a.id_film
             WHERE a.id_utilisateur = :user_id AND f.est_supprime = 0"
        );
        $stmt->execute([':user_id' => $userId]);
        $row = $stmt->fetch() ?: [];
        return ['total' => (int)($row['total'] ?? 0), 'films' => (int)($row['films'] ?? 0), 'series' => (int)($row['series'] ?? 0)];
    }

    public function latestPurchasedByUser(int $userId, int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT f.*, c.nom AS categorie FROM achats a JOIN FILM f ON f.id = a.id_film
             LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
             WHERE a.id_utilisateur = :user_id AND f.est_supprime = 0
             ORDER BY a.id_commande DESC LIMIT :limit"
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
