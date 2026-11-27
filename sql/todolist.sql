-- ToDoList : création de la base, des tables et des données de test
-- À importer dans phpMyAdmin (onglet Importer) sur une base vide.

CREATE DATABASE IF NOT EXISTS todolist
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE todolist;

-- 1) Les utilisateurs
CREATE TABLE utilisateur (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    identifiant      VARCHAR(50)  NOT NULL UNIQUE,
    mdp_hash         VARCHAR(255) NOT NULL,
    date_inscription DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2) Les listes : chaque liste appartient à un utilisateur
CREATE TABLE liste (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    nom            VARCHAR(100) NOT NULL,
    utilisateur_id INT          NOT NULL,
    date_creation  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id)
) ENGINE=InnoDB;

-- 3) Les tâches : chaque tâche appartient à une liste
CREATE TABLE tache (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    liste_id      INT          NOT NULL,
    titre         VARCHAR(150) NOT NULL,
    description   TEXT         NULL,
    priorite      ENUM('basse', 'normale', 'haute')        NOT NULL DEFAULT 'normale',
    statut        ENUM('a_faire', 'en_cours', 'terminee')  NOT NULL DEFAULT 'a_faire',
    echeance      DATE         NULL,
    date_creation DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (liste_id) REFERENCES liste(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Données de test
-- Mots de passe : alice -> alice-pass-2026 ; bob -> bob-pass-2026
INSERT INTO utilisateur (id, identifiant, mdp_hash) VALUES
(1, 'alice', '$2y$10$qwsnd1RUMg7bJkugYI1IoudPbBwTQTY3wakbPlD5nKgQL5fNwXgEC'),
(2, 'bob',   '$2y$10$kFOzv8qisb2ONXHmQgpNr.ZVp2rNCX6xzFTw6sjo6EIFekC40Wf7i');

INSERT INTO liste (id, nom, utilisateur_id) VALUES
(1, 'Courses',    1),
(2, 'Projet BTS', 1),
(3, 'Vacances',   2);

INSERT INTO tache (liste_id, titre, description, priorite, statut, echeance) VALUES
(1, 'Acheter du pain',        NULL,                              'basse',   'terminee', '2026-11-28'),
(1, 'Acheter du lait',        NULL,                              'normale', 'a_faire',  '2026-12-01'),
(1, 'Préparer la liste Noël', 'Cadeaux famille et amis',         'haute',   'en_cours', '2026-12-15'),
(1, 'Ranger le frigo',        NULL,                              'basse',   'a_faire',  NULL),
(1, 'Commander les fruits',   'Au marché de samedi',             'normale', 'terminee', '2026-11-25'),
(2, 'Étape 1 du projet PHP',  'Base, connexion et gabarit',      'haute',   'en_cours', '2026-12-05'),
(2, 'Étape 2 du projet PHP',  'Inscription et connexion',        'haute',   'a_faire',  '2026-12-12'),
(2, 'Relire le cours PDO',    NULL,                              'normale', 'a_faire',  '2026-12-03'),
(2, 'Rendre le TP Trivy',     'Rapport SBOM à déposer',          'normale', 'terminee', '2026-11-20'),
(2, 'Veille techno',          'Trier les alertes Google',        'basse',   'en_cours', NULL),
(3, 'Réserver le logement',   'Comparer deux offres',            'haute',   'terminee', '2026-11-15'),
(3, 'Réserver les billets',   NULL,                              'haute',   'a_faire',  '2026-12-10'),
(3, 'Faire les valises',      NULL,                              'basse',   'a_faire',  '2027-01-10'),
(3, 'Changer des euros',      'Voir le taux avant',              'normale', 'en_cours', '2027-01-05'),
(3, 'Préparer l\'itinéraire', 'Trois étapes maximum',            'normale', 'a_faire',  NULL);
