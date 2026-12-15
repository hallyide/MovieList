<?php
$mode   = $mode ?? 'ajout';
$film   = $film ?? null;
$categories = $categories ?? [];

$titre  = $mode === 'ajout' ? 'Ajouter un film' : 'Modifier un film';
$active = 'bibliotheque';

use app\helpers\FlashHelper;
$flash = FlashHelper::get();

$filmData = $film ?: [
    'id' => '', 'titre' => '', 'description' => '', 'image' => '', 'annee' => '',
    'type' => 'FILM', 'id_categorie' => '', 'statut' => 'A_REGARDER', 'note' => '', 'prix' => ''
];

$action = $mode === 'ajout' ? '/film/ajouter' : '/film/' . $filmData['id'] . '/modifier';

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <a href="/bibliotheque" class="link small">← Retour</a>
        <h1><?= e($titre) ?></h1>
        <p class="muted">Ajoute un film au catalogue avec son prix en Ariary. Les champs <span class="required">*</span> sont obligatoires.</p>
    </div>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="card form-card" enctype="multipart/form-data" data-loading>
    <?= \app\helpers\CsrfHelper::field() ?>

    <div class="form-group">
        <label for="titre">Titre <span class="required">*</span></label>
        <input type="text" id="titre" name="titre" value="<?= e($filmData['titre']) ?>" maxlength="200" placeholder="Ex : Inception" required>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" placeholder="Resume du film ou de la serie…"><?= e($filmData['description'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
        <label for="image">Image / Affiche</label>
        <input type="file" id="image" name="image" accept="image/*">
        <small class="hint">JPG, PNG ou WebP. Laisse vide pour conserver l'affiche actuelle.</small>
    </div>

    <div class="form-grid form-grid-3">
        <div class="form-group">
            <label for="annee">Annee de sortie <span class="required">*</span></label>
            <input type="number" id="annee" name="annee" min="1888" max="2100" value="<?= e($filmData['annee'] ?? '') ?>" placeholder="2024" required>
        </div>

        <div class="form-group">
            <label for="type">Type <span class="required">*</span></label>
            <select id="type" name="type" required>
                <option value="FILM"  <?= ($filmData['type'] ?? 'FILM') === 'FILM'  ? 'selected' : '' ?>>Film</option>
                <option value="SERIE" <?= ($filmData['type'] ?? 'FILM') === 'SERIE' ? 'selected' : '' ?>>Serie</option>
            </select>
        </div>

        <div class="form-group">
            <label for="categorie">Categorie</label>
            <select id="categorie" name="categorie">
                <option value="">Aucune</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= ((string)($filmData['id_categorie'] ?? '') === (string)$c['id']) ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="statut">Statut <span class="required">*</span></label>
            <select id="statut" name="statut" required>
                <?php foreach ($LABELS_STATUT as $cle => $s): ?>
                    <option value="<?= $cle ?>" <?= ($filmData['statut'] ?? 'A_REGARDER') === $cle ? 'selected' : '' ?>><?= e($s['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="note">Note personnelle (0 à 10)</label>
            <input type="number" id="note" name="note" min="0" max="10" step="0.1" value="<?= e($filmData['note'] ?? '') ?>" placeholder="8.5">
        </div>
        <div class="form-group">
            <label for="prix">Prix (Ariary) <span class="required">*</span></label>
            <input type="number" id="prix" name="prix" min="0" step="1" value="<?= e($filmData['prix'] ?? '') ?>" placeholder="5000" required>
        </div>
    </div>

    <div class="form-actions">
        <a href="/bibliotheque" class="btn btn-secondary">Annuler</a>
        <button type="submit" class="btn btn-primary">
            <span class="spinner"></span>
            <span class="btn-label"><?= $mode === 'ajout' ? 'Ajouter' : 'Enregistrer les modifications' ?></span>
        </button>
    </div>
</form>

<?php include __DIR__ . '/../layout/footer.php'; ?>
