-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 04, 2026 at 06:46 AM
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
-- Database: `medplus_final`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Admin_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Admin_id`, `username`, `password`) VALUES
(1, 'admin_1', '8910'),
(2, 'root', '$2y$10$/XfjjIg2u8/OKtZh5eGoC.1n6BovLOsPTq4KguaiWEsVM4I8Kti92');

-- --------------------------------------------------------

--
-- Table structure for table `ayurveda_products`
--

CREATE TABLE `ayurveda_products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ayurveda_products`
--

INSERT INTO `ayurveda_products` (`id`, `name`, `description`, `price`, `stock`, `category`, `image`) VALUES
(1, 'Ashwagandha Capsules', 'Supports stress relief and energy', 299.00, 50, 'Herbal', 'https://th.bing.com/th/id/OIP.6XnD9H6DnUay3WhzvhWGVwHaHa'),
(2, 'Tulsi Drops', 'Boosts immunity and respiratory health', 149.00, 100, 'Herbal', 'https://th.bing.com/th/id/OIP.tKQ_H8IHsD2peQ0mcYHiSwHaHa'),
(3, 'Chyawanprash', 'Immunity booster with natural herbs', 399.00, 75, 'Herbal', 'https://th.bing.com/th/id/OIP.fmJpNR_QIS8WA5lUOqtZcwHaHa'),
(4, 'Triphala Powder', 'Aids digestion and detoxification', 199.00, 60, 'Herbal', 'https://th.bing.com/th/id/OIP.8RaDh8AuruR2b43OZO30vgHaHa'),
(5, 'Neem Oil', 'Good for skin and hair care', 250.00, 40, 'Oil', 'https://th.bing.com/th/id/OIP.NffX2F7rwdp1XHL559zVfAHaHa'),
(6, 'Aloe Vera Gel', 'Soothes skin and promotes healing', 180.00, 80, 'Gel', 'https://tse3.mm.bing.net/th/id/OIP.3rk0H4GXEGtGPJYOVx1xlQHaHa');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `medicine_id` int(11) DEFAULT NULL,
  `medicine_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `type` enum('medicine','healthcare','ayurveda') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `medicine_id`, `medicine_name`, `price`, `quantity`, `type`) VALUES
(7, 6, 3, 'Glucometer Kit', 999.00, 1, 'healthcare'),
(8, 6, 4, 'Candid Cream', 75.00, 1, 'medicine');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'Stomach Care'),
(2, 'Pain Relief'),
(3, 'Diabetes'),
(4, 'Skin Care'),
(5, 'Vitamins & Supplements'),
(6, 'Respiratory'),
(7, 'Liver Care'),
(8, 'Oral Care'),
(9, 'Cold & Immunity'),
(10, 'Elderly Care');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `Customer_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `Email` varchar(50) DEFAULT NULL,
  `Phone_number` varchar(15) DEFAULT NULL,
  `Address` text DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`Customer_id`, `username`, `password`, `first_name`, `last_name`, `Email`, `Phone_number`, `Address`, `profile_pic`) VALUES
(1, 'user_1', '1234', 'rutvi', 'varia', 'Rv12@gmail.com', '1236789645', '38,colony-1,grespur,namnagar-19005', NULL),
(2, 'user_2', '4567', 'sania', 'yadav', 'Sy01@gmail.com', '0456321893', '15,street-5,exter city-23967', NULL),
(3, 'user_3', '2345', 'ritu', 'prajapati', 'Rp02@gmail.com', '0231567984', 'B-3,city flex,kampur-1290', NULL),
(5, 'rv_12', '1234', 'rutvi', 'varia', 'rv@example.com', '0123678969', '38,colony-1,grespur,namnagar-19005', 'uploads/download.jpg'),
(6, 'test_user', '5678', 'test', 'user', 'test@example.com', '0120122257', 'example , test - 20026', 'uploads/download.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `healthcare_products`
--

CREATE TABLE `healthcare_products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `manufacturer` varchar(100) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `stock` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `healthcare_products`
--

INSERT INTO `healthcare_products` (`id`, `name`, `description`, `price`, `image_url`, `manufacturer`, `expiry_date`, `stock`) VALUES
(1, 'Digital Thermometer', 'Quick and accurate digital thermometer suitable for all ages.', 199.00, 'https://plus.unsplash.com/premium_photo-1669898193574-9d41b04c4e7e?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8ZGlnaXRhbCUyMHRoZXJtb21ldGVyfGVufDB8fDB8fHww', 'Dr. Trust', '2026-05-15', 120),
(2, 'Blood Pressure Monitor', 'Automatic BP monitor with LCD display and memory storage.', 1499.00, 'https://images-cdn.ubuy.co.in/63bee9ef8a426310231f65a3-omron-bronze-blood-pressure-monitor.jpg', 'Omron', '2027-01-10', 80),
(3, 'Glucometer Kit', 'Blood glucose monitoring system with 10 test strips included.', 999.00, 'https://5.imimg.com/data5/SELLER/Default/2023/7/327880208/JD/KN/TK/2050939/accu-chek-instant-s-blood-glucose-glucometer-kit.png', 'Accu-Chek', '2026-09-30', 60),
(4, 'Pulse Oximeter', 'Measures blood oxygen level (SpO2) and pulse rate accurately.', 899.00, 'https://www.healthklin.com/image/cache/catalog/PRODUCTIMAGES/pulse-oximeter-bpl-pulse-oxy02-550x550.png', 'BPL', '2027-03-20', 75),
(5, 'Heating Pad', 'Electric heating pad for pain relief with adjustable temperature.', 649.00, 'https://drorthooil.com/cdn/shop/files/dr-ortho-orthopaedic-heating-pad-1.jpg?v=1714215493', 'Vicks', '2028-08-01', 90),
(6, 'First Aid Box', 'Compact first aid box with essential medical supplies.', 399.00, 'https://m.media-amazon.com/images/I/61ZFrb04NKL.jpg', 'Himalaya', '2030-01-01', 100),
(7, 'Nebulizer Machine', 'Compressor nebulizer for effective respiratory treatment.', 1899.00, 'https://5.imimg.com/data5/SELLER/Default/2023/8/334110342/FO/PH/SF/32979044/portable-nebulizer-machine.png', 'Dr. Morepen', '2027-06-10', 40),
(8, 'Infrared Thermometer', 'Contactless forehead thermometer for instant temperature reading.', 1299.00, 'https://www.indiakidneyhospital.in/wp-content/uploads/2020/05/medical_shop_8.jpg', 'Beurer', '2026-11-11', 65),
(9, 'Face Mask Pack (50 pcs)', 'Disposable 3-ply face masks for daily protection.', 249.00, 'https://5.imimg.com/data5/SELLER/Default/2021/7/UC/TA/PF/78372204/surgical-mask-pack-of-50.jpg', '3M', '2029-12-31', 500),
(10, 'Hand Sanitizer 500ml', 'Kills 99.9% germs with aloe vera and lemon extract.', 149.00, 'https://phx-dettol-in-prd.gcp-husky-2.rbcloud.io/media/zkznbo0l/dhs-500ml-pump.png', 'Dettol', '2026-04-20', 200);

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ingredients` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `how_to_use` text DEFAULT NULL,
  `benefits` text DEFAULT NULL,
  `side_effects` text DEFAULT NULL,
  `safety_precaution` text DEFAULT NULL,
  `manufacturer` varchar(100) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`id`, `name`, `description`, `ingredients`, `price`, `image_url`, `how_to_use`, `benefits`, `side_effects`, `safety_precaution`, `manufacturer`, `expiry_date`, `stock`, `category_id`) VALUES
(1, 'Digene Mint Flavour', 'Quick relief from acidity and gas.', '', 24.24, 'https://api.chemist180.com/api/media/image-resize/?path=Product%20Images/&name=DIGENE_TABLET_MINT_FLAVOUR_chemist180.jpg', '2-4 tablets after meals', 'Reduces bloating and ache', 'Constipation, Diarrhoea', 'Do not exceed recommended dose', 'GSK', '2026-12-31', 50, 1),
(2, 'Dulcoflex 5mg Tablets', 'Relieves mild to moderate pain.', '', 8.32, 'https://5.imimg.com/data5/SELLER/Default/2022/3/KG/DE/WV/97344406/bisacodyl-tablet-5-mg.jpg', '1-2 tablets as needed', 'Relieves headache, body pain', 'Drowsiness', 'Consult doctor if pregnant', 'ABC Pharma', '2025-11-30', 40, 2),
(3, 'Glucomet 500', 'Controls blood sugar levels.', '', 45.50, 'https://www.asiapharma-syria.com/files/images/products/glucomet-500.jpg', '1 tablet twice daily', 'Maintains blood sugar', 'Nausea, Vomiting', 'Monitor sugar regularly', 'XYZ Pharma', '2026-06-30', 30, 3),
(4, 'Candid Cream', 'Treats fungal infections on skin.', '', 75.00, 'https://www.practostatic.com/practopedia-images/v3/res-750/candid-1-w-w-cream-50gm-1-s_e8cc8d34-234a-4f11-b0de-eda66edbe40a.JPG', 'Apply twice daily', 'Reduces itching, redness', 'Mild irritation', 'Do not use on broken skin', 'SkinHealth', '2025-09-30', 20, 4),
(5, 'Zincovit Tablet', 'Boosts immunity and general health.', '', 150.00, 'https://images.apollo247.in/pub/media/catalog/product/Z/I/ZIN0036_1_1.jpg', '1 tablet daily', 'Improves immunity', 'Stomach upset', 'Take after food', 'NutriLabs', '2026-01-31', 100, 5),
(6, 'Amrutanjan Balm', 'Relieves cold and nasal congestion.', '', 35.00, 'https://rukminim2.flixcart.com/image/480/480/khz693k0-0/body-pain-relief/x/v/m/50-strong-pain-balm-double-power-50-ml-amrutanjan-original-imafxvbkygc3hkv7.jpeg?q=90', 'Apply on chest and nose', 'Clears nasal passage', 'Mild skin irritation', 'Avoid contact with eyes', 'Amrutanjan', '2025-12-31', 60, 6),
(7, 'Himalaya Liv 52', 'Supports liver function.', '', 120.00, 'https://himalayawellness.in/cdn/shop/products/Liv52_Drops_60ml_-_2000x2000_1e76cdf9-b864-4267-8fa1-3e5f33d33945.jpg?v=1622099990', '2 tablets after meals', 'Protects liver', 'Mild diarrhea', 'Consult doctor if liver disease', 'Himalaya', '2026-03-31', 50, 7),
(8, 'Sensodyne Toothpaste', 'Protects sensitive teeth.', '', 90.00, 'https://images-cdn.ubuy.co.in/64b842838c72855a0254d8ff-sensodyne-sensitivity-gum-whitening.jpg', 'Brush twice daily', 'Reduces tooth sensitivity', 'None', 'Use as directed', 'GSK', '2026-05-31', 80, 8),
(9, 'Strepsils Lozenges', 'Relieves sore throat.', '', 50.00, 'https://media-services.digital-rb.com/s3/live-productcatalogue/sys-master/images/h14/h49/8873603170334/RB_Strepsils_Honey&Lemon_24pk.jpg?width=1280&height=1280', 'Suck 1 lozenge every 2-3 hours', 'Soothes throat', 'Mild irritation', 'Do not exceed 8 per day', 'Reckitt', '2025-11-30', 70, 9),
(12, 'Ensure Vanilla', 'Nutritional supplement for elderly', '', 300.00, 'https://images.apollo247.in/pub/media/catalog/product/e/n/ens0012_1-july.png', '1 scoop daily', 'Improves nutrition', 'Mild bloating', 'Mix in milk', 'Abbott', '2025-08-26', 14, 10);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `Customer_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `address`, `phone`, `total_amount`, `order_date`, `Customer_id`) VALUES
(1, 'rutvi varia', '38,colony-1,grespur,namnagar-19005', '01236789645', 24.24, '2026-03-18 13:49:38', 1),
(2, 'test', 'example,test-20026 ', '0120122257', 3006.32, '2026-03-18 14:19:53', 6),
(3, 'test', 'example,test-20026 ', '0120122257', 75.00, '2026-03-18 14:21:03', 6),
(4, 'sania yadav', '15,street-5,exter city-23967', '0456321893', 24.24, '2026-03-19 04:50:16', 2),
(5, 'rutvi varia', '38,colony-1,grespur,namnagar-19005', '01236789645', 519.00, '2026-03-19 04:55:50', 1),
(6, 'rutvi', '38,colony-1,grespur,namnagar-19005', 'varia ', 1020.24, '2026-03-24 17:59:05', 1),
(7, 'rutvi varia', '38,colony-1,grespur,namnagar-19005', '01236789645', 293.82, '2026-04-28 05:12:18', 1);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `medicine_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `product_type` enum('medicine','healthcare','ayurveda') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `medicine_id`, `quantity`, `price`, `product_type`) VALUES
(1, 1, 1, 1, 24.24, 'medicine'),
(2, 2, 2, 1, 8.32, 'medicine'),
(3, 2, 2, 2, 1499.00, 'healthcare'),
(4, 3, 4, 1, 75.00, 'medicine'),
(5, 4, 1, 1, 24.24, 'medicine'),
(6, 5, 3, 1, 399.00, 'ayurveda'),
(7, 5, 7, 1, 120.00, 'medicine'),
(8, 6, 1, 1, 24.24, 'medicine'),
(9, 6, 1, 3, 199.00, 'healthcare'),
(10, 6, 3, 1, 399.00, 'ayurveda'),
(11, 7, 2, 1, 149.00, 'ayurveda'),
(12, 7, 3, 3, 45.50, 'medicine'),
(13, 7, 2, 1, 8.32, 'medicine');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` text NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `is_trending` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image_url`, `category`, `description`, `stock`, `is_trending`, `created_at`) VALUES
(1, 'Paracetamol 500mg', 50.00, 'https://th.bing.com/th/id/OIP.SWthWb5W9t2X2s1RZ-elMQHaHa?w=173&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 'medicine', 'Effective pain reliever and fever reducer.', 100, 1, '2026-03-02 04:28:56'),
(2, 'Cough Syrup', 120.00, 'https://th.bing.com/th/id/OIP.ZcvVn-VuuK8XcvHBrlqfWAHaHa?w=227&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 'medicine', 'Relieves dry and wet cough.', 60, 1, '2026-03-02 04:28:56'),
(3, 'Vitamin C Tablets', 90.00, 'data:image/jpeg;base64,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', 'medicine', 'Boosts immunity and energy.', 80, 0, '2026-03-02 04:28:56'),
(4, 'Antibiotic Capsules', 180.00, 'https://th.bing.com/th/id/OIP._ERYnr2owh4O9NkbhAM7uQHaFa?w=259&h=189&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 'medicine', 'Used to treat bacterial infections.', 40, 0, '2026-03-02 04:28:56'),
(5, 'Face Wash', 150.00, 'https://th.bing.com/th/id/OIP.juuaSmPAMxGyHRDJ47iM5AHaHa?w=199&h=199&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 'healthcare', 'Gentle cleanser for daily skin care.', 70, 1, '2026-03-02 04:28:56'),
(6, 'Glucometer', 850.00, 'data:image/webp;base64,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', 'healthcare', 'Monitor blood sugar levels easily.', 25, 0, '2026-03-02 04:28:56'),
(7, 'Digital Thermometer', 220.00, 'data:image/webp;base64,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', 'healthcare', 'Accurate temperature measurement.', 50, 0, '2026-03-02 04:28:56'),
(8, 'Protein Powder', 999.00, 'data:image/webp;base64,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', 'healthcare', 'Supports muscle growth and recovery.', 30, 1, '2026-03-02 04:28:56'),
(9, 'Chyawanprash', 280.00, 'https://th.bing.com/th/id/OIP.fmJpNR_QIS8WA5lUOqtZcwHaHa?w=184&h=184&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 'ayurveda', 'Traditional Ayurvedic immunity booster.', 45, 1, '2026-03-02 04:28:56'),
(10, 'Triphala Tablets', 180.00, 'https://th.bing.com/th/id/OIP.6Q47Kbe_2jQ6Q3vYjU_hFgHaHa?w=188&h=188&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 'ayurveda', 'Supports digestion and detox.', 55, 0, '2026-03-02 04:28:56');
INSERT INTO `products` (`id`, `name`, `price`, `image_url`, `category`, `description`, `stock`, `is_trending`, `created_at`) VALUES
(11, 'Ashwagandha Capsules', 220.00, 'data:image/webp;base64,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', 'ayurveda', 'Reduces stress and improves strength.', 65, 1, '2026-03-02 04:28:56'),
(12, 'Aloe Vera Juice', 150.00, 'https://th.bing.com/th/id/OIP.YGw2mWh-5mr76AgyfCm3iQHaHa?w=179&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 'ayurveda', 'Improves digestion and skin health.', 35, 0, '2026-03-02 04:28:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Admin_id`);

--
-- Indexes for table `ayurveda_products`
--
ALTER TABLE `ayurveda_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`Customer_id`);

--
-- Indexes for table `healthcare_products`
--
ALTER TABLE `healthcare_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `Admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ayurveda_products`
--
ALTER TABLE `ayurveda_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `Customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `healthcare_products`
--
ALTER TABLE `healthcare_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
