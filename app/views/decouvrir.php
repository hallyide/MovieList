<?php
include_once __DIR__ . '/layout/_fonctions.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Découvrir · MovieList</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<main class="content" style="max-width: 720px; margin: 2rem auto; padding: 0 1rem;">

    <div class="page-head">
        <div>
            <h1>🎬 Découvrir MovieList</h1>
            <p class="muted">Les catégories disponibles pour organiser tes films et séries.</p>
        </div>
        <div class="actions">
            <a href="/login" class="btn btn-secondary">Connexion</a>
            <a href="/inscription" class="btn btn-primary">Inscription</a>
        </div>
    </div>

    <?php if (empty($categories)): ?>
        <div class="empty">
            <div class="empty-icon">🏷️</div>
            <h3>Aucune catégorie pour le moment</h3>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="detail-tags">
                <?php foreach ($categories as $c): ?>
                    <span class="badge badge-muted"><?= e($c['nom']) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

</main>
</body>
</html>