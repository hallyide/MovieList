<?php

namespace app\models;

use PDO;

class StatistiqueModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function globales(): array
    {
        return [
            'utilisateurs_actifs'  => (int) $this->db->query(
                "SELECT COUNT(*) FROM UTILISATEUR WHERE actif = 1")->fetchColumn(),
            'total_films'          => (int) $this->db->query(
                "SELECT COUNT(*) FROM FILM WHERE est_supprime = 0 AND type = 'FILM'")->fetchColumn(),
            'total_series'         => (int) $this->db->query(
                "SELECT COUNT(*) FROM FILM WHERE est_supprime = 0 AND type = 'SERIE'")->fetchColumn(),
            'suggestions_attente'  => (int) $this->db->query(
                "SELECT COUNT(*) FROM SUGGESTION_CATEGORIE WHERE statut = 'EN_ATTENTE'")->fetchColumn(),
        ];
    }

    public function topCategories(int $limit = 5): array
    {
        $limit = max(1, $limit);
        return $this->db->query(
            "SELECT c.nom, COUNT(f.id) AS total
             FROM CATEGORIE c
             JOIN FILM f ON f.id_categorie = c.id AND f.est_supprime = 0
             GROUP BY c.id, c.nom
             ORDER BY total DESC, c.nom ASC
             LIMIT $limit"
        )->fetchAll();
    }
}