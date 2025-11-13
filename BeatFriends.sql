-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:8889
-- Généré le : jeu. 13 nov. 2025 à 09:19
-- Version du serveur : 8.0.40
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `BeatFriends`
--

-- --------------------------------------------------------

--
-- Structure de la table `Artiste`
--

CREATE TABLE `Artiste` (
  `id_utilisateur` int NOT NULL,
  `nom_scene` varchar(50) NOT NULL,
  `style_artistique` varchar(50) DEFAULT NULL,
  `biographie` varchar(500) DEFAULT NULL,
  `lien_deezer` varchar(150) DEFAULT NULL,
  `lien_spotify` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Artiste`
--

INSERT INTO `Artiste` (`id_utilisateur`, `nom_scene`, `style_artistique`, `biographie`, `lien_deezer`, `lien_spotify`) VALUES
(12, 'ATEEZ', 'K-pop', 'ATEEZ is a South Korean boy band formed by KQ Entertainment in 2018.', 'https://link.deezer.com/s/31qvGRZQCjDLt5YsEa6sD', 'https://open.spotify.com/artist/68KmkJeZGfwe1OUaivBa2L?si=WAhutk_aQqe9BHzZ31lAvg');

-- --------------------------------------------------------

--
-- Structure de la table `Commentaire`
--

CREATE TABLE `Commentaire` (
  `id_commentaire` int NOT NULL,
  `id_publication` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `contenu` text NOT NULL,
  `date_commentaire` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Commentaire`
--

INSERT INTO `Commentaire` (`id_commentaire`, `id_publication`, `id_utilisateur`, `contenu`, `date_commentaire`) VALUES
(1, 6, 7, 'is it shrek ?!', '2025-10-25 21:19:42'),
(3, 4, 7, 'coucou !', '2025-10-26 14:26:21');

-- --------------------------------------------------------

--
-- Structure de la table `EtreAmis`
--

CREATE TABLE `EtreAmis` (
  `id_utilisateur1` int NOT NULL,
  `id_utilisateur2` int NOT NULL,
  `statut` enum('en_attente','ami','bloque') DEFAULT 'en_attente',
  `date_relation` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `LikeCommentaire`
--

CREATE TABLE `LikeCommentaire` (
  `id_utilisateur` int NOT NULL,
  `id_commentaire` int NOT NULL,
  `date_like` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `LikePublication`
--

CREATE TABLE `LikePublication` (
  `id_like` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `id_publication` int NOT NULL,
  `date_like` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `LikePublication`
--

INSERT INTO `LikePublication` (`id_like`, `id_utilisateur`, `id_publication`, `date_like`) VALUES
(1, 7, 1, '2025-10-25 19:35:39'),
(8, 7, 2, '2025-10-25 19:41:45'),
(9, 7, 3, '2025-10-25 19:41:46'),
(10, 10, 1, '2025-10-25 19:42:21'),
(11, 7, 4, '2025-10-25 19:44:41'),
(12, 10, 6, '2025-10-25 21:25:35'),
(13, 11, 5, '2025-10-26 14:12:01'),
(14, 11, 1, '2025-10-26 14:12:08'),
(15, 11, 4, '2025-10-26 14:12:09'),
(16, 11, 3, '2025-10-26 14:12:09'),
(17, 11, 2, '2025-10-26 14:12:11'),
(18, 7, 5, '2025-10-26 14:56:40');

-- --------------------------------------------------------

--
-- Structure de la table `Membre`
--

CREATE TABLE `Membre` (
  `id_utilisateur` int NOT NULL,
  `pseudo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Membre`
--

INSERT INTO `Membre` (`id_utilisateur`, `pseudo`) VALUES
(10, 'fifine'),
(11, 'leia'),
(7, 'leia24'),
(9, 'leia2402');

-- --------------------------------------------------------

--
-- Structure de la table `Publication`
--

CREATE TABLE `Publication` (
  `id_publication` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `lien` text,
  `contenu` text NOT NULL,
  `date_publication` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Publication`
--

INSERT INTO `Publication` (`id_publication`, `id_utilisateur`, `image`, `lien`, `contenu`, `date_publication`) VALUES
(1, 7, NULL, 'https://open.spotify.com/playlist/4wnFihOkwfOaLp1thchUjZ', 'ma playlist', '2025-10-25 15:59:10'),
(2, 7, './media/img_68fd0e2563e8f4.42810412.jpeg', 'https://open.spotify.com/intl-fr/track/48CZ9AqqrDIGHDdCyGrZ39?si=e357488c3ddf4a06', 'test creaPublication', '2025-10-25 17:51:33'),
(3, 7, './media/img_68fd13700098d1.68570868.jpeg', 'https://link.deezer.com/s/31q8nqXnnWmpiZ5wAQoIZ', 'test3', '2025-10-25 18:14:08'),
(4, 10, './media/img_68fd2833e51bc5.60737436.png', '', 'coucou', '2025-10-25 19:42:43'),
(5, 7, NULL, '', 'je vais tester une publication avec un long contenu pour voir comment ca rend à l\'affichage. je ne sais pas quelle est la limite de caractères alors j\'écris jusqu\'à en avoir marre... lol. je m\'arrete ici, bye.', '2025-10-25 20:51:40');

-- --------------------------------------------------------

--
-- Structure de la table `Suivre`
--

CREATE TABLE `Suivre` (
  `id_utilisateur1` int NOT NULL,
  `id_utilisateur2` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Utilisateur`
--

CREATE TABLE `Utilisateur` (
  `id_utilisateur` int NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `telephone` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `photo` varchar(500) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `date_inscription` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Utilisateur`
--

INSERT INTO `Utilisateur` (`id_utilisateur`, `nom`, `prenom`, `email`, `telephone`, `mot_de_passe`, `photo`, `date_naissance`, `date_inscription`) VALUES
(7, 'Quilichini', 'Leia', 'leia.quilichini@outlook.fr', NULL, '$2y$10$PMKqar3KTlyStxKoHvIf0eTu4qWvp1neeiUzHHqypqTpaBQ35OuSu', NULL, '2006-02-24', '2025-10-23 16:30:29'),
(9, 'quilichini', 'leia', 'leia.quilichini@gmail.com', NULL, '$2y$10$L01D2fF902rG7MW85RjAw.jhZBmxscXUXQDYWIIoeC7zKXF.TTPYm', NULL, '2006-02-24', '2025-10-23 16:33:10'),
(10, 'giboudeau', 'delphine', NULL, '0621214680', '$2y$10$2F2Wk6WWM6ClBNznbvQOT.npWA8zCAL6sPNl.Ri.6.tOs1SaeJJy2', NULL, '1974-02-17', '2025-10-25 12:27:03'),
(11, 'Quilichini', 'Leia', NULL, '0783297726', '$2y$10$y39EkQuTSRnu65z29qXtpODe7WOjZIo131b4Q6r9AcTcS.1OzDlJ2', NULL, '2006-02-24', '2025-10-25 12:55:53'),
(12, 'ATEEZ', 'Band', 'ateez@test.com', NULL, 'password123', NULL, '2018-10-24', '2025-10-26 10:02:26');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `Artiste`
--
ALTER TABLE `Artiste`
  ADD PRIMARY KEY (`id_utilisateur`);

--
-- Index pour la table `Commentaire`
--
ALTER TABLE `Commentaire`
  ADD PRIMARY KEY (`id_commentaire`),
  ADD KEY `id_publication` (`id_publication`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `EtreAmis`
--
ALTER TABLE `EtreAmis`
  ADD PRIMARY KEY (`id_utilisateur1`,`id_utilisateur2`),
  ADD KEY `id_utilisateur2` (`id_utilisateur2`);

--
-- Index pour la table `LikeCommentaire`
--
ALTER TABLE `LikeCommentaire`
  ADD PRIMARY KEY (`id_utilisateur`,`id_commentaire`),
  ADD KEY `id_commentaire` (`id_commentaire`);

--
-- Index pour la table `LikePublication`
--
ALTER TABLE `LikePublication`
  ADD PRIMARY KEY (`id_like`),
  ADD UNIQUE KEY `unique_like` (`id_utilisateur`,`id_publication`),
  ADD KEY `id_publication` (`id_publication`);

--
-- Index pour la table `Membre`
--
ALTER TABLE `Membre`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `pseudo` (`pseudo`);

--
-- Index pour la table `Publication`
--
ALTER TABLE `Publication`
  ADD PRIMARY KEY (`id_publication`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `Suivre`
--
ALTER TABLE `Suivre`
  ADD PRIMARY KEY (`id_utilisateur1`,`id_utilisateur2`),
  ADD KEY `id_utilisateur2` (`id_utilisateur2`);

--
-- Index pour la table `Utilisateur`
--
ALTER TABLE `Utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `Commentaire`
--
ALTER TABLE `Commentaire`
  MODIFY `id_commentaire` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `LikePublication`
--
ALTER TABLE `LikePublication`
  MODIFY `id_like` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `Publication`
--
ALTER TABLE `Publication`
  MODIFY `id_publication` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `Utilisateur`
--
ALTER TABLE `Utilisateur`
  MODIFY `id_utilisateur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `Artiste`
--
ALTER TABLE `Artiste`
  ADD CONSTRAINT `artiste_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `Commentaire`
--
ALTER TABLE `Commentaire`
  ADD CONSTRAINT `commentaire_ibfk_1` FOREIGN KEY (`id_publication`) REFERENCES `Publication` (`id_publication`),
  ADD CONSTRAINT `commentaire_ibfk_2` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `EtreAmis`
--
ALTER TABLE `EtreAmis`
  ADD CONSTRAINT `etreamis_ibfk_1` FOREIGN KEY (`id_utilisateur1`) REFERENCES `Utilisateur` (`id_utilisateur`),
  ADD CONSTRAINT `etreamis_ibfk_2` FOREIGN KEY (`id_utilisateur2`) REFERENCES `Utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `LikeCommentaire`
--
ALTER TABLE `LikeCommentaire`
  ADD CONSTRAINT `likecommentaire_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`),
  ADD CONSTRAINT `likecommentaire_ibfk_2` FOREIGN KEY (`id_commentaire`) REFERENCES `Commentaire` (`id_commentaire`);

--
-- Contraintes pour la table `LikePublication`
--
ALTER TABLE `LikePublication`
  ADD CONSTRAINT `likepublication_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`),
  ADD CONSTRAINT `likepublication_ibfk_2` FOREIGN KEY (`id_publication`) REFERENCES `Publication` (`id_publication`);

--
-- Contraintes pour la table `Membre`
--
ALTER TABLE `Membre`
  ADD CONSTRAINT `membre_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `Publication`
--
ALTER TABLE `Publication`
  ADD CONSTRAINT `publication_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `Suivre`
--
ALTER TABLE `Suivre`
  ADD CONSTRAINT `suivre_ibfk_1` FOREIGN KEY (`id_utilisateur1`) REFERENCES `Utilisateur` (`id_utilisateur`),
  ADD CONSTRAINT `suivre_ibfk_2` FOREIGN KEY (`id_utilisateur2`) REFERENCES `Utilisateur` (`id_utilisateur`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
