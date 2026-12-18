CREATE DATABASE IF NOT EXISTS gestion_etudiants CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_etudiants;

SET @mdp_demo = '$2y$10$Squok2i/jM4iGkVT2izd6e04Cl/4GAL9AcVRLec/KneihwL2tq6IC';

CREATE TABLE IF NOT EXISTS admin_etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(254) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO admin_etudiants (email, mot_de_passe)
VALUES ('admin@email.com', @mdp_demo);

CREATE TABLE IF NOT EXISTS profs (
    id_pr INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    pf_deleted TINYINT NOT NULL DEFAULT 0,
    deleted_at DATETIME DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS classes (
    id_cls INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    id_pr INT DEFAULT NULL,
    class_deleted TINYINT NOT NULL DEFAULT 0,
    deleted_at DATETIME DEFAULT NULL,
    FOREIGN KEY (id_pr) REFERENCES profs(id_pr) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS modules (
    id_md INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    id_cls INT DEFAULT NULL,
    id_pr INT DEFAULT NULL,
    md_deleted TINYINT NOT NULL DEFAULT 0,
    deleted_at DATETIME DEFAULT NULL,
    FOREIGN KEY (id_cls) REFERENCES classes(id_cls) ON DELETE SET NULL,
    FOREIGN KEY (id_pr) REFERENCES profs(id_pr) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    deleted TINYINT NOT NULL DEFAULT 0,
    deleted_at DATETIME DEFAULT NULL,
    class_id INT DEFAULT NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id_cls) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Données fictives pour tester l'application.
INSERT IGNORE INTO classes (nom) VALUES
    ('6e A'), ('6e B'), ('5e A'), ('5e B'),
    ('4e A'), ('4e B'), ('3e A'), ('3e B');

SET @classe_6a = (SELECT id_cls FROM classes WHERE nom = '6e A');
SET @classe_6b = (SELECT id_cls FROM classes WHERE nom = '6e B');
SET @classe_5a = (SELECT id_cls FROM classes WHERE nom = '5e A');
SET @classe_5b = (SELECT id_cls FROM classes WHERE nom = '5e B');
SET @classe_4a = (SELECT id_cls FROM classes WHERE nom = '4e A');
SET @classe_4b = (SELECT id_cls FROM classes WHERE nom = '4e B');
SET @classe_3a = (SELECT id_cls FROM classes WHERE nom = '3e A');
SET @classe_3b = (SELECT id_cls FROM classes WHERE nom = '3e B');

INSERT IGNORE INTO etudiants (nom, prenom, email, mot_de_passe, class_id, deleted) VALUES
    ('Alaoui', 'Salma', 'salma.alaoui@ecole.test', @mdp_demo, @classe_6a, 0),
    ('Bennani', 'Adam', 'adam.bennani@ecole.test', @mdp_demo, @classe_6a, 0),
    ('Amrani', 'Lina', 'lina.amrani@ecole.test', @mdp_demo, @classe_6a, 0),
    ('Tazi', 'Yassine', 'yassine.tazi@ecole.test', @mdp_demo, @classe_6a, 0),
    ('Idrissi', 'Aya', 'aya.idrissi@ecole.test', @mdp_demo, @classe_6b, 0),
    ('Berrada', 'Ilyas', 'ilyas.berrada@ecole.test', @mdp_demo, @classe_6b, 0),
    ('Chraibi', 'Meryem', 'meryem.chraibi@ecole.test', @mdp_demo, @classe_6b, 0),
    ('Rami', 'Youssef', 'youssef.rami@ecole.test', @mdp_demo, @classe_6b, 1),
    ('Mansouri', 'Nour', 'nour.mansouri@ecole.test', @mdp_demo, @classe_5a, 0),
    ('Haddad', 'Rayan', 'rayan.haddad@ecole.test', @mdp_demo, @classe_5a, 0),
    ('Saidi', 'Ines', 'ines.saidi@ecole.test', @mdp_demo, @classe_5a, 0),
    ('Fassi', 'Sami', 'sami.fassi@ecole.test', @mdp_demo, @classe_5a, 0),
    ('Ouazzani', 'Imane', 'imane.ouazzani@ecole.test', @mdp_demo, @classe_5b, 0),
    ('Bennis', 'Hamza', 'hamza.bennis@ecole.test', @mdp_demo, @classe_5b, 0),
    ('Lahlou', 'Sofia', 'sofia.lahlou@ecole.test', @mdp_demo, @classe_5b, 0),
    ('Ammar', 'Anas', 'anas.ammar@ecole.test', @mdp_demo, @classe_5b, 0),
    ('Hajji', 'Sara', 'sara.hajji@ecole.test', @mdp_demo, @classe_4a, 0),
    ('Tahiri', 'Mehdi', 'mehdi.tahiri@ecole.test', @mdp_demo, @classe_4a, 0),
    ('Lamrani', 'Nadia', 'nadia.lamrani@ecole.test', @mdp_demo, @classe_4a, 0),
    ('Sefrioui', 'Ismail', 'ismail.sefrioui@ecole.test', @mdp_demo, @classe_4a, 1),
    ('Bouzidi', 'Manal', 'manal.bouzidi@ecole.test', @mdp_demo, @classe_4b, 0),
    ('Sabri', 'Bilal', 'bilal.sabri@ecole.test', @mdp_demo, @classe_4b, 0),
    ('Ziani', 'Hiba', 'hiba.ziani@ecole.test', @mdp_demo, @classe_4b, 0),
    ('Daoudi', 'Omar', 'omar.daoudi@ecole.test', @mdp_demo, @classe_4b, 0),
    ('El Khatib', 'Malak', 'malak.elkhatib@ecole.test', @mdp_demo, @classe_3a, 0),
    ('Benali', 'Amine', 'amine.benali@ecole.test', @mdp_demo, @classe_3a, 0),
    ('Fahmi', 'Dina', 'dina.fahmi@ecole.test', @mdp_demo, @classe_3a, 0),
    ('Rachidi', 'Reda', 'reda.rachidi@ecole.test', @mdp_demo, @classe_3a, 0),
    ('Karimi', 'Kenza', 'kenza.karimi@ecole.test', @mdp_demo, @classe_3b, 0),
    ('Slaoui', 'Ayoub', 'ayoub.slaoui@ecole.test', @mdp_demo, @classe_3b, 0),
    ('Mokhtari', 'Rania', 'rania.mokhtari@ecole.test', @mdp_demo, @classe_3b, 0),
    ('Zerouali', 'Nabil', 'nabil.zerouali@ecole.test', @mdp_demo, @classe_3b, 1),
    ('El Fassi', 'Yasmine', 'yasmine.elfassi@ecole.test', @mdp_demo, NULL, 0),
    ('Majidi', 'Marwan', 'marwan.majidi@ecole.test', @mdp_demo, NULL, 0),
    ('Ait Ali', 'Maya', 'maya.aitali@ecole.test', @mdp_demo, NULL, 0),
    ('Naciri', 'Zakaria', 'zakaria.naciri@ecole.test', @mdp_demo, NULL, 1);
