-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 27, 2026 at 10:34 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gestionconcour`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `cin` varchar(8) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mdp` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `cin`, `email`, `mdp`) VALUES
(1, '88888888', 'admin@example.com', '$2y$10$oRe0UkjNTn9qj6lqysKxtOZ9Spzhw90w3C89SlB7Qtje6whlsmjUK');

-- --------------------------------------------------------

--
-- Table structure for table `candidat`
--

CREATE TABLE `candidat` (
  `id` int NOT NULL,
  `cin` varchar(8) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `tel` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mdp` varchar(100) NOT NULL,
  `ddn` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `candidat`
--

INSERT INTO `candidat` (`id`, `cin`, `nom`, `prenom`, `tel`, `email`, `mdp`, `ddn`) VALUES
(2, '00000000', 'Test', 'User', '00000000', 'test.user@example.com', '$2y$10$Qvq/Ahsv1ECRa2BeuL6ziOKLMl/aj/fZGaD.S1DO/pMVr4oxrbrB.', '1995-01-16'),
(3, '12345678', 'Dupont', 'Jean', '20000001', 'jean.dupont@example.com', '$2y$10$Rhcn70H8WeEHBEETy9jX0uwEy0pPutjfr7hmuDBIejVyxc15FC0yS', '1995-05-12'),
(7, '11685416', 'Martin', 'Sophie', '20000002', 'sophie.martin@example.com', '$2y$10$LtA9aG2m6XfoZeYG7xDV5.bUySekfoGtf0wAnERdO9rSYEYXbLgjy', '1992-11-10'),
(8, '11679581', 'Bernard', 'Claire', '20000003', 'claire.bernard@example.com', '$2y$10$SE47u9sG5F8cibJpZsLbjeT6H8yvcmI3fZbujsGS57n8QrNw3FpvS', '1989-04-11'),
(9, '87654321', 'Moreau', 'Aida', '20000004', 'aida.moreau@example.com', '$2y$10$gz9yCFha/pYjoffcoCv3Ju4YTxfRnha45NiK13vlZ4LwvZcg.DTW.', '1980-10-11');

-- --------------------------------------------------------

--
-- Table structure for table `concours`
--

CREATE TABLE `concours` (
  `id` int NOT NULL,
  `titre` varchar(100) NOT NULL,
  `date_deb` date NOT NULL,
  `date_fin` date NOT NULL,
  `description` text NOT NULL,
  `admin_id` int NOT NULL,
  `societe` varchar(50) NOT NULL,
  `ministere` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dossier_candidat`
--

CREATE TABLE `dossier_candidat` (
  `id` int NOT NULL,
  `candidat_id` int NOT NULL,
  `specialite` varchar(50) NOT NULL,
  `date_diplome` date NOT NULL,
  `moy_1` decimal(10,2) NOT NULL,
  `moy_2` decimal(10,2) NOT NULL,
  `moy_3` decimal(10,2) DEFAULT NULL,
  `moy_bac` decimal(10,2) NOT NULL,
  `score` decimal(10,2) DEFAULT NULL,
  `diplome` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dossier_candidat`
--

INSERT INTO `dossier_candidat` (`id`, `candidat_id`, `specialite`, `date_diplome`, `moy_1`, `moy_2`, `moy_3`, `moy_bac`, `score`, `diplome`) VALUES
(8, 7, 'gestiondev', '2026-01-25', 13.00, 13.00, 14.00, 15.00, 0.00, 'Technologies de l\'Information');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `candidat`
--
ALTER TABLE `candidat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cin` (`cin`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `concours`
--
ALTER TABLE `concours`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `dossier_candidat`
--
ALTER TABLE `dossier_candidat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `candidat_id` (`candidat_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `candidat`
--
ALTER TABLE `candidat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `concours`
--
ALTER TABLE `concours`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dossier_candidat`
--
ALTER TABLE `dossier_candidat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `concours`
--
ALTER TABLE `concours`
  ADD CONSTRAINT `concours_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `dossier_candidat`
--
ALTER TABLE `dossier_candidat`
  ADD CONSTRAINT `dossier_candidat_ibfk_1` FOREIGN KEY (`candidat_id`) REFERENCES `candidat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
