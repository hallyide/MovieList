<?php
$titre = 'Nouveau mot de passe';
include __DIR__ . '/../layout/auth_header.php';

use app\helpers\FlashHelper;

$flash = FlashHelper::get();
$token = $_GET['token'] ?? '';
?>
<h1>Nouveau mot de passe</h1>
<p class="muted mb-lg">Choisis un nouveau mot de passe.</p>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<form method="post" action="/reinitialiser-mot-de-passe" data-loading>
    <?= \app\helpers\CsrfHelper::field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">

    <div class="form-group">
        <label for="mot_de_passe">Nouveau mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="8 caracteres minimum" required>
    </div>

    <div class="form-group">
        <label for="confirmation">Confirmer le mot de passe</label>
        <input type="password" id="confirmation" name="confirmation" placeholder="Retape le mot de passe" required>
    </div>

    <button type="submit" class="btn btn-primary btn-block">
        <span class="spinner"></span><span class="btn-label">Reinitialiser</span>
    </button>
</form>

<p class="auth-switch"><a href="/login" class="link">← Retour à la connexion</a></p>

<?php include __DIR__ . '/../layout/auth_footer.php'; ?>
