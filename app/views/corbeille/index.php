<<<<<<< HEAD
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
                                    <button type="submit" class="btn btn-success btn-sm">Restaurer</button>
                                </form>
                                <button type="button" class="btn btn-danger btn-sm" data-dialog="dialog-definitif-<?= (int)$f['id'] ?>">Supprimer definitivement</button>
                            </div>
                        </td>
                    </tr>

                    <dialog id="dialog-definitif-<?= (int)$f['id'] ?>" class="modal">
                        <form method="post" action="/corbeille/<?= (int)$f['id'] ?>/supprimer-definitivement">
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
=======
<?php
$titre  = 'Corbeille';
$active = 'corbeille';

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Corbeille</h1>
        <p class="muted"><?= count($films) ?> élément<?= count($films) > 1 ? 's' : '' ?> supprimé<?= count($films) > 1 ? 's' : '' ?></p>
    </div>
</div>

<?php include __DIR__ . '/../layout/_flash.php'; ?>

<?php if (empty($films)): ?>
    <div class="empty">
        <div class="empty-icon">🗑️</div>
        <h3>La corbeille est vide</h3>
        <p class="muted">Les films et séries que tu supprimes apparaîtront ici.</p>
    </div>
<?php else: ?>
    <div class="card card-flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Type</th>
                        <th>Catégorie</th>
                        <th>Supprimé le</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($films as $f): ?>
                    <tr>
                        <td>
                            <div class="cell-user">
                                <div class="poster poster-xs" style="<?= e(poster_style($f)) ?>">
                                    <?php if (empty($f['image'])): ?>
                                        <span><?= e(mb_substr($f['titre'], 0, 1)) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <strong><?= e($f['titre']) ?></strong><br>
                                    <small class="muted"><?= e($f['annee']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td><?= e($LABELS_TYPE[$f['type']]) ?></td>
                        <td><?= e($f['categorie']) ?></td>
                        <td><?= e($f['date_suppression']) ?></td>
                        <td class="text-right">
                            <div class="actions">
                                <form method="post" action="/corbeille/<?= (int)$f['id'] ?>/restaurer" class="inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-success btn-sm">Restaurer</button>
                                </form>
                                <button type="button" class="btn btn-danger btn-sm" data-dialog="dialog-definitif-<?= (int)$f['id'] ?>">Supprimer définitivement</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php foreach ($films as $f): ?>
        <dialog id="dialog-definitif-<?= (int)$f['id'] ?>" class="modal">
            <form method="post" action="/corbeille/<?= (int)$f['id'] ?>/supprimer-definitivement">
                <?= csrf_field() ?>
                <h3>Supprimer « <?= e($f['titre']) ?> » définitivement ?</h3>
                <p class="muted">Cette action est irréversible. Le film sera effacé pour toujours.</p>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" data-close>Annuler</button>
                    <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
                </div>
            </form>
        </dialog>
    <?php endforeach; ?>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
>>>>>>> 08fff17bb9a90c3a81471f2b41b6d411da384970
