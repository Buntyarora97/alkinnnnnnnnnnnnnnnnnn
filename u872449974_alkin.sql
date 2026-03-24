-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 23, 2026 at 11:23 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u872449974_alkin`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `is_active` int(11) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `email`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'OfficialLivvra', '$2y$10$JIlG81bpxxgR9yclRtdS8.LJEyVZp9BJdeGLDyUii8tl1wob/uxfO', 'admin@livvra.com', 1, '2025-12-31 11:08:24', '2025-12-31 11:08:24'),
(2, 'admin', '$2y$10$hyZfio7CZQT9l9VmTLF8qOqt3eMvYdhO/5EO0NMBMqluG3oJNjkFK', NULL, 1, '2026-01-03 08:16:52', '2026-01-03 08:16:52');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon_upload` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `is_active` int(11) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `image` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `show_on_mobile_top_slider` tinyint(1) DEFAULT 0,
  `show_on_mobile_concern` tinyint(1) DEFAULT 0,
  `show_on_mobile_featured` tinyint(1) DEFAULT 0,
  `show_on_mobile_banner` tinyint(1) DEFAULT 0,
  `show_on_homepage` tinyint(1) DEFAULT 0,
  `show_on_desktop_concern` tinyint(1) DEFAULT 0,
  `show_in_top_menu` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `icon_upload`, `slug`, `description`, `icon_class`, `is_active`, `sort_order`, `created_at`, `updated_at`, `image`, `video`, `icon`, `show_on_mobile_top_slider`, `show_on_mobile_concern`, `show_on_mobile_featured`, `show_on_mobile_banner`, `show_on_homepage`, `show_on_desktop_concern`, `show_in_top_menu`) VALUES
(19, 'Domestic Alkaline water purifier', '', 'domestic-alkaline-water-purifier', '', 'fa-droplet', 1, 0, '2026-03-02 04:33:24', '2026-03-02 04:33:40', '', '', NULL, 0, 1, 0, 0, 0, 1, 1),
(20, 'UV Purifiers', '', 'uv-purifiers', '', 'fa-shield-virus', 1, 0, '2026-03-02 04:40:45', '2026-03-02 04:40:45', '', '', NULL, 0, 1, 0, 0, 0, 1, 1),
(21, 'Alkin Dispenser With RO', '', 'alkin-dispenser-with-ro', '', 'fa-mug-hot', 1, 0, '2026-03-05 07:17:25', '2026-03-05 07:17:25', '', '', NULL, 0, 1, 0, 0, 0, 1, 1),
(22, 'Commercial water purifiers', '', 'commercial-water-purifiers', '', 'fa-industry', 1, 0, '2026-03-05 07:17:52', '2026-03-05 07:17:52', '', '', NULL, 0, 1, 0, 0, 0, 1, 1),
(23, 'Water Softeners', '', 'water-softeners', '', 'fa-droplet', 1, 0, '2026-03-05 07:18:39', '2026-03-05 07:18:39', '', '', NULL, 0, 1, 0, 0, 0, 1, 1),
(24, 'Alkin Water Ionizers – Pure', '', 'alkin-water-ionizers-pure', '', 'fa-leaf', 1, 0, '2026-03-05 09:09:02', '2026-03-05 09:09:02', '', '', NULL, 0, 1, 0, 0, 0, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `contact_inquiries`
--

CREATE TABLE `contact_inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` longtext DEFAULT NULL,
  `status` varchar(50) DEFAULT 'new',
  `handled_by` int(11) DEFAULT NULL,
  `response` longtext DEFAULT NULL,
  `handled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_inquiries`
--

INSERT INTO `contact_inquiries` (`id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `handled_by`, `response`, `handled_at`, `created_at`, `updated_at`) VALUES
(1, 'Grant Grogan', 'domains@search-buntytech.online', '383202004', 'Order Related', 'Hey\r\n\r\nInclude buntytech.online in Google Search Index to be displayed in web search results!\r\n\r\nRegister buntytech.online at  https://searchregister.info', 'new', NULL, NULL, NULL, '2026-03-05 17:58:25', '2026-03-05 17:58:25'),
(2, 'Mae Barnard', 'domains@search-buntytech.online', '', 'Complaint', 'Hey\r\n\r\nList buntytech.online in Google Search Index so it can be  be visible  in online search results!\r\n\r\nRegister buntytech.online at  https://searchregister.net', 'new', NULL, NULL, NULL, '2026-03-15 18:00:44', '2026-03-15 18:00:44');

-- --------------------------------------------------------

--
-- Table structure for table `mega_menus`
--

CREATE TABLE `mega_menus` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `type` enum('category','product') DEFAULT 'category',
  `is_active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mega_menus`
--

INSERT INTO `mega_menus` (`id`, `title`, `image`, `type`, `is_active`, `created_at`) VALUES
(1, 'mega menu', '', 'product', 1, '2026-03-05 10:50:37');

-- --------------------------------------------------------

--
-- Table structure for table `mega_menu_items`
--

CREATE TABLE `mega_menu_items` (
  `id` int(11) NOT NULL,
  `menu_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `item_type` enum('category','product') DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mega_menu_items`
--

INSERT INTO `mega_menu_items` (`id`, `menu_id`, `item_id`, `item_type`, `sort_order`) VALUES
(1, 1, 56, 'product', 0);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `final_amount` decimal(10,2) DEFAULT NULL,
  `promo_code` varchar(50) DEFAULT NULL,
  `shipping_fee` decimal(10,2) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT 'cod',
  `payment_status` varchar(50) DEFAULT 'pending',
  `order_status` varchar(50) DEFAULT 'processing',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `payu_txnid` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT 0,
  `payment_id` varchar(255) DEFAULT NULL,
  `bank_ref` varchar(255) DEFAULT NULL,
  `payment_response` text DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `payment_session_id` varchar(255) DEFAULT NULL,
  `shipment_status` varchar(20) DEFAULT 'pending',
  `shiprocket_order_id` varchar(100) DEFAULT NULL,
  `awb_code` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `total` decimal(10,2) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pincodes`
--

CREATE TABLE `pincodes` (
  `id` int(11) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `mrp` decimal(10,2) DEFAULT NULL,
  `offer_price` decimal(10,2) DEFAULT NULL,
  `offer_label` varchar(100) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `long_description` longtext DEFAULT NULL,
  `benefits` text DEFAULT NULL,
  `ingredients` text DEFAULT NULL,
  `testing_info` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `reel_video` varchar(255) DEFAULT NULL,
  `is_reel` tinyint(1) DEFAULT 0,
  `reel_views` int(11) DEFAULT 0,
  `reel_buy_link` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `stock_qty` int(11) DEFAULT 100,
  `reward_coins` int(11) DEFAULT 0,
  `rating` decimal(3,2) DEFAULT 5.00,
  `reviews_count` int(11) DEFAULT 0,
  `is_featured` int(11) DEFAULT 0,
  `is_active` int(11) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `usage_instructions` text DEFAULT NULL,
  `stock_status` varchar(20) DEFAULT 'in_stock'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `sku`, `price`, `mrp`, `offer_price`, `offer_label`, `short_description`, `long_description`, `benefits`, `ingredients`, `testing_info`, `image`, `reel_video`, `is_reel`, `reel_views`, `reel_buy_link`, `video`, `stock_qty`, `reward_coins`, `rating`, `reviews_count`, `is_featured`, `is_active`, `created_at`, `updated_at`, `usage_instructions`, `stock_status`) VALUES
(38, 19, 'ALKIN FUSION PRO', 'alkin-fusion-pro', '', 20500.00, 0.00, 0.00, '', 'ALKIN FUSION PRO is a premium RO+UV+UF+TDS+Alkaline water purifier designed for modern Indian homes and offices. With 7L storage, low water wastage technology, and advanced multistage purification, it delivers 100% pure, safe, and mineral-rich alkaline drinking water every day.', '    <!-- Google Fonts -->\r\n    <link href=\"https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap\" rel=\"stylesheet\">\r\n    <style>\r\n        :root {\r\n            --brand-blue: #0284c7;\r\n            --brand-dark: #0f172a;\r\n            --brand-accent: #10b981;\r\n            --text-main: #334155;\r\n            --text-muted: #64748b;\r\n            --bg-soft: #f8fafc;\r\n            --white: #ffffff;\r\n        }\r\n\r\n        * {\r\n            margin: 0;\r\n            padding: 0;\r\n            box-sizing: border-box;\r\n            font-family: \'Plus Jakarta Sans\', sans-serif;\r\n        }\r\n\r\n        body {\r\n            background-color: #f1f5f9;\r\n            color: var(--brand-dark);\r\n            line-height: 1.6;\r\n        }\r\n\r\n        .main-wrapper {\r\n            max-width: 1200px;\r\n            margin: 40px auto;\r\n            background: var(--white);\r\n            border-radius: 40px;\r\n            overflow: hidden;\r\n            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.1);\r\n        }\r\n\r\n        /* Hero Header Section */\r\n        .hero-section {\r\n            display: grid;\r\n            grid-template-columns: 1fr 1fr;\r\n            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);\r\n            min-height: 600px;\r\n        }\r\n\r\n        .hero-image-area {\r\n            display: flex;\r\n            align-items: center;\r\n            justify-content: center;\r\n            padding: 60px;\r\n            position: relative;\r\n        }\r\n\r\n        .hero-image-area img {\r\n            max-width: 100%;\r\n            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.15));\r\n            transition: transform 0.4s ease;\r\n        }\r\n\r\n        .hero-image-area:hover img {\r\n            transform: scale(1.03);\r\n        }\r\n\r\n        .floating-badge {\r\n            position: absolute;\r\n            top: 40px;\r\n            left: 40px;\r\n            background: var(--brand-dark);\r\n            color: white;\r\n            padding: 10px 24px;\r\n            border-radius: 100px;\r\n            font-size: 0.8rem;\r\n            font-weight: 700;\r\n            letter-spacing: 1.5px;\r\n            text-transform: uppercase;\r\n        }\r\n\r\n        .hero-text-area {\r\n            padding: 80px 60px;\r\n            display: flex;\r\n            flex-direction: column;\r\n            justify-content: center;\r\n        }\r\n\r\n        .category-label {\r\n            color: var(--brand-blue);\r\n            font-weight: 800;\r\n            text-transform: uppercase;\r\n            letter-spacing: 2px;\r\n            margin-bottom: 15px;\r\n            font-size: 0.9rem;\r\n        }\r\n\r\n        .main-title {\r\n            font-size: 3.5rem;\r\n            font-weight: 800;\r\n            line-height: 1.1;\r\n            margin-bottom: 20px;\r\n            color: var(--brand-dark);\r\n        }\r\n\r\n        .main-tagline {\r\n            font-size: 1.25rem;\r\n            color: var(--text-muted);\r\n            margin-bottom: 35px;\r\n        }\r\n\r\n        .key-stats {\r\n            display: flex;\r\n            gap: 30px;\r\n            margin-bottom: 40px;\r\n        }\r\n\r\n        .stat-card {\r\n            background: rgba(255,255,255,0.6);\r\n            padding: 15px 25px;\r\n            border-radius: 20px;\r\n            backdrop-filter: blur(10px);\r\n            border: 1px solid white;\r\n        }\r\n\r\n        .stat-val { font-weight: 800; color: var(--brand-blue); font-size: 1.2rem; display: block; }\r\n        .stat-lbl { font-size: 0.8rem; color: var(--text-muted); }\r\n\r\n        /* Feature Cards Section */\r\n        .details-grid {\r\n            padding: 80px 60px;\r\n            display: grid;\r\n            grid-template-columns: repeat(3, 1fr);\r\n            gap: 30px;\r\n        }\r\n\r\n        .feature-card {\r\n            padding: 40px;\r\n            border-radius: 30px;\r\n            background: var(--bg-soft);\r\n            transition: all 0.3s ease;\r\n            border: 1px solid transparent;\r\n        }\r\n\r\n        .feature-card:hover {\r\n            background: var(--white);\r\n            border-color: var(--brand-blue);\r\n            box-shadow: 0 15px 30px rgba(0,0,0,0.05);\r\n            transform: translateY(-5px);\r\n        }\r\n\r\n        .icon-box {\r\n            width: 60px;\r\n            height: 60px;\r\n            background: var(--brand-blue);\r\n            color: white;\r\n            border-radius: 18px;\r\n            display: flex;\r\n            align-items: center;\r\n            justify-content: center;\r\n            font-size: 1.5rem;\r\n            margin-bottom: 25px;\r\n        }\r\n\r\n        .feature-card h3 { margin-bottom: 15px; font-weight: 700; }\r\n        .feature-card p { color: var(--text-muted); font-size: 0.95rem; }\r\n\r\n        /* Long Description / Why Choose Us */\r\n        .content-block {\r\n            padding: 0 60px 80px;\r\n        }\r\n\r\n        .section-header {\r\n            text-align: center;\r\n            max-width: 800px;\r\n            margin: 0 auto 60px;\r\n        }\r\n\r\n        .section-header h2 { font-size: 2.5rem; margin-bottom: 20px; font-weight: 800; }\r\n\r\n        .service-highlight {\r\n            background: linear-gradient(to right, #0f172a, #1e293b);\r\n            color: white;\r\n            padding: 60px;\r\n            border-radius: 30px;\r\n            margin-bottom: 60px;\r\n            display: flex;\r\n            align-items: center;\r\n            gap: 40px;\r\n        }\r\n\r\n        .service-gift {\r\n            background: #38bdf8;\r\n            padding: 30px;\r\n            border-radius: 25px;\r\n            font-size: 3rem;\r\n        }\r\n\r\n        /* Tech Specs Table */\r\n        .specs-section {\r\n            background: var(--bg-soft);\r\n            padding: 80px 60px;\r\n        }\r\n\r\n        .spec-container {\r\n            background: white;\r\n            border-radius: 30px;\r\n            padding: 40px;\r\n            box-shadow: 0 10px 30px rgba(0,0,0,0.03);\r\n        }\r\n\r\n        .spec-table {\r\n            width: 100%;\r\n            border-collapse: collapse;\r\n        }\r\n\r\n        .spec-table tr td {\r\n            padding: 20px;\r\n            border-bottom: 1px solid #f1f5f9;\r\n        }\r\n\r\n        .spec-table tr:last-child td { border: none; }\r\n        .label { font-weight: 700; color: var(--brand-dark); width: 35%; }\r\n        .value { color: var(--text-main); }\r\n\r\n        /* Maintenance & Health Tips */\r\n        .tips-row {\r\n            display: grid;\r\n            grid-template-columns: 1fr 1fr;\r\n            gap: 40px;\r\n            padding: 80px 60px;\r\n        }\r\n\r\n        .tips-box {\r\n            padding: 40px;\r\n            border-radius: 30px;\r\n            border: 2px solid #e2e8f0;\r\n        }\r\n\r\n        .tips-box h3 {\r\n            margin-bottom: 25px;\r\n            display: flex;\r\n            align-items: center;\r\n            gap: 15px;\r\n            color: var(--brand-blue);\r\n        }\r\n\r\n        .tips-list { list-style: none; }\r\n        .tips-list li {\r\n            margin-bottom: 15px;\r\n            padding-left: 30px;\r\n            position: relative;\r\n        }\r\n\r\n        .tips-list li::before {\r\n            content: \'✓\';\r\n            position: absolute;\r\n            left: 0;\r\n            color: var(--brand-accent);\r\n            font-weight: 900;\r\n        }\r\n\r\n        /* CTA Bar */\r\n        .sticky-cta {\r\n            position: fixed;\r\n            bottom: 30px;\r\n            left: 50%;\r\n            transform: translateX(-50%);\r\n            background: rgba(15, 23, 42, 0.9);\r\n            backdrop-filter: blur(20px);\r\n            padding: 15px 40px;\r\n            border-radius: 100px;\r\n            display: flex;\r\n            align-items: center;\r\n            gap: 30px;\r\n            z-index: 1000;\r\n            box-shadow: 0 20px 40px rgba(0,0,0,0.3);\r\n            border: 1px solid rgba(255,255,255,0.1);\r\n        }\r\n\r\n        .sticky-cta p { color: white; font-weight: 600; margin-right: 20px; }\r\n\r\n        .btn-main {\r\n            background: var(--brand-blue);\r\n            color: white;\r\n            padding: 12px 30px;\r\n            border-radius: 50px;\r\n            text-decoration: none;\r\n            font-weight: 700;\r\n            transition: 0.3s;\r\n        }\r\n\r\n        .btn-main:hover { background: #0ea5e9; transform: scale(1.05); }\r\n\r\n        @media (max-width: 1000px) {\r\n            .hero-section, .details-grid, .tips-row { grid-template-columns: 1fr; }\r\n            .hero-text-area { padding: 40px 20px; text-align: center; }\r\n            .main-title { font-size: 2.5rem; }\r\n            .service-highlight { flex-direction: column; text-align: center; }\r\n            .sticky-cta { width: 90%; justify-content: space-between; padding: 10px 20px; font-size: 0.9rem; }\r\n            .sticky-cta p { display: none; }\r\n        }\r\n    </style>\r\n</head>\r\n<body>\r\n\r\n    <div class=\"main-wrapper\">\r\n        <!-- Hero Header -->\r\n        <section class=\"hero-section\">\r\n            <div class=\"hero-image-area\">\r\n                <span class=\"floating-badge\">India\'s #1 Alkaline Tech</span>\r\n                <img src=\"https://images.unsplash.com/photo-1585706565045-666370830722?q=80&w=1000&auto=format&fit=crop\" alt=\"Alkin Fusion Pro Body\">\r\n            </div>\r\n            <div class=\"hero-text-area\">\r\n                <span class=\"category-label\">Next-Gen Water Purification</span>\r\n                <h1 class=\"main-title\">ALKIN <br>FUSION PRO</h1>\r\n                <p class=\"main-tagline\">Experience the pinnacle of water purification. Designed for the modern Indian lifestyle to ensure 100% pure, mineral-rich, and healthy drinking water.</p>\r\n                \r\n                <div class=\"key-stats\">\r\n                    <div class=\"stat-card\">\r\n                        <span class=\"stat-val\">20 LPH</span>\r\n                        <span class=\"stat-lbl\">Flow Rate</span>\r\n                    </div>\r\n                    <div class=\"stat-card\">\r\n                        <span class=\"stat-val\">7 Litres</span>\r\n                        <span class=\"stat-lbl\">Tank Capacity</span>\r\n                    </div>\r\n                    <div class=\"stat-card\">\r\n                        <span class=\"stat-val\">8-Stage</span>\r\n                        <span class=\"stat-lbl\">Purification</span>\r\n                    </div>\r\n                </div>\r\n\r\n                <div style=\"display: flex; gap: 20px;\">\r\n                    <a href=\"#\" class=\"btn-main\" style=\"flex:1; text-align:center;\">Add to Cart</a>\r\n                </div>\r\n            </div>\r\n        </section>\r\n\r\n        <!-- Features Grid -->\r\n        <section class=\"details-grid\">\r\n            <div class=\"feature-card\">\r\n                <div class=\"icon-box\">💧</div>\r\n                <h3>Advanced RO+UV+UF</h3>\r\n                <p>Triple layer protection jo viruses, bacteria aur heavy metals ko poori tarah se khatam kar deta hai.</p>\r\n            </div>\r\n            <div class=\"feature-card\">\r\n                <div class=\"icon-box\">⚖️</div>\r\n                <h3>Active TDS Control</h3>\r\n                <p>Water ke swad aur minerals ko balance rakhta hai, taaki aapko mitha aur paushtik paani mile.</p>\r\n            </div>\r\n            <div class=\"feature-card\">\r\n                <div class=\"icon-box\">♻️</div>\r\n                <h3>Low Wastage Tech</h3>\r\n                <p>Conventional purifiers ke muqable kam paani waste karta hai, jo ise eco-friendly banata hai.</p>\r\n            </div>\r\n        </section>\r\n\r\n        <!-- Main Narrative Description -->\r\n        <section class=\"content-block\">\r\n            <div class=\"section-header\">\r\n                <h2>Health aur Safety ka Naya Standard</h2>\r\n                <p>ALKIN FUSION PRO sirf paani saaf nahi karta, balki use \"Alkaline\" banakar aapki body ko detoxify karne mein bhi madad karta hai.</p>\r\n            </div>\r\n\r\n            <div class=\"service-highlight\">\r\n                <div class=\"service-gift\">🎁</div>\r\n                <div>\r\n                    <h3 style=\"font-size: 1.8rem; margin-bottom: 10px;\">Extended Peace of Mind</h3>\r\n                    <p style=\"opacity: 0.8; font-size: 1.1rem;\">Har Alkin Water Purifier ke saath payein 1 Year Warranty + 4 Free Services (worth ₹3,000) bilkul FREE. Humari service team aapke purifier ko hamesha naya jaisa rakhegi.</p>\r\n                </div>\r\n            </div>\r\n\r\n            <div style=\"font-size: 1.1rem; color: var(--text-main); text-align: justify;\">\r\n                <p style=\"margin-bottom: 20px;\">\r\n                    Aaj ke samay mein shuddh paani peena sirf ek zaroorat nahi, balki ek lifestyle choice hai. ALKIN FUSION PRO ko specifically Indian household ke tap water, brackish water aur municipal supply ko dhyan mein rakh kar design kiya gaya hai. Iska food-grade ABS plastic body ise durable aur hygienic banata hai.\r\n                </p>\r\n                <p>\r\n                    Iska high storage capacity (7 Litres) ye ensure karta hai ki bijli jane ke baad bhi aapka supply rukna nahi chahiye. Saath hi, iska sleek wall-mounted design aapki kitchen ki khoobsurati ko badhata hai aur counter space bachata hai.\r\n                </p>\r\n            </div>\r\n        </section>\r\n\r\n        <!-- Technical Specs -->\r\n        <section class=\"specs-section\">\r\n            <div class=\"section-header\">\r\n                <h2>Technical Specifications</h2>\r\n            </div>\r\n            <div class=\"spec-container\">\r\n                <table class=\"spec-table\">\r\n                    <tr><td class=\"label\">Technology</td><td class=\"value\">RO+UV+UF+TDS+ Alkaline Cartridge</td></tr>\r\n                    <tr><td class=\"label\">Purification Capacity</td><td class=\"value\">Up to 20 LPH (Litres Per Hour)</td></tr>\r\n                    <tr><td class=\"label\">Duty Cycle</td><td class=\"value\">Max 100 Litres / Day</td></tr>\r\n                    <tr><td class=\"label\">Body Material</td><td class=\"value\">ABS Food Grade Plastic (Unbreakable)</td></tr>\r\n                    <tr><td class=\"label\">Filter Cartridges</td><td class=\"value\">Sediment, Carbon Block, UF & Post Carbon</td></tr>\r\n                    <tr><td class=\"label\">UV Lamp Wattage</td><td class=\"value\">11 Watt (High Intensity)</td></tr>\r\n                    <tr><td class=\"label\">Dimensions (mm)</td><td class=\"value\">400 (L) x 230 (W) x 540 (H)</td></tr>\r\n                    <tr><td class=\"label\">Power Consumtion</td><td class=\"value\">40 Watts</td></tr>\r\n                    <tr><td class=\"label\">Pump Voltage</td><td class=\"value\">24 V DC</td></tr>\r\n                </table>\r\n            </div>\r\n        </section>\r\n\r\n        <!-- Tips and Benefits -->\r\n        <section class=\"tips-row\">\r\n            <div class=\"tips-box\">\r\n                <h3>✨ Alkaline Water Benefits</h3>\r\n                <ul class=\"tips-list\">\r\n                    <li><strong>Superior Hydration:</strong> Molecule size chota hone ke karan body jaldi absorb karti hai.</li>\r\n                    <li><strong>Anti-Aging:</strong> Antioxidants properties skin ko glowing rakhti hain.</li>\r\n                    <li><strong>Better Immunity:</strong> Balanced pH level bimaariyon se ladne mein madad karta hai.</li>\r\n                    <li><strong>Detox:</strong> Sharir ke acidity-related problems ko dur karta hai.</li>\r\n                </ul>\r\n            </div>\r\n            <div class=\"tips-box\">\r\n                <h3>🛠️ Maintenance Tips</h3>\r\n                <ul class=\"tips-list\">\r\n                    <li>Hardness check karein har 6 mahine mein.</li>\r\n                    <li>Filters ko samay par badlein (Manufacturer guideline ke anusar).</li>\r\n                    <li>Purifier ke bahar ke hisse ko saaf rakhein.</li>\r\n                    <li>Free annual servicing ka labh uthayein jo Alkin ke saath aati hai.</li>\r\n                </ul>\r\n            </div>\r\n        </section>\r\n    </div>\r\n\r\n    <!-- Sticky Bottom Bar -->\r\n    <div class=\"sticky-cta\">\r\n        <p>Alkin Fusion Pro: Pure. Alkaline. Healthy.</p>\r\n        <a href=\"#\" class=\"btn-main\">Get Healthy Water Now</a>\r\n    </div>\r\n\r\n    <script>\r\n        // Smooth scroll implementation or click tracking can be added here\r\n        console.log(\"Alkin Fusion Pro Page Loaded\");\r\n    </script>\r\n</body>\r\n', 'RO+UV+UF+TDS+Alkaline purification, 7L storage capacity, Low water wastage technology, In-tank UV protection, Suitable for brackish/tap/municipal water, Wall-mounted design, Food-grade ABS body, 1 year warranty with 4 free services, 20 LPH purification capacity, Mineral retention with TDS control', NULL, '', 'img_69a513f8575128.38789381.jpg', NULL, 0, 0, NULL, NULL, 500, 0, 5.00, 0, 1, 1, '2026-03-02 04:35:48', '2026-03-05 07:38:17', '', 'in_stock'),
(53, 22, 'ALKIN ALEX UV Water Purifier', 'klwhdlgsaldgw', 'alkin-alex-uv-water-purifier', 9500.00, 9500.00, 0.00, '', 'ALKIN ALEX UV is a compact and economical UV+UF water purifier designed for Indian homes and offices using low TDS tap or municipal water. With advanced 4-stage purification, 7-litre storage capacity, and 1-year warranty with 4 free services, it delivers safe and hygienic drinking water every day.', 'ALKIN ALEX UV – Reliable UV Protection for Safe Drinking Water\r\n\r\nAccess to clean and safe drinking water is essential for a healthy lifestyle. The ALKIN ALEX UV water purifier is specially designed for Indian homes and offices that receive municipal or tap water with low TDS levels.\r\n\r\nUsing advanced UV + UF purification technology, it removes harmful microorganisms, bacteria, and impurities to provide hygienic and safe drinking water.\r\n\r\nWith its compact design, affordable price, and efficient purification system, ALKIN ALEX UV is an excellent choice for modern kitchens and small offices.\r\n\r\nAdvanced 4-Stage Purification System\r\n\r\nThe purifier uses a powerful 4-stage purification process to ensure safe drinking water.\r\n\r\nSediment Filter\r\nRemoves dust, sand, rust, and suspended particles from water.\r\n\r\nActivated Carbon Filter\r\nEliminates chlorine, bad taste, odor, and organic impurities.\r\n\r\nUF Membrane (0.1 Micron)\r\nProvides advanced filtration by blocking bacteria and microscopic impurities.\r\n\r\nUV Disinfection (11W)\r\nKills harmful microorganisms such as bacteria and viruses to ensure hygienic drinking water.\r\n\r\nIdeal for Low TDS Water\r\n\r\nALKIN ALEX UV is suitable for:\r\n\r\n• Municipal Corporation Water\r\n• Tap Water\r\n• Low TDS Water Supply\r\n\r\nIt efficiently removes impurities while maintaining natural water quality.\r\n\r\nElegant & Compact Design\r\n\r\nThe purifier comes with a modern wall-mounted design that fits perfectly into Indian kitchens.\r\n\r\nFeatures include:\r\n\r\n• Space-saving compact design\r\n• Easy wall installation\r\n• Lightweight body\r\n• Suitable for homes, offices, clinics, and shops\r\n\r\n7-Litre Storage Capacity\r\n\r\nThe purifier includes a 7-litre storage tank that ensures continuous water availability even during power cuts.\r\n\r\nExtended Free Service\r\n\r\nALKIN provides reliable after-sales support including:\r\n\r\n• 1 Year Manufacturer Warranty\r\n• 4 Free Services per Year\r\n• Free AMC worth ₹3000*\r\n\r\nTechnical Specifications\r\n\r\nTechnology: UV + UF\r\n\r\nPurification Capacity:\r\n1 litre per minute or 60 LPH\r\n\r\nMaximum Duty Cycle:\r\n120 – 300 litres per day\r\n\r\nStorage Capacity:\r\n7 litres\r\n\r\nFilter Cartridges:\r\nSediment Filter, Activated Carbon Filter, UF Membrane\r\n\r\nUF Membrane Size:\r\n0.1 Micron\r\n\r\nUV Lamp Power:\r\n11 Watt\r\n\r\nInput Voltage:\r\n220 ±10V AC, 50Hz\r\n\r\nOperating Voltage:\r\n24V DC\r\n\r\nDimensions:\r\n375 × 280 × 410 mm\r\n\r\nWeight:\r\n4.7 kg', '', NULL, '', 'img_69a93ad288d752.07296392.jpg', NULL, 0, 0, NULL, NULL, 1221, 0, 5.00, 0, 0, 1, '2026-03-05 08:02:33', '2026-03-05 08:12:02', '', 'in_stock'),
(56, 22, 'ALKIN Sparkle UV + UF Water Purifier', 'klwhdlgsaldgwighqw', 'ALKIN Sparkle UV + UF Water Purifier', 9800.00, 9800.00, 0.00, '', 'ALKIN Sparkle UV + UF is an advanced water purifier designed for Indian homes and offices. Equipped with UV and UF purification technology, 9-litre storage capacity, and low water wastage technology, it ensures safe, hygienic, and great-tasting drinking water every day.', 'ALKIN Sparkle UV + UF – Safe & Pure Drinking Water for Your Family\r\n\r\nClean drinking water is essential for maintaining a healthy lifestyle. The ALKIN Sparkle UV + UF Water Purifier is designed to provide safe and hygienic drinking water for Indian homes and offices. With advanced UV and UF purification technology, it effectively removes harmful microorganisms, bacteria, and impurities from water.\r\n\r\nThis purifier ensures that every drop of water you consume is clean, fresh, and safe for daily use.\r\n\r\nAdvanced Multistage Purification\r\n\r\nALKIN Sparkle UV + UF uses a powerful multistage purification process to provide superior water purification.\r\n\r\nUF Filtration\r\nRemoves bacteria, suspended particles, and fine impurities from water.\r\n\r\nUV Disinfection\r\nDestroys harmful microorganisms such as bacteria and viruses, ensuring hygienic drinking water.\r\n\r\nCarbon Filtration\r\nHelps remove chlorine, bad taste, and unpleasant odor from water.\r\n\r\nThis combination ensures 100% safe and clean drinking water for everyday consumption.\r\n\r\nHigh Storage Capacity\r\n\r\nThe purifier comes with a 9-litre storage tank, ensuring a continuous supply of purified water even during power cuts.\r\n\r\nThis feature is especially useful for families and offices where regular access to drinking water is important.\r\n\r\nLow Water Wastage Technology\r\n\r\nTraditional purification systems often waste a significant amount of water.\r\nALKIN Sparkle UV + UF uses advanced low water wastage technology, which helps conserve water while maintaining efficient purification.\r\n\r\nExtended Free Service\r\n\r\nALKIN offers reliable after-sales support including:\r\n\r\n• 1 Year Manufacturer Warranty\r\n• 4 Free Services per Year\r\n• Free AMC worth ₹3000*\r\n\r\nThis ensures long-term performance and peace of mind.\r\n\r\nElegant & Compact Design\r\n\r\nThe purifier features a modern wall-mounted design that fits easily into any kitchen.\r\n\r\nFeatures include:\r\n\r\n• Space-saving design\r\n• Stylish and compact body\r\n• Easy installation\r\n• Suitable for homes and offices\r\n\r\nTechnical Specifications\r\n\r\nApplications: Suitable for purification of tap water and municipal water\r\n\r\nTechnology: UV + UF\r\n\r\nPurification Capacity: Up to 60 LPH\r\n\r\nStorage Capacity: 9 Litres\r\n\r\nUV Lamp Wattage: 11 W\r\n\r\nWeight: 6.5 kg\r\n\r\nPower Consumption: 24 W\r\n\r\nMembrane Type: Thin Film Composite\r\n\r\nInput Power Supply: 220 ± 10 V AC, 50 Hz', '', NULL, '', 'img_69a93b7f05c602.57924083.jpg', NULL, 0, 0, NULL, NULL, 1221, 0, 5.00, 0, 1, 1, '2026-03-05 08:03:07', '2026-03-05 09:02:47', '', 'in_stock'),
(59, 22, 'ALKIN Sparkle RO Alkaline Water Purifier', 'jsdnjsabnd', 'alkin-sparkle-ro-alkaline-water-purifier', 13500.00, 13500.00, 0.00, '', 'ALKIN Sparkle is a powerful RO+UF+TDS+Alkaline water purifier designed for Indian homes and offices. With multistage purification, 6-litre storage capacity, and low water wastage technology, it delivers safe, mineral-balanced, and healthy drinking water every day.', 'ALKIN Sparkle – Advanced RO Alkaline Water Purifier\r\n\r\nClean drinking water is essential for maintaining a healthy lifestyle. The ALKIN Sparkle RO Alkaline Water Purifier is designed to provide safe, purified, and mineral-balanced drinking water for Indian homes and offices.\r\n\r\nUsing advanced RO + UF + TDS + Alkaline purification technology, the purifier removes harmful contaminants, bacteria, heavy metals, and impurities while maintaining essential minerals in the water.\r\n\r\nThis ensures that every glass of water you drink is pure, healthy, and safe for daily consumption.\r\n\r\nMultistage Purification System\r\n\r\nALKIN Sparkle features an advanced multistage purification process to deliver superior water quality.\r\n\r\nRO (Reverse Osmosis)\r\nRemoves dissolved salts, heavy metals, bacteria, and harmful contaminants.\r\n\r\nUF (Ultrafiltration)\r\nProvides additional filtration by removing microscopic particles and impurities.\r\n\r\nTDS Controller\r\nBalances the total dissolved solids to maintain essential minerals in the water.\r\n\r\nAlkaline Enhancement\r\nHelps improve the pH level of water and provides better hydration.\r\n\r\nThis multistage purification ensures 100% safe and healthy drinking water.\r\n\r\nHigh Storage Capacity\r\n\r\nThe purifier comes with a 6-litre storage tank that ensures a continuous supply of purified water even during power cuts.\r\n\r\nThis feature makes it ideal for families and small offices.\r\n\r\nLow Water Wastage Technology\r\n\r\nTraditional RO purifiers often waste a large amount of water.\r\nALKIN Sparkle uses low water wastage technology that minimizes water rejection and improves purification efficiency.\r\n\r\nThis helps save water and makes the purifier more eco-friendly.\r\n\r\nExtended Free Service\r\n\r\nALKIN offers reliable after-sales support including:\r\n\r\n• 1 Year Manufacturer Warranty\r\n• 4 Free Services per Year\r\n• Free AMC worth ₹3000*\r\n\r\nThis ensures smooth operation and long-term reliability.\r\n\r\nElegant Wall-Mounted Design\r\n\r\nALKIN Sparkle comes with a modern wall-mounted design that fits perfectly in any kitchen.\r\n\r\nFeatures include:\r\n\r\n• Space-saving design\r\n• Durable ABS food-grade plastic body\r\n• Easy installation\r\n• Stylish appearance\r\n\r\nTechnical Specifications\r\n\r\nApplications: Suitable for purification of brackish water and tap water\r\n\r\nTechnology: RO + UF + TDS + Alkaline\r\n\r\nPurification Capacity: Up to 15 LPH\r\n\r\nBody Material: ABS Food Grade Plastic\r\n\r\nMounting Type: Wall Mount\r\n\r\nDimensions: 400 × 230 × 540 mm\r\n\r\nStorage Capacity: 6 Litres\r\n\r\nWeight: 8.4 kg\r\n\r\nPurification Production Rate: 20 LPH\r\n\r\nMaximum Duty Cycle: 75–100 litres/day\r\n\r\nPower Consumption: 24 Watts\r\n\r\nMembrane Type: Thin Film Composite RO\r\n\r\nBooster Pump Voltage: 24V DC\r\n\r\nInput Power Supply: Single Phase 220 ±10V AC, 50 Hz', '', NULL, '', NULL, NULL, 0, 0, NULL, NULL, 22, 0, 5.00, 0, 0, 1, '2026-03-05 08:04:16', '2026-03-05 08:18:08', '', 'in_stock'),
(61, 19, 'ALKIN Vogue RO Alkaline Water Purifier', 'alkin-vogue-ro-alkaline-water-purifier', 'alkin-vogue-ro-alkaline-water-purifier', 18900.00, 18900.00, 0.00, '', 'ALKIN Vogue is an advanced RO+UV+UF+TDS+Alkaline water purifier designed for modern Indian homes and offices. With multistage purification, 7-litre storage capacity, and low water wastage technology, it delivers safe, mineral-balanced, and healthy drinking water every day.', 'ALKIN Vogue – Premium RO Alkaline Water Purifier\r\n\r\nAccess to clean and safe drinking water is essential for maintaining good health. The ALKIN Vogue RO Alkaline Water Purifier is designed to meet the needs of modern Indian households and offices.\r\n\r\nUsing advanced RO + UV + UF + TDS + Alkaline purification technology, the purifier removes harmful contaminants, bacteria, heavy metals, and dissolved impurities while maintaining essential minerals in the water.\r\n\r\nThis ensures that every glass of water you drink is pure, safe, and healthy.\r\n\r\nAdvanced Multistage Purification\r\n\r\nALKIN Vogue uses a powerful multistage purification system to ensure superior water quality.\r\n\r\nRO (Reverse Osmosis)\r\nRemoves dissolved salts, heavy metals, bacteria, and harmful contaminants.\r\n\r\nUF (Ultrafiltration)\r\nProvides additional filtration by removing microscopic particles.\r\n\r\nUV Disinfection\r\nKills harmful microorganisms such as bacteria and viruses.\r\n\r\nTDS Controller\r\nMaintains essential minerals while eliminating harmful dissolved solids.\r\n\r\nAlkaline Enhancement\r\nImproves water pH balance and supports better hydration.\r\n\r\nThis advanced purification system ensures 100% safe drinking water.\r\n\r\nHigh Storage Capacity\r\n\r\nThe purifier includes a 7-litre storage tank, ensuring continuous availability of purified water even during power cuts.\r\n\r\nThis makes it ideal for homes and offices.\r\n\r\nLow Water Wastage Technology\r\n\r\nTraditional RO systems waste large amounts of water during purification.\r\n\r\nALKIN Vogue features low water wastage technology, which minimizes water rejection and improves purification efficiency, making it an eco-friendly solution.\r\n\r\nExtended Free Service\r\n\r\nALKIN provides reliable after-sales service including:\r\n\r\n• 1 Year Manufacturer Warranty\r\n• 4 Free Services per Year\r\n• Free AMC worth ₹3000*\r\n\r\nThis ensures long-term performance and peace of mind.\r\n\r\nElegant Wall-Mounted Design\r\n\r\nALKIN Vogue features a modern wall-mounted design that fits perfectly in any kitchen.\r\n\r\nFeatures include:\r\n\r\n• Stylish and compact body\r\n• Durable ABS food-grade plastic construction\r\n• Space-saving wall installation\r\n• Easy maintenance\r\n\r\nTechnical Specifications\r\n\r\nApplications: Suitable for purification of brackish water and tap water\r\n\r\nTechnology: RO + UV + UF + TDS + Alkaline\r\n\r\nPurification Capacity: Up to 20 LPH\r\n\r\nBody Material: ABS Food Grade Plastic\r\n\r\nMounting Type: Wall Mount\r\n\r\nDimensions: 400 × 230 × 540 mm\r\n\r\nStorage Capacity: 7 Litres\r\n\r\nWeight: 8.4 kg\r\n\r\nUV Lamp Wattage: 11 W\r\n\r\nAuto-Flushing System: Yes\r\n\r\nPurification Production Rate: 20 LPH\r\n\r\nMaximum Duty Cycle: 100 litres/day\r\n\r\nPower Consumption: 40 W\r\n\r\nMembrane Type: Thin Film Composite RO\r\n\r\nBooster Pump Voltage: 24 V DC\r\n\r\nInput Power Supply: Single Phase 220 ±10V AC, 50 Hz', '', NULL, '', '1772698826_31.jpg', NULL, 0, 0, NULL, NULL, 44, 0, 5.00, 0, 1, 1, '2026-03-05 08:20:26', '2026-03-05 09:02:37', '', 'in_stock'),
(62, 19, 'ALKIN Alex UTC RO Alkaline Water Purifier', 'alkin-alex-utc-ro-alkaline-water-purifier', 'alkin-alex-utc-ro-alkaline-water-purifier', 24500.00, 24500.00, 0.00, '', 'ALKIN Alex UTC is a smart RO+UF+TDS+Alkaline water purifier with digital display technology. Designed for modern Indian homes and offices, it delivers safe, mineral-balanced drinking water with advanced multistage purification, 10-litre storage capacity, and low water wastage technology.', 'ALKIN Alex UTC – Smart RO Alkaline Water Purifier with Digital Display\r\n\r\nThe ALKIN Alex UTC is a premium smart water purifier designed to provide clean, healthy, and mineral-balanced drinking water for modern Indian homes and offices.\r\n\r\nEquipped with RO + UF + TDS + Alkaline purification technology, this purifier effectively removes harmful contaminants, bacteria, heavy metals, and dissolved impurities while maintaining essential minerals for better taste and health.\r\n\r\nIts advanced design ensures safe drinking water from brackish water, tap water, and municipal water supplies.\r\n\r\nSmart Digital Display\r\n\r\nALKIN Alex UTC features an intelligent digital display system that provides real-time information about water purification performance.\r\n\r\nThe display shows:\r\n\r\n• Filter life status\r\n• RO flow rate\r\n• Purified water quality\r\n• System performance indicators\r\n\r\nThis helps users monitor purifier performance easily.\r\n\r\nAdvanced Multistage Purification\r\n\r\nThe purifier uses a powerful multistage purification system to deliver superior water quality.\r\n\r\nRO (Reverse Osmosis)\r\nRemoves dissolved salts, heavy metals, bacteria, and harmful contaminants.\r\n\r\nUF (Ultrafiltration)\r\nProvides additional filtration by removing microscopic particles.\r\n\r\nTDS Controller\r\nMaintains essential minerals while eliminating harmful dissolved solids.\r\n\r\nAlkaline Enhancement\r\nHelps balance the pH level of water and improves hydration.\r\n\r\nThis process ensures 100% safe and healthy drinking water.\r\n\r\nHigh Storage Capacity\r\n\r\nThe purifier comes with a 10-litre storage tank, ensuring a continuous supply of purified water even during power cuts.\r\n\r\nLow Water Wastage Technology\r\n\r\nTraditional RO systems waste large amounts of water during purification.\r\n\r\nALKIN Alex UTC uses advanced low water wastage technology that reduces water rejection and improves purification efficiency.\r\n\r\nExtended Free Service\r\n\r\nALKIN provides reliable after-sales support including:\r\n\r\n• 1 Year Manufacturer Warranty\r\n• 4 Free Services per Year\r\n• Free AMC worth ₹3000*\r\n\r\nModern Under-Sink Installation\r\n\r\nALKIN Alex UTC features a space-saving under-sink installation design, keeping your kitchen clean and organized while maintaining powerful purification performance.\r\n\r\nTechnical Specifications\r\n\r\nApplications: Suitable for purification of brackish water and tap water\r\n\r\nTechnology: RO + UF + TDS + Alkaline\r\n\r\nPurification Capacity: Up to 20 LPH\r\n\r\nBody Material: ABS Food Grade Plastic\r\n\r\nMounting Type: Under Sink\r\n\r\nDimensions: 400 × 230 × 540 mm\r\n\r\nStorage Capacity: 10 Litres\r\n\r\nWeight: 8.4 kg\r\n\r\nAuto-Flushing System: Yes\r\n\r\nPurification Production Rate: 20 LPH\r\n\r\nMaximum Duty Cycle: 100 litres/day\r\n\r\nPower Consumption: 24 W\r\n\r\nMembrane Type: Thin Film Composite RO\r\n\r\nBooster Pump Voltage: 24 V DC\r\n\r\nInput Power Supply: Single Phase 220 ±10V AC, 50 Hz', '', NULL, '', '1772701325_listing-1.jpg', NULL, 0, 0, NULL, NULL, 66, 0, 5.00, 0, 1, 1, '2026-03-05 09:02:05', '2026-03-05 09:05:18', '', 'in_stock'),
(63, 24, 'ALX-5 Alkin Water Ionizer – 5 Plate Alkaline Water Ionizer', 'alx-5-alkin-water-ionizer-5-plate-alkaline-water-ionizer', 'alx-5-alkin-water-ionizer', 195000.00, 195000.00, 0.00, '', 'ALX-5 is a premium alkaline water ionizer featuring a powerful 5-plate titanium electrolysis system with platinum coating. It produces customizable alkaline and antioxidant-rich ionized water with adjustable pH levels, digital pH/ORP display, and automatic cleaning technology for advanced hydration and wellness.', 'ALX-5 – Advanced Alkaline Water Ionizer for Smart Hydration\r\n\r\nThe ALX-5 Alkin Water Ionizer is a premium device designed to transform regular tap water into alkaline, antioxidant-rich ionized water. Built with advanced electrolysis technology and intelligent monitoring features, this system helps deliver healthier and better-tasting drinking water.\r\n\r\nIdeal for homes, wellness enthusiasts, and health-conscious individuals, the ALX-5 ensures reliable performance and superior hydration.\r\n\r\nPowerful 5-Plate Ionization System\r\n\r\nThe ALX-5 features five titanium electrolysis plates with platinum coating that efficiently separate acidic and alkaline components of water through electrolysis.\r\n\r\nThis system ensures:\r\n\r\n• Long-lasting performance\r\n• Efficient ionization\r\n• High-quality alkaline water production\r\n\r\nDigital pH & ORP Monitoring\r\n\r\nThe ionizer includes a digital display that shows real-time pH and ORP values of your water.\r\n\r\nThis allows users to easily monitor:\r\n\r\n• Water alkalinity (pH level)\r\n• Oxidation Reduction Potential (ORP)\r\n• Water ionization performance\r\n\r\nMultiple Adjustable pH Levels\r\n\r\nThe ALX-5 offers 7 different pH settings, allowing users to customize water according to different uses.\r\n\r\nPossible uses include:\r\n\r\n• Drinking alkaline water\r\n• Cooking healthy meals\r\n• Beauty and skincare routines\r\n• Household cleaning applications\r\n\r\nAutomatic Electrolysis Cleaning\r\n\r\nTo maintain optimal performance, the ionizer features automatic electrolysis cleaning technology that keeps the plates clean and extends the life of the device.\r\n\r\nThis reduces maintenance efforts and ensures consistent water quality.\r\n\r\nSleek & Modern Design\r\n\r\nThe ALX-5 is designed with a compact and stylish countertop design that fits seamlessly into modern kitchens.\r\n\r\nFeatures include:\r\n\r\n• Elegant appearance\r\n• Space-saving design\r\n• Easy installation and operation\r\n\r\nHealth Benefits of Ionized Water\r\n\r\nUsing an alkaline water ionizer may offer several hydration and wellness benefits:\r\n\r\n• Better hydration\r\n• Potential antioxidant properties\r\n• Improved taste and freshness\r\n• Balanced pH water for daily consumption\r\n\r\nTechnical Specifications\r\n\r\nPlate Configuration: 5 Titanium Plates with Platinum Coating\r\n\r\npH Output Range: 2.5 – 11.5\r\n\r\nORP Output: Up to −500\r\n\r\nDisplay: Digital pH & ORP Display\r\n\r\nFiltration System: Dual Internal Filtration\r\n\r\nCleaning System: Automatic Electrolysis Cleaning\r\n\r\npH Settings: 7 Adjustable Levels\r\n\r\nPower System: SMPS (Switch Mode Power Supply)\r\n\r\nRated Voltage: Dual Voltage 110V / 220V\r\n\r\nDimensions: 12.5″ W × 15″ H × 6.25″ D\r\n\r\nInstallation Type: Countertop\r\n\r\nWarranty: 2 Years', '', NULL, '', 'img_69a94894af64a3.64609398.jpg', NULL, 0, 0, NULL, NULL, 55, 0, 5.00, 0, 1, 1, '2026-03-05 09:09:43', '2026-03-05 09:10:44', '', 'in_stock');

-- --------------------------------------------------------

--
-- Table structure for table `product_gallery`
--

CREATE TABLE `product_gallery` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_primary` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_media`
--

CREATE TABLE `product_media` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `media_type` enum('image','video') DEFAULT 'image',
  `media_url` varchar(255) NOT NULL,
  `is_thumbnail` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promo_codes`
--

CREATE TABLE `promo_codes` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('percentage','flat') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `min_order_amount` decimal(10,2) DEFAULT 0.00,
  `max_discount` decimal(10,2) DEFAULT 0.00,
  `usage_limit` int(11) DEFAULT 0,
  `used_count` int(11) DEFAULT 0,
  `expiry_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reels`
--

CREATE TABLE `reels` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `video` varchar(255) NOT NULL,
  `buy_link` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `product_id` int(11) DEFAULT NULL,
  `views` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reels`
--

INSERT INTO `reels` (`id`, `title`, `video`, `buy_link`, `is_active`, `sort_order`, `created_at`, `product_id`, `views`) VALUES
(6, 'LIVVRA Dy-B-Fuel Ras 🌿', 'reel_699feefbd290f7.77736062.mp4', 'https://livvra.in/product-detail.php?id=6', 1, 0, '2026-02-26 06:58:03', 6, 5610),
(7, 'LIVVRA Yeast-Based Protein', 'reel_699fef1144c418.67553123.mp4', 'https://livvra.in/product-detail.php?id=4', 1, 0, '2026-02-26 06:58:25', 4, 5610),
(8, 'LIVVRA Kumkumadi Beauty Oil (10ml) ✨', 'reel_699fef25133875.61636245.mp4', 'https://livvra.in/product-detail.php?id=5', 1, 0, '2026-02-26 06:58:45', 5, 5610),
(9, 'LIVVRA Dy-B-Fuel Ras 🌿', 'reel_699fef43324b38.57100059.mp4', 'https://livvra.in/product-detail.php?id=6', 1, 0, '2026-02-26 06:59:15', 6, 5610),
(13, '🔥 LIVVRA Gold Shilajit Resin | 75% Fulvic Acid | With Swarn Bhasma', 'reel_699ff0b2bf6001.94118207.mp4', 'https://livvra.in/product-detail.php?id=24', 1, 0, '2026-02-26 07:05:22', 24, 5576);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `rating` int(11) DEFAULT 5,
  `comment` text DEFAULT NULL,
  `is_active` int(11) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `created_at`, `updated_at`) VALUES
(37, 'site_name', 'LIVVRA', '2025-12-31 11:08:24', '2025-12-31 11:08:24'),
(38, 'site_email', 'livvraindia@gmail.com', '2025-12-31 11:08:24', '2025-12-31 11:08:24'),
(39, 'site_phone', '+91 9876543210', '2025-12-31 11:08:24', '2025-12-31 11:08:24'),
(40, 'site_address', 'Dr. Tridosha Herbotech Pvt Ltd, Bathinda, Punjab', '2025-12-31 11:08:24', '2025-12-31 11:08:24'),
(41, 'free_shipping_above', '500', '2025-12-31 11:08:24', '2025-12-31 11:08:24'),
(42, 'currency_symbol', '₹', '2025-12-31 11:08:24', '2025-12-31 11:08:24'),
(43, 'shipping_fee', '0', '2025-12-31 11:08:24', '2025-12-31 11:08:24'),
(44, 'razorpay_key_id', '', '2025-12-31 11:08:24', '2025-12-31 11:08:24'),
(45, 'razorpay_key_secret', '', '2025-12-31 11:08:24', '2025-12-31 11:08:24'),
(49, 'global_offer_percent', '10', '2026-02-14 12:01:18', '2026-02-14 12:01:18'),
(50, 'reward_redeem_rate', '1', '2026-02-14 12:01:18', '2026-02-14 12:01:18'),
(51, 'UPI_ID', '9953835017@ybl', '2026-02-14 12:01:18', '2026-02-14 12:01:18'),
(52, 'UPI_HOLDER_NAME', 'Livvra', '2026-02-14 12:01:18', '2026-02-14 12:01:18');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `setting_key` varchar(255) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stories`
--

CREATE TABLE `stories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `rating` int(11) DEFAULT 5,
  `story_text` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stories`
--

INSERT INTO `stories` (`id`, `name`, `rating`, `story_text`, `image_path`, `created_at`) VALUES
(3, 'shivam', 5, 'This product is really very good. I have personally used it and I’m completely satisfied with the quality and results.', '1770192274_1.jpg', '2026-02-04 08:04:34'),
(6, 'Vivek', 4, 'I have used this product and it is good overall. The quality is decent and it gives satisfactory results.', '1770192458_5.jpg', '2026-02-04 08:07:38'),
(8, 'Deep', 4, 'This product is really very good. I have personally used it and I’m completely satisfied with the quality and results.', '1770192621_3.jpg', '2026-02-04 08:10:21'),
(9, 'Arsh Bhullar', 5, 'A dependable choice for overall health support', '1770360015_3.jpg', '2026-02-06 06:40:15'),
(10, 'Harnaaz', 4, 'Best beauty oil I’ve used so far', '1770360269_1.jpg', '2026-02-06 06:44:29'),
(11, 'karan', 5, 'Gym results ke liye best choice & Value for money', '1770360524_2.jpg', '2026-02-06 06:48:44'),
(12, 'Minakshi ', 5, 'Natural ingredients ke saath visible results', '1770360916_ChatGPT_Image_Feb_6__2026__12_22_50_PM.png', '2026-02-06 06:55:16');

-- --------------------------------------------------------

--
-- Table structure for table `video_popups`
--

CREATE TABLE `video_popups` (
  `id` int(11) NOT NULL,
  `video_url` varchar(255) NOT NULL,
  `buy_link` varchar(255) DEFAULT NULL,
  `view_count` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `video_popups`
--

INSERT INTO `video_popups` (`id`, `video_url`, `buy_link`, `view_count`, `is_active`, `created_at`) VALUES
(3, 'uploads/popups/1770362545_698596b1aab9c.mp4', 'https://www.livvra.in/product-detail.php?id=5', 1095, 0, '2026-02-06 07:22:25'),
(4, 'uploads/popups/1770890384_698da490b0900.mp4', 'https://www.livvra.in/product-detail.php?id=4', 722, 0, '2026-02-12 09:59:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `handled_by` (`handled_by`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `mega_menus`
--
ALTER TABLE `mega_menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mega_menu_items`
--
ALTER TABLE `mega_menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `idx_customer_email` (`customer_email`),
  ADD KEY `idx_order_number` (`order_number`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_id` (`order_id`);

--
-- Indexes for table `pincodes`
--
ALTER TABLE `pincodes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pincode` (`pincode`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `idx_category_id` (`category_id`),
  ADD KEY `idx_slug` (`slug`),
  ADD KEY `idx_sku` (`sku`);

--
-- Indexes for table `product_gallery`
--
ALTER TABLE `product_gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_product_id` (`product_id`);

--
-- Indexes for table `product_media`
--
ALTER TABLE `product_media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `promo_codes`
--
ALTER TABLE `promo_codes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reels`
--
ALTER TABLE `reels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `stories`
--
ALTER TABLE `stories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video_popups`
--
ALTER TABLE `video_popups`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mega_menus`
--
ALTER TABLE `mega_menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mega_menu_items`
--
ALTER TABLE `mega_menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=139;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT for table `pincodes`
--
ALTER TABLE `pincodes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `product_gallery`
--
ALTER TABLE `product_gallery`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `product_media`
--
ALTER TABLE `product_media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=163;

--
-- AUTO_INCREMENT for table `promo_codes`
--
ALTER TABLE `promo_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reels`
--
ALTER TABLE `reels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stories`
--
ALTER TABLE `stories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `video_popups`
--
ALTER TABLE `video_popups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  ADD CONSTRAINT `contact_inquiries_ibfk_1` FOREIGN KEY (`handled_by`) REFERENCES `admins` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_gallery`
--
ALTER TABLE `product_gallery`
  ADD CONSTRAINT `product_gallery_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_media`
--
ALTER TABLE `product_media`
  ADD CONSTRAINT `product_media_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
