<?php
$titre  = 'Detail du film';
$active = 'bibliotheque';

use app\helpers\FlashHelper;

$flash = FlashHelper::get();
$film = $film ?? null;
$canManage = $canManage ?? false;

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <a href="/bibliotheque" class="link small">← Retour à la bibliotheque</a>
    </div>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<?php if (!$film): ?>
    <div class="empty">
        <div class="empty-icon">🔎</div>
        <h3>Film introuvable</h3>
        <p class="muted">Ce film n'existe pas ou a ete supprime.</p>
        <a href="/bibliotheque" class="btn btn-primary">Retour à la bibliotheque</a>
    </div>
<?php else: ?>
    <article class="detail">
        <div class="detail-poster">
            <div class="poster poster-lg" style="--c1: <?= e($film['c1'] ?? '#1e3a8a') ?>; --c2: <?= e($film['c2'] ?? '#0ea5e9') ?>;">
                <span><?= e(mb_substr($film['titre'], 0, 1)) ?></span>
            </div>
        </div>

        <div class="detail-info card">
            <div class="detail-top">
                <div>
                    <h1><?= e($film['titre']) ?></h1>
                    <div class="detail-tags">
                        <span class="badge badge-muted"><?= e($LABELS_TYPE[$film['type']] ?? $film['type']) ?></span>
                        <span class="badge badge-muted"><?= e($film['categorie'] ?? 'Sans categorie') ?></span>
                        <span class="badge <?= e($LABELS_STATUT[$film['statut']]['classe'] ?? 'badge-muted') ?>"><?= e($LABELS_STATUT[$film['statut']]['label'] ?? $film['statut']) ?></span>
                    </div>
                </div>
                <?php if ($film['note'] !== null): ?>
                    <div class="rating">
                        <span class="rating-star">★</span>
                        <span class="rating-value"><?= number_format((float)$film['note'], 1) ?></span><small>/10</small>
                    </div>
                <?php endif; ?>
            </div>

            <h3 class="mb-sm">Description</h3>
            <p class="detail-desc"><?= e($film['description'] ?? 'Aucune description.') ?></p>

            <dl class="meta-list meta-grid">
                <div><dt>Annee de sortie</dt><dd><?= e($film['annee'] ?? '-') ?></dd></div>
                <div><dt>Type</dt><dd><?= e($LABELS_TYPE[$film['type']] ?? $film['type']) ?></dd></div>
                <div><dt>Categorie</dt><dd><?= e($film['categorie'] ?? 'Sans categorie') ?></dd></div>
                <div><dt><?= isset($film['prix_achat']) ? 'Prix payé' : 'Prix de vente' ?></dt><dd><?= number_format((int)($film['prix_achat'] ?? $film['prix'] ?? 0), 0, ',', ' ') ?> Ar</dd></div>
                <div><dt>Ajoute le</dt><dd><?= e($film['date_creation'] ?? '') ?></dd></div>
            </dl>

            <div class="form-actions">
                <a href="/bibliotheque" class="btn btn-secondary">Retour</a>
                <?php if ($canManage): ?>
                    <a href="/film/<?= (int)$film['id'] ?>/modifier" class="btn btn-primary">Modifier</a>
                    <button type="button" class="btn btn-danger" data-dialog="dialog-supprimer">Supprimer</button>
                <?php endif; ?>
            </div>
        </div>
    </article>

    <?php if ($canManage): ?><dialog id="dialog-supprimer" class="modal">
        <form method="post" action="/film/<?= (int)$film['id'] ?>/supprimer">
            <?= \app\helpers\CsrfHelper::field() ?>
            <h3>Supprimer « <?= e($film['titre']) ?> » ?</h3>
            <p class="muted">Il sera deplace dans la corbeille. Tu pourras le restaurer à tout moment.</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" data-close>Annuler</button>
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </div>
        </form>
    </dialog><?php endif; ?>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
