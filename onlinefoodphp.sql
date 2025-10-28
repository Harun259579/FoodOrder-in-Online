-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 30, 2025 at 11:12 AM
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
-- Database: `onlinefoodphp`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_generate_sales_report` (IN `p_start` DATE, IN `p_end` DATE, IN `p_type` VARCHAR(20))   BEGIN
  INSERT INTO sales_reports (report_start, report_end, report_type, orders_count, subtotal, total_discount, total_tax, total_delivery_fee, total_revenue)
  SELECT p_start, p_end, p_type,
         COUNT(i.id) AS orders_count,
         COALESCE(SUM(i.subtotal),0) AS subtotal,
         COALESCE(SUM(i.discount_amount),0) AS total_discount,
         COALESCE(SUM(i.tax_amount),0) AS total_tax,
         COALESCE(SUM(i.delivery_fee),0) AS total_delivery_fee,
         COALESCE(SUM(i.total),0) AS total_revenue
  FROM invoices i
  WHERE DATE(i.created_at) BETWEEN p_start AND p_end;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adm_id` int(222) NOT NULL,
  `username` varchar(222) NOT NULL,
  `password` varchar(222) NOT NULL,
  `email` varchar(222) NOT NULL,
  `code` varchar(222) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adm_id`, `username`, `password`, `email`, `code`, `date`) VALUES
(1, 'admin', 'CAC29D7A34687EB14B37068EE4708E7B', 'admin@mail.com', '', '2022-05-27 13:21:52');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_assignments`
--

CREATE TABLE `delivery_assignments` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `delivery_boy_id` int(10) UNSIGNED NOT NULL,
  `status` enum('assigned','accepted','picked','delivered','failed','cancelled') NOT NULL DEFAULT 'assigned',
  `assigned_by_admin_id` int(10) UNSIGNED DEFAULT NULL,
  `assigned_at` datetime DEFAULT current_timestamp(),
  `accepted_at` datetime DEFAULT NULL,
  `picked_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT 0.00,
  `notes` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `delivery_assignments`
--

INSERT INTO `delivery_assignments` (`id`, `order_id`, `delivery_boy_id`, `status`, `assigned_by_admin_id`, `assigned_at`, `accepted_at`, `picked_at`, `delivered_at`, `delivery_fee`, `notes`) VALUES
(1, 14, 1, 'picked', 1, '2025-09-28 16:20:46', NULL, NULL, NULL, 0.00, NULL),
(2, 8, 1, 'assigned', 1, '2025-09-28 18:35:06', NULL, NULL, NULL, 0.00, NULL),
(3, 5, 1, 'assigned', 1, '2025-09-28 18:35:23', NULL, NULL, NULL, 0.00, NULL),
(4, 7, 1, 'picked', 1, '2025-09-29 16:16:27', NULL, NULL, NULL, 0.00, NULL),
(5, 16, 1, 'assigned', 1, '2025-09-29 17:43:17', NULL, NULL, NULL, 0.00, NULL),
(6, 2, 2, 'assigned', 1, '2025-09-29 17:43:34', NULL, NULL, NULL, 0.00, NULL),
(7, 4, 1, 'assigned', 1, '2025-09-29 17:46:43', NULL, NULL, NULL, 0.00, NULL),
(8, 3, 1, 'picked', 1, '2025-09-29 17:50:41', NULL, NULL, NULL, 0.00, NULL),
(9, 23, 2, 'assigned', 1, '2025-09-29 18:00:05', NULL, NULL, NULL, 0.00, NULL),
(10, 25, 1, 'assigned', 1, '2025-09-30 03:39:07', NULL, NULL, NULL, 0.00, NULL),
(11, 27, 1, 'delivered', 1, '2025-09-30 04:12:48', NULL, NULL, NULL, 0.00, NULL),
(12, 28, 1, 'assigned', 1, '2025-09-30 04:17:04', NULL, NULL, NULL, 0.00, NULL),
(13, 30, 1, 'assigned', 1, '2025-09-30 04:43:45', NULL, NULL, NULL, 0.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `delivery_boys`
--

CREATE TABLE `delivery_boys` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `vehicle_type` varchar(60) DEFAULT NULL,
  `vehicle_no` varchar(60) DEFAULT NULL,
  `status` enum('active','inactive','on-duty','off-duty') NOT NULL DEFAULT 'active',
  `current_lat` decimal(10,7) DEFAULT NULL,
  `current_lng` decimal(10,7) DEFAULT NULL,
  `last_online` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `delivery_boys`
--

INSERT INTO `delivery_boys` (`id`, `name`, `phone`, `email`, `vehicle_type`, `vehicle_no`, `status`, `current_lat`, `current_lng`, `last_online`, `created_at`, `updated_at`) VALUES
(1, 'Ahmed', '01842811479', 'ahamed330@gmil.com', 'Pickup', '1345526', 'active', NULL, NULL, NULL, '2025-09-27 18:46:13', '2025-09-28 16:19:40'),
(2, 'sony', '019-18009431', 'sony3@gmail.com', 'Motorcycle', '121324', 'active', NULL, NULL, NULL, '2025-09-28 16:18:49', '2025-09-28 16:18:49');

-- --------------------------------------------------------

--
-- Table structure for table `dishes`
--

CREATE TABLE `dishes` (
  `d_id` int(222) NOT NULL,
  `rs_id` int(222) NOT NULL,
  `title` varchar(222) NOT NULL,
  `slogan` varchar(222) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `img` varchar(222) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `dishes`
--

INSERT INTO `dishes` (`d_id`, `rs_id`, `title`, `slogan`, `price`, `img`) VALUES
(1, 1, 'Yorkshire Lamb Patties', 'Lamb patties which melt in your mouth, and are quick and easy to make. Served hot with a crisp salad.', 14.00, '62908867a48e4.jpg'),
(2, 1, 'Lobster Thermidor', 'Lobster Thermidor is a French dish of lobster meat cooked in a rich wine sauce, stuffed back into a lobster shell, and browned.', 36.00, '629089fee52b9.jpg'),
(3, 4, 'Chicken Madeira', 'Chicken Madeira, like Chicken Marsala, is made with chicken, mushrooms, and a special fortified wine. But, the wines are different;', 23.00, '62908bdf2f581.jpg'),
(4, 1, 'Stuffed Jacket Potatoes', 'Deep fry whole potatoes in oil for 8-10 minutes or coat each potato with little oil. Mix the onions, garlic, tomatoes and mushrooms. Add yoghurt, ginger, garlic, chillies, coriander', 8.00, '62908d393465b.jpg'),
(5, 2, 'Pink Spaghetti Gamberoni', 'Spaghetti with prawns in a fresh tomato sauce. This dish originates from Southern Italy and with the combination of prawns, garlic, chilli and pasta. Garnish each with remaining tablespoon parsley.', 21.00, '606d7491a9d13.jpg'),
(6, 2, 'Cheesy Mashed Potato', 'Deliciously Cheesy Mashed Potato. The ultimate mash for your Thanksgiving table or the perfect accompaniment to vegan sausage casserole. Everyone will love it\'s fluffy, cheesy.', 5.00, '606d74c416da5.jpg'),
(7, 2, 'Crispy Chicken Strips', 'Fried chicken strips, served with special honey mustard sauce.', 8.00, '606d74f6ecbbb.jpg'),
(8, 2, 'Lemon Grilled Chicken And Pasta', 'Marinated rosemary grilled chicken breast served with mashed potatoes and your choice of pasta.', 11.00, '606d752a209c3.jpg'),
(9, 3, 'Vegetable Fried Rice', 'Chinese rice wok with cabbage, beans, carrots, and spring onions.', 5.00, '606d7575798fb.jpg'),
(10, 3, 'Prawn Crackers', '12 pieces deep-fried prawn crackers', 7.00, '606d75a7e21ec.jpg'),
(11, 3, 'Spring Rolls', 'Lightly seasoned shredded cabbage, onion and carrots, wrapped in house made spring roll wrappers, deep fried to golden brown.', 6.00, '606d75ce105d0.jpg'),
(12, 3, 'Manchurian Chicken', 'Chicken pieces slow cooked with spring onions in our house made manchurian style sauce.', 11.00, '606d7600dc54c.jpg'),
(13, 4, ' Buffalo Wings', 'Fried chicken wings tossed in spicy Buffalo sauce served with crisp celery sticks and Blue cheese dip.', 11.00, '606d765f69a19.jpg'),
(14, 4, 'Mac N Cheese Bites', 'Served with our traditional spicy queso and marinara sauce.', 9.00, '606d768a1b2a1.jpg'),
(15, 4, 'Signature Potato Twisters', 'Spiral sliced potatoes, topped with our traditional spicy queso, Monterey Jack cheese, pico de gallo, sour cream and fresh cilantro.', 6.00, '606d76ad0c0cb.jpg'),
(18, 6, 'Basmati Kacchi Half and Borhani (with choice of jorda or firni)', 'Served with choice of jorda or firni', 0.00, '68bc3f45d2256.jpg'),
(19, 6, 'Basmati Kacchi - Half', 'A delightful preparation of slow cooked aromatic basmati rice layered with potatoes, marinated mutton pcs, in a delicate blend of whole spices', 299.00, '68bc3faf944b5.jpg'),
(20, 8, 'Basmati Kacchi Half and Borhani (with choice of jorda or firni)', '1:1 - Popular dish prepared of slow-cooked aromatic basmati rice layered with potatoes, marinated mutton pcs, in a delicate blend of whole spices', 20.00, '68bc66afc5fa4.jpg'),
(21, 8, 'Mutton Chui Gosht - 1:1', '1 pc - Prepared with one of the most unique & popular chui jhal spices of bangladesh', 300.00, '68bc670212e31.jpg'),
(22, 8, 'Chui Jhal with Polao Rice', '1:1 - Meat prepared with one of the most unique & popular chui jhal spice of bangladesh, served with plain rice', 328.00, '68bc6750849a4.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(10) UNSIGNED NOT NULL,
  `invoice_no` varchar(60) DEFAULT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `restaurant_id` int(10) UNSIGNED DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `delivery_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('cash','card','online','wallet') DEFAULT 'cash',
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `notes` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Triggers `invoices`
--
DELIMITER $$
CREATE TRIGGER `trg_invoices_after_insert` AFTER INSERT ON `invoices` FOR EACH ROW BEGIN
  -- build invoice number like INV20250927-000001
  UPDATE invoices
  SET invoice_no = CONCAT('INV', DATE_FORMAT(NEW.created_at, '%Y%m%d'), '-', LPAD(NEW.id, 6, '0'))
  WHERE id = NEW.id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `invoice_id` int(10) UNSIGNED NOT NULL,
  `dish_id` int(10) UNSIGNED DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `line_total` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `remark`
--

CREATE TABLE `remark` (
  `id` int(11) NOT NULL,
  `frm_id` int(11) NOT NULL,
  `status` varchar(255) NOT NULL,
  `remark` mediumtext NOT NULL,
  `remarkDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `remark`
--

INSERT INTO `remark` (`id`, `frm_id`, `status`, `remark`, `remarkDate`) VALUES
(1, 2, 'in process', 'none', '2022-05-01 05:17:49'),
(2, 3, 'in process', 'none', '2022-05-27 11:01:30'),
(3, 2, 'closed', 'thank you for your order!', '2022-05-27 11:11:41'),
(4, 3, 'closed', 'none', '2022-05-27 11:42:35'),
(5, 4, 'in process', 'none', '2022-05-27 11:42:55'),
(6, 1, 'rejected', 'none', '2022-05-27 11:43:26'),
(7, 7, 'in process', 'none', '2022-05-27 13:03:24'),
(8, 8, 'in process', 'none', '2022-05-27 13:03:38'),
(9, 9, 'rejected', 'thank you', '2022-05-27 13:03:53'),
(10, 7, 'closed', 'thank you for your ordering with us', '2022-05-27 13:04:33'),
(11, 8, 'closed', 'thanks ', '2022-05-27 13:05:24'),
(12, 5, 'closed', 'none', '2022-05-27 13:18:03'),
(13, 10, 'closed', 'Complete', '2025-09-08 12:53:50'),
(14, 11, 'closed', '7xed7t6rcu4fc', '2025-09-08 12:57:18'),
(15, 14, 'in process', 'One the way\r\n', '2025-09-27 12:13:29'),
(16, 0, 'closed', 'done', '2025-09-28 10:21:01'),
(17, 0, 'closed', 'Done', '2025-09-29 10:56:11'),
(18, 0, 'closed', 'done', '2025-09-29 11:01:36'),
(19, 16, 'closed', 'Done', '2025-09-29 11:02:07'),
(20, 18, 'closed', 'done', '2025-09-29 11:51:07'),
(21, 0, 'closed', 'Done', '2025-09-29 11:53:45'),
(22, 23, 'closed', 'done', '2025-09-29 11:58:52'),
(23, 25, 'in process', 'ok', '2025-09-29 21:38:35'),
(24, 0, 'closed', 'ok', '2025-09-29 21:39:38'),
(25, 25, 'in process', 'ok', '2025-09-29 22:03:44'),
(26, 25, 'in process', 'ok', '2025-09-29 22:04:31'),
(27, 25, 'in process', 'ok', '2025-09-29 22:11:23'),
(28, 27, 'in process', 'ok', '2025-09-29 22:12:17'),
(29, 27, 'closed', 'ok', '2025-09-29 22:14:39'),
(30, 28, 'in process', 'ok', '2025-09-29 22:16:49'),
(31, 28, 'closed', 'ok', '2025-09-29 22:17:13'),
(32, 6, 'in process', 'oj', '2025-09-29 22:34:03'),
(33, 30, 'in process', 'ok', '2025-09-29 22:43:30'),
(34, 30, 'in process', 'ok', '2025-09-29 22:43:54'),
(35, 30, 'closed', 'ok', '2025-09-29 22:44:08');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant`
--

CREATE TABLE `restaurant` (
  `rs_id` int(222) NOT NULL,
  `c_id` int(222) NOT NULL,
  `title` varchar(222) NOT NULL,
  `email` varchar(222) NOT NULL,
  `phone` varchar(222) NOT NULL,
  `url` varchar(222) NOT NULL,
  `o_hr` varchar(222) NOT NULL,
  `c_hr` varchar(222) NOT NULL,
  `o_days` varchar(222) NOT NULL,
  `address` text NOT NULL,
  `image` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `restaurant`
--

INSERT INTO `restaurant` (`rs_id`, `c_id`, `title`, `email`, `phone`, `url`, `o_hr`, `c_hr`, `o_days`, `address`, `image`, `date`) VALUES
(1, 1, 'North Street Tavern', 'nthavern@mail.com', '3547854700', 'www.northstreettavern.com', '8am', '8pm', 'mon-sat', '1128 North St, White Plains', '6290877b473ce.jpg', '2022-05-27 08:10:35'),
(6, 5, 'Sultandine', 'sultandinebd@gmail.com', '01816662132', 'sultandine.com', '9am', '12am', '24hr-x7', 'Gulshan1,Dhaka', '68bc3e65dca20.png', '2025-09-06 14:00:05'),
(7, 1, 'KFC', 'kfcbd@gmail.com', '01816662132', 'wwwkfcbangladesh.com', '9am', '11pm', 'Mon-Wed', 'Dhanmondi 15,Dhaka', '68bc655ebd12f.png', '2025-09-06 16:46:22'),
(8, 1, 'Khacchi bhai', 'khacchibhai@gmail.com', '01816662133', 'wwwkhacchibhai.com', '8am', '12am', 'Mon-Fri', 'Puran Paltan,Dhaka', '68bc664f2bf4e.png', '2025-09-06 16:50:23'),
(9, 3, 'Xinxian Restaurant, Dhanmondi', 'xinxianbd@gmail.com', '01816662135', 'wwwxinxianbd.com', '9am', '11pm', 'Mon-Sat', 'Uttara,Dhaka', '68bc6a098b670.jpg', '2025-09-06 17:06:17');

-- --------------------------------------------------------

--
-- Table structure for table `res_category`
--

CREATE TABLE `res_category` (
  `c_id` int(222) NOT NULL,
  `c_name` varchar(222) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `res_category`
--

INSERT INTO `res_category` (`c_id`, `c_name`, `date`) VALUES
(1, 'Continental', '2022-05-27 08:07:35'),
(2, 'Italian', '2021-04-07 08:45:23'),
(3, 'Chinese', '2021-04-07 08:45:25'),
(4, 'American', '2021-04-07 08:45:28'),
(5, 'Deshi', '2025-09-06 13:45:36');

-- --------------------------------------------------------

--
-- Table structure for table `sales_reports`
--

CREATE TABLE `sales_reports` (
  `id` int(10) UNSIGNED NOT NULL,
  `report_start` date NOT NULL,
  `report_end` date NOT NULL,
  `report_type` enum('daily','monthly','custom') DEFAULT 'custom',
  `orders_count` int(10) UNSIGNED DEFAULT 0,
  `subtotal` decimal(14,2) DEFAULT 0.00,
  `total_discount` decimal(14,2) DEFAULT 0.00,
  `total_tax` decimal(14,2) DEFAULT 0.00,
  `total_delivery_fee` decimal(14,2) DEFAULT 0.00,
  `total_revenue` decimal(14,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales_reports`
--

INSERT INTO `sales_reports` (`id`, `report_start`, `report_end`, `report_type`, `orders_count`, `subtotal`, `total_discount`, `total_tax`, `total_delivery_fee`, `total_revenue`, `created_at`) VALUES
(1, '2025-09-28', '2025-09-30', 'custom', 0, 0.00, 0.00, 0.00, 0.00, 0.00, '2025-09-28 16:22:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `u_id` int(222) NOT NULL,
  `username` varchar(222) NOT NULL,
  `f_name` varchar(222) NOT NULL,
  `l_name` varchar(222) NOT NULL,
  `email` varchar(222) NOT NULL,
  `phone` varchar(222) NOT NULL,
  `password` varchar(222) NOT NULL,
  `address` text NOT NULL,
  `status` int(222) NOT NULL DEFAULT 1,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`u_id`, `username`, `f_name`, `l_name`, `email`, `phone`, `password`, `address`, `status`, `date`) VALUES
(1, 'eric', 'Eric', 'Lopez', 'eric@mail.com', '1458965547', 'a32de55ffd7a9c4101a0c5c8788b38ed', '87 Armbrester Drive', 1, '2022-05-27 08:40:36'),
(2, 'harry', 'Harry', 'Holt', 'harryh@mail.com', '3578545458', 'bc28715006af20d0e961afd053a984d9', '33 Stadium Drive', 1, '2022-05-27 08:41:07'),
(3, 'james', 'James', 'Duncan', 'james@mail.com', '0258545696', '58b2318af54435138065ee13dd8bea16', '67 Hiney Road', 1, '2022-05-27 08:41:37'),
(4, 'christine', 'Christine', 'Moore', 'christine@mail.com', '7412580010', '5f4dcc3b5aa765d61d8327deb882cf99', '114 Test Address', 1, '2022-05-01 05:14:42'),
(5, 'scott', 'Scott', 'Miller', 'scott@mail.com', '7896547850', '5f4dcc3b5aa765d61d8327deb882cf99', '63 Charack Road', 1, '2022-05-27 10:53:51'),
(6, 'liamoore', 'Liam', 'Moore', 'liamoore@mail.com', '7896969696', '5f4dcc3b5aa765d61d8327deb882cf99', '122 Bleck Street', 1, '2022-05-27 12:57:00'),
(7, 'Mubin', 'Syed', 'Mubin', 'syedmubin330@gmil.com', '01790049330', 'd0970714757783e6cf17b26fb8e2298f', 'Mohanmmadpur,Pullpar,Dhaka', 1, '2025-09-08 12:51:19'),
(8, 'zurubula', 'Fatima', 'Lara', 'bikejetar@gmail.com', '+1 (596) 988-7625', 'f3ed11bbdb94fd9ebdefbaf646ab94d3', 'Eum numquam consecte', 1, '2025-09-29 21:35:37');

-- --------------------------------------------------------

--
-- Table structure for table `users_orders`
--

CREATE TABLE `users_orders` (
  `o_id` int(222) NOT NULL,
  `u_id` int(222) NOT NULL,
  `title` varchar(222) NOT NULL,
  `quantity` int(222) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` varchar(222) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users_orders`
--

INSERT INTO `users_orders` (`o_id`, `u_id`, `title`, `quantity`, `price`, `status`, `date`) VALUES
(6, 5, 'Yorkshire Lamb Patties', 1, 14.00, 'in process', '2025-09-29 22:34:03'),
(9, 6, 'Stuffed Jacket Potatoes', 1, 8.00, 'rejected', '2022-05-27 13:03:53'),
(22, 7, 'Chui Jhal with Polao Rice', 1, 328.00, NULL, '2025-09-29 11:57:03'),
(28, 7, 'Basmati Kacchi Half and Borhani (with choice of jorda or firni)', 1, 20.00, 'closed', '2025-09-29 22:17:13'),
(29, 7, 'Chui Jhal with Polao Rice', 1, 328.00, NULL, '2025-09-29 22:42:25'),
(30, 7, 'Mutton Chui Gosht - 1:1', 1, 300.00, 'closed', '2025-09-29 22:44:08');

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_daily_sales`
-- (See below for the actual view)
--
CREATE TABLE `view_daily_sales` (
`day` date
,`orders_count` bigint(21)
,`subtotal` decimal(34,2)
,`total_discount` decimal(34,2)
,`total_tax` decimal(34,2)
,`total_delivery_fee` decimal(34,2)
,`total_revenue` decimal(34,2)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_monthly_sales`
-- (See below for the actual view)
--
CREATE TABLE `view_monthly_sales` (
`year` int(4)
,`month` int(2)
,`orders_count` bigint(21)
,`subtotal` decimal(34,2)
,`total_discount` decimal(34,2)
,`total_tax` decimal(34,2)
,`total_delivery_fee` decimal(34,2)
,`total_revenue` decimal(34,2)
);

-- --------------------------------------------------------

--
-- Structure for view `view_daily_sales`
--
DROP TABLE IF EXISTS `view_daily_sales`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_daily_sales`  AS SELECT cast(`i`.`created_at` as date) AS `day`, count(`i`.`id`) AS `orders_count`, coalesce(sum(`i`.`subtotal`),0) AS `subtotal`, coalesce(sum(`i`.`discount_amount`),0) AS `total_discount`, coalesce(sum(`i`.`tax_amount`),0) AS `total_tax`, coalesce(sum(`i`.`delivery_fee`),0) AS `total_delivery_fee`, coalesce(sum(`i`.`total`),0) AS `total_revenue` FROM `invoices` AS `i` GROUP BY cast(`i`.`created_at` as date) ;

-- --------------------------------------------------------

--
-- Structure for view `view_monthly_sales`
--
DROP TABLE IF EXISTS `view_monthly_sales`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_monthly_sales`  AS SELECT year(`i`.`created_at`) AS `year`, month(`i`.`created_at`) AS `month`, count(`i`.`id`) AS `orders_count`, coalesce(sum(`i`.`subtotal`),0) AS `subtotal`, coalesce(sum(`i`.`discount_amount`),0) AS `total_discount`, coalesce(sum(`i`.`tax_amount`),0) AS `total_tax`, coalesce(sum(`i`.`delivery_fee`),0) AS `total_delivery_fee`, coalesce(sum(`i`.`total`),0) AS `total_revenue` FROM `invoices` AS `i` GROUP BY year(`i`.`created_at`), month(`i`.`created_at`) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adm_id`);

--
-- Indexes for table `delivery_assignments`
--
ALTER TABLE `delivery_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `delivery_boy_id` (`delivery_boy_id`);

--
-- Indexes for table `delivery_boys`
--
ALTER TABLE `delivery_boys`
  ADD PRIMARY KEY (`id`),
  ADD KEY `phone` (`phone`);

--
-- Indexes for table `dishes`
--
ALTER TABLE `dishes`
  ADD PRIMARY KEY (`d_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_no` (`invoice_no`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_id` (`invoice_id`),
  ADD KEY `dish_id` (`dish_id`);

--
-- Indexes for table `remark`
--
ALTER TABLE `remark`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `restaurant`
--
ALTER TABLE `restaurant`
  ADD PRIMARY KEY (`rs_id`);

--
-- Indexes for table `res_category`
--
ALTER TABLE `res_category`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `sales_reports`
--
ALTER TABLE `sales_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`u_id`);

--
-- Indexes for table `users_orders`
--
ALTER TABLE `users_orders`
  ADD PRIMARY KEY (`o_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `adm_id` int(222) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `delivery_assignments`
--
ALTER TABLE `delivery_assignments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `delivery_boys`
--
ALTER TABLE `delivery_boys`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `dishes`
--
ALTER TABLE `dishes`
  MODIFY `d_id` int(222) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `remark`
--
ALTER TABLE `remark`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `restaurant`
--
ALTER TABLE `restaurant`
  MODIFY `rs_id` int(222) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `res_category`
--
ALTER TABLE `res_category`
  MODIFY `c_id` int(222) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sales_reports`
--
ALTER TABLE `sales_reports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `u_id` int(222) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users_orders`
--
ALTER TABLE `users_orders`
  MODIFY `o_id` int(222) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `delivery_assignments`
--
ALTER TABLE `delivery_assignments`
  ADD CONSTRAINT `fk_da_deliveryboy` FOREIGN KEY (`delivery_boy_id`) REFERENCES `delivery_boys` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `fk_ii_invoice` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
