<?php
$titre = 'Liste des commandes';
$active = 'gestion-commandes';
$commandes = $commandes ?? [];
include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Liste des commandes</h1>
        <p class="muted"><?= count($commandes) ?> commande(s) enregistrée(s)</p>
    </div>
</div>

<?php include __DIR__ . '/../layout/_flash.php'; ?>

<?php if (!$commandes): ?>
    <div class="empty">
        <div class="empty-icon">🧾</div>
        <h3>Aucune commande</h3>
        <p class="muted">Les achats des utilisateurs apparaîtront ici.</p>
    </div>
<?php else: ?>
    <div class="card card-flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Client</th>
                        <th>Films achetés</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commandes as $commande): ?>
                        <tr>
                            <td><?= (int)$commande['id'] ?></td>
                            <td><?= e($commande['client']) ?></td>
                            <td><?= e($commande['films'] ?? 'Film supprimé') ?> <span class="muted">(<?= (int)$commande['nombre_films'] ?>)</span></td>
                            <td><strong><?= number_format((int)$commande['montant'], 0, ',', ' ') ?> Ar</strong></td>
                            <td><span class="badge <?= $commande['statut'] === 'payee' ? 'badge-success' : 'badge-warning' ?>"><?= e($commande['statut']) ?></span></td>
                            <td><?= e($commande['date_cmd']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>