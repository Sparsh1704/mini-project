-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2026 at 09:27 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `online_voting_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `last_login` datetime DEFAULT NULL,
  `login_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `email`, `last_login`, `login_count`) VALUES
(1, 'admin', '$2y$10$ixGcqEsO0iaaWIql4W.Ss.UMl92n37/N4UwsYL5yY3XVdxML7MNRe', 'sparshagrawal50495@gmail.com', '2026-04-28 14:46:14', 6);

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `name`) VALUES
(1, 'Candidate A'),
(2, 'Candidate B'),
(3, 'Candidate C'),
(4, 'Candidate D'),
(5, 'Candidate E');

-- --------------------------------------------------------

--
-- Table structure for table `eligible_voters`
--

CREATE TABLE `eligible_voters` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `surname` varchar(100) NOT NULL,
  `phone_no` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `voter_id_no` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `eligible_voters`
--

INSERT INTO `eligible_voters` (`id`, `name`, `surname`, `phone_no`, `dob`, `voter_id_no`, `email`) VALUES
(1, 'Sparah', 'Agrawal', '909-871-1837', '2004-04-17', '2303244', 'agrawalsparsh1704@gmail.com'),
(2, 'Sparsh1', 'Agrawal1', '626-712-9763', '2004-04-17', '2303245', 'agrawalsparsh69@gmail.com'),
(3, 'Sonali', 'Agnihotri', '977-023-6498', '2006-01-24', '2300239', 'en23it301095@medicaps.ac.in'),
(4, 'Drishti', 'Bundela', '831-955-7070', '2005-11-11', '0000001', 'en24it3t10001@medicaps.ac.in'),
(5, 'Yugank', 'Hammad', '930-164-3113', '2006-12-14', '0000002', 'en23it301120@medicaps.ac.in'),
(6, 'Sparsh2', 'Agrawal2', '977-023-6497', '2004-04-17', '0000003', 'en23it301097@medicaps.ac.in');

-- --------------------------------------------------------

--
-- Table structure for table `voters`
--

CREATE TABLE `voters` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `surname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `dob` date NOT NULL,
  `state` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `phone_no` varchar(20) NOT NULL,
  `voter_id_no` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `voted` int(11) DEFAULT 0,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `document_path` varchar(255) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `login_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `voters`
--

INSERT INTO `voters` (`id`, `name`, `surname`, `username`, `age`, `dob`, `state`, `city`, `phone_no`, `voter_id_no`, `email`, `password`, `voted`, `status`, `document_path`, `last_login`, `login_count`) VALUES
(1, 'Sparah', 'Agrawal', 'Sparsh1', 22, '2004-04-17', 'Madhya Pradesh', 'Shivpuri', '9098711837', '2303244', 'agrawalsparsh1704@gmail.com', '$2y$10$OkXv29YJUcAKaNbORyhpUe58.dMfd9GCiDuFYPy7WgmhpPcyR/SFe', 1, 'approved', 'uploads/doc_69efa2ea4a1e77.19842313.jpeg', '2026-04-28 14:51:41', 6),
(2, 'Sparsh2', 'Agrawal2', 'Sparsh2', 22, '2004-04-17', 'Madhya Pradesh', 'SHIVPARI', '9770236497', '0000003', 'en23it301097@medicaps.ac.in', '$2y$10$icnILFddPOzNpQxq/nZfH.695zVI0RGv1KYAPAAhIkPQHHGEfz08u', 0, 'approved', '', '2026-04-28 00:05:08', 1);

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `voter_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `voted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `voter_id`, `candidate_id`, `voted_at`) VALUES
(1, 1, 3, '2026-04-28 09:22:20');

-- --------------------------------------------------------

--
-- Table structure for table `voting_dates`
--

CREATE TABLE `voting_dates` (
  `id` int(11) NOT NULL,
  `voting_date` date NOT NULL,
  `results_enabled` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `voting_dates`
--

INSERT INTO `voting_dates` (`id`, `voting_date`, `results_enabled`) VALUES
(1, '2026-04-28', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `eligible_voters`
--
ALTER TABLE `eligible_voters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `voter_id_no` (`voter_id_no`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `voters`
--
ALTER TABLE `voters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `voter_id_no` (`voter_id_no`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `voter_id` (`voter_id`),
  ADD KEY `candidate_id` (`candidate_id`);

--
-- Indexes for table `voting_dates`
--
ALTER TABLE `voting_dates`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `eligible_voters`
--
ALTER TABLE `eligible_voters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `voters`
--
ALTER TABLE `voters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`voter_id`) REFERENCES `voters` (`id`),
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
