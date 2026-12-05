<?php
$titre  = 'Détail du film';
$active = 'bibliotheque';

$f = [
    'id' => 1,
    'titre' => 'Inception',
    'description' => "Dom Cobb est un voleur expérimenté dans l'art périlleux de l'extraction : sa spécialité consiste à s'approprier les secrets les plus précieux d'un individu, enfouis au plus profond de son subconscient, pendant qu'il rêve. Cette fois, il doit accomplir l'inverse : implanter une idée.",
    'annee' => 2010,
    'type' => 'FILM',
    'categorie' => 'Science-fiction',
    'statut' => 'TERMINE',
    'note' => 9.0,
    'date_ajout' => '12 mars 2026',
    'c1' => '#1e3a8a', 'c2' => '#0ea5e9',
];

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <a href="/bibliotheque" class="link small">← Retour à la bibliothèque</a>
    </div>
</div>

<!-- Exemple : message après modification -->
<div class="alert alert-success" data-dismissible>
    Les modifications ont été enregistrées.
    <button type="button" class="alert-close" data-dismiss>&times;</button>
</div>

<article class="detail">
    <div class="detail-poster">
        <div class="poster poster-lg" style="--c1: <?= e($f['c1']) ?>; --c2: <?= e($f['c2']) ?>;">
            <span><?= e(mb_substr($f['titre'], 0, 1)) ?></span>
        </div>
    </div>

    <div class="detail-info card">
        <div class="detail-top">
            <div>
                <h1><?= e($f['titre']) ?></h1>
                <div class="detail-tags">
                    <span class="badge badge-muted"><?= e($LABELS_TYPE[$f['type']]) ?></span>
                    <span class="badge badge-muted"><?= e($f['categorie']) ?></span>
                    <span class="badge <?= e($LABELS_STATUT[$f['statut']]['classe']) ?>"><?= e($LABELS_STATUT[$f['statut']]['label']) ?></span>
                </div>
            </div>
            <div class="rating">
                <span class="rating-star">★</span>
                <span class="rating-value"><?= number_format($f['note'], 1) ?></span><small>/10</small>
            </div>
        </div>

        <h3 class="mb-sm">Description</h3>
        <p class="detail-desc"><?= e($f['description']) ?></p>

        <dl class="meta-list meta-grid">
            <div><dt>Année de sortie</dt><dd><?= e($f['annee']) ?></dd></div>
            <div><dt>Type</dt><dd><?= e($LABELS_TYPE[$f['type']]) ?></dd></div>
            <div><dt>Catégorie</dt><dd><?= e($f['categorie']) ?></dd></div>
            <div><dt>Ajouté le</dt><dd><?= e($f['date_ajout']) ?></dd></div>
        </dl>

        <div class="form-actions">
            <a href="/bibliotheque" class="btn btn-secondary">Retour</a>
            <a href="/film/<?= $f['id'] ?>/modifier" class="btn btn-primary">Modifier</a>
            <button type="button" class="btn btn-danger" data-dialog="dialog-supprimer">Supprimer</button>
        </div>
    </div>
</article>

<!-- Exemple : film inexistant (à afficher à la place de l'article)
<div class="empty">
    <div class="empty-icon">🔎</div>
    <h3>Film introuvable</h3>
    <p class="muted">Ce film n'existe pas ou a été supprimé.</p>
    <a href="/bibliotheque" class="btn btn-primary">Retour à la bibliothèque</a>
</div>
-->

<dialog id="dialog-supprimer" class="modal">
    <form method="post" action="/film/<?= $f['id'] ?>/supprimer">
        <h3>Supprimer « <?= e($f['titre']) ?> » ?</h3>
        <p class="muted">Il sera déplacé dans la corbeille. Tu pourras le restaurer à tout moment.</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close>Annuler</button>
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </div>
    </form>
</dialog>

<?php include __DIR__ . '/../layout/footer.php'; ?>