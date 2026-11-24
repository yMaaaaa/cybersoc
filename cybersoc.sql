DROP DATABASE IF EXISTS cybersoc;
CREATE DATABASE cybersoc CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE cybersoc;
SET NAMES utf8mb4;

CREATE TABLE analyste (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(50)  NOT NULL,
    prenom       VARCHAR(50)  NOT NULL,
    login        VARCHAR(30)  NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role         VARCHAR(10)  NOT NULL DEFAULT 'analyste'
) ENGINE=InnoDB;

CREATE TABLE incident (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    titre          VARCHAR(150) NOT NULL,
    categorie      VARCHAR(40)  NOT NULL,
    gravite        VARCHAR(20)  NOT NULL,
    date_detection DATETIME     NOT NULL,
    statut         VARCHAR(20)  NOT NULL DEFAULT 'Ouvert'
) ENGINE=InnoDB;

-- Table d'association porteuse de propriétés (date, durée, action)
CREATE TABLE intervention (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    analyste_id       INT NOT NULL,
    incident_id       INT NOT NULL,
    date_intervention DATETIME NOT NULL,
    duree_minutes     INT NOT NULL,
    action            VARCHAR(255) NOT NULL,
    FOREIGN KEY (analyste_id) REFERENCES analyste(id),
    FOREIGN KEY (incident_id) REFERENCES incident(id)
) ENGINE=InnoDB;

-- Mots de passe de test (déjà hachés avec password_hash) :
--   cmartin = Admin2026!     les autres comptes = Analyste2026!
INSERT INTO analyste (nom, prenom, login, mot_de_passe, role) VALUES
    ('Martin', 'Claire', 'cmartin',
     '$2y$10$eSZFjzFhTIxjD0oiofy2FeolOGJ8vBSiA/9tmonUsAvyQ6aITUqJa', 'admin'),
    ('Dubois', 'Karim', 'kdubois',
     '$2y$10$NCXho8e9zYAjbrb57qv67.JnSyFzJxtLqh3ylDlzHWUHvdpgkehlG', 'analyste'),
    ('Lefèvre', 'Sophie', 'slefevre',
     '$2y$10$Ra2cv3cGajy5WB0mJjc0J.qnGX.G3KyOEyrrJCLA9Il1HpG1T62OO', 'analyste'),
    ('Moreau', 'Julien', 'jmoreau',
     '$2y$10$1.zRdqrCmUfCGJUu1w7lb.8TQXACoTsRRgq4y4AmeHjsZrDZ0i2NC', 'analyste');

INSERT INTO incident (titre, categorie, gravite, date_detection, statut) VALUES
    ('Campagne de phishing ciblant la comptabilité',
     'Phishing', 'Haute', '2026-09-14 09:12:00', 'En cours'),
    ('Ransomware sur le serveur de fichiers',
     'Ransomware', 'Critique', '2026-09-20 02:47:00', 'En cours'),
    ('Scan de ports depuis une adresse IP externe',
     'Reconnaissance', 'Faible', '2026-09-22 15:30:00', 'Clos'),
    ('Tentatives de connexion SSH par force brute',
     'Force brute', 'Moyenne', '2026-10-01 23:05:00', 'Ouvert'),
    ('Fuite de données via un partage cloud public',
     'Fuite de données', 'Haute', '2026-10-05 10:20:00', 'Ouvert'),
    ('Attaque DDoS sur le site vitrine',
     'DDoS', 'Moyenne', '2026-10-12 18:44:00', 'Clos');

INSERT INTO intervention
    (analyste_id, incident_id, date_intervention, duree_minutes, action) VALUES
    (2, 1, '2026-09-14 10:00:00', 45,
     'Analyse des en-têtes et blocage du domaine expéditeur'),
    (3, 1, '2026-09-14 14:30:00', 90,
     'Sensibilisation des utilisateurs et réinitialisation des mots de passe'),
    (2, 2, '2026-09-20 03:15:00', 120,
     'Isolation du serveur du réseau et analyse du chiffrement'),
    (4, 2, '2026-09-20 09:00:00', 180,
     'Restauration depuis la dernière sauvegarde saine'),
    (3, 2, '2026-09-21 11:00:00', 60,
     'Recherche du vecteur initial de compromission'),
    (2, 2, '2026-09-22 09:30:00', 50,
     'Durcissement des accès et rotation des secrets'),
    (4, 3, '2026-09-22 16:00:00', 30,
     'Blocage de la plage IP sur le pare-feu'),
    (2, 3, '2026-09-23 09:30:00', 20,
     'Vérification des journaux avant clôture'),
    (3, 4, '2026-10-02 08:15:00', 40,
     'Activation de fail2ban et authentification par clé'),
    (4, 5, '2026-10-05 11:00:00', 75,
     'Passage du partage en accès privé et audit des accès'),
    (2, 6, '2026-10-12 19:10:00', 100,
     'Activation du filtrage anti-DDoS avec le fournisseur');
