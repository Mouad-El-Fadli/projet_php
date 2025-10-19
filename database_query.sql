-- Création de la base de données
CREATE DATABASE gestion_etudiants;
USE gestion_etudiants;

-- Table des filières
CREATE TABLE filieres (
    id_filiere INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL
);

-- Table des étudiants
CREATE TABLE etudiants (
    id_etudiant INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    id_filiere INT,
    FOREIGN KEY (id_filiere) REFERENCES filieres(id_filiere)
);

-- Table des enseignants
CREATE TABLE enseignants (
    id_enseignant INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

-- Table des admins
CREATE TABLE admins (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

-- Table des matières
CREATE TABLE matieres (
    id_matiere INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    id_filiere INT,
    FOREIGN KEY (id_filiere) REFERENCES filieres(id_filiere)
);

-- Table des évaluations
CREATE TABLE evaluations (
    id_evaluation INT AUTO_INCREMENT PRIMARY KEY,
    note FLOAT NOT NULL,
    id_etudiant INT,
    id_matiere INT,
    FOREIGN KEY (id_etudiant) REFERENCES etudiants(id_etudiant),
    FOREIGN KEY (id_matiere) REFERENCES matieres(id_matiere)
);

