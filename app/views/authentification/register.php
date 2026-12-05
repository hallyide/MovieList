<?php
$titre = 'Inscription';
include __DIR__ . '/../layout/auth_header.php';
?>

<h1>Créer un compte</h1>
<p class="muted mb-lg">Rejoins MovieList en quelques secondes.</p>

<!-- Exemple : erreurs de formulaire -->
<div class="alert alert-danger">
    <ul class="alert-list">
        <li>Cette adresse email est déjà utilisée.</li>
        <li>Les mots de passe ne correspondent pas.</li>
    </ul>
</div>

<form method="post" action="/inscription" data-loading>
    <div class="form-grid">
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" placeholder="Rakoto" required>
        </div>
        <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" placeholder="Marouane" required>
        </div>
    </div>

    <div class="form-group">
        <label for="email">Adresse email</label>
        <input type="email" id="email" name="email" class="is-invalid" placeholder="exemple@mail.com" value="marouane@mail.com" required>
        <small class="field-error">Cette adresse email est déjà utilisée.</small>
    </div>

    <div class="form-group">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="8 caractères minimum" required>
    </div>

    <div class="form-group">
        <label for="confirmation">Confirmation du mot de passe</label>
        <input type="password" id="confirmation" name="confirmation" placeholder="Retape le mot de passe" required>
    </div>

    <button type="submit" class="btn btn-primary btn-block">
        <span class="spinner"></span><span class="btn-label">S'inscrire</span>
    </button>
</form>

<p class="auth-switch">Déjà un compte ? <a href="/login" class="link">Se connecter</a></p>

<?php include __DIR__ . '/../layout/auth_footer.php'; ?>