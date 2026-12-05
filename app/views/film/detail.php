<?php
$titre  = 'Détail du film';
$active = 'bibliotheque';
$f = $film;

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <a href="/bibliotheque" class="link small">← Retour à la bibliothèque</a>
    </div>
</div>

<?php include __DIR__ . '/../layout/_flash.php'; ?>

<article class="detail">
    <div class="detail-poster">
        <div class="poster poster-lg" style="<?= e(poster_style($f)) ?>">
            <?php if (empty($f['image'])): ?>
                <span><?= e(mb_substr($f['titre'], 0, 1)) ?></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="detail-info card">
        <div class="detail-top">
            <div>
                <h1><?= e($f['titre']) ?></h1>
                <div class="detail-tags">
                    <span class="badge badge-muted"><?= e($LABELS_TYPE[$f['type']]) ?></span>
                    <span class="badge badge-muted"><?= e($f['categorie']) ?></span>
                    <span class="badge <?= e($LABELS_STATUT[$f['statut']]['classe']) ?>"><?= e($LABELS_STATUT[$f['statut']]['label']) ?></span>
                </div>
            </div>
            <?php if ($f['note'] !== null): ?>
                <div class="rating">
                    <span class="rating-star">★</span>
                    <span class="rating-value"><?= number_format((float)$f['note'], 1) ?></span><small>/10</small>
                </div>
            <?php endif; ?>
        </div>

        <h3 class="mb-sm">Description</h3>
        <p class="detail-desc"><?= !empty($f['description']) ? nl2br(e($f['description'])) : '<span class="muted">Aucune description.</span>' ?></p>

        <dl class="meta-list meta-grid">
            <div><dt>Année de sortie</dt><dd><?= $f['annee'] ? e($f['annee']) : '—' ?></dd></div>
            <div><dt>Type</dt><dd><?= e($LABELS_TYPE[$f['type']]) ?></dd></div>
            <div><dt>Catégorie</dt><dd><?= e($f['categorie']) ?></dd></div>
            <div><dt>Ajouté le</dt><dd><?= e($f['date_ajout'] ?? '—') ?></dd></div>
        </dl>

        <div class="form-actions">
            <a href="/bibliotheque" class="btn btn-secondary">Retour</a>
            <a href="/film/<?= (int)$f['id'] ?>/modifier" class="btn btn-primary">Modifier</a>
            <button type="button" class="btn btn-danger" data-dialog="dialog-supprimer">Supprimer</button>
        </div>
    </div>
</article>

<dialog id="dialog-supprimer" class="modal">
    <form method="post" action="/film/<?= (int)$f['id'] ?>/supprimer">
        <?= csrf_field() ?>
        <h3>Supprimer « <?= e($f['titre']) ?> » ?</h3>
        <p class="muted">Il sera déplacé dans la corbeille. Tu pourras le restaurer à tout moment.</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close>Annuler</button>
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </div>
    </form>
</dialog>

<?php include __DIR__ . '/../layout/footer.php'; ?>