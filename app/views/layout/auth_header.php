<?php
include __DIR__ . '/_fonctions.php';
$titre = $titre ?? 'MovieList';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · MovieList</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="auth-body">
<div class="auth-wrap">
    <div class="auth-hero">
        <a href="/" class="brand brand-lg">
            <span class="brand-logo">🎬</span>
            <span class="brand-name">Movie<strong>List</strong></span>
        </a>
        <h2>Ta bibliotheque de films et series, au meme endroit.</h2>
        <p>Ajoute, organise et suis ton etat de visionnage simplement.</p>
        <ul class="hero-list">
            <li>✔ Organise par categories</li>
            <li>✔ Suis ce que tu regardes</li>
            <li>✔ Consulte tes statistiques</li>
        </ul>
    </div>

    <div class="auth-panel">
        <div class="auth-card">