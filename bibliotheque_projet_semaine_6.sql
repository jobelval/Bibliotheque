-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 07, 2025 at 09:58 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bibliotheque_projet_semaine_6`
--

-- --------------------------------------------------------

--
-- Table structure for table `lecteurs`
--

CREATE TABLE `lecteurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `lecteurs`
--

INSERT INTO `lecteurs` (`id`, `nom`, `prenom`, `email`) VALUES
(2, 'Martin', 'Pierre', 'pierre.martin@email.com'),
(5, 'Raphael', 'Withmay', 'withmay.raphael@gmail.com'),
(6, 'BELVAL', 'Johnsley', 'belvaljohnsley@gmail.com'),
(7, 'Raphael', 'Roldy', 'roldyraphael@gmail.com'),
(8, 'Jean', 'Loucerie', 'louceriejean@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `liste_lecture`
--

CREATE TABLE `liste_lecture` (
  `id` int(11) NOT NULL,
  `id_livre` int(11) NOT NULL,
  `id_lecteur` int(11) NOT NULL,
  `date_emprunt` date NOT NULL,
  `date_retour` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `liste_lecture`
--

INSERT INTO `liste_lecture` (`id`, `id_livre`, `id_lecteur`, `date_emprunt`, `date_retour`) VALUES
(9, 1, 6, '2025-09-06', '2025-10-06'),
(13, 5, 5, '2025-09-07', '2025-10-07');

-- --------------------------------------------------------

--
-- Table structure for table `livres`
--

CREATE TABLE `livres` (
  `id` int(11) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `auteur` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `maison_edition` varchar(100) NOT NULL,
  `nombre_exemplaire` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `livres`
--

INSERT INTO `livres` (`id`, `titre`, `auteur`, `description`, `maison_edition`, `nombre_exemplaire`) VALUES
(1, 'L\'Étranger', 'Albert Camus', 'Meursault, le héros de ce roman, apprend la mort de sa mère. Il va porter le deuil avec indifférence.', 'Gallimard', 4),
(2, '1984', 'George Orwell', 'Dans une société totalitaire, Winston Smith tente de échapper à la surveillance omniprésente de Big Brother.', 'Penguin Books', 10),
(3, 'Reyisi', 'Danil Breus', '', 'Edison', 2),
(5, 'Le Petit Prince', 'Antoine de Saint-Exupéry', 'Conte poétique et philosophique sur l’amitié et la découverte du monde.', 'Éditions Gallimard Jeunesse', 4),
(8, 'Les Misérables', 'Danil Breus', 'Fresque sociale et historique du XIXe siècle, centrée sur Jean Valjean.', 'Hachette', 4),
(10, 'La Condition Humaine', 'André Malraux', '', 'Gallimard', 20),
(11, 'La Divine Comédie', 'Dante Alighieri', 'Chef-d&amp;#039;œuvre de la littérature italienne médiévale, voyage dans l’Enfer, le Purgatoire et le Paradis dans le ciel.', 'Mondadori', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `lecteurs`
--
ALTER TABLE `lecteurs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `liste_lecture`
--
ALTER TABLE `liste_lecture`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `livres`
--
ALTER TABLE `livres`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `lecteurs`
--
ALTER TABLE `lecteurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `liste_lecture`
--
ALTER TABLE `liste_lecture`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `livres`
--
ALTER TABLE `livres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
