-- Création de la table annonce
CREATE TABLE annonce (
    id_annonce INT AUTO_INCREMENT PRIMARY KEY,
    
    nom_article VARCHAR(100) NOT NULL,
    categorie VARCHAR(50) NOT NULL,
    article_echange VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    prix_estime DECIMAL(10,2) NOT NULL,
    localisation VARCHAR(100) NOT NULL,
    
    image_principale VARCHAR(255), -- pour enregistrer le chemin de la photo
    images_supplementaires TEXT, -- Chemins séparés par des virgules ou JSON
    
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    statut ENUM('active', 'inactive', 'en_attente') DEFAULT 'en_attente' NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4; -- le moteur de stockage à utiliser permet les caracteristiques ACID , verrouillage ....


-- Création des index
CREATE INDEX idx_annonce_categorie ON annonce(categorie);
CREATE INDEX idx_annonce_ville ON annonce(ville);
-- Création de la table PROPOSITION
CREATE TABLE `proposition` (
  `id_proposition` int(11) NOT NULL AUTO_INCREMENT,
  `id_annonce` int(11) NOT NULL,
  `article_propose` varchar(100) NOT NULL,
  `prix_propose` decimal(10,2) NOT NULL,
  `montant_restant` decimal(10,2) DEFAULT NULL,
  `message_complementaire` text DEFAULT NULL,
  `localisation` varchar(100) DEFAULT NULL,
  `date_proposition` timestamp NOT NULL DEFAULT current_timestamp(),
  `statut` varchar(20) DEFAULT 'EN_ATTENTE',
  PRIMARY KEY (`id_proposition`),
  KEY `fk_proposition_annonce` (`id_annonce`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Création de la table pour les photos des propositions
CREATE TABLE `photo_proposition` (
  `id_photo` int(11) NOT NULL AUTO_INCREMENT,
  `id_proposition` int(11) NOT NULL,
  `nom_fichier` varchar(255) NOT NULL,
  `chemin` varchar(500) NOT NULL,
  `date_ajout` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_photo`),
  KEY `fk_photo_proposition` (`id_proposition`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Ajout des contraintes de clé étrangère
ALTER TABLE `proposition`
  ADD CONSTRAINT `fk_proposition_annonce` FOREIGN KEY (`id_annonce`) REFERENCES `annonce` (`id_annonce`);

ALTER TABLE `photo_proposition`
  ADD CONSTRAINT `fk_photo_proposition` FOREIGN KEY (`id_proposition`) REFERENCES `proposition` (`id_proposition`);