<?php
$titre = 'Boutique de films';
$active = 'boutique';
$films = $films ?? [];
$categories = $categories ?? [];
$filters = $filters ?? ['q' => '', 'categorie' => ''];
$flash = \app\helpers\FlashHelper::get();
include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Boutique de films</h1>
        <p class="muted">Achète un film ou une série pour le retrouver dans ta bibliothèque.</p>
    </div>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<form method="get" action="/boutique" class="toolbar">
    <div class="search"><span class="search-icon">🔍</span><input type="search" name="q" placeholder="Rechercher un titre…" value="<?= e($filters['q'] ?? '') ?>"></div>
    <select name="categorie">
        <option value="">Toutes les catégories</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= (int)$category['id'] ?>" <?= (string)($filters['categorie'] ?? '') === (string)$category['id'] ? 'selected' : '' ?>><?= e($category['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-secondary">Filtrer</button>
</form>

<?php if (!$films): ?>
    <div class="empty">
        <div class="empty-icon">🛒</div>
        <h3>Aucun film disponible</h3>
        <p class="muted">Les films proposés par les gestionnaires apparaîtront ici.</p>
    </div>
<?php else: ?>
    <div class="film-grid">
        <?php foreach ($films as $film): ?>
            <article class="film-card">
                <div class="poster" style="--c1:#1e3a8a;--c2:#0ea5e9"><span><?= e(mb_strtoupper(mb_substr($film['titre'], 0, 1))) ?></span><span class="badge badge-type"><?= e($LABELS_TYPE[$film['type']] ?? $film['type']) ?></span></div>
                <div class="film-body">
                    <h3 class="film-title"><?= e($film['titre']) ?></h3>
                    <p class="film-meta"><?= e($film['annee'] ?? '') ?> · <?= e($film['categorie'] ?? 'Sans catégorie') ?></p>
                    <p class="film-meta">Proposé par <?= e(trim(($film['vendeur_prenom'] ?? '') . ' ' . ($film['vendeur_nom'] ?? ''))) ?></p>
                    <strong><?= number_format((int)$film['prix'], 0, ',', ' ') ?> Ar</strong>
                    <form method="post" action="/boutique/<?= (int)$film['id'] ?>/acheter" class="mt-sm">
                        <?= \app\helpers\CsrfHelper::field() ?>
                        <button type="submit" class="btn btn-primary btn-block">Acheter</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>