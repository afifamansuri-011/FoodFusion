-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 09:37 AM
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
-- Database: `foodfusion_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE `foods` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `seller_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`id`, `name`, `description`, `category`, `price`, `image_url`, `is_available`, `created_at`, `seller_id`) VALUES
(1, 'Homestyle Thali', 'A comforting everyday Indian meal.', 'simple', 149.00, 'images/homestyle-thali.jpg', 1, '2026-10-06 10:48:04', NULL),
(2, 'Thepla', 'Fresh homemade Gujarati thepla', 'cloud', 50.00, 'images/thepla.jpg', 1, '2026-10-06 10:48:04', NULL),
(3, 'Fresh Garden Salad', 'A colourful mix of fresh vegetables.', 'healthy', 129.00, 'images/fresh-garden-salad.jpg', 1, '2026-10-06 10:48:04', NULL),
(4, 'Classic Veggie Burger', 'A veggie burger with fresh toppings.', 'fastfood', 119.00, 'images/classic-veggie-burger.jpg', 1, '2026-10-06 10:48:04', NULL),
(5, 'Sabudana Khichdi', 'A traditional fasting-style favourite.', 'fasting', 99.00, 'images/sabudana-khichdi.jpg', 1, '2026-10-06 10:48:04', NULL),
(6, 'Balanced Veggie Bowl', 'A vegetable-forward meal option.', 'diabetic', 159.00, 'images/balanced-veggie-bowl.jpg', 1, '2026-10-06 10:48:04', NULL),
(7, 'Gujarati Thali', 'Traditional Gujarati meal with roti, sabzi, dal and rice', 'simple', 179.00, 'images/gujarati-thali.jpg', 1, '2026-10-06 12:29:44', NULL),
(8, 'Punjabi Thali', 'Filling Punjabi meal with roti, dal and sabzi', 'simple', 199.00, 'images/punjabi-thali.jpg', 1, '2026-10-06 12:29:44', NULL),
(9, 'Dal Khichdi', 'Comforting homemade dal khichdi', 'simple', 99.00, 'images/dal-khichdi.jpg', 1, '2026-10-06 12:29:44', NULL),
(10, 'Rajma Rice', 'Rajma curry served with steamed rice', 'simple', 129.00, 'images/rajma-rice.jpg', 1, '2026-10-06 12:29:44', NULL),
(11, 'Chole Puri', 'Spiced chickpeas served with puris', 'simple', 139.00, 'images/chole-puri.jpg', 1, '2026-10-06 12:29:44', NULL),
(12, 'Aloo Paratha', 'Stuffed potato paratha with curd', 'simple', 89.00, 'images/aloo-paratha.jpg', 1, '2026-10-06 12:29:44', NULL),
(13, 'Paneer Roti Meal', 'Paneer sabzi with fresh rotis', 'simple', 169.00, 'images/paneer-roti-meal.jpg', 1, '2026-10-06 12:29:44', NULL),
(14, 'Sukhdi', 'Traditional Gujarati sukhdi made with gud and ghee', 'cloud', 80.00, 'images/sukhdi.jpg', 1, '2026-10-06 12:29:44', NULL),
(15, 'Besan na Ladu', 'Traditional homemade besan laddoo', 'cloud', 120.00, 'images/besan-na-ladu.jpg', 1, '2026-10-06 12:29:44', NULL),
(16, 'Homemade Achar', 'Homemade traditional mango pickle', 'cloud', 90.00, 'images/homemade-achar.jpg', 1, '2026-10-06 12:29:44', NULL),
(17, 'Khakhra', 'Crispy Gujarati homemade khakhra', 'cloud', 60.00, 'images/khakhra.jpg', 1, '2026-10-06 12:29:44', NULL),
(18, 'Methi Muthiya', 'Traditional Gujarati methi muthiya', 'cloud', 80.00, 'images/methi-muthiya.jpg', 1, '2026-10-06 12:29:44', NULL),
(19, 'Fafda', 'Traditional Gujarati fafda', 'cloud', 70.00, 'images/fafda.jpg', 1, '2026-10-06 12:29:44', NULL),
(20, 'Sprouts Salad', 'Fresh sprouts with cucumber and lemon', 'healthy', 99.00, 'images/sprouts-salad.jpg', 1, '2026-10-06 12:29:44', NULL),
(21, 'Grilled Paneer Bowl', 'Grilled paneer with fresh vegetables', 'healthy', 189.00, 'images/grilled-paneer-bowl.jpg', 1, '2026-10-06 12:29:44', NULL),
(22, 'Oats Vegetable Bowl', 'Oats cooked with nutritious vegetables', 'healthy', 119.00, 'images/oats-vegetable-bowl.jpg', 1, '2026-10-06 12:29:44', NULL),
(23, 'Fruit Salad', 'Seasonal fresh fruit mix', 'healthy', 109.00, 'images/fruit-salad.jpg', 1, '2026-10-06 12:29:44', NULL),
(24, 'Grilled Veg Sandwich', 'Grilled sandwich with fresh vegetables', 'healthy', 129.00, 'images/grilled-veg-sandwich.jpg', 1, '2026-10-06 12:29:44', NULL),
(25, 'Margherita Pizza', 'Classic pizza with cheese and tomato', 'fastfood', 179.00, 'images/margherita-pizza.jpg', 1, '2026-10-06 12:29:44', NULL),
(26, 'Farmhouse Pizza', 'Pizza topped with vegetables and cheese', 'fastfood', 249.00, 'images/farmhouse-pizza.jpg', 1, '2026-10-06 12:29:44', NULL),
(27, 'Veg Cheese Sandwich', 'Toasted sandwich with vegetables and cheese', 'fastfood', 119.00, 'images/veg-cheese-sandwich.jpg', 1, '2026-10-06 12:29:44', NULL),
(28, 'French Fries', 'Crispy golden potato fries', 'fastfood', 89.00, 'images/french-fries.jpg', 1, '2026-10-06 12:29:44', NULL),
(29, 'Veg Momos', 'Steamed vegetable dumplings', 'fastfood', 99.00, 'images/veg-momos.jpg', 1, '2026-10-06 12:29:44', NULL),
(30, 'Veg Hakka Noodles', 'Stir-fried noodles with vegetables', 'fastfood', 149.00, 'images/veg-hakka-noodles.jpg', 1, '2026-10-06 12:29:44', NULL),
(31, 'Sabudana Vada', 'Crispy sabudana and potato patties', 'fasting', 99.00, 'images/sabudana-vada.jpg', 1, '2026-10-06 12:29:44', NULL),
(32, 'Farali Pattice', 'Potato patties with a filling', 'fasting', 109.00, 'images/farali-pattice.jpg', 1, '2026-10-06 12:29:44', NULL),
(33, 'Moraiyo Khichdi', 'Light barnyard millet khichdi', 'fasting', 119.00, 'images/moraiyo-khichdi.jpg', 1, '2026-10-06 12:29:44', NULL),
(34, 'Farali Dosa', 'Fasting-friendly dosa', 'fasting', 129.00, 'images/farali-dosa.jpg', 1, '2026-10-06 12:29:44', NULL),
(35, 'Moong Dal Chilla', 'Moong dal pancakes with vegetables', 'diabetic', 109.00, 'images/moong-dal-chilla.jpg', 1, '2026-10-06 12:29:44', NULL),
(36, 'Millet Vegetable Bowl', 'Millet with mixed vegetables', 'diabetic', 149.00, 'images/millet-vegetable-bowl.jpg', 1, '2026-10-06 12:29:44', NULL),
(37, 'Besan Chilla', 'Savory gram flour pancakes', 'diabetic', 99.00, 'images/besan-chilla.jpg', 1, '2026-10-06 12:29:44', NULL),
(39, 'Thepla Achar Combo', 'Homemade thepla served with pickle', 'cloud', 80.00, 'images/thepla-achar-combo.jpg', 1, '2026-10-06 13:34:59', NULL),
(40, 'Chorafali', 'Traditional Gujarati crispy snack', 'cloud', 70.00, 'images/chorafali.jpg', 1, '2026-10-06 13:34:59', NULL),
(47, 'Mango Juice', 'Fresh mango juice', 'drinks', 60.00, 'images/mango_juice.jpg', 1, '2026-10-15 14:54:46', NULL),
(48, 'Orange Juice', 'Fresh orange juice', 'drinks', 60.00, 'images/orange_juice.jpg', 1, '2026-10-15 14:54:46', NULL),
(49, 'Cold Coffee', 'Chilled creamy cold coffee', 'drinks', 80.00, 'images/cold_coffee.jpg', 1, '2026-10-15 14:54:46', NULL),
(50, 'Chocolate Milkshake', 'Creamy chocolate milkshake', 'drinks', 90.00, 'images/chocolate_milkshake.jpg', 1, '2026-10-15 14:54:46', NULL),
(51, 'Oreo Milkshake', 'Oreo cookies milkshake', 'drinks', 100.00, 'images/oreo_milkshake.jpg', 1, '2026-10-15 14:54:46', NULL),
(52, 'Sweet Lassi', 'Traditional sweet lassi', 'drinks', 50.00, 'images/sweet_lassi.jpg', 1, '2026-10-15 14:54:46', NULL),
(53, 'Mango Lassi', 'Refreshing mango lassi', 'drinks', 60.00, 'images/mango_lassi.jpg', 1, '2026-10-15 14:54:46', NULL),
(54, 'Fresh Lime Soda', 'Refreshing lime soda', 'drinks', 40.00, 'images/fresh_lime_soda.jpg', 1, '2026-10-15 14:54:46', NULL),
(55, 'Watermelon Juice', 'Fresh watermelon juice', 'drinks', 50.00, 'images/watermelon_juice.jpg', 1, '2026-10-15 14:54:46', NULL),
(56, 'Masala Chai', 'Indian masala tea', 'drinks', 20.00, 'images/masala_chai.jpg', 1, '2026-10-15 14:54:46', NULL),
(58, 'paavbhaji', 'Delicious', 'simple', 150.00, 'https://upload.wikimedia.org/wikipedia/commons/4/4a/Bambayya_Pav_bhaji.jpg?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=thumbnail_unscaled&_=20210323100404', 1, '2026-10-15 15:19:29', 3),
(60, 'pizza', '......', 'fastfood', 100.00, '', 0, '2026-11-02 05:11:03', 4);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `address` text NOT NULL,
  `payment_method` varchar(30) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(30) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `phone`, `address`, `payment_method`, `total_amount`, `status`, `created_at`) VALUES
(1, NULL, 'mansuri afifa', '9723169209', 'A 13 shama society juhapura ahemdabd', 'COD', 149.00, 'Pending', '2026-10-06 12:25:05'),
(2, NULL, 'Afifa Mansuri', '9723169209', 'juhapura', 'COD', 129.00, 'Pending', '2026-10-06 12:50:42'),
(3, NULL, 'Afifa Mansuri', '9876543287', 'baavla', 'COD', 278.00, 'Out for Delivery', '2026-10-06 15:20:24'),
(4, NULL, 'hetal', '1234567890', 'ahemdabad', 'COD', 377.00, 'Preparing', '2026-10-13 11:04:47'),
(5, NULL, 'Monanza', '1234567890', 'classic homes', 'UPI', 130.00, 'Pending', '2026-10-15 15:31:11'),
(6, NULL, 'hetal', '7654328765', 'sky flate', 'UPI', 159.00, 'Delivered', '2026-10-15 15:48:32'),
(7, NULL, 'Afifa Mansuri', '1234567345', 'Juhapura', 'UPI', 199.00, 'Pending', '2026-10-15 17:08:47'),
(8, NULL, 'monanza', '9876543287', 'homes', 'UPI', 80.00, 'Pending', '2026-10-16 05:05:10'),
(9, NULL, 'monu', '9876543287', 'classic', 'UPI', 159.00, 'Pending', '2026-10-17 04:21:35'),
(10, NULL, 'hetal', '9723169209', 'bavla', 'UPI', 50.00, 'Confirmed', '2026-10-17 05:58:53'),
(11, NULL, 'maheriya', '7654328765', 'aloksky', 'Card Demo', 139.00, 'Pending', '2026-10-20 13:31:38'),
(12, 4, 'hetu', '1234567345', 'homes', 'COD', 120.00, 'Out for Delivery', '2026-10-20 13:54:49'),
(13, 4, 'hetu', '1234567345', 'homes', 'UPI', 129.00, 'Pending', '2026-10-20 14:10:03'),
(14, 5, 'monanza', '1234567890', 'home', 'Card Demo', 220.00, 'Delivered', '2026-10-21 04:12:22'),
(15, 5, 'monanza', '1234567890', 'homes', 'COD', 229.00, 'Preparing', '2026-10-21 04:56:07'),
(16, 6, 'Afifa Mansuri', '9723169209', 'juhapura', 'COD', 239.00, 'Cancelled', '2026-11-02 14:21:12'),
(17, 6, 'hetal', '9601556507', 'baavla', 'COD', 279.00, 'Pending', '2026-11-02 14:23:44'),
(18, 6, 'Afifa Mansuri', '9723169209', 'home', 'COD', 50.00, 'Pending', '2026-11-02 14:27:12'),
(19, 6, 'Afifa Mansuri', '9723169209', 'juhapura', 'Card Demo', 129.00, 'Preparing', '2026-11-14 09:11:59'),
(20, 6, 'Afifa Mansuri', '9723169209', 'juhapura', 'COD', 50.00, 'Pending', '2026-12-09 13:52:24');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `food_name` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `food_id`, `food_name`, `price`, `quantity`, `subtotal`) VALUES
(1, 1, 4, 'Classic Veggie Burger', 119.00, 1, 119.00),
(2, 2, 29, 'Veg Momos', 99.00, 1, 99.00),
(3, 3, 36, 'Millet Vegetable Bowl', 149.00, 1, 149.00),
(4, 3, 37, 'Besan Chilla', 99.00, 1, 99.00),
(5, 4, 37, 'Besan Chilla', 99.00, 1, 99.00),
(6, 4, 27, 'Veg Cheese Sandwich', 119.00, 1, 119.00),
(7, 4, 34, 'Farali Dosa', 129.00, 1, 129.00),
(8, 5, 51, 'Oreo Milkshake', 100.00, 1, 100.00),
(9, 6, 10, 'Rajma Rice', 129.00, 1, 129.00),
(10, 7, 13, 'Paneer Roti Meal', 169.00, 1, 169.00),
(11, 8, 55, 'Watermelon Juice', 50.00, 1, 50.00),
(12, 9, 34, 'Farali Dosa', 129.00, 1, 129.00),
(13, 10, 56, 'Masala Chai', 20.00, 1, 20.00),
(14, 11, 23, 'Fruit Salad', 109.00, 1, 109.00),
(15, 12, 50, 'Chocolate Milkshake', 90.00, 1, 90.00),
(16, 13, 29, 'Veg Momos', 99.00, 1, 99.00),
(17, 14, 58, 'paavbhaji', 150.00, 1, 150.00),
(18, 14, 56, 'Masala Chai', 20.00, 2, 40.00),
(19, 15, 4, 'Classic Veggie Burger', 119.00, 1, 119.00),
(20, 15, 39, 'Thepla Achar Combo', 80.00, 1, 80.00),
(21, 16, 30, 'Veg Hakka Noodles', 149.00, 1, 149.00),
(22, 16, 53, 'Mango Lassi', 60.00, 1, 60.00),
(23, 17, 26, 'Farmhouse Pizza', 249.00, 1, 249.00),
(24, 18, 56, 'Masala Chai', 20.00, 1, 20.00),
(25, 19, 37, 'Besan Chilla', 99.00, 1, 99.00),
(26, 20, 56, 'Masala Chai', 20.00, 1, 20.00);

-- --------------------------------------------------------

--
-- Table structure for table `sellers`
--

CREATE TABLE `sellers` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `kitchen_name` varchar(150) NOT NULL,
  `address` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sellers`
--

INSERT INTO `sellers` (`id`, `name`, `email`, `password`, `phone`, `kitchen_name`, `address`, `status`, `created_at`) VALUES
(1, 'Afifa mansuri', 'afifamansuri123@gmail.com', '$2y$10$E6DwFiUzySdigQPFu9niZ.mTApV7pPQpBStDz3zWtK0C1qgSsOSwq', '7654328765', 'Afifa\'s Kitchen', 'Ahemdabd', 'approved', '2026-10-13 14:14:23'),
(2, 'Monanza', 'monanza@gmail.com', '$2y$10$quEtgyg8fadOax7iRsBjC.sJkavkBJYZuogScilaSJs9mIUljSnuu', '1234567890', 'Monanza\'s Kitchen', 'homes', 'approved', '2026-10-14 04:50:30'),
(3, 'hetal', 'hetal15@gmail.com', '$2y$10$RMgYIIdgZasVqwfewCCnauhMlxC1zBXokkHfr.mAwWmQjb8jCZhp2', '543218765', 'hetal cafe', 'baavla', 'approved', '2026-10-15 15:12:08'),
(4, 'sana', 'sana25@gmail.com', '$2y$10$N0vSzmnd2.osd4JRPEo2wOQUKoCbv8HxJpHAK1pp1DPd1X4IoEpfe', '1234567345', 'SM', 'ahmedabad', 'approved', '2026-10-15 15:28:52'),
(5, 'monu', 'monu@gmail.com', '$2y$10$UlrZUctJqEYO0P5nneS1h.NNe.pp5FyjMigCV/VFLjkyVjC3vvUAa', '1234567890', 'MM', '............', 'rejected', '2026-10-17 04:22:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','seller','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Monanza sandhi', 'sandhimonanza12@gmail.com', '$2y$10$qE2hckn2AtuueS9nXEX0Eu0AIoTPJrqJJL8WH70Z4GGcIb4SEEQN2', 'customer', '2026-10-06 15:14:00'),
(2, 'Afifa Mansuri', 'afifamansuri15@gmail.com', '$2y$10$Abte2dGx8xpYTd3b7eiPrOg/MBuUXFMgrzRiqqrz5BfkW0hBNGQ9u', 'customer', '2026-10-13 10:47:39'),
(3, 'Afifa Mansuri', 'afifamansuri011@gmail.com', '$2y$10$tnucVCqJ9.XeZemPN4ssmuWyC1tNJNMCVI1mJ3HTF0AU3yeYzylbK', 'customer', '2026-10-15 14:27:48'),
(4, 'hetal', 'hetal15@gmail.com', '$2y$10$lRz.eR.fRhkZfAabKD0aoOXhBpp9YBR0YQqD4iXvvIMZv4ss78S2e', 'customer', '2026-10-15 14:29:24'),
(5, 'Monanza', 'monanza@gmail.com', '$2y$10$XBC79uOSDpHNPV9TR9Yh.eQ0Th2b/PvjM5V8fdNvyDLXhAc19BSAi', 'customer', '2026-10-21 04:08:44'),
(6, 'Afifa Mansuri', 'afifa15@gmail.com', '$2y$10$dHtxLQfxsrL69toWmVnGz.Sd6vc5/T10TkdWVSTj7.NUmn2JELX4G', 'customer', '2026-10-27 07:40:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `foods`
--
ALTER TABLE `foods`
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
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `sellers`
--
ALTER TABLE `sellers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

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
-- AUTO_INCREMENT for table `foods`
--
ALTER TABLE `foods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `sellers`
--
ALTER TABLE `sellers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
