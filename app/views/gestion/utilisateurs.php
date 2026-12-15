<?php
$titre = 'Utilisateurs';
$active = 'gestion-utilisateurs';
include __DIR__ . '/../layout/header.php';
?>
<div class="page-head"><div><h1>Utilisateurs</h1><p class="muted">Liste en lecture seule. Les adresses e-mail ne sont pas affichées.</p></div></div>
<?php include __DIR__ . '/../layout/_flash.php'; ?>
<?php if (!$utilisateurs): ?>
    <div class="empty"><h3>Aucun utilisateur</h3></div>
<?php else: ?>
<div class="card card-flush"><div class="table-wrap"><table class="table">
<thead><tr><th>Nom</th><th>Rôle</th><th>Statut</th><th>Films</th></tr></thead><tbody>
<?php foreach ($utilisateurs as $u): ?>
<tr><td><?= e(trim($u['prenom'] . ' ' . $u['nom'])) ?></td><td><?= e($u['role']) ?></td><td><?= (int)$u['actif'] === 1 ? 'Actif' : 'Désactivé' ?></td><td><?= (int)$u['nombre_films'] ?></td></tr>
<?php endforeach; ?>
</tbody></table></div></div>
<?php endif; ?>
<?php include __DIR__ . '/../layout/footer.php'; ?>
