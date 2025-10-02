-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 02, 2025 at 01:40 PM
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
-- Database: `classified_ads`
--

-- --------------------------------------------------------

--
-- Table structure for table `advertisements`
--

CREATE TABLE `advertisements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `opening_hours` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `published_date` datetime DEFAULT current_timestamp(),
  `modified_date` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_published` tinyint(1) DEFAULT 1,
  `status` enum('draft','published','suspended') DEFAULT 'draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `advertisements`
--

INSERT INTO `advertisements` (`id`, `title`, `content`, `opening_hours`, `location`, `website_url`, `published_date`, `modified_date`, `is_published`, `status`) VALUES
(16, 'iPhone 14 Pro Max - Excellent Condition', 'Selling my iPhone 14 Pro Max in excellent condition. The phone is barely 6 months old and has been kept in a protective case with screen protector since day one. No scratches, dents, or any damage. Battery health is at 98%. Includes original box, charger, and documentation. Also throwing in a premium leather case worth $50. Perfect for someone looking for a high-end phone at a great price. Serious buyers only, please.', 'Monday-Sunday: 8:00 AM - 10:00 PM|Available for calls and WhatsApp', 'Kandy, Sri Lanka', '', '2025-10-02 15:39:09', '2025-10-02 15:51:10', 0, 'suspended'),
(17, 'Modern 2BR Apartment for Rent - Dehiwala', 'Beautiful 2-bedroom apartment available for rent in a prime location in Dehiwala. The apartment features modern fixtures, spacious bedrooms, a fully equipped kitchen, and a comfortable living area. Building amenities include 24/7 security, parking space, and elevator access. Located within walking distance to shops, restaurants, and public transportation. Perfect for small families or working professionals. Rent includes water and maintenance charges. Available for immediate occupation.', 'Thursday: 4:30 AM - 4:00 PM|Sunday: 10:00 AM - 5:00 PM', 'Dehiwala, Sri Lanka', 'https://properties-lk.com/listing/modern-2br-dehiwala', '2025-10-02 15:39:09', '2025-10-02 16:37:29', 1, 'published'),
(18, 'Honda Civic 2020 - Low Mileage', 'Selling my Honda Civic 2020 model due to relocation. The car is in pristine condition with only 25,000 km on the odometer. All maintenance has been done at authorized Honda service centers, and full service history is available. Features include automatic transmission, leather seats, sunroof, navigation system, and backup camera. No accidents, no issues. Perfect for someone looking for a reliable, fuel-efficient vehicle. Test drive welcome for serious buyers.', 'Monday-Friday: 6:00 PM - 9:00 PM|Saturday-Sunday: 9:00 AM - 8:00 PM|Call before visiting', 'Gampaha, Sri Lanka', '', '2025-10-02 15:39:09', '2025-10-02 15:39:09', 1, 'published'),
(19, 'Graphic Design & Branding Services', 'Professional graphic designer with 7+ years of experience offering comprehensive design services. Specializing in logo design, brand identity, business cards, brochures, social media graphics, and website mockups. I work closely with clients to understand their vision and create designs that truly represent their brand. Portfolio includes work for startups, established businesses, and non-profit organizations. All designs are original and come with full commercial rights. Quick turnaround times and unlimited revisions until you\'re 100% satisfied.', 'Monday-Friday: 8:00 AM - 8:00 PM|Saturday: 9:00 AM - 5:00 PM|Sunday: Closed|Emergency projects accepted', 'Nugegoda, Sri Lanka', 'https://designstudio-lk.com', '2025-10-02 15:39:09', '2025-10-02 15:39:09', 0, 'draft'),
(20, 'Piano Lessons for All Ages', 'Experienced piano instructor offering lessons for beginners to advanced students of all ages. With a Master\'s degree in Music and 15 years of teaching experience, I provide personalized instruction tailored to each student\'s goals and learning style. Lessons cover classical, contemporary, and popular music styles. Students have the opportunity to participate in recitals and music examinations. Flexible scheduling available including evenings and weekends. First lesson is free for new students!', 'Monday-Friday: 3:00 PM - 9:00 PM|Saturday: 9:00 AM - 6:00 PM|Sunday: 1:00 PM - 6:00 PM|By appointment only', 'Mount Lavinia, Sri Lanka', 'https://pianolessons-colombo.lk', '2025-10-02 15:39:09', '2025-10-02 15:39:09', 0, 'suspended');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','moderator') DEFAULT 'admin',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `locked_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `is_active`, `created_at`, `last_login`, `login_attempts`, `locked_until`) VALUES
(1, 'admin', 'admin@classifiphp.local', '$2y$10$9iNBfbhk7U9KDM45utxhNeUVeSqVrNMoqOTXqU17baPeTIDP0A4Oi', 'System Administrator', 'admin', 1, '2025-10-02 16:44:11', '2025-10-02 17:06:04', 0, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `advertisements`
--
ALTER TABLE `advertisements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `advertisements`
--
ALTER TABLE `advertisements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
