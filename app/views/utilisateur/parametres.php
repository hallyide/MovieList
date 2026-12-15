<?php
$titre  = 'Parametres';
$active = 'parametres';
include __DIR__ . '/../layout/header.php';

use app\helpers\FlashHelper;

$flash = FlashHelper::get();
$p = $parametres ?? ['langue' => 'fr', 'notifications' => 1];
?>
    <div class="page-head">
    <div>
        <h1>Parametres</h1>
        <p class="muted">Personnalise ton experience MovieList.</p>
    </div>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" data-dismissible>
        <?= e($flash['message']) ?>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<section class="card card-narrow">
    <form method="post" action="/parametres" data-loading>
        <?= \app\helpers\CsrfHelper::field() ?>

        <div class="form-group">
            <label for="langue">Langue de l'interface</label>
            <select id="langue" name="langue">
                <option value="fr" <?= ($p['langue'] ?? 'fr') === 'fr' ? 'selected' : '' ?>>Français</option>
                <option value="en" <?= ($p['langue'] ?? 'fr') === 'en' ? 'selected' : '' ?>>English</option>
                <option value="mg" <?= ($p['langue'] ?? 'fr') === 'mg' ? 'selected' : '' ?>>Malagasy</option>
            </select>
        </div>

        <div class="setting-row">
            <div>
                <strong>Notifications</strong>
                <p class="muted small">Recevoir les notifications de l'application.</p>
            </div>
            <label class="switch">
                <input type="checkbox" name="notifications" <?= (!empty($p['notifications'])) ? 'checked' : '' ?>>
                <span class="slider"></span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <span class="spinner"></span><span class="btn-label">Enregistrer les preferences</span>
            </button>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>

