<<<<<<< HEAD
<?php
$titre  = 'Categories';
$active = 'categories';

use app\helpers\FlashHelper;
use app\helpers\RoleHelper;
$canManage = RoleHelper::atLeast(RoleHelper::GESTIONNAIRE);
$flash = FlashHelper::get();

$categories = $categories ?? [];
$selected = $selected ?? null;
$films_categorie = $films_categorie ?? [];

include __DIR__ . '/../layout/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorie</title>
</head>
<body>
    <div class="page-head">
    <div>
        <h1>Categories</h1>
        <p class="muted"><?= count($categories) ?> categories</p>
    </div>
    <button type="button" class="btn btn-primary" data-dialog="dialog-ajouter">+ Nouvelle categorie</button>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>
<div class="page-head">
    <div>
        <h1>Catégories</h1>
        <p class="muted"><?= count($categories) ?> catégorie<?= count($categories) > 1 ? 's' : '' ?></p>
    </div>
    <div class="actions">
        <?php if ($canManage): ?>
            <button type="button" class="btn btn-primary" data-dialog="dialog-ajouter">+ Nouvelle catégorie</button>
        <?php else: ?>
            <a href="/categories/mes-suggestions" class="btn btn-secondary">Mes suggestions</a>
            <button type="button" class="btn btn-primary" data-dialog="dialog-suggerer">💡 Suggérer une catégorie</button>
        <?php endif; ?>
    </div>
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
                <?php if (empty($categories)): ?>
                    <tr><td colspan="3" class="text-center">Aucune categorie.</td></tr>
                <?php else: ?>
                    <?php if (!$canManage): ?>
                    <dialog id="dialog-suggerer" class="modal">
                        <form method="post" action="/categories/suggerer">
                            <?= csrf_field() ?>
                            <h3>Suggérer une catégorie</h3>
                            <p class="muted">Un gestionnaire examinera ta demande. Tu verras sa décision dans « Mes suggestions ».</p>
                            <div class="form-group">
                                <label for="nom_sugg">Nom</label>
                                <input type="text" id="nom_sugg" name="nom" placeholder="Ex : Western" maxlength="100" required>
                            </div>
                            <div class="modal-actions">
                                <button type="button" class="btn btn-secondary" data-close>Annuler</button>
                                <button type="submit" class="btn btn-primary">Envoyer</button>
                            </div>
                        </form>
                    </dialog>
                    <?php endif; ?>
                    <?php foreach ($categories as $c): ?>
                        <tr class="<?= ($selected && (int)$selected['id'] === (int)$c['id']) ? 'row-selected' : '' ?>">
                            <td><strong><?= e($c['nom']) ?></strong></td>
                            <td><span class="badge badge-muted"><?= (int)($c['nb'] ?? 0) ?></span></td>
                            <td class="text-right">
                                <div class="actions">
                                    <a href="/categories?voir=<?= (int)$c['id'] ?>" class="btn btn-ghost btn-sm">Voir les films</a>
                                    <?php if ($canManage): ?>
                                        <button type="button" class="btn btn-secondary btn-sm" data-dialog="dialog-modifier-<?= (int)$c['id'] ?>">Modifier</button>
                                        <button type="button" class="btn btn-danger btn-sm" data-dialog="dialog-supprimer-<?= (int)$c['id'] ?>">Supprimer</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        
                        <dialog id="dialog-modifier-<?= (int)$c['id'] ?>" class="modal">
                            <form method="post" action="/categories/<?= (int)$c['id'] ?>/modifier">
                                <h3>Modifier la categorie</h3>
                                <div class="form-group">
                                    <label for="nom_modif_<?= (int)$c['id'] ?>">Nom</label>
                                    <input type="text" id="nom_modif_<?= (int)$c['id'] ?>" name="nom" value="<?= e($c['nom']) ?>" required>
                                </div>
                                <div class="modal-actions">
                                    <button type="button" class="btn btn-secondary" data-close>Annuler</button>
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                </div>
                            </form>
                        </dialog>

                        <dialog id="dialog-supprimer-<?= (int)$c['id'] ?>" class="modal">
                            <form method="post" action="/categories/<?= (int)$c['id'] ?>/supprimer">
                                <h3>Supprimer cette categorie ?</h3>
                                <p class="muted">Les films associes ne seront pas supprimes, ils n'auront simplement plus de categorie.</p>
                                <div class="modal-actions">
                                    <button type="button" class="btn btn-secondary" data-close>Annuler</button>
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </div>
                            </form>
                        </dialog>
                        <div class="actions">
                            <a href="/categories?voir=<?= (int)$c['id'] ?>" class="btn btn-ghost btn-sm">Voir les films</a>
                            <?php if ($canManage): ?>
                                <button type="button" class="btn btn-secondary btn-sm" data-dialog="dialog-modifier-<?= (int)$c['id'] ?>">Modifier</button>
                                <button type="button" class="btn btn-danger btn-sm" data-dialog="dialog-supprimer-<?= (int)$c['id'] ?>">Supprimer</button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <aside class="card">
        <h2 class="card-title"><?= e($selected['nom'] ?? 'Selectionne une categorie') ?></h2>
        <p class="muted small mb">Films associes à cette categorie</p>

        <?php if (!$selected): ?>
            <p class="muted">Choisis une categorie pour voir ses films.</p>
        <?php elseif (empty($films_categorie)): ?>
            <p class="muted">Aucun film dans cette categorie.</p>
        <?php else: ?>
            <ul class="mini-list">
                <?php foreach ($films_categorie as $f): ?>
                    <li>
                        <a href="/film/<?= (int)$f['id'] ?>">
                            <strong><?= e($f['titre']) ?></strong>
                            <small class="muted"><?= e($f['annee'] ?? '') ?> · <?= e($LABELS_TYPE[$f['type']] ?? $f['type']) ?></small>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </aside>
</div>

<dialog id="dialog-ajouter" class="modal">
    <form method="post" action="/categories/ajouter">
        <h3>Nouvelle categorie</h3>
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

<?php include __DIR__ . '/../layout/footer.php'; ?>

</body>
</html>
=======
<?php
$titre  = 'Categories';
$active = 'categories';

use app\helpers\FlashHelper;
$flash = FlashHelper::get();

$categories = $categories ?? [];
$selected = $selected ?? null;
$films_categorie = $films_categorie ?? [];

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Categories</h1>
        <p class="muted"><?= count($categories) ?> categories</p>
    </div>
    <button type="button" class="btn btn-primary" data-dialog="dialog-ajouter">+ Nouvelle categorie</button>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<div class="two-cols two-cols-wide">
    <section class="card card-flush">
        <?php if (empty($categories)): ?>
            <p class="muted" style="padding:1rem">Aucune catégorie pour le moment.</p>
        <?php else: ?>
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
                <?php if (empty($categories)): ?>
                    <tr><td colspan="3" class="text-center">Aucune categorie.</td></tr>
                <?php else: ?>
                    <?php foreach ($categories as $c): ?>
                        <tr class="<?= ($selected && (int)$selected['id'] === (int)$c['id']) ? 'row-selected' : '' ?>">
                            <td><strong><?= e($c['nom']) ?></strong></td>
                            <td><span class="badge badge-muted"><?= (int)($c['nb'] ?? 0) ?></span></td>
                            <td class="text-right">
                                <div class="actions">
                                    <a href="/categories?voir=<?= (int)$c['id'] ?>" class="btn btn-ghost btn-sm">Voir les films</a>
                                    <button type="button" class="btn btn-secondary btn-sm" data-dialog="dialog-modifier-<?= (int)$c['id'] ?>">Modifier</button>
                                    <button type="button" class="btn btn-danger btn-sm" data-dialog="dialog-supprimer-<?= (int)$c['id'] ?>">Supprimer</button>
                                </div>
                            </td>
                        </tr>

                        <dialog id="dialog-modifier-<?= (int)$c['id'] ?>" class="modal">
                            <form method="post" action="/categories/<?= (int)$c['id'] ?>/modifier">
                                <h3>Modifier la categorie</h3>
                                <div class="form-group">
                                    <label for="nom_modif_<?= (int)$c['id'] ?>">Nom</label>
                                    <input type="text" id="nom_modif_<?= (int)$c['id'] ?>" name="nom" value="<?= e($c['nom']) ?>" required>
                                </div>
                                <div class="modal-actions">
                                    <button type="button" class="btn btn-secondary" data-close>Annuler</button>
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                </div>
                            </form>
                        </dialog>

                        <dialog id="dialog-supprimer-<?= (int)$c['id'] ?>" class="modal">
                            <form method="post" action="/categories/<?= (int)$c['id'] ?>/supprimer">
                                <h3>Supprimer cette categorie ?</h3>
                                <p class="muted">Les films associes ne seront pas supprimes, ils n'auront simplement plus de categorie.</p>
                                <div class="modal-actions">
                                    <button type="button" class="btn btn-secondary" data-close>Annuler</button>
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </div>
                            </form>
                        </dialog>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>

    <aside class="card">
        <h2 class="card-title"><?= e($selected['nom'] ?? 'Selectionne une categorie') ?></h2>
        <p class="muted small mb">Films associes à cette categorie</p>

        <?php if (!$selected): ?>
            <p class="muted">Choisis une categorie pour voir ses films.</p>
        <?php elseif (empty($films_categorie)): ?>
            <p class="muted">Aucun film dans cette categorie.</p>
        <?php else: ?>
            <ul class="mini-list">
                <?php foreach ($films_categorie as $f): ?>
                    <li>
                        <a href="/film/<?= (int)$f['id'] ?>">
                            <strong><?= e($f['titre']) ?></strong>
                            <small class="muted"><?= e($f['annee'] ?? '') ?> · <?= e($LABELS_TYPE[$f['type']] ?? $f['type']) ?></small>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </aside>
</div>

<dialog id="dialog-ajouter" class="modal">
    <form method="post" action="/categories/ajouter">
        <h3>Nouvelle categorie</h3>
        <div class="form-group">
            <label for="nom_ajout">Nom</label>
            <input type="text" id="nom_ajout" name="nom" placeholder="Ex : Western" maxlength="100" required>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close>Annuler</button>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </div>
    </form>
</dialog>

<?php include __DIR__ . '/../layout/footer.php'; ?>
>>>>>>> 08fff17bb9a90c3a81471f2b41b6d411da384970
