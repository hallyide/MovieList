<?php
$titre  = 'Gestion des utilisateurs';
$active = 'admin';

include __DIR__ . '/../layout/header.php';

use app\helpers\FlashHelper;

$flash = FlashHelper::get();
$utilisateurs = $utilisateurs ?? [];
$search = $search ?? '';
$page = $page ?? 1;
$pages = $pages ?? 1;
$total = $total ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>
    <div class="page-head">
    <div>
        <h1>Utilisateurs</h1>
        <p class="muted"><?= (int)$total ?> comptes enregistres</p>
    </div>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<div class="card card-flush">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Inscrit le</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($utilisateurs)): ?>
                <tr>
                    <td colspan="6" class="text-center">Aucun utilisateur trouve.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($utilisateurs as $u): ?>
                    <tr>
                        <td>
                            <div class="cell-user">
                                <div class="avatar avatar-sm"><?= e(strtoupper(substr($u['prenom'] ?? 'U', 0, 1) . substr($u['nom'] ?? 'U', 0, 1))) ?></div>
                                <strong><?= e(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '')) ?></strong>
                            </div>
                        </td>
                        <td><?= e($u['email'] ?? '') ?></td>
                        <td>
                            <span class="badge <?= ($u['role'] ?? '') === 'ADMIN' ? 'badge-primary' : 'badge-muted' ?>"><?= e($u['role'] ?? '') ?></span>
                        </td>
                        <td>
                            <?php if (!empty($u['actif'])): ?>
                                <span class="badge badge-success">Actif</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Desactive</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($u['date_creation'] ?? '') ?></td>
                        <td class="text-right">
                            <div class="actions">
                                <a href="/admin/utilisateurs/<?= (int)$u['id'] ?>" class="btn btn-secondary btn-sm">Voir / Modifier</a>
                                <?php if (!empty($u['actif'])): ?>
                                    <button type="button" class="btn btn-danger btn-sm" data-dialog="dialog-desactiver-<?= (int)$u['id'] ?>">Desactiver</button>
                                <?php else: ?>
                                    <form method="post" action="/admin/utilisateurs/<?= (int)$u['id'] ?>/reactiver" class="inline">
                                        <button type="submit" class="btn btn-success btn-sm">Reactiver</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>

                    <dialog id="dialog-desactiver-<?= (int)$u['id'] ?>" class="modal">
                        <form method="post" action="/admin/utilisateurs/<?= (int)$u['id'] ?>/desactiver">
                            <h3>Desactiver ce compte ?</h3>
                            <p class="muted">L'utilisateur ne pourra plus se connecter tant que son compte n'est pas reactive.</p>
                            <div class="modal-actions">
                                <button type="button" class="btn btn-secondary" data-close>Annuler</button>
                                <button type="submit" class="btn btn-danger">Desactiver</button>
                            </div>
                        </form>
                    </dialog>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($pages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a href="/admin/utilisateurs?page=<?= $i ?><?= $search !== '' ? '&search=' . urlencode($search) : '' ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>

</body>
</html>