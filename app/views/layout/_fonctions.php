<?php
// Fonctions et constantes d'affichage communes (aucune logique metier)
if (!function_exists('e')) {
    function e($valeur): string
    {
        return htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8');
    }
}

$LABELS_STATUT = [
    'A_REGARDER' => ['label' => 'À regarder', 'classe' => 'badge-info'],
    'EN_COURS'   => ['label' => 'En cours',   'classe' => 'badge-warning'],
    'TERMINE'    => ['label' => 'Termine',    'classe' => 'badge-success'],
];

$LABELS_TYPE = [
    'FILM'  => 'Film',
    'SERIE' => 'Serie',
];