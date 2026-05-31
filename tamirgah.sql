-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 23, 2025 at 09:19 AM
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
-- Database: `tamirgah`
--

-- --------------------------------------------------------

--
-- Table structure for table `darkhasttamir`
--

CREATE TABLE `darkhasttamir` (
  `darkhast_id` int(11) NOT NULL,
  `tarikh_sabt` date NOT NULL,
  `vaziat` varchar(50) NOT NULL,
  `tozihat` varchar(50) DEFAULT NULL,
  `shomare_personeli` varchar(50) DEFAULT NULL,
  `shomare_shasi` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `darkhasttamir`
--

INSERT INTO `darkhasttamir` (`darkhast_id`, `tarikh_sabt`, `vaziat`, `tozihat`, `shomare_personeli`, `shomare_shasi`) VALUES
(9, '1404-12-09', 'ثبت اولیه', 'be hamrah otaghbar', '401142291', '2058372711'),
(10, '1404-11-12', 'در حال تعمیر', '', '401142291', '301253327'),
(11, '1404-11-09', 'تکمیل شده', '', '401142291', '33245894356'),
(12, '1404-09-12', 'تکمیل شده', '', '401142292', '42424253455');

-- --------------------------------------------------------

--
-- Table structure for table `darkhast_khedmat`
--

CREATE TABLE `darkhast_khedmat` (
  `darkhast_id` int(11) NOT NULL,
  `khedmat_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `darkhast_khedmat`
--

INSERT INTO `darkhast_khedmat` (`darkhast_id`, `khedmat_id`) VALUES
(9, 9),
(10, 7),
(11, 6),
(11, 8),
(12, 8);

-- --------------------------------------------------------

--
-- Table structure for table `faktor`
--

CREATE TABLE `faktor` (
  `faktor_id` int(11) NOT NULL,
  `darkhast_id` int(11) DEFAULT NULL,
  `gheymat_kol` varchar(50) NOT NULL,
  `takhfif` varchar(50) DEFAULT NULL,
  `tarikh_sodor` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faktor`
--

INSERT INTO `faktor` (`faktor_id`, `darkhast_id`, `gheymat_kol`, `takhfif`, `tarikh_sodor`) VALUES
(3, 11, '20000000', '100000', '1404-11-12'),
(4, 12, '10000000', '100000', '1404-12-01');

-- --------------------------------------------------------

--
-- Table structure for table `ghate`
--

CREATE TABLE `ghate` (
  `ghate_id` int(11) NOT NULL,
  `nam_ghate` varchar(50) NOT NULL,
  `gheymat` varchar(50) NOT NULL,
  `mojoodi_anbar` int(11) NOT NULL,
  `khedmat_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ghate`
--

INSERT INTO `ghate` (`ghate_id`, `nam_ghate`, `gheymat`, `mojoodi_anbar`, `khedmat_id`) VALUES
(3, 'gear', '100000', 10, 8),
(4, 'lent tormoz', '5000000', 8, 9),
(5, 'batone', '2000000', 2, 6),
(6, 'separ jelo', '500000', 2, 9),
(7, 'fiuz', '100000', 20, 7);

-- --------------------------------------------------------

--
-- Table structure for table `khedmat`
--

CREATE TABLE `khedmat` (
  `khedmat_id` int(11) NOT NULL,
  `onvan` varchar(50) NOT NULL,
  `gheymat` varchar(50) NOT NULL,
  `modat_zaman` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `khedmat`
--

INSERT INTO `khedmat` (`khedmat_id`, `onvan`, `gheymat`, `modat_zaman`) VALUES
(6, 'rang o batone', '5000000', '1d'),
(7, 'sim keshi dakheli', '100000000', '15h'),
(8, 'gearbox', '150000000', '2d'),
(9, 'achar keshi', '20000000', '10h');

-- --------------------------------------------------------

--
-- Table structure for table `khodro`
--

CREATE TABLE `khodro` (
  `shomare_shasi` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `rang` varchar(50) DEFAULT NULL,
  `pelak` varchar(50) NOT NULL,
  `sal_tolid` varchar(50) DEFAULT NULL,
  `noe_sookht` varchar(50) DEFAULT NULL,
  `moshtari_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `khodro`
--

INSERT INTO `khodro` (`shomare_shasi`, `model`, `rang`, `pelak`, `sal_tolid`, `noe_sookht`, `moshtari_id`) VALUES
('2058372711', 'kamiyon911', 'sabz', '38A2145', '1375', 'gazoil', 10),
('301253327', '206 tu5', 'sefid', '29G1986', '1380', 'benzin', 8),
('33245894356', 'taxi', 'zard', '43T2596', '1395', 'benzin', 11),
('42424253455', 'BMW', 'Meshki', '48H3765', '1402', 'benzin', 12);

-- --------------------------------------------------------

--
-- Table structure for table `moshtari`
--

CREATE TABLE `moshtari` (
  `moshtari_id` int(11) NOT NULL,
  `shoql` varchar(50) DEFAULT NULL,
  `codemelli` varchar(20) DEFAULT NULL,
  `nam_khanvadegi` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `moshtari`
--

INSERT INTO `moshtari` (`moshtari_id`, `shoql`, `codemelli`, `nam_khanvadegi`) VALUES
(8, 'karmand', '037217767', 'mohamadi'),
(10, 'doctor', '213214452', 'asghari'),
(11, 'vakil', '463721727', 'mohammadzadeh'),
(12, 'parastar', '218463724', 'raminfar');

-- --------------------------------------------------------

--
-- Table structure for table `nam_afrad`
--

CREATE TABLE `nam_afrad` (
  `codemelli` varchar(20) NOT NULL,
  `nam` varchar(50) NOT NULL,
  `nam_khanvadegi` varchar(50) NOT NULL,
  `shomare_tamas` varchar(20) DEFAULT NULL,
  `sen` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nam_afrad`
--

INSERT INTO `nam_afrad` (`codemelli`, `nam`, `nam_khanvadegi`, `shomare_tamas`, `sen`) VALUES
('037217767', 'ali', 'mohamadi', '09358384772', 45),
('213214452', 'samyar', 'asghari', '0910876754', 32),
('216483338', 'mohammad ali', 'porsaeedy', '09103737721', 21),
('218463724', 'saeed', 'raminfar', '093038727217', 39),
('401123273', 'mohammad', 'ahmadi', '09902919192', 54),
('463721727', 'raha', 'mohammadzadeh', '09103929292', 30);

-- --------------------------------------------------------

--
-- Table structure for table `taamirkar`
--

CREATE TABLE `taamirkar` (
  `shomare_personeli` varchar(50) NOT NULL,
  `takhasos` varchar(50) DEFAULT NULL,
  `sabeqe_kari` varchar(50) DEFAULT NULL,
  `sath_dastresi` varchar(50) DEFAULT NULL,
  `codemelli` varchar(20) DEFAULT NULL,
  `nam_khanvadegi` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `taamirkar`
--

INSERT INTO `taamirkar` (`shomare_personeli`, `takhasos`, `sabeqe_kari`, `sath_dastresi`, `codemelli`, `nam_khanvadegi`) VALUES
('401142291', 'mechanic', '14', 'Admin', '216483338', 'porsaeedy'),
('401142292', 'safkari', '20', 'User', '401123273', 'ahmadi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `darkhasttamir`
--
ALTER TABLE `darkhasttamir`
  ADD PRIMARY KEY (`darkhast_id`),
  ADD KEY `shomare_personeli` (`shomare_personeli`),
  ADD KEY `shomare_shasi` (`shomare_shasi`);

--
-- Indexes for table `darkhast_khedmat`
--
ALTER TABLE `darkhast_khedmat`
  ADD PRIMARY KEY (`darkhast_id`,`khedmat_id`),
  ADD KEY `khedmat_id` (`khedmat_id`);

--
-- Indexes for table `faktor`
--
ALTER TABLE `faktor`
  ADD PRIMARY KEY (`faktor_id`),
  ADD KEY `darkhast_id` (`darkhast_id`);

--
-- Indexes for table `ghate`
--
ALTER TABLE `ghate`
  ADD PRIMARY KEY (`ghate_id`),
  ADD KEY `khedmat_id` (`khedmat_id`);

--
-- Indexes for table `khedmat`
--
ALTER TABLE `khedmat`
  ADD PRIMARY KEY (`khedmat_id`);

--
-- Indexes for table `khodro`
--
ALTER TABLE `khodro`
  ADD PRIMARY KEY (`shomare_shasi`),
  ADD UNIQUE KEY `pelak` (`pelak`),
  ADD KEY `moshtari_id` (`moshtari_id`);

--
-- Indexes for table `moshtari`
--
ALTER TABLE `moshtari`
  ADD PRIMARY KEY (`moshtari_id`),
  ADD KEY `fk_moshtari_namafrad` (`codemelli`,`nam_khanvadegi`);

--
-- Indexes for table `nam_afrad`
--
ALTER TABLE `nam_afrad`
  ADD PRIMARY KEY (`codemelli`,`nam_khanvadegi`);

--
-- Indexes for table `taamirkar`
--
ALTER TABLE `taamirkar`
  ADD PRIMARY KEY (`shomare_personeli`),
  ADD KEY `fk_taamirkar_namafrad` (`codemelli`,`nam_khanvadegi`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `darkhasttamir`
--
ALTER TABLE `darkhasttamir`
  MODIFY `darkhast_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `faktor`
--
ALTER TABLE `faktor`
  MODIFY `faktor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ghate`
--
ALTER TABLE `ghate`
  MODIFY `ghate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `khedmat`
--
ALTER TABLE `khedmat`
  MODIFY `khedmat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `moshtari`
--
ALTER TABLE `moshtari`
  MODIFY `moshtari_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `darkhasttamir`
--
ALTER TABLE `darkhasttamir`
  ADD CONSTRAINT `darkhasttamir_ibfk_1` FOREIGN KEY (`shomare_personeli`) REFERENCES `taamirkar` (`shomare_personeli`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `darkhasttamir_ibfk_2` FOREIGN KEY (`shomare_shasi`) REFERENCES `khodro` (`shomare_shasi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `darkhast_khedmat`
--
ALTER TABLE `darkhast_khedmat`
  ADD CONSTRAINT `darkhast_khedmat_ibfk_1` FOREIGN KEY (`darkhast_id`) REFERENCES `darkhasttamir` (`darkhast_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `darkhast_khedmat_ibfk_2` FOREIGN KEY (`khedmat_id`) REFERENCES `khedmat` (`khedmat_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `faktor`
--
ALTER TABLE `faktor`
  ADD CONSTRAINT `faktor_ibfk_1` FOREIGN KEY (`darkhast_id`) REFERENCES `darkhasttamir` (`darkhast_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `ghate`
--
ALTER TABLE `ghate`
  ADD CONSTRAINT `ghate_ibfk_1` FOREIGN KEY (`khedmat_id`) REFERENCES `khedmat` (`khedmat_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `khodro`
--
ALTER TABLE `khodro`
  ADD CONSTRAINT `khodro_ibfk_1` FOREIGN KEY (`moshtari_id`) REFERENCES `moshtari` (`moshtari_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `moshtari`
--
ALTER TABLE `moshtari`
  ADD CONSTRAINT `fk_moshtari_namafrad` FOREIGN KEY (`codemelli`,`nam_khanvadegi`) REFERENCES `nam_afrad` (`codemelli`, `nam_khanvadegi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `taamirkar`
--
ALTER TABLE `taamirkar`
  ADD CONSTRAINT `fk_taamirkar_namafrad` FOREIGN KEY (`codemelli`,`nam_khanvadegi`) REFERENCES `nam_afrad` (`codemelli`, `nam_khanvadegi`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
