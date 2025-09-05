-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 05 sep. 2025 à 17:25
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `motus`


--

-- --------------------------------------------------------

--
-- Structure de la table `scores_best`
--

CREATE TABLE `scores_best` (
  `user_id` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `best_score` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `scores_best`
--

INSERT INTO `scores_best` (`user_id`, `level`, `best_score`, `updated_at`) VALUES
(1, 1, 60, '2025-09-05 11:27:16'),
(1, 2, 100, '2025-09-05 14:16:53'),
(1, 3, 90, '2025-09-05 15:13:48');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `max_level` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`, `max_level`) VALUES
(1, 'Maxime', '$2y$10$U/0cjXxWzigLDyPRH4/1k.VtfS82JtaQZmtfT6v/YAhhtWMn8/xC2', '2025-09-05 10:15:45', 4),
(4, 'Jean', '$2y$10$ieFQhyokU3dCCVNlV4X8VuOb4d6ErPOPhVFsZJY1daZPjpjtk7RV2', '2025-09-05 15:20:18', 1);

-- --------------------------------------------------------

--
-- Structure de la table `words`
--

CREATE TABLE `words` (
  `id` int(11) NOT NULL,
  `word` varchar(20) NOT NULL,
  `level` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `words`
--

INSERT INTO `words` (`id`, `word`, `level`) VALUES
(19, 'LUNE', 1),
(20, 'CHAT', 1),
(21, 'MIEL', 1),
(22, 'ROSE', 1),
(23, 'PORT', 1),
(24, 'TABLE', 2),
(25, 'POMME', 2),
(26, 'LIVRE', 2),
(27, 'NAGER', 2),
(28, 'RIVET', 2),
(29, 'SOURIS', 3),
(30, 'MAISON', 3),
(31, 'CHEVAL', 3),
(32, 'TROIS', 3),
(33, 'FORET', 3),
(34, 'TOMATE', 4),
(35, 'JARDIN', 4),
(36, 'BANANE', 4),
(37, 'OISEAU', 4),
(38, 'BOUTON', 4),
(39, 'VOYAGE', 5),
(40, 'COUTEAU', 5),
(41, 'STATUE', 5),
(42, 'LECTEUR', 5),
(43, 'ORANGE', 5),
(44, 'ANIMAUX', 6),
(45, 'SOLDATS', 6),
(46, 'PAYSAGE', 6),
(47, 'LUMIERE', 6),
(48, 'MONSTRE', 6),
(49, 'HORIZON', 7),
(50, 'MARCHAND', 7),
(51, 'DESSINS', 7),
(52, 'POUSSINS', 7),
(53, 'SOURNOIS', 7),
(54, 'MUSICIEN', 8),
(55, 'INVENTER', 8),
(56, 'COURONNE', 8),
(57, 'TRIANGLE', 8),
(58, 'CHALEUREUX', 8),
(59, 'ABRICOTIER', 9),
(60, 'CROCODILE', 9),
(61, 'CHOCOLATS', 9),
(62, 'ORDINATEUR', 9),
(63, 'EXPLORATEUR', 9),
(64, 'ASTRONAUTES', 10),
(65, 'PHOTOGRAPHIE', 10),
(66, 'CROISSANTERIE', 10),
(67, 'MAGNIFIQUE', 10),
(68, 'ELECTRICIEN', 10);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `scores_best`
--
ALTER TABLE `scores_best`
  ADD PRIMARY KEY (`user_id`,`level`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Index pour la table `words`
--
ALTER TABLE `words`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `words`
--
ALTER TABLE `words`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `scores_best`
--
ALTER TABLE `scores_best`
  ADD CONSTRAINT `scores_best_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;