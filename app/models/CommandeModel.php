<?php

declare(strict_types=1);

namespace app\models;

use PDO;

final class CommandeModel
{
    public function __construct(private PDO $db)
    {
    }

    public function all(): array
    {
        return $this->db->query(
            "SELECT c.id, c.client, c.montant, c.statut, c.date_cmd,
                    GROUP_CONCAT(f.titre, ', ') AS films,
                    COUNT(cf.id_film) AS nombre_films
             FROM commandes c
             LEFT JOIN commande_films cf ON cf.id_commande = c.id
             LEFT JOIN FILM f ON f.id = cf.id_film
             GROUP BY c.id, c.client, c.montant, c.statut, c.date_cmd
             ORDER BY c.id DESC"
        )->fetchAll();
    }
}
