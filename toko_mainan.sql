-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 25, 2025 at 10:18 AM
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
-- Database: `toko_mainan`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Action Figure', 'Mainan action figure dari berbagai karakter superhero, anime, dan film populer', '2025-10-25 01:25:24', '2025-10-25 01:25:24'),
(2, 'Boneka & Plush', 'Berbagai jenis boneka lembut dan mainan plush untuk anak-anak', '2025-10-25 01:25:24', '2025-10-25 01:25:24'),
(3, 'Puzzle & Brain Games', 'Mainan edukatif puzzle dan permainan asah otak untuk semua usia', '2025-10-25 01:25:24', '2025-10-25 01:25:24'),
(4, 'Robot & Transformers', 'Mainan robot canggih dan transformers yang bisa berubah bentuk', '2025-10-25 01:25:24', '2025-10-25 01:25:24'),
(5, 'Lego & Building Blocks', 'Mainan bongkar pasang untuk melatih kreativitas dan imajinasi', '2025-10-25 01:25:24', '2025-10-25 01:25:24'),
(6, 'Remote Control', 'Mainan dengan kendali jarak jauh seperti mobil RC, drone, dan helikopter', '2025-10-25 01:25:24', '2025-10-25 01:25:24'),
(7, 'Board Game', 'Permainan papan seru untuk dimainkan bersama keluarga dan teman', '2025-10-25 01:25:24', '2025-10-25 01:25:24'),
(8, 'Mainan Edukatif', 'Mainan yang mendukung pembelajaran dan perkembangan anak', '2025-10-25 01:25:24', '2025-10-25 01:25:24'),
(9, 'Die Cast & Kendaraan', 'Miniatur kendaraan dari bahan die cast berkualitas tinggi', '2025-10-25 01:25:24', '2025-10-25 01:25:24'),
(10, 'Outdoor & Sports Toys', 'Mainan untuk aktivitas luar ruangan dan olahraga', '2025-10-25 01:25:24', '2025-10-25 01:25:24'),
(11, 'wehdbs', NULL, '2025-10-25 01:47:36', '2025-10-25 01:47:36');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2025_10_25_080333_create_categories_table', 1),
(2, '2025_10_25_080334_create_suppliers_table', 1),
(3, '2025_10_25_080335_create_toys_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kontak` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `nama_supplier`, `kontak`, `email`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'PT Mainan Ceria Indonesia', '021-5551234', 'info@mainanceria.co.id', 'Jl. Industri Raya No. 45, Jakarta Utara', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(2, 'CV Toys Kingdom Nusantara', '022-7778899', 'sales@toyskingdom.com', 'Jl. Setiabudhi No. 128, Bandung', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(3, 'PT Dunia Anak Bahagia', '031-5443210', 'contact@duniaanak.co.id', 'Jl. Raya Darmo No. 88, Surabaya', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(4, 'UD Sumber Mainan Jaya', '0274-889900', 'sumbermainan@gmail.com', 'Jl. Malioboro No. 56, Yogyakarta', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(5, 'PT Happy Kids Toys Distributor', '021-8889977', 'distributor@happykids.id', 'Jl. Gatot Subroto Kav. 32, Jakarta Selatan', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(6, 'CV Mainan Edukatif Prima', '024-6677889', 'prima.edu@yahoo.com', 'Jl. Pemuda No. 142, Semarang', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(7, 'PT Toko Mainan Internasional', '061-4455667', 'international@tokomainan.com', 'Jl. Asia No. 99, Medan', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(8, 'UD Aneka Mainan Sejahtera', '0341-776655', 'anekamainan@outlook.com', 'Jl. Veteran No. 234, Malang', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(9, 'PT Kids Paradise Wholesale', '021-3334455', 'wholesale@kidsparadise.co.id', 'Jl. Mangga Dua Raya No. 188, Jakarta Pusat', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(10, 'CV Fun Toys Indonesia', '0251-887766', 'info@funtoys.id', 'Jl. Pajajaran No. 78, Bogor', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(11, 'PT Global Toys Import', '021-9998877', 'import@globaltoys.com', 'Jl. Pluit Raya No. 45, Jakarta Utara', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(12, 'UD Berkah Mainan Anak', '0411-665544', 'berkahmainan@gmail.com', 'Jl. A.P. Pettarani No. 67, Makassar', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(13, 'CV Smart Kids Distributor', '0361-443322', 'distributor@smartkids.id', 'Jl. Sunset Road No. 123, Bali', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(14, 'PT Mainan Pintar Nusantara', '0343-998877', 'nusantara@mainanpintar.com', 'Jl. Raya Pasuruan No. 88, Pasuruan', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(15, 'UD Karya Mainan Kreatif', '0271-776688', 'karyakreatif@yahoo.co.id', 'Jl. Slamet Riyadi No. 145, Solo', '2025-10-25 01:25:25', '2025-10-25 01:25:25');

-- --------------------------------------------------------

--
-- Table structure for table `toys`
--

CREATE TABLE `toys` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_mainan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `supplier_id` bigint UNSIGNED NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `toys`
--

INSERT INTO `toys` (`id`, `nama_mainan`, `category_id`, `supplier_id`, `harga`, `stok`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Marvel Avengers Iron Man Mark 50', 1, 1, 450000.00, 25, 'Action figure Iron Man dengan 30 titik artikulasi dan aksesoris lengkap', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(2, 'Transformers Optimus Prime Leader Class', 4, 2, 850000.00, 12, 'Robot transformer ukuran besar yang dapat berubah bentuk', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(3, 'Gundam RG 1/144 Wing Zero Custom', 1, 11, 325000.00, 18, 'Model kit Gundam dengan detail tinggi untuk dirakit', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(4, 'DC Justice League Superman Figure', 1, 3, 380000.00, 22, 'Figure Superman dengan cape kain dan stand display', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(5, 'Star Wars Black Series Darth Vader', 1, 9, 520000.00, 8, 'Darth Vader dengan lightsaber dan efek suara..', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 02:17:53'),
(6, 'Boneka Barbie Fashionista', 2, 5, 285000.00, 35, 'Boneka Barbie dengan pakaian fashion terkini dan aksesoris', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(7, 'Teddy Bear Giant 1 Meter', 2, 4, 650000.00, 15, 'Boneka beruang raksasa dengan bulu halus dan lembut', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(8, 'Hello Kitty Plush Doll', 2, 13, 175000.00, 45, 'Boneka Hello Kitty original Sanrio', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(9, 'Pokemon Pikachu Stuffed Toy', 2, 11, 195000.00, 38, 'Boneka Pikachu dengan suara khas Pokemon', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(10, 'Disney Frozen Elsa Doll', 2, 5, 310000.00, 28, 'Boneka Elsa dengan gaun berkilau dan mahkota', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(11, 'Lego City Fire Station 60320', 5, 1, 1250000.00, 10, 'Set Lego stasiun pemadam kebakaran dengan 985 pieces', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(12, 'Lego Technic Porsche 911 GT3', 5, 9, 2850000.00, 5, 'Model Lego Technic dengan sistem mekanik kompleks', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(13, 'Mega Bloks Building Blocks 200 pcs', 5, 6, 425000.00, 32, 'Balok bangunan untuk anak usia 3+ tahun', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(14, 'Lego Creator 3in1 Mighty Dinosaurs', 5, 1, 685000.00, 16, 'Set Lego yang bisa dibuat 3 model dinosaurus berbeda', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(15, 'Lego Star Wars Millennium Falcon', 5, 11, 3500000.00, 3, 'Set Lego Ultimate Collector Series dengan 7500+ pieces', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(16, 'RC Car Monster Truck 4WD', 6, 2, 750000.00, 14, 'Mobil RC off-road dengan 4 wheel drive dan baterai rechargeable', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(17, 'DJI Tello Mini Drone', 6, 11, 1450000.00, 7, 'Mini drone dengan kamera HD dan stabilisasi otomatis', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(18, 'RC Helicopter 3.5 Channel', 6, 10, 485000.00, 19, 'Helikopter RC indoor dengan gyro stabilizer', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(19, 'RC Boat Speed Racing', 6, 2, 625000.00, 11, 'Perahu RC anti air dengan kecepatan tinggi', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(20, 'RC Excavator Construction Truck', 6, 8, 895000.00, 9, 'Truk excavator RC dengan fungsi menggali realistis', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(21, 'Puzzle 3D Tower Bridge London', 3, 6, 385000.00, 24, 'Puzzle 3D dengan 216 pieces membentuk Tower Bridge', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(22, 'Rubik Cube 3x3 Speed Cube', 3, 14, 125000.00, 65, 'Rubik cube profesional dengan corner cutting smooth', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(23, 'Jigsaw Puzzle 1000 Pieces Landscape', 3, 6, 165000.00, 42, 'Puzzle gambar pemandangan alam dengan kualitas cetak tinggi', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(24, 'Monopoly Classic Indonesia Edition', 7, 5, 285000.00, 31, 'Permainan Monopoly dengan nama kota-kota di Indonesia', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(25, 'UNO Card Game Original', 7, 7, 85000.00, 78, 'Kartu UNO original Mattel untuk 2-10 pemain', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(26, 'Jenga Classic Wooden Tower', 7, 10, 195000.00, 48, 'Permainan susun balok kayu Jenga 54 pieces', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(27, 'Hot Wheels Monster Trucks Mega Wrex', 9, 3, 165000.00, 55, 'Hot Wheels monster truck dengan desain unik', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(28, 'Tomica Die Cast Bus Transjakarta', 9, 15, 145000.00, 36, 'Miniatur bus Transjakarta skala 1:64 detail akurat', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(29, 'Scooter Anak 3 Roda LED Light', 10, 12, 575000.00, 21, 'Skuter anak dengan lampu LED di roda dan tinggi adjustable', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25'),
(30, 'Educational Alphabet Learning Board', 8, 6, 235000.00, 44, 'Papan belajar interaktif dengan suara untuk mengenal huruf dan angka', 'default.jpg', '2025-10-25 01:25:25', '2025-10-25 01:25:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `toys`
--
ALTER TABLE `toys`
  ADD PRIMARY KEY (`id`),
  ADD KEY `toys_category_id_foreign` (`category_id`),
  ADD KEY `toys_supplier_id_foreign` (`supplier_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `toys`
--
ALTER TABLE `toys`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `toys`
--
ALTER TABLE `toys`
  ADD CONSTRAINT `toys_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `toys_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
