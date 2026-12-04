-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 09, 2026 at 09:55 AM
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
-- Database: `pos_sembako`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `phone`, `address`) VALUES
(3, 'ahmad', '085942958582', 'kenanga no 6 jember');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(11) NOT NULL,
  `invoice_no` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `total` double DEFAULT NULL,
  `payment_method` varchar(20) DEFAULT 'TUNAI',
  `shift` varchar(10) DEFAULT NULL,
  `paid` double DEFAULT 0,
  `cash_back` double DEFAULT 0,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_no`, `user_id`, `customer_phone`, `customer_id`, `total`, `payment_method`, `shift`, `paid`, `cash_back`, `created_at`) VALUES
(1, 'INV/20260207/0001', 6, '', NULL, 475000, 'TUNAI', '-', 475000, 0, '2026-02-07 12:37:47'),
(2, 'INV/20260207/0002', 6, '', NULL, 225000, 'TUNAI', '-', 225000, 0, '2026-02-07 12:38:59'),
(3, 'INV/20260207/0003', 6, '', NULL, 225000, 'TUNAI', '-', 225000, 0, '2026-02-07 12:39:00'),
(4, 'INV/20260207/0004', 6, '', NULL, 280000, 'TUNAI', '-', 280000, 0, '2026-02-07 12:46:06'),
(5, 'INV/20260207/0005', 6, '', NULL, 1071000, 'TUNAI', '-', 1071000, 0, '2026-02-07 12:47:32'),
(6, 'INV/20260207/0006', 6, '', NULL, 1071000, 'TUNAI', '-', 1071000, 0, '2026-02-07 12:47:33'),
(7, 'INV/20260207/0007', 6, '', NULL, 280000, 'TUNAI', '-', 280000, 0, '2026-02-07 13:05:51'),
(8, 'INV/20260207/0001', 9, '', NULL, 45000, 'TUNAI', 'pagi', 100000, 55000, '2026-02-08 04:55:15'),
(9, 'INV/20260207/0002', 10, '', NULL, 10000, 'TUNAI', '-', 10000, 0, '2026-02-08 05:04:19'),
(10, 'INV/20260209/0001', 6, '', NULL, 9000, 'TUNAI', '-', 10000, 1000, '2026-02-09 15:25:05');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` int(11) NOT NULL,
  `invoice_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `product_id`, `qty`, `price`) VALUES
(1, 1, 106, 1, 475000),
(2, 2, 107, 1, 225000),
(3, 3, 107, 1, 225000),
(4, 4, 115, 1, 280000),
(5, 5, 108, 1, 95000),
(6, 5, 109, 1, 552000),
(7, 5, 110, 1, 62000),
(8, 5, 111, 1, 125000),
(9, 5, 112, 1, 15000),
(10, 5, 113, 1, 42000),
(11, 5, 114, 1, 180000),
(12, 6, 108, 1, 95000),
(13, 6, 109, 1, 552000),
(14, 6, 110, 1, 62000),
(15, 6, 111, 1, 125000),
(16, 6, 112, 1, 15000),
(17, 6, 113, 1, 42000),
(18, 6, 114, 1, 180000),
(19, 7, 115, 1, 280000),
(20, 8, 135, 5, 9000),
(21, 9, 135, 1, 10000),
(22, 10, 135, 1, 9000);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `code` varchar(20) DEFAULT NULL,
  `barcode` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `price` double DEFAULT NULL,
  `cost` double DEFAULT NULL,
  `inventory` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `unit` varchar(20) DEFAULT 'pcs',
  `wholesale_price` decimal(15,2) DEFAULT 0.00,
  `wholesale_qty` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `code`, `barcode`, `name`, `category_id`, `price`, `cost`, `inventory`, `description`, `unit`, `wholesale_price`, `wholesale_qty`) VALUES
(1, 'PRD-0001', '8998866201667', 'mie sukses duo ayam kecap', NULL, 4000, 85000, 13, NULL, 'pcs', 0.00, 0),
(2, 'PRD-0002', '8998866203555', 'mie sukses duo rendang', NULL, 4000, 85000, 14, NULL, 'pcs', 0.00, 0),
(3, 'PRD-0003', '8998866613262', 'mie sukses duo soto', NULL, 4000, 80500, 18, NULL, 'pcs', 0.00, 0),
(4, 'PRD-0004', '8998866200578', 'mie sedap kari spesial', NULL, 3500, 114500, 29, NULL, 'pcs', 0.00, 0),
(5, 'PRD-0005', '8998866200325', 'mie sedap soto', NULL, 3500, 107000, 26, NULL, 'pcs', 0.00, 0),
(6, 'PRD-0006', '8998866200301', 'mie sedap goreng', NULL, 3500, 107000, 23, NULL, 'pcs', 0.00, 0),
(7, 'PRD-0007', '8998866629881', 'mie sedap ala cef', NULL, 3500, 107000, 17, NULL, 'pcs', 0.00, 0),
(8, 'PRD-0008', '8998866202343', 'mie sedap spyci chiken', NULL, 3500, 114500, 34, NULL, 'pcs', 0.00, 0),
(9, 'PRD-0009', '8998866623988', 'mie sedap goreng baked', NULL, 3500, 59600, 19, NULL, 'pcs', 0.00, 0),
(10, 'PRD-0010', '089686010718', 'indomie goreng cabe ijo', NULL, 3500, 118000, 32, NULL, 'pcs', 0.00, 0),
(11, 'PRD-0011', '089686043815', 'indomie goreng nyemek banglades', NULL, 3500, 117000, 31, NULL, 'pcs', 0.00, 0),
(12, 'PRD-0012', '089686010947', 'indomie goreng', NULL, 3500, 118000, 15, NULL, 'pcs', 0.00, 0),
(13, 'PRD-0013', '089686910384', 'indomie goreng soto spesial', NULL, 3500, 110500, 24, NULL, 'pcs', 0.00, 0),
(14, 'PRD-0014', '089686010527', 'indomie kari ayam', NULL, 3500, 117500, 14, NULL, 'pcs', 0.00, 0),
(15, 'PRD-0015', '089686910704', 'indomie goreng rendang', NULL, 3500, 118000, 23, NULL, 'pcs', 0.00, 0),
(16, 'PRD-0016', '089686059779', 'indomie goreng kriukk', NULL, 3500, 118000, 25, NULL, 'pcs', 0.00, 0),
(17, 'PRD-0017', '089686021004', 'inter mie pedas', NULL, 2000, 53500, 26, NULL, 'pcs', 0.00, 0),
(18, 'PRD-0018', '089686021219', 'intermie goreng', NULL, 2000, 53000, 22, NULL, 'pcs', 0.00, 0),
(19, 'PRD-0019', '8998866203265', 'eko mie goreng', NULL, 2000, 52500, 31, NULL, 'pcs', 0.00, 0),
(20, 'PRD-0020', '8998866201513', 'Kopi Top Toraja', NULL, 2000, 142000, 84, NULL, 'pcs', 0.00, 0),
(21, 'PRD-0021', '8998866200745', 'kopi top susu ', NULL, 2000, 152500, 48, NULL, 'pcs', 0.00, 0),
(22, 'PRD-0022', '8998866204026', 'kopi top mokachino', NULL, 2000, 194000, 135, NULL, 'pcs', 0.00, 0),
(23, 'PRD-0023', '8994171101289', 'Luwak white coffe', NULL, 2000, 176500, 45, NULL, 'pcs', 0.00, 0),
(24, 'PRD-0024', '8991002101265', 'ABC PLUS GULA', NULL, 1000, 96000, 37, NULL, 'pcs', 0.00, 0),
(25, 'PRD-0025', '089686552010', 'GO WELL VANILA', NULL, 1500, 12100, 60, NULL, 'pcs', 0.00, 0),
(26, 'PRD-0026', '089686552003', 'GO WELL CHOCOLATE', NULL, 1500, 12100, 59, NULL, 'pcs', 0.00, 0),
(27, 'PRD-0027', '089686067002', 'Pop mie pedas dower ', NULL, 5500, 58000, 7, NULL, 'pcs', 0.00, 0),
(28, 'PRD-0028', '8998866200844', 'Sedaapmie cup kare spesial', NULL, 5000, 50500, 11, NULL, 'pcs', 0.00, 0),
(29, 'PRD-0029', '089686060744', 'Pop mie laper time goreng', NULL, 5000, 53500, 12, NULL, 'pcs', 0.00, 0),
(30, 'PRD-0030', '8998866200813', 'SEDAAPMIE CUP GORENG', NULL, 5000, 53500, 17, NULL, 'pcs', 0.00, 0),
(31, 'PRD-0031', '089686062007', 'INDOMIE GORENG CUP', NULL, 5000, 53000, 10, NULL, 'pcs', 0.00, 0),
(32, 'PRD-0032', '8998866202930', 'SEDAAPMIE CUP AYAM JERIT', NULL, 5000, 50700, 9, NULL, 'pcs', 0.00, 0),
(33, 'PRD-0033', '8998866200837', 'sedaapmie cup soto ', NULL, 5000, 51000, 6, NULL, 'pcs', 0.00, 0),
(34, 'PRD-0034', '8998866803281', 'kopi top plus ', NULL, 1000, 92000, 6, NULL, 'pcs', 0.00, 0),
(35, 'PRD-0035', '8997004060678', 'Bihun panen jagung', NULL, 7000, 80000, 5, NULL, 'pcs', 0.00, 0),
(36, 'PRD-0036', '089686400427', 'Indofood sambal pedas botol', NULL, 7000, 73500, 11, NULL, 'pcs', 0.00, 0),
(37, 'PRD-0037', '8998866608008', 'Kecap sedap manis botol', NULL, 9000, 96000, 10, NULL, 'pcs', 0.00, 0),
(38, 'PRD-0038', '089686401721', 'Indofood saus tomat botol', NULL, 6000, 62400, 11, NULL, 'pcs', 0.00, 0),
(39, 'PRD-0039', '8992770096128', 'Saori saus tiram botol', NULL, 11000, 114600, 12, NULL, 'pcs', 0.00, 0),
(40, 'PRD-0040', '2240432051500', 'Saos raja rasa', NULL, 11000, 59400, 6, NULL, 'pcs', 0.00, 0),
(41, 'PRD-0041', '2240812051502', 'Minyak wijen botol', NULL, 12500, 68700, 5, NULL, 'pcs', 0.00, 0),
(42, 'PRD-0042', '8997028500549', 'Cuka makan botol', NULL, 3500, 15600, 24, NULL, 'pcs', 0.00, 0),
(43, 'PRD-0043', '8997011931732', 'Desaku marinasi ', NULL, 1000, 348500, 33, NULL, 'pcs', 0.00, 0),
(44, 'PRD-0044', '8992770061058', 'Sajiku tepung bumbu', NULL, 3000, 24700, 7, NULL, 'pcs', 0.00, 0),
(45, 'PRD-0045', '8992736932149', 'Sasa tepung bumbu serbaguna', NULL, 1000, 127500, 57, NULL, 'pcs', 0.00, 0),
(46, 'PRD-0046', '8999999533496', 'Bango kecap manis sachet', NULL, 1000, 9583, 59, NULL, 'pcs', 0.00, 0),
(47, 'PRD-0047', '8994453270054', 'Meta bumbu kaldu rasa bawang', NULL, 1000, 9250, 144, NULL, 'pcs', 0.00, 0),
(48, 'PRD-0048', '8997011932005', 'Desaku bawang putih', NULL, 1000, 10000, 152, NULL, 'pcs', 0.00, 0),
(49, 'PRD-0049', '8992770094117', 'Saori sachet saus tiram ', NULL, 3000, 25500, 120, NULL, 'pcs', 0.00, 0),
(50, 'PRD-0050', '8992770094216', 'Saori teriyaki sachet', NULL, 3000, 25500, 60, NULL, 'pcs', 0.00, 0),
(51, 'PRD-0051', '8992770094513', 'Saori lada hitam sachet', NULL, 3000, 25500, 60, NULL, 'pcs', 0.00, 0),
(52, 'PRD-0052', '8992770094315', 'Saori asam manis sachet', NULL, 3000, 25500, 67, NULL, 'pcs', 0.00, 0),
(53, 'PRD-0053', '8995899250747', 'Boncabe sachet lv 15', NULL, 500, 156000, 388, NULL, 'pcs', 0.00, 0),
(54, 'PRD-0054', '8998008151096', 'MIWON MSG 6gr', NULL, 500, 21000, 156, NULL, 'pcs', 0.00, 0),
(55, 'PRD-0055', '089686386622', 'bumbu racik nasi goreng pedas', NULL, 2000, 270000, 180, NULL, 'pcs', 0.00, 0),
(56, 'PRD-0056', '089686386066', 'bumbu racik ayam goreng', NULL, 2000, 270000, 80, NULL, 'pcs', 0.00, 0),
(57, 'PRD-0057', '089686386462', 'bumbu racik ikan goreng', NULL, 2000, 270000, 58, NULL, 'pcs', 0.00, 0),
(58, 'PRD-0058', '8997011931107', 'desaku ketumbar bubuk', NULL, 1000, 140000, 165, NULL, 'pcs', 0.00, 0),
(59, 'PRD-0059', '8997011931565', 'desaku bubuk kunyit', NULL, 1000, 140000, 330, NULL, 'pcs', 0.00, 0),
(60, 'PRD-0060', '8997011930612', 'ladaku bubuk', NULL, 1000, 140000, 69, NULL, 'pcs', 0.00, 0),
(61, 'PRD-0061', '8993226112508', 'garam halus refina', NULL, 3500, 117000, 39, NULL, 'pcs', 0.00, 0),
(62, 'PRD-0062', '8999999514006', 'kecap bango 77g', NULL, 3000, 117500, 47, NULL, 'pcs', 0.00, 0),
(63, 'PRD-0063', '711844120037', 'saus sambal abc 130ml', NULL, 7500, 40000, 8, NULL, 'pcs', 0.00, 0),
(64, 'PRD-0064', '711844110144', 'kecap abc 250g', NULL, 6000, 50000, 10, NULL, 'pcs', 0.00, 0),
(65, 'PRD-0065', '8992717781025', 'santan sun kara', NULL, 5000, 76500, 17, NULL, 'pcs', 0.00, 0),
(66, 'PRD-0066', '8991188943536', 'santan sasa 65ml', NULL, 5000, 130500, 29, NULL, 'pcs', 0.00, 0),
(67, 'PRD-0067', '8998866608039', 'kecap sedap 77g', NULL, 2000, 46500, 31, NULL, 'pcs', 0.00, 0),
(68, 'PRD-0068', '899439341012', 'bawang goreng ', NULL, 3500, 84000, 28, NULL, 'pcs', 0.00, 0),
(69, 'PRD-0069', '8994326102406', 'soda r & w', NULL, 1000, 160000, 170, NULL, 'pcs', 0.00, 0),
(70, 'PRD-0070', '8719200177314', 'blueband 20gr', NULL, 2000, 72000, 48, NULL, 'pcs', 0.00, 0),
(71, 'PRD-0071', '8991188943369', 'sasa msg 85gr', NULL, 5000, 108000, 24, NULL, 'pcs', 0.00, 0),
(72, 'PRD-0072', '8993111112507', 'garam halus kapal 250gr', NULL, 2500, 60000, 21, NULL, 'pcs', 0.00, 0),
(73, 'PRD-0073', '899986043355', 'saus tomat sari melati450gr', NULL, 3000, 50000, 20, NULL, 'pcs', 0.00, 0),
(74, 'PRD-0074', '089686405163', 'saus sambal crispy 8g', NULL, 5000, 450000, 10, NULL, 'pack', 0.00, 0),
(75, 'PRD-0075', '8997213440032', 'santan bubuk tabura', NULL, 1000, 80000, 90, NULL, 'pcs', 0.00, 0),
(76, 'PRD-0076', '8991818080068', 'sambal tersi uleg', NULL, 1500, 130000, 8, NULL, 'pack', 0.00, 0),
(77, 'PRD-0077', '089686923162', 'sarimi gelas ayam pedas', NULL, 1000, 95000, 100, NULL, 'pcs', 0.00, 0),
(78, 'PRD-0078', '089686923063', 'sarimi gelas soto', NULL, 1000, 90000, 96, NULL, 'pcs', 0.00, 0),
(79, 'PRD-0079', '8998866200561', 'eko mie ball', NULL, 11000, 50000, 5, NULL, 'pcs', 0.00, 0),
(80, 'PRD-0080', '8998866200981', 'eko mie telur 100g', NULL, 2500, 350000, 18, NULL, 'pcs', 0.00, 0),
(81, 'PRD-0081', '8994291500207', 'mie kuda menjangan', NULL, 6000, 104500, 19, NULL, 'pcs', 0.00, 0),
(82, 'PRD-0082', '899660920127', 'kopi ireng rempah arab 100gr', NULL, 24000, 115000, 5, NULL, 'pcs', 0.00, 0),
(83, 'PRD-0083', '899968686815', 'kopi ireng premium', NULL, 24000, 92000, 4, NULL, 'pcs', 0.00, 0),
(84, 'PRD-0084', '899701766808', 'kopi ireng ekonomis', NULL, 15000, 65000, 5, NULL, 'pcs', 0.00, 0),
(85, 'PRD-0085', '8999999601348', 'royco sapi', NULL, 500, 145000, 372, NULL, 'pcs', 0.00, 0),
(86, 'PRD-0086', '8999999601331', 'royco ayam', NULL, 500, 145000, 144, NULL, 'pcs', 0.00, 0),
(87, 'PRD-0087', '8998866203739', 'bumbu kaldu sedap sapi', NULL, 500, 145000, 432, NULL, 'pcs', 0.00, 0),
(88, 'PRD-0088', '8999999540333', 'teh celup sariwangi', NULL, 1000, 240000, 4, NULL, 'pcs', 0.00, 0),
(89, 'PRD-0089', '8886007821297', 'teh poci celup', NULL, 1000, 340000, 120, NULL, 'pcs', 0.00, 0),
(90, 'PRD-0090', '8991002105584', 'kapal api bubuk 6gr', NULL, 1000, 250000, 120, NULL, 'pcs', 0.00, 0),
(91, 'PRD-0091', '8994171101722', 'luwak kopi hitam 6.5gr', NULL, 1000, 195000, 315, NULL, 'pcs', 0.00, 0),
(92, 'PRD-0092', '8998866200615', 'top kopi bubuk 6gr', NULL, 1000, 145000, 87, NULL, 'pcs', 0.00, 0),
(93, 'PRD-0093', '899681346499', 'sandal swalow 10cm', NULL, 10000, 51000, 2, NULL, 'pcs', 0.00, 0),
(94, 'PRD-0094', '899482425887', 'sandal swalow 9.5cm', NULL, 9500, 51000, 2, NULL, 'pcs', 0.00, 0),
(95, 'PRD-0095', '899140427202', 'sandal swalow 9cm', NULL, 9000, 51000, 1, NULL, 'pcs', 0.00, 0),
(96, 'PRD-0096', '899264097768', 'jepit rambut biasa', NULL, 2500, 20000, 12, NULL, 'pcs', 0.00, 0),
(97, 'PRD-0097', '899862436649', 'jepit rambut kenanga', NULL, 3500, 35000, 12, NULL, 'pcs', 0.00, 0),
(98, 'PRD-0098', '899496539268', 'sisir dafin', NULL, 5500, 53000, 12, NULL, 'pcs', 0.00, 0),
(99, 'PRD-0099', '899118332782', 'kertas kado biasa', NULL, 1000, 19000, 32, NULL, 'pcs', 0.00, 0),
(100, 'PRD-0100', '8999777001186', 'hansaplas koyo', NULL, 2000, 30000, 20, NULL, 'pcs', 0.00, 0),
(101, 'PRD-0101', '8997019580437', 'tisu t-soft', NULL, 1000, 14000, 24, NULL, 'pcs', 0.00, 0),
(102, 'PRD-0102', '899433808584', 'lilin tanggung', NULL, 1500, 7000, 6, NULL, 'pcs', 0.00, 0),
(103, 'PRD-0103', '899292595399', 'spirtus', NULL, 2500, 22000, 12, NULL, 'pcs', 0.00, 0),
(104, 'PRD-0104', '899680773213', 'sikat cuci baju kayu', NULL, 2000, 20000, 12, NULL, 'pcs', 0.00, 0),
(105, 'PRD-0105', '899517820288', 'batrai abc remot', NULL, 5000, 20000, 6, NULL, 'pcs', 0.00, 0),
(106, 'PRD-0106', '3303432371029', 'domae-rccb', NULL, 475000, 475000, 0, NULL, 'pcs', 0.00, 0),
(107, 'PRD-0107', '899362380184', 'mcb dua pole', NULL, 225000, 225000, -1, NULL, 'pcs', 0.00, 0),
(108, 'PRD-0108', '899254284668', 'box MCB 4way', NULL, 95000, 95000, -1, NULL, 'pcs', 0.00, 0),
(109, 'PRD-0109', '899685750332', 'kabel nyy 3cX6 mm 8 meter', NULL, 552000, 552000, -1, NULL, 'pcs', 0.00, 0),
(110, 'PRD-0110', '899383307934', 'psku klem', NULL, 62000, 62000, -1, NULL, 'pcs', 0.00, 0),
(111, 'PRD-0111', '899311206363', 'flexible 8m', NULL, 125000, 125000, -1, NULL, 'pcs', 0.00, 0),
(112, 'PRD-0112', '899786049213', 'shock 5', NULL, 15000, 15000, -1, NULL, 'pcs', 0.00, 0),
(113, 'PRD-0113', '899610711260', 'pipa 3m', NULL, 42000, 42000, -1, NULL, 'pcs', 0.00, 0),
(114, 'PRD-0114', '899196924720', 'kabel nyy 10m', NULL, 180000, 180000, -1, NULL, 'pcs', 0.00, 0),
(115, 'PRD-0115', '899915708601', 'tang ampere heles', NULL, 280000, 280000, 0, NULL, 'pcs', 0.00, 0),
(116, 'PRD-0116', '8992775315057', 'Gery salut malkist chocolate', NULL, 7500, 90000, 13, NULL, 'pcs', 0.00, 0),
(117, 'PRD-0117', '8992775001783', 'Gery salut chocolate coconut', NULL, 7500, 90000, 12, NULL, 'pcs', 0.00, 0),
(118, 'PRD-0118', '8996001302637', 'Roma malkist chocolate', NULL, 7000, 150000, 24, NULL, 'pcs', 0.00, 0),
(119, 'PRD-0119', '8996001302026', 'Roma malkist crackers', NULL, 7000, 90000, 10, NULL, 'pcs', 0.00, 0),
(120, 'PRD-0120', '8996001302323', 'Roma malkist abon', NULL, 7000, 90000, 9, NULL, 'pcs', 0.00, 0),
(121, 'PRD-0121', '8996001304990', 'Roma sari gandum 108gr', NULL, 8500, 75000, 10, NULL, 'pcs', 0.00, 0),
(122, 'PRD-0122', '8996001302248', 'Biskuit sari gandum', NULL, 7500, 70000, 8, NULL, 'pcs', 0.00, 0),
(123, 'PRD-0123', '8992760221028', 'Oreo original', NULL, 8500, 50000, 3, NULL, 'pcs', 0.00, 0),
(124, 'PRD-0124', '7622300136055', 'Oreo strawberry cream', NULL, 8500, 50000, 3, NULL, 'pcs', 0.00, 0),
(125, 'PRD-0125', '8992760223015', 'Oreo chocolate', NULL, 8500, 50000, 2, NULL, 'pcs', 0.00, 0),
(126, 'PRD-0126', '7622201430092', 'Oreo strawberry 35gr', NULL, 2000, 25000, 13, NULL, 'pcs', 0.00, 0),
(127, 'PRD-0127', '8994755030950', 'Goodtime ', NULL, 2000, 45000, 30, NULL, 'pcs', 0.00, 0),
(128, 'PRD-0128', '8998389134428', 'Kokola malkist susu', NULL, 6500, 30000, 4, NULL, 'pcs', 0.00, 0),
(129, 'PRD-0129', '8996001301142', 'Roma biskuit kelapa', NULL, 9500, 54000, 6, NULL, 'pcs', 0.00, 0),
(130, 'PRD-0130', '8996001314005', 'Roma kelapa cream chocolate', NULL, 10000, 135000, 11, NULL, 'pcs', 0.00, 0),
(131, 'PRD-0131', '8998389121626', 'Kokola kukis susu vanila', NULL, 6500, 36000, 6, NULL, 'pcs', 0.00, 0),
(132, 'PRD-0132', '8998389121602', 'Kokola kukis kelapa', NULL, 6500, 36000, 6, NULL, 'pcs', 0.00, 0),
(133, 'PRD-0133', '7622202008016', 'Ritz crackers chocolate ', NULL, 2000, 235000, 156, NULL, 'pcs', 0.00, 0),
(134, 'PRD-0134', '8992775311547', 'Chocolatos 24gr', NULL, 2000, 40000, 19, NULL, 'pcs', 1800.00, 5),
(135, 'PRD-0135', '899803246320', 'korek api', NULL, 10000, 100000, 13, NULL, 'pcs', 9000.00, 5),
(136, 'PRD-0136', '8996001308059', 'roma sari gandum', NULL, 2000, 145000, 10, NULL, 'pcs', 1800.00, 10);

-- --------------------------------------------------------

--
-- Table structure for table `stock_logs`
--

CREATE TABLE `stock_logs` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `type` enum('IN','OUT') DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_logs`
--

INSERT INTO `stock_logs` (`id`, `product_id`, `qty`, `type`, `note`, `created_at`) VALUES
(1, 24, 37, 'IN', '', '2026-02-06 17:58:41'),
(2, 46, 59, 'IN', 'kulakan pertama', '2026-02-06 17:59:13'),
(3, 35, 5, 'IN', 'kulakan pertama', '2026-02-06 17:59:33'),
(4, 46, 118, 'IN', 'kulakan pertama', '2026-02-06 18:00:23'),
(5, 53, 388, 'IN', 'kulakan pertama', '2026-02-06 18:04:29'),
(6, 42, 12, 'IN', '', '2026-02-06 18:04:54'),
(7, 33, 6, 'IN', 'kulakan pertama', '2026-02-06 18:08:56'),
(8, 106, 1, 'OUT', 'Penjualan INV/20260207/0001', '2026-02-07 12:37:47'),
(9, 107, 1, 'OUT', 'Penjualan INV/20260207/0002', '2026-02-07 12:38:59'),
(10, 107, 1, 'OUT', 'Penjualan INV/20260207/0003', '2026-02-07 12:39:00'),
(11, 115, 1, 'OUT', 'Penjualan INV/20260207/0004', '2026-02-07 12:46:06'),
(12, 108, 1, 'OUT', 'Penjualan INV/20260207/0005', '2026-02-07 12:47:32'),
(13, 109, 1, 'OUT', 'Penjualan INV/20260207/0005', '2026-02-07 12:47:32'),
(14, 110, 1, 'OUT', 'Penjualan INV/20260207/0005', '2026-02-07 12:47:32'),
(15, 111, 1, 'OUT', 'Penjualan INV/20260207/0005', '2026-02-07 12:47:32'),
(16, 112, 1, 'OUT', 'Penjualan INV/20260207/0005', '2026-02-07 12:47:32'),
(17, 113, 1, 'OUT', 'Penjualan INV/20260207/0005', '2026-02-07 12:47:32'),
(18, 114, 1, 'OUT', 'Penjualan INV/20260207/0005', '2026-02-07 12:47:32'),
(19, 108, 1, 'OUT', 'Penjualan INV/20260207/0006', '2026-02-07 12:47:33'),
(20, 109, 1, 'OUT', 'Penjualan INV/20260207/0006', '2026-02-07 12:47:33'),
(21, 110, 1, 'OUT', 'Penjualan INV/20260207/0006', '2026-02-07 12:47:33'),
(22, 111, 1, 'OUT', 'Penjualan INV/20260207/0006', '2026-02-07 12:47:33'),
(23, 112, 1, 'OUT', 'Penjualan INV/20260207/0006', '2026-02-07 12:47:33'),
(24, 113, 1, 'OUT', 'Penjualan INV/20260207/0006', '2026-02-07 12:47:33'),
(25, 114, 1, 'OUT', 'Penjualan INV/20260207/0006', '2026-02-07 12:47:33'),
(26, 115, 1, 'OUT', 'Penjualan INV/20260207/0007', '2026-02-07 13:05:51'),
(27, 135, 5, 'OUT', 'Penjualan INV/20260207/0001', '2026-02-08 04:55:15'),
(28, 135, 1, 'OUT', 'Penjualan INV/20260207/0002', '2026-02-08 05:04:19'),
(29, 135, 10, 'IN', 'pembelian', '2026-02-08 05:10:21'),
(30, 135, 1, 'OUT', 'Penjualan INV/20260209/0001', '2026-02-09 15:25:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('owner','admin','kasir') NOT NULL DEFAULT 'kasir',
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `role`, `password`) VALUES
(6, 'admin', 'admin@gmail.com', 'admin', 'd8578edf8458ce06fbc5bb76a58c5ca4'),
(7, 'owner', 'owner@email.com', 'owner', 'd8578edf8458ce06fbc5bb76a58c5ca4'),
(8, 'kasir', 'kasir@email.com', 'kasir', 'de28f8f7998f23ab4194b51a6029416f'),
(9, 'rizky', 'rezkybangga@gmail.com', 'kasir', 'de28f8f7998f23ab4194b51a6029416f');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD UNIQUE KEY `barcode_unique` (`barcode`);

--
-- Indexes for table `stock_logs`
--
ALTER TABLE `stock_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT for table `stock_logs`
--
ALTER TABLE `stock_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
