<?php
$titre  = 'Catégories';
$active = 'categories';

$categories = [
    ['id' => 1,  'nom' => 'Action',          'nb' => 12],
    ['id' => 2,  'nom' => 'Aventure',        'nb' => 5],
    ['id' => 3,  'nom' => 'Animation',       'nb' => 8],
    ['id' => 4,  'nom' => 'Comédie',         'nb' => 9],
    ['id' => 5,  'nom' => 'Drame',           'nb' => 14],
    ['id' => 6,  'nom' => 'Fantastique',     'nb' => 6],
    ['id' => 7,  'nom' => 'Science-fiction', 'nb' => 11],
    ['id' => 8,  'nom' => 'Thriller',        'nb' => 7],
];

$films_categorie = [
    ['id' => 1, 'titre' => 'Inception',    'annee' => 2010, 'type' => 'FILM'],
    ['id' => 6, 'titre' => 'Interstellar', 'annee' => 2014, 'type' => 'FILM'],
    ['id' => 9, 'titre' => 'Dark',         'annee' => 2017, 'type' => 'SERIE'],
];

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Catégories</h1>
        <p class="muted"><?= count($categories) ?> catégories</p>
    </div>
    <button type="button" class="btn btn-primary" data-dialog="dialog-ajouter">+ Nouvelle catégorie</button>
</div>

<div class="alert alert-success" data-dismissible>
    La catégorie « Thriller » a été ajoutée.
    <button type="button" class="alert-close" data-dismiss>&times;</button>
</div>

<div class="alert alert-danger" data-dismissible>
    Une catégorie portant ce nom existe déjà.
    <button type="button" class="alert-close" data-dismiss>&times;</button>
</div>

<div class="two-cols two-cols-wide">
    <section class="card card-flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Films</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($categories as $c): ?>
                    <tr class="<?= $c['id'] === 7 ? 'row-selected' : '' ?>">
                        <td><strong><?= e($c['nom']) ?></strong></td>
                        <td><span class="badge badge-muted"><?= (int)$c['nb'] ?></span></td>
                        <td class="text-right">
                            <div class="actions">
                                <a href="/categories?voir=<?= $c['id'] ?>" class="btn btn-ghost btn-sm">Voir les films</a>
                                <button type="button" class="btn btn-secondary btn-sm" data-dialog="dialog-modifier">Modifier</button>
                                <button type="button" class="btn btn-danger btn-sm" data-dialog="dialog-supprimer">Supprimer</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <aside class="card">
        <h2 class="card-title">Science-fiction</h2>
        <p class="muted small mb">Films associés à cette catégorie</p>

        <ul class="mini-list">
            <?php foreach ($films_categorie as $f): ?>
                <li>
                    <a href="/film/<?= $f['id'] ?>">
                        <strong><?= e($f['titre']) ?></strong>
                        <small class="muted"><?= e($f['annee']) ?> · <?= e($LABELS_TYPE[$f['type']]) ?></small>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Exemple : catégorie vide
        <p class="muted">Aucun film dans cette catégorie.</p>
        -->
    </aside>
</div>

<!-- Ajouter -->
<dialog id="dialog-ajouter" class="modal">
    <form method="post" action="/categories/ajouter">
        <h3>Nouvelle catégorie</h3>
        <div class="form-group">
            <label for="nom_ajout">Nom</label>
            <input type="text" id="nom_ajout" name="nom" placeholder="Ex : Western" required>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close>Annuler</button>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </div>
    </form>
</dialog>

<!-- Modifier -->
<dialog id="dialog-modifier" class="modal">
    <form method="post" action="/categories/7/modifier">
        <h3>Modifier la catégorie</h3>
        <div class="form-group">
            <label for="nom_modif">Nom</label>
            <input type="text" id="nom_modif" name="nom" value="Science-fiction" required>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close>Annuler</button>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</dialog>

<!-- Supprimer -->
<dialog id="dialog-supprimer" class="modal">
    <form method="post" action="/categories/7/supprimer">
        <h3>Supprimer cette catégorie ?</h3>
        <p class="muted">Les films associés ne seront pas supprimés, ils n'auront simplement plus de catégorie.</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close>Annuler</button>
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </div>
    </form>
</dialog>

<?php include __DIR__ . '/../layout/footer.php'; ?>