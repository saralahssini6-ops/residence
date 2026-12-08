-- TD PDO - Exercice 1 (MySQL / phpMyAdmin, compte root)

-- 1.b : création de la base, de la table et des données
CREATE DATABASE residence_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE residence_db;

CREATE TABLE demandes (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    login   VARCHAR(30) NOT NULL,
    chambre INT         NOT NULL,
    duree   INT         NOT NULL,
    montant INT         NOT NULL
);

INSERT INTO demandes (login, chambre, duree, montant)
VALUES
    ('sara', 201, 3, 2550),
    ('yassir', 101, 2, 1600),
    ('sara', 202, 1, 1250);

-- 1.c : compte réservé à l'application
CREATE USER 'residence_user'@'localhost'
    IDENTIFIED BY 'residence_pass';
GRANT SELECT, INSERT, UPDATE, DELETE
    ON residence_db.* TO 'residence_user'@'localhost';
