-- Script de création de la base de données pour ING BANK
-- À importer dans phpMyAdmin (localhost/phpmyadmin)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Création de la base de données
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `ing_bank_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ing_bank_db`;

-- --------------------------------------------------------
-- Structure de la table `compte_depot`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `compte_depot` (
  `id` int(11) NOT NULL,
  `solde` decimal(20,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertion du solde initial de 9 000 000 000 €
INSERT INTO `compte_depot` (`id`, `solde`) VALUES
(1, 9000000000.00)
ON DUPLICATE KEY UPDATE `solde` = 9000000000.00;

-- --------------------------------------------------------
-- Structure de la table `virements`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `virements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `emetteur_nom` varchar(255) NOT NULL,
  `beneficiaire_nom` varchar(255) NOT NULL,
  `beneficiaire_email` varchar(255) NOT NULL,
  `iban_rib` varchar(50) NOT NULL,
  `montant` decimal(15,2) NOT NULL,
  `date_envoi` datetime DEFAULT CURRENT_TIMESTAMP,
  `statut` enum('en_cours','bloque','debloque') DEFAULT 'en_cours',
  `frais_deblocage` decimal(15,2) DEFAULT 0.00,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
