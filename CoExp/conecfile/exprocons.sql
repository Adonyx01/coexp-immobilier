-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 17 sep. 2025 à 11:09
-- Version du serveur : 9.1.0
-- Version de PHP : 8.4.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `exprocons`
--

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

DROP TABLE IF EXISTS `services`;
CREATE TABLE IF NOT EXISTS `services` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom_service` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `description` text NOT NULL,
  `image_bg` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `icon` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `date_creation` text NOT NULL,
  `heure_creation` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id`, `nom_service`, `description`, `image_bg`, `icon`, `date_creation`, `heure_creation`) VALUES
(9, 'Transition Numerique ', 'Chez Consulting Expro, nous savons que dans un monde où tout va très vite, la réussite d’une entreprise dépend de sa capacité à s’adapter au numérique. La transition numérique, c’est exactement ce que nous proposons : un accompagnement complet pour transformer vos processus, vos outils et votre façon de travailler, afin de tirer pleinement parti des technologies digitales.\r\n\r\nConcrètement, cela signifie :\r\n\r\nAutomatiser vos tâches répétitives pour gagner du temps et réduire les erreurs.\r\n\r\nMettre en place des outils collaboratifs et de communication modernes pour fluidifier le travail de vos équipes.\r\n\r\nDigitaliser vos services et produits pour toucher vos clients là où ils se trouvent, en ligne et sur mobile.\r\n\r\nExploiter vos données intelligemment pour prendre de meilleures décisions et booster votre croissance.\r\n\r\nEn choisissant notre service, vous ne vous contentez pas d’adopter des outils numériques : vous réinventez votre entreprise pour qu’elle soit plus efficace, plus réactive et plus compétitive.\r\n\r\nAlors, prêt à franchir le pas vers le futur avec nous ?', '1756112986_dfb531d2af632f0146a29f99bd7a2f09.jpg', '<i class=\"bi bi-laptop\"></i>', '2025-08-25', '09:09:46');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
