CREATE DATABASE IF NOT EXISTS etudiants_app
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE etudiants_app;

CREATE TABLE IF NOT EXISTS etudiants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  apogee VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(180) NOT NULL UNIQUE,
  code_activation VARCHAR(8) NOT NULL,
  est_active TINYINT(1) NOT NULL DEFAULT 0,
  password_hash VARCHAR(255) DEFAULT NULL,
  date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS administrateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS fichiers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  etudiant_id INT NOT NULL,
  nom_original VARCHAR(255) NOT NULL,
  nom_stocke VARCHAR(255) NOT NULL,
  type_mime VARCHAR(120) NOT NULL,
  taille INT NOT NULL,
  date_upload DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fichiers_etudiant
    FOREIGN KEY (etudiant_id) REFERENCES etudiants(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO administrateurs (nom, email, password_hash)
SELECT 'Administrateur', 'admin@example.com', '$2y$12$ifbPDnTKMQI9BEle0ksv2urvbzQKJHcRKfA7U.6Wmy2luwbSFgNne'
WHERE NOT EXISTS (
  SELECT 1 FROM administrateurs WHERE email = 'admin@example.com'
);
