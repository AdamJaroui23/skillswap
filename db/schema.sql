CREATE DATABASE skillswap;
CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50),
    email VARCHAR(100) UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'membre'
        CHECK (role IN ('membre', 'administrateur')),
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE ateliers (
    id SERIAL PRIMARY KEY,
    titre VARCHAR(50) NOT NULL,
    description VARCHAR(255),
    date_heure TIMESTAMP NOT NULL,
    lieu VARCHAR(50) NOT NULL,
    nombre_places INT NOT NULL CHECK (nombre_places > 0),
    prix NUMERIC(10,2) DEFAULT 0 CHECK (prix >= 0),
    niveau VARCHAR(20) NOT NULL,
    CHECK (niveau IN ('débutant', 'intermédiaire', 'avancé')),
    utilisateur_id INT NOT NULL REFERENCES utilisateurs(id)
);
CREATE TABLE competences (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    domaine VARCHAR(50) NOT NULL
);
CREATE TABLE atelier_competence (
    atelier_id INT REFERENCES ateliers(id) ON DELETE CASCADE,
    competence_id INT REFERENCES competences(id),
    PRIMARY KEY (atelier_id, competence_id)
);