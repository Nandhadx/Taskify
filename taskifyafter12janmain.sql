-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 12, 2024 at 08:51 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `taskify`
--

-- --------------------------------------------------------

--
-- Table structure for table `alerts`
--

CREATE TABLE `alerts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attachment`
--

CREATE TABLE `attachment` (
  `id` bigint(20) NOT NULL,
  `admin_id` bigint(20) NOT NULL,
  `project_id` bigint(20) NOT NULL,
  `project_attachment` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `attachment`
--

INSERT INTO `attachment` (`id`, `admin_id`, `project_id`, `project_attachment`) VALUES
(2, 1, 65, '1704538733_globe-earth-in-hand-icon-vector-13464189.jpg'),
(3, 1, 65, '1704543863_TrustSeal_certificate.pdf'),
(4, 1, 65, '1704545175_chalogo.jpg'),
(5, 1, 65, '1704545219_chalogo.jpg'),
(6, 1, 69, '1704712287_Website final.docx'),
(8, 1, 71, '1704712370_globe-earth-in-hand-icon-vector-13464189.jpg'),
(9, 64, 72, '1704863396_Website final.docx');

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` int(10) UNSIGNED NOT NULL,
  `from_user_id` int(10) UNSIGNED DEFAULT NULL,
  `to_user_id` int(10) UNSIGNED DEFAULT NULL,
  `pro_id` int(11) NOT NULL,
  `chat_message` varchar(255) DEFAULT NULL,
  `message_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `chats`
--

INSERT INTO `chats` (`id`, `from_user_id`, `to_user_id`, `pro_id`, `chat_message`, `message_status`, `created_at`, `updated_at`) VALUES
(1, 64, NULL, 0, NULL, NULL, '2024-01-11 11:18:58', '2024-01-11 11:18:58'),
(2, 64, NULL, 0, 'sdsd', NULL, '2024-01-11 11:20:15', '2024-01-11 11:20:15'),
(3, 64, NULL, 0, 'sdsdsad', NULL, '2024-01-11 11:27:19', '2024-01-11 11:27:19'),
(4, 64, NULL, 0, 'sdsad', NULL, '2024-01-11 11:27:23', '2024-01-11 11:27:23'),
(5, 64, NULL, 0, 'sdsd', NULL, '2024-01-11 11:28:41', '2024-01-11 11:28:41'),
(6, 64, NULL, 0, 'sdsd', NULL, '2024-01-11 11:28:43', '2024-01-11 11:28:43'),
(7, 64, NULL, 0, 'sdsd', NULL, '2024-01-11 11:28:47', '2024-01-11 11:28:47'),
(8, 64, NULL, 0, 'sdsd', NULL, '2024-01-11 11:28:49', '2024-01-11 11:28:49'),
(9, 64, NULL, 0, 'sdsd', NULL, '2024-01-11 11:28:51', '2024-01-11 11:28:51'),
(10, 64, NULL, 0, 'sdsd', NULL, '2024-01-11 11:28:52', '2024-01-11 11:28:52'),
(11, 64, NULL, 0, 'sdsad', NULL, '2024-01-11 12:10:17', '2024-01-11 12:10:17'),
(12, 64, NULL, 0, 'sdadasd', NULL, '2024-01-11 12:10:38', '2024-01-11 12:10:38'),
(13, 64, NULL, 0, 'sdasdasd', NULL, '2024-01-11 12:11:27', '2024-01-11 12:11:27'),
(14, 64, NULL, 0, 'sdsd', NULL, '2024-01-11 12:11:39', '2024-01-11 12:11:39'),
(15, 64, NULL, 0, 'sds', NULL, '2024-01-11 12:11:48', '2024-01-11 12:11:48'),
(16, 64, NULL, 0, 'sdsd', NULL, '2024-01-11 12:11:50', '2024-01-11 12:11:50');

-- --------------------------------------------------------

--
-- Table structure for table `chat_requests`
--

CREATE TABLE `chat_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `from_user_id` int(10) UNSIGNED NOT NULL,
  `to_user_id` int(10) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `chat_requests`
--

INSERT INTO `chat_requests` (`id`, `from_user_id`, `to_user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 79, 78, '1', '2024-01-11 07:36:04', '2024-01-11 07:36:04');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `folders`
--

CREATE TABLE `folders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `folders`
--

INSERT INTO `folders` (`id`, `user_id`, `name`, `created_at`, `updated_at`) VALUES
(22, 1, 'Java Folder', '2024-01-08 07:45:21', '2024-01-08 07:45:21'),
(23, 1, 'php folder', '2024-01-08 07:45:37', '2024-01-08 07:45:37'),
(24, 64, 'Java Folder', '2024-01-09 23:42:19', '2024-01-09 23:42:19');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `content` text NOT NULL,
  `createdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(11, '2014_10_12_000000_create_users_table', 1),
(12, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(13, '2014_10_12_100000_create_password_resets_table', 1),
(14, '2019_08_19_000000_create_failed_jobs_table', 1),
(15, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(16, '2023_12_23_055816_manually_create_tables', 1),
(17, '2023_12_23_052917_create_attachments_table', 2),
(18, '2023_12_23_053101_create_teams_table', 2),
(19, '2023_12_23_053216_create_team_user_table', 2),
(20, '2023_12_23_053425_create_notifications_table', 2),
(21, '2023_12_23_053439_create_alerts_table', 2),
(22, '2023_12_23_053643_create_premium_users_table', 2),
(23, '2023_12_23_053706_create_payment_entries_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_entries`
--

CREATE TABLE `payment_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access`
--

CREATE TABLE `personal_access` (
  `id` bigint(255) NOT NULL,
  `user_id` bigint(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `personal_access`
--

INSERT INTO `personal_access` (`id`, `user_id`, `token`, `created_at`) VALUES
(17, 1, '82136112bf9380e98b864327b7431023d8a9f6d720def2788c3aca43ea992a81', '2024-01-08 18:31:29'),
(18, 1, '2623c9e46b97250c8d2e6aff2ed6f6b396a937058e8bbc3bb306386d39efb010', '2024-01-08 18:32:00'),
(19, 1, '7f821851d7eecd9fc64eb067304e44f73dacf074f89769618b5c775293e4b1bf', '2024-01-09 07:14:52'),
(20, 64, '99e3e7eadc56a8bb6817bb02e77e7d0997f05c22b1b99bd096337eeadde22c01', '2024-01-10 10:37:18'),
(21, 64, '34be47a6cad9412aef493913d92e2b6c3ad9154d3480be32cc16c00b3ccee3f9', '2024-01-11 16:44:51'),
(22, 1, '7e5a0415e3495cc15a704244c211c136eef3560d134abfb92df048498864aa15', '2024-01-11 17:51:11'),
(23, 64, '470840d33e0fcd44055a5584dcf75a0cb32324ec343184e56c0cd5d899c7e64b', '2024-01-12 11:04:17'),
(24, 64, '018de5a1dc3d3c1f0ceb1a6c66adf03082d212039f8d6e943eeea691f5be7648', '2024-01-12 12:44:31'),
(25, 64, '571ae079c5c810f0dac10ddb3febd8d17ea7f4556c1abae7edfee65151bd9401', '2024-01-12 12:51:33'),
(26, 1, '3f59752a2a408d973d131f444286796554f8b9e22c008e7c45acb48995bcb5fc', '2024-01-12 13:12:40');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` int(11) NOT NULL,
  `project_count` bigint(11) NOT NULL,
  `team_count` bigint(11) NOT NULL,
  `users_count` bigint(11) NOT NULL,
  `folder_count` bigint(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `project_count`, `team_count`, `users_count`, `folder_count`) VALUES
(1, 1, 1, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `premium_users`
--

CREATE TABLE `premium_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `status` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `folder_id` bigint(20) DEFAULT NULL,
  `files_id` int(11) DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `project_details` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `project_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `project_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `project_cost` decimal(10,2) DEFAULT NULL,
  `client_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `project_due_date` date DEFAULT NULL,
  `project_start_date` date DEFAULT NULL,
  `addedfields` text COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `status`, `user_id`, `folder_id`, `files_id`, `name`, `created_at`, `updated_at`, `project_details`, `project_code`, `project_location`, `project_cost`, `client_name`, `project_due_date`, `project_start_date`, `addedfields`) VALUES
(65, 0, 1, 22, 2, 'Taskify', '2024-01-06 05:28:53', '2024-01-08 07:45:27', 'Taskify Project', 'PROJ-20240106-7365', 'Taskify Project Location', '150000.00', 'Taskify Project Client name', '2024-01-28', '2023-11-14', ''),
(66, 1, 1, NULL, 3, 'Exciteon', '2024-01-06 06:54:23', '2024-01-06 06:54:24', 'Exciteon Details', 'PROJ-20240106-8572', 'Trichy', '20000.00', 'Raja', '2024-01-28', '1899-08-17', ''),
(67, 1, 69, NULL, 4, 'Keelie Mclaughlin', '2024-01-06 07:16:15', '2024-01-06 07:16:15', 'tuy jbhjbb', 'PROJ-20240106-3828', 'Quia et consequat C', '2323.00', 'Kadeem Odom', '2024-01-27', NULL, ''),
(68, 3, 69, NULL, 5, 'Keelie Mclaughlin', '2024-01-06 07:16:59', '2024-01-06 07:16:59', 'tuuyiuy', 'PROJ-20240106-5879', 'eqweqe', '2323.00', 'Kadeem Odom', '2024-01-27', NULL, ''),
(69, 2, 1, 23, 6, 'Nichole Short', '2024-01-08 05:41:27', '2024-01-08 07:45:42', 'Perferendis corrupti', 'PROJ-20240108-5540', 'Sed ipsa pariatur', '70.00', 'Nora Guerra', '1986-02-25', '2024-01-08', ''),
(71, 1, 1, NULL, 8, 'Lev Elliott', '2024-01-08 05:42:50', '2024-01-08 05:42:50', 'Veniam ex velit fug', 'PROJ-20240108-6743', 'Odio dicta illo qui', '26.00', 'Damian Gutierrez', '2009-10-14', '2024-01-08', ''),
(72, 1, 64, 24, 9, 'Jaquelyn Fuller', '2024-01-09 23:39:56', '2024-01-09 23:42:26', 'Sunt consequat Sed', 'PROJ-20240110-4764', 'Aperiam hic est aper', '29.00', 'Karina Hyde', '1971-05-19', '2024-01-10', '');

-- --------------------------------------------------------

--
-- Table structure for table `project_workers`
--

CREATE TABLE `project_workers` (
  `id` bigint(20) NOT NULL,
  `project_id` bigint(20) NOT NULL,
  `admin_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `Accept` int(11) NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `project_workers`
--

INSERT INTO `project_workers` (`id`, `project_id`, `admin_id`, `user_id`, `Accept`) VALUES
(28, 65, 1, 66, 1),
(29, 65, 1, 65, 0),
(30, 66, 1, 67, 2),
(31, 66, 1, 68, 2),
(32, 67, 69, 70, 2),
(33, 67, 69, 71, 2),
(34, 67, 69, 72, 2),
(35, 68, 69, 73, 2),
(36, 69, 1, 74, 2),
(37, 71, 1, 76, 2),
(38, 72, 64, 77, 2);

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin_team_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `name`, `admin_team_id`, `created_at`, `updated_at`) VALUES
(22, 'sdasd', 1, '2024-01-08 02:30:27', '2024-01-08 02:30:27');

-- --------------------------------------------------------

--
-- Table structure for table `team_user`
--

CREATE TABLE `team_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `team_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `team_user`
--

INSERT INTO `team_user` (`id`, `team_id`, `user_id`, `admin_id`, `created_at`, `updated_at`) VALUES
(15, 22, 3, 1, '2024-01-08 07:45:03', '2024-01-08 07:45:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_premium` tinyint(1) NOT NULL DEFAULT 0,
  `type` tinyint(4) NOT NULL DEFAULT 0,
  `register_code` int(5) DEFAULT NULL,
  `added_by` bigint(20) DEFAULT NULL,
  `Designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `connection_id` int(11) DEFAULT NULL,
  `user_status` enum('Offline','Online') COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
--edit
--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_premium`, `type`, `register_code`, `added_by`, `Designation`, `phone`, `remember_token`, `created_at`, `updated_at`, `token`, `connection_id`, `user_status`) VALUES
(1, 'Nandha Gopal', 'admin@itsolutionstuff.com', NULL, '$2y$12$QvlcdA3ofVBjyRZX84oeCOF95lo8sgiwh21wpWGmrQbHBhkz0UAE2', 1, 1, 2919, 0, '0', '0', NULL, '2023-12-23 00:46:12', '2024-01-12 02:12:35', '', 0, 'Offline'),
(2, 'Nandha Gopal', 'manager@itsolutionstuff.com', NULL, '$2y$12$QvlcdA3ofVBjyRZX84oeCOF95lo8sgiwh21wpWGmrQbHBhkz0UAE2', 0, 2, 0, 0, '0', '0', NULL, '2023-12-23 00:46:12', '2023-12-23 00:46:12', '', 0, 'Offline'),
(3, 'Nandha Gopal', 'user@itsolutionstuff.com', NULL, '$2y$12$QvlcdA3ofVBjyRZX84oeCOF95lo8sgiwh21wpWGmrQbHBhkz0UAE2', 0, 0, 0, 1, '0', '0', NULL, '2023-12-23 00:46:12', '2023-12-23 00:46:12', '', 0, 'Offline'),
(64, 'Nandha Gopal', 'nandhagopal.1001.ad@gmail.com', NULL, '$2y$12$QvlcdA3ofVBjyRZX84oeCOF95lo8sgiwh21wpWGmrQbHBhkz0UAE2', 0, 1, 9084, NULL, 'Project manager', NULL, NULL, '2024-01-06 04:06:24', '2024-01-12 01:51:29', '', 0, 'Offline'),
(65, 'Nandha p', 'nandhagopaluuhad@gmail.com', NULL, '$2y$12$mOaT.62SD/NM69ltLmD3wO4Mhf1DdVH7CYMMWdMLejHqGftlj21wC', 0, 1, 7825, NULL, 'Project dev', NULL, NULL, '2024-01-06 07:14:18', '2024-01-06 07:14:18', '', 0, 'Offline'),
(66, 'Nandha Gopal', 'nandhagopal.10013.ad@gmail.com', NULL, '$2y$12$AAFG4OrVCcJliuRj5Lhm5uJJGxBxfcKyMApkv7rPeqSWZtumSUwyi', 0, 0, NULL, 1, 'Project Manager', '09943853450', NULL, '2024-01-06 05:28:54', '2024-01-06 05:28:54', '', 0, 'Offline'),
(67, 'Nandha Gopal', 'Raja.ad@gmail.com', NULL, '$2y$12$jrFCFrbq8/Yw8tPvcPla4OB0spiNCcLnvYae/dEvQ3Un9UoRIM2SK', 0, 0, NULL, 1, 'Manager', '09943853450', NULL, '2024-01-06 06:54:24', '2024-01-06 06:54:24', '', 0, 'Offline'),
(68, 'Manager', 'Exciteon@manager.com', NULL, '$2y$12$wyUh0R3/WwILeH2gEugij.ukr7uUylLY0.eew/sLk56c7IpIYGefe', 0, 0, NULL, 1, 'Manager', '09943853450', NULL, '2024-01-06 06:54:31', '2024-01-06 06:54:31', '', 0, 'Offline'),
(70, 'Nandha Gopal', 'nandhagopal.108080901.ad@gmail.com', NULL, '$2y$12$og9JJn069Dwd.rVEYjmgYe/0kQUrSJ3.kxmM2t5oTfK17xtzJqDeK', 0, 0, NULL, 69, 'sdsd', '09943853450', NULL, '2024-01-06 07:16:16', '2024-01-06 07:16:16', '', 0, 'Offline'),
(71, 'Nandha kumewr', 'nandhagop874552al.1001.ad@gmail.com', NULL, '$2y$12$wc9usrp2q8p8NvBCdifCNOzGRZYE9wxJ6gnhIiTedrK8dn7zTRp7S', 0, 0, NULL, 69, 'sdsd', '09943853450', NULL, '2024-01-06 07:16:20', '2024-01-06 07:16:20', '', 0, 'Offline'),
(72, 'Nandha Gopal', 'nandhagopal.10808090809801.ad@gmail.com', NULL, '$2y$12$w1D/b8b66.Q6skCFXEmYue37bgjQG8Qo.y0BmrsNgF4TyWONUNwfK', 0, 0, NULL, 69, 'sdsd', '09943853450', NULL, '2024-01-06 07:16:22', '2024-01-06 07:16:22', '', 0, 'Offline'),
(73, 'Nandha Gopal', 'nandhagopa66897668l.1001.ad@gmail.com', NULL, '$2y$12$xPOm.m7dw8Yi44l0uOgNduyaSjiw9MslSs/S/aDeLY2YAuk/zt1F2', 0, 0, NULL, 69, 'sadsadasdasd', '09943853450', NULL, '2024-01-06 07:17:00', '2024-01-06 07:17:00', '', 0, 'Offline'),
(74, 'Nandha Gopal', 'nandhagopafsdfl.1001.ad@gmail.com', NULL, '$2y$12$cWSKyhl3aIMMfeVkRGu6a.XRUT6KhIcvdq4nopthCII/KQlgL88Ju', 0, 0, NULL, 1, 'sadsadasdasd', '09943853450', NULL, '2024-01-08 05:41:29', '2024-01-08 05:41:29', '', 0, 'Offline'),
(76, 'Nandha Gopal', 'nandhagopal.10sdasd01.ad@gmail.com', NULL, '$2y$12$NmbE0.JpRfMWfCxn.gj7veoHghdarO5vb0OdyJo/hABnuj4ozyHSG', 0, 0, 2677, 1, 'sdsdfdgdfg', '09943853450', NULL, '2024-01-08 05:42:51', '2024-01-10 00:07:56', '', 0, 'Offline'),
(77, 'Nandha Gopal', 'c', NULL, '$2y$12$sozEyiZNb1Pd50uJSvZOyu04afB9X/Q1o/Hq0hnkYLQtlknOt2ONe', 0, 0, NULL, 64, 'sds', '09943853450', NULL, '2024-01-09 23:39:57', '2024-01-09 23:39:57', '', 0, 'Offline'),
(78, 'commen', 'commen@gmail.com', NULL, '$2y$12$aOI2MiTs5qj3qJkjkFTvz.YqJsuuBuHm3Z6Yavza7kh8RJjipsJH.', 0, 0, NULL, NULL, NULL, NULL, NULL, '2024-01-11 02:02:54', '2024-01-11 02:04:14', '8759bcb4668420a1788e8b42279b7bdb', NULL, NULL),
(79, 'commen2', 'commen2@gmail.com', NULL, '$2y$12$aOI2MiTs5qj3qJkjkFTvz.YqJsuuBuHm3Z6Yavza7kh8RJjipsJH.', 0, 0, NULL, NULL, NULL, NULL, NULL, '2024-01-11 02:02:54', '2024-01-11 02:04:14', '8759bcb4668420a1788e8b42279b7bdb', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alerts`
--
ALTER TABLE `alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `alerts_team_id_foreign` (`team_id`),
  ADD KEY `alerts_project_id_foreign` (`project_id`);

--
-- Indexes for table `attachment`
--
ALTER TABLE `attachment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chat_requests`
--
ALTER TABLE `chat_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `folders`
--
ALTER TABLE `folders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_team_id_foreign` (`team_id`),
  ADD KEY `notifications_project_id_foreign` (`project_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_entries`
--
ALTER TABLE `payment_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_entries_user_id_foreign` (`user_id`);

--
-- Indexes for table `personal_access`
--
ALTER TABLE `personal_access`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `premium_users`
--
ALTER TABLE `premium_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `premium_users_user_id_unique` (`user_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project_workers`
--
ALTER TABLE `project_workers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `team_user`
--
ALTER TABLE `team_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alerts`
--
ALTER TABLE `alerts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attachment`
--
ALTER TABLE `attachment`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `chat_requests`
--
ALTER TABLE `chat_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `folders`
--
ALTER TABLE `folders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_entries`
--
ALTER TABLE `payment_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access`
--
ALTER TABLE `personal_access`
  MODIFY `id` bigint(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `premium_users`
--
ALTER TABLE `premium_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `project_workers`
--
ALTER TABLE `project_workers`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `team_user`
--
ALTER TABLE `team_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alerts`
--
ALTER TABLE `alerts`
  ADD CONSTRAINT `alerts_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `alerts_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
