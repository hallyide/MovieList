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
$isManager = $isManager ?? false;

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1><?= $isManager ? 'Mes films en vente' : 'Ma bibliotheque' ?></h1>
        <p class="muted"><?= (int)$total ?> film(s) et serie(s) <?= $isManager ? 'publié(s)' : 'acheté(s)' ?></p>
    </div>
    <?php if ($isManager): ?>
        <a href="/film/ajouter" class="btn btn-primary">+ Ajouter un film à vendre</a>
    <?php else: ?>
        <a href="/boutique" class="btn btn-primary">Découvrir les films</a>
    <?php endif; ?>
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

    <?php if ($isManager): ?><select name="type">
        <option value="">Film et serie</option>
        <option value="FILM" <?= ($filters['type'] ?? '') === 'FILM' ? 'selected' : '' ?>>Films</option>
        <option value="SERIE" <?= ($filters['type'] ?? '') === 'SERIE' ? 'selected' : '' ?>>Series</option>
    </select><?php endif; ?>

    <?php if ($isManager): ?><select name="statut">
        <option value="">Tous les statuts</option>
        <option value="A_REGARDER" <?= ($filters['statut'] ?? '') === 'A_REGARDER' ? 'selected' : '' ?>>À regarder</option>
        <option value="EN_COURS" <?= ($filters['statut'] ?? '') === 'EN_COURS' ? 'selected' : '' ?>>En cours</option>
        <option value="TERMINE" <?= ($filters['statut'] ?? '') === 'TERMINE' ? 'selected' : '' ?>>Termine</option>
    </select><?php endif; ?>

    <?php if ($isManager): ?><select name="tri">
        <option value="date_desc" <?= ($filters['tri'] ?? '') === 'date_desc' ? 'selected' : '' ?>>Date d'ajout (recent)</option>
        <option value="titre_asc" <?= ($filters['tri'] ?? '') === 'titre_asc' ? 'selected' : '' ?>>Titre (A → Z)</option>
        <option value="titre_desc" <?= ($filters['tri'] ?? '') === 'titre_desc' ? 'selected' : '' ?>>Titre (Z → A)</option>
        <option value="annee_desc" <?= ($filters['tri'] ?? '') === 'annee_desc' ? 'selected' : '' ?>>Annee (recent)</option>
        <option value="annee_asc" <?= ($filters['tri'] ?? '') === 'annee_asc' ? 'selected' : '' ?>>Annee (ancien)</option>
    </select><?php endif; ?>

    <button type="submit" class="btn btn-secondary">Filtrer</button>
</form>

<?php if (empty($films)): ?>
    <div class="empty">
        <div class="empty-icon">🎞️</div>
        <h3>Aucun resultat</h3>
        <p class="muted">Aucun film ne correspond à ta recherche.</p>
        <?php if ($isManager): ?>
            <a href="/film/ajouter" class="btn btn-primary">+ Ajouter un film à vendre</a>
        <?php else: ?>
            <a href="/boutique" class="btn btn-primary">Voir les films disponibles</a>
        <?php endif; ?>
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
