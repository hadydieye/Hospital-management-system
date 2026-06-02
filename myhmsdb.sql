-- phpMyAdmin SQL Dump
-- version 4.8.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 16, 2020 at 02:34 AM
-- Server version: 10.1.31-MariaDB
-- PHP Version: 7.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `myhmsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admintb`
--

CREATE TABLE `admintb` (
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admintb`
--

INSERT INTO `admintb` (`username`, `password`) VALUES
('admin', '$2y$12$sFXZGhevBvM370pRwbVWAOaCzk7Z0nWmITjhfWjZuA5fy9oDzP0oq');

-- --------------------------------------------------------

--
-- Table structure for table `appointmenttb`
--

CREATE TABLE `appointmenttb` (
  `pid` int(11) NOT NULL,
  `ID` int(11) NOT NULL,
  `fname` varchar(20) NOT NULL,
  `lname` varchar(20) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `doctor` varchar(30) NOT NULL,
  `docFees` int(5) NOT NULL,
  `appdate` date NOT NULL,
  `apptime` time NOT NULL,
  `userStatus` int(5) NOT NULL,
  `doctorStatus` int(5) NOT NULL,
  `payment` varchar(20) NOT NULL DEFAULT 'unpaid'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `appointmenttb`
--

INSERT INTO `appointmenttb` (`pid`, `ID`, `fname`, `lname`, `gender`, `email`, `contact`, `doctor`, `docFees`, `appdate`, `apptime`, `userStatus`, `doctorStatus`, `payment`) VALUES
(4, 1, 'Kadiatou', 'Camara', 'féminin', 'kadiatou.camara@email.gn', '+224625678901', 'Mamadou', 50000, '2024-01-15', '10:00:00', 1, 1, 'unpaid'),
(1, 2, 'Mamadou', 'Diallo', 'masc', 'mamadou.diallo@email.gn', '+224622334455', 'Aissatou', 75000, '2024-02-20', '10:00:00', 1, 1, 'paid'),
(6, 3, 'Fatoumata', 'Diallo', 'féminin', 'fatoumata.diallo@email.gn', '+224627890123', 'Sekou', 150000, '2024-03-10', '10:00:00', 1, 1, 'unpaid'),
(9, 4, 'Ibrahima Sory', 'Sylla', 'masc', 'ibrahima.sylla@email.gn', '+224630123456', 'Fatoumata', 100000, '2024-04-05', '10:00:00', 1, 1, 'paid'),
(2, 5, 'Aminata', 'Bah', 'féminin', 'aminata.bah@email.gn', '+224623456789', 'Ibrahima', 50000, '2024-05-12', '10:00:00', 1, 1, 'unpaid'),
(8, 6, 'Mariam', 'Keïta', 'féminin', 'mariam.keita@email.gn', '+224629012345', 'Mariam', 75000, '2024-06-18', '10:00:00', 1, 1, 'paid'),
(11, 7, 'Boubacar', 'Yattara', 'masc', 'boubacar.yattara@email.gn', '+224632345678', 'Oumar', 50000, '2024-07-22', '10:00:00', 1, 1, 'unpaid'),
(3, 8, 'Souleymane', 'Keïta', 'masc', 'souleymane.keita@email.gn', '+224624567890', 'Kadiatou', 150000, '2024-08-30', '10:00:00', 1, 1, 'unpaid'),
(5, 9, 'Moussa', 'Konaté', 'masc', 'moussa.konate@email.gn', '+224626789012', 'Mamadou', 50000, '2024-09-14', '14:00:00', 1, 1, 'paid'),
(7, 10, 'Alpha Oumar', 'Barry', 'masc', 'alpha.barry@email.gn', '+224628901234', 'Sekou', 150000, '2024-10-25', '15:00:00', 1, 1, 'unpaid'),
(10, 11, 'Aïssatou', 'Diallo', 'féminin', 'aissatou.diallo@email.gn', '+224631234567', 'Fatoumata', 100000, '2024-11-08', '11:00:00', 1, 1, 'paid');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `name` varchar(30) NOT NULL,
  `email` text NOT NULL,
  `contact` varchar(15) NOT NULL,
  `message` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`name`, `email`, `contact`, `message`) VALUES
('Mamadou Sylla', 'mamadou.sylla@email.gn', '+224622334400', 'Excellent service medical ! Je recommande vivement cet hopital.'),
('Fatoumata Barry', 'fatoumata.barry@email.gn', '+224623456700', 'Merci pour les soins prodigues a mon enfant. Le personnel est tres attentionne.'),
('Sekou Toure', 'sekou.toure@email.gn', '+224624567800', 'Service rapide et professionnel. Je suis tres satisfait.'),
('Aissatou Camara', 'aissatou.camara@email.gn', '+224625678900', 'Les medecins sont competents et a l ecoute. Merci !'),
('Ibrahima Diallo', 'ibrahima.diallo@email.gn', '+224626789000', 'Tres bonne experience. L hopital est bien equipe.'),
('Mariam Bah', 'mariam.bah@email.gn', '+224627890100', 'Un grand merci a toute l equipe medicale pour leur devouement.'),
('Oumar Keita', 'oumar.keita@email.gn', '+224628901200', 'Consultation a distance tres pratique. Merci pour ce service.'),
('Kadiatou Sylla', 'kadiatou.sylla@email.gn', '+224629012300', 'Tout le personnel est sympathique et professionnel. Bravo !');

-- --------------------------------------------------------

--
-- Table structure for table `doctb`
--

CREATE TABLE `doctb` (
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(50) NOT NULL,
  `spec` varchar(50) NOT NULL,
  `docFees` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `doctb`
--

INSERT INTO `doctb` (`username`, `password`, `email`, `spec`, `docFees`) VALUES
('Mamadou', '$2y$12$Q8B6y0wbM9hLu7.Dx99kYuxp9wpO8wzO2mFKEhKUwn3S1iRVLRSTa', 'mamadou.diallo@smarthospital.gn', 'Medecine Generale', 50000),
('Aissatou', '$2y$12$qNfic2uqdOOrwI7P/DxdA.RqtkBbLlmXPYhgMlyFhk.PN/LeKAOHe', 'aissatou.bah@smarthospital.gn', 'Pediatrie', 75000),
('Sekou', '$2y$12$wmxnhjAJRIZQTaVVY9aOoedhRADxGxAn.Qt1nfguxo0jINMkU/Ah.', 'sekou.camara@smarthospital.gn', 'Cardiologie', 150000),
('Fatoumata', '$2y$12$1mW4gUsAkZzt8JRUDiMh8.l.B9f8n6vMSQTULbndkKlYjTZHlDAzu', 'fatoumata.sidibe@smarthospital.gn', 'Maternite / Gynecologie', 100000),
('Ibrahima', '$2y$12$pKwbul49loKaaxtkVrI76O23EkvmGXnNN7lEiZECc/6FoQQY3tEQe', 'ibrahima.konate@smarthospital.gn', 'Paludologie', 50000),
('Mariam', '$2y$12$4PWzLfi.ndsLiPng8KPk8enQjfxs85CFa5.uM2BSOHnDG7lNilHc2', 'mariam.soumah@smarthospital.gn', 'Pediatrie', 75000),
('Oumar', '$2y$12$9zXToK9cldsxB0CQt8DcxuEMLivHp1E2IDh2mG5d5uCBIRz4Ft8ze', 'oumar.sylla@smarthospital.gn', 'Medecine Generale', 50000),
('Kadiatou', '$2y$12$emOG5KIDd0fmW3lqk87lMu/H0I62OeQotNIsdZs42XrjFJqllWMcu', 'kadiatou.diallo@smarthospital.gn', 'Cardiologie', 150000);

-- --------------------------------------------------------

--
-- Table structure for table `patreg`
--

CREATE TABLE `patreg` (
  `pid` int(11) NOT NULL,
  `fname` varchar(20) NOT NULL,
  `lname` varchar(20) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `cpassword` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `patreg`
--

INSERT INTO `patreg` (`pid`, `fname`, `lname`, `gender`, `email`, `contact`, `password`, `cpassword`) VALUES
(1, 'Mamadou', 'Diallo', 'masc', 'mamadou.diallo@email.gn', '+224622334455', '$2y$12$xQVfYmc.PFMM2dkTVvnb7OcgENITPsWH72aUtCbn6gfUayfvnvIs.', '$2y$12$xQVfYmc.PFMM2dkTVvnb7OcgENITPsWH72aUtCbn6gfUayfvnvIs.'),
(2, 'Aminata', 'Bah', 'féminin', 'aminata.bah@email.gn', '+224623456789', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m'),
(3, 'Souleymane', 'Keïta', 'masc', 'souleymane.keita@email.gn', '+224624567890', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m'),
(4, 'Kadiatou', 'Camara', 'féminin', 'kadiatou.camara@email.gn', '+224625678901', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m'),
(5, 'Moussa', 'Konaté', 'masc', 'moussa.konate@email.gn', '+224626789012', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m'),
(6, 'Fatoumata', 'Diallo', 'féminin', 'fatoumata.diallo@email.gn', '+224627890123', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m'),
(7, 'Alpha Oumar', 'Barry', 'masc', 'alpha.barry@email.gn', '+224628901234', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m'),
(8, 'Mariam', 'Keïta', 'féminin', 'mariam.keita@email.gn', '+224629012345', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m'),
(9, 'Ibrahima Sory', 'Sylla', 'masc', 'ibrahima.sylla@email.gn', '+224630123456', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m'),
(10, 'Aïssatou', 'Diallo', 'féminin', 'aissatou.diallo@email.gn', '+224631234567', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m'),
(11, 'Boubacar', 'Yattara', 'masc', 'boubacar.yattara@email.gn', '+224632345678', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m', '$2y$12$ZoBSt8goHP70ANrHN1j.T./KPFBFvAUkylomXJkYh2dHP3xANdN.m');

-- --------------------------------------------------------

--
-- Table structure for table `prestb`
--

CREATE TABLE `prestb` (
  `doctor` varchar(50) NOT NULL,
  `pid` int(11) NOT NULL,
  `ID` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `appdate` date NOT NULL,
  `apptime` time NOT NULL,
  `disease` varchar(250) NOT NULL,
  `allergy` varchar(250) NOT NULL,
  `prescription` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `prestb`
--

INSERT INTO `prestb` (`doctor`, `pid`, `ID`, `fname`, `lname`, `appdate`, `apptime`, `disease`, `allergy`, `prescription`) VALUES
('Mamadou', 4, 1, 'Kadiatou', 'Camara', '2024-01-15', '10:00:00', 'Paludisme (malaria)', 'Aucune', 'Traitement antipaludeen : arteminisine-combination therapy pendant 3 jours'),
('Aissatou', 1, 2, 'Mamadou', 'Diallo', '2024-02-20', '10:00:00', 'Fievre severe', 'Penicilline', 'Paracetamol 500mg, 1 comprime toutes les 6 heures pendant 5 jours'),
('Sekou', 6, 3, 'Fatoumata', 'Diallo', '2024-03-10', '10:00:00', 'Hypertension arterielle', 'Aucune', 'Amlodipine 5mg, 1 comprime par jour. Regime pauvre en sel.'),
('Fatoumata', 9, 4, 'Ibrahima Sory', 'Sylla', '2024-04-05', '10:00:00', 'Consultation prenatale', 'Aucune', 'Supplementation en fer et acide folique. Repos et hydratation.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointmenttb`
--
ALTER TABLE `appointmenttb`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `patreg`
--
ALTER TABLE `patreg`
  ADD PRIMARY KEY (`pid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointmenttb`
--
ALTER TABLE `appointmenttb`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `patreg`
--
ALTER TABLE `patreg`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
