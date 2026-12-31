-- À importer une seule fois si la table RESERVER existait déjà
-- sans les colonnes id_utilisateur et statut. Les réservations sont conservées.
USE paw_and_wild;

ALTER TABLE RESERVER
  ADD COLUMN id_utilisateur INT UNSIGNED NULL AFTER id_hebergement,
  ADD COLUMN statut ENUM('confirmee', 'annulee') NOT NULL DEFAULT 'confirmee' AFTER message,
  ADD CONSTRAINT fk_reserver_utilisateur
    FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR (id);
