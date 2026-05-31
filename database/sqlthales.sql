CREATE TABLE utilisateur (
    id_util INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR (100),
    mot_de_passe VARCHAR (255),
    is_blocked BOOLEAN DEFAULT FALSE,
);

CREATE TABLE admin (
    id_admin INT PRIMARY KEY,
    nom_role VARCHAR(50),
    FOREIGN KEY (id_admin) REFERENCES utilisateur(id_util)
);

CREATE TABLE super_admin (
    id_superAdmin INT PRIMARY KEY,
    nom_role VARCHAR(50),
    FOREIGN KEY (id_superAdmin) REFERENCES utilisateur(id_util)
);

CREATE TABLE photo (
    id_photo INT AUTO_INCREMENT PRIMARY KEY,
    nom_fichier VARCHAR(255),
    date_prise DATETIME,
    chemin_stockage VARCHAR(255),
    type_prise VARCHAR(50)
);

CREATE TABLE attempt (
    id_attempt INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    date_attempt DATETIME,
    FOREIGN KEY (id_user) REFERENCES utilisateur(id_util)

);

CREATE TABLE evenement (
    id_event INT AUTO_INCREMENT PRIMARY KEY,
    type_event VARCHAR(100),
    action_type VARCHAR(100),
    description TEXT,
    date_event DATETIME,
    id_user INT,
    FOREIGN KEY (id_user) REFERENCES utlisateur(id_util)
);

CREATE TABLE configuration (
    supp_user BOOLEAN,
    ajoute_user BOOLEAN,
    debloqeur_user BOOLEAN,
    initialise_mdp BOOLEAN
);

CREATE TABLE parametre (
    id_param INT AUTO_INCREMENT PRIMARY KEY,
    nom_param VARCHAR(50),
    valeur VARCHAR(255),
    qnd DATETIME
);


