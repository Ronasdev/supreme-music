-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 07 sep. 2025 à 14:50
-- Version du serveur : 10.11.10-MariaDB
-- Version de PHP : 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `u770179823_supreme_music`
--

-- --------------------------------------------------------

--
-- Structure de la table `albums`
--

CREATE TABLE `albums` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `genre` varchar(255) DEFAULT NULL,
  `year` year(4) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `artist` varchar(255) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `views_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `albums`
--

INSERT INTO `albums` (`id`, `title`, `cover_image`, `genre`, `year`, `description`, `artist`, `price`, `views_count`, `created_at`, `updated_at`) VALUES
(15, 'Vol2', '1751476835_68656a63751a9.png', NULL, NULL, 'cest du lourd a comsomer xca modess', 'Calibre27', 20.00, 18, '2025-06-25 11:34:25', '2025-08-23 06:26:58'),
(16, 'iba one tipe', '1751476894_68656a9e8b455.jpg', NULL, NULL, 'treuyeiyei', 'Iba one', 2000.00, 15, '2025-07-02 17:20:06', '2025-09-07 12:10:57'),
(17, 'Musique de love vanon', '1757242120_68bd630847c30.jpeg', NULL, NULL, 'Vano Baby, alias Azéto gbèdé, a l\'état civil Aurel Sylvanus Adjivon, est un chanteur rappeur béninois, originaire de Grand-Popo dans le sud du Bénin. Ici se retrouve toutes ces chansons et albums de Love', 'Vano Baby', 20.00, 4, '2025-09-07 10:48:40', '2025-09-07 12:22:01');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_04_04_163740_create_albums_table', 1),
(6, '2025_04_04_163930_create_songs_table', 1),
(7, '2025_04_04_164006_create_orders_table', 1),
(8, '2025_04_04_164019_create_order_items_table', 1),
(9, '2025_05_03_205334_create_media_table', 1),
(10, '2025_05_04_000256_add_is_admin_to_users_table', 1),
(11, '2025_05_04_001800_add_transaction_id_to_orders_table', 1),
(12, '2025_05_04_001900_create_playlists_table', 1),
(13, '2025_05_04_002000_create_playlist_song_table', 1),
(14, '2025_05_04_014858_add_genre_and_year_to_albums_table', 1),
(15, '2025_05_04_021802_add_role_to_users_table', 1),
(16, '2025_05_04_022352_add_artist_and_additional_fields_to_songs_table', 1),
(17, '2025_05_04_023344_add_track_number_to_songs_table', 1),
(18, '2025_05_04_023735_change_duration_column_type_in_songs_table', 1),
(19, '2025_05_04_024912_recreate_duration_column_in_songs_table', 1),
(20, '2025_05_04_113354_make_album_id_nullable_in_songs_table', 1),
(21, '2025_05_04_141109_add_views_count_to_songs_table', 1),
(22, '2025_05_04_191940_add_genre_and_artist_to_songs_table', 1),
(23, '2025_05_04_220703_remove_cover_image_from_albums_table', 1),
(24, '2025_05_04_225028_create_settings_table', 1),
(25, '2025_05_06_182958_add_audio_file_and_metadata_to_songs_table', 1),
(26, '2025_05_06_185833_drop_media_table', 1),
(27, '2025_05_07_002439_add_previews_count_to_songs_table', 2),
(28, '2025_05_07_004550_add_cover_image_to_albums_table', 3),
(29, '2025_05_07_132532_add_filesize_to_songs_table', 4),
(30, '2025_05_08_145044_create_order_status_history_table', 5);

-- --------------------------------------------------------

--
-- Structure de la table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `total_price` decimal(8,2) NOT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `orders`
--

INSERT INTO `orders` (`id`, `status`, `total_price`, `payment_method`, `transaction_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'pending', 2.00, NULL, NULL, 2, '2025-05-06 22:58:54', '2025-05-06 22:58:54'),
(2, 'pending', 2.00, NULL, NULL, 2, '2025-05-06 23:00:55', '2025-05-06 23:00:55'),
(3, 'pending', 2.00, NULL, NULL, 2, '2025-05-06 23:05:40', '2025-05-06 23:05:40'),
(4, 'pending', 3.33, NULL, NULL, 2, '2025-05-07 11:09:22', '2025-05-07 11:09:22'),
(5, 'pending', 50.00, NULL, NULL, 1, '2025-05-07 23:51:12', '2025-05-07 23:51:12'),
(6, 'pending', 30.00, 'orange_money', 'OM-681c68039a284', 12, '2025-05-08 08:14:36', '2025-05-08 08:14:59'),
(7, 'pending', 50.00, NULL, NULL, 1, '2025-05-08 11:47:56', '2025-05-08 11:47:56'),
(8, 'pending', 6.60, NULL, NULL, 2, '2025-05-08 13:12:18', '2025-05-08 13:12:18'),
(9, 'pending', 1.25, 'orange_money', 'OM-681cf8fae4272', 16, '2025-05-08 18:33:17', '2025-05-08 18:33:30'),
(10, 'pending', 50.00, NULL, NULL, 1, '2025-05-08 18:49:06', '2025-05-08 18:49:06'),
(11, 'pending', 50.00, NULL, NULL, 1, '2025-05-08 18:52:05', '2025-05-08 18:52:05'),
(12, 'pending', 32.24, NULL, NULL, 1, '2025-05-08 23:15:49', '2025-05-08 23:15:49'),
(13, 'pending', 1.25, NULL, NULL, 2, '2025-05-11 22:36:45', '2025-05-11 22:36:45'),
(14, 'pending', 20.00, NULL, NULL, 1, '2025-05-13 10:56:45', '2025-05-13 10:56:45'),
(15, 'pending', 30.00, NULL, NULL, 1, '2025-05-13 10:58:56', '2025-05-13 10:58:56'),
(16, 'pending', 30.00, NULL, NULL, 1, '2025-05-13 11:14:48', '2025-05-13 11:14:48'),
(17, 'pending', 2.00, NULL, NULL, 17, '2025-05-19 15:27:05', '2025-05-19 15:27:05'),
(18, 'pending', 10.00, NULL, NULL, 1, '2025-07-01 10:56:17', '2025-07-01 10:56:17');

-- --------------------------------------------------------

--
-- Structure de la table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `item_id` bigint(20) UNSIGNED NOT NULL,
  `item_type` enum('album','song','article') NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `item_id`, `item_type`, `price`, `created_at`, `updated_at`) VALUES
(1, 3, 98, 'song', 2.00, '2025-05-06 23:05:40', '2025-05-06 23:05:40'),
(2, 4, 98, 'song', 2.00, '2025-05-07 11:09:22', '2025-05-07 11:09:22'),
(3, 4, 22, 'song', 1.33, '2025-05-07 11:09:22', '2025-05-07 11:09:22'),
(4, 5, 12, 'album', 50.00, '2025-05-07 23:51:12', '2025-05-07 23:51:12'),
(5, 6, 13, 'album', 30.00, '2025-05-08 08:14:36', '2025-05-08 08:14:36'),
(6, 7, 12, 'album', 50.00, '2025-05-08 11:47:56', '2025-05-08 11:47:56'),
(7, 8, 5, 'album', 6.60, '2025-05-08 13:12:18', '2025-05-08 13:12:18'),
(8, 9, 101, 'song', 1.25, '2025-05-08 18:33:17', '2025-05-08 18:33:17'),
(9, 10, 12, 'album', 50.00, '2025-05-08 18:49:06', '2025-05-08 18:49:06'),
(10, 11, 12, 'album', 50.00, '2025-05-08 18:52:05', '2025-05-08 18:52:05'),
(11, 12, 102, 'song', 30.99, '2025-05-08 23:15:49', '2025-05-08 23:15:49'),
(12, 12, 101, 'song', 1.25, '2025-05-08 23:15:49', '2025-05-08 23:15:49'),
(13, 13, 101, 'song', 1.25, '2025-05-11 22:36:45', '2025-05-11 22:36:45'),
(14, 14, 103, 'song', 20.00, '2025-05-13 10:56:45', '2025-05-13 10:56:45'),
(15, 15, 13, 'album', 30.00, '2025-05-13 10:58:56', '2025-05-13 10:58:56'),
(16, 16, 13, 'album', 30.00, '2025-05-13 11:14:48', '2025-05-13 11:14:48'),
(17, 17, 98, 'song', 2.00, '2025-05-19 15:27:05', '2025-05-19 15:27:05'),
(18, 18, 104, 'song', 10.00, '2025-07-01 10:56:17', '2025-07-01 10:56:17');

-- --------------------------------------------------------

--
-- Structure de la table `order_status_history`
--

CREATE TABLE `order_status_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `old_status` varchar(255) NOT NULL,
  `new_status` varchar(255) NOT NULL,
  `changed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `playlists`
--

CREATE TABLE `playlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `playlists`
--

INSERT INTO `playlists` (`id`, `name`, `user_id`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Les chansons de Axel Meryl', 2, NULL, '2025-05-07 11:11:58', '2025-05-07 11:11:58');

-- --------------------------------------------------------

--
-- Structure de la table `playlist_song`
--

CREATE TABLE `playlist_song` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `playlist_id` bigint(20) UNSIGNED NOT NULL,
  `song_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'string',
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `display_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `display_name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Supreme Musique', 'string', 'general', NULL, NULL, NULL, '2025-06-29 17:46:50'),
(2, 'site_description', 'Votre plateforme de musique en ligne', 'string', 'general', NULL, NULL, NULL, '2025-06-29 17:46:50'),
(3, 'contact_email', 'contact@suprememusique.com', 'string', 'general', NULL, NULL, NULL, '2025-06-29 17:46:50'),
(4, 'default_currency', 'XOF', 'string', 'general', NULL, NULL, NULL, '2025-06-29 17:46:50'),
(5, 'enable_user_registration', '1', 'string', 'general', NULL, NULL, NULL, '2025-06-29 17:46:50'),
(6, 'enable_guest_checkout', '1', 'string', 'general', NULL, NULL, NULL, '2025-06-29 17:46:50');

-- --------------------------------------------------------

--
-- Structure de la table `songs`
--

CREATE TABLE `songs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL DEFAULT 0.00,
  `duration` varchar(10) DEFAULT NULL,
  `track_number` int(11) DEFAULT NULL,
  `lyrics` text DEFAULT NULL,
  `bpm` int(11) DEFAULT NULL,
  `views_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `album_id` bigint(20) UNSIGNED DEFAULT NULL,
  `audio_file` varchar(255) DEFAULT NULL,
  `filesize` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'Taille du fichier audio en octets',
  `artist` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `genre` varchar(255) DEFAULT NULL,
  `year` varchar(255) DEFAULT NULL,
  `previews_count` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `songs`
--

INSERT INTO `songs` (`id`, `title`, `description`, `price`, `duration`, `track_number`, `lyrics`, `bpm`, `views_count`, `album_id`, `audio_file`, `filesize`, `artist`, `created_at`, `updated_at`, `genre`, `year`, `previews_count`) VALUES
(104, 'bererta', 'prod par zypagala', 10.00, '03:42', NULL, NULL, NULL, 18, 15, '1750851351_685bdf1741343.mp3', 4226529, 'Calibre27', '2025-06-25 11:35:51', '2025-08-23 06:26:53', NULL, '2025', 9),
(105, 'Pas d\'amis', '\"Vano Baby ft Fanicko - Pas d\'Amis\" est une chanson de l\'artiste béninois Vano Baby en collaboration avec le rappeur et chanteur Fanicko. Ce morceau fait partie de l\'album de Vano Baby, qui a su séduire de nombreux fans grâce à ses sonorités afrobeat et ses paroles percutantes.\r\n\r\nLa chanson \"Pas d\'Amis\" explore des thèmes de loyauté, de relations et de trahison, souvent abordés dans le milieu du rap et de la musique urbaine. Elle reflète un message de méfiance envers ceux qui prétendent être des amis, mais qui, en réalité, peuvent trahir ou laisser tomber. Les deux artistes y déploient leurs talents respectifs, mêlant rap et chant sur un fond de beats modernes.\r\n\r\nSi tu veux en savoir plus sur la chanson, tu peux la trouver sur des plateformes de streaming comme YouTube, Spotify, ou Apple Music. Il est aussi possible de découvrir plus d\'infos en cherchant des interviews ou des articles sur ces deux artistes', 0.99, '03:59', NULL, NULL, NULL, 1, 17, '1757247381_68bd7795c5f0d.mp3', 3825299, 'Vano Baby', '2025-09-07 12:16:21', '2025-09-07 12:16:50', NULL, '2020', 1);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `is_admin`) VALUES
(1, 'Admin', 'admin@example.com', '2025-05-06 19:23:56', '$2y$12$QjmxCCcNF2eFmjH8PjeJz.D7iK9sIZA/BeOYopSUHtXHdwZ9pkk.q', 'admin', 'elL6ACi9U4WVLPggIjaCEPwSYqS2uDapmPl0uy5aIWSLdgRU9pi6O8yA5lLn', '2025-05-06 19:23:56', '2025-05-06 19:23:56', 1),
(2, 'Utilisateur', 'user@example.com', '2025-05-06 19:23:56', '$2y$12$o6dGafA4GRT5f27VRiEYHOFQCoEbnEUWjEaIamZGPXnRiUbzhZJxG', 'user', NULL, '2025-05-06 19:23:56', '2025-05-06 19:23:56', 0),
(3, 'Mrs. Melissa Wuckert', 'novella.deckow@example.org', '2025-05-06 19:24:01', '$2y$12$ilzKa2.N7cyMR5eLIzLpwuizjbMzDlbtxwYvlWWJLZEu42D6xoIPG', 'user', 'ZSQNs1ss18', '2025-05-06 19:24:01', '2025-05-06 19:24:01', 0),
(4, 'Rory Mueller', 'roberbrunner@example.net', '2025-05-06 19:24:01', '$2y$12$ilzKa2.N7cyMR5eLIzLpwuizjbMzDlbtxwYvlWWJLZEu42D6xoIPG', 'user', 'CXE8LmFSLG', '2025-05-06 19:24:02', '2025-05-06 19:24:02', 0),
(5, 'Daryl Bartoletti IV', 'clarabelle03@example.net', '2025-05-06 19:24:01', '$2y$12$ilzKa2.N7cyMR5eLIzLpwuizjbMzDlbtxwYvlWWJLZEu42D6xoIPG', 'user', 'qQmLq6lJo8', '2025-05-06 19:24:02', '2025-05-06 19:24:02', 0),
(6, 'Ignacio Nienow Sr.', 'lindsay.olson@example.org', '2025-05-06 19:24:01', '$2y$12$ilzKa2.N7cyMR5eLIzLpwuizjbMzDlbtxwYvlWWJLZEu42D6xoIPG', 'user', 'spxculHpUP', '2025-05-06 19:24:02', '2025-05-06 19:24:02', 0),
(7, 'Miss Ava Schinner', 'santina.schowalter@example.org', '2025-05-06 19:24:01', '$2y$12$ilzKa2.N7cyMR5eLIzLpwuizjbMzDlbtxwYvlWWJLZEu42D6xoIPG', 'user', 'pfjRXuk7tP', '2025-05-06 19:24:02', '2025-05-06 19:24:02', 0),
(8, 'Paula Grant', 'loberbrunner@example.net', '2025-05-06 19:24:01', '$2y$12$ilzKa2.N7cyMR5eLIzLpwuizjbMzDlbtxwYvlWWJLZEu42D6xoIPG', 'user', 'SFpCa0sRpq', '2025-05-06 19:24:02', '2025-05-06 19:24:02', 0),
(9, 'Mrs. Vivianne Bednar', 'zita19@example.net', '2025-05-06 19:24:01', '$2y$12$ilzKa2.N7cyMR5eLIzLpwuizjbMzDlbtxwYvlWWJLZEu42D6xoIPG', 'user', 'gVDW689J2B', '2025-05-06 19:24:02', '2025-05-06 19:24:02', 0),
(10, 'Ms. Daphne Bahringer PhD', 'ivah.beer@example.com', '2025-05-06 19:24:01', '$2y$12$ilzKa2.N7cyMR5eLIzLpwuizjbMzDlbtxwYvlWWJLZEu42D6xoIPG', 'user', 'cecK2WjejS', '2025-05-06 19:24:02', '2025-05-06 19:24:02', 0),
(11, 'Abigale King', 'prohaska.elinore@example.org', '2025-05-06 19:24:01', '$2y$12$ilzKa2.N7cyMR5eLIzLpwuizjbMzDlbtxwYvlWWJLZEu42D6xoIPG', 'user', '58pETIToCD', '2025-05-06 19:24:02', '2025-05-06 19:24:02', 0),
(12, 'Cheickne', 'ccheickne8@gmail.com', NULL, '$2y$12$tMrnno.WHWgyOT98lmu5xehf/Endv.DWezoeldEHQeaglsCY3IHGi', 'user', NULL, '2025-05-08 08:13:00', '2025-05-08 08:13:00', 0),
(13, 'Mohamed', 'diarramohamedkounady@gmail.com', NULL, '$2y$12$dasWfoWUi6M6w2pZfHmC3uc1N6cspsNjXk19L8B1W1ECd6T0K.A2u', 'user', NULL, '2025-05-08 09:22:16', '2025-05-08 09:22:16', 0),
(14, 'Idrissa Koniba', 'sanogoidrissa7555@gmail.com', NULL, '$2y$12$wGdkbBr.WLXatdwKa/Zxb.0OTTaP37E2J9WO3GE9KTl.tyxBgDcZ.', 'user', NULL, '2025-05-08 10:18:32', '2025-05-08 10:18:32', 0),
(15, 'Grassa merveilles', 'amourmerveillesgrassa@gmail.com', NULL, '$2y$12$rwDoZsvGnuK8uy9ZnBh2Gejh4y9k4JdwkzBrGD71ntJXw9idguYSu', 'user', NULL, '2025-05-08 13:34:30', '2025-05-08 13:34:30', 0),
(16, 'Yac Yac', 'yacyac@email.com', NULL, '$2y$12$bljoXMZE52wHHJA.MUcNN.NarQDokvGTdJCD6mmMWxktnLz239bDO', 'user', NULL, '2025-05-08 18:32:40', '2025-05-08 18:32:40', 0),
(17, 'Majolita', 'majolitasag@gmail.com', NULL, '$2y$12$aRizE7F51n7.j9IX4LZZ2eOoFaxgPXqeKQ.YNjXJPETKc8pYNmAYS', 'user', NULL, '2025-05-19 15:25:52', '2025-05-19 15:25:52', 0),
(18, 'Traoré c', 'cheickby2003@gmail.com', NULL, '$2y$12$R3lgt4kaWaa21PGp0lGFMuX.mw93SReEYOYXA6nI6d9Ce85wY7vIK', 'user', NULL, '2025-05-23 10:19:33', '2025-05-23 10:19:33', 0),
(19, 'Thomas Traoré', 'traorethomas60@gmail.com', NULL, '$2y$12$vWtxCawm6in6.8G3i4LWIeBndIQA4ExpOJleKd2ZrvngZa0pRvida', 'user', NULL, '2025-06-28 13:16:26', '2025-07-01 11:22:50', 0);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `albums`
--
ALTER TABLE `albums`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Index pour la table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`);

--
-- Index pour la table `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_status_history_order_id_foreign` (`order_id`),
  ADD KEY `order_status_history_changed_by_foreign` (`changed_by`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Index pour la table `playlists`
--
ALTER TABLE `playlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `playlists_user_id_foreign` (`user_id`);

--
-- Index pour la table `playlist_song`
--
ALTER TABLE `playlist_song`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `playlist_song_playlist_id_song_id_unique` (`playlist_id`,`song_id`),
  ADD KEY `playlist_song_song_id_foreign` (`song_id`);

--
-- Index pour la table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Index pour la table `songs`
--
ALTER TABLE `songs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `songs_album_id_foreign` (`album_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_index` (`role`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `albums`
--
ALTER TABLE `albums`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT pour la table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `order_status_history`
--
ALTER TABLE `order_status_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `playlists`
--
ALTER TABLE `playlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `playlist_song`
--
ALTER TABLE `playlist_song`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `songs`
--
ALTER TABLE `songs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Contraintes pour la table `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD CONSTRAINT `order_status_history_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_status_history_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `playlists`
--
ALTER TABLE `playlists`
  ADD CONSTRAINT `playlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `playlist_song`
--
ALTER TABLE `playlist_song`
  ADD CONSTRAINT `playlist_song_playlist_id_foreign` FOREIGN KEY (`playlist_id`) REFERENCES `playlists` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `playlist_song_song_id_foreign` FOREIGN KEY (`song_id`) REFERENCES `songs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `songs`
--
ALTER TABLE `songs`
  ADD CONSTRAINT `songs_album_id_foreign` FOREIGN KEY (`album_id`) REFERENCES `albums` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
