-- Créer la base de données
CREATE DATABASE IF NOT EXISTS techmada_conges;
USE techmada_conges;

-- Table départements
CREATE TABLE departements (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL
);

-- Table types_conge
CREATE TABLE types_conge (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE,
    jours_annuels INT(11) NOT NULL,
    deductible TINYINT(1) NOT NULL DEFAULT 1
);

-- Table employes
CREATE TABLE employes (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('employe', 'rh', 'admin') NOT NULL DEFAULT 'employe',
    departement_id INT(11) UNSIGNED NOT NULL,
    date_embauche DATE NOT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (departement_id) REFERENCES departements(id) ON DELETE CASCADE
);

-- Table soldes
CREATE TABLE soldes (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employe_id INT(11) UNSIGNED NOT NULL,
    type_conge_id INT(11) UNSIGNED NOT NULL,
    annee INT(4) NOT NULL,
    jours_attribues DECIMAL(5,1) NOT NULL DEFAULT 0,
    jours_pris DECIMAL(5,1) NOT NULL DEFAULT 0,
    UNIQUE KEY unique_solde (employe_id, type_conge_id, annee),
    FOREIGN KEY (employe_id) REFERENCES employes(id) ON DELETE CASCADE,
    FOREIGN KEY (type_conge_id) REFERENCES types_conge(id) ON DELETE CASCADE
);

-- Table demandes_conge
CREATE TABLE demandes_conge (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employe_id INT(11) UNSIGNED NOT NULL,
    type_conge_id INT(11) UNSIGNED NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    nb_jours DECIMAL(5,1) NOT NULL,
    motif TEXT NULL,
    statut ENUM('en_attente', 'approuvee', 'refusee', 'annulee') NOT NULL DEFAULT 'en_attente',
    commentaire_rh TEXT NULL,
    cree_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    traite_par INT(11) UNSIGNED NULL,
    date_traitement DATETIME NULL,
    FOREIGN KEY (employe_id) REFERENCES employes(id) ON DELETE CASCADE,
    FOREIGN KEY (type_conge_id) REFERENCES types_conge(id) ON DELETE CASCADE,
    FOREIGN KEY (traite_par) REFERENCES employes(id) ON DELETE SET NULL
);

-- Insertion des données de base
INSERT INTO departements (nom, description) VALUES 
('Informatique', 'Département IT'),
('RH', 'Ressources Humaines'),
('Commercial', 'Ventes et Marketing');

INSERT INTO types_conge (libelle, jours_annuels, deductible) VALUES 
('Congés payés', 25, 1),
('RTT', 12, 1),
('Sans solde', 0, 0),
('Maladie', 10, 0);

-- Mot de passe: "password123" hashé
-- admin@techmada.com / admin123
INSERT INTO employes (nom, prenom, email, mot_de_passe, role, departement_id, date_embauche) VALUES 
('Admin', 'System', 'admin@techmada.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, '2024-01-01'),
('Dupont', 'Jean', 'jean.dupont@techmada.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employe', 1, '2024-01-15'),
('Martin', 'Marie', 'marie.martin@techmada.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employe', 2, '2024-02-01'),
('Bernard', 'Sophie', 'sophie.bernard@techmada.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'rh', 2, '2024-01-10');

-- Initialisation des soldes pour 2026
INSERT INTO soldes (employe_id, type_conge_id, annee, jours_attribues, jours_pris) 
SELECT e.id, tc.id, 2026, tc.jours_annuels, 0
FROM employes e, types_conge tc
WHERE tc.deductible = 1
AND e.actif = 1;