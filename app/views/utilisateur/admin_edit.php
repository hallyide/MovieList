<?php
$titre  = 'Modifier un utilisateur';
$active = 'admin';

$u = [
    'id' => 3, 'nom' => 'Rasoa', 'prenom' => 'Idealy', 'email' => 'idealy@mail.com',
    'role' => 'UTILISATEUR', 'actif' => true, 'date' => '14 janvier 2026', 'nb_films' => 24,
];

include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <a href="/admin/utilisateurs" class="link small">← Retour à la liste</a>
        <h1><?= e($u['prenom'] . ' ' . $u['nom']) ?></h1>
        <p class="muted">Compte n°<?= $u['id'] ?> · inscrit le <?= e($u['date']) ?></p>
    </div>
    <span class="badge badge-success badge-lg">Actif</span>
</div>

<div class="two-cols">
    <section class="card">
        <h2 class="card-title">Informations</h2>

        <form method="post" action="/admin/utilisateurs/<?= $u['id'] ?>" data-loading>
            <div class="form-grid">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= e($u['nom']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= e($u['prenom']) ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" value="<?= e($u['email']) ?>" required>
            </div>

            <div class="form-group">
                <label for="role">Rôle</label>
                <select id="role" name="role">
                    <option value="UTILISATEUR" selected>UTILISATEUR</option>
                    <option value="ADMIN">ADMIN</option>
                </select>
            </div>

            <div class="form-actions">
                <a href="/admin/utilisateurs" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <span class="spinner"></span><span class="btn-label">Enregistrer</span>
                </button>
            </div>
        </form>
    </section>

    <section class="card">
        <h2 class="card-title">Résumé</h2>
        <dl class="meta-list">
            <div><dt>Films et séries</dt><dd><?= $u['nb_films'] ?></dd></div>
            <div><dt>Statut</dt><dd>Actif</dd></div>
            <div><dt>Rôle actuel</dt><dd><?= e($u['role']) ?></dd></div>
        </dl>

        <hr class="sep">
        <h3 class="mb-sm">Zone sensible</h3>
        <p class="muted small mb">Un compte désactivé ne peut plus se connecter.</p>
        <button type="button" class="btn btn-danger" data-dialog="dialog-desactiver">Désactiver ce compte</button>
    </section>
</div>

<dialog id="dialog-desactiver" class="modal">
    <form method="post" action="/admin/utilisateurs/<?= $u['id'] ?>/desactiver">
        <h3>Désactiver ce compte ?</h3>
        <p class="muted">Idealy Rasoa ne pourra plus se connecter.</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close>Annuler</button>
            <button type="submit" class="btn btn-danger">Désactiver</button>
        </div>
    </form>
</dialog>

<?php include __DIR__ . '/../layout/footer.php'; ?>