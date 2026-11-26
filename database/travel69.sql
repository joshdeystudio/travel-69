-- =======================================================
-- PROJECT: TRAVEL 69 – ONLINE BUS TICKET RESERVATION SYSTEM
-- DATABASE SCHEMA & SAMPLE DATA (MySQL / MariaDB)
-- =======================================================

CREATE DATABASE IF NOT EXISTS `travel69` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `travel69`;

-- Drop existing tables in reverse dependency order
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `booking_seats`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `trips`;
DROP TABLE IF EXISTS `buses`;
DROP TABLE IF EXISTS `routes`;
DROP TABLE IF EXISTS `operators`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `settings`;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- 1. Table structure for table `users`
-- --------------------------------------------------------
CREATE TABLE `users` (
  `user_id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 2. Table structure for table `operators`
-- --------------------------------------------------------
CREATE TABLE `operators` (
  `operator_id` INT AUTO_INCREMENT PRIMARY KEY,
  `operator_name` VARCHAR(100) NOT NULL,
  `contact_number` VARCHAR(30) NOT NULL,
  `email` VARCHAR(100) DEFAULT 'support@travel69.com',
  `address` VARCHAR(255) DEFAULT 'Motijheel Commercial Area, Dhaka - 1000, Bangladesh',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 3. Table structure for table `routes`
-- --------------------------------------------------------
CREATE TABLE `routes` (
  `route_id` INT AUTO_INCREMENT PRIMARY KEY,
  `from_city` VARCHAR(50) NOT NULL,
  `to_city` VARCHAR(50) NOT NULL,
  `distance` VARCHAR(30) NOT NULL,
  `estimated_duration` VARCHAR(30) NOT NULL,
  `via_route` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_from_to` (`from_city`, `to_city`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 4. Table structure for table `buses`
-- --------------------------------------------------------
CREATE TABLE `buses` (
  `bus_id` INT AUTO_INCREMENT PRIMARY KEY,
  `operator_id` INT NOT NULL,
  `bus_name` VARCHAR(100) NOT NULL,
  `bus_type` VARCHAR(50) NOT NULL,
  `coach_type` ENUM('AC', 'Non AC') NOT NULL DEFAULT 'AC',
  `deck_type` VARCHAR(30) NOT NULL DEFAULT 'Single Deck',
  `seat_class` VARCHAR(30) NOT NULL DEFAULT 'Economy Class',
  `total_seats` INT NOT NULL DEFAULT 40,
  `registration_number` VARCHAR(50) NOT NULL UNIQUE,
  `image` VARCHAR(255) DEFAULT 'assets/images/buses/premium-ac.jpg',
  `features` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`operator_id`) REFERENCES `operators`(`operator_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 5. Table structure for table `trips`
-- --------------------------------------------------------
CREATE TABLE `trips` (
  `trip_id` INT AUTO_INCREMENT PRIMARY KEY,
  `bus_id` INT NOT NULL,
  `route_id` INT NOT NULL,
  `journey_date` DATE NOT NULL,
  `departure_time` TIME NOT NULL,
  `arrival_time` TIME NOT NULL,
  `fare` DECIMAL(10, 2) NOT NULL,
  `status` ENUM('Scheduled', 'Ongoing', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Scheduled',
  `boarding_points` VARCHAR(255) DEFAULT 'Sayedabad, Arambagh, Gabtoli',
  `dropping_points` VARCHAR(255) DEFAULT 'Main Counter, City Center',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`bus_id`) REFERENCES `buses`(`bus_id`) ON DELETE CASCADE,
  FOREIGN KEY (`route_id`) REFERENCES `routes`(`route_id`) ON DELETE CASCADE,
  INDEX `idx_trip_search` (`route_id`, `journey_date`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 6. Table structure for table `bookings`
-- --------------------------------------------------------
CREATE TABLE `bookings` (
  `booking_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `trip_id` INT NOT NULL,
  `pnr` VARCHAR(20) NOT NULL UNIQUE,
  `passenger_name` VARCHAR(100) NOT NULL,
  `passenger_phone` VARCHAR(20) NOT NULL,
  `passenger_email` VARCHAR(100) NOT NULL,
  `boarding_point` VARCHAR(100) NOT NULL,
  `seats_booked` VARCHAR(100) NOT NULL,
  `total_amount` DECIMAL(10, 2) NOT NULL,
  `payment_method` VARCHAR(50) NOT NULL DEFAULT 'Pay at Counter',
  `booking_status` ENUM('Confirmed', 'Cancelled') NOT NULL DEFAULT 'Confirmed',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`trip_id`) REFERENCES `trips`(`trip_id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE SET NULL,
  INDEX `idx_pnr` (`pnr`),
  INDEX `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 7. Table structure for table `booking_seats`
-- --------------------------------------------------------
CREATE TABLE `booking_seats` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_id` INT NOT NULL,
  `trip_id` INT NOT NULL,
  `seat_number` VARCHAR(10) NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`booking_id`) ON DELETE CASCADE,
  FOREIGN KEY (`trip_id`) REFERENCES `trips`(`trip_id`) ON DELETE CASCADE,
  -- Unique constraint prevents duplicate active reservations for the same seat on the same trip
  UNIQUE KEY `unique_trip_seat` (`trip_id`, `seat_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 8. Table structure for table `settings` (System configuration)
-- --------------------------------------------------------
CREATE TABLE `settings` (
  `setting_id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(50) NOT NULL UNIQUE,
  `setting_value` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================================================
-- INSERT INITIAL & SAMPLE DEMONSTRATION DATA
-- Note: All fares are demonstration data for university CSE project.
-- =======================================================

-- Settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'TRAVEL 69'),
('helpline_phone', '+880 9612-696969'),
('support_email', 'support@travel69.com'),
('central_office', 'Level 4, Sena Kalyan Bhaban, Motijheel C/A, Dhaka - 1000'),
('cancellation_cutoff_hours', '4');

-- Operator (TRAVEL 69 is the sole operator)
INSERT INTO `operators` (`operator_id`, `operator_name`, `contact_number`, `email`, `address`) VALUES
(1, 'TRAVEL 69 Paribahan Ltd.', '+880 9612-696969', 'support@travel69.com', 'Motijheel Commercial Area, Dhaka - 1000, Bangladesh');

-- Default Users
-- admin@travel69.com / admin123
-- user@travel69.com / user123
-- rahim@gmail.com / user123
INSERT INTO `users` (`user_id`, `name`, `email`, `phone`, `password`, `role`) VALUES
(1, 'System Administrator', 'admin@travel69.com', '01711000000', '$2y$10$XqBG5E.QZ1IhLoR9epNzCuj0f252D15kn5uvWUFUDF7LSr4kCflR2', 'admin'),
(2, 'Demo Passenger', 'user@travel69.com', '01811000000', '$2y$10$32WDfwvt5pO1afsNdviMzeJP9TSBBcbihIM0IrfzvWdKY9YSM1pCW', 'user'),
(3, 'Rahim Uddin', 'rahim@gmail.com', '01911223344', '$2y$10$32WDfwvt5pO1afsNdviMzeJP9TSBBcbihIM0IrfzvWdKY9YSM1pCW', 'user');

-- Realistic Bangladesh Intercity Routes (Dhaka centric and cross-country)
INSERT INTO `routes` (`route_id`, `from_city`, `to_city`, `distance`, `estimated_duration`) VALUES
(1, 'Dhaka', 'Chattogram', '248 km', '5 hrs 30 mins'),
(2, 'Chattogram', 'Dhaka', '248 km', '5 hrs 30 mins'),
(3, 'Dhaka', 'Cox\'s Bazar', '398 km', '9 hrs 00 mins'),
(4, 'Cox\'s Bazar', 'Dhaka', '398 km', '9 hrs 00 mins'),
(5, 'Dhaka', 'Sylhet', '241 km', '6 hrs 00 mins'),
(6, 'Sylhet', 'Dhaka', '241 km', '6 hrs 00 mins'),
(7, 'Dhaka', 'Khulna', '225 km', '4 hrs 30 mins'),
(8, 'Khulna', 'Dhaka', '225 km', '4 hrs 30 mins'),
(9, 'Dhaka', 'Rajshahi', '256 km', '5 hrs 45 mins'),
(10, 'Rajshahi', 'Dhaka', '256 km', '5 hrs 45 mins'),
(11, 'Dhaka', 'Barishal', '180 km', '3 hrs 45 mins'),
(12, 'Barishal', 'Dhaka', '180 km', '3 hrs 45 mins'),
(13, 'Dhaka', 'Rangpur', '305 km', '7 hrs 30 mins'),
(14, 'Rangpur', 'Dhaka', '305 km', '7 hrs 30 mins'),
(15, 'Dhaka', 'Jessore', '205 km', '4 hrs 15 mins'),
(16, 'Jessore', 'Dhaka', '205 km', '4 hrs 15 mins'),
(17, 'Dhaka', 'Cumilla', '98 km', '2 hrs 15 mins'),
(18, 'Cumilla', 'Dhaka', '98 km', '2 hrs 15 mins'),
(19, 'Dhaka', 'Benapole', '245 km', '5 hrs 00 mins'),
(20, 'Benapole', 'Dhaka', '245 km', '5 hrs 00 mins'),
(21, 'Dhaka', 'Bogura', '220 km', '4 hrs 45 mins'),
(22, 'Bogura', 'Dhaka', '220 km', '4 hrs 45 mins'),
(23, 'Dhaka', 'Mymensingh', '122 km', '3 hrs 00 mins'),
(24, 'Mymensingh', 'Dhaka', '122 km', '3 hrs 00 mins'),
(25, 'Dhaka', 'Satkhira', '280 km', '5 hrs 30 mins'),
(26, 'Satkhira', 'Dhaka', '280 km', '5 hrs 30 mins');

-- Buses for TRAVEL 69 (AC and Non-AC fleet)
INSERT INTO `buses` (`bus_id`, `operator_id`, `bus_name`, `bus_type`, `coach_type`, `deck_type`, `seat_class`, `total_seats`, `registration_number`, `image`, `features`) VALUES
(1, 1, 'TRAVEL 69 Premium AC', 'Premium AC', 'AC', 'Single Deck', 'Economy Class', 36, 'Dhaka Metro-BA-11-2069', 'assets/images/buses/premium-ac.jpg', 'Dual Zone AC, Reclining Soft Seats, High-Speed Wi-Fi, USB Fast Charging, Mineral Water, CCTV Security'),
(2, 1, 'TRAVEL 69 Business Class', 'Business Class', 'AC', 'Single Deck', 'Business Class', 30, 'Dhaka Metro-BA-11-3069', 'assets/images/buses/business-class.jpg', '2+1 Luxury Seating, Full Calf Support, Personal Entertainment Tablet, Snacks, Reading Lamp, Blankets'),
(3, 1, 'TRAVEL 69 Sleeper Coach', 'Sleeper Coach', 'AC', 'Double Deck', 'Business Class', 28, 'Dhaka Metro-BA-11-4069', 'assets/images/buses/sleeper-coach.jpg', 'Private Sleeping Berths, Clean Bedding & Pillows, Individual Curtains, Air Conditioned, Free Water'),
(4, 1, 'TRAVEL 69 Economy Express', 'Non-AC Economy', 'Non AC', 'Single Deck', 'Standard', 40, 'Dhaka Metro-BA-11-5069', 'assets/images/buses/economy.jpg', 'Comfortable Pushback Seats, Air Ventilation, Music System, Punctual Service, First Aid Kit'),
(5, 1, 'TRAVEL 69 Executive AC', 'Executive AC', 'AC', 'Single Deck', 'Business Class', 32, 'Dhaka Metro-BA-11-6069', 'assets/images/buses/premium-ac.jpg', 'Air Conditioned, Pushback Luxury Seats, Wi-Fi, Water Bottle, Blanket'),
(6, 1, 'TRAVEL 69 Deluxe Non-AC', 'Deluxe Non-AC', 'Non AC', 'Single Deck', 'Standard', 40, 'Dhaka Metro-BA-11-7069', 'assets/images/buses/economy.jpg', 'Comfortable 2+2 Pushback Seats, Large Luggage Space, Music System, First Aid'),
(7, 1, 'TRAVEL 69 Classic Non-AC', 'Classic Non-AC', 'Non AC', 'Single Deck', 'Standard', 44, 'Dhaka Metro-BA-11-8069', 'assets/images/buses/economy.jpg', 'Well-Ventilated Cabin, Clean Seats, Punctual Highway Service, Safe Driving');

-- Sample Trips dynamically scheduled for TODAY, TOMORROW, and UPCOMING DAYS
-- This ensures trips always appear in the search results regardless of when tested!
INSERT INTO `trips` (`bus_id`, `route_id`, `journey_date`, `departure_time`, `arrival_time`, `fare`, `status`, `boarding_points`, `dropping_points`) VALUES
-- Today Trips
(1, 1, CURDATE(), '07:30:00', '13:00:00', 1200.00, 'Scheduled', 'Sayedabad, Arambagh, Kamalapur', 'AK Khan, Dampara, GEC Circle'),
(2, 1, CURDATE(), '14:00:00', '19:30:00', 1600.00, 'Scheduled', 'Sayedabad, Arambagh', 'Dampara, Agrabad'),
(3, 3, CURDATE(), '22:00:00', '07:00:00', 2200.00, 'Scheduled', 'Sayedabad, Abdullahpur, Gabtoli', 'Kolatoli Beach Point, Dolphin Mor'),
(1, 5, CURDATE(), '08:00:00', '14:00:00', 1100.00, 'Scheduled', 'Sayedabad, Gabtoli', 'Kadamtoli Bus Stand, Subidbazar'),
(4, 7, CURDATE(), '09:00:00', '13:30:00', 850.00, 'Scheduled', 'Gabtoli, Sayedabad (Padma Bridge)', 'Royal Mor, Sonadanga Bus Stand'),
(2, 9, CURDATE(), '10:30:00', '16:15:00', 1300.00, 'Scheduled', 'Gabtoli, Kalyanpur, Abdullahpur', 'Shirothoil, Railgate, Bindur Mor'),
(1, 11, CURDATE(), '11:00:00', '14:45:00', 950.00, 'Scheduled', 'Sayedabad (Padma Bridge Express)', 'Nathullabad Bus Terminal'),

-- Tomorrow Trips (Day +1)
(1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '07:30:00', '13:00:00', 1200.00, 'Scheduled', 'Sayedabad, Arambagh, Kamalapur', 'AK Khan, Dampara, GEC Circle'),
(2, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '14:30:00', '20:00:00', 1600.00, 'Scheduled', 'Sayedabad, Arambagh', 'Dampara, Agrabad'),
(3, 3, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '21:30:00', '06:30:00', 2200.00, 'Scheduled', 'Sayedabad, Abdullahpur, Gabtoli', 'Kolatoli Beach Point, Dolphin Mor'),
(1, 3, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '23:00:00', '08:00:00', 1500.00, 'Scheduled', 'Sayedabad, Arambagh', 'Kolatoli Point, Bus Stand'),
(1, 5, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '08:30:00', '14:30:00', 1100.00, 'Scheduled', 'Sayedabad, Gabtoli', 'Kadamtoli Bus Stand, Subidbazar'),
(2, 7, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', '14:30:00', 1400.00, 'Scheduled', 'Gabtoli, Sayedabad', 'Royal Mor, Sonadanga'),
(4, 9, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '11:00:00', '16:45:00', 900.00, 'Scheduled', 'Gabtoli, Kalyanpur', 'Shirothoil, Railgate'),
(1, 13, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '21:00:00', '04:30:00', 1300.00, 'Scheduled', 'Gabtoli, Abdullahpur', 'Modern Mor, Kamarpara'),
(1, 21, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '08:00:00', '12:45:00', 850.00, 'Scheduled', 'Gabtoli, Mohakhali', 'Thonthonia Bus Stand'),

-- Day +2 Trips
(1, 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '08:00:00', '13:30:00', 1200.00, 'Scheduled', 'Sayedabad, Arambagh', 'Dampara, GEC'),
(3, 3, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '22:00:00', '07:00:00', 2200.00, 'Scheduled', 'Sayedabad, Gabtoli', 'Kolatoli Beach Point'),
(2, 5, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '15:00:00', '21:00:00', 1500.00, 'Scheduled', 'Sayedabad, Arambagh', 'Kadamtoli Terminal'),
(1, 7, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '14:00:00', '18:30:00', 1200.00, 'Scheduled', 'Gabtoli, Sayedabad', 'Sonadanga Bus Terminal'),
(1, 15, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '09:00:00', '13:15:00', 1050.00, 'Scheduled', 'Gabtoli, Sayedabad', 'Monihar Bus Stand'),
(2, 19, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '22:30:00', '03:30:00', 1400.00, 'Scheduled', 'Gabtoli, Sayedabad', 'Benapole Border Counter'),

-- Day +3 Trips
(1, 1, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '07:30:00', '13:00:00', 1200.00, 'Scheduled', 'Sayedabad, Arambagh', 'Dampara'),
(2, 3, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '21:30:00', '06:30:00', 1700.00, 'Scheduled', 'Sayedabad, Gabtoli', 'Kolatoli Beach Point'),
(4, 11, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '10:00:00', '13:45:00', 750.00, 'Scheduled', 'Sayedabad', 'Nathullabad Terminal'),
(1, 23, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '09:30:00', '12:30:00', 500.00, 'Scheduled', 'Mohakhali, Abdullahpur', 'Maskanda Bus Stand'),

-- --------------------------------------------------------
-- PROJECT SHOWCASE DAY TRIPS (2026-11-28)
-- --------------------------------------------------------
-- Dhaka <-> Jessore
(1, 15, '2026-11-28', '07:30:00', '11:45:00', 1050.00, 'Scheduled', 'Gabtoli, Sayedabad, Arambagh', 'MONIHER, NEW MARKET, BUS STAND'),
(2, 15, '2026-11-28', '14:00:00', '18:15:00', 1350.00, 'Scheduled', 'Sayedabad, Arambagh', 'MONIHER, NEW MARKET'),
(4, 15, '2026-11-28', '18:30:00', '22:45:00', 750.00, 'Scheduled', 'Gabtoli, Kalyanpur', 'MONIHER BUS STAND'),
(3, 15, '2026-11-28', '22:30:00', '03:00:00', 1600.00, 'Scheduled', 'Sayedabad, Gabtoli', 'MONIHER, GARIKHANA'),
(1, 16, '2026-11-28', '08:00:00', '12:15:00', 1050.00, 'Scheduled', 'MONIHER, NEW MARKET', 'Gabtoli, Sayedabad'),
(2, 16, '2026-11-28', '15:30:00', '19:45:00', 1350.00, 'Scheduled', 'MONIHER, GARIKHANA', 'Sayedabad, Arambagh'),

-- Dhaka <-> Chattogram
(1, 1, '2026-11-28', '07:30:00', '13:00:00', 1200.00, 'Scheduled', 'Sayedabad, Arambagh', 'DAM PARA, AK KHAN, GEC'),
(2, 1, '2026-11-28', '14:00:00', '19:30:00', 1600.00, 'Scheduled', 'Sayedabad, Arambagh', 'DAM PARA, AGRABAD'),
(3, 1, '2026-11-28', '21:30:00', '03:00:00', 1800.00, 'Scheduled', 'Sayedabad, Kamalapur', 'DAM PARA, GEC CIRCLE'),
(4, 1, '2026-11-28', '22:45:00', '04:15:00', 800.00, 'Scheduled', 'Sayedabad', 'AK KHAN, DAM PARA'),
(1, 2, '2026-11-28', '08:30:00', '14:00:00', 1200.00, 'Scheduled', 'DAM PARA, GEC', 'Sayedabad, Arambagh'),
(2, 2, '2026-11-28', '15:00:00', '20:30:00', 1600.00, 'Scheduled', 'AK KHAN, DAM PARA', 'Sayedabad, Kamalapur'),

-- Dhaka <-> Cox\'s Bazar
(1, 3, '2026-11-28', '08:00:00', '17:00:00', 1500.00, 'Scheduled', 'Sayedabad, Arambagh', 'KOLATOLI POINT, DOLPHIN MOR'),
(3, 3, '2026-11-28', '21:30:00', '06:30:00', 2200.00, 'Scheduled', 'Sayedabad, Abdullahpur, Gabtoli', 'KOLATOLI BEACH, DOLPHIN MOR'),
(2, 3, '2026-11-28', '22:45:00', '07:45:00', 1800.00, 'Scheduled', 'Sayedabad, Kamalapur', 'KOLATOLI POINT'),
(3, 4, '2026-11-28', '21:00:00', '06:00:00', 2200.00, 'Scheduled', 'KOLATOLI BEACH, DOLPHIN MOR', 'Sayedabad, Abdullahpur'),

-- Dhaka <-> Khulna
(1, 7, '2026-11-28', '09:00:00', '13:30:00', 1100.00, 'Scheduled', 'Gabtoli, Sayedabad', 'ROYAL MOR, SONADANGA'),
(2, 7, '2026-11-28', '15:00:00', '19:30:00', 1450.00, 'Scheduled', 'Gabtoli, Sayedabad', 'ROYAL MOR, SONADANGA'),
(4, 7, '2026-11-28', '22:00:00', '02:30:00', 750.00, 'Scheduled', 'Gabtoli, Kalyanpur', 'SONADANGA TERMINAL'),

-- Dhaka <-> Satkhira
(1, 25, '2026-11-28', '08:30:00', '14:00:00', 1150.00, 'Scheduled', 'Gabtoli, Sayedabad', 'CENTRAL TERMINAL, KHALISHPUR'),
(4, 25, '2026-11-28', '22:30:00', '04:00:00', 800.00, 'Scheduled', 'Gabtoli, Sayedabad', 'CENTRAL TERMINAL'),

-- Dhaka <-> Benapole
(1, 19, '2026-11-28', '09:30:00', '14:30:00', 1100.00, 'Scheduled', 'Gabtoli, Sayedabad', 'BENAPOLE BORDER, CHECKPOST'),
(2, 19, '2026-11-28', '22:30:00', '03:30:00', 1450.00, 'Scheduled', 'Gabtoli, Sayedabad', 'BENAPOLE BORDER'),

-- Dhaka <-> Barishal
(1, 11, '2026-11-28', '10:00:00', '13:45:00', 950.00, 'Scheduled', 'Sayedabad', 'NATHULLABAD TERMINAL'),
(2, 11, '2026-11-28', '16:00:00', '19:45:00', 1300.00, 'Scheduled', 'Sayedabad', 'NATHULLABAD TERMINAL'),

-- Dhaka <-> Sylhet
(1, 5, '2026-11-28', '08:30:00', '14:30:00', 1100.00, 'Scheduled', 'Sayedabad, Gabtoli', 'KADAMTOLI BUS STAND, SUBIDBAZAR'),
(2, 5, '2026-11-28', '15:30:00', '21:30:00', 1500.00, 'Scheduled', 'Sayedabad, Arambagh', 'KADAMTOLI TERMINAL'),

-- Dhaka <-> Rajshahi
(2, 9, '2026-11-28', '10:30:00', '16:15:00', 1300.00, 'Scheduled', 'Gabtoli, Kalyanpur', 'SHIROTHOIL, RAILGATE'),
(4, 9, '2026-11-28', '22:00:00', '03:45:00', 850.00, 'Scheduled', 'Gabtoli, Kalyanpur', 'SHIROTHOIL, RAILGATE');

-- Sample Initial Bookings & Seats (Demonstrates occupied seats on Trip 1 and Trip 3)
INSERT INTO `bookings` (`booking_id`, `user_id`, `trip_id`, `pnr`, `passenger_name`, `passenger_phone`, `passenger_email`, `boarding_point`, `seats_booked`, `total_amount`, `payment_method`, `booking_status`) VALUES
(1, 2, 1, 'T69-DEMO-001', 'Demo Passenger', '01811000000', 'user@travel69.com', 'Sayedabad', 'A1, A2', 2400.00, 'Pay at Counter', 'Confirmed'),
(2, 3, 3, 'T69-DEMO-002', 'Rahim Uddin', '01911223344', 'rahim@gmail.com', 'Sayedabad', 'B1', 2200.00, 'Pay at Counter', 'Confirmed'),
(3, 2, 15, 'T69-SHOWCASE-28', 'Tanvir Ahmed (Demo)', '01711223344', 'tanvir@student.edu', 'Gabtoli', 'B1, B2', 2100.00, 'Pay at Counter', 'Confirmed');

-- Sample Occupied Seats
INSERT INTO `booking_seats` (`booking_id`, `trip_id`, `seat_number`, `price`) VALUES
(1, 1, 'A1', 1200.00),
(1, 1, 'A2', 1200.00),
(2, 3, 'B1', 2200.00),
(3, 15, 'B1', 1050.00),
(3, 15, 'B2', 1050.00);

-- --------------------------------------------------------
-- 9. Table structure for table `sessions` (Serverless PHP Sessions)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` VARCHAR(128) NOT NULL PRIMARY KEY,
  `data` MEDIUMTEXT NOT NULL,
  `last_access` INT UNSIGNED NOT NULL,
  INDEX `idx_sessions_last_access` (`last_access`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
