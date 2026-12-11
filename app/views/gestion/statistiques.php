<?php
$titre  = 'Statistiques';
$active = 'statistiques';

$cartes = [
    ['label' => 'Utilisateurs actifs',   'valeur' => $stats['utilisateurs_actifs'], 'icone' => '👥', 'classe' => 'stat-primary'],
    ['label' => 'Films',                 'valeur' => $stats['total_films'],         'icone' => '🎬', 'classe' => 'stat-info'],
    ['label' => 'Séries',                'valeur' => $stats['total_series'],        'icone' => '📺', 'classe' => 'stat-success'],
    ['label' => 'Suggestions en attente','valeur' => $stats['suggestions_attente'], 'icone' => '💡', 'classe' => 'stat-warning'],
];

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Statistiques globales</h1>
        <p class="muted">Vue d'ensemble, sans données personnelles.</p>
    </div>
</div>

<?php include __DIR__ . '/../layout/_flash.php'; ?>

<section class="stats">
    <?php foreach ($cartes as $s): ?>
        <div class="stat <?= e($s['classe']) ?>">
            <div class="stat-icon"><?= $s['icone'] ?></div>
            <div>
                <div class="stat-value"><?= (int)$s['valeur'] ?></div>
                <div class="stat-label"><?= e($s['label']) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<section class="section">
    <div class="section-head">
        <h2>Top 5 des catégories</h2>
        <?php if ($stats['suggestions_attente'] > 0): ?>
            <a href="/gestion/suggestions" class="link">Traiter les suggestions →</a>
        <?php endif; ?>
    </div>

    <?php if (empty($top)): ?>
        <div class="empty">
            <div class="empty-icon">📊</div>
            <h3>Pas encore de données</h3>
            <p class="muted">Aucun film n'est associé à une catégorie.</p>
        </div>
    <?php else: ?>
        <div class="card card-flush">
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>#</th><th>Catégorie</th><th>Films et séries</th></tr></thead>
                    <tbody>
                    <?php foreach ($top as $i => $c): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= e($c['nom']) ?></strong></td>
                            <td><span class="badge badge-muted"><?= (int)$c['total'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>