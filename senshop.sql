CREATE DATABASE IF NOT EXISTS senshop;
USE senshop;

CREATE TABLE produits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  description TEXT,
  prix DECIMAL(10,2) NOT NULL,
  categorie ENUM('vetements','bijoux','parfums') NOT NULL,
  image VARCHAR(200),
  stock INT DEFAULT 0,
  date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE commandes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  client_nom VARCHAR(100),
  client_telephone VARCHAR(20),
  client_adresse TEXT,
  produit_id INT,
  quantite INT DEFAULT 1,
  total DECIMAL(10,2),
  statut ENUM('en_attente','confirmee','livree') DEFAULT 'en_attente',
  date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (produit_id) REFERENCES produits(id)
);

INSERT INTO produits (nom, description, prix, categorie, stock) VALUES
('Robe Wax Africaine', 'Belle robe en tissu wax coloré, idéale pour les sorties', 15000, 'vetements', 10),
('Ensemble Tenue Casual', 'Ensemble moderne et confortable pour tous les jours', 12000, 'vetements', 8),
('Bracelet Doré Fantaisie', 'Bracelet élégant doré, parfait pour toutes occasions', 3500, 'bijoux', 20),
('Collier Perles Colorées', 'Collier tendance avec perles multicolores', 4500, 'bijoux', 15),
('Parfum Floral Femme 50ml', 'Senteur florale légère et envoûtante', 8000, 'parfums', 12),
('Coffret Parfum Luxury', 'Coffret cadeau 2 parfums + bracelet', 18000, 'parfums', 5);
