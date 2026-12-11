<<<<<<< HEAD
<?php
$titre  = 'Ma bibliotheque';
$active = 'bibliotheque';

use app\helpers\FlashHelper;

$flash = FlashHelper::get();
$categories = $categories ?? [];
$films = $films ?? [];
$filters = $filters ?? ['q'=>'','type'=>'','statut'=>'','categorie'=>'','tri'=>'date_desc'];
$page = $page ?? 1;
$pages = $pages ?? 1;
$total = $total ?? 0;

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Ma bibliotheque</h1>
        <p class="muted"><?= (int)$total ?> film(s) et serie(s)</p>
    </div>
    <a href="/film/ajouter" class="btn btn-primary">+ Ajouter</a>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<form method="get" action="/bibliotheque" class="toolbar">
    <div class="search">
        <span class="search-icon">🔍</span>
        <input type="search" name="q" placeholder="Rechercher un titre…" value="<?= e($filters['q'] ?? '') ?>">
    </div>

    <select name="categorie">
        <option value="">Toutes les categories</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= ((string)($filters['categorie'] ?? '') === (string)$c['id']) ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="type">
        <option value="">Film et serie</option>
        <option value="FILM" <?= ($filters['type'] ?? '') === 'FILM' ? 'selected' : '' ?>>Films</option>
        <option value="SERIE" <?= ($filters['type'] ?? '') === 'SERIE' ? 'selected' : '' ?>>Series</option>
    </select>

    <select name="statut">
        <option value="">Tous les statuts</option>
        <option value="A_REGARDER" <?= ($filters['statut'] ?? '') === 'A_REGARDER' ? 'selected' : '' ?>>À regarder</option>
        <option value="EN_COURS" <?= ($filters['statut'] ?? '') === 'EN_COURS' ? 'selected' : '' ?>>En cours</option>
        <option value="TERMINE" <?= ($filters['statut'] ?? '') === 'TERMINE' ? 'selected' : '' ?>>Termine</option>
    </select>

    <select name="tri">
        <option value="date_desc" <?= ($filters['tri'] ?? '') === 'date_desc' ? 'selected' : '' ?>>Date d'ajout (recent)</option>
        <option value="titre_asc" <?= ($filters['tri'] ?? '') === 'titre_asc' ? 'selected' : '' ?>>Titre (A → Z)</option>
        <option value="titre_desc" <?= ($filters['tri'] ?? '') === 'titre_desc' ? 'selected' : '' ?>>Titre (Z → A)</option>
        <option value="annee_desc" <?= ($filters['tri'] ?? '') === 'annee_desc' ? 'selected' : '' ?>>Annee (recent)</option>
        <option value="annee_asc" <?= ($filters['tri'] ?? '') === 'annee_asc' ? 'selected' : '' ?>>Annee (ancien)</option>
    </select>

    <button type="submit" class="btn btn-secondary">Filtrer</button>
</form>

<?php if (empty($films)): ?>
    <div class="empty">
        <div class="empty-icon">🎞️</div>
        <h3>Aucun resultat</h3>
        <p class="muted">Aucun film ne correspond à ta recherche.</p>
        <a href="/film/ajouter" class="btn btn-primary">+ Ajouter un film</a>
    </div>
<?php else: ?>
    <div class="film-grid">
        <?php foreach ($films as $f): ?>
            <?php include __DIR__ . '/_card.php'; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($pages > 1): ?>
    <nav class="pagination" aria-label="Pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <?php
                $qs = $_GET;
                $qs['page'] = $i;
            ?>
            <a href="/bibliotheque?<?= e(http_build_query($qs)) ?>" class="page <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </nav>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
=======
<?php
$titre  = 'Ma bibliotheque';
$active = 'bibliotheque';

use app\helpers\FlashHelper;

$flash = FlashHelper::get();
$categories = $categories ?? [];
$films = $films ?? [];
$filters = $filters ?? ['q'=>'','type'=>'','statut'=>'','categorie'=>'','tri'=>'date_desc'];
$page = $page ?? 1;
$pages = $pages ?? 1;
$total = $total ?? 0;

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
        <option value="">Toutes les categories</option>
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
>>>>>>> 08fff17bb9a90c3a81471f2b41b6d411da384970
