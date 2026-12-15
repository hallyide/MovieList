<?php
$titre  = 'Dashboard';
$active = 'dashboard';

use app\helpers\FlashHelper;
use app\helpers\SessionHelper;

SessionHelper::init();
$flash = FlashHelper::get();
$user = SessionHelper::getUser();

$stats_data = $stats_data ?? ['films'=>0,'series'=>0,'a_regarder'=>0,'en_cours'=>0,'termine'=>0,'total'=>0];
$derniers = $derniers ?? [];
$isManager = $isManager ?? false;

$stats = $isManager ? [
    ['label' => 'Films',      'valeur' => $stats_data['films'],      'icone' => '🎬', 'classe' => 'stat-primary'],
    ['label' => 'Series',     'valeur' => $stats_data['series'],     'icone' => '📺', 'classe' => 'stat-info'],
    ['label' => 'À regarder', 'valeur' => $stats_data['a_regarder'], 'icone' => '⏳', 'classe' => 'stat-muted'],
    ['label' => 'En cours',   'valeur' => $stats_data['en_cours'],   'icone' => '▶️', 'classe' => 'stat-warning'],
    ['label' => 'Termines',   'valeur' => $stats_data['termine'],    'icone' => '✅', 'classe' => 'stat-success'],
] : [
    ['label' => 'Films achetés', 'valeur' => $stats_data['films'], 'icone' => '🎬', 'classe' => 'stat-primary'],
    ['label' => 'Séries achetées', 'valeur' => $stats_data['series'], 'icone' => '📺', 'classe' => 'stat-info'],
    ['label' => 'Total acheté', 'valeur' => $stats_data['total'], 'icone' => '🛒', 'classe' => 'stat-success'],
];

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Bonjour, <?= e($user['prenom'] ?? 'Utilisateur') ?> 👋</h1>
        <p class="muted">Voici un aperçu de ta bibliotheque.</p>
    </div>
    <?php if ($isManager): ?>
        <a href="/film/ajouter" class="btn btn-primary">+ Ajouter un film à vendre</a>
    <?php else: ?>
        <a href="/boutique" class="btn btn-primary">Acheter un film</a>
    <?php endif; ?>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<section class="stats">
    <?php foreach ($stats as $s): ?>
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
        <h2>Derniers ajouts</h2>
        <a href="/bibliotheque" class="link">Voir toute la bibliotheque →</a>
    </div>

    <?php if (empty($derniers)): ?>
        <div class="empty">
            <div class="empty-icon">🎞️</div>
            <h3>Ta bibliotheque est vide</h3>
            <p class="muted"><?= $isManager ? 'Ajoute un film avec son prix pour le proposer aux utilisateurs.' : 'Parcours la boutique et achète un film pour le retrouver ici.' ?></p>
            <a href="<?= $isManager ? '/film/ajouter' : '/boutique' ?>" class="btn btn-primary"><?= $isManager ? '+ Ajouter un film à vendre' : 'Voir la boutique' ?></a>
        </div>
    <?php else: ?>
        <div class="film-grid">
            <?php foreach ($derniers as $f): ?>
                <?php include __DIR__ . '/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="section">
    <h2 class="mb">Raccourcis</h2>
    <div class="shortcuts">
        <?php if ($isManager): ?><a href="/film/ajouter" class="shortcut"><span>➕</span><strong>Ajouter un film</strong><small>Avec son prix en Ariary</small></a><?php endif; ?>
        <a href="/boutique" class="shortcut"><span>🛒</span><strong>Boutique</strong><small>Acheter des films</small></a>
        <a href="/bibliotheque" class="shortcut"><span>🎞️</span><strong>Ma bibliotheque</strong><small>Tout consulter</small></a>
        <a href="/categories"   class="shortcut"><span>🏷️</span><strong>Categories</strong><small>Organiser</small></a>
        <a href="/corbeille"    class="shortcut"><span>🗑️</span><strong>Corbeille</strong><small>Restaurer</small></a>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
