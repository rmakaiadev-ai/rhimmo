-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : jeu. 18 sep. 2025 à 15:34
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `rh_immo`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `Id_admin` int(11) NOT NULL,
  `identifiant` varchar(150) DEFAULT NULL,
  `nom` varchar(150) DEFAULT NULL,
  `password` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`Id_admin`, `identifiant`, `nom`, `password`) VALUES
(1, 'user', 'Idiot', '69971');

-- --------------------------------------------------------

--
-- Structure de la table `intervenant`
--

CREATE TABLE `intervenant` (
  `id_inter` int(11) NOT NULL,
  `nom` varchar(150) DEFAULT NULL,
  `prenom` varchar(150) DEFAULT NULL,
  `matricule` varchar(150) DEFAULT NULL,
  `telephone` varchar(10) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `adresse` varchar(150) DEFAULT NULL,
  `ville` varchar(150) DEFAULT NULL,
  `code_postal` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `intervenant`
--

INSERT INTO `intervenant` (`id_inter`, `nom`, `prenom`, `matricule`, `telephone`, `email`, `adresse`, `ville`, `code_postal`) VALUES
(1, 'RONY', 'Juliane', 'RO101', '0744123369', 'ronyjuliane@yahoo.fr ', '122 av de Ecureils', 'Lyon', '69000'),
(2, 'BASTON', 'Kelly ', 'BA102', '0612364856', 'bastonkelly@gmail.com ', '327 rue des lapins ', 'Lyon', '69000'),
(3, 'TRELLY  ', 'Josiane', 'TRE103', ' 074512564', 'trellyjosiane@yahoo.fr', '18 av LÃ©on BLUM ', 'Lyon', '69000'),
(4, 'BIGARD', 'Martine ', 'BI104', '0644123377', ' bigardmartine@orange.fr', '24 impasseDuchamp  ', 'Lyon', '69000'),
(5, 'LUCAS', 'Carl', 'LU105', '0123456789', 'LC@gmail.com', '25 beach nord', 'Lyon', '69000');

-- --------------------------------------------------------

--
-- Structure de la table `intervention`
--

CREATE TABLE `intervention` (
  `Id_intervention` int(11) NOT NULL,
  `fk_Id_inter` int(11) NOT NULL,
  `fk_Id_lieu` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `intervention`
--

INSERT INTO `intervention` (`Id_intervention`, `fk_Id_inter`, `fk_Id_lieu`) VALUES
(1, 1, 2),
(6, 2, 1);

-- --------------------------------------------------------

--
-- Structure de la table `jour_inter`
--

CREATE TABLE `jour_inter` (
  `Id_jour` int(11) NOT NULL,
  `fk_Id_inter` int(11) NOT NULL,
  `lundi` tinyint(1) DEFAULT NULL,
  `mardi` tinyint(1) DEFAULT NULL,
  `mercredi` tinyint(1) DEFAULT NULL,
  `jeudi` tinyint(1) DEFAULT NULL,
  `vendredi` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `jour_inter`
--

INSERT INTO `jour_inter` (`Id_jour`, `fk_Id_inter`, `lundi`, `mardi`, `mercredi`, `jeudi`, `vendredi`) VALUES
(1, 1, 1, 0, 0, 1, 1),
(2, 2, 0, 1, 1, 0, 1),
(3, 3, 1, 0, 0, 1, 0),
(4, 4, 0, 1, 1, 0, 0);

-- --------------------------------------------------------

--
-- Structure de la table `lieu_intervention`
--

CREATE TABLE `lieu_intervention` (
  `Id_lieu` int(11) NOT NULL,
  `nom_local` varchar(150) DEFAULT NULL,
  `adresse_lieux` varchar(150) DEFAULT NULL,
  `cp_lieux` varchar(150) DEFAULT NULL,
  `ville_lieux` varchar(150) DEFAULT NULL,
  `code_acces` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `lieu_intervention`
--

INSERT INTO `lieu_intervention` (`Id_lieu`, `nom_local`, `adresse_lieux`, `cp_lieux`, `ville_lieux`, `code_acces`) VALUES
(1, 'Appartement Léon BLUM', '22 rue léon BLUM', 'Lyon', '69000', '1442A'),
(2, 'Appartement FRISSON', '24 av franche', 'Lyon', '69000', '1233B'),
(3, 'Appartement la SIESTA', '7 Impasse Dubonnet ', 'Lyon', '69000', '1412C'),
(4, 'Appartement COCO', '33 av des cocorico', 'Lyon', '69000', '224A');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Id_admin`);

--
-- Index pour la table `intervenant`
--
ALTER TABLE `intervenant`
  ADD PRIMARY KEY (`id_inter`);

--
-- Index pour la table `intervention`
--
ALTER TABLE `intervention`
  ADD PRIMARY KEY (`Id_intervention`),
  ADD KEY `fk_id` (`fk_Id_lieu`),
  ADD KEY `fk_id2` (`fk_Id_inter`);

--
-- Index pour la table `jour_inter`
--
ALTER TABLE `jour_inter`
  ADD PRIMARY KEY (`Id_jour`),
  ADD KEY `fk_id_inter` (`fk_Id_inter`);

--
-- Index pour la table `lieu_intervention`
--
ALTER TABLE `lieu_intervention`
  ADD PRIMARY KEY (`Id_lieu`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `Id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `intervenant`
--
ALTER TABLE `intervenant`
  MODIFY `id_inter` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `intervention`
--
ALTER TABLE `intervention`
  MODIFY `Id_intervention` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `jour_inter`
--
ALTER TABLE `jour_inter`
  MODIFY `Id_jour` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `lieu_intervention`
--
ALTER TABLE `lieu_intervention`
  MODIFY `Id_lieu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `intervention`
--
ALTER TABLE `intervention`
  ADD CONSTRAINT `fk_id` FOREIGN KEY (`fk_Id_lieu`) REFERENCES `lieu_intervention` (`Id_lieu`),
  ADD CONSTRAINT `fk_id2` FOREIGN KEY (`fk_Id_inter`) REFERENCES `intervenant` (`id_inter`);

--
-- Contraintes pour la table `jour_inter`
--
ALTER TABLE `jour_inter`
  ADD CONSTRAINT `fk_id_inter` FOREIGN KEY (`fk_Id_inter`) REFERENCES `intervenant` (`id_inter`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
