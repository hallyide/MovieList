<<<<<<< HEAD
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
=======
<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class FilmModel
{
    public const TYPES   = ['FILM', 'SERIE'];
    public const STATUTS = ['A_REGARDER', 'EN_COURS', 'TERMINE'];

    private const SORTS = [
        'titre' => 'f.titre',
        'annee' => 'f.annee',
        'date'  => 'f.date_creation',
    ];

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // ---------------------------------------------------------------
    // LISTE (bibliothèque) : recherche + filtres + tri + pagination
    // ---------------------------------------------------------------
    public function getBibliotheque(int $userId, array $filters, int $page, int $perPage): array
    {
        $params = [];
        $where  = $this->buildWhere($userId, $filters, $params);

        // Total
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM FILM f WHERE $where");
        $stmt->execute($params);
        $total = (int) $stmt->fetchColumn();

        // Tri (liste blanche : jamais de valeur utilisateur dans l'ORDER BY)
        $col = self::SORTS[$filters['tri']] ?? self::SORTS['date'];
        $dir = ($filters['ordre'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';

        $perPage = max(1, $perPage);
        $pages   = max(1, (int) ceil($total / $perPage));
        $page    = min(max(1, $page), $pages);
        $offset  = ($page - 1) * $perPage;

        $sql = "SELECT f.*, c.nom AS categorie
                FROM FILM f
                LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
                WHERE $where
                ORDER BY $col $dir, f.id DESC
                LIMIT $perPage OFFSET $offset"; // entiers castés, pas d'injection possible
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return [
            'items'      => $stmt->fetchAll(),
            'pagination' => [
                'page'    => $page,
                'pages'   => $pages,
                'total'   => $total,
                'perPage' => $perPage,
            ],
        ];
    }

    private function buildWhere(int $userId, array $f, array &$params): string
    {
        $where = ['f.id_utilisateur = :uid', 'f.est_supprime = 0'];
        $params[':uid'] = $userId;

        if (($f['q'] ?? '') !== '') {
            $where[] = 'f.titre LIKE :q';
            $params[':q'] = '%' . addcslashes($f['q'], '%_\\') . '%';
        }
        if (in_array($f['type'] ?? '', self::TYPES, true)) {
            $where[] = 'f.type = :type';
            $params[':type'] = $f['type'];
        }
        if (in_array($f['statut'] ?? '', self::STATUTS, true)) {
            $where[] = 'f.statut = :statut';
            $params[':statut'] = $f['statut'];
        }
        if (!empty($f['categorie'])) {
            $where[] = 'f.id_categorie = :cat';
            $params[':cat'] = (int) $f['categorie'];
        }
        return implode(' AND ', $where);
    }

    // ---------------------------------------------------------------
    // DÉTAIL (avec contrôle de propriété)
    // ---------------------------------------------------------------
    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT f.*, c.nom AS categorie
             FROM FILM f
             LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
             WHERE f.id = :id AND f.id_utilisateur = :uid AND f.est_supprime = 0"
        );
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->fetch() ?: null;
    }

    public function findDeletedForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM FILM
             WHERE id = :id AND id_utilisateur = :uid AND est_supprime = 1"
        );
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->fetch() ?: null;
    }

    // ---------------------------------------------------------------
    // CRÉATION / MODIFICATION
    // ---------------------------------------------------------------
    public function create(int $userId, array $d): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO FILM
               (titre, description, image, annee, type, statut, note,
                est_supprime, id_utilisateur, id_categorie)
             VALUES
               (:titre, :description, :image, :annee, :type, :statut, :note,
                0, :uid, :cat)"
        );
        $stmt->execute([
            ':titre'       => $d['titre'],
            ':description' => $d['description'],
            ':image'       => $d['image'],
            ':annee'       => $d['annee'],
            ':type'        => $d['type'],
            ':statut'      => $d['statut'],
            ':note'        => $d['note'],
            ':uid'         => $userId,
            ':cat'         => $d['id_categorie'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    /** Ne met à jour que les champs autorisés (jamais id_utilisateur / est_supprime). */
    public function update(int $id, int $userId, array $d): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE FILM SET
                titre = :titre, description = :description, image = :image,
                annee = :annee, type = :type, statut = :statut, note = :note,
                id_categorie = :cat, date_modification = NOW()
             WHERE id = :id AND id_utilisateur = :uid AND est_supprime = 0"
        );
        return $stmt->execute([
            ':titre'       => $d['titre'],
            ':description' => $d['description'],
            ':image'       => $d['image'],
            ':annee'       => $d['annee'],
            ':type'        => $d['type'],
            ':statut'      => $d['statut'],
            ':note'        => $d['note'],
            ':cat'         => $d['id_categorie'],
            ':id'          => $id,
            ':uid'         => $userId,
        ]);
    }

    // ---------------------------------------------------------------
    // SUPPRESSION / CORBEILLE
    // ---------------------------------------------------------------
    public function softDelete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE FILM SET est_supprime = 1, date_suppression = NOW()
             WHERE id = :id AND id_utilisateur = :uid AND est_supprime = 0"
        );
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public function restore(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE FILM SET est_supprime = 0, date_suppression = NULL
             WHERE id = :id AND id_utilisateur = :uid AND est_supprime = 1"
        );
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public function forceDelete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM FILM
             WHERE id = :id AND id_utilisateur = :uid AND est_supprime = 1"
        );
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public function getDeleted(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT f.*, c.nom AS categorie
             FROM FILM f
             LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
             WHERE f.id_utilisateur = :uid AND f.est_supprime = 1
             ORDER BY f.date_suppression DESC"
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    // ---------------------------------------------------------------
    // DASHBOARD
    // ---------------------------------------------------------------
    public function getStats(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT
                COUNT(*)                                   AS total,
                COALESCE(SUM(type = 'FILM'), 0)            AS films,
                COALESCE(SUM(type = 'SERIE'), 0)           AS series,
                COALESCE(SUM(statut = 'A_REGARDER'), 0)    AS a_regarder,
                COALESCE(SUM(statut = 'EN_COURS'), 0)      AS en_cours,
                COALESCE(SUM(statut = 'TERMINE'), 0)       AS termine
             FROM FILM
             WHERE id_utilisateur = :uid AND est_supprime = 0"
        );
        $stmt->execute([':uid' => $userId]);
        return array_map('intval', $stmt->fetch());
    }

    public function getLatest(int $userId, int $limit = 6): array
    {
        $limit = max(1, $limit);
        $stmt = $this->db->prepare(
            "SELECT f.*, c.nom AS categorie
             FROM FILM f
             LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
             WHERE f.id_utilisateur = :uid AND f.est_supprime = 0
             ORDER BY f.date_creation DESC, f.id DESC
             LIMIT $limit"
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function getCountByCategorie(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(c.nom, 'Sans catégorie') AS categorie, COUNT(*) AS total
             FROM FILM f
             LEFT JOIN CATEGORIE c ON c.id = f.id_categorie
             WHERE f.id_utilisateur = :uid AND f.est_supprime = 0
             GROUP BY c.id, c.nom
             ORDER BY total DESC"
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function getByCategorie(int $catId, int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT id, titre, annee, type FROM FILM
            WHERE id_categorie = :c AND id_utilisateur = :uid AND est_supprime = 0
            ORDER BY titre ASC"
        );
        $stmt->execute([':c' => $catId, ':uid' => $userId]);
        return $stmt->fetchAll();
    }
}
>>>>>>> 08fff17bb9a90c3a81471f2b41b6d411da384970
