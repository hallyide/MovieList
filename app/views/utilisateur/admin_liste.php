<?php
$titre  = 'Gestion des utilisateurs';
$active = 'admin';

$utilisateurs = [
    ['id' => 1, 'nom' => 'Admin',    'prenom' => 'Admin',    'email' => 'admin@movielist.com',  'role' => 'ADMIN',       'actif' => true,  'date' => '01/01/2026'],
    ['id' => 2, 'nom' => 'Rakoto',   'prenom' => 'Marouane', 'email' => 'marouane@mail.com',    'role' => 'UTILISATEUR', 'actif' => true,  'date' => '12/01/2026'],
    ['id' => 3, 'nom' => 'Rasoa',    'prenom' => 'Idealy',   'email' => 'idealy@mail.com',      'role' => 'UTILISATEUR', 'actif' => true,  'date' => '14/01/2026'],
    ['id' => 4, 'nom' => 'Andry',    'prenom' => 'Hasina',   'email' => 'hasina@mail.com',      'role' => 'UTILISATEUR', 'actif' => false, 'date' => '02/02/2026'],
    ['id' => 5, 'nom' => 'Randria',  'prenom' => 'Fanja',    'email' => 'fanja@mail.com',       'role' => 'UTILISATEUR', 'actif' => true,  'date' => '20/02/2026'],
];

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Utilisateurs</h1>
        <p class="muted"><?= count($utilisateurs) ?> comptes enregistrés</p>
    </div>
</div>

<div class="alert alert-success" data-dismissible>
    Le compte de Hasina Andry a été désactivé.
    <button type="button" class="alert-close" data-dismiss>&times;</button>
</div>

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
            <?php foreach ($utilisateurs as $u): ?>
                <tr>
                    <td>
                        <div class="cell-user">
                            <div class="avatar avatar-sm"><?= e(strtoupper(substr($u['prenom'], 0, 1) . substr($u['nom'], 0, 1))) ?></div>
                            <strong><?= e($u['prenom'] . ' ' . $u['nom']) ?></strong>
                        </div>
                    </td>
                    <td><?= e($u['email']) ?></td>
                    <td>
                        <span class="badge <?= $u['role'] === 'ADMIN' ? 'badge-primary' : 'badge-muted' ?>"><?= e($u['role']) ?></span>
                    </td>
                    <td>
                        <?php if ($u['actif']): ?>
                            <span class="badge badge-success">Actif</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Désactivé</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($u['date']) ?></td>
                    <td class="text-right">
                        <div class="actions">
                            <a href="/admin/utilisateurs/<?= $u['id'] ?>" class="btn btn-secondary btn-sm">Voir / Modifier</a>
                            <?php if ($u['actif']): ?>
                                <button type="button" class="btn btn-danger btn-sm" data-dialog="dialog-desactiver">Désactiver</button>
                            <?php else: ?>
                                <form method="post" action="/admin/utilisateurs/<?= $u['id'] ?>/reactiver" class="inline">
                                    <button type="submit" class="btn btn-success btn-sm">Réactiver</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Confirmation désactivation -->
<dialog id="dialog-desactiver" class="modal">
    <form method="post" action="/admin/utilisateurs/3/desactiver">
        <h3>Désactiver ce compte ?</h3>
        <p class="muted">L'utilisateur ne pourra plus se connecter tant que son compte n'est pas réactivé.</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close>Annuler</button>
            <button type="submit" class="btn btn-danger">Désactiver</button>
        </div>
    </form>
</dialog>

<?php include __DIR__ . '/../layout/footer.php'; ?>