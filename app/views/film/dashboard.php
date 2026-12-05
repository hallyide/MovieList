<?php
$titre  = 'Dashboard';
$active = 'dashboard';

$stats = [
    ['label' => 'Films',           'valeur' => 42, 'icone' => '🎬', 'classe' => 'stat-primary'],
    ['label' => 'Séries',          'valeur' => 18, 'icone' => '📺', 'classe' => 'stat-info'],
    ['label' => 'À regarder',      'valeur' => 23, 'icone' => '⏳', 'classe' => 'stat-muted'],
    ['label' => 'En cours',        'valeur' => 9,  'icone' => '▶️', 'classe' => 'stat-warning'],
    ['label' => 'Terminés',        'valeur' => 28, 'icone' => '✅', 'classe' => 'stat-success'],
];

$derniers = [
    ['id' => 1, 'titre' => 'Inception',          'annee' => 2010, 'type' => 'FILM',  'categorie' => 'Science-fiction', 'statut' => 'TERMINE',    'c1' => '#1e3a8a', 'c2' => '#0ea5e9'],
    ['id' => 2, 'titre' => 'Breaking Bad',       'annee' => 2008, 'type' => 'SERIE', 'categorie' => 'Drame',           'statut' => 'EN_COURS',   'c1' => '#14532d', 'c2' => '#84cc16'],
    ['id' => 3, 'titre' => 'Your Name',          'annee' => 2016, 'type' => 'FILM',  'categorie' => 'Animation',       'statut' => 'A_REGARDER', 'c1' => '#9d174d', 'c2' => '#f97316'],
    ['id' => 4, 'titre' => 'The Dark Knight',    'annee' => 2008, 'type' => 'FILM',  'categorie' => 'Action',          'statut' => 'TERMINE',    'c1' => '#111827', 'c2' => '#6b7280'],
    ['id' => 5, 'titre' => 'Stranger Things',    'annee' => 2016, 'type' => 'SERIE', 'categorie' => 'Fantastique',     'statut' => 'A_REGARDER', 'c1' => '#7f1d1d', 'c2' => '#ef4444'],
];

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Bonjour, Marouane 👋</h1>
        <p class="muted">Voici un aperçu de ta bibliothèque.</p>
    </div>
    <a href="/film/ajouter" class="btn btn-primary">+ Ajouter un film</a>
</div>

<!-- Exemple : message de bienvenue après connexion -->
<div class="alert alert-info" data-dismissible>
    Connexion réussie. Tes préférences ont été chargées.
    <button type="button" class="alert-close" data-dismiss>&times;</button>
</div>

<section class="stats">
    <?php foreach ($stats as $s): ?>
        <div class="stat <?= e($s['classe']) ?>">
            <div class="stat-icon"><?= $s['icone'] ?></div>
            <div>
                <div class="stat-value"><?= (int)$s['valeur'] ?></div>
                <div class="stat-label"><?= e($s['label']) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<section class="section">
    <div class="section-head">
        <h2>Derniers ajouts</h2>
        <a href="/bibliotheque" class="link">Voir toute la bibliothèque →</a>
    </div>

    <div class="film-grid">
        <?php foreach ($derniers as $f): ?>
            <?php include __DIR__ . '/_card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <h2 class="mb">Raccourcis</h2>
    <div class="shortcuts">
        <a href="/film/ajouter" class="shortcut"><span>➕</span><strong>Ajouter un film</strong><small>Film ou série</small></a>
        <a href="/bibliotheque" class="shortcut"><span>🎞️</span><strong>Ma bibliothèque</strong><small>Tout consulter</small></a>
        <a href="/categories"   class="shortcut"><span>🏷️</span><strong>Catégories</strong><small>Organiser</small></a>
        <a href="/corbeille"    class="shortcut"><span>🗑️</span><strong>Corbeille</strong><small>Restaurer</small></a>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>