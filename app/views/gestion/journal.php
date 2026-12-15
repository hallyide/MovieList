<?php
$titre = 'Journal des actions';
$active = 'journal';
include __DIR__ . '/../layout/header.php';
?>
<div class="page-head"><div><h1>Journal des actions</h1><p class="muted">Historique des actions sensibles (<?= (int)$total ?>).</p></div></div>
<?php include __DIR__ . '/../layout/_flash.php'; ?>
<?php if (!$entries): ?>
    <div class="empty"><h3>Le journal est vide</h3></div>
<?php else: ?>
<div class="card card-flush"><div class="table-wrap"><table class="table">
<thead><tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Détails</th></tr></thead><tbody>
<?php foreach ($entries as $entry): ?>
<tr><td><?= e($entry['date_creation']) ?></td><td><?= e(trim(($entry['prenom'] ?? '') . ' ' . ($entry['nom'] ?? '')) ?: 'Compte supprimé') ?></td><td><?= e($entry['action']) ?></td><td><?= e($entry['details'] ?? '') ?></td></tr>
<?php endforeach; ?>
</tbody></table></div></div>
<?php endif; ?>
<?php if ($pages > 1): ?><nav class="pagination" aria-label="Pagination du journal">
<?php for ($p = 1; $p <= $pages; $p++): ?><a class="btn <?= $p === $page ? 'btn-primary' : 'btn-secondary' ?>" href="/admin/journal?page=<?= $p ?>"><?= $p ?></a><?php endfor; ?>
</nav><?php endif; ?>
<?php include __DIR__ . '/../layout/footer.php'; ?>
