-- Utilisateur, Role, Categorie, Produit, Panier, PanierDetail. Une entité AuditLog (journal des
-- actions) est possible en niveau avancé.

-- Rôles
-- • Visiteur : personne non connectée.
-- • Utilisateur : personne connectée, voir les produits et ajouter dans panier.
-- • Gestionnaire : responsable de l'activité et la gestion.
-- • Administrateur : responsable des comptes et des droits.

-- SMART Tech 
-- Vente de materiel informatique

PRAGMA foreign_keys = ON;

-- 1. ROLE

CREATE TABLE role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

-- 2. UTILISATEUR

CREATE TABLE utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    telephone TEXT,
    adresse TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    statut INTEGER DEFAULT 1,
    id_role INTEGER NOT NULL,
    FOREIGN KEY (id_role) REFERENCES role(id)
);

-- 3. CATEGORIE

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE,
    description TEXT
);

-- 4. PRODUIT

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    description TEXT,
    marque TEXT,
    prix NUMERIC NOT NULL,
    stock INTEGER NOT NULL DEFAULT 0,
    image TEXT,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_categorie INTEGER NOT NULL,
    FOREIGN KEY (id_categorie) REFERENCES categorie(id)
);

-- 5. PANIER

CREATE TABLE panier (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    statut TEXT DEFAULT 'EN_COURS'
        CHECK (statut IN ('EN_COURS', 'VALIDE', 'ANNULE')),
    id_utilisateur INTEGER NOT NULL,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id)
);

-- 6. PANIER_DETAIL

CREATE TABLE panier_detail (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    quantite INTEGER NOT NULL,
    id_panier INTEGER NOT NULL,
    id_produit INTEGER NOT NULL,
    FOREIGN KEY (id_panier) REFERENCES panier(id),
    FOREIGN KEY (id_produit) REFERENCES produit(id)
);

-- 7. AUDIT_LOG

CREATE TABLE audit_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    action TEXT NOT NULL,
    description TEXT,
    date_action DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_utilisateur INTEGER,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id)
);
