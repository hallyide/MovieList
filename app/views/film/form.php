<<<<<<< HEAD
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
    'type' => 'FILM', 'id_categorie' => '', 'statut' => 'A_REGARDER', 'note' => ''
];

$action = $mode === 'ajout' ? '/film/ajouter' : '/film/' . $filmData['id'] . '/modifier';

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <a href="/bibliotheque" class="link small">← Retour</a>
        <h1><?= e($titre) ?></h1>
        <p class="muted">Les champs marques d'un <span class="required">*</span> sont obligatoires.</p>
    </div>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="card form-card" enctype="multipart/form-data" data-loading>

    <div class="form-group">
        <label for="titre">Titre <span class="required">*</span></label>
        <input type="text" id="titre" name="titre" value="<?= e($filmData['titre']) ?>" placeholder="Ex : Inception" required>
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
=======
<?php
$old    = $old ?? [];
$errors = $errors ?? [];
$mode   = $film ? 'modification' : 'ajout';
$titre  = $mode === 'ajout' ? 'Ajouter un film' : 'Modifier un film';
$active = 'bibliotheque';

// Valeurs affichées : défauts < film en base < saisie précédente (après erreur)
$v = array_merge(
    ['id' => '', 'titre' => '', 'description' => '', 'image' => '', 'annee' => '', 'type' => 'FILM',
     'id_categorie' => '', 'statut' => 'A_REGARDER', 'note' => ''],
    $film ?? [],
    $old
);

$action = $mode === 'ajout' ? '/film/ajouter' : '/film/' . (int)$v['id'] . '/modifier';

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <a href="<?= $mode === 'ajout' ? '/bibliotheque' : '/film/' . (int)$v['id'] ?>" class="link small">← Retour</a>
        <h1><?= e($titre) ?></h1>
        <p class="muted">Les champs marques d'un <span class="required">*</span> sont obligatoires.</p>
    </div>
</div>

<?php include __DIR__ . '/../layout/_flash.php'; ?>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <ul class="alert-list">
            <?php foreach ($errors as $msg): ?><li><?= e($msg) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="card form-card" enctype="multipart/form-data" data-loading>
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="titre">Titre <span class="required">*</span></label>
        <input type="text" id="titre" name="titre" value="<?= e($v['titre']) ?>" placeholder="Ex : Inception"
               class="<?= isset($errors['titre']) ? 'is-invalid' : '' ?>" required>
        <?php if (isset($errors['titre'])): ?><small class="field-error"><?= e($errors['titre']) ?></small><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" placeholder="Résumé du film ou de la série…"><?= e($v['description']) ?></textarea>
        <?php if (isset($errors['description'])): ?><small class="field-error"><?= e($errors['description']) ?></small><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="image">Image / Affiche</label>
        <input type="file" id="image" name="image" accept="image/*">
        <small class="hint">JPG, PNG ou WebP (2 Mo max).<?= $mode === 'modification' ? " Laisse vide pour conserver l'affiche actuelle." : '' ?></small>
        <?php if (isset($errors['image'])): ?><small class="field-error"><?= e($errors['image']) ?></small><?php endif; ?>
    </div>

    <div class="form-grid form-grid-3">
        <div class="form-group">
            <label for="annee">Année de sortie <span class="required">*</span></label>
            <input type="number" id="annee" name="annee" min="1888" max="2100" value="<?= e($v['annee']) ?>" placeholder="2024"
                   class="<?= isset($errors['annee']) ? 'is-invalid' : '' ?>" required>
            <?php if (isset($errors['annee'])): ?><small class="field-error"><?= e($errors['annee']) ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="type">Type <span class="required">*</span></label>
            <select id="type" name="type" required>
                <?php foreach ($LABELS_TYPE as $cle => $label): ?>
                    <option value="<?= e($cle) ?>" <?= $v['type'] === $cle ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="categorie">Catégorie</label>
            <select id="categorie" name="id_categorie">
                <option value="">Aucune</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= (string)$v['id_categorie'] === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['id_categorie'])): ?><small class="field-error"><?= e($errors['id_categorie']) ?></small><?php endif; ?>
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="statut">Statut <span class="required">*</span></label>
            <select id="statut" name="statut" required>
                <?php foreach ($LABELS_STATUT as $cle => $s): ?>
                    <option value="<?= e($cle) ?>" <?= $v['statut'] === $cle ? 'selected' : '' ?>><?= e($s['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="note">Note personnelle (0 à 10)</label>
            <input type="number" id="note" name="note" min="0" max="10" step="0.1" value="<?= e($v['note']) ?>" placeholder="8.5"
                   class="<?= isset($errors['note']) ? 'is-invalid' : '' ?>">
            <?php if (isset($errors['note'])): ?><small class="field-error"><?= e($errors['note']) ?></small><?php endif; ?>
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
>>>>>>> 08fff17bb9a90c3a81471f2b41b6d411da384970
