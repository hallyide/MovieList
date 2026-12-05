<?php
$titre  = 'Ma bibliothèque';
$active = 'bibliotheque';

$hasFilters = $filters['q'] !== '' || $filters['type'] !== '' || $filters['statut'] !== '' || $filters['categorie'] > 0;

// URL de pagination qui conserve recherche, filtres et tri
$pageUrl = function (int $p) use ($filters): string {
    $params = array_filter(array_merge($filters, ['page' => $p]), fn($v) => $v !== '' && $v !== 0);
    return '/bibliotheque?' . http_build_query($params);
};

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Ma bibliothèque</h1>
        <p class="muted"><?= (int)$pagination['total'] ?> film<?= $pagination['total'] > 1 ? 's' : '' ?> et série<?= $pagination['total'] > 1 ? 's' : '' ?></p>
    </div>
    <a href="/film/ajouter" class="btn btn-primary">+ Ajouter</a>
</div>

<?php include __DIR__ . '/../layout/_flash.php'; ?>

<form method="get" action="/bibliotheque" class="toolbar">
    <div class="search">
        <span class="search-icon">🔍</span>
        <input type="search" name="q" placeholder="Rechercher un titre…" value="<?= e($filters['q']) ?>">
    </div>

    <select name="categorie">
        <option value="">Toutes les catégories</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= $filters['categorie'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="type">
        <option value="">Film et série</option>
        <option value="FILM"  <?= $filters['type'] === 'FILM'  ? 'selected' : '' ?>>Films</option>
        <option value="SERIE" <?= $filters['type'] === 'SERIE' ? 'selected' : '' ?>>Séries</option>
    </select>

    <select name="statut">
        <option value="">Tous les statuts</option>
        <?php foreach ($LABELS_STATUT as $cle => $s): ?>
            <option value="<?= e($cle) ?>" <?= $filters['statut'] === $cle ? 'selected' : '' ?>><?= e($s['label']) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="tri">
        <?php
        $tris = [
            'date_desc'  => 'Ajouté récemment',
            'date_asc'   => 'Ajouté en premier',
            'titre_asc'  => 'Titre (A → Z)',
            'titre_desc' => 'Titre (Z → A)',
            'annee_desc' => 'Année (récent)',
            'annee_asc'  => 'Année (ancien)',
        ];
        foreach ($tris as $val => $label): ?>
            <option value="<?= $val ?>" <?= $filters['tri'] === $val ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn btn-secondary">Filtrer</button>
</form>

<?php if (empty($films)): ?>
    <?php if ($hasFilters): ?>
        <div class="empty">
            <div class="empty-icon">🔎</div>
            <h3>Aucun résultat</h3>
            <p class="muted">Aucun film ne correspond à ta recherche.</p>
            <a href="/bibliotheque" class="btn btn-secondary">Réinitialiser les filtres</a>
        </div>
    <?php else: ?>
        <div class="empty">
            <div class="empty-icon">🎞️</div>
            <h3>Ta bibliothèque est vide</h3>
            <p class="muted">Commence par ajouter ton premier film ou ta première série.</p>
            <a href="/film/ajouter" class="btn btn-primary">+ Ajouter un film</a>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="film-grid">
        <?php foreach ($films as $f): ?>
            <?php include __DIR__ . '/_card.php'; ?>
        <?php endforeach; ?>
    </div>

    <?php if ($pagination['pages'] > 1):
        $p = $pagination['page'];
        $start = max(1, $p - 2);
        $end = min($pagination['pages'], $p + 2); ?>
        <nav class="pagination" aria-label="Pagination">
            <a href="<?= $p > 1 ? e($pageUrl($p - 1)) : '#' ?>" class="page <?= $p <= 1 ? 'disabled' : '' ?>">‹</a>
            <?php for ($i = $start; $i <= $end; $i++): ?>
                <a href="<?= e($pageUrl($i)) ?>" class="page <?= $i === $p ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <a href="<?= $p < $pagination['pages'] ? e($pageUrl($p + 1)) : '#' ?>" class="page <?= $p >= $pagination['pages'] ? 'disabled' : '' ?>">›</a>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>