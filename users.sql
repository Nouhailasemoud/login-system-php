-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 21 avr. 2026 à 17:58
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
-- Base de données : `facebook`
--

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `contact` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `jour` int(2) NOT NULL,
  `mois` int(2) NOT NULL,
  `annee` int(4) NOT NULL,
  `genre` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom`, `prenom`, `contact`, `password`, `jour`, `mois`, `annee`, `genre`, `created_at`) VALUES
(1, 'saoud', 'aya', 'saoud@gmail.com', '$2y$10$zZ2rr3yQ.YMif.FOWgcDXOXFftPhWZyDKDcRA5bqEy97HxiSWgflm', 1, 1, 1970, 0, '2026-04-18 21:38:53'),
(2, 'semoud', 'oumaima', 'semoud@gmail.com', '$2y$10$4g517c9yHtWixsmArrilOeH4lemY2v/LWhJhhJbsOoV/oSwCmZlwm', 13, 8, 2003, 0, '2026-04-19 19:07:06'),
(3, 'berrada', 'nadin', 'nadin@gmail.com', '$2y$10$1kAHovXIfnqs4VRTFTPf1exN0F3Isnom7yV8AwkNYxZ7kWCWU9RU2', 9, 8, 2018, 0, '2026-04-19 21:44:37'),
(4, 'benjloun', 'mohamed', 'mohamed12@gmail.com', '$2y$10$VoX40dyCAJpXMAto5KOyCOxOP9fwUA8J7x6/pFHdXtmGphR61stP6', 14, 6, 1978, 0, '2026-04-19 21:49:31'),
(5, 'touba', 'nouhaila', 'nouhaila@gmail.com', '$2y$10$oCDy3Xg2SmMwu1jgsLsZb.ZMVB8ceA9Bb53Muq5qy.8BT9tGC36M2', 15, 9, 2009, 0, '2026-04-19 21:54:50'),
(6, 'bendida', 'zakaria', 'zakaria@gmail.com', '$2y$10$ZaKS1chRYvENM9wfyDU1SuLUWyZZynehMcW4bTqt/5Hai6Ej9jMN6', 11, 1, 2000, 0, '2026-04-20 08:10:25'),
(7, 'benani', 'omar', 'benani@gmail.com', '$2y$10$pFj36uVvZE/M7j35N5YELO/6wIXimt3zWp7pPaHGXhBwyyZiZcwhC', 21, 4, 2000, 0, '2026-04-20 08:47:04'),
(8, 'semoud', 'nouhaila', 'semoud@gmail.com', '$2y$10$8i1FjVb1FKweanBXCb34Gulf6zeEOuNtMXJ7VNnk5dWObyEs3nlQy', 11, 7, 1974, 0, '2026-04-20 16:22:03'),
(9, 'saouri', 'said', 'said45@gmail.com', '$2y$10$pT1bPekfc1DrFr8SUiNaeeJmfWtCFsSrmMUghhDggo6hJXFmuYAvK', 11, 7, 1974, 0, '2026-04-20 22:31:18'),
(10, 'Taoubali', 'Salma', 'salma2002@gmail.com', '$2y$10$93rGOAKIg4s7.Og6grYFnuUDyFuy02xrN1XhR4iuSzEcKMeiaYiuy', 15, 10, 1974, 0, '2026-04-20 22:33:52'),
(11, 'nassif', 'youssef', 'youssef@gmail.com', '$2y$10$7F5DUlY9jSvo8bDOM7jYK.Y/whB81qfNx.vquO6UvzBajufWj5ubW', 9, 10, 1971, 0, '2026-04-20 23:08:07'),
(12, 'saffir', 'imane', 'saffirimane@gmail.com', '$2y$10$SsygCj8tXEmrDCtjpklWauYY3.bOmbE5P6wl52VL.Lzs51XAkET0q', 7, 1, 1997, 0, '2026-04-20 23:15:19'),
(13, 'sahari', 'oualid', 'oualid@gmail.com', '$2y$10$mpAyYlPDGWoetvIEaTGrGu/CcP8TbNuxKy2QAYTQLLXCnaPVrLmT2', 1, 1, 1970, 0, '2026-04-21 00:24:41'),
(14, 'ouardi', 'manal', 'manal@gmail.com', '$2y$10$XDjUh.9bF0I.zNu4o08vY.licRR.sDRqiYdalFfF6DxjxlE5o65RK', 1, 1, 1970, 0, '2026-04-21 13:41:31'),
(15, 'sais', 'douaa', 'douaa@gmail.com', '$2y$10$t72b323q2dr5Dmrg4KDLz.SplxoltleL3OiaApf/1hGht.T5ujcGq', 1, 1, 1970, 1, '2026-04-21 15:35:36');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
  