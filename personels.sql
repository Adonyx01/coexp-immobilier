-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 17 sep. 2025 à 12:38
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `personels`
--

-- --------------------------------------------------------

--
-- Structure de la table `personnels`
--

CREATE TABLE `personnels` (
  `id` int(11) NOT NULL,
  `id_user` varchar(20) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `entite` varchar(255) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `identifiants` varchar(20) NOT NULL,
  `photo` varchar(200) NOT NULL,
  `date_creation` varchar(20) NOT NULL,
  `mo_passe` text NOT NULL,
  `heure_creation` varchar(20) NOT NULL,
  `type_com` varchar(255) NOT NULL,
  `compte` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `personnels`
--

INSERT INTO `personnels` (`id`, `id_user`, `nom`, `prenom`, `telephone`, `entite`, `mail`, `identifiants`, `photo`, `date_creation`, `mo_passe`, `heure_creation`, `type_com`, `compte`) VALUES
(6, 'ad05fef4', 'ONDO ESSONO', 'Sei Orel', '074535441', '', '', '2520', 'profilCard/67b8525c9d773.jpg', '21.02.2025', '$2y$10$dEJVk1p1JcPXlgsbz0iwDeABobsjLQFd.Q//C/C0Ib7M.g0ozRVvK', '11:15:56', 'Agent', 'OPS PRO'),
(7, 'db06277c', 'MAKAYA', 'JULCIA', '077152844', '', '', '1202', 'profilCard/67b86f62ddedc.jpg', '21.02.2025', '$2y$10$nug2LSG06nT1hnL21D4mluZu14wwV8f.Esh.gNn08uJxmt8b8B8L.', '13:19:46', 'BEA', 'OPS PRO'),
(8, 'a22c5ab4', 'NGUIAKORI', 'JEAN LEGER', '060400401', '', '', '202303013244', 'profilCard/67b87e905500a.jpg', '21.02.2025', '$2y$10$gPwZ3tER2vM7s14bnY0HOeHfp.B8c62PRzcCuVil/zT3VMl8s3wJW', '14:24:32', 'Agent', 'OPS PRO'),
(9, '7484da38', 'ETENO IGNANGA', 'Chéryl', '066377555', '', '', 'BE0044', 'profilCard/67b8949086d51.jpg', '21.02.2025', '$2y$10$09RBK55gLVo45DHcJuK7duDEU3q9CCTA.3Ori8Ptj5PGSccP8P9zq', '15:58:24', 'Chargé(e) d&#039;Etude 2', ''),
(10, '62c4fadb', 'NGUIAKORI', 'JEAN LEGER', '066296791', 'BEIAA', 'jeanleger@opsbeiaa.org', 'adminbeiaa', 'profilCard/67dead79c1563.jpg', '22.03.2025', '$2y$10$hDTGYaopAPVQGvzm33aF5eeS16426Veo9DAgEIk3hcPPCZ7cbb4mq', '12:30:49', 'OPS-Pro', 'OPS PRO'),
(22, '92feefef', 'DG', '', '074586932', '', '', 'DG-0011', '../profilCard/67f6794e338c0.png', '09.04.2025', '$2y$10$V42seGRe/wLgXYvRZ0vlkOiPTXEVAw9OxGfmWCD2h3lIzgk5FWS5G', '15:42:38', 'Directeur Général', 'Directeur Général'),
(23, '92ec3d32', 'ST', '', '074213695', '', '', 'ST-50100', '../profilCard/67f6799f8e7b1.png', '09.04.2025', '$2y$10$vau.qmmQteyUrt1OFBQ8VegyFlsJs0cBQ191k/vU7cyDuIEzC6tO6', '15:43:59', 'Agent', 'Service Technique'),
(24, '49f16ccc', 'ANAC', '', '065231498', '', '', 'ANAC001', '../profilCard/67f679e4baf50.png', '09.04.2025', '$2y$10$3nRehVU6ZBNDNxfNm/8a/OXREpA/AR8J.kDXae0hiBmI3f1ua8cfS', '15:45:08', 'Consultant', 'ANAC'),
(25, 'e68a5759', 'Secretaire', '', '065231498', '', '', 'CS-000145', '../profilCard/67f67a2bba2db.png', '09.04.2025', '$2y$10$PPxrM46vJCqWLpc4sejEUual10gUObe1iV11uvWuzjdPphkNrgt2C', '15:46:19', 'Agent', 'Sécretariat'),
(26, '2268719a', 'Marie', 'MICKALA', '074000000', '', '2520', '02522', '../profilCard/68075947e33bd.png', '22.04.2025', '$2y$10$3M1jW4Z9FEA/t/Iw174GmOtfj8FCOVay6HLZZYE7yitpRX0bhANXi', '09:54:31', 'Chef de service', 'SCOP');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `personnels`
--
ALTER TABLE `personnels`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `personnels`
--
ALTER TABLE `personnels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
