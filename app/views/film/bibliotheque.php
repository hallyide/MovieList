<?php
$titre  = 'Ma bibliothèque';
$active = 'bibliotheque';

$categories = ['Action', 'Animation', 'Comédie', 'Drame', 'Fantastique', 'Science-fiction', 'Thriller'];

$films = [
    ['id' => 1, 'titre' => 'Inception',        'annee' => 2010, 'type' => 'FILM',  'categorie' => 'Science-fiction', 'statut' => 'TERMINE',    'c1' => '#1e3a8a', 'c2' => '#0ea5e9'],
    ['id' => 2, 'titre' => 'Breaking Bad',     'annee' => 2008, 'type' => 'SERIE', 'categorie' => 'Drame',           'statut' => 'EN_COURS',   'c1' => '#14532d', 'c2' => '#84cc16'],
    ['id' => 3, 'titre' => 'Your Name',        'annee' => 2016, 'type' => 'FILM',  'categorie' => 'Animation',       'statut' => 'A_REGARDER', 'c1' => '#9d174d', 'c2' => '#f97316'],
    ['id' => 4, 'titre' => 'The Dark Knight',  'annee' => 2008, 'type' => 'FILM',  'categorie' => 'Action',          'statut' => 'TERMINE',    'c1' => '#111827', 'c2' => '#6b7280'],
    ['id' => 5, 'titre' => 'Stranger Things',  'annee' => 2016, 'type' => 'SERIE', 'categorie' => 'Fantastique',     'statut' => 'A_REGARDER', 'c1' => '#7f1d1d', 'c2' => '#ef4444'],
    ['id' => 6, 'titre' => 'Interstellar',     'annee' => 2014, 'type' => 'FILM',  'categorie' => 'Science-fiction', 'statut' => 'TERMINE',    'c1' => '#0f172a', 'c2' => '#7c3aed'],
    ['id' => 7, 'titre' => 'The Office',       'annee' => 2005, 'type' => 'SERIE', 'categorie' => 'Comédie',         'statut' => 'EN_COURS',   'c1' => '#78350f', 'c2' => '#f59e0b'],
    ['id' => 8, 'titre' => 'Seven',            'annee' => 1995, 'type' => 'FILM',  'categorie' => 'Thriller',        'statut' => 'A_REGARDER', 'c1' => '#365314', 'c2' => '#a3a3a3'],
];

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Ma bibliothèque</h1>
        <p class="muted">60 films et séries</p>
    </div>
    <a href="/film/ajouter" class="btn btn-primary">+ Ajouter</a>
</div>

<!-- Exemple : message après suppression -->
<div class="alert alert-success" data-dismissible>
    « Seven » a été déplacé dans la corbeille.
    <a href="/corbeille" class="link">Voir la corbeille</a>
    <button type="button" class="alert-close" data-dismiss>&times;</button>
</div>

<form method="get" action="/bibliotheque" class="toolbar">
    <div class="search">
        <span class="search-icon">🔍</span>
        <input type="search" name="q" placeholder="Rechercher un titre…" value="">
    </div>

    <select name="categorie">
        <option value="">Toutes les catégories</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= e($c) ?>"><?= e($c) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="type">
        <option value="">Film et série</option>
        <option value="FILM">Films</option>
        <option value="SERIE">Séries</option>
    </select>

    <select name="statut">
        <option value="">Tous les statuts</option>
        <option value="A_REGARDER">À regarder</option>
        <option value="EN_COURS">En cours</option>
        <option value="TERMINE">Terminé</option>
    </select>

    <select name="tri">
        <option value="titre_asc">Titre (A → Z)</option>
        <option value="titre_desc">Titre (Z → A)</option>
        <option value="annee_desc">Année (récent)</option>
        <option value="annee_asc">Année (ancien)</option>
    </select>

    <button type="submit" class="btn btn-secondary">Filtrer</button>
</form>

<!-- Exemple : erreur de chargement (à afficher en cas de problème)
<div class="alert alert-danger">
    Impossible de charger ta bibliothèque. <a href="/bibliotheque" class="link">Réessayer</a>
</div>
-->

<div class="film-grid">
    <?php foreach ($films as $f): ?>
        <?php include __DIR__ . '/_card.php'; ?>
    <?php endforeach; ?>
</div>

<!-- Exemple : bibliothèque vide (à afficher quand il n'y a aucun résultat)
<div class="empty">
    <div class="empty-icon">🎞️</div>
    <h3>Ta bibliothèque est vide</h3>
    <p class="muted">Commence par ajouter ton premier film ou ta première série.</p>
    <a href="/film/ajouter" class="btn btn-primary">+ Ajouter un film</a>
</div>
-->

<nav class="pagination" aria-label="Pagination">
    <a href="#" class="page disabled">‹</a>
    <a href="#" class="page active">1</a>
    <a href="#" class="page">2</a>
    <a href="#" class="page">3</a>
    <a href="#" class="page">4</a>
    <a href="#" class="page">›</a>
</nav>

<?php include __DIR__ . '/../layout/footer.php'; ?>