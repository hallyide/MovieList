<?php
$titre  = 'Mon profil';
$active = 'profil';
include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Mon profil</h1>
        <p class="muted">Gère tes informations personnelles et ta sécurité.</p>
    </div>
</div>

<div class="alert alert-success" data-dismissible>
    Ton profil a été mis à jour avec succès.
    <button type="button" class="alert-close" data-dismiss>&times;</button>
</div>

<div class="two-cols">
    <section class="card">
        <h2 class="card-title">Informations personnelles</h2>

        <form method="post" action="/profil" data-loading>
            <div class="form-grid">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="Rakoto" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="Marouane" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" value="marouane@mail.com" required>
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
            <div><dt>Rôle</dt><dd><span class="badge badge-primary">ADMIN</span></dd></div>
            <div><dt>Membre depuis</dt><dd>12 janvier 2026</dd></div>
        </dl>
    </section>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>