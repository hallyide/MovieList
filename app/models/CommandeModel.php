<?php

declare(strict_types=1);

namespace app\models;

use PDO;

final class CommandeModel
{
    public function __construct(private PDO $db)
    {
    }

    // Récupérer toutes les commandes
    public function all(): array
    {
        $sql = "
            SELECT c.id, c.client, c.montant, c.statut, c.date_cmd,
                   GROUP_CONCAT(f.titre, ', ') AS films,
                   COUNT(cf.id_film) AS nombre_films
            FROM commandes c
            LEFT JOIN commande_films cf ON cf.id_commande = c.id
            LEFT JOIN FILM f ON f.id = cf.id_film
            GROUP BY c.id, c.client, c.montant, c.statut, c.date_cmd
            ORDER BY c.id DESC
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Trouver une commande par son ID
    public function find(int $id): ?array
    {
        $sql = "
            SELECT c.id, c.client, c.montant, c.statut, c.date_cmd,
                   GROUP_CONCAT(f.titre, ', ') AS films,
                   COUNT(cf.id_film) AS nombre_films
            FROM commandes c
            LEFT JOIN commande_films cf ON cf.id_commande = c.id
            LEFT JOIN FILM f ON f.id = cf.id_film
            WHERE c.id = :id
            GROUP BY c.id, c.client, c.montant, c.statut, c.date_cmd
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $commande = $stmt->fetch(PDO::FETCH_ASSOC);

        return $commande ?: null;
    }

    // Créer une commande
    public function create(array $data): int
    {
        $sql = "
            INSERT INTO commandes (client, montant, statut, date_cmd)
            VALUES (:client, :montant, :statut, :date_cmd)
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'client' => $data['client'],
            'montant' => $data['montant'],
            'statut' => $data['statut'],
            'date_cmd' => $data['date_cmd'] ?? date('Y-m-d H:i:s')
        ]);

        return (int) $this->db->lastInsertId();
    }

    // Modifier une commande
    public function update(int $id, array $data): bool
    {
        $sql = "
            UPDATE commandes
            SET client = :client,
                montant = :montant,
                statut = :statut,
                date_cmd = :date_cmd
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'client' => $data['client'],
            'montant' => $data['montant'],
            'statut' => $data['statut'],
            'date_cmd' => $data['date_cmd']
        ]);
    }

    // Supprimer une commande
    public function delete(int $id): bool
    {
        $this->db->beginTransaction();

        try {
            // Supprimer d'abord les associations avec les films
            $stmt = $this->db->prepare(
                "DELETE FROM commande_films WHERE id_commande = :id"
            );

            $stmt->execute(['id' => $id]);

            // Supprimer ensuite la commande
            $stmt = $this->db->prepare(
                "DELETE FROM commandes WHERE id = :id"
            );

            $stmt->execute(['id' => $id]);

            $deleted = $stmt->rowCount() > 0;

            $this->db->commit();

            return $deleted;

        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
