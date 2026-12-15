-- --------------------------------------------------------
-- Hôte:                         127.0.0.1
-- Version du serveur:           8.4.3 - MySQL Community Server - GPL
-- SE du serveur:                Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Listage de la structure de la base pour challenge_noel
CREATE DATABASE IF NOT EXISTS `challenge_noel` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `challenge_noel`;

-- Listage de la structure de table challenge_noel. atelier
DROP TABLE IF EXISTS `atelier`;
CREATE TABLE IF NOT EXISTS `atelier` (
  `atelier_id` int NOT NULL AUTO_INCREMENT,
  `atelier_nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `categorie_id` int NOT NULL,
  PRIMARY KEY (`atelier_id`),
  KEY `fk_atelier_categorie` (`categorie_id`),
  CONSTRAINT `fk_atelier_categorie` FOREIGN KEY (`categorie_id`) REFERENCES `categorie` (`categorie_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.atelier : ~0 rows (environ)

-- Listage de la structure de table challenge_noel. categorie
DROP TABLE IF EXISTS `categorie`;
CREATE TABLE IF NOT EXISTS `categorie` (
  `categorie_id` int NOT NULL AUTO_INCREMENT,
  `categorie_libelle` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`categorie_id`),
  UNIQUE KEY `categorie_libelle` (`categorie_libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.categorie : ~0 rows (environ)

-- Listage de la structure de table challenge_noel. composer
DROP TABLE IF EXISTS `composer`;
CREATE TABLE IF NOT EXISTS `composer` (
  `jouet_id` int NOT NULL,
  `materiel_id` int NOT NULL,
  `quantite` int NOT NULL,
  PRIMARY KEY (`jouet_id`,`materiel_id`),
  KEY `fk_composer_materiel` (`materiel_id`),
  CONSTRAINT `fk_composer_jouet` FOREIGN KEY (`jouet_id`) REFERENCES `jouet` (`jouet_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_composer_materiel` FOREIGN KEY (`materiel_id`) REFERENCES `materiel` (`materiel_id`),
  CONSTRAINT `chk_composer_quantite` CHECK ((`quantite` > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.composer : ~0 rows (environ)

-- Listage de la structure de table challenge_noel. demande
DROP TABLE IF EXISTS `demande`;
CREATE TABLE IF NOT EXISTS `demande` (
  `demande_id` int NOT NULL AUTO_INCREMENT,
  `demande_rang` int NOT NULL,
  `date_maj` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `lettre_id` int NOT NULL,
  `jouet_id` int NOT NULL,
  `etat_id` int NOT NULL DEFAULT '1',
  `utilisateur_id` int DEFAULT NULL,
  PRIMARY KEY (`demande_id`),
  UNIQUE KEY `uq_demande_rang` (`lettre_id`,`demande_rang`),
  UNIQUE KEY `uq_demande_jouet` (`lettre_id`,`jouet_id`),
  KEY `fk_demande_jouet` (`jouet_id`),
  KEY `fk_demande_etat` (`etat_id`),
  KEY `fk_demande_utilisateur` (`utilisateur_id`),
  CONSTRAINT `fk_demande_etat` FOREIGN KEY (`etat_id`) REFERENCES `etat` (`etat_id`),
  CONSTRAINT `fk_demande_jouet` FOREIGN KEY (`jouet_id`) REFERENCES `jouet` (`jouet_id`),
  CONSTRAINT `fk_demande_lettre` FOREIGN KEY (`lettre_id`) REFERENCES `lettre` (`lettre_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_demande_utilisateur` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateur` (`utilisateur_id`) ON DELETE SET NULL,
  CONSTRAINT `chk_demande_rang` CHECK ((`demande_rang` between 1 and 5))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.demande : ~0 rows (environ)

-- Listage de la structure de table challenge_noel. enfant
DROP TABLE IF EXISTS `enfant`;
CREATE TABLE IF NOT EXISTS `enfant` (
  `enfant_id` int NOT NULL AUTO_INCREMENT,
  `enfant_prenom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `enfant_nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `enfant_date_naissance` date NOT NULL,
  `est_sage` tinyint(1) NOT NULL DEFAULT '1',
  `parent_id` int NOT NULL,
  PRIMARY KEY (`enfant_id`),
  KEY `fk_enfant_parent` (`parent_id`),
  CONSTRAINT `fk_enfant_parent` FOREIGN KEY (`parent_id`) REFERENCES `parent` (`parent_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.enfant : ~0 rows (environ)

-- Listage de la structure de table challenge_noel. etat
DROP TABLE IF EXISTS `etat`;
CREATE TABLE IF NOT EXISTS `etat` (
  `etat_id` int NOT NULL AUTO_INCREMENT,
  `etat_libelle` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `etat_ordre` int NOT NULL,
  PRIMARY KEY (`etat_id`),
  UNIQUE KEY `etat_libelle` (`etat_libelle`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.etat : ~8 rows (environ)
INSERT INTO `etat` (`etat_id`, `etat_libelle`, `etat_ordre`) VALUES
	(1, 'Lettre reçue', 1),
	(2, 'Validé par le Père Noël', 2),
	(3, 'En fabrication', 3),
	(4, 'Fabriqué', 4),
	(5, 'Emballé', 5),
	(6, 'Dans le traîneau', 6),
	(7, 'Distribué', 7),
	(8, 'Refusé par le Père Noël', 8);

-- Listage de la structure de table challenge_noel. jouet
DROP TABLE IF EXISTS `jouet`;
CREATE TABLE IF NOT EXISTS `jouet` (
  `jouet_id` int NOT NULL AUTO_INCREMENT,
  `jouet_nom` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `jouet_description` text COLLATE utf8mb4_general_ci,
  `jouet_image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `categorie_id` int NOT NULL,
  `tranche_id` int NOT NULL,
  PRIMARY KEY (`jouet_id`),
  KEY `fk_jouet_categorie` (`categorie_id`),
  KEY `fk_jouet_tranche` (`tranche_id`),
  CONSTRAINT `fk_jouet_categorie` FOREIGN KEY (`categorie_id`) REFERENCES `categorie` (`categorie_id`),
  CONSTRAINT `fk_jouet_tranche` FOREIGN KEY (`tranche_id`) REFERENCES `tranche_age` (`tranche_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.jouet : ~0 rows (environ)

-- Listage de la structure de table challenge_noel. lettre
DROP TABLE IF EXISTS `lettre`;
CREATE TABLE IF NOT EXISTS `lettre` (
  `lettre_id` int NOT NULL AUTO_INCREMENT,
  `lettre_annee` year NOT NULL,
  `lettre_message` text COLLATE utf8mb4_general_ci,
  `lettre_date_envoi` datetime DEFAULT NULL,
  `enfant_id` int NOT NULL,
  PRIMARY KEY (`lettre_id`),
  UNIQUE KEY `uq_lettre_enfant_annee` (`enfant_id`,`lettre_annee`),
  CONSTRAINT `fk_lettre_enfant` FOREIGN KEY (`enfant_id`) REFERENCES `enfant` (`enfant_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.lettre : ~0 rows (environ)

-- Listage de la structure de table challenge_noel. materiel
DROP TABLE IF EXISTS `materiel`;
CREATE TABLE IF NOT EXISTS `materiel` (
  `materiel_id` int NOT NULL AUTO_INCREMENT,
  `materiel_nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `materiel_stock` int NOT NULL DEFAULT '0',
  `materiel_unite` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `materiel_seuil_min` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`materiel_id`),
  UNIQUE KEY `materiel_nom` (`materiel_nom`),
  CONSTRAINT `chk_materiel_stock` CHECK ((`materiel_stock` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.materiel : ~0 rows (environ)

-- Listage de la structure de table challenge_noel. parent
DROP TABLE IF EXISTS `parent`;
CREATE TABLE IF NOT EXISTS `parent` (
  `parent_id` int NOT NULL AUTO_INCREMENT,
  `parent_nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `parent_prenom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `parent_email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `parent_mot_de_passe` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `parent_telephone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parent_adresse_livraison` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parent_complement_adresse` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parent_code_postal` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parent_ville` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parent_pays` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `token_reset` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `token_expiration` datetime DEFAULT NULL,
  PRIMARY KEY (`parent_id`),
  UNIQUE KEY `parent_email` (`parent_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.parent : ~0 rows (environ)

-- Listage de la structure de table challenge_noel. role
DROP TABLE IF EXISTS `role`;
CREATE TABLE IF NOT EXISTS `role` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role_libelle` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`role_id`),
  UNIQUE KEY `role_libelle` (`role_libelle`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.role : ~3 rows (environ)
INSERT INTO `role` (`role_id`, `role_libelle`) VALUES
	(2, 'Chef d\'atelier'),
	(1, 'Lutin fabricant'),
	(3, 'Père Noël');

-- Listage de la structure de table challenge_noel. tranche_age
DROP TABLE IF EXISTS `tranche_age`;
CREATE TABLE IF NOT EXISTS `tranche_age` (
  `tranche_id` int NOT NULL AUTO_INCREMENT,
  `tranche_libelle` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `age_min` int NOT NULL,
  `age_max` int NOT NULL,
  PRIMARY KEY (`tranche_id`),
  CONSTRAINT `chk_tranche_ages` CHECK (((`age_min` >= 0) and (`age_min` <= `age_max`)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.tranche_age : ~0 rows (environ)

-- Listage de la structure de table challenge_noel. utilisateur
DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `utilisateur_id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_login` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `utilisateur_mdp` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role_id` int NOT NULL,
  `atelier_id` int DEFAULT NULL,
  PRIMARY KEY (`utilisateur_id`),
  UNIQUE KEY `utilisateur_login` (`utilisateur_login`),
  KEY `fk_utilisateur_role` (`role_id`),
  KEY `fk_utilisateur_atelier` (`atelier_id`),
  CONSTRAINT `fk_utilisateur_atelier` FOREIGN KEY (`atelier_id`) REFERENCES `atelier` (`atelier_id`) ON DELETE SET NULL,
  CONSTRAINT `fk_utilisateur_role` FOREIGN KEY (`role_id`) REFERENCES `role` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listage des données de la table challenge_noel.utilisateur : ~0 rows (environ)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
