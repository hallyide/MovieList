<?php
$titre = 'Connexion';
include __DIR__ . '/../layout/auth_header.php';

use app\helpers\FlashHelper;

$flash = FlashHelper::get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Connexion</h1>
<p class="muted mb-lg">Content de te revoir 👋</p>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<form method="post" action="/login" data-loading>
    <div class="form-group">
        <label for="email">Adresse email</label>
        <input type="email" id="email" name="email" placeholder="exemple@mail.com" required>
    </div>

    <div class="form-group">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="••••••••" required>
    </div>

    <div class="form-row-between mb">
        <span></span>
        <a href="/mot-de-passe-oublie" class="link">Mot de passe oublie ?</a>
    </div>

    <button type="submit" class="btn btn-primary btn-block">
        <span class="spinner"></span><span class="btn-label">Se connecter</span>
    </button>
</form>

<p class="auth-switch">Pas encore de compte ? <a href="/inscription" class="link">Creer un compte</a></p>

<?php include __DIR__ . '/../layout/auth_footer.php'; ?>

</body>
</html>