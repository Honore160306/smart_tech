
-- SMART Tech
-- Donnees

PRAGMA foreign_keys = ON;

-- 1. ROLE

INSERT INTO role (id, nom) VALUES
(1, 'UTILISATEUR'),
(2, 'GESTIONNAIRE'),
(3, 'ADMINISTRATEUR');

-- 2. USER
-- Employes, gestionnaires et administrateurs
-- Mots de passe de demo : Employe1234 / Gestion1234 / Admin1234

INSERT INTO user
(id, nom, prenom, email, mot_de_passe, telephone, adresse, id_role)
VALUES
(1, 'Randria', 'Honore', 'employe@gmail.com',
 '$2y$10$Mp4zc7Mxw8yzt0EOXFJVau.1XdcH6T/I8Gksy2xvyfn00iP5e3zJ6',
 '0341234567', 'Antananarivo', 1),

(2, 'Randria', 'Jean', 'gestionnaire@gmail.com',
 '$2y$10$AMzlYnhH6jnR7rgViaagwu2y0HlbF5vLBvPUDRtsPBbCU8r0XbQ7u',
 '0347654321', 'Antananarivo', 2),

(3, 'Rasoa', 'Sarah', 'admin@gmail.com',
 '$2y$10$DrgoWPka4qWFZld1WzN8U.3xoUFg6gAlCrhNhrToYq0MBvTG7/egi',
 '0327654321', 'Antananarivo', 3);

-- 3. CUSTOMER
-- Clients de la boutique

INSERT INTO customer
(id, nom, prenom, email, telephone, adresse)
VALUES
(1, 'Rakoto', 'Jean', 'jean@gmail.com',
 '0341111111', 'Antananarivo'),

(2, 'Rabe', 'Marie', 'marie@gmail.com',
 '0322222222', 'Toamasina'),

(3, 'Andria', 'Paul', 'paul@gmail.com',
 '0333333333', 'Antsirabe'),

(4, 'Razanakoto', 'Mickael', 'mickael@gmail.com',
 '0344444444', 'Fianarantsoa'),

(5, 'Rasoanaivo', 'Sophie', 'sophie@gmail.com',
 '0325555555', 'Mahajanga');

-- 4. CATEGORY

INSERT INTO category (id, nom) VALUES
(1, 'Ordinateurs'),
(2, 'Processeurs'),
(3, 'Cartes graphiques'),
(4, 'Memoires RAM'),
(5, 'Stockage'),
(6, 'Peripheriques'),
(7, 'Reseaux'),
(8, 'Accessoires');

-- 5. PRODUCT

INSERT INTO product
(id, nom, description, marque, prix, stock, image, id_category)
VALUES
(1, 'ASUS VivoBook 15',
 'Ordinateur portable Intel Core i5, 8 Go RAM, SSD 512 Go',
 'ASUS', 2800000, 10, 'vivobook.jpg', 1),

(2, 'HP Pavilion 15',
 'Ordinateur portable Intel Core i7, 16 Go RAM, SSD 512 Go',
 'HP', 3500000, 5, 'pavilion.jpg', 1),

(3, 'Intel Core i5 12400F',
 'Processeur 6 coeurs, socket LGA1700',
 'Intel', 850000, 15, 'i5-12400f.jpg', 2),

(4, 'AMD Ryzen 5 5600X',
 'Processeur 6 coeurs, socket AM4',
 'AMD', 750000, 12, 'ryzen5600x.jpg', 2),

(5, 'NVIDIA RTX 4060',
 'Carte graphique 8 Go GDDR6',
 'NVIDIA', 2200000, 8, 'rtx4060.jpg', 3),

(6, 'AMD Radeon RX 7600',
 'Carte graphique 8 Go GDDR6',
 'AMD', 1800000, 6, 'rx7600.jpg', 3),

(7, 'Corsair Vengeance 16GB',
 'Memoire RAM DDR4 3200 MHz',
 'Corsair', 250000, 20, 'corsair16gb.jpg', 4),

(8, 'Kingston Fury 32GB',
 'Memoire RAM DDR5 5600 MHz',
 'Kingston', 480000, 10, 'kingston32gb.jpg', 4),

(9, 'Samsung 980 PRO 1TB',
 'SSD NVMe PCIe 4.0',
 'Samsung', 650000, 15, 'samsung980pro.jpg', 5),

(10, 'Seagate Barracuda 2TB',
 'Disque dur HDD SATA 7200 RPM',
 'Seagate', 420000, 10, 'barracuda2tb.jpg', 5),

(11, 'Logitech G502',
 'Souris gaming filaire',
 'Logitech', 180000, 12, 'g502.jpg', 6),

(12, 'Redragon K552',
 'Clavier mecanique gaming',
 'Redragon', 220000, 10, 'k552.jpg', 6),

(13, 'TP-Link Archer C6',
 'Routeur Wi-Fi double bande',
 'TP-Link', 250000, 8, 'archerc6.jpg', 7),

(14, 'Cable HDMI 2m',
 'Cable HDMI haute definition',
 'Generic', 25000, 30, 'hdmi.jpg', 8);

-- 6. ORDERS
-- Commandes des clients saisies par les employes

INSERT INTO orders
(id, statut, total, id_customer, id_user)
VALUES
(1, 'LIVREE', 3185000, 1, 1),
(2, 'EN_ATTENTE', 2700000, 2, 1),
(3, 'VALIDEE', 4150000, 3, 2),
(4, 'ANNULEE', 220000, 4, 2),
(5, 'EN_ATTENTE', 1690000, 5, 1);

-- 7. ORDER_LINE
-- Details des commandes

INSERT INTO order_line
(quantite, unit_price, id_order, id_product)
VALUES
-- Commande 1 : Jean Rakoto
(1, 2800000, 1, 1),
(2, 180000, 1, 11),
(1, 25000, 1, 14),

-- Commande 2 : Marie Rabe
(1, 2200000, 2, 5),
(2, 250000, 2, 7),

-- Commande 3 : Paul Andria
(1, 3500000, 3, 2),
(1, 650000, 3, 9),

-- Commande 4 : Mickael Razanakoto
(1, 220000, 4, 12),

-- Commande 5 : Sophie Rasoanaivo
(1, 850000, 5, 3),
(2, 420000, 5, 10);

-- 8. AUDIT_LOG
-- Journal des actions

INSERT INTO audit_log
(action, description, id_user)
VALUES
('CONNEXION', 'Connexion de Honore Randria', 1),

('CREATION_COMMANDE', 'Creation de la commande numero 1 pour Jean Rakoto', 1),

('CREATION_COMMANDE', 'Creation de la commande numero 2 pour Marie Rabe', 1),

('CONNEXION', 'Connexion de Jean Randria', 2),

('VALIDATION_COMMANDE', 'Validation de la commande numero 3', 2),

('ANNULATION_COMMANDE', 'Annulation de la commande numero 4', 2),

('CONNEXION', 'Connexion de Sarah Rasoa', 3);
