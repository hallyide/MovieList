-- ```sql
-- -- =========================================================
-- -- MOVIELIST - CREATION COMPLETE DE LA BASE DE DONNEES
-- -- SGBD : MySQL
-- -- Encodage : UTF8MB4
-- -- =========================================================

-- CREATE DATABASE IF NOT EXISTS movielist
-- CHARACTER SET utf8mb4
-- COLLATE utf8mb4_unicode_ci;

-- USE movielist;

-- -- =========================================================
-- -- 1. TABLE UTILISATEUR
-- -- =========================================================

-- CREATE TABLE IF NOT EXISTS UTILISATEUR (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     nom VARCHAR(100) NOT NULL,
--     prenom VARCHAR(100) NOT NULL,
--     email VARCHAR(150) NOT NULL UNIQUE,
--     mot_de_passe VARCHAR(255) NOT NULL,

--     role ENUM('ADMIN', 'UTILISATEUR')
--         NOT NULL DEFAULT 'UTILISATEUR',

--     actif BOOLEAN NOT NULL DEFAULT TRUE,

--     date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
-- ) ENGINE=InnoDB;

-- -- =========================================================
-- -- 2. TABLE PARAMETRE
-- -- Un utilisateur possede un seul ensemble de parametres.
-- -- =========================================================

-- CREATE TABLE IF NOT EXISTS PARAMETRE (
--     id INT AUTO_INCREMENT PRIMARY KEY,

--     langue VARCHAR(10) NOT NULL DEFAULT 'fr',

--     notifications BOOLEAN NOT NULL DEFAULT TRUE,

--     id_utilisateur INT NOT NULL UNIQUE,

--     CONSTRAINT fk_parametre_utilisateur
--         FOREIGN KEY (id_utilisateur)
--         REFERENCES UTILISATEUR(id)
--         ON DELETE CASCADE
-- ) ENGINE=InnoDB;

-- -- =========================================================
-- -- 3. TABLE CATEGORIE
-- -- Les categories sont communes à tous les utilisateurs.
-- -- =========================================================

-- CREATE TABLE IF NOT EXISTS CATEGORIE (
--     id INT AUTO_INCREMENT PRIMARY KEY,

--     nom VARCHAR(100) NOT NULL UNIQUE,

--     date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
-- ) ENGINE=InnoDB;

-- -- =========================================================
-- -- 4. TABLE FILM
-- -- FILM contient les films et les series des utilisateurs.
-- -- =========================================================

-- CREATE TABLE IF NOT EXISTS FILM (
--     id INT AUTO_INCREMENT PRIMARY KEY,

--     titre VARCHAR(200) NOT NULL,

--     description TEXT,

--     image VARCHAR(500),

--     annee INT,

--     type ENUM('FILM', 'SERIE')
--         NOT NULL DEFAULT 'FILM',

--     statut ENUM('A_REGARDER', 'EN_COURS', 'TERMINE')
--         NOT NULL DEFAULT 'A_REGARDER',

--     note DECIMAL(3,1) DEFAULT NULL,

--     est_supprime BOOLEAN NOT NULL DEFAULT FALSE,

--     date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

--     date_modification DATETIME
--         DEFAULT CURRENT_TIMESTAMP
--         ON UPDATE CURRENT_TIMESTAMP,

--     date_suppression DATETIME DEFAULT NULL,

--     id_utilisateur INT NOT NULL,

--     id_categorie INT DEFAULT NULL,

--     CONSTRAINT fk_film_utilisateur
--         FOREIGN KEY (id_utilisateur)
--         REFERENCES UTILISATEUR(id)
--         ON DELETE CASCADE,

--     CONSTRAINT fk_film_categorie
--         FOREIGN KEY (id_categorie)
--         REFERENCES CATEGORIE(id)
--         ON DELETE SET NULL,

--     CONSTRAINT chk_film_note
--         CHECK (note IS NULL OR (note >= 0 AND note <= 10)),

--     CONSTRAINT chk_film_annee
--         CHECK (annee IS NULL OR (annee >= 1888 AND annee <= 2100))
-- ) ENGINE=InnoDB;

-- -- =========================================================
-- -- 5. INDEX POUR AMELIORER LES RECHERCHES
-- -- =========================================================

-- CREATE INDEX idx_film_utilisateur
-- ON FILM(id_utilisateur);

-- CREATE INDEX idx_film_categorie
-- ON FILM(id_categorie);

-- CREATE INDEX idx_film_statut
-- ON FILM(statut);

-- CREATE INDEX idx_film_type
-- ON FILM(type);

-- CREATE INDEX idx_film_supprime
-- ON FILM(est_supprime);

-- -- =========================================================
-- -- 6. CATEGORIES PAR DEFAUT
-- -- =========================================================

-- INSERT IGNORE INTO CATEGORIE (nom) VALUES
-- ('Action'),
-- ('Aventure'),
-- ('Animation'),
-- ('Comedie'),
-- ('Drame'),
-- ('Fantastique'),
-- ('Horreur'),
-- ('Romance'),
-- ('Science-fiction'),
-- ('Thriller'),
-- ('Documentaire'),
-- ('Policier');

-- -- =========================================================
-- -- 6. TABLE PASSWORD_RESET (jetons de reinitialisation)
-- -- =========================================================

-- CREATE TABLE IF NOT EXISTS PASSWORD_RESET (
--     id INT AUTO_INCREMENT PRIMARY KEY,

--     email VARCHAR(150) NOT NULL,

--     token VARCHAR(64) NOT NULL UNIQUE,

--     expires_at DATETIME NOT NULL,

--     date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

--     CONSTRAINT fk_password_reset_utilisateur
--         FOREIGN KEY (email)
--         REFERENCES UTILISATEUR(email)
--         ON DELETE CASCADE
-- ) ENGINE=InnoDB;

-- CREATE INDEX idx_password_reset_token ON PASSWORD_RESET(token);

-- -- =========================================================
-- -- 7. COMPTE ADMINISTRATEUR INITIAL
-- -- IMPORTANT :
-- -- Remplacer HASH_DU_MOT_DE_PASSE par un vrai hash PHP.
-- -- Ne jamais enregistrer un mot de passe en clair.
-- -- =========================================================

-- INSERT IGNORE INTO UTILISATEUR (
--     nom,
--     prenom,
--     email,
--     mot_de_passe,
--     role
-- ) VALUES (
--     'Admin',
--     'Admin',
--     'admin@movielist.com',
--     'HASH_DU_MOT_DE_PASSE',
--     'ADMIN'
-- );

-- Ajout du rôle GESTIONNAIRE
ALTER TABLE UTILISATEUR
MODIFY role ENUM('ADMIN', 'GESTIONNAIRE', 'UTILISATEUR')
NOT NULL DEFAULT 'UTILISATEUR';

-- Suggestions de catégories (Utilisateur -> Gestionnaire)
CREATE TABLE IF NOT EXISTS SUGGESTION_CATEGORIE (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    statut ENUM('EN_ATTENTE', 'ACCEPTEE', 'REFUSEE') NOT NULL DEFAULT 'EN_ATTENTE',
    motif_refus VARCHAR(255) DEFAULT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_traitement DATETIME DEFAULT NULL,
    id_utilisateur INT NOT NULL,
    id_traitant INT DEFAULT NULL,
    CONSTRAINT fk_sugg_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES UTILISATEUR(id) ON DELETE CASCADE,
    CONSTRAINT fk_sugg_traitant FOREIGN KEY (id_traitant)
        REFERENCES UTILISATEUR(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Journal des actions sensibles (consulté par l'ADMIN)
CREATE TABLE IF NOT EXISTS JOURNAL (
    id INT AUTO_INCREMENT PRIMARY KEY,
    action VARCHAR(100) NOT NULL,
    details VARCHAR(255) DEFAULT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_utilisateur INT DEFAULT NULL,
    CONSTRAINT fk_journal_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES UTILISATEUR(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE INDEX idx_sugg_statut ON SUGGESTION_CATEGORIE(statut);

-- -- =========================================================
-- -- FIN DU SCRIPT
-- -- =========================================================
-- ```
