-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 17 sep. 2025 à 11:08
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
-- Base de données : `consulting_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `department` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `appointments`
--

INSERT INTO `appointments` (`id`, `name`, `email`, `phone`, `department`, `appointment_date`, `appointment_time`, `message`, `created_at`) VALUES
(8, 'MICHEL ADONIS JUNIOR MBOMOH UPIANGU', 'juniormbomoh@gmail.com', '077198790', 'consultation juridique', '2025-09-10', '10 heures', 'assa', '2025-09-08 09:27:06'),
(7, 'MICHEL ADONIS JUNIOR MBOMOH UPIANGU', 'juniormbomoh@gmail.com', '077198790', 'consultation juridique', '2025-09-18', '10 heures', 'aaa', '2025-09-08 09:20:19'),
(6, 'MICHEL ADONIS JUNIOR MBOMOH UPIANGU', 'juniormbomoh@gmail.com', '077198790', 'consultation juridique', '2025-09-13', '10 heures', 'aaaa', '2025-09-08 08:57:28'),
(5, 'MICHEL ADONIS JUNIOR MBOMOH UPIANGU', 'juniormbomoh@gmail.com', '077198790', 'assurance', '2025-09-05', '10 heures', 'aaa', '2025-09-08 08:55:37');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
