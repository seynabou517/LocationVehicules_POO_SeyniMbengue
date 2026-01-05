-- Création de la base de données
CREATE DATABASE IF NOT EXISTS location_vehicules CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE location_vehicules;

-- Table des véhicules
CREATE TABLE vehicules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    marque VARCHAR(50) NOT NULL,
    modele VARCHAR(50) NOT NULL,
    type_vehicule VARCHAR(20) NOT NULL, -- voiture, moto, camion
    immatriculation VARCHAR(20) UNIQUE NOT NULL,
    couleur VARCHAR(30) NOT NULL,
    annee INT NOT NULL,
    prix_journalier DECIMAL(10,2) NOT NULL,
    disponible BOOLEAN DEFAULT TRUE,
    carburant VARCHAR(20),
    kilometrage INT,
    nombre_portes INT,
    puissance INT,
    options TEXT,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_marque (marque),
    INDEX idx_type (type_vehicule),
    INDEX idx_disponible (disponible)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des clients
CREATE TABLE clients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code_client VARCHAR(20) UNIQUE NOT NULL,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    adresse TEXT NOT NULL,
    type_client VARCHAR(20) DEFAULT 'particulier', -- particulier, professionnel
    permis_numero VARCHAR(20) NOT NULL,
    permis_date DATE NOT NULL,
    piece_type VARCHAR(30) NOT NULL, -- carte_identite, passeport, permis
    piece_numero VARCHAR(50) NOT NULL,
    entreprise VARCHAR(100),
    siret VARCHAR(14),
    notes TEXT,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nom (nom),
    INDEX idx_email (email),
    INDEX idx_type (type_client)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des locations
CREATE TABLE locations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code_location VARCHAR(20) UNIQUE NOT NULL,
    vehicule_id INT NOT NULL,
    client_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    date_retour DATE,
    prix_journalier DECIMAL(10,2) NOT NULL,
    jours_location INT NOT NULL,
    montant_total DECIMAL(10,2) NOT NULL,
    assurance DECIMAL(10,2) DEFAULT 0,
    options_supplementaires TEXT,
    statut VARCHAR(20) DEFAULT 'en_cours', -- en_cours, terminee, annulee
    notes TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vehicule_id) REFERENCES vehicules(id) ON DELETE RESTRICT,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE RESTRICT,
    INDEX idx_code (code_location),
    INDEX idx_statut (statut),
    INDEX idx_dates (date_debut, date_fin),
    INDEX idx_client (client_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des paiements
CREATE TABLE paiements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    location_id INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    type_paiement VARCHAR(20) NOT NULL, -- carte, especes, cheque, virement
    date_paiement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut VARCHAR(20) DEFAULT 'complet', -- complet, partiel, impaye
    notes TEXT,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE CASCADE,
    INDEX idx_location (location_id),
    INDEX idx_statut (statut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertion de données d'exemple

-- Véhicules
INSERT INTO vehicules (marque, modele, type_vehicule, immatriculation, couleur, annee, prix_journalier, disponible, carburant, kilometrage, nombre_portes) VALUES
('Toyota', 'RAV4', 'voiture', 'AB-123-CD', 'Blanc', 2024, 65.00, FALSE, 'Hybride', 5000, 5),
('Renault', 'Clio', 'voiture', 'EF-456-GH', 'Bleu', 2023, 35.00, TRUE, 'Essence', 15000, 5),
('Peugeot', '508', 'voiture', 'IJ-789-KL', 'Noir', 2024, 55.00, TRUE, 'Diesel', 8000, 4),
('BMW', 'X5', 'voiture', 'MN-012-PQ', 'Gris', 2023, 85.00, TRUE, 'Diesel', 12000, 5),
('Mercedes', 'Classe A', 'voiture', 'RS-345-TU', 'Rouge', 2024, 45.00, TRUE, 'Essence', 3000, 5);

-- Clients
INSERT INTO clients (code_client, nom, prenom, email, telephone, adresse, type_client, permis_numero, permis_date, piece_type, piece_numero) VALUES
('CLT-001', 'Aniston', 'John', 'john.aniston@email.com', '0120-4537', '123 Rue de Paris, 75001 Paris', 'particulier', '12AB3456789', '2018-05-15', 'carte_identite', '12AB34567'),
('CLT-002', 'Besson', 'Monica', 'monica.besson@email.com', '026-45579', '456 Avenue des Champs, 69000 Lyon', 'particulier', '23CD4567890', '2019-08-20', 'passeport', '23CD45678'),
('CLT-003', 'Dupont', 'Pierre', 'pierre.dupont@email.com', '1234-8873', '789 Boulevard Maritime, 13000 Marseille', 'professionnel', '34EF5678901', '2020-03-10', 'permis', '34EF56789'),
('CLT-004', 'Martin', 'Sophie', 'sophie.martin@email.com', '045-66789', '321 Rue du Commerce, 31000 Toulouse', 'particulier', '45GH6789012', '2021-11-05', 'carte_identite', '45GH67890');

-- Locations
INSERT INTO locations (code_location, vehicule_id, client_id, date_debut, date_fin, prix_journalier, jours_location, montant_total, assurance, statut) VALUES
('LOC-001', 1, 1, '2024-06-01', '2024-06-10', 65.00, 9, 585.00, 87.75, 'en_cours'),
('LOC-002', 2, 2, '2024-05-25', '2024-06-05', 35.00, 11, 385.00, 57.75, 'en_cours'),
('LOC-003', 3, 3, '2024-05-15', '2024-05-20', 55.00, 5, 275.00, 41.25, 'terminee'),
('LOC-004', 4, 1, '2024-04-10', '2024-04-15', 85.00, 5, 425.00, 63.75, 'terminee');

-- Paiements
INSERT INTO paiements (location_id, montant, type_paiement, statut) VALUES
(1, 300.00, 'carte', 'partiel'),
(2, 385.00, 'virement', 'complet'),
(3, 275.00, 'cheque', 'complet'),
(4, 425.00, 'carte', 'complet');

-- Vues utiles

-- Vue pour les statistiques
CREATE VIEW statistiques_dashboard AS
SELECT 
    (SELECT COUNT(*) FROM vehicules) as total_vehicules,
    (SELECT COUNT(*) FROM vehicules WHERE disponible = TRUE) as vehicules_disponibles,
    (SELECT COUNT(*) FROM clients) as total_clients,
    (SELECT COUNT(*) FROM locations WHERE statut = 'en_cours') as locations_en_cours,
    (SELECT SUM(montant_total) FROM locations WHERE statut = 'terminee' AND MONTH(date_creation) = MONTH(CURRENT_DATE())) as chiffre_affaires_mois;

-- Vue pour les locations en cours avec détails
CREATE VIEW locations_en_cours_details AS
SELECT 
    l.code_location,
    CONCAT(v.marque, ' ', v.modele) as vehicule,
    v.immatriculation,
    CONCAT(c.prenom, ' ', c.nom) as client,
    c.telephone,
    l.date_debut,
    l.date_fin,
    DATEDIFF(l.date_fin, CURRENT_DATE()) as jours_restants,
    l.montant_total,
    l.statut
FROM locations l
JOIN vehicules v ON l.vehicule_id = v.id
JOIN clients c ON l.client_id = c.id
WHERE l.statut = 'en_cours';

-- Procédures stockées

-- Procédure pour calculer le montant d'une location
DELIMITER //
CREATE PROCEDURE calculer_montant_location(
    IN p_vehicule_id INT,
    IN p_date_debut DATE,
    IN p_date_fin DATE,
    OUT p_prix_journalier DECIMAL(10,2),
    OUT p_jours INT,
    OUT p_montant DECIMAL(10,2),
    OUT p_assurance DECIMAL(10,2),
    OUT p_total DECIMAL(10,2)
)
BEGIN
    -- Récupérer le prix journalier du véhicule
    SELECT prix_journalier INTO p_prix_journalier 
    FROM vehicules WHERE id = p_vehicule_id;
    
    -- Calculer le nombre de jours
    SET p_jours = DATEDIFF(p_date_fin, p_date_debut);
    
    -- Calculer le montant de base
    SET p_montant = p_prix_journalier * p_jours;
    
    -- Calculer l'assurance (15% du montant)
    SET p_assurance = p_montant * 0.15;
    
    -- Calculer le total
    SET p_total = p_montant + p_assurance;
END //
DELIMITER ;

-- Trigger pour mettre à jour la disponibilité du véhicule après une location
DELIMITER //
CREATE TRIGGER after_location_insert
AFTER INSERT ON locations
FOR EACH ROW
BEGIN
    UPDATE vehicules 
    SET disponible = FALSE 
    WHERE id = NEW.vehicule_id;
END //
DELIMITER ;

-- Trigger pour remettre le véhicule disponible après retour
DELIMITER //
CREATE TRIGGER after_location_update
AFTER UPDATE ON locations
FOR EACH ROW
BEGIN
    IF NEW.statut = 'terminee' AND OLD.statut != 'terminee' THEN
        UPDATE vehicules 
        SET disponible = TRUE 
        WHERE id = NEW.vehicule_id;
    END IF;
END //
DELIMITER ;