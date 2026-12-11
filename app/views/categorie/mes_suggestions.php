<?php
$titre  = 'Mes suggestions';
$active = 'categories';

$badges = [
    'EN_ATTENTE' => ['En attente', 'badge-warning'],
    'ACCEPTEE'   => ['Acceptée',   'badge-success'],
    'REFUSEE'    => ['Refusée',    'badge-danger'],
];

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <a href="/categories" class="link small">← Retour aux catégories</a>
        <h1>Mes suggestions</h1>
        <p class="muted"><?= count($suggestions) ?> suggestion<?= count($suggestions) > 1 ? 's' : '' ?></p>
    </div>
</div>

<?php include __DIR__ . '/../layout/_flash.php'; ?>

<?php if (empty($suggestions)): ?>
    <div class="empty">
        <div class="empty-icon">💡</div>
        <h3>Aucune suggestion envoyée</h3>
        <p class="muted">Il manque une catégorie ? Propose-la depuis la page Catégories.</p>
        <a href="/categories" class="btn btn-primary">Aller aux catégories</a>
    </div>
<?php else: ?>
    <div class="card card-flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Catégorie</th>
                        <th>Statut</th>
                        <th>Envoyée le</th>
                        <th>Réponse</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($suggestions as $s): [$label, $classe] = $badges[$s['statut']] ?? [$s['statut'], 'badge-muted']; ?>
                    <tr>
                        <td><strong><?= e($s['nom']) ?></strong></td>
                        <td><span class="badge <?= e($classe) ?>"><?= e($label) ?></span></td>
                        <td><?= e(date('d/m/Y', strtotime($s['date_creation']))) ?></td>
                        <td>
                            <?php if ($s['statut'] === 'REFUSEE'): ?>
                                <?= e($s['motif_refus']) ?>
                            <?php elseif ($s['statut'] === 'ACCEPTEE'): ?>
                                <span class="muted">Catégorie créée le <?= e(date('d/m/Y', strtotime($s['date_traitement']))) ?></span>
                            <?php else: ?>
                                <span class="muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>