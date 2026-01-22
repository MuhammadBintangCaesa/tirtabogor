-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2024 at 02:29 PM
-- Server version: 10.4.14-MariaDB
-- PHP Version: 7.4.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` int(10) UNSIGNED NOT NULL,
  `caption` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `caption`, `image`, `created_at`, `updated_at`) VALUES
(1, '<p>Taman Wisata Pemandian Air Panas Tirta Sayaga adalah destinasi wisata alami yang menawarkan manfaat kesehatan sekaligus pengalaman relaksasi. Terletak di Desa Bojong Indah, Kecamatan Parung, Kabupaten Bogor, pemandian ini dikenal karena air panas alaminya yang kaya akan mineral penting seperti belerang, kapur, dan garam, yang dipercaya memiliki khasiat untuk membantu mengatasi berbagai macam penyakit.</p>\r\n\r\n<p>Dikelola secara profesional oleh BUMD Sayaga Wisata Bogor, tempat ini dirancang untuk memberikan kenyamanan dan keamanan bagi semua pengunjung. Nikmati kehangatan alami sambil melepas penat di lingkungan yang tenang dan asri. Tirta Sayaga bukan hanya tempat beristirahat, tetapi juga ruang untuk memulihkan tubuh dan pikiran Anda.</p>', '1732498424_logo.png', NULL, '2024-11-24 18:33:44');

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('PUBLISH','DRAFT') COLLATE utf8mb4_unicode_ci NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_by` int(11) DEFAULT NULL,
  `delete_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `slug`, `content`, `status`, `create_by`, `update_by`, `delete_by`, `created_at`, `updated_at`) VALUES
(1, 'Manfaat Mandi Air Panas', 'manfaat-mandi-air-panas', '<p>Mandi air panas memiliki banyak manfaat, di antaranya:</p>\r\n\r\n<ul>\r\n	<li>\r\n	<p><strong>Mengatasi sembelit</strong></p>\r\n\r\n	<p>Mandi air hangat yang dicampur dengan garam Epsom dapat membantu mengatasi sembelit.&nbsp;</p>\r\n	</li>\r\n</ul>\r\n\r\n<ul>\r\n	<li>\r\n	<p><strong>Meningkatkan kualitas tidur</strong></p>\r\n\r\n	<p>Mandi air hangat di malam hari dapat membantu mengatasi insomnia atau sulit tidur.&nbsp;</p>\r\n	</li>\r\n</ul>\r\n\r\n<ul>\r\n	<li>\r\n	<p><strong>Meredakan stres</strong></p>\r\n\r\n	<p>Mandi air hangat dapat membuat tubuh melepaskan hormon endorfin yang bisa memicu rasa nyaman dan bahagia.&nbsp;</p>\r\n	</li>\r\n</ul>\r\n\r\n<ul>\r\n	<li>\r\n	<p><strong>Membuka pori-pori kulit</strong></p>\r\n\r\n	<p>Air hangat dapat mengangkat kotoran yang tersumbat di pori-pori kulit.&nbsp;</p>\r\n	</li>\r\n</ul>\r\n\r\n<ul>\r\n	<li>\r\n	<p><strong>Meningkatkan kesehatan otak</strong></p>\r\n\r\n	<p>Mandi air hangat dapat menstimulasi otak untuk menimbulkan brain derived neurotrophic factor (BDNF) yang dapat meningkatkan kemampuan otak dalam mempelajari sesuatu dan mengingat.&nbsp;</p>\r\n	</li>\r\n</ul>\r\n\r\n<ul>\r\n	<li>\r\n	<p><strong>Membersihkan saluran hidung</strong></p>\r\n\r\n	<p>Mandi air panas dapat membantu membersihkan saluran hidung.</p>\r\n	</li>\r\n</ul>\r\n\r\n<ul>\r\n	<li>\r\n	<p><strong>Meredakan ketegangan otot</strong></p>\r\n\r\n	<p>Mandi air panas dapat merilekskan otot-otot yang tegang dan kaku, serta mengurangi nyeri.&nbsp;</p>\r\n	</li>\r\n	<li>\r\n	<p><strong>Meningkatkan sirkulasi darah</strong></p>\r\n\r\n	<p>Mandi air panas dapat melebarkan pembuluh darah dan meningkatkan aliran darah ke seluruh tubuh.&nbsp;</p>\r\n	</li>\r\n	<li>\r\n	<p><strong>Meredakan gangguan pernapasan</strong></p>\r\n\r\n	<p>Mandi air hangat dapat membantu meredakan gejala gangguan pernapasan seperti hidung tersumbat, pilek, atau sinusitis.&nbsp;</p>\r\n	</li>\r\n</ul>', 'PUBLISH', 1, NULL, NULL, '2024-11-24 18:36:03', '2024-11-24 18:36:03'),
(2, 'Manfaat Terapi Ikan', 'manfaat-terapi-ikan', '<p>Terapi ikan memiliki beberapa manfaat, di antaranya:</p>\r\n\r\n<ul>\r\n	<li><strong>Membantu relaksasi otot</strong>:&nbsp;Kombinasi air hangat dan gerakan ikan dapat membantu melemaskan otot-otot tegang.&nbsp;</li>\r\n</ul>\r\n\r\n<ul>\r\n	<li><strong>Meningkatkan kualitas tidur</strong>:&nbsp;Efek relaksasi dari terapi ikan dapat membantu memperbaiki kualitas tidur.&nbsp;</li>\r\n</ul>\r\n\r\n<ul>\r\n	<li><strong>Menstimulasi titik akupresur</strong>:&nbsp;Gigitan lembut ikan pada kaki dapat menstimulasi titik-titik akupresur.&nbsp;</li>\r\n</ul>\r\n\r\n<ul>\r\n	<li><strong>Mengangkat sel kulit mati</strong>:&nbsp;Ikan Garra rufa dapat memakan sel kulit mati yang terendam di dalam air.&nbsp;</li>\r\n	<li><strong>Mengatasi kapalan</strong>:&nbsp;Gigitan ikan dapat membantu mengelupas kulit kering dan kasar yang mengalami penebalan akibat gesekan dan tekanan.&nbsp;</li>\r\n	<li><strong>Meningkatkan sirkulasi darah</strong>:&nbsp;Pijatan lembut dari ikan dapat merangsang aliran darah ke seluruh tubuh.&nbsp;</li>\r\n	<li><strong>Membantu mengatasi psoriasis</strong>:&nbsp;Studi menunjukkan bahwa terapi ikan dapat membantu mengatasi gejala psoriasis.&nbsp;</li>\r\n	<li><strong>Meningkatkan mood</strong>:&nbsp;Pengalaman terapi ikan yang menyenangkan dapat meningkatkan mood dan memberikan perasaan positif.&nbsp;</li>\r\n</ul>', 'PUBLISH', 1, NULL, NULL, '2024-11-24 18:38:29', '2024-11-24 18:38:29'),
(3, 'Manfaat Terapi Lintah', 'manfaat-terapi-lintah', '<p>Terapi lintah memiliki banyak manfaat, di antaranya:</p>\r\n\r\n<ul>\r\n	<li><strong>Meningkatkan sirkulasi darah</strong>:&nbsp;Lintah melepaskan protein dan peptida yang dapat mengencerkan darah dan mencegah pembekuan.&nbsp;</li>\r\n	<li><strong>Mengobati penyakit jantung</strong>:&nbsp;Terapi lintah dapat digunakan untuk mengobati penyakit kardiovaskular.&nbsp;</li>\r\n	<li><strong>Mengurangi peradangan vena</strong>:&nbsp;Terapi lintah dapat mengurangi pembengkakan dan nyeri di kaki, serta memperbaiki perubahan warna pada kulit.&nbsp;</li>\r\n	<li><strong>Membantu luka yang diamputasi</strong>:&nbsp;Terapi lintah dapat membantu sirkulasi darah yang tidak tepat ke area amputasi.&nbsp;</li>\r\n	<li><strong>Mengobati masalah pendengaran</strong>:&nbsp;Terapi lintah dapat digunakan untuk mengobati gangguan pendengaran mendadak, peradangan akut dan kronis pada telinga, dan tinitus.&nbsp;</li>\r\n	<li><strong>Mengobati diabetes</strong>:&nbsp;Terapi lintah dapat membantu mencegah diabetes.&nbsp;</li>\r\n	<li><strong>Mengobati masalah gigi</strong>:&nbsp;Terapi lintah dapat digunakan untuk mengobati masalah gigi.&nbsp;</li>\r\n</ul>', 'PUBLISH', 1, NULL, NULL, '2024-11-24 18:40:16', '2024-11-24 18:40:16'),
(4, 'Tips and Trick Mandi Air Panas Belerang', 'tips-and-trick-mandi-air-panas-belerang', '<p>Berikut beberapa tips dan trik yang perlu diperhatikan saat mandi air panas belerang:</p>\r\n\r\n<ul>\r\n	<li><strong>Suhu air</strong>:&nbsp;Suhu air yang ideal untuk berendam air hangat adalah sekitar 33&ndash;37 derajat celcius, maksimal 40 derajat celcius.&nbsp;Suhu yang terlalu panas dapat menyebabkan kulit melepuh atau luka bakar.&nbsp;</li>\r\n	<li><strong>Lama berendam</strong>:&nbsp;Waktu yang disarankan untuk berendam air panas adalah 10&ndash;15 menit.&nbsp;</li>\r\n	<li><strong>Setelah berendam</strong>:&nbsp;Setelah berendam, keringkan tubuh dengan handuk lembut dan gunakan pelembap kulit.&nbsp;</li>\r\n	<li><strong>Minum air putih</strong>:&nbsp;Minum cukup air putih untuk mencegah dehidrasi.&nbsp;</li>\r\n	<li><strong>Hindari tempat umum</strong>:&nbsp;Sebaiknya kurangi berendam di tempat umum dan pilih untuk mandi air hangat di rumah.&nbsp;</li>\r\n	<li><strong>Perhatikan kondisi medis</strong>:&nbsp;Hindari mandi air hangat jika memiliki kondisi medis tertentu, seperti tekanan darah tinggi, masalah jantung, dan kondisi yang berkaitan dengan pembuluh darah.&nbsp;</li>\r\n	<li><strong>Jaga kebersihan</strong>:&nbsp;Jaga kebersihan kamar mandi, bak mandi, maupun pancuran.&nbsp;</li>\r\n</ul>\r\n\r\n<p>Mandi air panas belerang dapat memberikan berbagai manfaat, seperti meningkatkan metabolisme tubuh, mengurangi sembelit, dan meredakan wasir.&nbsp;</p>', 'PUBLISH', 1, NULL, NULL, '2024-11-25 07:06:24', '2024-11-25 07:06:24');

-- --------------------------------------------------------

--
-- Table structure for table `article_category`
--

CREATE TABLE `article_category` (
  `id` int(10) UNSIGNED NOT NULL,
  `article_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `article_category`
--

INSERT INTO `article_category` (`id`, `article_id`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 2, 2, NULL, NULL),
(3, 3, 3, NULL, NULL),
(4, 4, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_by` int(11) DEFAULT NULL,
  `delete_by` int(11) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `create_by`, `update_by`, `delete_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Mandi air panas', 'mandi-air-panas', 'Manfaat Mandi Air Panas', '1732498522_bg1.jpeg', 1, 1, NULL, NULL, '2024-11-24 18:35:22', '2024-11-24 18:37:41'),
(2, 'Terapi ikan', 'terapi-ikan', 'Manfaat Terapi Ikan', '1732498636_WhatsApp Image 2024-10-21 at 10.51.48 PM.jpeg', 1, 1, NULL, NULL, '2024-11-24 18:37:16', '2024-11-25 07:04:09'),
(3, 'Terapi Lintah', 'terapi-lintah', 'Manfaat Terapi Lintah', '1732498766_WhatsApp Image 2024-10-21 at 10.51.48 PM (2).jpeg', 1, 1, NULL, NULL, '2024-11-24 18:39:26', '2024-11-25 07:03:55'),
(4, 'Tips and trick', 'tips-and-trick', 'Tips dan trik mandi air panas belerang', '1732543519_bg.jpeg', 1, 1, NULL, NULL, '2024-11-25 07:05:19', '2024-11-25 07:05:41');

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

CREATE TABLE `destinations` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('PUBLISH','DRAFT') COLLATE utf8mb4_unicode_ci NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_by` int(11) DEFAULT NULL,
  `delete_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `destinations`
--

INSERT INTO `destinations` (`id`, `title`, `slug`, `image`, `content`, `status`, `create_by`, `update_by`, `delete_by`, `created_at`, `updated_at`) VALUES
(1, 'Kamar Rendam Vip Alamanda', 'kamar-rendam-vip-alamanda', '1732519648_bg1.jpeg', '<p>Alamanda VIP Rasakan sensasi relaksasi di kamar rendam VIP kami, dimana anda dapat bersantai dengan keluarga dalam suasana pribadi yang layak anda dapatkan, nikmati beragam fasilitas dan pengalaman Berendam air panas di Alamanda.</p>\r\n\r\n<p>Kamar Rendam VIP Kolam Renang&nbsp;</p>\r\n\r\n<ul>\r\n	<li>Durasi 1 jam</li>\r\n	<li>Maksimal 4 orang</li>\r\n	<li>Rp 100.000</li>\r\n</ul>', 'PUBLISH', 1, 1, NULL, '2024-11-25 00:27:28', '2024-11-25 00:32:34'),
(2, 'Terapi Ikan', 'terapi-ikan', '1732519786_terapi.ikan.jpeg', '<p>Harga tiket masuk ke Pemandian Air Panas Tirta Sayaga di Gunung Kapur, Bogor adalah&nbsp;<strong>Rp15.000 per orang</strong>.&nbsp;Harga ini sudah termasuk menikmati seluruh fasilitas yang ada di Tirta Sayaga, termasuk terapi air panas.&nbsp;</p>\r\n\r\n<p>Selain terapi air panas, Tirta Sayaga juga menyediakan berbagai fasilitas lain, seperti:&nbsp;Kolam renang, Arena bermain anak.&nbsp;</p>\r\n\r\n<p>Air panas di Tirta Sayaga mengandung belerang yang diklaim dapat membantu mengobati pegal-pegal dan penyakit kulit.</p>', 'PUBLISH', 1, NULL, NULL, '2024-11-25 00:29:46', '2024-11-25 00:29:46'),
(3, 'Kamar Rendam Bougenville', 'kamar-rendam-bougenville', '1732519909_bugenfil.jpeg', '<p>untuk pengalaman yang lebih terjangkau namun tetap nyaman dan privat, pilihlah kamar rendang standar kami, anda dapat merasakan manfaat relaksasi sambil menikmati suasana.</p>\r\n\r\n<ul>\r\n	<li>Ruangan hanya untuk 1 orang lama</li>\r\n	<li>Berendam 15 menit</li>\r\n	<li>Rp 20.000</li>\r\n</ul>', 'PUBLISH', 1, NULL, NULL, '2024-11-25 00:31:49', '2024-11-25 00:31:49'),
(4, 'Kolam Pemandian Terbuka', 'kolam-pemandian-terbuka', '1732543237_bugenfil.jpeg', '<ul>\r\n	<li>Kolam Pemandian Terbuka kami menawarkan pengalaman unik untuk menikmati hangatnya air sambil berinteraksi dengan keindahan alam sekitar. Jadikan momen ini lebih istimewa dengan menciptakan kenangan berharga bersama keluarga, teman, dan kerabat.</li>\r\n	<li>Semua ini dapat Anda nikmati hanya dengan Rp 15.000 per orang</li>\r\n</ul>', 'PUBLISH', 1, NULL, NULL, '2024-11-25 07:00:37', '2024-11-25 07:00:37');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gambar`
--

CREATE TABLE `gambar` (
  `id` int(10) UNSIGNED NOT NULL,
  `file` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gambar`
--

INSERT INTO `gambar` (`id`, `file`, `keterangan`, `created_at`, `updated_at`) VALUES
(3, '1732520219_Snapinsta.app_321850022_896496274704217_6297500942442249546_n_1080.jpg', 'Liburan Awal Tahun baru 2023 mau kemana.!??\r\nYa Ke @tirtasayaga !! Ayok Jangan lewatkan Dangdut Awal Tahun 2023', '2024-11-25 00:36:59', '2024-11-25 00:36:59'),
(5, '1732521021_Snapinsta.app_367975750_1472991146849251_3929506557229733486_n_1080.jpg', 'Sukseskan semangat kemerdekaan!\r\nBergabunglah dalam kegiatan lomba meriah di Taman Wisata TIRTA SAYAGA. Mari rayakan hari besar kita dengan semangat kompetisi dan kebahagiaan bersama.', '2024-11-25 00:50:21', '2024-11-25 00:50:21');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(19, '2014_10_12_000000_create_users_table', 1),
(20, '2014_10_12_100000_create_password_resets_table', 1),
(21, '2019_08_19_000000_create_failed_jobs_table', 1),
(22, '2020_01_11_075559_create_categories_table', 1),
(23, '2020_01_15_073458_create_articles_table', 1),
(24, '2020_01_22_031636_create_article_category_table', 1),
(25, '2020_01_23_045449_create_abouts_table', 1),
(26, '2020_02_04_154106_add_description_table_categories', 1),
(27, '2020_02_06_142620_create_destinations_table', 1),
(28, '2024_11_24_112301_create_gambars_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'mail@example.com', NULL, '$2y$10$Ewe28wUiAR05BETwh46An.CFVkHspnMRE3mpIEytdaYBUsZg6Fu7.', NULL, '2024-11-24 04:15:23', '2024-11-24 04:15:23'),
(6, 'bimo', 'bimoaprizal0@gmail.com', NULL, '$2y$10$rOJ271Ls6QNW2oluBVtsv.L3ULKeJUXxFJOjeB0/eZnfqC5asU6xi', NULL, '2024-12-04 06:26:41', '2024-12-04 06:26:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `article_category`
--
ALTER TABLE `article_category`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_category_article_id_foreign` (`article_id`),
  ADD KEY `article_category_category_id_foreign` (`category_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `destinations`
--
ALTER TABLE `destinations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gambar`
--
ALTER TABLE `gambar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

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
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `article_category`
--
ALTER TABLE `article_category`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `destinations`
--
ALTER TABLE `destinations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gambar`
--
ALTER TABLE `gambar`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `article_category`
--
ALTER TABLE `article_category`
  ADD CONSTRAINT `article_category_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`),
  ADD CONSTRAINT `article_category_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
