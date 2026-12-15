<?php
$titre  = 'Modifier un utilisateur';
$active = 'admin';

$u = $u ?? [];

include __DIR__ . '/../layout/header.php';

use app\helpers\FlashHelper;

$flash = FlashHelper::get();
?>
    <div class="page-head">
    <div>
        <a href="/admin/utilisateurs" class="link small">← Retour à la liste</a>
        <h1><?= e(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '')) ?></h1>
        <p class="muted">Compte n°<?= e($u['id'] ?? '') ?> · inscrit le <?= e($u['date_creation'] ?? '') ?></p>
    </div>
    <span class="badge <?= ($u['role'] ?? '') === 'ADMIN' ? 'badge-primary' : 'badge-muted' ?>"><?= e($u['role'] ?? '') ?></span>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<div class="two-cols">
    <section class="card">
        <h2 class="card-title">Informations</h2>

        <form method="post" action="/admin/utilisateurs/<?= (int)($u['id'] ?? 0) ?>" data-loading>
            <?= \app\helpers\CsrfHelper::field() ?>
            <div class="form-grid">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= e($u['nom'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prenom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= e($u['prenom'] ?? '') ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" value="<?= e($u['email'] ?? '') ?>" required>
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
        <h2 class="card-title">Rôle</h2>
        <form method="post" action="/admin/utilisateurs/<?= (int)($u['id'] ?? 0) ?>/role">
            <?= \app\helpers\CsrfHelper::field() ?>
            <div class="form-group">
                <label for="role">Rôle du compte</label>
                <select id="role" name="role" <?= (int)($u['id'] ?? 0) === (int)($_SESSION['user']['id'] ?? 0) ? 'disabled' : '' ?>>
                    <option value="UTILISATEUR" <?= ($u['role'] ?? '') === 'UTILISATEUR' ? 'selected' : '' ?>>UTILISATEUR</option>
                    <option value="GESTIONNAIRE" <?= ($u['role'] ?? '') === 'GESTIONNAIRE' ? 'selected' : '' ?>>GESTIONNAIRE</option>
                    <option value="ADMIN" <?= ($u['role'] ?? '') === 'ADMIN' ? 'selected' : '' ?>>ADMIN</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" <?= (int)($u['id'] ?? 0) === (int)($_SESSION['user']['id'] ?? 0) ? 'disabled' : '' ?>>Enregistrer le rôle</button>
        </form>
        <hr class="sep">
        <h2 class="card-title">Resume</h2>
        <dl class="meta-list">
            <div><dt>Statut</dt><dd><?= !empty($u['actif']) ? 'Actif' : 'Desactive' ?></dd></div>
            <div><dt>Rôle actuel</dt><dd><?= e($u['role'] ?? '') ?></dd></div>
        </dl>

        <hr class="sep">
        <h3 class="mb-sm">Zone sensible</h3>
        <p class="muted small mb">Un compte desactive ne peut plus se connecter.</p>
        <?php if (!empty($u['actif'])): ?>
            <?php if ((int)($u['id'] ?? 0) !== (int)($_SESSION['user']['id'] ?? 0)): ?>
                <button type="button" class="btn btn-danger" data-dialog="dialog-desactiver">Désactiver ce compte</button>
            <?php endif; ?>
        <?php else: ?>
            <form method="post" action="/admin/utilisateurs/<?= (int)($u['id'] ?? 0) ?>/reactiver">
                <?= \app\helpers\CsrfHelper::field() ?>
                <button type="submit" class="btn btn-primary">Réactiver ce compte</button>
            </form>
        <?php endif; ?>
    </section>
</div>

<dialog id="dialog-desactiver" class="modal">
    <form method="post" action="/admin/utilisateurs/<?= (int)($u['id'] ?? 0) ?>/desactiver">
        <?= \app\helpers\CsrfHelper::field() ?>
        <h3>Desactiver ce compte ?</h3>
        <p class="muted"><?= e(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '')) ?> ne pourra plus se connecter.</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close>Annuler</button>
            <button type="submit" class="btn btn-danger">Desactiver</button>
        </div>
    </form>
</dialog>

<?php include __DIR__ . '/../layout/footer.php'; ?>
