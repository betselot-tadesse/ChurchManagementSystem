-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 18, 2023 at 09:08 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `church_management_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `advertisements`
--

CREATE TABLE `advertisements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `alamas`
--

CREATE TABLE `alamas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `alamas`
--

INSERT INTO `alamas` (`id`, `description`, `created_at`, `updated_at`) VALUES
(2, 'Aut esse sit conseq', '2023-08-14 11:52:02', '2023-08-14 11:52:02'),
(3, 'sewochin lemabkbat', '2023-08-14 22:48:58', '2023-08-14 22:48:58'),
(5, 'Ut autem pariatur D', '2023-08-17 01:18:59', '2023-08-17 01:18:59'),
(6, 'Sit blanditiis velit', '2023-08-17 22:36:55', '2023-08-17 22:36:55'),
(7, 'Ducimus quia dolore', '2023-08-17 22:37:01', '2023-08-17 22:37:01'),
(8, 'Rerum sint suscipit', '2023-08-17 22:37:09', '2023-08-17 22:37:09'),
(9, 'lkafjalkjflkdasjf\r\nakldfkjalkjdflkajdf\r\nafkldsakjflakjf adlkfjlakdjfla\r\nadfkjalkdjf adklfjlaksdjf afjldkajfa\r\nadfalsdjfla', '2023-08-17 22:41:08', '2023-08-17 22:41:08');

-- --------------------------------------------------------

--
-- Table structure for table `answerquestions`
--

CREATE TABLE `answerquestions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `questions` varchar(255) NOT NULL,
  `answers` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `answerquestions`
--

INSERT INTO `answerquestions` (`id`, `questions`, `answers`, `created_at`, `updated_at`) VALUES
(1, 'what is your names', 'yared', '2023-08-14 22:48:22', '2023-08-14 22:48:22'),
(3, 'Dolor non aut conseq', 'Dignissimos aliqua', '2023-08-17 22:37:50', '2023-08-17 22:37:50'),
(4, 'Reiciendis magnam mi', 'Qui dignissimos vel', '2023-08-17 22:37:56', '2023-08-17 22:38:03'),
(5, 'Dolor non aut conseq', 'Esse officia velit', '2023-08-17 22:38:14', '2023-08-17 22:38:14'),
(6, 'Dolor non aut conseq', 'In amet reiciendis', '2023-08-18 00:03:36', '2023-08-18 00:03:36');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `description`, `image`, `created_at`, `updated_at`) VALUES
(3, 'banner i', 'about this chruech', 'slider1_1692296062.jpg', '2023-08-17 22:14:22', '2023-08-17 22:14:22'),
(4, 'banner2', 'alfkadlkf', 'slide3_1692296078.jpg', '2023-08-17 22:14:38', '2023-08-17 22:14:38'),
(5, 'banner', 'asdlfkja', 'slider2_1692296095.jpg', '2023-08-17 22:14:55', '2023-08-17 22:14:55');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `status` int(2) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `description`, `image`, `video`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Cupidatat id ea dol', 'Aute aliquip pariatu', 'patriarch3_1692296936.jpg', NULL, 1, '2023-08-17 22:28:56', '2023-08-17 22:28:59'),
(3, 'Dolorum placeat ven', 'Pariatur Ut non quo', 'images_1692296954.jpeg', NULL, 1, '2023-08-17 22:29:14', '2023-08-17 22:29:17'),
(4, 'Id eius accusantium', 'Et omnis nihil conse', 'beal_1692297091.jpg', NULL, 1, '2023-08-17 22:31:31', '2023-08-17 22:35:37');

-- --------------------------------------------------------

--
-- Table structure for table `bologs`
--

CREATE TABLE `bologs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `email`, `title`, `message`, `created_at`, `updated_at`) VALUES
(12, 'Carter Schmidt', 'nesamo@mailinator.com', 'Consequatur eligendi', 'In quidem quo occaec', '2023-08-18 10:55:41', '2023-08-18 10:55:41');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `isetoches`
--

CREATE TABLE `isetoches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `isetoches`
--

INSERT INTO `isetoches` (`id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(3, 'Facere magni nostrud', 'Perferendis est magn', '2023-08-17 22:35:57', '2023-08-17 22:35:57'),
(4, 'Est unde autem nulla', 'Eum ut quas consequu', '2023-08-17 22:36:09', '2023-08-17 22:36:09'),
(5, 'Fugit repellendus', 'Ipsum laudantium r', '2023-08-17 22:36:15', '2023-08-17 22:36:15'),
(6, 'Vel voluptatem sed e', 'Minima optio non au', '2023-08-17 22:36:23', '2023-08-17 22:36:23'),
(7, 'Nulla quia molestias', 'Est impedit consect', '2023-08-17 22:36:31', '2023-08-17 22:36:31'),
(8, 'Excepteur enim illo', 'Elit ut consequatur', '2023-08-17 22:36:43', '2023-08-17 22:36:43');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2023_08_13_192109_create_blogs_table', 1),
(7, '2023_08_13_201939_create_questions_table', 1),
(8, '2023_08_13_204351_create_answerquestions_table', 1),
(9, '2023_08_13_214928_create_isetoches_table', 1),
(10, '2023_08_14_072905_create_alamas_table', 1),
(11, '2023_08_14_190547_create_banners_table', 2),
(12, '2014_10_12_200000_add_two_factor_columns_to_users_table', 3),
(13, '2022_09_17_141058_create_sessions_table', 3),
(14, '2023_08_08_085525_create_bologs_table', 3),
(15, '2023_08_08_113300_create_advertisements_table', 3),
(16, '2023_08_15_184037_create_students_table', 4),
(17, '2023_08_16_130614_create_nesha_abats_table', 5),
(18, '2023_08_16_203134_create_contact_us_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `nesha_abats`
--

CREATE TABLE `nesha_abats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nesha_abats`
--

INSERT INTO `nesha_abats` (`id`, `name`, `image`, `created_at`, `updated_at`) VALUES
(3, 'Desirae Dennis', 'graducation_1692306845.jpg', '2023-08-18 01:14:05', '2023-08-18 01:14:05');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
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
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `question`, `created_at`, `updated_at`) VALUES
(1, 'what is your names', '2023-08-14 22:48:01', '2023-08-14 22:48:08'),
(3, 'Reiciendis magnam mi', '2023-08-17 22:37:24', '2023-08-17 22:37:24'),
(4, 'Doloremque magna ex', '2023-08-17 22:37:30', '2023-08-17 22:37:30'),
(5, 'Dolor non aut conseq', '2023-08-17 22:37:39', '2023-08-17 22:37:39'),
(7, 'hi', '2023-08-17 23:54:07', '2023-08-17 23:54:07');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('6azS8UoS1HQmTSzwFQW1MirlmzkjmZg4qahfPVpR', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/115.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSkZ4UTFBT2RMQzl2YXAyOE1VaGt6eTdGanJ0a2s3NlZsZjZvUnlTUCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1692128274);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bach` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `kirstina` varchar(255) DEFAULT NULL,
  `birth_place` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `wereda` varchar(255) DEFAULT NULL,
  `mother_language` varchar(255) DEFAULT NULL,
  `other_language` varchar(255) DEFAULT NULL,
  `univeristy` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `program` varchar(255) DEFAULT NULL,
  `yetemirt_derega` varchar(255) DEFAULT NULL,
  `tesatfo_alchu` varchar(255) DEFAULT NULL,
  `betignaw_wist_tesatefachu` varchar(255) DEFAULT NULL,
  `yetemark_course` varchar(255) DEFAULT NULL,
  `ye_temarkibet_betekristan_sim` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `ye_chiger_gize_tetari` varchar(255) DEFAULT NULL,
  `ye_chiger_gize_phone` varchar(255) DEFAULT NULL,
  `ye_nesaha_abat_ale` varchar(255) DEFAULT NULL,
  `ye_nesaha_abat_sim` varchar(255) DEFAULT NULL,
  `ye_sefer_new_ahu_yemitnorew` varchar(255) DEFAULT NULL,
  `kihenet_alot` varchar(255) DEFAULT NULL,
  `sintegna_amat` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `bach`, `image`, `first_name`, `last_name`, `middle_name`, `gender`, `kirstina`, `birth_place`, `city`, `wereda`, `mother_language`, `other_language`, `univeristy`, `department`, `program`, `yetemirt_derega`, `tesatfo_alchu`, `betignaw_wist_tesatefachu`, `yetemark_course`, `ye_temarkibet_betekristan_sim`, `phone`, `facebook`, `email`, `ye_chiger_gize_tetari`, `ye_chiger_gize_phone`, `ye_nesaha_abat_ale`, `ye_nesaha_abat_sim`, `ye_sefer_new_ahu_yemitnorew`, `kihenet_alot`, `sintegna_amat`, `created_at`, `updated_at`) VALUES
(4, 'Amahric', 'download_1692177694.jpeg', 'yared', 'Beach', 'Quentin Lee', NULL, 'Voluptatem rerum pos', 'Impedit perferendis', 'Placeat sequi ex id', 'Voluptatibus aut tem', 'Asperiores sed exerc', 'Aliqua Ullam ad arc', 'Exercitationem aliqu', 'Distinctio Sint bla', 'weekend', 'Degree', 'yeleginim', NULL, NULL, NULL, '+1 (891) 548-7683', 'Sed fuga In perspic', 'xeqen@mailinator.com', 'Repudiandae officia', '+1 (137) 876-8554', 'awo', 'Desirae Dennis', 'Recusandae Officiis', 'Incidunt alias aper', 'Est est sed repelle', '2023-08-16 12:43:30', '2023-08-18 01:53:03'),
(15, 'Oromic', 'graducation_1692307037.jpg', 'Kaitlin', 'Rich', 'Griffin Delaney', 'Dhiraa', 'Aut voluptatum sint', 'Velit ea consequatur', 'Omnis esse quam vero', 'Duis est aut est vol', 'Labore voluptatem ar', 'Cum voluptate volupt', 'Facere aliquid obcae', 'Fugiat hic officia d', 'Guyyaa', 'Degree', 'Lakki', NULL, NULL, NULL, '+1 (791) 325-8293', 'Et nemo est quis lib', 'yared@gmail.com', 'Amet dolor deleniti', '+1 (961) 569-7676', 'eyyee', 'Desirae Dennis', 'Ut qui error nihil a', 'Ex laboris reprehend', 'Voluptatibus ad proi', '2023-08-18 01:17:17', '2023-08-18 01:17:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `status` varchar(2) NOT NULL DEFAULT '0',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `image`, `role`, `status`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'yareda', 'yared@gmail.com', 'download_1692341784.jpeg', 'Admin', '1', NULL, '$2y$10$0Udq15PEOlouuzI6eyPnaey9wFb2vW32PusOIP1nZKQ2qACYHNabW', NULL, NULL, NULL, 'TMuyq2MuACwmMf5b8q0fkuPkBZlURTymC1Cmopj6vWdVoDZ2CBaDu61w6ZIC', '2023-08-14 11:47:01', '2023-08-18 10:56:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `advertisements`
--
ALTER TABLE `advertisements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alamas`
--
ALTER TABLE `alamas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `answerquestions`
--
ALTER TABLE `answerquestions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bologs`
--
ALTER TABLE `bologs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `isetoches`
--
ALTER TABLE `isetoches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nesha_abats`
--
ALTER TABLE `nesha_abats`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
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
-- AUTO_INCREMENT for table `advertisements`
--
ALTER TABLE `advertisements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `alamas`
--
ALTER TABLE `alamas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `answerquestions`
--
ALTER TABLE `answerquestions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bologs`
--
ALTER TABLE `bologs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `isetoches`
--
ALTER TABLE `isetoches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `nesha_abats`
--
ALTER TABLE `nesha_abats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
