-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 06, 2025 at 06:21 AM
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
-- Database: `pharmacy_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `delivery_address` text COLLATE utf8mb4_general_ci NOT NULL,
  `delivery_time` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `note` text COLLATE utf8mb4_general_ci,
  `status` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Pending',
  `uploaded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `user_id`, `delivery_address`, `delivery_time`, `note`, `status`, `uploaded_at`) VALUES
(1, 6, 'resgr', '12:00 - 14:00', 'gerrreg', 'Pending', '2025-08-06 05:41:57'),
(2, 6, 'resgr', '12:00 - 14:00', 'gerrreg', 'Quotation Sent', '2025-08-06 05:52:10');

-- --------------------------------------------------------

--
-- Table structure for table `prescription_images`
--

CREATE TABLE `prescription_images` (
  `id` int NOT NULL,
  `prescription_id` int NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescription_images`
--

INSERT INTO `prescription_images` (`id`, `prescription_id`, `image_path`) VALUES
(1, 1, 'uploads/6892eb250e18a-Screenshot 2025-07-22 120950.png'),
(2, 2, 'uploads/6892ed8a10002-Screenshot 2025-07-22 120950.png');

-- --------------------------------------------------------

--
-- Table structure for table `quotations`
--

CREATE TABLE `quotations` (
  `id` int NOT NULL,
  `prescription_id` int NOT NULL,
  `pharmacy_id` int NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Pending',
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quotations`
--

INSERT INTO `quotations` (`id`, `prescription_id`, `pharmacy_id`, `total_amount`, `status`, `updated_at`, `created_at`) VALUES
(1, 2, 7, 0.00, 'Pending', NULL, '2025-08-06 05:58:46'),
(2, 2, 7, 1400.00, 'Pending', NULL, '2025-08-06 05:59:10'),
(3, 2, 7, 1400.00, 'Pending', NULL, '2025-08-06 06:00:59');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_items`
--

CREATE TABLE `quotation_items` (
  `id` int NOT NULL,
  `quotation_id` int NOT NULL,
  `drug_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `quantity` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quotation_items`
--

INSERT INTO `quotation_items` (`id`, `quotation_id`, `drug_name`, `quantity`, `amount`) VALUES
(1, 2, 'csafc', '12', 1400.00),
(2, 3, 'csafc', '12', 1400.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_no` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dob` date NOT NULL,
  `user_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `address`, `contact_no`, `dob`, `user_type`, `registered_at`) VALUES
(1, 'ddfsd', 'dfdf@gmail.com', '$2y$10$TmZQBkqDe334uBh/l8PZ2.1J4akt8rh9gZTdgV5ZVwNnKV6Jbw7wG', 'faf', '12312312', '2025-08-08', 'user', '2025-08-05 21:07:20'),
(2, 'hrthtr', 'gdfg@gmail.com', '$2y$10$V0fmg0BoBQG6Ke8E.cFq/uV0Co6IQHprlkOoAiBxXwdlOP/chdiRC', 'refgrefg', '3213', '2025-08-14', 'user', '2025-08-05 21:07:42'),
(3, 'sfsdf', 'fdfsd@gamil.com', '$2y$10$hfNmTYPW2Rrj/0JGrdw63eugKEfSZNAzwfnO.cZhiFg/Pn8b7G0De', 'fgvfdg', '21321', '2025-08-07', 'user', '2025-08-05 21:11:15'),
(4, 'fff', 'ds@gmail.com', '$2y$10$8wf567SRVw6BXmgokJgZNu/Il2FAzuWcX9MOFNyti61jTkXBT.9lm', 'sdfsdf', '2321', '2025-08-16', 'user', '2025-08-05 21:14:04'),
(5, 'fff', 'ds@gmail.com', '$2y$10$gpxV5efIjRAnaiI6wX.Ec.Vm83YEq8N9BCDrZEgX.7pjgQRZ/MM2.', 'sdfsdf', '2321', '2025-08-16', 'user', '2025-08-05 21:19:59'),
(6, 'gfgewf', 'test@test.com', '$2y$10$XbGI8T03uzdzM3cOyeQzqudzg8ivI48uqw65ri.0XSqX1qnhkYywm', 'sdfdf', '13123', '2025-08-08', 'user', '2025-08-05 21:20:20'),
(7, 'Pharmacy Staff', 'pharmacy@test.com', '$2y$10$Y/lblpI0BcrP7MLJ.DN49e9lpJDzvmO/cSrLCFvRtpTcVzQbbEtI6', '123 Pharmacy Lane', '0112345678', '2000-01-01', 'pharmacy', '2025-08-06 05:51:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `prescription_images`
--
ALTER TABLE `prescription_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prescription_id` (`prescription_id`);

--
-- Indexes for table `quotations`
--
ALTER TABLE `quotations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prescription_id` (`prescription_id`),
  ADD KEY `pharmacy_id` (`pharmacy_id`);

--
-- Indexes for table `quotation_items`
--
ALTER TABLE `quotation_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quotation_id` (`quotation_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `prescription_images`
--
ALTER TABLE `prescription_images`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `quotations`
--
ALTER TABLE `quotations`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `quotation_items`
--
ALTER TABLE `quotation_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `prescription_images`
--
ALTER TABLE `prescription_images`
  ADD CONSTRAINT `prescription_images_ibfk_1` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`);

--
-- Constraints for table `quotations`
--
ALTER TABLE `quotations`
  ADD CONSTRAINT `quotations_ibfk_1` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`),
  ADD CONSTRAINT `quotations_ibfk_2` FOREIGN KEY (`pharmacy_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `quotation_items`
--
ALTER TABLE `quotation_items`
  ADD CONSTRAINT `quotation_items_ibfk_1` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
