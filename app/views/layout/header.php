<?php
include __DIR__ . '/_fonctions.php';

use app\helpers\SessionHelper;
use app\helpers\RoleHelper;

SessionHelper::init();

$titre  = $titre  ?? 'MovieList';
$active = $active ?? '';

// Donnees utilisateur depuis la session
$user = SessionHelper::getUser();
$role      = $user['role']     ?? 'VISITEUR';
$user_nom  = trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) ?: 'Utilisateur';
$user_init = strtoupper(substr($user['prenom'] ?? 'U', 0, 1) . substr($user['nom'] ?? 'U', 0, 1));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · MovieList</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="app">

    <aside class="sidebar" id="sidebar">
        <a href="/dashboard" class="brand">
            <span class="brand-logo">🎬</span>
            <span class="brand-name">Movie<strong>List</strong></span>
        </a>

        <nav class="nav">
            <a href="/dashboard"    class="nav-link <?= $active === 'dashboard'    ? 'active' : '' ?>"><span>📊</span> Dashboard</a>
            <a href="/bibliotheque" class="nav-link <?= $active === 'bibliotheque' ? 'active' : '' ?>"><span>🎞️</span> Ma bibliotheque</a>
            <a href="/boutique" class="nav-link <?= $active === 'boutique' ? 'active' : '' ?>"><span>🛒</span> Boutique</a>
            <a href="/categories"   class="nav-link <?= $active === 'categories'   ? 'active' : '' ?>"><span>🏷️</span> Categories</a>
            <a href="/corbeille"    class="nav-link <?= $active === 'corbeille'    ? 'active' : '' ?>"><span>🗑️</span> Corbeille</a>

            <div class="nav-section">Compte</div>
            <a href="/profil"      class="nav-link <?= $active === 'profil'     ? 'active' : '' ?>"><span>👤</span> Profil</a>
            <a href="/parametres"  class="nav-link <?= $active === 'parametres' ? 'active' : '' ?>"><span>⚙️</span> Parametres</a>

            <?php if (RoleHelper::atLeast(RoleHelper::GESTIONNAIRE)): ?>
                <div class="nav-section">Gestion</div>
                <a href="/gestion/suggestions" class="nav-link <?= $active === 'suggestions' ? 'active' : '' ?>"><span>💡</span> Suggestions</a>
                <a href="/gestion/statistiques" class="nav-link <?= $active === 'statistiques' ? 'active' : '' ?>"><span>📈</span> Statistiques</a>
                <a href="/gestion/utilisateurs" class="nav-link <?= $active === 'gestion-utilisateurs' ? 'active' : '' ?>"><span>👥</span> Utilisateurs</a>
                <a href="/gestion/commandes" class="nav-link <?= $active === 'gestion-commandes' ? 'active' : '' ?>"><span>🧾</span> Commandes</a>
            <?php endif; ?>
            <?php if ($role === 'ADMIN'): ?>
                <div class="nav-section">Administration</div>
                <a href="/admin/utilisateurs" class="nav-link <?= $active === 'admin' ? 'active' : '' ?>"><span>🛡️</span> Utilisateurs</a>
                <a href="/admin/journal" class="nav-link <?= $active === 'journal' ? 'active' : '' ?>"><span>📜</span> Journal</a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <div class="user-box">
                <div class="avatar"><?= e($user_init) ?></div>
                <div class="user-info">
                    <div class="user-name"><?= e($user_nom) ?></div>
                    <div class="user-role"><?= e($role) ?></div>
                </div>
            </div>
            <form method="post" action="/deconnexion">
                <?= \app\helpers\CsrfHelper::field() ?>
                <button type="submit" class="btn btn-secondary btn-block">Deconnexion</button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="btn btn-ghost menu-toggle" type="button" data-toggle-menu aria-label="Menu">☰</button>
            <span class="topbar-title">Movie<strong>List</strong></span>
        </header>

        <main class="content">
