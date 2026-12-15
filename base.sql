PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS UTILISATEUR (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'UTILISATEUR' CHECK (role IN ('ADMIN', 'GESTIONNAIRE', 'UTILISATEUR')),
    actif INTEGER NOT NULL DEFAULT 1 CHECK (actif IN (0, 1)),
    date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS PARAMETRE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    langue TEXT NOT NULL DEFAULT 'fr',
    notifications INTEGER NOT NULL DEFAULT 1 CHECK (notifications IN (0, 1)),
    id_utilisateur INTEGER NOT NULL UNIQUE REFERENCES UTILISATEUR(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS CATEGORIE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE,
    date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS FILM (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL,
    description TEXT,
    image TEXT,
    annee INTEGER CHECK (annee IS NULL OR (annee >= 1888 AND annee <= 2100)),
    type TEXT NOT NULL DEFAULT 'FILM' CHECK (type IN ('FILM', 'SERIE')),
    statut TEXT NOT NULL DEFAULT 'A_REGARDER' CHECK (statut IN ('A_REGARDER', 'EN_COURS', 'TERMINE')),
    note REAL CHECK (note IS NULL OR (note >= 0 AND note <= 10)),
    prix INTEGER NOT NULL DEFAULT 0 CHECK (prix >= 0),
    est_supprime INTEGER NOT NULL DEFAULT 0 CHECK (est_supprime IN (0, 1)),
    date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_modification TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_suppression TEXT,
    id_utilisateur INTEGER NOT NULL REFERENCES UTILISATEUR(id) ON DELETE CASCADE,
    id_categorie INTEGER REFERENCES CATEGORIE(id) ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_film_utilisateur ON FILM(id_utilisateur);
CREATE INDEX IF NOT EXISTS idx_film_categorie ON FILM(id_categorie);
CREATE INDEX IF NOT EXISTS idx_film_statut ON FILM(statut);
CREATE INDEX IF NOT EXISTS idx_film_disponible ON FILM(est_supprime, prix);

CREATE TABLE IF NOT EXISTS PASSWORD_RESET (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE REFERENCES UTILISATEUR(email) ON DELETE CASCADE,
    token TEXT NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS SUGGESTION_CATEGORIE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    statut TEXT NOT NULL DEFAULT 'EN_ATTENTE' CHECK (statut IN ('EN_ATTENTE', 'ACCEPTEE', 'REFUSEE')),
    motif_refus TEXT,
    date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_traitement TEXT,
    id_utilisateur INTEGER NOT NULL REFERENCES UTILISATEUR(id) ON DELETE CASCADE,
    id_traitant INTEGER REFERENCES UTILISATEUR(id) ON DELETE SET NULL
);
CREATE INDEX IF NOT EXISTS idx_sugg_statut ON SUGGESTION_CATEGORIE(statut);

CREATE TABLE IF NOT EXISTS JOURNAL (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    action TEXT NOT NULL,
    details TEXT,
    date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_utilisateur INTEGER REFERENCES UTILISATEUR(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS image (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    desce TEXT,
    path TEXT
);

-- Client stores the purchaser's email; amounts are integer Ariary values.
CREATE TABLE IF NOT EXISTS commandes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client TEXT NOT NULL,
    montant INTEGER NOT NULL CHECK (montant >= 0),
    statut TEXT NOT NULL DEFAULT 'en_attente',
    date_cmd TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS commande_films (
    id_commande INTEGER NOT NULL REFERENCES commandes(id) ON DELETE CASCADE,
    id_film INTEGER NOT NULL REFERENCES FILM(id) ON DELETE RESTRICT,
    prix INTEGER NOT NULL CHECK (prix >= 0),
    PRIMARY KEY (id_commande, id_film)
);

CREATE TABLE IF NOT EXISTS achats (
    id_utilisateur INTEGER NOT NULL REFERENCES UTILISATEUR(id) ON DELETE CASCADE,
    id_film INTEGER NOT NULL REFERENCES FILM(id) ON DELETE RESTRICT,
    id_commande INTEGER NOT NULL REFERENCES commandes(id) ON DELETE CASCADE,
    PRIMARY KEY (id_utilisateur, id_film)
);
CREATE INDEX IF NOT EXISTS idx_achats_commande ON achats(id_commande);

INSERT OR IGNORE INTO CATEGORIE (nom) VALUES
    ('Action'), ('Aventure'), ('Animation'), ('Comedie'), ('Drame'),
    ('Fantastique'), ('Horreur'), ('Romance'), ('Science-fiction'),
    ('Thriller'), ('Documentaire'), ('Policier');
