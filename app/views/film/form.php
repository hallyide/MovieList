<?php
// Change $mode en 'ajout' pour voir le formulaire vide.
$mode   = 'modification';           // 'ajout' ou 'modification'
$titre  = $mode === 'ajout' ? 'Ajouter un film' : 'Modifier un film';
$active = 'bibliotheque';

$categories = ['Action', 'Aventure', 'Animation', 'Comédie', 'Drame', 'Fantastique', 'Horreur', 'Romance', 'Science-fiction', 'Thriller', 'Documentaire', 'Policier'];

$film = $mode === 'modification'
    ? [
        'id' => 1, 'titre' => 'Inception',
        'description' => "Dom Cobb est un voleur expérimenté dans l'art périlleux de l'extraction.",
        'image' => '', 'annee' => 2010, 'type' => 'FILM',
        'categorie' => 'Science-fiction', 'statut' => 'TERMINE', 'note' => '9.0',
      ]
    : ['id' => '', 'titre' => '', 'description' => '', 'image' => '', 'annee' => '', 'type' => 'FILM', 'categorie' => '', 'statut' => 'A_REGARDER', 'note' => ''];

$action = $mode === 'ajout' ? '/film/ajouter' : '/film/' . $film['id'] . '/modifier';

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <a href="/bibliotheque" class="link small">← Retour</a>
        <h1><?= e($titre) ?></h1>
        <p class="muted">Les champs marqués d'un <span class="required">*</span> sont obligatoires.</p>
    </div>
</div>

<!-- Exemple : erreurs de formulaire -->
<div class="alert alert-danger">
    <ul class="alert-list">
        <li>Le titre est obligatoire.</li>
        <li>L'année doit être comprise entre 1888 et 2100.</li>
    </ul>
</div>

<form method="post" action="<?= e($action) ?>" class="card form-card" enctype="multipart/form-data" data-loading>

    <div class="form-group">
        <label for="titre">Titre <span class="required">*</span></label>
        <input type="text" id="titre" name="titre" value="<?= e($film['titre']) ?>" placeholder="Ex : Inception" required>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" placeholder="Résumé du film ou de la série…"><?= e($film['description']) ?></textarea>
    </div>

    <div class="form-group">
        <label for="image">Image / Affiche</label>
        <input type="file" id="image" name="image" accept="image/*">
        <small class="hint">JPG, PNG ou WebP. Laisse vide pour conserver l'affiche actuelle.</small>
    </div>

    <div class="form-grid form-grid-3">
        <div class="form-group">
            <label for="annee">Année de sortie <span class="required">*</span></label>
            <input type="number" id="annee" name="annee" min="1888" max="2100" value="<?= e($film['annee']) ?>" placeholder="2024" class="is-invalid" required>
            <small class="field-error">Année invalide.</small>
        </div>

        <div class="form-group">
            <label for="type">Type <span class="required">*</span></label>
            <select id="type" name="type" required>
                <option value="FILM"  <?= $film['type'] === 'FILM'  ? 'selected' : '' ?>>Film</option>
                <option value="SERIE" <?= $film['type'] === 'SERIE' ? 'selected' : '' ?>>Série</option>
            </select>
        </div>

        <div class="form-group">
            <label for="categorie">Catégorie</label>
            <select id="categorie" name="categorie">
                <option value="">Aucune</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= e($c) ?>" <?= $film['categorie'] === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="statut">Statut <span class="required">*</span></label>
            <select id="statut" name="statut" required>
                <?php foreach ($LABELS_STATUT as $cle => $s): ?>
                    <option value="<?= $cle ?>" <?= $film['statut'] === $cle ? 'selected' : '' ?>><?= e($s['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="note">Note personnelle (0 à 10)</label>
            <input type="number" id="note" name="note" min="0" max="10" step="0.1" value="<?= e($film['note']) ?>" placeholder="8.5">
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