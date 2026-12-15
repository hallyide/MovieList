<?php
$titre  = 'Suggestions';
$active = 'suggestions';

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Suggestions de catégories</h1>
        <p class="muted"><?= count($suggestions) ?> en attente</p>
    </div>
</div>

<?php include __DIR__ . '/../layout/_flash.php'; ?>

<?php if (empty($suggestions)): ?>
    <div class="empty">
        <div class="empty-icon">✅</div>
        <h3>Aucune suggestion en attente</h3>
        <p class="muted">Toutes les demandes ont été traitées.</p>
    </div>
<?php else: ?>
    <div class="card card-flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Catégorie proposée</th>
                        <th>Proposée par</th>
                        <th>Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($suggestions as $s): ?>
                    <tr>
                        <td><strong><?= e($s['nom']) ?></strong></td>
                        <td><?= e($s['prenom'] . ' ' . $s['nom_utilisateur']) ?></td>
                        <td><?= e(date('d/m/Y', strtotime($s['date_creation']))) ?></td>
                        <td class="text-right">
                            <div class="actions">
                                <form method="post" action="/gestion/suggestions/<?= (int)$s['id'] ?>/accepter" class="inline">
                                    <?= \app\helpers\CsrfHelper::field() ?>
                                    <button type="submit" class="btn btn-success btn-sm">Accepter</button>
                                </form>
                                <button type="button" class="btn btn-danger btn-sm" data-dialog="dialog-refuser-<?= (int)$s['id'] ?>">Refuser</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php foreach ($suggestions as $s): ?>
        <dialog id="dialog-refuser-<?= (int)$s['id'] ?>" class="modal">
            <form method="post" action="/gestion/suggestions/<?= (int)$s['id'] ?>/refuser">
                <?= \app\helpers\CsrfHelper::field() ?>
                <h3>Refuser « <?= e($s['nom']) ?> » ?</h3>
                <div class="form-group">
                    <label for="motif_<?= (int)$s['id'] ?>">Motif (visible par l'utilisateur) <span class="required">*</span></label>
                    <textarea id="motif_<?= (int)$s['id'] ?>" name="motif" rows="3" maxlength="255" required></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" data-close>Annuler</button>
                    <button type="submit" class="btn btn-danger">Refuser</button>
                </div>
            </form>
        </dialog>
    <?php endforeach; ?>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
