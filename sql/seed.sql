
-- 1. ROLE

INSERT INTO role (nom) VALUES
('UTILISATEUR'),
('GESTIONNAIRE'),
('ADMINISTRATEUR');

-- 2. UTILISATEUR

INSERT INTO utilisateur
(nom, prenom, email, mot_de_passe, telephone, adresse, id_role) VALUES
('Rakoto', 'Jean', 'jean@gmail.com', '$2y$10$xECz2cj0heqxZeEBUYGlQOSVre/3OhH1B2SMJhMf66x4W3JBctj8e', '0341234567', 'Antananarivo', 1),
('Rabe', 'Marie', 'marie@gmail.com', '$2y$10$xECz2cj0heqxZeEBUYGlQOSVre/3OhH1B2SMJhMf66x4W3JBctj8e', '0321234567', 'Toamasina', 1),
('Andria', 'Paul', 'paul@gmail.com', '$2y$10$xECz2cj0heqxZeEBUYGlQOSVre/3OhH1B2SMJhMf66x4W3JBctj8e', '0331234567', 'Antsirabe', 1),
('Randria', 'Honore', 'gestionnaire@gmail.com', '$2y$10$Lha5rJWJtMLUFp8ziQoY/ux5leU6N614B8xQLq/IQoVs8kQ7aVIPO', '0347654321', 'Antananarivo', 2),
('Rasoa', 'Sarah', 'admin@gmail.com', '$2y$10$oDw6BBQI8qzfyKiY0jbB2u8kXQlRi8fx3xWXsXmBWaE6Ch8kBGUpC', '0327654321', 'Antananarivo', 3);

-- 3. CATEGORIE

INSERT INTO categorie (nom, description) VALUES
('Ordinateurs', 'Ordinateurs portables et ordinateurs de bureau'),
('Processeurs', 'Processeurs Intel et AMD'),
('Cartes graphiques', 'Cartes graphiques NVIDIA et AMD'),
('Memoires RAM', 'Memoires vives DDR4 et DDR5'),
('Stockage', 'Disques durs HDD et SSD'),
('Peripheriques', 'Claviers, souris, ecrans et imprimantes'),
('Reseaux', 'Routeurs, switchs et cartes reseau'),
('Accessoires', 'Cables, chargeurs et supports');

-- 4. PRODUIT

INSERT INTO produit
(nom, description, marque, prix, stock, image, id_categorie) VALUES
('ASUS VivoBook 15', 'Ordinateur portable Intel Core i5, 8 Go RAM, SSD 512 Go', 'ASUS', 2800000, 10, 'vivobook.jpg', 1),
('HP Pavilion 15', 'Ordinateur portable Intel Core i7, 16 Go RAM, SSD 512 Go', 'HP', 3500000, 5, 'pavilion.jpg', 1),
('Intel Core i5 12400F', 'Processeur 6 coeurs, socket LGA1700', 'Intel', 850000, 15, 'i5-12400f.jpg', 2),
('AMD Ryzen 5 5600X', 'Processeur 6 coeurs, socket AM4', 'AMD', 750000, 12, 'ryzen5600x.jpg', 2),
('NVIDIA RTX 4060', 'Carte graphique 8 Go GDDR6', 'NVIDIA', 2200000, 8, 'rtx4060.jpg', 3),
('AMD Radeon RX 7600', 'Carte graphique 8 Go GDDR6', 'AMD', 1800000, 6, 'rx7600.jpg', 3),
('Corsair Vengeance 16GB', 'Memoire RAM DDR4 3200 MHz', 'Corsair', 250000, 20, 'corsair16gb.jpg', 4),
('Kingston Fury 32GB', 'Memoire RAM DDR5 5600 MHz', 'Kingston', 480000, 10, 'kingston32gb.jpg', 4),
('Samsung 980 PRO 1TB', 'SSD NVMe PCIe 4.0', 'Samsung', 650000, 15, 'samsung980pro.jpg', 5),
('Seagate Barracuda 2TB', 'Disque dur HDD SATA 7200 RPM', 'Seagate', 420000, 10, 'barracuda2tb.jpg', 5),
('Logitech G502', 'Souris gaming filaire', 'Logitech', 180000, 12, 'g502.jpg', 6),
('Redragon K552', 'Clavier mecanique gaming', 'Redragon', 220000, 10, 'k552.jpg', 6),
('TP-Link Archer C6', 'Routeur Wi-Fi double bande', 'TP-Link', 250000, 8, 'archerc6.jpg', 7),
('Cable HDMI 2m', 'Cable HDMI haute definition', 'Generic', 25000, 30, 'hdmi.jpg', 8);

-- 5. PANIER

INSERT INTO panier (id_utilisateur, statut) VALUES
(1, 'EN_COURS'),
(2, 'EN_COURS'),
(3, 'VALIDE'),
(1, 'ANNULE');

-- 6. PANIER_DETAIL

INSERT INTO panier_detail (quantite, id_panier, id_produit) VALUES
(1, 1, 1),
(2, 1, 11),
(1, 1, 14),
(1, 2, 5),
(2, 2, 7),
(1, 3, 2),
(1, 3, 9),
(1, 4, 12);

-- 7. AUDIT_LOG

INSERT INTO audit_log (action, description, id_utilisateur) VALUES
('CONNEXION', 'Connexion de Jean Rakoto', 1),
('AJOUT_PANIER', 'Ajout du ASUS VivoBook 15 au panier', 1),
('AJOUT_PANIER', 'Ajout de la souris Logitech G502 au panier', 1),
('CONNEXION', 'Connexion de Marie Rabe', 2),
('AJOUT_PANIER', 'Ajout de la NVIDIA RTX 4060 au panier', 2),
('MODIFICATION_PRODUIT', 'Modification des informations dun produit', 4),
('CREATION_UTILISATEUR', 'Creation dun nouveau compte', 5);
