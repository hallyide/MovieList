<?php
$titre = 'Mot de passe oublié';
include __DIR__ . '/../layout/auth_header.php';
?>

<h1>Mot de passe oublié</h1>
<p class="muted mb-lg">Saisis ton adresse email pour réinitialiser ton mot de passe.</p>

<div class="alert alert-info">Adresse trouvée. Tu peux définir un nouveau mot de passe.</div>

<form method="post" action="/mot-de-passe-oublie" data-loading>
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