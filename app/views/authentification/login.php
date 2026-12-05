<?php
$titre = 'Connexion';
include __DIR__ . '/../layout/auth_header.php';
?>

<h1>Connexion</h1>
<p class="muted mb-lg">Content de te revoir 👋</p>

<!-- Exemple : message de succès (après inscription) -->
<div class="alert alert-success">Compte créé avec succès. Tu peux maintenant te connecter.</div>

<!-- Exemple : erreur de connexion -->
<div class="alert alert-danger">Email ou mot de passe incorrect.</div>

<form method="post" action="/login" data-loading>
    <div class="form-group">
        <label for="email">Adresse email</label>
        <input type="email" id="email" name="email" placeholder="exemple@mail.com" value="marouane@mail.com" required>
    </div>

    <div class="form-group">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="••••••••" required>
    </div>

    <div class="form-row-between mb">
        <span></span>
        <a href="/mot-de-passe-oublie" class="link">Mot de passe oublié ?</a>
    </div>

    <button type="submit" class="btn btn-primary btn-block">
        <span class="spinner"></span><span class="btn-label">Se connecter</span>
    </button>
</form>

<p class="auth-switch">Pas encore de compte ? <a href="/inscription" class="link">Créer un compte</a></p>

<?php include __DIR__ . '/../layout/auth_footer.php'; ?>