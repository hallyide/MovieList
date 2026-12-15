<?php

declare(strict_types=1);

/*
 * Crée (ou réinitialise) les comptes de test de MovieList.
 *
 * Usage :  php scripts/seed_comptes.php
 *
 * Comptes créés / mots de passe réinitialisés :
 *   admin@movielist.com        / Admin1234    -> ADMIN
 *   gestionnaire@movielist.com / Gesti1234    -> GESTIONNAIRE
 *   utilisateur@movielist.com  / User1234     -> UTILISATEUR
 *
 * Le rôle VISITEUR n'a pas de compte : c'est un visiteur non connecté.
 */

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$config = require $root . '/app/config/config.php';
$database = $config['database'] ?? null;

if ($database === null || empty($database['file_path'])) {
    fwrite(STDERR, "Configuration SQLite introuvable : vérifiez app/config/config.php\n");
    exit(1);
}

try {
    $databasePath = $database['file_path'];
    $directory = dirname($databasePath);
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new RuntimeException('Impossible de créer le dossier SQLite.');
    }
    $pdo = new PDO('sqlite:' . $databasePath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec(file_get_contents($root . '/base.sql'));
} catch (PDOException $e) {
    fwrite(STDERR, "Connexion SQLite impossible : " . $e->getMessage() . "\n");
    exit(1);
}

$comptes = [
    ['nom' => 'Admin',      'prenom' => 'Admin',      'email' => 'admin@movielist.com',        'mot_de_passe' => 'Admin1234', 'role' => 'ADMIN'],
    ['nom' => 'Gestion',    'prenom' => 'Gestionnaire', 'email' => 'gestionnaire@movielist.com', 'mot_de_passe' => 'Gesti1234', 'role' => 'GESTIONNAIRE'],
    ['nom' => 'Utilisateur','prenom' => 'Test',       'email' => 'utilisateur@movielist.com',  'mot_de_passe' => 'User1234',  'role' => 'UTILISATEUR'],
];

$select = $pdo->prepare('SELECT id FROM UTILISATEUR WHERE email = :email');
$insert = $pdo->prepare(
    'INSERT INTO UTILISATEUR (nom, prenom, email, mot_de_passe, role, actif)
     VALUES (:nom, :prenom, :email, :mot_de_passe, :role, 1)'
);
$update = $pdo->prepare(
    'UPDATE UTILISATEUR
     SET nom = :nom, prenom = :prenom, mot_de_passe = :mot_de_passe, role = :role, actif = 1
     WHERE id = :id'
);

foreach ($comptes as $compte) {
    $hash = password_hash($compte['mot_de_passe'], PASSWORD_DEFAULT);
    $params = [
        ':nom'        => $compte['nom'],
        ':prenom'     => $compte['prenom'],
        ':email'      => $compte['email'],
        ':mot_de_passe' => $hash,
        ':role'       => $compte['role'],
    ];

    $select->execute([':email' => $compte['email']]);
    $id = $select->fetchColumn();

    if ($id) {
        unset($params[':email']);
        $params[':id'] = (int)$id;
        $update->execute($params);
        $action = 'mis à jour';
    } else {
        $insert->execute($params);
        $action = 'créé';
    }

    printf(
        "[%s] %-28s %-13s mot de passe : %s\n",
        $action,
        $compte['email'],
        $compte['role'],
        $compte['mot_de_passe']
    );
}

echo "\nTerminé. Connectez-vous sur /login avec l'un de ces comptes.\n";
