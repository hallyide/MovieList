<?php
$titre  = 'Paramètres';
$active = 'parametres';
include __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Paramètres</h1>
        <p class="muted">Personnalise ton expérience MovieList.</p>
    </div>
</div>

<div class="alert alert-success" data-dismissible>
    Tes paramètres ont été enregistrés.
    <button type="button" class="alert-close" data-dismiss>&times;</button>
</div>

<section class="card card-narrow">
    <form method="post" action="/parametres" data-loading>

        <div class="form-group">
            <label for="langue">Langue de l'interface</label>
            <select id="langue" name="langue">
                <option value="fr" selected>Français</option>
                <option value="en">English</option>
                <option value="mg">Malagasy</option>
            </select>
        </div>

        <div class="setting-row">
            <div>
                <strong>Notifications</strong>
                <p class="muted small">Recevoir les notifications de l'application.</p>
            </div>
            <label class="switch">
                <input type="checkbox" name="notifications" checked>
                <span class="slider"></span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <span class="spinner"></span><span class="btn-label">Enregistrer les préférences</span>
            </button>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>