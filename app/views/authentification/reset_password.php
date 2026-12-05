<?php
$titre = 'Nouveau mot de passe';
include __DIR__ . '/../layout/auth_header.php';
?>

<h1>Nouveau mot de passe</h1>
<p class="muted mb-lg">Choisis un nouveau mot de passe pour <strong>marouane@mail.com</strong>.</p>

<div class="alert alert-danger">Les mots de passe ne correspondent pas.</div>

<form method="post" action="/reinitialiser-mot-de-passe" data-loading>
    <div class="form-group">
        <label for="mot_de_passe">Nouveau mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="8 caractères minimum" required>
    </div>

    <div class="form-group">
        <label for="confirmation">Confirmer le mot de passe</label>
        <input type="password" id="confirmation" name="confirmation" placeholder="Retape le mot de passe" required>
    </div>

    <button type="submit" class="btn btn-primary btn-block">
        <span class="spinner"></span><span class="btn-label">Réinitialiser</span>
    </button>
</form>

<p class="auth-switch"><a href="/login" class="link">← Retour à la connexion</a></p>

<?php include __DIR__ . '/../layout/auth_footer.php'; ?>