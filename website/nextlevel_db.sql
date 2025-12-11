-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2025 at 10:52 PM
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
-- Database: `nextlevel_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `astuces`
--

CREATE TABLE `astuces` (
  `id` int NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image_url` varchar(512) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `categorie` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jeu_id` int DEFAULT NULL,
  `vue` int DEFAULT '0',
  `statut` enum('draft','approved','archived') COLLATE utf8mb4_unicode_ci DEFAULT 'approved',
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `astuces`
--

INSERT INTO `astuces` (`id`, `titre`, `description`, `image_url`, `categorie`, `jeu_id`, `vue`, `statut`, `created_by`, `created_at`, `updated_at`) VALUES
(5, 'BorderLand - Armes avec effets élémentaires', '<p><strong>→ Priorise toujours les armes avec effets élémentaires</strong>, même si leurs dégâts bruts semblent plus faibles.<br>\r\nDans Borderlands, <strong>le bon élément vaut mieux qu’un gros DPS</strong> :</p>\r\n\r\n<p><strong>Feu</strong> → dévore les ennemis non blindés (chair)</p>\r\n\r\n<p><strong>Corrosif</strong> → détruit les blindages</p>\r\n\r\n<p><strong>Électrique</strong> → fait fondre les boucliers</p>\r\n\r\n<p><strong>Cryo</strong> (si dispo) → gèle et rend les ennemis plus vulnérables</p>\r\n\r\n<p><strong>Radiation</strong> (Borderlands 3) → crée des explosions secondaires</p>\r\n\r\n<p><strong>En résumé : choisis l’élément adapté à l’ennemi = kills plus rapides + moins de munitions gaspillées.</strong></p>', 'https://wii-attitude.fr/wp-content/uploads/2025/09/Borderlands-4-sur-PC-quelles-configurations-et-astuces-pour-une-experience-gaming-optimale-wii-attitude.fr_-1200x675.webp', 'FPS', 1, 13, 'approved', 1, '2025-12-11 22:35:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `commentaire`
--

CREATE TABLE `commentaire` (
  `id` int UNSIGNED NOT NULL,
  `jeu_id` int UNSIGNED DEFAULT NULL,
  `astuce_id` int UNSIGNED DEFAULT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `contenu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `commentaire`
--

INSERT INTO `commentaire` (`id`, `jeu_id`, `astuce_id`, `user_id`, `contenu`, `created_at`) VALUES
(23, 1, NULL, 1, '<div><b>Hell</b>o world</div><div>test😊</div>', '2025-12-11 21:57:40');

-- --------------------------------------------------------

--
-- Table structure for table `jeux`
--

CREATE TABLE `jeux` (
  `id` int UNSIGNED NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_sortie` date DEFAULT NULL,
  `image_url` varchar(512) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note_moyenne` decimal(3,1) DEFAULT NULL,
  `categorie` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `plateformes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `developpeur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `editeur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vue` int UNSIGNED NOT NULL DEFAULT '0',
  `statut` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_by` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jeux`
--

INSERT INTO `jeux` (`id`, `titre`, `date_sortie`, `image_url`, `note_moyenne`, `categorie`, `description`, `plateformes`, `developpeur`, `editeur`, `vue`, `statut`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'BorderLands 4', '2025-10-15', 'https://data.xxlgamer.com/products/5908/nh2CBc3AhFNhZZ-medium.jpg', 8.5, 'FPS', 'À la fin de Borderlands 3, Lilith, la sirène, se sacrifie pour téléporter la lune de Pandore ; Elpis. Celle-ci se retrouve quelques part dans les six galaxies, à côté d\'une nouvelle planète : Kairos. Celle-ci est bombardée par une pluie de débris de Pandore. Les dommages qui s\'ensuivent désactivent un voile qui gardait auparavant la planète caché du reste de l\'univers.', 'PC;PS5;Xbox;switch', 'Gearbox Software', '2K Games', 81, 'approved', 1, '2025-12-08 15:43:54', '2025-12-11 22:56:23'),
(2, 'Cities Skyline II', '2023-10-24', 'https://img-cdn.heureka.group/v1/a9eb0b38-0558-543f-a80f-d899b6d4467d.jpg', 7.5, 'Simulation', 'Cities: Skylines III est un jeu de simulation et de construction de villes où tu conçois, gères et fais évoluer ta métropole. Planifie routes, services et économies tout en répondant aux besoins des citoyens pour créer la ville de tes rêves.', 'PC, Xbox, PS5', 'Colossal Order', 'Paradox Interactive', 3, 'approved', 1, '2025-12-11 22:53:01', '2025-12-11 22:57:10'),
(3, 'Elden Ring', '2022-02-25', 'https://m.media-amazon.com/images/M/MV5BMWNlMDBiYzYtMWMyMC00Zjc5LTlhMjItMjRlMzBmYmVkOGM0XkEyXkFqcGc@._V1_QL75_UY281_CR4,0,190,281_.jpg', 9.5, 'Action', 'Un action-RPG en monde ouvert conçu par FromSoftware et George R.R. Martin. Explorez l’Entre-Terre, affrontez des boss épiques et découvrez une riche mythologie.', 'PC;PS5;PS4;Xbox', 'FromSoftware', 'Bandai Namco', 1, 'approved', NULL, '2025-12-11 23:00:26', '2025-12-11 23:21:47'),
(4, 'Baldur\'s Gate 3', '2023-08-03', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS03wZPGXTPx0hhV8WNS7V4PuGmta0553a5vA&s', 9.6, 'RPG', 'Un RPG narratif basé sur D&D, développé par Larian Studios. Choix conséquents, combats tactiques et coopération enrichissent l’expérience.', 'PC;PS5;Xbox', 'Larian Studios', 'Larian Studios', 3, 'approved', NULL, '2025-12-11 23:00:26', '2025-12-11 23:50:32'),
(5, 'Cyberpunk 2077', '2020-12-10', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSEpkTBEJQ6a7iXiktHqJs5BJ1PMXYSZ7aA4g&s', 7.8, 'RPG', 'Aventure futuriste dans Night City avec V, un mercenaire cybernétique. Quêtes profondes, améliorations et narration mature.', 'PC;PS5;PS4;Xbox', 'CD Projekt Red', 'CD Projekt', 2, 'approved', NULL, '2025-12-11 23:00:26', '2025-12-11 23:50:39'),
(6, 'God of War Ragnarök', '2022-11-09', 'https://cdn.cdkeys.com/496x700/media/catalog/product/g/o/god-of-war-ragnarok-2_1.jpeg', 9.1, 'Adventure', 'Kratos et Atreus affrontent le Ragnarok dans une épopée nordique. Combats nerveux et histoire poignante.', 'PS5;PS4', 'Santa Monica Studio', 'Sony Interactive Entertainment', 2, 'approved', NULL, '2025-12-11 23:00:26', '2025-12-11 23:21:49'),
(7, 'Horizon Forbidden West', '2022-02-18', 'https://upload.wikimedia.org/wikipedia/en/thumb/6/69/Horizon_Forbidden_West_cover_art.jpg/250px-Horizon_Forbidden_West_cover_art.jpg', 8.8, 'Adventure', 'Aloy explore l’Ouest prohibé pour percer les mystères d’une peste rouge. Monde ouvert riche et combats stratégiques.', 'PS5;PS4;PC', 'Guerrilla Games', 'Sony Interactive Entertainment', 1, 'approved', NULL, '2025-12-11 23:00:26', '2025-12-11 23:21:51'),
(8, 'Red Dead Redemption 2', '2018-10-26', 'https://image.api.playstation.com/gs2-sec/appkgo/prod/CUSA08519_00/12/i_3da1cf7c41dc7652f9b639e1680d96436773658668c7dc3930c441291095713b/i/icon0.png', 9.5, 'Adventure', 'Western narratif suivant Arthur Morgan et la bande de Dutch. Monde ouvert réaliste et narration mature.', 'PC;PS4;Xbox', 'Rockstar Games', 'Rockstar Games', 2, 'approved', NULL, '2025-12-11 23:00:26', '2025-12-11 23:21:48'),
(9, 'Assassin\'s Creed Mirage', '2023-10-05', 'https://preview.redd.it/whatd-you-guys-think-of-assassins-creed-mirage-v0-uh4lhiufg6ac1.jpeg?width=640&crop=smart&auto=webp&s=30a38b61cb9a17cb5521268818611a2578d13d46', 8.2, 'Action', 'Retour aux racines de la série dans Bagdad avec Basim. Infiltration, parkour et assassinat au cœur du gameplay.', 'PS5;PS4;PC;Xbox', 'Ubisoft Bordeaux', 'Ubisoft', 2, 'approved', NULL, '2025-12-11 23:00:26', '2025-12-11 23:50:29'),
(10, 'Starfield', '2023-09-06', 'https://assets.xboxservices.com/assets/28/98/2898b802-4629-4b5d-b825-e5aee13aab8c.jpg?n=Starfield_GLP-Page-Hero-0_1083x1222_05.jpg', 7.5, 'RPG', 'Space-RPG de Bethesda: explorez des systèmes stellaires, personnalisez votre vaisseau et découvrez la Constellation.', 'PC;Xbox', 'Bethesda Game Studios', 'Bethesda Softworks', 0, 'approved', NULL, '2025-12-11 23:00:26', '2025-12-11 23:06:04'),
(11, 'The Legend of Zelda: Tears of the Kingdom', '2023-05-12', 'https://upload.wikimedia.org/wikipedia/en/thumb/f/fb/The_Legend_of_Zelda_Tears_of_the_Kingdom_cover.jpg/250px-The_Legend_of_Zelda_Tears_of_the_Kingdom_cover.jpg', 9.7, 'Adventure', 'Suite de Breath of the Wild: exploration verticale, pouvoirs de construction et énigmes ingénieuses.', 'Switch', 'Nintendo', 'Nintendo', 1, 'approved', NULL, '2025-12-11 23:00:26', '2025-12-11 23:21:44'),
(12, 'Final Fantasy XVI', '2023-06-22', NULL, 8.7, 'RPG', 'Un action-RPG sombre dans Valisthea. Clive Rosfield affronte le destin entre Eikons et conflits de nations.', 'PS5', 'Square Enix Creative Business Unit III', 'Square Enix', 1, 'approved', NULL, '2025-12-11 23:00:26', '2025-12-11 23:13:01');

-- --------------------------------------------------------

--
-- Table structure for table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pseudo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_inscription` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'membre',
  `email_verified` tinyint(1) NOT NULL DEFAULT '0',
  `email_verification_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verification_expires` datetime DEFAULT NULL,
  `password_reset_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `email`, `prenom`, `nom`, `pseudo`, `mot_de_passe`, `date_inscription`, `role`, `email_verified`, `email_verification_token`, `email_verification_expires`, `password_reset_token`, `password_reset_expires`) VALUES
(1, 'ailo.volle@gmail.com', 'Clément', 'VOLLE2', 'Lupulus', '$2y$10$384BhsvB6BUQwvo5Dy1MA.l3M2HPnubElvRItgy7RxBX95GMBKnCi', '2025-12-08 14:07:42', 'admin', 1, NULL, NULL, NULL, NULL),
(2, 'clement.volle@gmail.com', 'Clem', 'VOL', 'clement', '$2y$10$W4TpNdeD59CC4DC/jWRlpu7nm.Shh9Pyscqm60qhSI2Cig9s9Z6I2', '2025-12-11 23:49:34', 'membre', 1, NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `astuces`
--
ALTER TABLE `astuces`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categorie` (`categorie`),
  ADD KEY `jeu_id` (`jeu_id`);

--
-- Indexes for table `commentaire`
--
ALTER TABLE `commentaire`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_commentaire_jeu_id` (`jeu_id`),
  ADD KEY `idx_commentaire_user_id` (`user_id`),
  ADD KEY `idx_commentaire_astuce_id` (`astuce_id`);

--
-- Indexes for table `jeux`
--
ALTER TABLE `jeux`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_categorie` (`categorie`),
  ADD KEY `idx_date_sortie` (`date_sortie`),
  ADD KEY `fk_jeux_created_by` (`created_by`);

--
-- Indexes for table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_email` (`email`),
  ADD UNIQUE KEY `uniq_pseudo` (`pseudo`),
  ADD KEY `idx_email_verification_token` (`email_verification_token`),
  ADD KEY `idx_password_reset_token` (`password_reset_token`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `astuces`
--
ALTER TABLE `astuces`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `commentaire`
--
ALTER TABLE `commentaire`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `jeux`
--
ALTER TABLE `jeux`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `commentaire`
--
ALTER TABLE `commentaire`
  ADD CONSTRAINT `fk_commentaire_jeu` FOREIGN KEY (`jeu_id`) REFERENCES `jeux` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_commentaire_user` FOREIGN KEY (`user_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `jeux`
--
ALTER TABLE `jeux`
  ADD CONSTRAINT `fk_jeux_created_by` FOREIGN KEY (`created_by`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
