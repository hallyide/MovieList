<?php
$titre  = 'Corbeille';
$active = 'corbeille';

$supprimes = [
    ['id' => 8,  'titre' => 'Seven',        'annee' => 1995, 'type' => 'FILM',  'categorie' => 'Thriller', 'date_suppression' => '02/12/2026', 'c1' => '#365314', 'c2' => '#a3a3a3'],
    ['id' => 10, 'titre' => 'Friends',      'annee' => 1994, 'type' => 'SERIE', 'categorie' => 'Comédie',  'date_suppression' => '28/11/2026', 'c1' => '#7c2d12', 'c2' => '#fb923c'],
    ['id' => 11, 'titre' => 'Joker',        'annee' => 2019, 'type' => 'FILM',  'categorie' => 'Drame',    'date_suppression' => '20/11/2026', 'c1' => '#3b0764', 'c2' => '#dc2626'],
];

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Corbeille</h1>
        <p class="muted"><?= count($supprimes) ?> éléments supprimés</p>
    </div>
</div>

<div class="alert alert-success" data-dismissible>
    « Joker » a été restauré dans ta bibliothèque.
    <button type="button" class="alert-close" data-dismiss>&times;</button>
</div>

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
            <?php foreach ($supprimes as $f): ?>
                <tr>
                    <td>
                        <div class="cell-user">
                            <div class="poster poster-xs" style="--c1: <?= e($f['c1']) ?>; --c2: <?= e($f['c2']) ?>;">
                                <span><?= e(mb_substr($f['titre'], 0, 1)) ?></span>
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
                            <form method="post" action="/corbeille/<?= $f['id'] ?>/restaurer" class="inline">
                                <button type="submit" class="btn btn-success btn-sm">Restaurer</button>
                            </form>
                            <button type="button" class="btn btn-danger btn-sm" data-dialog="dialog-definitif">Supprimer définitivement</button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Exemple : corbeille vide
<div class="empty">
    <div class="empty-icon">🗑️</div>
    <h3>La corbeille est vide</h3>
    <p class="muted">Les films et séries que tu supprimes apparaîtront ici.</p>
</div>
-->

<dialog id="dialog-definitif" class="modal">
    <form method="post" action="/corbeille/8/supprimer-definitivement">
        <h3>Supprimer définitivement ?</h3>
        <p class="muted">Cette action est irréversible. Le film sera effacé pour toujours.</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close>Annuler</button>
            <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
        </div>
    </form>
</dialog>

<?php include __DIR__ . '/../layout/footer.php'; ?>