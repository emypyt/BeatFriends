-- phpMyAdmin SQL Dump
-- version 5.2.2deb2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : sam. 17 jan. 2026 à 03:49
-- Version du serveur : 8.4.7-0ubuntu0.25.10.3
-- Version de PHP : 8.4.11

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
  `style_artistique` varchar(50) DEFAULT NULL,
  `biographie` varchar(500) DEFAULT NULL,
  `lien_deezer` varchar(150) DEFAULT NULL,
  `lien_spotify` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Artiste`
--

INSERT INTO `Artiste` (`id_utilisateur`, `style_artistique`, `biographie`, `lien_deezer`, `lien_spotify`) VALUES
(12, 'K-pop', 'ATEEZ is a South Korean boy band formed by KQ Entertainment in 2018.', 'https://link.deezer.com/s/31qvGRZQCjDLt5YsEa6sD', 'https://open.spotify.com/artist/68KmkJeZGfwe1OUaivBa2L?si=WAhutk_aQqe9BHzZ31lAvg');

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
(3, 4, 7, 'coucou !', '2025-10-26 14:26:21'),
(4, 1, 29, 'no', '2025-12-31 19:13:56'),
(5, 1, 29, 'jetestemaisjpensequecamarche', '2025-12-31 19:23:02'),
(6, 1, 29, 'ok bonne annee 2026', '2025-12-31 19:23:24'),
(7, 1, 29, 'helloo', '2026-01-01 12:05:42'),
(8, 1, 29, 'je teste encore...', '2026-01-01 12:06:31'),
(9, 2, 29, 'encore...', '2026-01-01 12:07:16'),
(10, 3, 29, 'et la ??', '2026-01-01 12:07:59'),
(11, 3, 29, 'bah je comprends pas', '2026-01-01 12:08:44'),
(27, 2, 29, 'et voilaaa', '2026-01-02 16:10:44'),
(28, 5, 29, 'dacc', '2026-01-02 16:15:05'),
(29, 1, 29, 'dccc', '2026-01-04 15:18:21'),
(30, 5, 13, 'wsh', '2026-01-06 19:34:54'),
(31, 10, 34, 'wsh ca dis quoi', '2026-01-14 15:36:47'),
(32, 10, 13, 'bah bien hein', '2026-01-14 15:37:00'),
(33, 10, 13, 'test', '2026-01-14 15:39:01'),
(34, 10, 13, 'test', '2026-01-14 15:40:02'),
(35, 10, 13, 'test', '2026-01-14 15:40:17'),
(36, 10, 34, 'test', '2026-01-14 15:40:34'),
(37, 10, 34, 'eaz', '2026-01-14 15:40:52'),
(38, 10, 34, 'test', '2026-01-14 15:41:19'),
(39, 10, 34, 'test', '2026-01-14 15:41:29'),
(40, 10, 13, 'hairiti commente', '2026-01-14 15:46:06'),
(41, 10, 34, 'test21 commente', '2026-01-14 15:46:35'),
(42, 10, 13, 'moi', '2026-01-14 15:46:43'),
(43, 10, 13, 'meeee', '2026-01-14 15:46:56'),
(44, 10, 34, 'wsh', '2026-01-14 15:47:49'),
(45, 10, 13, 'wsh', '2026-01-14 15:48:00'),
(46, 10, 34, 'meee', '2026-01-14 15:53:24'),
(47, 10, 13, 'meeeee', '2026-01-14 15:53:32'),
(48, 10, 13, 'meeee', '2026-01-14 15:53:39'),
(49, 10, 34, 'wshh', '2026-01-14 15:53:54');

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

--
-- Déchargement des données de la table `EtreAmis`
--

INSERT INTO `EtreAmis` (`id_utilisateur1`, `id_utilisateur2`, `statut`, `date_relation`) VALUES
(13, 7, 'en_attente', '2026-01-06 19:59:05'),
(13, 25, 'ami', '2025-12-17 14:23:37'),
(13, 31, 'ami', '2026-01-13 18:01:27'),
(25, 13, 'ami', '2025-12-17 14:22:41'),
(30, 7, 'en_attente', '2025-12-15 07:28:19'),
(31, 13, 'ami', '2025-12-17 16:00:17'),
(34, 13, 'en_attente', '2026-01-13 01:57:04');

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
(18, 7, 5, '2025-10-26 14:56:40'),
(36, 30, 1, '2025-12-15 07:27:31'),
(51, 31, 1, '2025-12-15 17:13:09'),
(53, 31, 3, '2025-12-15 17:13:17'),
(72, 29, 1, '2025-12-31 18:23:58'),
(73, 29, 2, '2025-12-31 18:36:43'),
(81, 13, 5, '2026-01-05 10:55:01'),
(113, 13, 6, '2026-01-12 21:16:11'),
(149, 13, 1, '2026-01-13 00:14:56'),
(167, 31, 10, '2026-01-13 18:01:50'),
(176, 34, 10, '2026-01-14 15:51:36'),
(177, 13, 10, '2026-01-14 15:51:45');

-- --------------------------------------------------------

--
-- Structure de la table `Notification`
--

CREATE TABLE `Notification` (
  `id_destinataire` int DEFAULT NULL,
  `content` varchar(250) DEFAULT NULL,
  `vue` tinyint(1) DEFAULT NULL,
  `id_notif` int NOT NULL,
  `date_notification` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `id_expediteur` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Notification`
--

INSERT INTO `Notification` (`id_destinataire`, `content`, `vue`, `id_notif`, `date_notification`, `id_expediteur`) VALUES
(13, 'Hairiti follow you', 0, 1, '2025-12-17 14:19:10', 13),
(13, 'Hairiti ask to join your community', 0, 2, '2025-12-17 14:22:41', 13),
(25, 'Hairiti accepted your invitation', 0, 3, '2025-12-17 14:23:37', 13),
(NULL, 'Hairiti liked your post', 0, 4, '2025-12-17 14:25:37', 13),
(7, 'Hairiti liked your post', 0, 5, '2025-12-17 14:29:39', 13),
(7, 'emypayet liked your post', 0, 6, '2025-12-31 17:19:46', 33),
(7, 'emypayet liked your post', 0, 7, '2025-12-31 17:19:49', 33),
(7, 'testtest liked your post', 0, 8, '2025-12-31 18:15:16', 29),
(7, 'testtest liked your post', 0, 9, '2025-12-31 18:17:22', 29),
(7, 'testtest liked your post', 0, 10, '2025-12-31 18:23:59', 29),
(7, 'testtest liked your post', 0, 11, '2025-12-31 18:23:59', 29),
(7, 'testtest liked your post', 0, 12, '2025-12-31 18:36:44', 29),
(7, 'emypayet liked your post', 0, 13, '2026-01-02 14:49:57', 33),
(7, 'Hairiti liked your post', 0, 14, '2026-01-02 23:27:15', 13),
(7, 'testtest liked your post', 0, 15, '2026-01-04 15:18:03', 29),
(7, 'Hairiti ask to join your community', 0, 16, '2026-01-06 19:59:05', 13),
(13, 'test21 ask to join your community', 0, 17, '2026-01-12 20:18:56', 34),
(13, 'test21 ask to join your community', 0, 18, '2026-01-12 20:23:20', 34),
(13, 'test21 ask to join your community', 0, 19, '2026-01-12 20:24:29', 34),
(13, 'test21 ask to join your community', 0, 20, '2026-01-12 20:26:10', 34),
(13, 'test21 ask to join your community', 0, 21, '2026-01-12 20:26:43', 34),
(13, 'test21 ask to join your community', 0, 22, '2026-01-12 20:29:06', 34),
(13, 'test21 ask to join your community', 0, 23, '2026-01-12 20:31:55', 34),
(13, 'test21 ask to join your community', 0, 24, '2026-01-12 20:33:17', 34),
(13, 'test21 ask to join your community', 0, 25, '2026-01-12 20:35:51', 34),
(13, 'test21 ask to join your community', 0, 26, '2026-01-12 20:39:38', 34),
(13, 'test21 ask to join your community', 0, 27, '2026-01-12 20:40:22', 34),
(34, 'Hairiti accepted your invitation', 0, 28, '2026-01-12 20:41:00', 13),
(7, 'Hairiti liked your post', 0, 29, '2026-01-12 20:49:07', 13),
(7, 'Hairiti liked your post', 0, 30, '2026-01-12 20:49:29', 13),
(7, 'Hairiti liked your post', 0, 31, '2026-01-12 20:56:30', 13),
(7, 'Hairiti liked your post', 0, 32, '2026-01-12 20:56:34', 13),
(13, 'test21 liked your post', 0, 33, '2026-01-12 20:59:55', 34),
(13, 'test21 liked your post', 0, 34, '2026-01-12 21:00:27', 34),
(13, 'test21 liked your post', 0, 35, '2026-01-12 21:00:50', 34),
(13, 'test21 liked your post', 0, 36, '2026-01-12 21:00:57', 34),
(13, 'test21 liked your post', 0, 37, '2026-01-12 21:01:20', 34),
(13, 'Hairiti liked your post', 0, 38, '2026-01-12 21:01:40', 13),
(13, 'test21 liked your post', 0, 39, '2026-01-12 21:01:49', 34),
(13, 'Hairiti liked your post', 0, 40, '2026-01-12 21:02:06', 13),
(13, 'Hairiti liked your post', 0, 41, '2026-01-12 21:02:18', 13),
(13, 'test21 liked your post', 0, 42, '2026-01-12 21:09:51', 34),
(13, 'test21 liked your post', 0, 43, '2026-01-12 21:09:53', 34),
(13, 'Hairiti liked your post', 0, 44, '2026-01-12 21:10:07', 13),
(13, 'test21 liked your post', 0, 45, '2026-01-12 21:10:19', 34),
(13, 'Hairiti liked your post', 0, 46, '2026-01-12 21:10:34', 13),
(13, 'Hairiti liked your post', 0, 47, '2026-01-12 21:10:35', 13),
(13, 'Hairiti liked your post', 0, 48, '2026-01-12 21:10:35', 13),
(13, 'Hairiti liked your post', 0, 49, '2026-01-12 21:10:35', 13),
(13, 'Hairiti liked your post', 0, 50, '2026-01-12 21:10:36', 13),
(13, 'Hairiti liked your post', 0, 51, '2026-01-12 21:11:03', 13),
(13, 'Hairiti liked your post', 0, 52, '2026-01-12 21:12:46', 13),
(13, 'test21 liked your post', 0, 53, '2026-01-12 21:13:24', 34),
(13, 'test21 liked your post', 0, 54, '2026-01-12 21:13:30', 34),
(13, 'Hairiti liked your post', 0, 55, '2026-01-12 21:14:33', 13),
(13, 'Hairiti liked your post', 0, 56, '2026-01-12 21:14:35', 13),
(13, 'Hairiti liked your post', 0, 57, '2026-01-12 21:15:31', 13),
(7, 'Hairiti liked your post', 0, 58, '2026-01-12 21:16:11', 13),
(13, 'Hairiti liked your post', 0, 59, '2026-01-12 21:16:25', 13),
(13, 'Hairiti liked your post', 0, 60, '2026-01-12 21:17:16', 13),
(13, 'Hairiti liked your post', 0, 61, '2026-01-12 21:17:27', 13),
(13, 'test21 liked your post', 0, 62, '2026-01-12 21:17:54', 34),
(13, 'test21 liked your post', 0, 63, '2026-01-12 21:18:00', 34),
(13, 'test21 liked your post', 0, 64, '2026-01-12 21:18:15', 34),
(13, 'test21 liked your post', 0, 65, '2026-01-12 21:20:15', 34),
(13, 'test21 liked your post', 0, 66, '2026-01-12 21:20:26', 34),
(13, 'test21 liked your post', 0, 67, '2026-01-12 21:21:51', 34),
(13, 'test21 liked your post', 0, 68, '2026-01-12 21:21:53', 34),
(13, 'test21 liked your post', 0, 69, '2026-01-12 21:22:10', 34),
(13, 'test21 liked your post', 0, 70, '2026-01-12 22:39:18', 34),
(13, 'test21 liked your post', 0, 71, '2026-01-12 22:40:05', 34),
(13, 'test21 liked your post', 0, 72, '2026-01-12 22:40:22', 34),
(13, 'test21 liked your post', 0, 73, '2026-01-12 22:41:29', 34),
(13, 'test21 liked your post', 0, 74, '2026-01-12 22:43:38', 34),
(13, 'test21 liked your post', 0, 75, '2026-01-12 22:44:34', 34),
(13, 'test21 liked your post', 0, 76, '2026-01-12 22:58:56', 34),
(13, 'test21 liked your post', 0, 77, '2026-01-12 22:59:46', 34),
(13, 'Hairiti liked your post', 0, 78, '2026-01-12 23:02:02', 13),
(13, 'test21 liked your post', 0, 79, '2026-01-12 23:02:46', 34),
(13, 'test21 liked your post', 0, 80, '2026-01-12 23:04:19', 34),
(13, 'test21 liked your post', 0, 81, '2026-01-12 23:04:28', 34),
(13, 'test21 liked your post', 0, 82, '2026-01-12 23:05:15', 34),
(13, 'test21 liked your post', 0, 83, '2026-01-12 23:07:43', 34),
(13, 'test21 liked your post', 0, 84, '2026-01-12 23:07:45', 34),
(13, 'test21 liked your post', 0, 85, '2026-01-12 23:07:46', 34),
(13, 'test21 liked your post', 0, 86, '2026-01-12 23:13:45', 34),
(13, 'test21 liked your post', 0, 87, '2026-01-12 23:13:49', 34),
(13, 'test21 liked your post', 0, 88, '2026-01-12 23:14:43', 34),
(13, 'test21 liked your post', 0, 89, '2026-01-12 23:15:25', 34),
(13, 'test21 liked your post', 0, 90, '2026-01-12 23:17:12', 34),
(13, 'test21 liked your post', 0, 91, '2026-01-12 23:18:26', 34),
(13, 'test21 liked your post', 0, 92, '2026-01-12 23:18:46', 34),
(13, 'test21 follow you', 0, 93, '2026-01-12 23:22:10', 34),
(13, 'test21 liked your post', 0, 94, '2026-01-13 00:29:55', 34),
(13, 'test21 liked your post', 0, 95, '2026-01-13 00:30:05', 34),
(13, 'test21 liked your post', 0, 96, '2026-01-13 00:30:06', 34),
(13, 'test21 liked your post', 0, 97, '2026-01-13 00:30:06', 34),
(13, 'test21 liked your post', 0, 98, '2026-01-13 00:30:07', 34),
(13, 'test21 liked your post', 0, 99, '2026-01-13 00:30:07', 34),
(13, 'test21 liked your post', 0, 100, '2026-01-13 00:30:07', 34),
(13, 'test21 liked your post', 0, 101, '2026-01-13 00:30:08', 34),
(13, 'test21 liked your post', 0, 102, '2026-01-13 00:30:08', 34),
(13, 'test21 liked your post', 0, 103, '2026-01-13 00:30:09', 34),
(13, 'test21 liked your post', 0, 104, '2026-01-13 01:42:10', 34),
(13, 'test21 follow you', 0, 105, '2026-01-13 01:42:33', 34),
(13, 'test21 liked your post', 0, 106, '2026-01-13 01:43:32', 34),
(13, 'test21 follow you', 0, 107, '2026-01-13 01:44:02', 34),
(13, 'test21 follow you', 0, 108, '2026-01-13 01:44:04', 34),
(13, 'test21 ask to join your community', 0, 109, '2026-01-13 01:44:09', 34),
(13, 'test21 follow you', 0, 110, '2026-01-13 01:44:50', 34),
(13, 'test21 liked your post', 0, 111, '2026-01-13 01:56:33', 34),
(34, 'Hairiti accepted your invitation', 0, 112, '2026-01-13 01:56:39', 13),
(34, 'Hairiti accepted your invitation', 0, 113, '2026-01-13 01:56:44', 13),
(13, 'test21 liked your post', 0, 114, '2026-01-13 01:56:46', 34),
(13, 'test21 liked your post', 0, 115, '2026-01-13 01:56:47', 34),
(13, 'test21 follow you', 0, 116, '2026-01-13 01:56:55', 34),
(13, 'test21 follow you', 0, 117, '2026-01-13 01:57:00', 34),
(13, 'test21 follow you', 0, 118, '2026-01-13 01:57:03', 34),
(13, 'test21 follow you', 0, 119, '2026-01-13 01:57:04', 34),
(13, 'test21 liked your post', 0, 120, '2026-01-13 02:03:23', 34),
(31, 'Hairiti accepted your invitation', 0, 121, '2026-01-13 18:01:27', 13),
(13, 'MagiClaw liked your post', 0, 122, '2026-01-13 18:01:43', 31),
(13, 'MagiClaw liked your post', 0, 123, '2026-01-13 18:01:50', 31),
(13, 'test21 commented your post', 0, 124, '2026-01-14 15:36:47', 34),
(13, 'Hairiti commented your post', 0, 125, '2026-01-14 15:37:00', 13),
(13, 'Hairiti commented your post', 0, 126, '2026-01-14 15:39:01', 13),
(13, 'Hairiti commented your post', 0, 127, '2026-01-14 15:40:02', 13),
(13, 'Hairiti commented your post', 0, 128, '2026-01-14 15:40:17', 13),
(13, 'test21 commented your post', 0, 129, '2026-01-14 15:40:34', 34),
(13, 'test21 commented your post', 0, 130, '2026-01-14 15:40:52', 34),
(13, 'test21 commented your post', 0, 131, '2026-01-14 15:41:19', 34),
(13, 'test21 commented your post', 0, 132, '2026-01-14 15:41:29', 34),
(13, 'Hairiti commented your post', 0, 133, '2026-01-14 15:46:06', 13),
(13, 'test21 commented your post', 0, 134, '2026-01-14 15:46:35', 34),
(13, 'Hairiti commented your post', 0, 135, '2026-01-14 15:46:43', 13),
(13, 'Hairiti commented your post', 0, 136, '2026-01-14 15:46:56', 13),
(13, 'test21 commented your post', 0, 137, '2026-01-14 15:47:49', 34),
(13, 'Hairiti commented your post', 0, 138, '2026-01-14 15:48:00', 13),
(13, 'test21 liked your post', 0, 139, '2026-01-14 15:49:39', 34),
(13, 'test21 liked your post', 0, 140, '2026-01-14 15:51:34', 34),
(13, 'test21 liked your post', 0, 141, '2026-01-14 15:51:35', 34),
(13, 'test21 liked your post', 0, 142, '2026-01-14 15:51:36', 34),
(13, 'test21 commented your post', 0, 143, '2026-01-14 15:53:25', 34),
(13, 'test21 commented your post', 0, 144, '2026-01-14 15:53:55', 34),
(34, 'Hairiti accepted your invitation', 0, 145, '2026-01-14 16:32:39', 13),
(34, 'Hairiti accepted your invitation', 0, 146, '2026-01-14 16:32:49', 13),
(34, 'Hairiti accepted your invitation', 0, 147, '2026-01-14 16:32:52', 13),
(34, 'Hairiti accepted your invitation', 0, 148, '2026-01-14 16:32:57', 13);

-- --------------------------------------------------------

--
-- Structure de la table `Publication`
--

CREATE TABLE `Publication` (
  `id_publication` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `lien` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `contenu` varchar(2000) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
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
(5, 7, NULL, '', 'je vais tester une publication avec un long contenu pour voir comment ca rend à l\'affichage. je ne sais pas quelle est la limite de caractères alors j\'écris jusqu\'à en avoir marre... lol. je m\'arrete ici, bye.', '2025-10-25 20:51:40'),
(6, 7, NULL, NULL, 'hey je teste', '2025-12-13 18:12:16'),
(10, 13, NULL, 'https://verslevide.neant', 'Wsh incroyable', '2026-01-12 20:58:43');

-- --------------------------------------------------------

--
-- Structure de la table `Signalement`
--

CREATE TABLE `Signalement` (
  `id_publication` int NOT NULL,
  `nbSignalement` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
  `prenom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `telephone` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `photo` varchar(500) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `date_inscription` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `pseudo` varchar(40) DEFAULT NULL,
  `privee` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `Utilisateur`
--

INSERT INTO `Utilisateur` (`id_utilisateur`, `nom`, `prenom`, `email`, `telephone`, `mot_de_passe`, `photo`, `date_naissance`, `date_inscription`, `pseudo`, `privee`) VALUES
(7, 'Quilichini', 'Leia', 'leia.quilichini@outlook.fr', NULL, '$2y$10$PMKqar3KTlyStxKoHvIf0eTu4qWvp1neeiUzHHqypqTpaBQ35OuSu', NULL, '2006-02-24', '2025-10-23 16:30:29', 'leia', 1),
(9, 'quilichini', 'leia', 'leia.quilichini@gmail.com', NULL, '$2y$10$L01D2fF902rG7MW85RjAw.jhZBmxscXUXQDYWIIoeC7zKXF.TTPYm', NULL, '2006-02-24', '2025-10-23 16:33:10', NULL, 0),
(10, 'giboudeau', 'delphine', NULL, '0621214680', '$2y$10$2F2Wk6WWM6ClBNznbvQOT.npWA8zCAL6sPNl.Ri.6.tOs1SaeJJy2', NULL, '1974-02-17', '2025-10-25 12:27:03', NULL, 0),
(11, 'Quilichini', 'Leia', NULL, '0783297726', '$2y$10$y39EkQuTSRnu65z29qXtpODe7WOjZIo131b4Q6r9AcTcS.1OzDlJ2', NULL, '2006-02-24', '2025-10-25 12:55:53', NULL, 0),
(12, 'ATEEZ', 'Band', 'ateez@test.com', NULL, 'password123', NULL, '2018-10-24', '2025-10-26 10:02:26', NULL, 0),
(13, 'Pitalot', 'Sacha', 'sacha.pitalot@etu.univ-lyon1.fr', '0768946840', '$2y$12$tkU0Sm8wrQLzS5lwvUU.fOTAYHs3VILdzrvEnfGynhHFBodlc83Ba', NULL, '2004-12-23', '2025-11-24 15:54:47', 'Hairiti', 1),
(14, 'emy', NULL, NULL, '0768353727', '$2y$12$CTTqLuPeevlE3rxcKB6pIemmJKJE/TbxePzoS0aT0YEZvog1XTHE.', NULL, '2006-04-30', '2025-11-24 21:31:30', 'emymy', 0),
(15, 'theodora', NULL, 'th.bbl@twerk.fr', NULL, '$2y$10$pgk4U15Yfx.MU.y7urOmfOp/jFFD7GvGBzW6GAFkqMj8YOMpKIeEi', NULL, '2006-04-30', '2025-11-27 12:59:35', 'bossladydu69', 0),
(16, 'Test', 'Sacha', 'test12@exemple.com', NULL, '$2y$10$EJKGSMGgg/xDARYEQ9WFHOIDSfPZC1FRQ8qYSqO9GRZOHnkUJ/tCu', NULL, '2009-07-29', '2025-11-27 18:08:43', 'Test', 0),
(19, 'Test10', 'Bruno', 'test12@example.com', NULL, '$2y$10$u0TZ5RkpvfdC/FYE8FRqfe.qhTx/9CqhTLxxER6glDTMQVsqALZEO', NULL, '2004-01-24', '2025-11-27 18:53:24', 'Test10', 0),
(20, 'Hairiti', NULL, 'hairiti@haitiri.Fr', NULL, '$2y$10$TeomSUrjewoSVJ2ADwdEsuuI4ZEfRDEkpxQ8HzibknHMzq6EutYi.', NULL, '0004-01-21', '2025-11-27 19:11:22', 'airiti', 0),
(21, 'Hairiti', NULL, 'iriti@haitiri.Fr', NULL, '$2y$10$nXrO4zBZ70zPqOqut2YR.Og0NJkS96ICphIYg83gOvr5Co1PeQD0m', NULL, '0004-01-21', '2025-11-27 19:12:30', 'iriti', 0),
(23, 'riti', 'Sacha', 'riti@haitiri.Fr', '0678594032', '$2y$10$XKau6YGkhw9OBfKyBvL1O.RLcCeZdU7qybFOYcaHgS/Pjg6hmJuEe', NULL, '0004-01-21', '2025-11-27 19:13:37', 'riti', 0),
(25, 'Payet', 'Emy', 'emy.payet@etu.univ-lyon1.fr', '0668353727', '$2y$10$e5Sy.3xUrmww9qxWzCrHPOcZzvdbj.EKYOeskRtcooNumrKtk1AIK', NULL, '2006-04-30', '2025-11-29 15:01:00', 'emypyt', 1),
(26, 'testtt', NULL, NULL, '0528687415', '$2y$10$oe2dWIsKfjkifhyu3lql2.GfP/zkR/a4VzmhwsXIvbuyQiRFA8QCa', NULL, '1900-02-12', '2025-11-29 15:33:14', 'testttttt', 0),
(27, 'PITALOT', NULL, 'robin.pitalot@gmail.com', NULL, '$2y$12$Ef7VLM5O1XFirCmmdjdXcurSIeaWwhRdMuPys9ofHL8p4ej5l8QpO', NULL, '2006-08-23', '2025-12-10 13:52:38', 'pitaygo', 0),
(28, 'emy', NULL, NULL, '0768353725', '$2y$10$xWhOjwWVaujhB9oT4Bnq3ulDhCboOF72u3TK7i/VnF59cNULcMEti', NULL, '2006-04-30', '2025-12-11 14:31:06', 'emy_pyt', 0),
(29, 'hey', NULL, 'test@agkdb.ydeg', NULL, '$2y$10$bT06cbWFJOceN5ZwYKVfcOq4cHTFDeNjV7oLT9p/DOSAuHNYqOVpe', NULL, '0200-12-30', '2025-12-13 13:28:42', 'testtest', 0),
(30, 'test22', NULL, 'tes22@gmail.com', NULL, '$2y$12$A3kt8g52hb.HNFhg14RMe.a0OLj1Tb0rCEJIdX/QbI76tdOgpEEW.', NULL, '2006-04-30', '2025-12-15 07:26:20', 'test22', 0),
(31, 'Chloé', 'Chloé', 'cpb0406fy@gmail.com', NULL, '$2y$12$26DdY976L2Hps38XK.j8YuS4L20EScuBNfFmbj/s/Ugro1r.dmM7y', NULL, '2005-03-05', '2025-12-15 17:12:07', 'MagiClaw', 0),
(32, 'greta', NULL, 'greta@gmail.com', NULL, '$2y$10$YnHQAJ9324YTbYH16pdoQuERllKIow1pAm6emi1VnlQ8HuxSazZF.', NULL, '2006-04-30', '2025-12-23 14:07:53', 'greta', 0),
(33, 'payet', NULL, 'emypayet@free.fr', NULL, '$2y$10$uX4fhasGTHITerJMAf43xew2Etz7WXgdhbvbp0CmsKJqh3VhdtjDO', NULL, '2006-04-30', '2025-12-31 17:19:15', 'emypayet', 0),
(34, 'test21', NULL, 'test21@gmail.com', NULL, '$2y$10$u17O7l37FALbBFtSPq./lusHss3L.7VQD56fS.KVrHmoIb9Rs4xAO', NULL, '1977-01-21', '2026-01-12 20:16:03', 'test21', 0),
(35, 'Sacxha', NULL, 'test210@gmail.com', NULL, '$2y$10$cewZ9CYXVqa2.Llta7KaRuf2CkvEPNLxVGhaQhxoO8DJIBq6bwqNO', NULL, '1111-01-21', '2026-01-14 16:44:34', 'test210', 0);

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
-- Index pour la table `Notification`
--
ALTER TABLE `Notification`
  ADD PRIMARY KEY (`id_notif`),
  ADD KEY `fk_id_dest_id_util` (`id_destinataire`);

--
-- Index pour la table `Publication`
--
ALTER TABLE `Publication`
  ADD PRIMARY KEY (`id_publication`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `Signalement`
--
ALTER TABLE `Signalement`
  ADD PRIMARY KEY (`id_publication`);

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
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `pseudo` (`pseudo`),
  ADD UNIQUE KEY `telephone` (`telephone`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `Commentaire`
--
ALTER TABLE `Commentaire`
  MODIFY `id_commentaire` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT pour la table `LikePublication`
--
ALTER TABLE `LikePublication`
  MODIFY `id_like` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=178;

--
-- AUTO_INCREMENT pour la table `Notification`
--
ALTER TABLE `Notification`
  MODIFY `id_notif` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT pour la table `Publication`
--
ALTER TABLE `Publication`
  MODIFY `id_publication` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `Utilisateur`
--
ALTER TABLE `Utilisateur`
  MODIFY `id_utilisateur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `Artiste`
--
ALTER TABLE `Artiste`
  ADD CONSTRAINT `artiste_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `Notification`
--
ALTER TABLE `Notification`
  ADD CONSTRAINT `fk_id_dest_id_util` FOREIGN KEY (`id_destinataire`) REFERENCES `Utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `Signalement`
--
ALTER TABLE `Signalement`
  ADD CONSTRAINT `Signalement_ibfk_1` FOREIGN KEY (`id_publication`) REFERENCES `Publication` (`id_publication`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
