<?php
$titre = 'Mot de passe oublie';
include __DIR__ . '/../layout/auth_header.php';

use app\helpers\FlashHelper;

$flash = FlashHelper::get();
?>
<h1>Mot de passe oublie</h1>
<p class="muted mb-lg">Saisis ton adresse email pour reinitialiser ton mot de passe.</p>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<form method="post" action="/mot-de-passe-oublie" data-loading>
    <?= \app\helpers\CsrfHelper::field() ?>
    <div class="form-group">
        <label for="email">Adresse email</label>
        <input type="email" id="email" name="email" placeholder="exemple@mail.com" required>
    </div>

    <button type="submit" class="btn btn-primary btn-block">
        <span class="spinner"></span><span class="btn-label">Continuer</span>
    </button>
</form>

<p class="auth-switch"><a href="/login" class="link">← Retour à la connexion</a></p>

<?php include __DIR__ . '/../layout/auth_footer.php'; ?>
