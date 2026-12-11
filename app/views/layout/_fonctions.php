<<<<<<< HEAD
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
=======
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
    'SERIE' => 'Série',
];

if (!function_exists('poster_style')) {
    /** Couleurs de l'affiche + image si elle existe. */
    function poster_style(array $f): string
    {
        $s = '--c1: ' . $f['c1'] . '; --c2: ' . $f['c2'] . ';';
        if (!empty($f['image'])) {
            $s .= " background-image: url('" . $f['image'] . "'); background-size: cover; background-position: center;";
        }
        return $s;
    }
}

if (!function_exists('csrf_field')) {
    /** À aligner avec le middleware CSRF de Marouane (nom du champ et clé de session). */
    function csrf_field(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
    }
}
>>>>>>> 08fff17bb9a90c3a81471f2b41b6d411da384970
