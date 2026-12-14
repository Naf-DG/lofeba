-- crée la base LOFEBA, en UTF-8 pour accepter les accents
CREATE DATABASE IF NOT EXISTS lofeba CHARACTER SET utf8mb4;
-- indique qu'on travaille dans cette base
USE lofeba;

-- table des produits
CREATE TABLE produits (
    -- numéro unique, augmente tout seul
    id INT AUTO_INCREMENT PRIMARY KEY,
    -- nom du produit, obligatoire
    nom VARCHAR(100) NOT NULL,
    -- prix avec 2 chiffres après la virgule
    prix DECIMAL(10,2) NOT NULL,
    -- nom du fichier image (rangé dans le dossier images/)
    image VARCHAR(100)
);

-- table des commandes
CREATE TABLE commandes (
    -- numéro unique de la commande
    id INT AUTO_INCREMENT PRIMARY KEY,
    -- nom du client
    nom VARCHAR(100) NOT NULL,
    -- email du client
    email VARCHAR(100) NOT NULL,
    -- adresse de livraison
    adresse VARCHAR(255) NOT NULL,
    -- montant total de la commande (livraison comprise)
    total DECIMAL(10,2) NOT NULL,
    -- moyen de paiement choisi (Carte bancaire, PayPal, Paiement à la livraison)
    paiement VARCHAR(30),
    -- date remplie automatiquement
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ajoute 3 produits pour tester
INSERT INTO produits (nom, prix, image) VALUES
('T-shirt blanc', 15.99, 'tshirt.jpg'),
('Jean bleu', 39.90, 'jean.jpg'),
('Casquette noire', 12.50, 'casquette.jpg');
