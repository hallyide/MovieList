<?php
$titre  = 'Catégories';
$active = 'categories';

$canManage = \app\helpers\RoleHelper::atLeast(\app\helpers\RoleHelper::GESTIONNAIRE);

$categories     = $categories ?? [];
$selected       = $selected ?? null;
$filmsCategorie = $filmsCategorie ?? [];

include __DIR__ . '/../layout/header.php';
?>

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

<?php include __DIR__ . '/../layout/_flash.php'; ?>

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
                    <?php foreach ($categories as $c): ?>
                        <tr class="<?= ($selected && (int)$selected['id'] === (int)$c['id']) ? 'row-selected' : '' ?>">
                            <td><strong><?= e($c['nom']) ?></strong></td>
                            <td><span class="badge badge-muted"><?= (int)($c['nb_films'] ?? 0) ?></span></td>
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
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <aside class="card">
        <?php if ($selected): ?>
            <h2 class="card-title"><?= e($selected['nom']) ?></h2>
            <p class="muted small mb">Films associés à cette catégorie</p>

            <?php if (empty($filmsCategorie)): ?>
                <p class="muted">Aucun film dans cette catégorie.</p>
            <?php else: ?>
                <ul class="mini-list">
                    <?php foreach ($filmsCategorie as $f): ?>
                        <li>
                            <a href="/film/<?= (int)$f['id'] ?>">
                                <strong><?= e($f['titre']) ?></strong>
                                <small class="muted"><?= e($f['annee'] ?? '') ?> · <?= e($LABELS_TYPE[$f['type']] ?? $f['type']) ?></small>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php else: ?>
            <h2 class="card-title">Films par catégorie</h2>
            <p class="muted">Clique sur « Voir les films » pour afficher le contenu d'une catégorie.</p>
        <?php endif; ?>
    </aside>
</div>

<?php if ($canManage): ?>

    <!-- Ajouter -->
    <dialog id="dialog-ajouter" class="modal">
        <form method="post" action="/categories/ajouter">
            <?= \app\helpers\CsrfHelper::field() ?>
            <h3>Nouvelle catégorie</h3>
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

    <?php foreach ($categories as $c): ?>
        <!-- Modifier -->
        <dialog id="dialog-modifier-<?= (int)$c['id'] ?>" class="modal">
            <form method="post" action="/categories/<?= (int)$c['id'] ?>/modifier">
                <?= \app\helpers\CsrfHelper::field() ?>
                <h3>Modifier la catégorie</h3>
                <div class="form-group">
                    <label for="nom_modif_<?= (int)$c['id'] ?>">Nom</label>
                    <input type="text" id="nom_modif_<?= (int)$c['id'] ?>" name="nom" value="<?= e($c['nom']) ?>" maxlength="100" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" data-close>Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </dialog>

        <!-- Supprimer -->
        <dialog id="dialog-supprimer-<?= (int)$c['id'] ?>" class="modal">
            <form method="post" action="/categories/<?= (int)$c['id'] ?>/supprimer">
                <?= \app\helpers\CsrfHelper::field() ?>
                <h3>Supprimer « <?= e($c['nom']) ?> » ?</h3>
                <p class="muted">Les films associés ne seront pas supprimés, ils n'auront simplement plus de catégorie.</p>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" data-close>Annuler</button>
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </div>
            </form>
        </dialog>
    <?php endforeach; ?>

<?php else: ?>

    <!-- Suggérer -->
    <dialog id="dialog-suggerer" class="modal">
        <form method="post" action="/categories/suggerer">
            <?= \app\helpers\CsrfHelper::field() ?>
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

<?php include __DIR__ . '/../layout/footer.php'; ?>
