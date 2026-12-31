-- Base de données de Paw & Wild
-- À importer dans phpMyAdmin (onglet Importer) ou à coller dans l'onglet SQL.

CREATE DATABASE IF NOT EXISTS paw_and_wild
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE paw_and_wild;

SET NAMES utf8mb4;

-- Les trois hébergements : le prix et les capacités viennent d'ici.
CREATE TABLE IF NOT EXISTS HEBERGEMENT (
  id            INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  nom           VARCHAR(50)      NOT NULL,
  prix_nuit     DECIMAL(8,2)     NOT NULL,
  personnes_max TINYINT UNSIGNED NOT NULL,
  chiens_max    TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_hebergement_nom (nom)
) ENGINE=InnoDB;

-- Les comptes utilisateurs.
-- tel est en texte pour garder le 0 du début.
-- mdp contient le mot de passe haché avec password_hash(), jamais en clair.
CREATE TABLE IF NOT EXISTS UTILISATEUR (
  id     INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  prenom VARCHAR(50)      NOT NULL,
  nom    VARCHAR(50)      NOT NULL,
  age    TINYINT UNSIGNED NOT NULL,
  email  VARCHAR(150)     NOT NULL,
  tel    VARCHAR(20)      NOT NULL,
  mdp    VARCHAR(255)     NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_utilisateur_email (email)
) ENGINE=InnoDB;

-- Une ligne = une réservation.
-- prix_nuit et prix_total sont recopiés : si le tarif change plus tard,
-- les anciennes réservations gardent le prix payé.
-- id_utilisateur est vide si le visiteur a réservé sans compte.
CREATE TABLE IF NOT EXISTS RESERVER (
  id               INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  id_hebergement   INT UNSIGNED     NOT NULL,
  id_utilisateur   INT UNSIGNED     NULL,
  nom              VARCHAR(100)     NOT NULL,
  email            VARCHAR(150)     NOT NULL,
  date_arrivee     DATE             NOT NULL,
  date_depart      DATE             NOT NULL,
  nb_personnes     TINYINT UNSIGNED NOT NULL,
  nb_chiens        TINYINT UNSIGNED NOT NULL,
  prix_nuit        DECIMAL(8,2)     NOT NULL,
  prix_total       DECIMAL(10,2)    NOT NULL,
  message          TEXT             NULL,
  statut           ENUM('confirmee', 'annulee') NOT NULL DEFAULT 'confirmee',
  date_reservation DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_reserver_hebergement
    FOREIGN KEY (id_hebergement) REFERENCES HEBERGEMENT (id),
  CONSTRAINT fk_reserver_utilisateur
    FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR (id)
) ENGINE=InnoDB;

-- Les demandes de mot de passe oublié.
-- jeton contient l'empreinte SHA-256 du code envoyé, pas le code lui-même.
CREATE TABLE IF NOT EXISTS REINITIALISATION (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_utilisateur INT UNSIGNED NOT NULL,
  jeton          CHAR(64)     NOT NULL,
  expiration     DATETIME     NOT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_reinitialisation_utilisateur
    FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- INSERT IGNORE : réimporter le fichier ne crée pas de doublons.
INSERT IGNORE INTO HEBERGEMENT (id, nom, prix_nuit, personnes_max, chiens_max) VALUES
  (1, 'Lodge Safari',    89.00, 2, 1),
  (2, 'Chalet Forest',  129.00, 4, 2),
  (3, 'Cottage Nature', 179.00, 6, 2);

-- Les avis sur les hébergements. note va de 1 à 5.
-- La clé unique limite à un avis par compte et par hébergement.
CREATE TABLE IF NOT EXISTS AVIS (
  id             INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  id_utilisateur INT UNSIGNED     NOT NULL,
  id_hebergement INT UNSIGNED     NOT NULL,
  note           TINYINT UNSIGNED NOT NULL,
  commentaire    VARCHAR(500)     NOT NULL,
  date_avis      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_avis (id_utilisateur, id_hebergement),
  CONSTRAINT fk_avis_utilisateur
    FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR (id),
  CONSTRAINT fk_avis_hebergement
    FOREIGN KEY (id_hebergement) REFERENCES HEBERGEMENT (id)
) ENGINE=InnoDB;

-- Catégorie et photo des hébergements, pour la page avec les filtres.
-- IF NOT EXISTS (MariaDB, fourni avec XAMPP) : le fichier reste réimportable.
ALTER TABLE HEBERGEMENT
  ADD COLUMN IF NOT EXISTS categorie ENUM('vacances', 'chalet', 'maison', 'appartement') NOT NULL DEFAULT 'vacances',
  ADD COLUMN IF NOT EXISTS photo VARCHAR(100) NOT NULL DEFAULT '';

UPDATE HEBERGEMENT SET categorie = 'vacances', photo = 'lodge-safari.webp'   WHERE id = 1;
UPDATE HEBERGEMENT SET categorie = 'chalet',   photo = 'chalet-forest.webp'  WHERE id = 2;
UPDATE HEBERGEMENT SET categorie = 'maison',   photo = 'cottage-nature.webp' WHERE id = 3;

INSERT IGNORE INTO HEBERGEMENT (id, nom, prix_nuit, personnes_max, chiens_max, categorie, photo) VALUES
  (4,  'Chalet des Pins',         189.00, 8, 3, 'chalet',      'chalet_001.webp'),
  (5,  'Chalet du Jardin',         99.00, 3, 1, 'chalet',      'chalet_002.webp'),
  (6,  'Chalet des Moutons',      159.00, 6, 2, 'chalet',      'chalet_003.webp'),
  (7,  'Chalet Triangle',         109.00, 2, 2, 'chalet',      'chalet_004.webp'),
  (8,  'Chalet des Neiges',       209.00, 8, 2, 'chalet',      'chalet_eneigeer.webp'),
  (9,  'Escale Plage',            139.00, 4, 1, 'vacances',    'vacances_001.webp'),
  (10, 'Appartement Bois Clair',   79.00, 2, 1, 'appartement', 'vacances_002.webp'),
  (11, 'Maison au Toit Rouge',    119.00, 4, 3, 'maison',      'vacances_003.webp'),
  (12, 'Pavillon des Palmiers',   149.00, 5, 2, 'vacances',    'vacances_004.webp'),
  (13, 'Villa des Fleurs',        169.00, 6, 2, 'maison',      'vacances_005.webp'),
  (14, 'Appartement du Patio',     95.00, 4, 1, 'appartement', 'vacances_006.webp'),
  (15, 'Villa du Grand Jardin',   229.00, 10, 4, 'maison',     'vacances_007.webp'),
  (16, 'Maison du Bouleau',       125.00, 5, 3, 'maison',      'vacances_008.webp');
