<?php
// Attend : $f = ['id','titre','annee','type','categorie','statut','c1','c2','image']
include_once __DIR__ . '/../layout/_fonctions.php';
?>
<a href="/film/<?= (int)$f['id'] ?>" class="film-card">
    <div class="poster" style="<?= e(poster_style($f)) ?>">
        <?php if (empty($f['image'])): ?>
            <span><?= e(mb_strtoupper(mb_substr($f['titre'], 0, 1))) ?></span>
        <?php endif; ?>
        <span class="badge badge-type"><?= e($LABELS_TYPE[$f['type']]) ?></span>
    </div>
    <div class="film-body">
        <h3 class="film-title"><?= e($f['titre']) ?></h3>
        <p class="film-meta"><?= e($f['annee'] ?? '') ?> · <?= e($f['categorie'] ?? 'Sans categorie') ?></p>
        <?php if (isset($f['prix_achat'])): ?><p class="film-meta">Acheté : <?= number_format((int)$f['prix_achat'], 0, ',', ' ') ?> Ar</p><?php endif; ?>
        <?php if (!isset($f['prix_achat']) && isset($f['prix'])): ?><p class="film-meta">Prix : <?= number_format((int)$f['prix'], 0, ',', ' ') ?> Ar</p><?php endif; ?>
        <span class="badge <?= e($LABELS_STATUT[$f['statut']]['classe']) ?>">
            <?= e($LABELS_STATUT[$f['statut']]['label']) ?>
        </span>
    </div>
</a>