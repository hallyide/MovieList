<?php
$titre  = 'Page introuvable';
$active = '';
include __DIR__ . '/../layout/header.php';
?>

<div class="error-page">
    <div class="error-code">404</div>
    <h1>Page introuvable</h1>
    <p class="muted">La page que tu cherches n'existe pas ou a ete deplacee.</p>
    <div class="form-actions form-actions-center">
        <a href="/dashboard" class="btn btn-primary">Retour au dashboard</a>
        <a href="/bibliotheque" class="btn btn-secondary">Ma bibliotheque</a>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>