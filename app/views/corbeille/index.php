<?php
$titre  = 'Corbeille';
$active = 'corbeille';

use app\helpers\FlashHelper;
$flash = FlashHelper::get();
$supprimes = $supprimes ?? [];

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Corbeille</h1>
        <p class="muted"><?= count($supprimes) ?> elements supprimes</p>
    </div>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<?php if (empty($supprimes)): ?>
    <div class="empty">
        <div class="empty-icon">🗑️</div>
        <h3>La corbeille est vide</h3>
        <p class="muted">Les films et series que tu supprimes apparaîtront ici.</p>
    </div>
<?php else: ?>
    <div class="card card-flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Type</th>
                        <th>Categorie</th>
                        <th>Supprime le</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($supprimes as $f): ?>
                    <tr>
                        <td>
                            <div class="cell-user">
                                <div class="poster poster-xs" style="--c1: <?= e($f['c1'] ?? '#365314') ?>; --c2: <?= e($f['c2'] ?? '#a3a3a3') ?>;">
                                    <span><?= e(mb_substr($f['titre'], 0, 1)) ?></span>
                                </div>
                                <div>
                                    <strong><?= e($f['titre']) ?></strong><br>
                                    <small class="muted"><?= e($f['annee'] ?? '') ?></small>
                                </div>
                            </div>
                        </td>
                        <td><?= e($LABELS_TYPE[$f['type']] ?? $f['type']) ?></td>
                        <td><?= e($f['categorie'] ?? 'Sans categorie') ?></td>
                        <td><?= e($f['date_suppression'] ?? '') ?></td>
                        <td class="text-right">
                            <div class="actions">
                                <form method="post" action="/corbeille/<?= (int)$f['id'] ?>/restaurer" class="inline">
                                    <?= \app\helpers\CsrfHelper::field() ?>
                                    <button type="submit" class="btn btn-success btn-sm">Restaurer</button>
                                </form>
                                <button type="button" class="btn btn-danger btn-sm" data-dialog="dialog-definitif-<?= (int)$f['id'] ?>">Supprimer definitivement</button>
                            </div>
                        </td>
                    </tr>

                    <dialog id="dialog-definitif-<?= (int)$f['id'] ?>" class="modal">
                        <form method="post" action="/corbeille/<?= (int)$f['id'] ?>/supprimer-definitivement">
                            <?= \app\helpers\CsrfHelper::field() ?>
                            <h3>Supprimer definitivement ?</h3>
                            <p class="muted">Cette action est irreversible. Le film sera efface pour toujours.</p>
                            <div class="modal-actions">
                                <button type="button" class="btn btn-secondary" data-close>Annuler</button>
                                <button type="submit" class="btn btn-danger">Supprimer definitivement</button>
                            </div>
                        </form>
                    </dialog>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
