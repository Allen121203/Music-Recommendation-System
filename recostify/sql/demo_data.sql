-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 27, 2025 at 05:21 AM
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
-- Database: `recostify`
--

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `song_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `user_id`, `song_id`, `created_at`) VALUES
(7, 2, 9, '2025-08-25 10:35:31'),
(29, 2, 28, '2025-08-25 16:42:46'),
(39, 2, 12, '2025-08-25 16:43:19'),
(43, 2, 27, '2025-08-25 17:16:29'),
(44, 2, 10, '2025-08-25 17:16:36'),
(45, 2, 7, '2025-08-25 17:16:42'),
(47, 2, 33, '2025-08-26 03:25:36'),
(48, 2, 1, '2025-08-26 03:25:50'),
(49, 2, 5, '2025-08-26 03:39:11'),
(54, 38, 28, '2025-08-26 07:45:07'),
(55, 37, 36, '2025-08-26 08:24:12'),
(56, 37, 39, '2025-08-26 08:24:15'),
(58, 39, 1, '2025-08-26 06:17:35'),
(59, 38, 2, '2025-08-22 21:04:32'),
(60, 37, 6, '2025-08-15 09:42:06'),
(61, 38, 6, '2025-08-14 13:29:45'),
(62, 39, 6, '2025-08-21 22:59:03'),
(63, 38, 8, '2025-08-19 04:16:12'),
(64, 39, 8, '2025-08-19 20:56:43'),
(65, 2, 11, '2025-08-20 00:18:20'),
(66, 38, 11, '2025-08-24 03:26:42'),
(67, 39, 11, '2025-08-22 09:17:21'),
(68, 37, 12, '2025-08-15 22:16:02'),
(69, 39, 12, '2025-08-24 12:15:06'),
(70, 2, 18, '2025-08-19 22:17:43'),
(71, 37, 18, '2025-08-13 03:14:37'),
(72, 38, 18, '2025-08-24 02:50:56'),
(73, 39, 18, '2025-08-13 22:48:50'),
(74, 2, 20, '2025-08-15 21:42:13'),
(75, 39, 20, '2025-08-23 00:03:58'),
(76, 2, 22, '2025-08-16 08:14:00'),
(77, 38, 22, '2025-08-21 10:27:51'),
(78, 39, 22, '2025-08-24 11:29:43'),
(79, 38, 26, '2025-08-25 06:35:33'),
(80, 2, 29, '2025-08-25 08:29:53'),
(81, 2, 30, '2025-08-25 13:14:06'),
(82, 37, 30, '2025-08-18 19:06:19'),
(83, 38, 30, '2025-08-25 01:45:55'),
(84, 39, 30, '2025-08-23 03:28:07'),
(85, 39, 31, '2025-08-24 11:49:25'),
(86, 2, 32, '2025-08-22 12:39:53'),
(87, 38, 32, '2025-08-22 05:30:36'),
(88, 39, 32, '2025-08-19 02:22:58'),
(89, 37, 33, '2025-08-25 22:07:40'),
(90, 39, 33, '2025-08-15 14:42:40'),
(91, 39, 34, '2025-08-22 23:33:40'),
(92, 38, 36, '2025-08-15 15:08:46'),
(93, 2, 37, '2025-08-21 02:13:18'),
(94, 38, 37, '2025-08-26 01:23:31'),
(95, 38, 39, '2025-08-18 04:27:47'),
(96, 39, 39, '2025-08-15 23:03:40'),
(97, 2, 42, '2025-08-23 11:52:26'),
(98, 37, 42, '2025-08-18 15:56:00'),
(99, 38, 42, '2025-08-13 01:44:38'),
(100, 2, 45, '2025-08-14 10:15:18'),
(101, 37, 45, '2025-08-19 05:58:26'),
(102, 39, 45, '2025-08-26 14:43:34'),
(103, 2, 48, '2025-08-13 04:13:58'),
(104, 37, 53, '2025-08-15 13:28:40'),
(105, 38, 53, '2025-08-16 13:04:41'),
(106, 37, 56, '2025-08-15 00:17:44'),
(107, 38, 56, '2025-08-23 05:57:44'),
(108, 2, 60, '2025-08-25 09:45:30'),
(109, 37, 60, '2025-08-17 17:46:09'),
(110, 38, 60, '2025-08-20 07:39:55'),
(111, 2, 62, '2025-08-19 09:07:43'),
(121, 37, 2, '2025-08-26 21:35:14'),
(122, 2, 3, '2025-08-26 21:35:14'),
(124, 37, 5, '2025-08-26 21:35:14'),
(125, 38, 9, '2025-08-26 21:35:14'),
(126, 38, 13, '2025-08-26 21:35:14'),
(127, 37, 15, '2025-08-26 21:35:14'),
(128, 39, 16, '2025-08-26 21:35:14'),
(129, 39, 17, '2025-08-26 21:35:14'),
(130, 39, 21, '2025-08-26 21:35:14'),
(131, 38, 23, '2025-08-26 21:35:14'),
(132, 39, 24, '2025-08-26 21:35:14'),
(133, 2, 25, '2025-08-26 21:35:14'),
(134, 2, 26, '2025-08-26 21:35:14'),
(135, 37, 27, '2025-08-26 21:35:14'),
(136, 39, 28, '2025-08-26 21:35:14'),
(137, 38, 29, '2025-08-26 21:35:14'),
(138, 38, 33, '2025-08-26 21:35:14'),
(140, 39, 37, '2025-08-26 21:35:14'),
(141, 38, 38, '2025-08-26 21:35:14'),
(142, 37, 40, '2025-08-26 21:35:14'),
(143, 37, 41, '2025-08-26 21:35:14'),
(144, 39, 42, '2025-08-26 21:35:14'),
(145, 37, 43, '2025-08-26 21:35:14'),
(146, 39, 44, '2025-08-26 21:35:14'),
(147, 2, 46, '2025-08-26 21:35:14'),
(148, 2, 47, '2025-08-26 21:35:14'),
(149, 2, 49, '2025-08-26 21:35:14'),
(150, 2, 50, '2025-08-26 21:35:14'),
(151, 38, 51, '2025-08-26 21:35:14'),
(152, 39, 52, '2025-08-26 21:35:14'),
(153, 39, 54, '2025-08-26 21:35:14'),
(154, 38, 55, '2025-08-26 21:35:14'),
(155, 2, 56, '2025-08-26 21:35:14'),
(156, 39, 57, '2025-08-26 21:35:14'),
(157, 2, 58, '2025-08-26 21:35:14'),
(158, 37, 59, '2025-08-26 21:35:14'),
(159, 2, 61, '2025-08-26 21:35:14'),
(160, 38, 62, '2025-08-26 21:35:14'),
(161, 38, 63, '2025-08-26 21:35:14'),
(184, 2, 2, '2025-08-16 02:56:18'),
(185, 39, 2, '2025-08-21 17:51:17'),
(186, 38, 3, '2025-08-19 15:01:42'),
(189, 38, 5, '2025-08-25 03:20:50'),
(190, 2, 6, '2025-08-14 22:43:13'),
(191, 38, 7, '2025-08-22 12:40:00'),
(192, 37, 8, '2025-08-15 00:16:22'),
(193, 37, 9, '2025-08-22 12:54:47'),
(194, 37, 10, '2025-08-22 21:19:52'),
(195, 37, 17, '2025-08-16 06:17:01'),
(196, 2, 21, '2025-08-16 08:31:32'),
(197, 38, 21, '2025-08-23 22:45:13'),
(198, 37, 23, '2025-08-15 21:40:48'),
(199, 39, 23, '2025-08-21 06:11:35'),
(200, 37, 25, '2025-08-13 12:40:00'),
(201, 38, 25, '2025-08-20 21:35:36'),
(202, 38, 27, '2025-08-18 11:44:18'),
(203, 37, 29, '2025-08-15 17:00:58'),
(204, 37, 31, '2025-08-13 10:44:05'),
(205, 38, 31, '2025-08-16 15:19:01'),
(206, 38, 35, '2025-08-24 00:59:13'),
(207, 39, 38, '2025-08-20 14:43:40'),
(208, 2, 40, '2025-08-18 10:30:09'),
(209, 38, 40, '2025-08-13 12:19:10'),
(210, 2, 41, '2025-08-24 05:40:18'),
(211, 38, 43, '2025-08-20 10:40:57'),
(212, 39, 43, '2025-08-16 15:40:05'),
(213, 38, 44, '2025-08-14 22:43:31'),
(214, 38, 45, '2025-08-16 23:41:47'),
(215, 37, 48, '2025-08-14 01:01:10'),
(216, 38, 48, '2025-08-22 04:50:41'),
(217, 39, 48, '2025-08-25 07:35:19'),
(218, 37, 49, '2025-08-24 10:07:29'),
(219, 39, 50, '2025-08-19 16:05:29'),
(220, 2, 51, '2025-08-24 04:05:00'),
(221, 38, 57, '2025-08-25 18:31:14'),
(222, 38, 58, '2025-08-16 01:55:58'),
(223, 39, 60, '2025-08-14 03:22:51'),
(224, 39, 61, '2025-08-21 20:31:38'),
(225, 37, 62, '2025-08-17 16:25:28'),
(226, 39, 63, '2025-08-23 20:26:12'),
(248, 38, 1, '2025-08-15 00:15:35'),
(249, 39, 5, '2025-08-25 03:45:40'),
(250, 2, 15, '2025-08-19 17:25:50'),
(251, 2, 17, '2025-08-15 01:57:29'),
(252, 2, 23, '2025-08-17 14:07:59'),
(253, 37, 24, '2025-08-25 08:07:58'),
(254, 37, 26, '2025-08-25 22:37:52'),
(255, 39, 27, '2025-08-22 22:54:52'),
(256, 37, 32, '2025-08-23 20:23:42'),
(257, 38, 34, '2025-08-23 07:33:50'),
(258, 2, 36, '2025-08-15 07:21:10'),
(259, 2, 38, '2025-08-24 05:06:15'),
(260, 38, 41, '2025-08-22 17:42:31'),
(261, 39, 41, '2025-08-23 07:13:22'),
(262, 37, 44, '2025-08-20 04:13:14'),
(263, 37, 46, '2025-08-21 06:57:26'),
(264, 38, 46, '2025-08-17 19:53:21'),
(265, 37, 47, '2025-08-18 04:44:38'),
(266, 38, 47, '2025-08-20 16:50:34'),
(267, 39, 47, '2025-08-15 09:47:21'),
(268, 38, 49, '2025-08-19 08:13:36'),
(269, 37, 50, '2025-08-23 04:48:26'),
(270, 37, 51, '2025-08-17 03:04:22'),
(271, 39, 51, '2025-08-22 17:59:11'),
(272, 2, 53, '2025-08-15 12:46:34'),
(273, 39, 53, '2025-08-21 03:00:27'),
(274, 2, 54, '2025-08-16 04:37:15'),
(275, 2, 57, '2025-08-16 08:48:36'),
(276, 37, 57, '2025-08-26 04:54:47'),
(277, 37, 58, '2025-08-20 12:18:29'),
(278, 2, 59, '2025-08-20 22:32:41'),
(279, 37, 63, '2025-08-21 21:03:59'),
(310, 38, 12, '2025-08-21 21:23:44'),
(311, 39, 13, '2025-08-15 08:17:56'),
(312, 37, 16, '2025-08-18 00:11:07'),
(313, 38, 16, '2025-08-24 16:41:04'),
(314, 2, 39, '2025-08-17 17:20:27'),
(315, 39, 40, '2025-08-17 08:21:35'),
(316, 2, 55, '2025-08-22 17:31:09'),
(317, 37, 55, '2025-08-21 08:16:30'),
(318, 37, 61, '2025-08-16 12:07:11'),
(325, 37, 7, '2025-08-18 18:40:45'),
(326, 37, 11, '2025-08-22 08:43:11'),
(327, 37, 13, '2025-08-25 15:06:28'),
(328, 39, 15, '2025-08-22 18:59:31'),
(329, 37, 20, '2025-08-17 03:20:18'),
(330, 38, 20, '2025-08-22 20:22:54'),
(331, 39, 25, '2025-08-13 23:22:26'),
(332, 39, 26, '2025-08-16 00:14:27'),
(333, 37, 28, '2025-08-14 05:06:01'),
(334, 39, 29, '2025-08-20 12:49:37'),
(335, 39, 49, '2025-08-24 13:42:42'),
(343, 2, 34, '2025-08-26 22:50:52'),
(344, 2, 35, '2025-08-26 22:56:35'),
(347, 42, 40, '2025-08-27 02:09:00'),
(348, 42, 42, '2025-08-27 02:09:08'),
(349, 42, 45, '2025-08-27 02:09:17');

-- --------------------------------------------------------

--
-- Table structure for table `playlists`
--

CREATE TABLE `playlists` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `is_recommended` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `cover_photo` varchar(255) DEFAULT 'default_playlist.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `playlists`
--

INSERT INTO `playlists` (`id`, `user_id`, `name`, `is_recommended`, `created_at`, `cover_photo`) VALUES
(18, 2, 'rswedwa', 0, '2025-08-25 07:34:56', 'default_playlist.jpg'),
(21, NULL, 'Top Pop Hits', 1, '2025-08-25 08:43:16', 'default_playlist.jpg'),
(22, NULL, 'Chill Study Vibes', 1, '2025-08-25 08:43:16', 'default_playlist.jpg'),
(23, NULL, 'Rock Anthems', 1, '2025-08-25 08:43:16', 'default_playlist.jpg'),
(24, 32, 'adad', 0, '2025-08-25 19:32:32', 'default_playlist.jpg'),
(25, 2, 'Allensss', 0, '2025-08-26 04:13:33', 'default_playlist.jpg'),
(27, 2, 'awd', 0, '2025-08-26 08:02:33', 'default_playlist.jpg'),
(28, 2, 'as', 0, '2025-08-26 08:02:42', 'default_playlist.jpg'),
(29, 2, 'asdx', 0, '2025-08-26 08:02:51', 'default_playlist.jpg'),
(30, NULL, 'z', 1, '2025-08-26 08:17:40', 'default_playlist.jpg'),
(31, 37, 'fefw', 0, '2025-08-26 08:23:43', 'default_playlist.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `playlist_songs`
--

CREATE TABLE `playlist_songs` (
  `id` int(11) NOT NULL,
  `playlist_id` int(11) NOT NULL,
  `song_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `playlist_songs`
--

INSERT INTO `playlist_songs` (`id`, `playlist_id`, `song_id`, `created_at`) VALUES
(3, 18, 1, '2025-08-25 17:24:48'),
(4, 18, 25, '2025-08-25 17:24:48'),
(6, 21, 1, '2025-08-25 17:24:48'),
(7, 21, 2, '2025-08-25 17:24:48'),
(11, 22, 6, '2025-08-25 17:24:48'),
(12, 22, 7, '2025-08-25 17:24:48'),
(13, 22, 8, '2025-08-25 17:24:48'),
(14, 22, 9, '2025-08-25 17:24:48'),
(15, 22, 10, '2025-08-25 17:24:48'),
(16, 23, 11, '2025-08-25 17:24:48'),
(17, 23, 12, '2025-08-25 17:24:48'),
(18, 23, 13, '2025-08-25 17:24:48'),
(20, 23, 15, '2025-08-25 17:24:48'),
(27, 31, 35, '2025-08-26 08:23:52'),
(28, 31, 36, '2025-08-26 08:23:56'),
(29, 22, 46, '2025-08-26 08:50:23'),
(30, 21, 46, '2025-08-26 08:50:23'),
(31, 30, 41, '2025-08-26 08:50:38'),
(32, 22, 41, '2025-08-26 08:50:38'),
(33, 21, 41, '2025-08-26 08:50:38'),
(34, 23, 51, '2025-08-26 09:34:10');

-- --------------------------------------------------------

--
-- Table structure for table `songs`
--

CREATE TABLE `songs` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `artist` varchar(100) NOT NULL,
  `album` varchar(100) DEFAULT '',
  `genre` varchar(50) NOT NULL,
  `album_photo` varchar(255) DEFAULT 'default.jpg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `likes` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `songs`
--

INSERT INTO `songs` (`id`, `title`, `artist`, `album`, `genre`, `album_photo`, `created_at`, `likes`) VALUES
(1, 'Blinding Lights', 'The Weeknd', 'After Hours', 'Pop', 'default1.jpg', '2025-08-25 06:45:36', 3),
(2, 'Die For You', 'The Weeknd', 'Starboy', 'R&B', '68ae4ee90c6a0.png', '2025-08-25 06:45:36', 4),
(3, 'Save Your Tears', 'The Weeknd', 'After Hours', 'Pop', '68ae4f01863d1.jfif', '2025-08-25 06:45:36', 2),
(5, 'All Too Well', 'Taylor Swift', 'Red', 'Pop', '68ae41a9b8d22.jpg', '2025-08-25 06:45:36', 4),
(6, 'Shake It Off', 'Taylor Swift', '1989', 'Pop', 'default1.jpg', '2025-08-25 06:45:36', 4),
(7, 'Photograph', 'Nickelback', 'All the Right Reasons', 'Rock', '68ae4de63e825.jpg', '2025-08-25 06:45:36', 3),
(8, 'How You Remind Me', 'Nickelback', 'Silver Side Up', 'Rock', '68ae4dfbbc22d.jpg', '2025-08-25 06:45:36', 3),
(9, 'Far Away', 'Nickelback', 'All the Right Reasons', 'Rock', '68ae40c73bfad.jfif', '2025-08-25 06:45:36', 3),
(10, 'MAPA', 'SB19', 'Pagsibol', 'OPM', '68ae4ec1ed463.jfif', '2025-08-25 06:45:36', 2),
(11, 'Gento', 'SB19', 'Pagsibol', 'OPM', '68ae4ec7c7cb4.jpg', '2025-08-25 06:45:36', 4),
(12, 'What?', 'SB19', 'Pagsibol', 'OPM', '68ae41566e972.jpg', '2025-08-25 06:45:36', 4),
(13, 'Leaves', 'Ben&Ben', 'Limasawa Street', 'OPM', 'default1.jpg', '2025-08-25 06:45:36', 3),
(15, 'Maybe the Night', 'Ben&Ben', 'Single', 'OPM', '68ae40f4c8d23.jfif', '2025-08-25 06:45:36', 3),
(16, 'Where Do We Go Now?', 'Gracie Abrams', 'Good Riddance', 'Indie', '68ae413ba82b9.jpg', '2025-08-25 06:45:36', 3),
(17, 'I Miss You, I’m Sorry', 'Gracie Abrams', 'Minor', 'Indie', '68ae40e066af0.jpeg', '2025-08-25 06:45:36', 3),
(18, '21', 'Gracie Abrams', 'This Is What It Feels Like', 'Indie', '68ae418282831.webp', '2025-08-25 06:45:36', 4),
(20, 'Mundo', 'IV of Spades', 'Single', 'OPM', '68ae4e868c5ad.jfif', '2025-08-25 06:45:36', 4),
(21, 'Come Inside of My Heart', 'IV of Spades', 'CLAPCLAPCLAP!', 'OPM', '68ae4e9c5f394.jfif', '2025-08-25 06:45:36', 3),
(22, 'Lowkey', 'NIKI', 'wanna take this downtown?', 'R&B', '68ae4e1466ea4.jpg', '2025-08-25 06:45:36', 3),
(23, 'Every Summertime', 'NIKI', 'Shang-Chi OST', 'Pop', 'default1.jpg', '2025-08-25 06:45:36', 4),
(24, 'La La Lost You', 'NIKI', 'Head in the Clouds II', 'R&amp;B', '68acb507af996.png', '2025-08-25 06:45:36', 2),
(25, 'drivers license', 'Olivia Rodrigo', 'SOUR', 'Pop', 'default1.jpg', '2025-08-25 06:45:36', 4),
(26, 'good 4 u', 'Olivia Rodrigo', 'SOUR', 'Pop', 'default1.jpg', '2025-08-25 06:45:36', 4),
(27, 'Adore You', 'Harry Styles', 'Fine Line', 'Pop', '68ae40a1590f6.png', '2025-08-25 06:45:36', 4),
(28, 'As It Was', 'Harry Styles', 'Harry’s House', 'Pop', 'default1.jpg', '2025-08-25 06:45:36', 4),
(29, 'Peaches', 'Justin Bieber', 'Justice', 'R&B', '68ae4e40881b6.jpg', '2025-08-25 06:45:36', 4),
(30, 'Sorry', 'Justin Bieber', 'Purpose', 'Pop', '68ae4e2e0679c.png', '2025-08-25 06:45:36', 4),
(31, 'Perfect', 'Ed Sheeran', 'Divide', 'Pop', 'default1.jpg', '2025-08-25 06:45:36', 3),
(32, 'Shape of You', 'Ed Sheeran', 'Divide', 'Pop', '68ae4e58bc2f5.jpg', '2025-08-25 06:45:36', 4),
(33, 'The Man Who Can&#039;t Be Moved', 'The Script', '', 'R&amp;B', '68acb5e90b060.png', '2025-08-25 19:13:45', 4),
(34, 'Blinding Lights', 'The Weeknd', 'After Hours', 'Pop', '68ae3f2e6881d.png', '2025-08-26 04:18:11', 3),
(35, 'Die For You', 'The Weeknd', 'Starboy', 'R&B', '68ae3f4d1c0a6.png', '2025-08-26 04:18:11', 2),
(36, 'Save Your Tears', 'The Weeknd ft. Ariana Grande', 'After Hours', 'Pop', '68ae3f7245047.png', '2025-08-26 04:18:11', 3),
(37, 'Shape of You', 'Ed Sheeran', 'Divide', 'Pop', '68ae3f8a1bf37.png', '2025-08-26 04:18:11', 3),
(38, 'Perfect', 'Ed Sheeran', 'Divide', 'Pop', '68ae3f9e7ad10.jpg', '2025-08-26 04:18:11', 3),
(39, 'Thinking Out Loud', 'Ed Sheeran', 'x', 'Pop', '68ae3fb871ce2.png', '2025-08-26 04:18:11', 4),
(40, 'Love Story', 'Taylor Swift', 'Fearless', 'Country', '68ae3fd23298a.jfif', '2025-08-26 04:18:11', 5),
(41, 'Anti-Hero', 'Taylor Swift', 'Midnights', 'Pop', '68ae3feb364c6.png', '2025-08-26 04:18:11', 4),
(42, 'Blank Space', 'Taylor Swift', '1989', 'Pop', '68ae40003bfb5.png', '2025-08-26 04:18:11', 5),
(43, 'God\'s Plan', 'Drake', 'Scorpion', 'Hip-Hop', '68ae40144c2cd.jpg', '2025-08-26 04:18:11', 3),
(44, 'Hotline Bling', 'Drake', 'Views', 'Hip-Hop', '68ae4028f2e01.jfif', '2025-08-26 04:18:11', 3),
(45, 'One Dance', 'Drake', 'Views', 'Afrobeats', '68ae4121de532.jpg', '2025-08-26 04:18:11', 5),
(46, 'Uptown Funk', 'Bruno Mars', 'Uptown Special', 'Funk', '68ae4d45220fd.jpg', '2025-08-26 04:18:11', 3),
(47, 'Just the Way You Are', 'Bruno Mars', 'Doo-Wops & Hooligans', 'Pop', '68ae4d173fa72.png', '2025-08-26 04:18:11', 4),
(48, 'That\'s What I Like', 'Bruno Mars', '24K Magic', 'R&B', 'default1.jpg', '2025-08-26 04:18:11', 4),
(49, '7 rings', 'Ariana Grande', 'Thank U, Next', 'Pop', '68ae41967cf9d.png', '2025-08-26 04:18:11', 4),
(50, 'No Tears Left To Cry', 'Ariana Grande', 'Sweetener', 'Pop', '68ae410ba396a.png', '2025-08-26 04:18:11', 3),
(51, 'Into You', 'Ariana Grande', 'Dangerous Woman', 'Pop', 'default1.jpg', '2025-08-26 04:18:11', 4),
(52, 'Dynamite', 'BTS', 'BE', 'K-Pop', '68ae404435813.png', '2025-08-26 04:18:11', 1),
(53, 'Butter', 'BTS', 'Butter', 'K-Pop', '68ae405799682.png', '2025-08-26 04:18:11', 4),
(54, 'Boy With Luv', 'BTS', 'Map of the Soul: Persona', 'K-Pop', 'default1.jpg', '2025-08-26 04:18:11', 2),
(55, 'drivers license', 'Olivia Rodrigo', 'SOUR', 'Pop', '68ae41dada0d2.png', '2025-08-26 04:18:11', 3),
(56, 'good 4 u', 'Olivia Rodrigo', 'SOUR', 'Pop Rock', '68ae40758c660.jpg', '2025-08-26 04:18:11', 3),
(57, 'vampire', 'Olivia Rodrigo', 'GUTS', 'Pop', '68ae416921c87.jpg', '2025-08-26 04:18:11', 4),
(58, 'Bad Guy', 'Billie Eilish', 'When We All Fall Asleep, Where Do We Go?', 'Pop', '68ae41c299195.jpg', '2025-08-26 04:18:11', 3),
(59, 'Happier Than Ever', 'Billie Eilish', 'Happier Than Ever', 'Alternative', '68ae4d5f97504.png', '2025-08-26 04:18:11', 2),
(60, 'Ocean Eyes', 'Billie Eilish', 'Don\'t Smile at Me', 'Indie Pop', '68ae4d81601d3.png', '2025-08-26 04:18:11', 4),
(61, 'Yellow', 'Coldplay', 'Parachutes', 'Alternative Rock', '68ae4d9e2069b.JPG', '2025-08-26 04:18:11', 3),
(62, 'Fix You', 'Coldplay', 'X&Y', 'Alternative Rock', 'default1.jpg', '2025-08-26 04:18:11', 3),
(63, 'Viva La Vida', 'Coldplay', 'Viva La Vida or Death and All His Friends', 'Pop Rock', '68ae4dbf93f45.png', '2025-08-26 04:18:11', 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin','superadmin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Super Admin', 'superadmin@recostify.com', 'superadmin', '9fa7b1c3f5ae1bbcd5a9a444acbeba2c0ce3eeecea3508d25964dac2fb29bd64', 'superadmin', '2025-08-25 06:45:36'),
(2, 'Johnella A. Nepomuceno', 'allennepo@gmail.com', NULL, 'b4e7639b087abe6dbe9051f4a63dd035f216d844fe34573822ee7502f254ec93', 'user', '2025-08-25 06:51:10'),
(32, 'admin1', 'admin1@gmail.com', 'admin1', 'b4e7639b087abe6dbe9051f4a63dd035f216d844fe34573822ee7502f254ec93', 'admin', '2025-08-25 18:18:07'),
(33, 'Admin2', 'admin2@gmail.com', 'admin2', 'b4e7639b087abe6dbe9051f4a63dd035f216d844fe34573822ee7502f254ec93', 'admin', '2025-08-25 18:18:22'),
(35, 'Admin3', 'admin3@gmail.com', 'admin3@recostify.com', '9fa7b1c3f5ae1bbcd5a9a444acbeba2c0ce3eeecea3508d25964dac2fb29bd64', 'admin', '2025-08-26 04:40:33'),
(36, 'admin4', 'admin4@gmail.com', 'admin4', '9fa7b1c3f5ae1bbcd5a9a444acbeba2c0ce3eeecea3508d25964dac2fb29bd64', 'admin', '2025-08-26 04:40:53'),
(37, 'Allen Nepo', 'allennepo12@gmail.com', NULL, 'b4e7639b087abe6dbe9051f4a63dd035f216d844fe34573822ee7502f254ec93', 'user', '2025-08-26 04:48:37'),
(38, 'Johnella A. Nepomuceno', 'devscarbin@gmail.com', 'devscarbin', '$2y$10$vZ/6dqWLxfr/KBGNWRpoyuwL/QDNuuYXNoH5O0/CTu2DVGDn83kAi', 'user', '2025-08-26 07:44:27'),
(39, 'admin1', 'admin10@gmail.com', NULL, '$2y$10$MJf.auytUeQ76/YlU.4h9eFBGPtvEApf/17/JSxL7S0TiN1qdLyM.', 'user', '2025-08-26 09:31:22'),
(42, 'devs carbin', 'devs@gmail.com', NULL, 'b4e7639b087abe6dbe9051f4a63dd035f216d844fe34573822ee7502f254ec93', 'user', '2025-08-27 02:08:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_user_song` (`user_id`,`song_id`),
  ADD KEY `song_id` (`song_id`);

--
-- Indexes for table `playlists`
--
ALTER TABLE `playlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `playlist_songs`
--
ALTER TABLE `playlist_songs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_playlist_song` (`playlist_id`,`song_id`),
  ADD KEY `song_id` (`song_id`);

--
-- Indexes for table `songs`
--
ALTER TABLE `songs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=350;

--
-- AUTO_INCREMENT for table `playlists`
--
ALTER TABLE `playlists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `playlist_songs`
--
ALTER TABLE `playlist_songs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `songs`
--
ALTER TABLE `songs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`song_id`) REFERENCES `songs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `playlists`
--
ALTER TABLE `playlists`
  ADD CONSTRAINT `playlists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `playlist_songs`
--
ALTER TABLE `playlist_songs`
  ADD CONSTRAINT `playlist_songs_ibfk_1` FOREIGN KEY (`playlist_id`) REFERENCES `playlists` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `playlist_songs_ibfk_2` FOREIGN KEY (`song_id`) REFERENCES `songs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
