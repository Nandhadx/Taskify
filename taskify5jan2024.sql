-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 05, 2024 at 10:23 AM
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
(29, 1, 42, '1703758251_chalogo.jpg'),
(32, 1, 45, '1703758533_chalogo.jpg'),
(37, 1, 50, '1703759067_Website final.docx'),
(38, 1, 50, '1703759067_chalogo.jpg'),
(39, 1, 50, '1703759067_globe-earth-in-hand-icon-vector-13464189.jpg'),
(40, 1, 50, '1703759067_SAT LIGHTS AND POWER 9001 CA.pdf'),
(41, 1, 50, '1703759067_TrustSeal_certificate.pdf'),
(42, 1, 51, '1703759544_chalogo.jpg'),
(43, 1, 52, '1703760014_globe-earth-in-hand-icon-vector-13464189.jpg'),
(44, 1, 53, '1703760081_globe-earth-in-hand-icon-vector-13464189.jpg'),
(45, 1, 54, '1703760675_chalogo.jpg'),
(46, 1, 55, '1703760766_globe-earth-in-hand-icon-vector-13464189.jpg'),
(47, 1, 56, '1703761541_chalogo.jpg'),
(48, 1, 57, '1703769776_Website final.docx'),
(49, 1, 57, '1703769777_globe-earth-in-hand-icon-vector-13464189.jpg'),
(52, 53, 60, '1703845279_chalogo.jpg');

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
(16, 1, 'Java Folder', '2023-12-26 07:00:05', '2023-12-26 07:00:05'),
(17, 1, 'fgfgfg', '2023-12-26 08:04:44', '2023-12-26 08:04:44'),
(18, 1, 'fgfgfgfgfg', '2023-12-26 08:05:09', '2023-12-26 08:05:09'),
(19, 53, 'Java Folder', '2023-12-29 04:51:44', '2023-12-29 04:51:44'),
(20, 1, 'sadasd', '2024-01-04 00:29:28', '2024-01-04 00:29:28'),
(21, 1, 'Java Folder', '2024-01-04 07:45:58', '2024-01-04 07:45:58');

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
  `addedfields` text COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `status`, `user_id`, `folder_id`, `files_id`, `name`, `created_at`, `updated_at`, `project_details`, `project_code`, `project_location`, `project_cost`, `client_name`, `project_due_date`, `addedfields`) VALUES
(33, 0, 1, NULL, NULL, 'Phoebe Carroll', '2023-12-28 04:05:17', '2023-12-28 04:05:17', 'Asperiores unde inci', 'PROJ-20231228-5347', 'Quo nemo sunt moles', '67.00', 'Hammett Higgins', '2014-01-11', NULL),
(34, 0, 1, NULL, NULL, 'Dennis Sykes', '2023-12-28 04:10:50', '2023-12-28 04:10:50', 'Pariatur Expedita a', 'PROJ-20231228-5630', 'Voluptate qui quia t', '63.00', 'Diana Ware', '2015-09-05', NULL),
(36, 0, 1, 16, NULL, 'Drew Hines', '2023-12-28 04:25:52', '2023-12-29 01:10:50', 'Perferendis irure au', 'PROJ-20231228-7266', 'Laboris non providen', '4.00', 'Chaim Maxwell', '2009-09-01', NULL),
(37, 0, 1, 16, NULL, 'Candice Sloan', '2023-12-28 04:35:03', '2024-01-04 00:40:06', 'Enim architecto esse', 'PROJ-20231228-8959', 'Quam cupidatat aliqu', '30.00', 'Leigh Wiley', '1977-02-14', NULL),
(38, 0, 1, 21, NULL, 'Keith Allison', '2023-12-28 04:37:03', '2024-01-04 07:47:55', 'Adipisicing officiis', 'PROJ-20231228-3780', 'Animi praesentium d', '75.00', 'Ina Guerrero', '2007-10-01', NULL),
(42, 0, 1, 18, NULL, 'Joy Meyers', '2023-12-28 04:40:51', '2023-12-29 06:46:17', 'Quis mollitia quos n', 'PROJ-20231228-7686', 'Et elit accusamus d', '17.00', 'Mark Warren', '1972-06-24', NULL),
(45, 0, 1, NULL, NULL, 'Driscoll Workman', '2023-12-28 04:45:33', '2023-12-28 04:45:33', 'Obcaecati vitae irur', 'PROJ-20231228-9946', 'Veniam enim sunt i', '27.00', 'Blaine Manning', '1984-01-04', NULL),
(50, 0, 1, NULL, NULL, 'Lars Woodward', '2023-12-28 04:54:27', '2023-12-28 04:54:27', 'Quis beatae ipsum ea', 'PROJ-20231228-3386', 'Et illum sunt quae', '61.00', 'George Pitts', '1998-01-22', NULL),
(51, 0, 1, NULL, NULL, 'Virginia Sanchez', '2023-12-28 05:02:24', '2023-12-28 05:02:24', 'Alias magnam volupta', 'PROJ-20231228-7582', 'Aut suscipit rerum c', '44.00', 'Alfreda Wooten', '2005-04-02', NULL),
(52, 1, 1, NULL, NULL, 'Nina Avery', '2023-12-28 05:10:14', '2023-12-28 05:10:14', 'Voluptas ipsam autem', 'PROJ-20231228-4129', 'Perferendis voluptat', '85.00', 'Chadwick Lowe', '2002-09-02', ''),
(53, 0, 1, 16, NULL, 'Sharon Henry', '2023-12-28 05:11:21', '2023-12-29 04:45:08', 'Laboriosam sunt vol', 'PROJ-20231228-1505', 'Quos id sit qui co', '90.00', 'Lee Freeman', '1975-03-01', 'ghfghgh'),
(55, 1, 1, 16, 46, 'Keelie Mclaughlin', '2023-12-28 05:22:46', '2023-12-28 05:22:46', 'sdasd', 'PROJ-20231228-4522', 'Quia et consequat C', '2323.00', 'Kadeem Odom', '2023-12-30', ''),
(56, 1, 1, 18, 47, 'comumcation', '2023-12-28 05:35:41', '2023-12-29 01:11:00', 'sdasd', 'PROJ-20231228-5133', 'Quia et consequat C', '11212.00', 'Kadeem Odom', '2023-12-24', ''),
(57, 0, 1, 16, 49, 'Virginia Rhodes', '2023-12-28 07:52:56', '2023-12-28 07:52:57', 'Excepteur necessitat', 'PROJ-20231228-9920', 'Sed et id est natus', '77.00', 'Katelyn Hansen', '2010-04-27', 'Voluptates laudantiu, Excepteur explicabo, Officia cupidatat qu'),
(60, 1, 53, 19, 52, 'Arsenio Chase', '2023-12-29 04:51:19', '2023-12-29 04:52:16', 'Voluptas voluptas mo', 'PROJ-20231229-7182', 'Cupidatat sed sapien', '31.00', 'Wyoming Schultz', '1991-07-16', '');

-- --------------------------------------------------------

--
-- Table structure for table `project_workers`
--

CREATE TABLE `project_workers` (
  `id` bigint(20) NOT NULL,
  `project_id` bigint(20) NOT NULL,
  `admin_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `project_workers`
--

INSERT INTO `project_workers` (`id`, `project_id`, `admin_id`, `user_id`) VALUES
(11, 34, 1, 29),
(12, 36, 1, 31),
(13, 37, 1, 32),
(14, 38, 1, 33),
(15, 42, 1, 37),
(16, 45, 1, 40),
(17, 50, 1, 45),
(18, 51, 1, 46),
(19, 52, 1, 47),
(20, 53, 1, 48),
(21, 54, 1, 49),
(22, 55, 1, 50),
(23, 56, 1, 51),
(24, 57, 1, 52),
(25, 60, 53, 56);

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
(10, 'JavaScript Team', 1, '2023-12-26 07:01:21', '2023-12-26 07:01:21'),
(11, 'Hr Team', 1, '2023-12-26 07:01:32', '2023-12-26 07:01:32'),
(12, 'ghghghg', 1, '2023-12-26 08:05:00', '2023-12-26 08:05:00'),
(13, 'bcvbcvb', 1, '2023-12-26 08:05:26', '2023-12-26 08:05:26'),
(14, 'JavaScript Team', 53, '2023-12-29 04:51:53', '2023-12-29 04:51:53'),
(15, 'sdasd', 1, '2023-12-29 06:50:19', '2023-12-29 06:50:19'),
(16, 'sdasdasd', 1, '2023-12-29 06:50:25', '2023-12-29 06:50:25'),
(17, 'sadasd', 1, '2023-12-29 06:50:33', '2023-12-29 06:50:33'),
(18, 'sdasdasd', 1, '2023-12-29 06:50:39', '2023-12-29 06:50:39'),
(19, 'sdasdsad', 1, '2023-12-29 06:50:48', '2023-12-29 06:50:48'),
(20, 'sdasdsadasdasd', 1, '2023-12-29 06:50:54', '2023-12-29 06:50:54'),
(21, 'sdasd', 1, '2024-01-04 07:48:10', '2024-01-04 07:48:10');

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
(13, 10, 3, 1, '2023-12-28 04:59:12', '2023-12-28 04:59:12'),
(14, 14, 56, 53, '2023-12-29 04:52:04', '2023-12-29 04:52:04');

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
  `added_by` bigint(20) DEFAULT NULL,
  `Designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_premium`, `type`, `added_by`, `Designation`, `phone`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@itsolutionstuff.com', NULL, '$2y$12$ORmLQciDdd9bTtc/l5zOWOktTN9EtVg88lEBBrOeUaYYlDblKEOf.', 1, 1, 0, '0', '0', NULL, '2023-12-23 00:46:12', '2023-12-23 00:46:12'),
(2, 'Manager User', 'manager@itsolutionstuff.com', NULL, '$2y$12$lWyfaaxQLNLa0SevnmNuK.M0WQaZEupsarVmYSJvKYAv5nBal3AQS', 0, 2, 0, '0', '0', NULL, '2023-12-23 00:46:12', '2023-12-23 00:46:12'),
(3, 'User', 'user@itsolutionstuff.com', NULL, '$2y$12$YOZl.Z.SbpA5yufpydZBAOj1vTj/MJ8LcqEqwUtqsIl/8KVPCYCk2', 0, 0, 1, '0', '0', NULL, '2023-12-23 00:46:12', '2023-12-23 00:46:12'),
(45, 'Nandkumarha Gopal', 'nandhagopkumaral.1001.ad@gmail.com', NULL, '$2y$12$3aedty.2vWwx.3R8IVa.t.muU7TnZ8nWDbP7e5tKPFlK7Yj2FeG62', 0, 0, 1, 'prijectane', '09943853450', NULL, '2023-12-28 04:54:27', '2023-12-28 04:54:27'),
(46, 'hsdnasdad', 'nandhagdbsandknasdbaopal.1001.ad@gmail.com', NULL, '$2y$12$SYJMEY.6FyV6DxfoDW2T7.MjDU9R5mKbiZaNVCBjWFYzapSVZvr.u', 0, 0, 1, 'dadasdasdasd', '09943853450', NULL, '2023-12-28 05:02:24', '2023-12-28 05:02:24'),
(47, 'Nandha Gopal', 'nandhago741741pal.1001.ad@gmail.com', NULL, '$2y$12$AKtsp9ITaDfwnQjV0InYdOs0pHmYkreP80e0CSkTfsXDFdbo2ZXkG', 0, 0, 1, 'sdsdff', '09943853450', NULL, '2023-12-28 05:10:14', '2023-12-28 05:10:14'),
(48, 'Nandha G6867885opal', 'nandhago327643pal.1001.ad@gmail.com', NULL, '$2y$12$NeKiqFIBWdXpHq0zpKxywOkCwIkl6bf4ZUkP9cjC1zcuOe34UFE5m', 0, 0, 1, 'sdsd', '09943853450', NULL, '2023-12-28 05:11:22', '2023-12-28 05:11:22'),
(50, 'Nandha Gopal', 'nandhagopal.17159786513001.ad@gmail.com', NULL, '$2y$12$8pSm0gzG/g7cIIsg2hZYSOn84jwtSaU3U3.wm5bqw/TPYRV5X0mQ2', 0, 0, 1, 'dsd', '09943853450', NULL, '2023-12-28 05:22:46', '2023-12-28 05:22:46'),
(51, 'Nandha Gopasdasdal', 'nandhagopal.1001.asdasdasdasdasdad@gmail.com', NULL, '$2y$12$cGNAo5vsD1iuf9raCYRVFOrJMO4RsCaNo.ncT5h0aBlhl4AITD.RK', 0, 0, 1, 'sadasdasdasd', '09943853450', NULL, '2023-12-28 05:35:42', '2023-12-28 05:35:42'),
(52, 'Lisandra Decker', 'fufynucowe@mailinator.com', NULL, '$2y$12$nbEIwTbPQPeQVdZFaNl8ROrO9ji6RfhWNXLW.kHgAO/2w5rUoRXx.', 0, 0, 1, 'Modi ipsa rerum off', '74', NULL, '2023-12-28 07:52:57', '2023-12-28 07:52:57'),
(53, 'nandha', 'nandhagopal.1001.ad@gmail.com', NULL, '$2y$12$ORmLQciDdd9bTtc/l5zOWOktTN9EtVg88lEBBrOeUaYYlDblKEOf.', 0, 1, 0, '0', '0', NULL, '2023-12-23 00:46:12', '2023-12-23 00:46:12'),
(56, 'Nandha Gopal', 'sasadasd@gmail.com', NULL, '$2y$12$MqH/gADkpL.SgXwNo7zT2uVmbuCU5CLBvBaDO9hmelw6Nm7w3C0JC', 0, 0, 53, 'nandhagopasdsdsadl.1001.ad@gmail.com', '09943853450', NULL, '2023-12-29 04:51:20', '2023-12-29 04:51:20'),
(57, 'sadas', 'nandhagopal.1001.2ad@gmail.com', NULL, '$2y$12$zMKhUsiVl2wAeBe5r.CyGeoK66l6cKb06dS0WsCjKjTZnrnBr1XZC', 0, 0, NULL, NULL, NULL, NULL, '2024-01-05 00:18:11', '2024-01-05 00:18:11'),
(59, 'Nandha Gopal', 'nandhagopal.1001.sdsadad@gmail.com', NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-01-05 03:45:39', '2024-01-05 03:45:39');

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
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `folders`
--
ALTER TABLE `folders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `project_workers`
--
ALTER TABLE `project_workers`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `team_user`
--
ALTER TABLE `team_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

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
