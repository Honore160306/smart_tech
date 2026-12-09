-- Entités à prévoir : Role, User, Customer, Category, Product, Order, OrderLine. Une entité AuditLog (journal des
-- actions) est possible en niveau avancé.
-- Un client passe plusieurs commandes ; une commande contient plusieurs lignes ; chaque ligne concerne un
-- produit.

-- Rôles
-- • Visiteur : personne non connectée.
-- • Utilisateur : employé qui saisit les commandes.
-- • Gestionnaire : responsable de l'activité.
-- • Administrateur : responsable des comptes et des droits

-- SMART Tech 
-- Vente de materiel informatique

PRAGMA foreign_keys = ON;

-- 1. ROLE

CREATE TABLE role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

-- 2. USER
-- utilisateurs gestionnaires et administrateurs

CREATE TABLE user (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    telephone TEXT,
    adresse TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_role INTEGER NOT NULL,
    FOREIGN KEY (id_role) REFERENCES role(id)
);

-- 3. CUSTOMER
-- Clients de la boutique

CREATE TABLE customer (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT,
    email TEXT,
    telephone TEXT,
    adresse TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    deleted_at DATETIME DEFAULT NULL
);

-- 4. CATEGORY

CREATE TABLE category (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE,
    deleted_at DATETIME DEFAULT NULL
);

-- 5. PRODUCT

CREATE TABLE product (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    description TEXT,
    marque TEXT,
    prix NUMERIC NOT NULL CHECK (prix > 0),
    stock INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    image TEXT,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_category INTEGER NOT NULL,
    deleted_at DATETIME DEFAULT NULL,
    FOREIGN KEY (id_category) REFERENCES category(id)
);

-- 6. ORDERS
-- Commandes des clients

CREATE TABLE orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    statut TEXT DEFAULT 'EN_ATTENTE'
        CHECK (statut IN (
            'EN_ATTENTE',
            'VALIDEE',
            'ANNULEE',
            'LIVREE'
        )),
    total NUMERIC NOT NULL DEFAULT 0 CHECK (total >= 0),
    id_customer INTEGER NOT NULL,
    id_user INTEGER NOT NULL,
    deleted_at DATETIME DEFAULT NULL,
    FOREIGN KEY (id_customer) REFERENCES customer(id),
    FOREIGN KEY (id_user) REFERENCES user(id)
);

-- 7. ORDER_LINE
-- Details des commandes

CREATE TABLE order_line (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    quantite INTEGER NOT NULL CHECK (quantite > 0),
    unit_price NUMERIC NOT NULL DEFAULT 0 CHECK (unit_price >= 0),
    id_order INTEGER NOT NULL,
    id_product INTEGER NOT NULL,
    FOREIGN KEY (id_order) REFERENCES orders(id),
    FOREIGN KEY (id_product) REFERENCES product(id)
);

-- 8. AUDIT_LOG
-- Journal des actions

CREATE TABLE audit_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    action TEXT NOT NULL,
    description TEXT,
    date_action DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_user INTEGER,
    FOREIGN KEY (id_user) REFERENCES user(id)
);

-- INDEX
-- Amelioration des recherches

CREATE INDEX idx_user_role ON user(id_role);
CREATE INDEX idx_product_category ON product(id_category);
CREATE INDEX idx_orders_customer ON orders(id_customer);
CREATE INDEX idx_orders_user ON orders(id_user);
CREATE INDEX idx_order_line_order ON order_line(id_order);
CREATE INDEX idx_order_line_product ON order_line(id_product);
CREATE INDEX idx_audit_user ON audit_log(id_user);
CREATE INDEX idx_customer_deleted ON customer(deleted_at);
CREATE INDEX idx_category_deleted ON category(deleted_at);
CREATE INDEX idx_product_deleted ON product(deleted_at);
CREATE INDEX idx_orders_deleted ON orders(deleted_at);
