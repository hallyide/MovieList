<?php
$titre  = 'Mon profil';
$active = 'profil';
include __DIR__ . '/../layout/header.php';

use app\helpers\FlashHelper;

$flash = FlashHelper::get();
$u = $utilisateur ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
</head>
<body>
    <div class="page-head">
    <div>
        <h1>Mon profil</h1>
        <p class="muted">Gere tes informations personnelles et ta securite.</p>
    </div>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<div class="two-cols">
    <section class="card">
        <h2 class="card-title">Informations personnelles</h2>

        <form method="post" action="/profil" data-loading>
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
                <button type="submit" class="btn btn-primary">
                    <span class="spinner"></span><span class="btn-label">Enregistrer</span>
                </button>
            </div>
        </form>
    </section>

    <section class="card">
        <h2 class="card-title">Changer le mot de passe</h2>

        <form method="post" action="/profil/mot-de-passe" data-loading>
            <div class="form-group">
                <label for="ancien">Ancien mot de passe</label>
                <input type="password" id="ancien" name="ancien" required>
            </div>
            <div class="form-group">
                <label for="nouveau">Nouveau mot de passe</label>
                <input type="password" id="nouveau" name="nouveau" required>
            </div>
            <div class="form-group">
                <label for="confirmation">Confirmation</label>
                <input type="password" id="confirmation" name="confirmation" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <span class="spinner"></span><span class="btn-label">Modifier le mot de passe</span>
                </button>
            </div>
        </form>

        <hr class="sep">
        <dl class="meta-list">
            <div><dt>Rôle</dt><dd><span class="badge <?= $u['role'] === 'ADMIN' ? 'badge-primary' : 'badge-muted' ?>"><?= e($u['role'] ?? 'UTILISATEUR') ?></span></dd></div>
            <div><dt>Membre depuis</dt><dd><?= e($u['date_creation'] ?? '') ?></dd></div>
        </dl>
    </section>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>

</body>
</html>