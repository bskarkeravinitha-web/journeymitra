-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 13, 2026 at 03:21 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `journeymitra`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `email`, `phone`, `created_at`) VALUES
(1, 'admin', '$2y$10$qTeTpvSJ/P3mTW/Zm1IW/OoLTpddxJzXak4oa4hy0pcYV52aY8pxS', 'admin@journeymitra.com', '9876543210', '2026-04-10 12:00:36');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `package_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `travel_date` date DEFAULT NULL,
  `num_adults` int(11) DEFAULT 1,
  `num_children` int(11) DEFAULT 0,
  `special_requests` text DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `cancellation_reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `customer_id`, `package_id`, `name`, `email`, `phone`, `travel_date`, `num_adults`, `num_children`, `special_requests`, `total_amount`, `status`, `cancellation_reason`, `created_at`) VALUES
(1, 1, 242, 'Krupa Diwani', 'krupapatel8652@gmail.com', '9359210753', '2026-04-17', 1, 0, '', 10500.00, 'confirmed', NULL, '2026-04-10 12:30:18'),
(2, 2, 33, 'monik diwani', 'monikdiwani@gmail.com', '9687990793', '2026-04-30', 5, 0, 'all good', 11000.00, 'confirmed', NULL, '2026-04-12 14:44:37');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `password`, `address`, `created_at`) VALUES
(1, 'Krupa Diwani', 'krupapatel8652@gmail.com', '9359210753', '$2y$10$Myoi8utgZ19U68pmiAFw8uJWePZYzr74mGmDyR6dt0k9RXdhDSciK', 'Badlapur\r\n', '2026-04-10 12:09:38'),
(2, 'monik diwani', 'monikdiwani@gmail.com', '9687990793', '$2y$10$3lPdC.MRTgFzfp2.DM/LNehPfO/rkwBy0bEaiZ.IFnTaa7p.Oadyq', 'badlapur', '2026-04-12 14:43:44');

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

CREATE TABLE `enquiries` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `contact` varchar(100) NOT NULL,
  `contact_type` enum('phone','email') NOT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(15) DEFAULT NULL,
  `message` text NOT NULL,
  `admin_response` text DEFAULT NULL,
  `status` enum('new','responded','closed') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `responded_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` int(11) NOT NULL,
  `region` varchar(50) NOT NULL,
  `state` varchar(100) NOT NULL,
  `place_category` varchar(100) NOT NULL,
  `place_name` varchar(200) NOT NULL,
  `package_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `highlights` text DEFAULT NULL,
  `inclusions` text DEFAULT NULL,
  `exclusions` text DEFAULT NULL,
  `duration` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image2` varchar(255) DEFAULT NULL,
  `image3` varchar(255) DEFAULT NULL,
  `image4` varchar(255) DEFAULT NULL,
  `image5` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `region`, `state`, `place_category`, `place_name`, `package_name`, `description`, `highlights`, `inclusions`, `exclusions`, `duration`, `price`, `image`, `image2`, `image3`, `image4`, `image5`, `status`, `created_at`) VALUES
(1, 'West India', 'Gujarat', 'Ancient Temples', 'Dwarka', 'Dwarka Temple Pilgrimage', 'Visit the sacred Dwarka Koteshwar Mahadev Temple, one of the Char Dham pilgrimage sites perched by the sea in Gujarat.', NULL, NULL, NULL, '2 Days', 2200.00, 'west india/dwarka-koteshwar-mahadev-temple-in-gujarat-west-india.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(2, 'West India', 'Goa', 'Ancient Temples', 'Goa', 'Goa Sacred Temples Tour', 'Explore the serene Kadamba Shri Mahadeva Temple surrounded by lush forests in Goa. A perfect blend of spirituality and nature.', NULL, NULL, NULL, '1 Day', 1200.00, 'west india/kadamba-shri-mahadeva-temple_goa-west-india.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(3, 'West India', 'Rajasthan', 'Ancient Temples', 'Deshnoke', 'Karni Mata Temple Visit', 'The famed Rat Temple of Rajasthan â€” Karni Mata Mandir in Deshnoke, Bikaner. A unique spiritual site unlike any other in the world.', NULL, NULL, NULL, '1 Day', 1500.00, 'west india/karni_mata-temple_rajasthan-west-india.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(4, 'West India', 'Rajasthan', 'Ancient Temples', 'Pushkar', 'Pushkar Brahma Temple Tour', 'Visit the only Brahma temple in the world set beside the sacred Pushkar Lake. Witness the evening aarti and explore the holy ghats.', NULL, NULL, NULL, '2 Days', 2500.00, 'west india/pushkar-brahma-temple-rajasthan-west-india.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(5, 'West India', 'Rajasthan', 'Ancient Temples', 'Ranakpur', 'Ranakpur Jain Temples', 'Marvel at the intricately carved Ranakpur Jain Temple with 1,444 uniquely carved pillars â€” one of the most spectacular marble temples in India.', NULL, NULL, NULL, '1 Day', 1800.00, 'west india/ranakpur-jain-temple_-rajasthan-west-india.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(6, 'West India', 'Gujarat', 'Ancient Temples', 'Modhera', 'Sun Temple Modhera', 'Discover the stunning 11th-century Sun Temple of Modhera, a UNESCO-listed monument adorned with exquisite sculptures celebrating the sun god.', NULL, NULL, NULL, '1 Day', 1400.00, 'west india/surya-dev-sun-temple-of-modhera-gujarat-__west-india.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(7, 'West India', 'Maharashtra', 'Ancient Temples', 'Nashik', 'Trimbakeshwar Jyotirlinga', 'Seek blessings at the revered Trimbakeshwar Jyotirlinga temple on the banks of the Godavari river near Nashik, one of the 12 sacred Jyotirlingas.', NULL, NULL, NULL, '2 Days', 2000.00, 'west india/trimbakeshwar-jyotirling-temple__-maharashtra-nashik-west-in.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(8, 'West India', 'Maharashtra', 'Ancient Temples', 'Bhimashankar', 'Bhimashankar Wildlife Temple', 'A sacred Jyotirlinga nestled deep in the Sahyadri hills â€” combine temple darshan with trekking through the Bhimashankar Wildlife Sanctuary.', NULL, NULL, NULL, '2 Days', 2800.00, 'west india/bhimashankar-temple__maharashtra-west-india.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(9, 'West India', 'Gujarat', 'Ancient Temples', 'Unjha', 'Unjha Umiya Mataji Temple', 'A revered 1,200-year-old shrine dedicated to Umiya Mata, the kuldevi of the Kadva Patidar community known as a powerful Shakti Peeth.', NULL, NULL, NULL, '1 Day', 550.00, 'west india/unjha 1.webp', 'west india/unjha 2.jpg', 'west india/unjha 3.jpeg', 'west india/unjha 4.jpg', 'west india/unjha 5.jpg', 'active', '2026-04-10 12:00:37'),
(10, 'West India', 'Goa', 'Historical Places', 'Goa', 'Aguada Fort Explorer', 'Stand at the mighty 17th-century Portuguese Aguada Fort overlooking the Arabian Sea. One of Goa\'s best-preserved forts with a stunning lighthouse.', NULL, NULL, NULL, '1 Day', 1100.00, 'west india/aguada-fort_goa.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(11, 'West India', 'Rajasthan', 'Historical Places', 'Jaisalmer', 'Golden Jaisalmer Desert Safari', 'Experience the living Jaisalmer Fort â€” a UNESCO World Heritage Site rising from the Thar Desert. Camel rides, culture and history await.', NULL, NULL, NULL, '3 Days', 5500.00, 'west india/jaisalmer-fort_rajasthan.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(12, 'West India', 'Rajasthan', 'Historical Places', 'Chittorgarh', 'Chittorgarh Fort Heritage', 'Explore the largest fort in India, Chittorgarh Fort â€” a saga of Rajput valour with iconic towers, temples and the legendary Jauhar Kund.', NULL, NULL, NULL, '2 Days', 3200.00, 'west india/chittogarh-fort_rajasthan.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(13, 'West India', 'Rajasthan', 'Historical Places', 'Jaipur', 'Amer Fort Jaipur Royal Tour', 'Discover the magnificent Amer Fort in Jaipur with its ornate Sheesh Mahal (Mirror Palace), elephant rides and stunning hilltop views.', NULL, NULL, NULL, '2 Days', 3800.00, 'west india/amer-fort_rajasthan-jaipur.avif', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(14, 'West India', 'Gujarat', 'Historical Places', 'Patan', 'Rani Ki Vav Stepwell', 'Admire Rani Ki Vav, a UNESCO World Heritage stepwell in Patan with 800-year-old sculptures â€” one of India\'s finest ancient monuments.', NULL, NULL, NULL, '1 Day', 1600.00, 'west india/rani-ki-vav-gujarat-patan-__west-india.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(15, 'West India', 'Maharashtra', 'Historical Places', 'Aurangabad', 'Ajanta Elephanta Caves Tour', 'Journey through the awe-inspiring rock-cut Buddhist caves of Ajanta (UNESCO) and the ancient Elephanta Caves near Mumbai.', NULL, NULL, NULL, '3 Days', 6500.00, 'west india/ajanta-elephanta_caves-maharashtra.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(16, 'West India', 'Gujarat', 'Historical Places', 'Champaner', 'Champaner Archaeological Park', 'Explore the UNESCO-listed Champaner-Pavagadh Archaeological Park featuring mosques, temples, forts and palaces of the Gujarat Sultanate.', NULL, NULL, NULL, '2 Days', 2200.00, 'west india/champaner-pavagadh-archaeological-park-gujarat.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(17, 'West India', 'Rajasthan', 'Historical Places', 'Jodhpur', 'Mehrangarh Fort Jodhpur', 'Tour the colossal Mehrangarh Fort towering 125 metres above Jodhpur, the Blue City. Marvel at its elaborate palaces and museum collections.', NULL, NULL, NULL, '2 Days', 3500.00, 'west india/mehrangarh-fort-_rajasthan-jodhpur.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(18, 'West India', 'Maharashtra', 'Historical Places', 'Raigad', 'Raigad Fort Trek', 'Trek to the historic Raigad Fort â€” the capital of Chhatrapati Shivaji Maharaj\'s Maratha Empire with breathtaking views.', NULL, NULL, NULL, '2 Days', 2800.00, 'west india/raigad-fort_maharashtra.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(19, 'West India', 'Gujarat', 'Coastal Getaways', 'Diu', 'Diu Island Coastal Escape', 'Escape to the serene Diu Island â€” a former Portuguese colony with pristine beaches, ancient fort ruins, churches and a blissful coastal atmosphere.', NULL, NULL, NULL, '3 Days', 4200.00, 'west india/diu-island_gujarat.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(20, 'West India', 'Maharashtra', 'Coastal Getaways', 'Ratnagiri', 'Ganapatipule Coastal Retreat', 'Visit the sacred Ganapatipule Beach where a 400-year-old Ganesh temple meets the emerald sea. One of Maharashtra\'s most picturesque coastal spots.', NULL, NULL, NULL, '2 Days', 2800.00, 'west india/ganapatipule-beach_ratnagiri.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(21, 'West India', 'Goa', 'Coastal Getaways', 'Goa', 'Divar Island Backwater Tour', 'Take a ferry to the tranquil Divar Island in Goa â€” lush paddy fields, old Portuguese mansions and the gentle backwaters of the Mandovi River.', NULL, NULL, NULL, '1 Day', 1500.00, 'west india/divar-island_goa.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(22, 'West India', 'Gujarat', 'Coastal Getaways', 'Jamnagar', 'Pirotan Island Marine Discovery', 'Snorkel at Pirotan Island in the Marine National Park of Jamnagar â€” famous for its rich coral reefs, dolphins and diverse marine life.', NULL, NULL, NULL, '2 Days', 3800.00, 'west india/pirotan-island_gujarat-jamnagar.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(23, 'West India', 'Maharashtra', 'Coastal Getaways', 'Alibag', 'Alibag Beach Fort Trek', 'Day trip to Alibag â€” walk to the sea fort of Kulaba at low tide, relax on pristine beaches and enjoy fresh seafood by the Arabian Sea.', NULL, NULL, NULL, '1 Day', 1800.00, 'west india/alibag-kulaba-fort_maharashtra.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(24, 'West India', 'Gujarat', 'Wildlife', 'Sasan Gir', 'Asiatic Lion Safari Gir', 'The last refuge of the majestic Asiatic Lion â€” experience thrilling jeep safaris in Gir National Park, the only lion reserve in Asia.', NULL, NULL, NULL, '2 Days', 4800.00, 'west india/gir-national-park-gujarat.jpeg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(25, 'West India', 'Rajasthan', 'Wildlife', 'Sawai Madhopur', 'Ranthambore Tiger Reserve', 'Track the Royal Bengal Tiger at Ranthambore National Park â€” one of India\'s finest tiger reserves set amidst ancient fort ruins.', NULL, NULL, NULL, '3 Days', 7500.00, 'west india/ranthambore-national-park__rajasthan.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(26, 'West India', 'Maharashtra', 'Wildlife', 'Chandrapur', 'Tadoba Tiger Safari Maharashtra', 'Experience India\'s premier tiger reserve â€” Tadoba Andhari Tiger Reserve, known for its high tiger density and diverse wildlife.', NULL, NULL, NULL, '3 Days', 6800.00, 'west india/tadoba-national-park_maharashtra.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(27, 'West India', 'Maharashtra', 'Wildlife', 'Seoni', 'Pench Jungle Safari', 'Immerse yourself in the Pench Tiger Reserve â€” the inspiration for Kipling\'s Jungle Book, teeming with tigers and leopards.', NULL, NULL, NULL, '2 Days', 5500.00, 'west india/pench-tiger-reserve-maharashtra.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(28, 'West India', 'Gujarat', 'Wildlife', 'Little Rann', 'Little Rann Wildass Safari', 'Explore the Little Rann of Kutch â€” home to the Indian Wild Ass Sanctuary, flamingos, wolves and a unique salt desert landscape.', NULL, NULL, NULL, '2 Days', 4200.00, 'west india/little-rann-of-kutch-gujarat.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(29, 'West India', 'Rajasthan', 'Wildlife', 'Bharatpur', 'Keoladeo Bird Sanctuary', 'Visit the UNESCO Keoladeo National Park â€” home to 370 bird species including the rare Siberian Crane in winter.', NULL, NULL, NULL, '1 Day', 2200.00, 'west india/keoladeo-national-park__rajasthan.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(30, 'West India', 'Maharashtra', 'Natural Beauty', 'Lonavala', 'Lonavala Khandala Hill Station', 'Escape to the lush valleys of Lonavala â€” cascading waterfalls, misty mountains, ancient Karla caves and famous chikki sweet shops.', NULL, NULL, NULL, '2 Days', 3200.00, 'west india/lonavala_mharashtra.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(31, 'West India', 'Maharashtra', 'Natural Beauty', 'Mahabaleshwar', 'Mahabaleshwar Hill Retreat', 'The queen of Maharashtra hill stations â€” strawberry farms, panoramic viewpoints, dense forests and the sacred origin of the Krishna River.', NULL, NULL, NULL, '3 Days', 4500.00, 'west india/mahabaleshwar_hill_station_maharashtra.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(32, 'West India', 'Rajasthan', 'Natural Beauty', 'Mount Abu', 'Mount Abu Hill Station', 'Rajasthan\'s only hill station nestled in the Aravallis â€” visit Nakki Lake, Dilwara Jain Temples and stunning sunrises from Guru Shikhar.', NULL, NULL, NULL, '2 Days', 3500.00, 'west india/mount-abu_rajasthan.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(33, 'West India', 'Goa', 'Natural Beauty', 'Goa', 'Dudhsagar Waterfall Expedition', 'Trek or jeep to the magnificent four-tiered Dudhsagar Waterfall â€” one of India\'s tallest falls plunging into a turquoise pool in Goa\'s jungle.', NULL, NULL, NULL, '1 Day', 2200.00, 'west india/dudhsagar-waterfall-goa_.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(34, 'West India', 'Gujarat', 'Natural Beauty', 'Bhuj', 'Rann of Kutch White Desert', 'Marvel at the vast white salt desert of the Rann of Kutch â€” Rann Utsav festival, tribal crafts and scenic sunrise views under a full moon sky.', NULL, NULL, NULL, '3 Days', 6500.00, 'west india/rann-of-kutch_gujarat.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(35, 'West India', 'Gujarat', 'Natural Beauty', 'Saputara', 'Saputara Hill Station Gujarat', 'Gujarat\'s only hill station â€” tribal culture, lake boating, sunrise point and the lush forests of the Dang district make it a hidden gem.', NULL, NULL, NULL, '2 Days', 2800.00, 'west india/saputara-hill-gujarat.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(36, 'West India', 'Maharashtra', 'Natural Beauty', 'Bhandardara', 'Bhandardara Lake Wilson Dam', 'Weekend escape to Bhandardara â€” campfire by the lake, boat rides to Arthur Lake, Randha Falls and the historic Wilson Dam in the Sahyadri hills.', NULL, NULL, NULL, '2 Days', 3000.00, 'west india/bhandardara_maharashtra.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(37, 'West India', 'Gujarat', 'Culture & Festivals', 'Ahmedabad', 'Navratri Garba Festival Gujarat', 'Experience the world\'s largest Garba dance â€” Navratri in Ahmedabad is UNESCO Intangible Cultural Heritage, nine nights of colour and music.', NULL, NULL, NULL, '3 Days', 5500.00, 'west india/navratri-garba_gujarat.avif', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(38, 'West India', 'Rajasthan', 'Culture & Festivals', 'Pushkar', 'Pushkar Camel Fair', 'Attend one of the world\'s largest camel fairs â€” the Pushkar Mela with thousands of camels, folk performances and hot air balloons.', NULL, NULL, NULL, '3 Days', 6000.00, 'west india/pushkar-camel-fair_rajasthan.jpeg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(39, 'West India', 'Rajasthan', 'Culture & Festivals', 'Jaipur', 'Gangaur Festival Jaipur', 'Witness the vibrant Gangaur festival of Rajasthan â€” women in colourful traditional dress worship Goddess Gauri through processions and folk songs.', NULL, NULL, NULL, '2 Days', 3800.00, 'west india/gangaur_rajasthan.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(40, 'West India', 'Rajasthan', 'Culture & Festivals', 'Jaipur', 'Rajasthan Folk Culture Experience', 'Immerse in the rich Rajasthani culture â€” folk dances like Ghoomar and Kalbelia, traditional cuisine, puppet shows and havelis of Jaipur.', NULL, NULL, NULL, '2 Days', 4200.00, 'west india/ghoomar-dance_rajasthan.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(41, 'West India', 'Goa', 'Culture & Festivals', 'Panaji', 'Goa Carnival Experience', 'Join Goa\'s legendary Carnival â€” four days of parades, samba music, colourful floats, street parties and the famous King Momo celebration.', NULL, NULL, NULL, '3 Days', 5200.00, 'west india/carnival__goa.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(42, 'West India', 'Maharashtra', 'Culture & Festivals', 'Mumbai', 'Mumbai Ganesh Chaturthi', 'Experience Mumbai during Ganesh Chaturthi â€” 10 days of grandeur with elaborate pandals, music, processions and the spectacular sea immersion.', NULL, NULL, NULL, '3 Days', 5800.00, 'west india/ganesh-chaturthi-in-mumbai-maharashtra.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(43, 'West India', 'Maharashtra', 'Mountains', 'Mahabaleshwar', 'Mahabaleshwar Mountain Trek', 'Trek the verdant mountains of Mahabaleshwar, exploring Arthur\'s Seat, Wilson Point and the stunning Sahyadri range panoramas.', NULL, NULL, NULL, '2 Days', 3200.00, 'west india/mahabaleshwar-mountain_maharashtra.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(44, 'West India', 'Gujarat', 'Mountains', 'Junagadh', 'Girnar Mountain Pilgrimage Trek', 'Climb the sacred Girnar Mountain â€” 9,999 steps to the summit with ancient Jain temples, Lord Dattatreya shrine and breathtaking Gujarat views.', NULL, NULL, NULL, '2 Days', 2800.00, 'west india/girnar-mountain_gujarat.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(45, 'West India', 'Gujarat', 'Mountains', 'Pavagadh', 'Pavagadh Hill Trek Temple', 'Ascend Pavagadh Hill via ropeway or steps to visit the Mahakali Temple and explore the adjacent Champaner heritage town.', NULL, NULL, NULL, '2 Days', 2500.00, 'west india/pavagadh-mountain__gujarat.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(46, 'West India', 'Rajasthan', 'Mountains', 'Udaipur', 'Aravalli Range Rajasthan Tour', 'Trek and explore the ancient Aravalli Range â€” the world\'s oldest mountain range, passing through lakes, forests and scenic Rajasthani villages.', NULL, NULL, NULL, '3 Days', 4500.00, 'west india/aravalli-range-mountain__rajasthan.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(47, 'West India', 'Maharashtra', 'Mountains', 'Ahmednagar', 'Ratangad Fort Valley Trek', 'Adventure trek to Ratangad Fort in the Sahyadri range, known for its needle-like rock formations, lush valleys and panoramic views.', NULL, NULL, NULL, '2 Days', 2800.00, 'west india/ratangad-mountain_maharashtra.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(48, 'West India', 'Rajasthan', 'Mountains', 'Mount Abu', 'Guru Shikhar Peak Hike', 'Hike to Guru Shikhar â€” the highest peak of the Aravalli range at 1,722m. Stunning views across Rajasthan and Gujarat from the summit.', NULL, NULL, NULL, '1 Day', 1800.00, 'west india/guru-shikhar-mount-abu_rajasthan.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(49, 'West India', 'Goa', 'Beaches', 'Goa', 'Anjuna Beach Goa Experience', 'Chill at Anjuna Beach â€” Goa\'s iconic haven with flea markets, beach shacks, water sports and spectacular sunsets.', NULL, NULL, NULL, '3 Days', 5500.00, 'west india/anjuna-goa_beach.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(50, 'West India', 'Goa', 'Beaches', 'Goa', 'Baga Beach Goa Party Fun', 'North Goa\'s busiest beach â€” Baga Beach offers water sports, beach parties, fresh seafood and legendary nightlife.', NULL, NULL, NULL, '3 Days', 5800.00, 'west india/baga-beach_in_goa.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(51, 'West India', 'Goa', 'Beaches', 'Goa', 'Calangute Beach Holiday', 'Known as the Queen of Beaches, Calangute in North Goa is perfect for sunbathing, water sports and exploring the Portuguese heritage.', NULL, NULL, NULL, '3 Days', 5200.00, 'west india/calangute-beach-goa.jfif', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(52, 'West India', 'Gujarat', 'Beaches', 'Mandvi', 'Mandvi Beach Gujarat', 'Relax at the beautiful Mandvi Beach in Kutch â€” white sand, windsurfing, camel rides and the spectacular Vijay Vilas Palace nearby.', NULL, NULL, NULL, '2 Days', 3200.00, 'west india/mandvi-beach-gujarat.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(53, 'West India', 'Gujarat', 'Beaches', 'Dwarka', 'Dwarka Pilgrimage Beach', 'Combine the sacred Dwarka Temple pilgrimage with relaxing beach time on Gujarat\'s western coast.', NULL, NULL, NULL, '3 Days', 4500.00, 'west india/dwarka-beach_gujarat.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(54, 'West India', 'Gujarat', 'Beaches', 'Dwarka', 'Shivrajpur Blue Flag Beach', 'India\'s Blue Flag certified beach near Dwarka â€” crystal clear waters, water sports and coral reefs.', NULL, NULL, NULL, '2 Days', 3800.00, 'west india/shivrajpur-beach_gujarat.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(55, 'West India', 'Goa', 'Beaches', 'Goa', 'Vagator Beach Goa', 'Discover the dramatic red laterite cliffs and pristine sands of Vagator Beach â€” bohemian vibes and incredible sunsets.', NULL, NULL, NULL, '2 Days', 4200.00, 'west india/vagator-beach_goa.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(56, 'North India', 'Uttar Pradesh', 'Ancient Temples', 'Varanasi', 'Kashi Vishwanath Temple Varanasi', 'One of the 12 Jyotirlingas and the holiest city in Hinduism â€” the Kashi Vishwanath Temple on the Ganga with evening aarti and ancient ghats.', NULL, NULL, NULL, '2 Days', 3500.00, 'north india/kashi-vishwanath-temple-uttar-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(57, 'North India', 'Punjab', 'Ancient Temples', 'Amritsar', 'Golden Temple Amritsar', 'Visit the iconic Harmandir Sahib (Golden Temple) â€” the holiest shrine of Sikhism. Witness the langar, flag ceremony and Wagah Border.', NULL, NULL, NULL, '3 Days', 5500.00, 'north india/golden-temple-harmandir-sahib-amritsar-india-punjab.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(58, 'North India', 'Uttar Pradesh', 'Ancient Temples', 'Ayodhya', 'Ram Janmabhoomi Ayodhya Pilgrimage', 'Visit the newly built Ram Temple at Ayodhya â€” the birthplace of Lord Ram. A landmark pilgrimage blending spirituality and history.', NULL, NULL, NULL, '2 Days', 3200.00, 'north india/ram-janmabhoomi-temple-ayodhya-uttar-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(59, 'North India', 'Jammu & Kashmir', 'Ancient Temples', 'Katra', 'Vaishno Devi Yatra', 'Trek to the sacred Vaishno Devi Temple nestled in the Trikuta Mountains â€” one of India\'s most visited pilgrimage sites with a 14km trek.', NULL, NULL, NULL, '3 Days', 5800.00, 'north india/shri-mata-vaishno-devi-temple-jammu-kashmir.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(60, 'North India', 'Uttarakhand', 'Ancient Temples', 'Rishikesh', 'Neelkanth Mahadev Rishikesh', 'Trek to the Neelkanth Mahadev Temple, 24km from Rishikesh â€” a Shiva temple at 1,330m amid dense forest, combining spirituality and trekking.', NULL, NULL, NULL, '2 Days', 3000.00, 'north india/shree-neelkanth-mahadev-temple-uttarakhand.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(61, 'North India', 'Uttarakhand', 'Ancient Temples', 'Chopta', 'Tungnath Chandrashila Trek', 'The world\'s highest Shiva temple â€” Tungnath at 3,680m, followed by Chandrashila summit at 4,000m with stunning Himalayan panorama.', NULL, NULL, NULL, '3 Days', 6500.00, 'north india/shri-tungnath-temple-uttarakhand.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(62, 'North India', 'Himachal Pradesh', 'Ancient Temples', 'Kangra', 'Chamunda Devi Temple Kangra', 'Visit the powerful Chamunda Devi Temple in the Kangra Valley â€” a revered Shakti Pitha with stunning Dhauladhar mountain backdrop.', NULL, NULL, NULL, '2 Days', 2800.00, 'north india/chamunda-devi-temple-himachal-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(63, 'North India', 'Uttar Pradesh', 'Ancient Temples', 'Mathura', 'Mathura Vrindavan Krishna Tour', 'Explore the birthplace of Lord Krishna â€” Krishna Janmabhoomi Temple in Mathura, Banke Bihari Temple in Vrindavan and sacred Yamuna ghats.', NULL, NULL, NULL, '2 Days', 3200.00, 'north india/krishna-janmabhoomi-temple-mathura-uttar-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(64, 'North India', 'Uttar Pradesh', 'Ancient Temples', 'Vrindavan', 'Radha Raman Temple Vrindavan', 'Visit the sacred Radha Raman Temple in Vrindavan â€” one of the oldest Krishna temples housing a rare self-manifested deity.', NULL, NULL, NULL, '2 Days', 2800.00, 'north india/shri-radha-raman-temple-vrindavan-uttar-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(65, 'North India', 'Uttar Pradesh', 'Ancient Temples', 'Varanasi', 'Durga Temple Varanasi', 'Visit the famous Durga Temple (Monkey Temple) in Varanasi â€” an 18th-century nagar-style temple on the ghats.', NULL, NULL, NULL, '1 Day', 1200.00, 'north india/durga-temple-varanasi-uttar-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(66, 'North India', 'Himachal Pradesh', 'Ancient Temples', 'Mandi', 'Bijli Mahadev Temple Trek', 'Trek to Bijli Mahadev Temple in Kullu at 2,460m â€” a unique legend where its shivalinga is struck by lightning every year.', NULL, NULL, NULL, '2 Days', 3200.00, 'north india/bijlimahadev-temple-himachal-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(67, 'North India', 'Jammu & Kashmir', 'Ancient Temples', 'Anantnag', 'Martand Sun Temple Kashmir', 'Explore the 8th-century Martand Sun Temple ruins in Anantnag â€” Kashmir\'s most impressive ancient monument with mountain backdrop.', NULL, NULL, NULL, '1 Day', 2200.00, 'north india/martand-sun-temple-jammu-and-kashmir.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(68, 'North India', 'Jammu & Kashmir', 'Ancient Temples', 'Srinagar', 'Shankaracharya Temple Srinagar', 'Visit the ancient Shankaracharya Temple atop 1,000-ft hill â€” panoramic views of Srinagar, Dal Lake and the Zabarwan mountains.', NULL, NULL, NULL, '1 Day', 1800.00, 'north india/shankaracharya-temple-jammu-and-kashmir.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(69, 'North India', 'Haryana', 'Ancient Temples', 'Thanesar', 'Sthaneshwar Mahadev Kurukshetra', 'Visit the sacred Sthaneshwar Mahadev Temple â€” where Lord Krishna blessed the Pandavas before the Mahabharata war.', NULL, NULL, NULL, '1 Day', 1000.00, 'north india/sthaneshwar-mahadev-temple-haryana.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(70, 'North India', 'Himachal Pradesh', 'Ancient Temples', 'Bilaspur', 'Lakshmi Narayan Temple Chamba', 'Explore the group of ancient Lakshmi Narayan temples in Chamba â€” 10th-century shikhara-style temples with exquisite stone carvings.', NULL, NULL, NULL, '2 Days', 2500.00, 'north india/lakshmi-narayan-temple-himachal-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(71, 'North India', 'Uttar Pradesh', 'Historical Places', 'Agra', 'Taj Mahal Agra Heritage', 'One of the Seven Wonders of the World â€” the Taj Mahal at sunrise is a sight of unparalleled beauty. Also visit Agra Fort and Fatehpur Sikri.', NULL, NULL, NULL, '3 Days', 6500.00, 'north india/taj-mahal-uttar-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(72, 'North India', 'Delhi', 'Historical Places', 'Delhi', 'Delhi Heritage Monuments Tour', 'Explore India\'s capital â€” Red Fort, Qutub Minar, Humayun\'s Tomb (all UNESCO), India Gate, Jama Masjid and the vibrant Chandni Chowk market.', NULL, NULL, NULL, '3 Days', 5500.00, 'north india/red-fort-delhi.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(73, 'North India', 'Uttar Pradesh', 'Historical Places', 'Agra', 'Agra Fort Fatehpur Sikri', 'UNESCO World Heritage â€” the imposing Agra Fort built by Akbar and the abandoned Mughal city of Fatehpur Sikri, a 16th-century time capsule.', NULL, NULL, NULL, '2 Days', 4500.00, 'north india/agra-fort-uttar-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(74, 'North India', 'Punjab', 'Historical Places', 'Amritsar', 'Jallianwala Bagh Wagah Border', 'Pay homage at Jallianwala Bagh memorial in Amritsar and witness the thrilling Wagah Border retreat ceremony â€” a patriotic experience.', NULL, NULL, NULL, '2 Days', 3800.00, 'north india/jallianwala-bagh-punjab.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(75, 'North India', 'Delhi', 'Historical Places', 'Delhi', 'Qutub Minar Lotus Temple Delhi', 'Visit the soaring 73m Qutub Minar (UNESCO) and the architecturally stunning Lotus Temple â€” two of Delhi\'s most iconic landmarks.', NULL, NULL, NULL, '1 Day', 1800.00, 'north india/qutub-minar-delhi.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(76, 'North India', 'Haryana', 'Historical Places', 'Kurukshetra', 'Kurukshetra Mahabharata Tour', 'Walk the hallowed ground of the Mahabharata war at Kurukshetra â€” visit Brahma Sarovar, Jyotisar and the impressive Panorama Museum.', NULL, NULL, NULL, '2 Days', 2800.00, 'north india/kurukshetra-haryana.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(77, 'North India', 'Jammu & Kashmir', 'Historical Places', 'Srinagar', 'Mughal Gardens Srinagar', 'Explore Srinagar\'s magnificent Mughal Gardens â€” Shalimar Bagh, Nishat Bagh and Chashme Shahi with stunning mountain views over Dal Lake.', NULL, NULL, NULL, '3 Days', 7500.00, 'north india/mughal-gardens-srinagar-jammu-kashmir.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(78, 'North India', 'Uttarakhand', 'Historical Places', 'Haridwar', 'Haridwar Ganga Aarti Tour', 'Witness the magnificent Ganga Aarti at Har Ki Pauri in Haridwar â€” one of India\'s most spiritual spectacles at the sacred ghats.', NULL, NULL, NULL, '2 Days', 3200.00, 'north india/mar-ki-pauri-haridwar-uttarakhand.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(79, 'North India', 'Delhi', 'Historical Places', 'Delhi', 'Humayun Tomb Purana Qila Delhi', 'Explore Humayun\'s Tomb (UNESCO) â€” the garden-tomb that inspired the Taj Mahal, and the ancient Purana Qila built by Sher Shah Suri.', NULL, NULL, NULL, '1 Day', 2000.00, 'north india/tomb-of-humayun-delhi.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(80, 'North India', 'Delhi', 'Historical Places', 'Delhi', 'Jama Masjid Old Delhi Walk', 'Explore India\'s largest mosque â€” Jama Masjid in Old Delhi, followed by a rickshaw ride through the spice markets of Chandni Chowk.', NULL, NULL, NULL, '1 Day', 1500.00, 'north india/delhi-jama-masjid.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(81, 'North India', 'Uttar Pradesh', 'Historical Places', 'Jhansi', 'Jhansi Fort Rani Lakshmibai Trail', 'Visit the formidable Jhansi Fort â€” site of Rani Lakshmibai\'s heroic last stand. The museum chronicles one of India\'s greatest freedom fighters.', NULL, NULL, NULL, '1 Day', 1600.00, 'north india/jhansi-fort-uttar-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(82, 'North India', 'Punjab', 'Historical Places', 'Amritsar', 'Wagah Border Retreat Ceremony', 'Witness the electrifying Wagah Border Beating Retreat ceremony â€” the daily lowering of flags at the India-Pakistan border.', NULL, NULL, NULL, '1 Day', 1000.00, 'north india/wagah-border-punjab.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(83, 'North India', 'Delhi', 'Historical Places', 'Delhi', 'India Gate Lotus Temple Delhi', 'Visit India Gate â€” the war memorial, followed by the stunning Lotus Temple, a Bahai house of worship and architectural marvel.', NULL, NULL, NULL, '1 Day', 1200.00, 'north india/india-gate-delhi.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(84, 'North India', 'Jammu & Kashmir', 'Coastal Getaways', 'Srinagar', 'Dal Lake Shikara Houseboat Stay', 'Glide across the iconic Dal Lake in a shikara, stay in a traditional houseboat and explore the floating gardens and markets of Srinagar.', NULL, NULL, NULL, '4 Days', 9500.00, 'north india/dal-lake-jammu-kashmir.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(85, 'North India', 'Uttarakhand', 'Coastal Getaways', 'Nainital', 'Nainital Lake Hill Station', 'The jewel of Kumaon â€” Nainital Lake surrounded by hills, with boat rides, ropeway rides, Snow View Point and the charming Mall Road.', NULL, NULL, NULL, '3 Days', 5500.00, 'north india/naini-lake-uttarakhand.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(86, 'North India', 'Uttarakhand', 'Coastal Getaways', 'Tehri', 'Tehri Lake Adventure Resort', 'India\'s highest dam lake â€” Tehri Lake offers bungee jumping, jet skiing, kayaking and camping by the turquoise waters in the Garhwal Himalayas.', NULL, NULL, NULL, '3 Days', 6500.00, 'north india/tehri-lake-uttarakhand.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(87, 'North India', 'Himachal Pradesh', 'Coastal Getaways', 'Bilaspur', 'Gobind Sagar Lake Bilaspur', 'Explore the vast Gobind Sagar reservoir â€” watersports, island visits and the scenic beauty of Himachal Pradesh\'s largest lake.', NULL, NULL, NULL, '2 Days', 3500.00, 'north india/gobind-sagar-lake-himachal-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(88, 'North India', 'Uttar Pradesh', 'Coastal Getaways', 'Prayagraj', 'Triveni Sangam Prayagraj', 'Visit the sacred confluence of the Ganga, Yamuna and Saraswati at Prayagraj â€” the site of the Kumbh Mela and boat rides.', NULL, NULL, NULL, '2 Days', 2800.00, 'north india/triveni-sangam-prayagraj-uttar-pradesh.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(89, 'North India', 'Jammu & Kashmir', 'Coastal Getaways', 'Sopore', 'Wular Lake Kashmir', 'Explore Wular Lake â€” the largest freshwater lake in India, surrounded by the Himalayan ranges. Ideal for boating and birdwatching.', NULL, NULL, NULL, '2 Days', 4500.00, 'north india/wular-lake-jammu-kashmir.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(90, 'North India', 'Punjab', 'Coastal Getaways', 'Chandigarh', 'Sukhna Lake Chandigarh', 'Visit Sukhna Lake in Chandigarh â€” rowboat rides, migratory birds and the Rock Garden of Nek Chand nearby.', NULL, NULL, NULL, '2 Days', 2800.00, 'north india/sukhna-lake-punjab.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(91, 'North India', 'Uttarakhand', 'Wildlife', 'Ramnagar', 'Jim Corbett National Park', 'India\'s oldest national park â€” Jim Corbett in Uttarakhand, legendary for Bengal tigers, elephants and over 600 bird species.', NULL, NULL, NULL, '3 Days', 8500.00, 'north india/jim-corbett-national-park-uttarakhand.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(92, 'North India', 'Uttarakhand', 'Wildlife', 'Haridwar', 'Rajaji National Park Safari', 'Rajaji Tiger Reserve spanning the Shivalik Himalayan foothills â€” jeep safaris spotting tigers, elephants and 315+ bird species.', NULL, NULL, NULL, '2 Days', 5500.00, 'north india/rajaji-national-park-uttarakhand.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(93, 'North India', 'Jammu & Kashmir', 'Wildlife', 'Hemis', 'Hemis National Park Snow Leopard', 'The largest national park in India â€” Hemis in Ladakh, prime habitat for the elusive Snow Leopard, Tibetan Wolf and Brown Bear.', NULL, NULL, NULL, '4 Days', 12000.00, 'north india/hemis-national-park-jammu-kashmir.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(94, 'North India', 'Uttar Pradesh', 'Wildlife', 'Lakhimpur', 'Dudhwa Tiger Reserve', 'The only place in India where both tigers and rhinos roam â€” Dudhwa National Park in pristine terai grasslands and forests.', NULL, NULL, NULL, '3 Days', 7200.00, 'north india/dudhwa-national-park-uttar-pardesh.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(95, 'North India', 'Himachal Pradesh', 'Wildlife', 'Kullu', 'Great Himalayan National Park', 'UNESCO World Heritage â€” Great Himalayan National Park in Kullu, home to Snow Leopard, Western Tragopan and Himalayan Brown Bear.', NULL, NULL, NULL, '4 Days', 11000.00, 'north india/himalayn-national-park-himachal-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(96, 'North India', 'Himachal Pradesh', 'Wildlife', 'Spiti', 'Pin Valley National Park Spiti', 'Explore Pin Valley National Park â€” a cold desert national park in Spiti Valley, habitat of the Snow Leopard and Siberian Ibex.', NULL, NULL, NULL, '4 Days', 14000.00, 'north india/pin-valley-national-park-himachal-pradesh.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(97, 'North India', 'Haryana', 'Wildlife', 'Morni Hills', 'Kalesar National Park Haryana', 'Discover Kalesar National Park in Haryana\'s Shivalik foothills â€” dense sal forests, elephants, leopards and the ancient Kalesar temple.', NULL, NULL, NULL, '2 Days', 4500.00, 'north india/kalesar-national-park-haryana.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(98, 'North India', 'Punjab', 'Wildlife', 'Harike', 'Harike Wetland Bird Sanctuary', 'The largest wetland in North India â€” Harike Bird Sanctuary at the Beas-Sutlej confluence, hosting thousands of migratory birds.', NULL, NULL, NULL, '1 Day', 1500.00, 'north india/harike-wetland-and-bird-sanctuary-punjab.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(99, 'North India', 'Haryana', 'Wildlife', 'Sultanpur', 'Sultanpur Bird Sanctuary Haryana', 'UNESCO Ramsar site â€” Sultanpur National Park near Gurgaon hosts 250+ bird species including Sarus Cranes and flamingos.', NULL, NULL, NULL, '1 Day', 1200.00, 'north india/sultanpur-bird-sanctuary-haryana.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(100, 'North India', 'Himachal Pradesh', 'Natural Beauty', 'Manali', 'Manali Himalayan Retreat', 'Adventure capital of North India â€” Manali offers Rohtang Pass, Solang Valley, river rafting, paragliding and the Hadimba Temple.', NULL, NULL, NULL, '4 Days', 8500.00, 'north india/manali-himachal-pradeshjpg.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(101, 'North India', 'Himachal Pradesh', 'Natural Beauty', 'Shimla', 'Shimla Queen of Hill Stations', 'The colonial charm of Shimla â€” Mall Road, Christ Church, Jakhu Temple and the toy train from Kalka (UNESCO heritage).', NULL, NULL, NULL, '3 Days', 6500.00, 'north india/shimla-himachal-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(102, 'North India', 'Uttarakhand', 'Natural Beauty', 'Chamoli', 'Valley of Flowers Uttarakhand', 'UNESCO World Heritage â€” the Valley of Flowers in Uttarakhand bursts with hundreds of alpine wildflower species set against Himalayan glaciers.', NULL, NULL, NULL, '5 Days', 14000.00, 'north india/valley-of-flowers-uttarakhand.avif', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(103, 'North India', 'Jammu & Kashmir', 'Natural Beauty', 'Gulmarg', 'Gulmarg Ski Cable Car', 'Asia\'s highest gondola ride at Gulmarg â€” stunning snow-covered meadows, world-class skiing in winter, trekking in summer.', NULL, NULL, NULL, '3 Days', 9500.00, 'north india/gulmarg-jammu-kashmir.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(104, 'North India', 'Jammu & Kashmir', 'Natural Beauty', 'Pahalgam', 'Pahalgam Kashmir Valley', 'The Valley of Shepherds â€” Pahalgam with its Lidder River, Betab Valley, Aru meadows and the scenic Baisaran called Mini Switzerland.', NULL, NULL, NULL, '4 Days', 10500.00, 'north india/pahalgam-kashmir.avif', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(105, 'North India', 'Himachal Pradesh', 'Natural Beauty', 'Kullu', 'Kullu Valley Himachal Pradesh', 'The Valley of Gods â€” Kullu Valley with its apple orchards, River Beas and the world-famous Kullu Dussehra festival in October.', NULL, NULL, NULL, '3 Days', 6800.00, 'north india/kullu-valley-himachal-pradesh.avif', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(106, 'North India', 'Uttarakhand', 'Natural Beauty', 'Mussoorie', 'Mussoorie Queen of Hills', 'The Queen of Hill Stations â€” Mussoorie with Kempty Falls, Gun Hill, Landour Cantonment and the charming Mall Road.', NULL, NULL, NULL, '3 Days', 5800.00, 'north india/mussoorie-uttarakhand.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(107, 'North India', 'Uttarakhand', 'Natural Beauty', 'Rishikesh', 'Rishikesh Yoga Adventure Capital', 'The Yoga Capital of the World â€” Rishikesh with white-water rafting on the Ganga, bungee jumping, Beatles Ashram and Ganga aarti.', NULL, NULL, NULL, '3 Days', 5500.00, 'north india/rishikesh-uttarakhand.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(108, 'North India', 'Uttarakhand', 'Natural Beauty', 'Nainital', 'Nainital Kumaon Hills Retreat', 'The lake district of India â€” Nainital with its emerald lake, Snow View Point cable car, Eco Cave Gardens and Jim Corbett nearby.', NULL, NULL, NULL, '3 Days', 5800.00, 'north india/nainital-uttarakhand.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(109, 'North India', 'Uttar Pradesh', 'Culture & Festivals', 'Varanasi', 'Varanasi Ganga Aarti Ghats', 'The spiritual heart of India â€” witness the breathtaking Ganga Aarti at Dashashwamedh Ghat and take a sunrise boat ride.', NULL, NULL, NULL, '3 Days', 5500.00, 'north india/ganga-aarti-varanasi-uttar-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(110, 'North India', 'Punjab', 'Culture & Festivals', 'Amritsar', 'Punjab Bhangra Folk Culture', 'Immerse in vibrant Punjabi culture â€” Bhangra and Giddha dance performances, Punjabi folk music and the Amritsar heritage walk.', NULL, NULL, NULL, '3 Days', 5200.00, 'north india/bhangra-punjab.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(111, 'North India', 'Himachal Pradesh', 'Culture & Festivals', 'Kullu', 'Kullu Dussehra Festival Tour', 'The International Kullu Dussehra â€” a unique 7-day festival where 300 deities come together for a spectacular celebration.', NULL, NULL, NULL, '4 Days', 7500.00, 'north india/kullu-dussehra-festival-himachal-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(112, 'North India', 'Punjab', 'Culture & Festivals', 'Ludhiana', 'Lohri Festival Punjab', 'Experience the vibrant Lohri festival â€” bonfires, bhangra, giddha, traditional foods and the joyous winter harvest celebration.', NULL, NULL, NULL, '2 Days', 3800.00, 'north india/lohri-punjab.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(113, 'North India', 'Uttar Pradesh', 'Culture & Festivals', 'Lucknow', 'Kathak Dance Lucknow Nawabi', 'The city of Nawabs â€” Lucknow\'s Kathak performances, Bara Imambara, chikankari embroidery and Awadhi kebabs and biryani.', NULL, NULL, NULL, '3 Days', 5500.00, 'north india/kathak-dance-uttar-pradesh.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(114, 'North India', 'Delhi', 'Culture & Festivals', 'Delhi', 'Delhi Haat Craft Culture Fair', 'Explore Dilli Haat â€” a permanent crafts bazaar showcasing artisans from every Indian state, with folk performances and regional cuisines.', NULL, NULL, NULL, '1 Day', 1500.00, 'north india/dill-haat-delhi.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(115, 'North India', 'Punjab', 'Culture & Festivals', 'Ludhiana', 'Punjabi Folk Music Experience', 'Experience the soul of Punjab â€” folk music sessions featuring the tumbi, algoza and dhol with local artists in heartland Punjab.', NULL, NULL, NULL, '2 Days', 3200.00, 'north india/punjabi-folk-music-punjab.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(116, 'North India', 'Punjab', 'Culture & Festivals', 'Chandigarh', 'Giddha Dance Punjab Festival', 'Witness Giddha â€” the vibrant women\'s folk dance of Punjab with colourful bolis, synchronized clapping and joyous celebration.', NULL, NULL, NULL, '2 Days', 3500.00, 'north india/giddha-dance-punjab.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(117, 'North India', 'Himachal Pradesh', 'Culture & Festivals', 'Shimla', 'Nati Dance Himachal Pradesh', 'Experience the Nati â€” Himachal Pradesh\'s traditional folk dance, recognized as the world\'s largest folk dance by Guinness World Records.', NULL, NULL, NULL, '2 Days', 3500.00, 'north india/nati-dance-himachal-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(118, 'North India', 'Himachal Pradesh', 'Mountains', 'Spiti', 'Spiti Valley Cold Desert', 'The world between heaven and earth â€” Spiti Valley at 3,800m elevation with Buddhist monasteries and the rare Snow Leopard.', NULL, NULL, NULL, '6 Days', 18000.00, 'north india/spitil-valley-himachal-pradesh.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(119, 'North India', 'Uttarakhand', 'Mountains', 'Rishikesh', 'Rishikesh Adventure River Camp', 'Camp on the sandy banks of the Ganga in Rishikesh â€” white water rafting, cliff jumping, kayaking and yoga by the river.', NULL, NULL, NULL, '3 Days', 6000.00, 'north india/rishikesh-uttarakhand.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(120, 'North India', 'Punjab', 'Mountains', 'Anandpur Sahib', 'Anandpur Sahib Hills Punjab', 'Visit the holy city of Anandpur Sahib in the Shivalik foothills â€” birthplace of the Khalsa with the Virasat-e-Khalsa museum.', NULL, NULL, NULL, '2 Days', 3200.00, 'north india/anandpur-sahib-hills-punjab.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(121, 'South India', 'Andhra Pradesh', 'Ancient Temples', 'Tirupati', 'Tirupati Balaji Pilgrimage', 'The most visited religious site in the world â€” Sri Venkateswara Temple at Tirupati, a deeply sacred Vaishnava pilgrimage in the Tirumala Hills.', NULL, NULL, NULL, '2 Days', 3500.00, 'south india/tirupati-balaji-temple_andhra-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(122, 'South India', 'Tamil Nadu', 'Ancient Temples', 'Madurai', 'Meenakshi Amman Temple Madurai', 'Explore the magnificent Meenakshi Amman Temple â€” a Dravidian architectural masterpiece with 14 towering gopurams and thousands of sculptures.', NULL, NULL, NULL, '2 Days', 3200.00, 'south india/meenakshi-amman-temple_tamil-nadu.-jpg.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(123, 'South India', 'Tamil Nadu', 'Ancient Temples', 'Thanjavur', 'Brihadeeswarar Temple Thanjavur', 'UNESCO World Heritage â€” the 1000-year-old Brihadeeswarar Temple with its 66-metre vimana tower, an architectural marvel of the Chola Empire.', NULL, NULL, NULL, '2 Days', 2800.00, 'south india/brihadeeswarar-temple_tamilnadu.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(124, 'South India', 'Karnataka', 'Ancient Temples', 'Hampi', 'Hampi Virupaksha Temple Ruins', 'Explore the UNESCO Hampi ruins â€” the Virupaksha Temple still active after 700 years, surrounded by boulder-strewn landscapes.', NULL, NULL, NULL, '3 Days', 5500.00, 'south india/virupaksha_temple-hampi_karnataka.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(125, 'South India', 'Karnataka', 'Ancient Temples', 'Murudeshwar', 'Murudeshwar Temple Beach', 'Visit the colossal 20-storey Shiva statue at Murudeshwar on the Arabian Sea coast. The temple on a small hill surrounded by turquoise waters.', NULL, NULL, NULL, '2 Days', 3800.00, 'south india/murudeshwar-temple_karnataka.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(126, 'South India', 'Kerala', 'Ancient Temples', 'Sabarimala', 'Sabarimala Ayyappa Pilgrimage', 'The sacred Sabarimala Ayyappa Temple in Kerala\'s Western Ghats â€” one of the world\'s largest annual pilgrimages attracting millions.', NULL, NULL, NULL, '3 Days', 4500.00, 'south india/sabarimala-ayyappa-temple_kerala.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(127, 'South India', 'Kerala', 'Ancient Temples', 'Guruvayur', 'Guruvayur Krishna Temple', 'Visit the Guruvayur Sri Krishna Temple â€” the largest temple in Kerala and one of the most important Vaishnava temples in South India.', NULL, NULL, NULL, '2 Days', 3000.00, 'south india/guruvayur_temple_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(128, 'South India', 'Andhra Pradesh', 'Ancient Temples', 'Vijayawada', 'Kanakadurga Temple Vijayawada', 'Seek blessings at the powerful Kanakadurga Temple atop Indrakeeladri Hill in Vijayawada, on the banks of the Krishna River.', NULL, NULL, NULL, '1 Day', 1800.00, 'south india/kanakadurga-temple_andhra-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(129, 'South India', 'Tamil Nadu', 'Ancient Temples', 'Rameswaram', 'Rameswaram Pilgrimage Tour', 'One of the 12 Jyotirlingas â€” the Ramanathaswamy Temple in Rameswaram has the longest temple corridor in India.', NULL, NULL, NULL, '2 Days', 3200.00, 'south india/ramanathaswamy-temple-rameswaram_tamil-nadu.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(130, 'South India', 'Andhra Pradesh', 'Ancient Temples', 'Lepakshi', 'Lepakshi Temple Heritage Tour', 'Discover the 16th-century Veerabhadra Temple at Lepakshi â€” famous for its suspended pillar, giant Nandi statue and Vijayanagara frescoes.', NULL, NULL, NULL, '1 Day', 1600.00, 'south india/lepakshi-temple_andhra-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(131, 'South India', 'Karnataka', 'Historical Places', 'Hampi', 'Hampi UNESCO World Heritage', 'Explore the UNESCO-listed ruins of Vijayanagara Empire â€” Hampi\'s stunning temples, royal enclosures and boulder landscapes.', NULL, NULL, NULL, '3 Days', 5500.00, 'south india/hampi-unesco_karnataka.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(132, 'South India', 'Telangana', 'Historical Places', 'Hyderabad', 'Golconda Fort Hyderabad Heritage', 'Discover the magnificent Golconda Fort â€” once home to the Kohinoor diamond, with its remarkable acoustic system and sweeping views.', NULL, NULL, NULL, '2 Days', 3800.00, 'south india/golconda-fort-hyderabad-telangana.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(133, 'South India', 'Telangana', 'Historical Places', 'Hyderabad', 'Hyderabad Old City Charminar', 'Explore the iconic Charminar â€” visit Laad Bazaar for bangles, taste authentic Hyderabadi biryani and explore Qutb Shahi tombs.', NULL, NULL, NULL, '2 Days', 3500.00, 'south india/charminar-mosque_telangana-hyderbad.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37');
INSERT INTO `packages` (`id`, `region`, `state`, `place_category`, `place_name`, `package_name`, `description`, `highlights`, `inclusions`, `exclusions`, `duration`, `price`, `image`, `image2`, `image3`, `image4`, `image5`, `status`, `created_at`) VALUES
(134, 'South India', 'Karnataka', 'Historical Places', 'Mysore', 'Mysore Palace Heritage Tour', 'Visit the grand Mysore Palace â€” one of India\'s most visited monuments. The illuminated palace during Dasara is a truly magical sight.', NULL, NULL, NULL, '2 Days', 3800.00, 'south india/maharajahs-palace-in-mysore_karnataka.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(135, 'South India', 'Tamil Nadu', 'Historical Places', 'Mahabalipuram', 'Mahabalipuram Shore Temple Tour', 'UNESCO World Heritage â€” the 7th-century Shore Temple and rock-cut sculptures of Mahabalipuram, masterpieces of Pallava art.', NULL, NULL, NULL, '1 Day', 1800.00, 'south india/group-of-monuments-at-mahabalipuram_tamil-nadu.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(136, 'South India', 'Kerala', 'Historical Places', 'Kasaragod', 'Bekal Fort Kerala', 'Kerala\'s largest fort â€” Bekal Fort built in the 17th century, dramatically positioned on a headland with the Arabian Sea on three sides.', NULL, NULL, NULL, '1 Day', 1500.00, 'south india/bekal-fort_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(137, 'South India', 'Karnataka', 'Historical Places', 'Bijapur', 'Gol Gumbaz Bijapur', 'Visit Gol Gumbaz â€” the world\'s second largest dome, the mausoleum of Mohammed Adil Shah with a famous whispering gallery.', NULL, NULL, NULL, '1 Day', 1400.00, 'south india/gol-gumbaz_karnataka.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(138, 'South India', 'Andhra Pradesh', 'Historical Places', 'Gandikota', 'Gandikota Grand Canyon of India', 'Explore the dramatic Gandikota Fort perched above the Penna River gorge â€” called India\'s Grand Canyon for its stunning ravine landscapes.', NULL, NULL, NULL, '2 Days', 3200.00, 'south india/gandikota-fort_andhra-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(139, 'South India', 'Kerala', 'Coastal Getaways', 'Alleppey', 'Alleppey Houseboat Cruise', 'Float through the emerald backwaters of Alleppey on a traditional Kerala houseboat â€” paddy fields, coconut groves and tranquil lagoons.', NULL, NULL, NULL, '3 Days', 8500.00, 'south india/alleppey_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(140, 'South India', 'Kerala', 'Coastal Getaways', 'Trivandrum', 'Kovalam Beach Kerala', 'Relax on the crescent-shaped Kovalam Beach near Trivandrum â€” lighthouse views, Ayurvedic spas and the calm Arabian Sea.', NULL, NULL, NULL, '3 Days', 5500.00, 'south india/kovalam_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(141, 'South India', 'Karnataka', 'Coastal Getaways', 'Gokarna', 'Gokarna Beach Retreat', 'The unspoiled alternative to Goa â€” Gokarna\'s secluded Om Beach, Half Moon Beach and the sacred Mahabaleshwar Temple.', NULL, NULL, NULL, '3 Days', 4800.00, 'south india/gokarna_karnataka.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(142, 'South India', 'Kerala', 'Coastal Getaways', 'Varkala', 'Varkala Cliff Beach Kerala', 'Perched on dramatic red laterite cliffs â€” Varkala is Kerala\'s most scenic beach with cliff cafes and breathtaking sunsets.', NULL, NULL, NULL, '3 Days', 5200.00, 'south india/varkala_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(143, 'South India', 'Andhra Pradesh', 'Coastal Getaways', 'Visakhapatnam', 'Vizag Beach City Tour', 'Explore Visakhapatnam â€” Rishikonda Beach, submarine museum, Araku Valley daytrip and the picturesque Dolphin\'s Nose viewpoint.', NULL, NULL, NULL, '3 Days', 4500.00, 'south india/visakhapatnam_andhra-pradesh.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(144, 'South India', 'Tamil Nadu', 'Coastal Getaways', 'Kanyakumari', 'Kanyakumari Sunrise Tour', 'Stand where three seas meet at India\'s southernmost tip â€” watch the unique sunrise and sunset, visit Vivekananda Rock Memorial.', NULL, NULL, NULL, '2 Days', 3500.00, 'south india/kanyakumari-coastal-getaways_tamilnadu.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(145, 'South India', 'Kerala', 'Wildlife', 'Thekkady', 'Periyar Tiger Reserve Kerala', 'Cruise on Periyar Lake surrounded by dense forests watching elephants, tigers and bison â€” one of South India\'s finest wildlife sanctuaries.', NULL, NULL, NULL, '3 Days', 6500.00, 'south india/periyar-tiger-reserve-sanctuary_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(146, 'South India', 'Karnataka', 'Wildlife', 'Mysore', 'Bandipur National Park Safari', 'Part of the Nilgiri Biosphere, Bandipur is Karnataka\'s premier tiger reserve â€” jeep safaris through teak forests spotting tigers.', NULL, NULL, NULL, '2 Days', 5500.00, 'south india/bandipur-national-park_karnataka.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(147, 'South India', 'Karnataka', 'Wildlife', 'Coorg', 'Nagarhole Tiger Reserve Safari', 'Kabini Lake safaris at sunset, with elephants bathing, leopards and diverse birdlife in this stunning backwater setting.', NULL, NULL, NULL, '3 Days', 7200.00, 'south india/nagarhole-national-park_karnataka.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(148, 'South India', 'Tamil Nadu', 'Wildlife', 'Ooty', 'Mudumalai National Park Ooty', 'Located at the crossroads of three states, Mudumalai is a haven for elephants, tigers and gaur in the shadow of the Nilgiris.', NULL, NULL, NULL, '2 Days', 4800.00, 'south india/mudumalai-national-park-near-ooty_tamil-nadu.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(149, 'South India', 'Kerala', 'Wildlife', 'Palakkad', 'Silent Valley National Park Kerala', 'One of the last undisturbed tropical rainforests in India â€” Silent Valley\'s dense shola forests and rare lion-tailed macaque.', NULL, NULL, NULL, '2 Days', 5200.00, 'south india/silent-valley-national-park_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(150, 'South India', 'Kerala', 'Natural Beauty', 'Munnar', 'Munnar Tea Hills Retreat', 'Escape to the emerald tea gardens of Munnar â€” rolling hills, Eravikulam National Park and spectacular sunrise from Rajamala Hills.', NULL, NULL, NULL, '3 Days', 6500.00, 'south india/munnar-hills_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(151, 'South India', 'Kerala', 'Natural Beauty', 'Thrissur', 'Athirappilly Waterfalls Kerala', 'Visit the magnificent Athirappilly Falls â€” the Niagara of India, crashing 80 feet through dense tropical forest.', NULL, NULL, NULL, '2 Days', 4200.00, 'south india/athirappilly-waterfalls_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(152, 'South India', 'Tamil Nadu', 'Natural Beauty', 'Ooty', 'Ooty Nilgiri Hills Retreat', 'The Queen of Hill Stations â€” Ooty offers botanical gardens, Doddabetta Peak, toy train rides and cool misty air.', NULL, NULL, NULL, '3 Days', 5500.00, 'south india/ooty-waterfalls_tamil-nadu.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(153, 'South India', 'Andhra Pradesh', 'Natural Beauty', 'Araku', 'Araku Valley Coffee Trail', 'Take the scenic train journey to Araku Valley â€” verdant tribal hill country known for organic coffee plantations and Borra Caves.', NULL, NULL, NULL, '3 Days', 5800.00, 'south india/araku-valley_andhra-pradesh.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(154, 'South India', 'Tamil Nadu', 'Natural Beauty', 'Kodaikanal', 'Kodaikanal Princess of Hill Stations', 'Kodaikanal sits at 2,133m â€” famous for star-shaped lake, Silver Cascade Falls, Coaker\'s Walk and rare Kurinji flowers.', NULL, NULL, NULL, '3 Days', 5200.00, 'south india/kodaikanal_tamil-nadu.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(155, 'South India', 'Kerala', 'Natural Beauty', 'Kottayam', 'Vembanad Lake Backwater Tour', 'Kerala\'s longest lake â€” explore Vembanad through boat rides, snake boat races and the unique Kumarakom Bird Sanctuary.', NULL, NULL, NULL, '2 Days', 4800.00, 'south india/vembanad-lake_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(156, 'South India', 'Kerala', 'Culture & Festivals', 'Kochi', 'Kerala Onam Festival Experience', 'Experience Kerala\'s biggest festival â€” Onam with its grand Pookalam flower carpets, snake boat races and traditional Onam sadya feast.', NULL, NULL, NULL, '3 Days', 6800.00, 'south india/onam-festival_kerala-.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(157, 'South India', 'Kerala', 'Culture & Festivals', 'Kochi', 'Kerala Kathakali Cultural Tour', 'Watch the mesmerizing Kathakali dance-drama and Kalaripayattu martial arts demo â€” a deep dive into Kerala\'s classical arts.', NULL, NULL, NULL, '2 Days', 4500.00, 'south india/kathakali_dance_performing_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(158, 'South India', 'Karnataka', 'Culture & Festivals', 'Mysore', 'Mysore Dasara Festival Tour', 'Witness the grandeur of Mysore Dasara â€” 10 days of cultural events culminating in a magnificent royal procession of caparisoned elephants.', NULL, NULL, NULL, '3 Days', 6500.00, 'south india/mysore-dasara_karnataka.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(159, 'South India', 'Tamil Nadu', 'Culture & Festivals', 'Madurai', 'Pongal Festival Tamil Nadu', 'Celebrate Pongal â€” Tamil Nadu\'s harvest festival with traditional Kolam art, Jallikattu and the spirit of rural Tamil culture.', NULL, NULL, NULL, '3 Days', 5500.00, 'south india/pongal-festival_tamil-nadu.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(160, 'South India', 'Tamil Nadu', 'Culture & Festivals', 'Chennai', 'Chennai Classical Dance Festival', 'Experience Bharatnatyam performances at the Chennai December Music Season â€” the world\'s largest classical music festival.', NULL, NULL, NULL, '3 Days', 5800.00, 'south india/bharatnatyam-dance_tamil-nadu.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(161, 'South India', 'Kerala', 'Mountains', 'Munnar', 'Western Ghats Kerala Trekking', 'Trek through the UNESCO Western Ghats â€” Kerala\'s mountain chain, a global biodiversity hotspot with shola forests and endemic wildlife.', NULL, NULL, NULL, '3 Days', 6500.00, 'south india/western-ghats_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(162, 'South India', 'Tamil Nadu', 'Mountains', 'Ooty', 'Nilgiri Hills Trekking Tour', 'Trek the spectacular Nilgiri Hills â€” Doddabetta Peak, unique grasslands and the iconic toy train through the Blue Mountains.', NULL, NULL, NULL, '3 Days', 5500.00, 'south india/nilgiri-hills_tamil-nadu.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(163, 'South India', 'Kerala', 'Mountains', 'Wayanad', 'Wayanad Hills Caves Trek', 'Explore the misty Wayanad hills â€” Edakkal Caves with prehistoric drawings, Chembra Peak trek and lush coffee and tea plantations.', NULL, NULL, NULL, '3 Days', 5800.00, 'south india/wayanad-hills_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(164, 'South India', 'Tamil Nadu', 'Mountains', 'Dindigul', 'Palani Hills Tamil Nadu', 'Visit the sacred Palani hills â€” home to the Murugan temple and scenic trekking routes through rocky terrain and dense forests.', NULL, NULL, NULL, '2 Days', 3800.00, 'south india/palani_hills_mountains.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(165, 'South India', 'Tamil Nadu', 'Beaches', 'Chennai', 'Marina Beach Chennai', 'Stroll the world\'s second longest beach â€” Marina Beach in Chennai. Sunrise walks, fresh sundal snacks and sand sculptures.', NULL, NULL, NULL, '1 Day', 1200.00, 'south india/marina-beach_tamil-nadu.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(166, 'South India', 'Kerala', 'Beaches', 'Varkala', 'Varkala Beach Cliff Walk', 'Kerala\'s most scenic beach atop red laterite cliffs â€” sea-facing restaurants, Ayurvedic massage centres and the sacred Papanasam beach.', NULL, NULL, NULL, '2 Days', 4000.00, 'south india/varkala-beach_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(167, 'South India', 'Kerala', 'Beaches', 'Alleppey', 'Marari Beach Kerala', 'One of Kerala\'s hidden beach gems â€” Marari Beach near Alleppey with palm trees, fishing villages and pristine sand.', NULL, NULL, NULL, '3 Days', 5500.00, 'south india/marari_beach_kerala.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(168, 'South India', 'Karnataka', 'Beaches', 'Gokarna', 'Om Beach Gokarna Trek', 'Trek the Om Beach in Gokarna â€” naturally shaped like the OM symbol, secluded from crowds with dolphin spotting and cliff views.', NULL, NULL, NULL, '2 Days', 3800.00, 'south india/om-beach_karnataka.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(169, 'South India', 'Karnataka', 'Beaches', 'Gokarna', 'Kudle Beach Gokarna Retreat', 'Unwind at the serene Kudle Beach in Gokarna â€” a bohemian paradise with beachside yoga, fresh seafood and spectacular sunsets.', NULL, NULL, NULL, '3 Days', 4500.00, 'south india/kudle-beach_karnataka.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(170, 'East India', 'West Bengal', 'Ancient Temples', 'Kolkata', 'Dakshineswar Kali Temple', 'The iconic Dakshineswar Kali Temple on the Hooghly River â€” the temple of Sri Ramakrishna Paramahansa, a major pilgrimage site.', NULL, NULL, NULL, '1 Day', 1200.00, 'east india/dakshineswar-kali-temple-west-bengal.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(171, 'East India', 'Assam', 'Ancient Temples', 'Guwahati', 'Kamakhya Temple Guwahati', 'One of India\'s most powerful Shakti Peethas atop Nilachal Hill, famous for the Ambubachi Mela and tantra traditions.', NULL, NULL, NULL, '2 Days', 3500.00, 'east india/kamakhya-temple-dispur-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(172, 'East India', 'Odisha', 'Ancient Temples', 'Puri', 'Jagannath Temple Puri', 'The sacred Jagannath Temple in Puri â€” one of the Char Dhams, home of the famous Rath Yatra chariot festival attracting millions.', NULL, NULL, NULL, '2 Days', 3000.00, 'east india/jagannath-temple-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(173, 'East India', 'Odisha', 'Ancient Temples', 'Bhubaneswar', 'Lingaraj Temple Bhubaneswar', 'The grand 11th-century Lingaraj Temple â€” a marvel of Kalinga architecture in Bhubaneswar, the City of Temples.', NULL, NULL, NULL, '2 Days', 3200.00, 'east india/lingaraj-temple-bhubaneswar-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(174, 'East India', 'Odisha', 'Ancient Temples', 'Konark', 'Konark Sun Temple Odisha', 'UNESCO World Heritage â€” the 13th-century Sun Temple at Konark, designed as a colossal chariot with 24 intricately carved stone wheels.', NULL, NULL, NULL, '1 Day', 1800.00, 'east india/konark-sun-temple-odisha.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(175, 'East India', 'Bihar', 'Ancient Temples', 'Bodh Gaya', 'Mahabodhi Temple Bodh Gaya', 'UNESCO World Heritage â€” the Mahabodhi Temple where the Buddha attained enlightenment under the sacred Bodhi Tree.', NULL, NULL, NULL, '2 Days', 3800.00, 'east india/mahabodhi-temple-bihar.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(176, 'East India', 'Bihar', 'Ancient Temples', 'Gaya', 'Vishnupad Temple Gaya', 'The sacred Vishnupad Temple in Gaya â€” built around the footprint of Lord Vishnu, a major Hindu pilgrimage site on the Falgu River.', NULL, NULL, NULL, '1 Day', 1500.00, 'east india/vishnupad-temple-bihar.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(177, 'East India', 'Bihar', 'Ancient Temples', 'Rohtas', 'Mundeshwari Devi Temple Bihar', 'One of the oldest functional temples in India â€” the 8th-century Mundeshwari Devi Temple in Rohtas.', NULL, NULL, NULL, '2 Days', 2800.00, 'east india/mundeshwari-devi-temple-bihar.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(178, 'East India', 'Assam', 'Ancient Temples', 'Guwahati', 'Umananda Temple Peacock Island', 'The Umananda Temple on Peacock Island in the Brahmaputra â€” one of the world\'s smallest inhabited river islands.', NULL, NULL, NULL, '1 Day', 1500.00, 'east india/umananda-temple-assam.png', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(179, 'East India', 'Assam', 'Ancient Temples', 'Hajo', 'Hagriva Madhava Temple Assam', 'One of Assam\'s most revered Vaishnava shrines â€” where Lord Vishnu is believed to have appeared as Hayagriva.', NULL, NULL, NULL, '1 Day', 1400.00, 'east india/hagriva-madhava-temple-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(180, 'East India', 'Assam', 'Ancient Temples', 'Guwahati', 'Sukreswar Devalaya Temple Assam', 'An 18th-century Shiva temple on the Brahmaputra banks in Guwahati with traditional Assamese architecture.', NULL, NULL, NULL, '1 Day', 1200.00, 'east india/sukreswar-devalaya-temple-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(181, 'East India', 'West Bengal', 'Ancient Temples', 'Birbhum', 'Tarapith Temple Bengal', 'A major Shakti Peeth dedicated to Goddess Tara in Birbhum, famous for its tantric traditions.', NULL, NULL, NULL, '2 Days', 2500.00, 'east india/tarapith-temple-tarapith-birbhum-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(182, 'East India', 'West Bengal', 'Ancient Temples', 'Kolkata', 'Kalighat Kali Temple Kolkata', 'One of the 51 Shakti Peethas of Hinduism in South Kolkata, dedicated to Goddess Kali.', NULL, NULL, NULL, '1 Day', 1000.00, 'east india/kalighat-kali-temple-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(183, 'East India', 'Odisha', 'Ancient Temples', 'Bhubaneswar', 'Mukteshwar Temple Bhubaneswar', 'A 10th-century Shiva temple â€” one of the finest examples of Kalinga architectural style.', NULL, NULL, NULL, '1 Day', 1500.00, 'east india/mukteshwar-temple-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(184, 'East India', 'Sikkim', 'Ancient Temples', 'Gangtok', 'Rumtek Monastery Sikkim', 'The largest monastery in Sikkim and one of the most important centres of Tibetan Buddhism.', NULL, NULL, NULL, '2 Days', 4200.00, 'east india/rumtek-monastery-sikkim.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(185, 'East India', 'Sikkim', 'Ancient Temples', 'Pelling', 'Pemayangtse Monastery Sikkim', 'One of the oldest Nyingmapa monasteries in Sikkim with a seven-tiered model of Guru Rinpoche\'s heavenly palace.', NULL, NULL, NULL, '2 Days', 4500.00, 'east india/pemayangtse-monastery-sikkim.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(186, 'East India', 'Bihar', 'Ancient Temples', 'Kaimur', 'Kandaha Surya Dev Temple Bihar', 'An ancient Sun temple in Kaimur with unique architectural elements dating to the Pala period.', NULL, NULL, NULL, '1 Day', 1200.00, 'east india/kandaha-surya-dev-temple-bihar.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(187, 'East India', 'Sikkim', 'Ancient Temples', 'West Sikkim', 'Kirateshwar Mahadev Temple Sikkim', 'A Shiva temple on the Rangit River banks in West Sikkim amid lush forests and serene surroundings.', NULL, NULL, NULL, '1 Day', 2000.00, 'east india/kirateshwar-mahadev-temple-sikkim.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(188, 'East India', 'Assam', 'Ancient Temples', 'Sibsagar', 'Koncheswar Mahadev Temple Assam', 'An ancient Shiva temple in Assam known for its unique architecture and sacred natural tank.', NULL, NULL, NULL, '1 Day', 1300.00, 'east india/koncheswar-mahadev-temple.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(189, 'East India', 'West Bengal', 'Historical Places', 'Kolkata', 'Victoria Memorial Kolkata', 'The crown jewel of colonial Kolkata â€” the Victoria Memorial built in white Makrana marble with vast museum collections.', NULL, NULL, NULL, '2 Days', 3500.00, 'east india/victoria-memorial-palace-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(190, 'East India', 'Bihar', 'Historical Places', 'Nalanda', 'Nalanda University Ruins Bihar', 'UNESCO World Heritage â€” the ruins of ancient Nalanda University, once the world\'s greatest centre of learning.', NULL, NULL, NULL, '1 Day', 1800.00, 'east india/nalanda-university-ruins-bihar.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(191, 'East India', 'Bihar', 'Historical Places', 'Rajgir', 'Rajgir Bihar Heritage Tour', 'The ancient capital of Magadha with hot springs, cyclopean wall, glass bridge ropeway and Buddhist pilgrimage sites.', NULL, NULL, NULL, '2 Days', 2800.00, 'east india/rajgir-bihar.avif', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(192, 'East India', 'Odisha', 'Historical Places', 'Bhubaneswar', 'Udayagiri Khandagiri Caves Odisha', 'The 2,000-year-old Jain rock-cut caves of Udayagiri and Khandagiri with remarkable ancient carvings.', NULL, NULL, NULL, '1 Day', 1500.00, 'east india/udaygiri-and-khandagiri-caves-odisha.avif', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(193, 'East India', 'Assam', 'Historical Places', 'Sibsagar', 'Talatal Ghar Ahom Palace Assam', 'The underground Talatal Ghar â€” the largest Ahom monument, a 7-storey palace with hidden rooms and tunnels.', NULL, NULL, NULL, '2 Days', 3200.00, 'east india/talatal-ghar-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(194, 'East India', 'Assam', 'Historical Places', 'Sibsagar', 'Rang Ghar Ahom Amphitheatre', 'The royal sports pavilion of the Ahom kingdom â€” one of the earliest amphitheatres in Asia.', NULL, NULL, NULL, '1 Day', 1500.00, 'east india/rang-ghar-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(195, 'East India', 'West Bengal', 'Historical Places', 'Murshidabad', 'Hazarduari Palace Murshidabad', 'The Palace of a Thousand Doors in Murshidabad â€” housing vast Nawabi artifacts and relics.', NULL, NULL, NULL, '2 Days', 3000.00, 'east india/hazarduari-palace-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(196, 'East India', 'Sikkim', 'Historical Places', 'Yuksom', 'Rabdentse Ruins Sikkim', 'The ruins of Sikkim\'s second capital in a forest clearing with spectacular Kanchenjunga views.', NULL, NULL, NULL, '2 Days', 4500.00, 'east india/rabdentse-ruins-sikkim.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(197, 'East India', 'Sikkim', 'Historical Places', 'Gangtok', 'Namgyal Institute Tibetology Sikkim', 'A repository of rare Tibetan manuscripts and thangkas showcasing Sikkim\'s rich Buddhist heritage.', NULL, NULL, NULL, '1 Day', 2000.00, 'east india/namgyal-institute-of-tibetology-gangtok-sikkim.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(198, 'East India', 'Sikkim', 'Historical Places', 'Yuksom', 'Norbugang Coronation Throne Sikkim', 'Where the first Chogyal of Sikkim was crowned in 1641 â€” a sacred site amid ancient chortens and giant trees.', NULL, NULL, NULL, '1 Day', 2500.00, 'east india/sikkim-yuksom-norbugang.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(199, 'East India', 'Assam', 'Historical Places', 'Guwahati', 'Sir Surya Parhar Rock Carvings', 'A rocky hillock near Guwahati with over 1000 rock-cut images of deities from the 9th-13th centuries AD.', NULL, NULL, NULL, '1 Day', 1500.00, 'east india/sir-surya-parhar-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(200, 'East India', 'Sikkim', 'Historical Places', 'Yuksom', 'Dubdi Monastery Oldest Sikkim', 'The oldest monastery in Sikkim built in 1701 â€” a 45-minute trek through rhododendron and magnolia forests.', NULL, NULL, NULL, '2 Days', 3800.00, 'east india/dubdi-monastery-sikkim.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(201, 'East India', 'Odisha', 'Historical Places', 'Konark', 'Konark Temple Heritage Tour', 'Explore the UNESCO Konark Sun Temple complex with its famed chariot wheels and exquisite sculptural panels.', NULL, NULL, NULL, '1 Day', 1800.00, 'east india/konark-temple-odisha.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(202, 'East India', 'Odisha', 'Coastal Getaways', 'Puri', 'Puri Beach Odisha', 'The sacred and scenic Puri Beach with Jagannath Temple, golden sands, sand sculptures and camel rides.', NULL, NULL, NULL, '3 Days', 5500.00, 'east india/puri-beach-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(203, 'East India', 'West Bengal', 'Coastal Getaways', 'Mandarmani', 'Mandarmani Beach West Bengal', 'The longest motorable beach in India near Kolkata with red crabs, casuarina groves and fresh seafood.', NULL, NULL, NULL, '2 Days', 3800.00, 'east india/mandarmani-beach-west-bengal.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(204, 'East India', 'Odisha', 'Coastal Getaways', 'Chandipur', 'Chandipur Vanishing Sea Beach', 'The unique vanishing sea beach where the sea recedes 5km at low tide â€” a natural wonder of Odisha.', NULL, NULL, NULL, '2 Days', 3000.00, 'east india/chandipur-beach-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(205, 'East India', 'Odisha', 'Coastal Getaways', 'Ganjam', 'Gopalpur on Sea Odisha', 'A charming seaside escape with lighthouse, old port atmosphere, casuarina trees and colonial charm.', NULL, NULL, NULL, '2 Days', 3200.00, 'east india/gopalpur-beach-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(206, 'East India', 'Odisha', 'Coastal Getaways', 'Paradip', 'Paradip Beach Coastal Tour', 'A major port town with fishing harbour, Satapada lagoon for dolphin spotting and Chilika Lake trips.', NULL, NULL, NULL, '2 Days', 3000.00, 'east india/paradip-beach-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(207, 'East India', 'West Bengal', 'Coastal Getaways', 'Bakkhali', 'Bakkhali Beach West Bengal', 'A serene less-crowded beach near Kolkata with Henry Island jungle walks, mangroves and fishing harbour.', NULL, NULL, NULL, '2 Days', 3500.00, 'east india/bakkhali-beach-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(208, 'East India', 'West Bengal', 'Coastal Getaways', 'Shankarpur', 'Shankarpur Sea Beach Bengal', 'West Bengal\'s cleanest beach â€” a fishing village retreat with fresh seafood and pristine coastline.', NULL, NULL, NULL, '1 Day', 1800.00, 'east india/shankarpur-sea-beach-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(209, 'East India', 'Odisha', 'Coastal Getaways', 'Puri', 'Kushabhadra River Beach Odisha', 'The scenic meeting of Kushabhadra River and Bay of Bengal â€” famous for Olive Ridley turtle nesting.', NULL, NULL, NULL, '1 Day', 1500.00, 'east india/kushabhadra-river-near-ramchandi-in-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(210, 'East India', 'Assam', 'Wildlife', 'Kaziranga', 'Kaziranga National Park Rhino Safari', 'UNESCO World Heritage â€” Kaziranga has the world\'s highest density of one-horned rhinos and wild buffalo.', NULL, NULL, NULL, '3 Days', 8500.00, 'east india/kaziranga-national-park-assam.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(211, 'East India', 'West Bengal', 'Wildlife', 'Sundarbans', 'Sundarbans Mangrove Tiger Safari', 'The world\'s largest mangrove forest â€” home to the Royal Bengal Tiger swimming between islands in the Bay of Bengal.', NULL, NULL, NULL, '3 Days', 9000.00, 'east india/sundarban-national-park-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:37'),
(212, 'East India', 'Assam', 'Wildlife', 'Manas', 'Manas National Park Assam', 'UNESCO World Heritage at the foot of Bhutan Himalayas, home to tigers, elephants and the golden langur.', NULL, NULL, NULL, '3 Days', 7800.00, 'east india/manas-national-park-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(213, 'East India', 'Odisha', 'Wildlife', 'Baripada', 'Simlipal Tiger Reserve Odisha', 'Odisha\'s largest wildlife sanctuary with waterfalls, melanistic tigers and tribal Santali villages.', NULL, NULL, NULL, '3 Days', 7500.00, 'east india/similipal-tiger-reserve-odisha.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(214, 'East India', 'West Bengal', 'Wildlife', 'Jalpaiguri', 'Jaldapara National Park Bengal', 'One-horned rhinos and elephants in the shadow of Bhutan with elephant safaris through tall grasslands.', NULL, NULL, NULL, '2 Days', 6000.00, 'east india/jaldapara-national-park-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(215, 'East India', 'Odisha', 'Wildlife', 'Bhubaneswar', 'Bhitarkanika National Park Odisha', 'Home to saltwater crocodiles, olive ridley turtles and over 215 bird species in mangrove forests.', NULL, NULL, NULL, '3 Days', 6500.00, 'east india/bhitarkanika-national-park-odisha.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(216, 'East India', 'Sikkim', 'Wildlife', 'Gangtok', 'Khangchendzonga National Park Sikkim', 'UNESCO World Heritage surrounding the world\'s third highest peak, home to snow leopard and red panda.', NULL, NULL, NULL, '4 Days', 12000.00, 'east india/khangchendzonga-national-park-sikkim.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(217, 'East India', 'Bihar', 'Wildlife', 'Valmiki Nagar', 'Valmiki National Park Bihar', 'Bihar\'s only tiger reserve on the Nepal border, home to tigers, leopards and 300+ bird species.', NULL, NULL, NULL, '3 Days', 7200.00, 'east india/valmiki-national-park-bihar.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(218, 'East India', 'West Bengal', 'Natural Beauty', 'Darjeeling', 'Darjeeling Tea Hills Toy Train', 'The Queen of the Hills with UNESCO toy train, Tiger Hill sunrise over Kanchenjunga and tea garden tours.', NULL, NULL, NULL, '4 Days', 8500.00, 'east india/darjeeling-hills-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(219, 'East India', 'Sikkim', 'Natural Beauty', 'Gangtok', 'Tsomgo Lake Nathula Pass Sikkim', 'Drive to glacial Tsomgo Lake at 3,780m and the historic Nathula Pass on the India-China border.', NULL, NULL, NULL, '3 Days', 8000.00, 'east india/tsomgo-lake-sikkim.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(220, 'East India', 'Sikkim', 'Natural Beauty', 'Lachung', 'Yumthang Valley Zero Point Sikkim', 'The Valley of Flowers of Sikkim with rhododendron blooms and Zero Point at 15,000ft elevation.', NULL, NULL, NULL, '4 Days', 12000.00, 'east india/yumthang-valley-sikkim.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(221, 'East India', 'Assam', 'Natural Beauty', 'Majuli', 'Majuli River Island Assam', 'The world\'s largest river island in the Brahmaputra with Vaishnavite monasteries and migratory birds.', NULL, NULL, NULL, '3 Days', 6500.00, 'east india/majuli-island-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(222, 'East India', 'Odisha', 'Natural Beauty', 'Phulbani', 'Daringbadi Hill Station Odisha', 'The Kashmir of Odisha at 915m with coffee plantations, pine forests and the only snowfall point in Odisha.', NULL, NULL, NULL, '3 Days', 5500.00, 'east india/daringbadi-hill-station-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(223, 'East India', 'Sikkim', 'Natural Beauty', 'Pelling', 'Khecheolpalri Sacred Lake Sikkim', 'The wish-fulfilling Khecheolpalri Lake in West Sikkim where leaves never fall on the holy water surface.', NULL, NULL, NULL, '2 Days', 5200.00, 'east india/khecheolpalri-lake-sikkim.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(224, 'East India', 'Assam', 'Natural Beauty', 'Dibrugarh', 'Brahmaputra River Cruise Assam', 'Cruise on one of the world\'s largest rivers through Assam\'s tea gardens, wetlands and river islands.', NULL, NULL, NULL, '3 Days', 6800.00, 'east india/brahmaputra-river-assam.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(225, 'East India', 'Bihar', 'Natural Beauty', 'Nawada', 'Kakolat Waterfall Bihar', 'The majestic Kakolat Waterfall in Nawada â€” a sacred cascade in lush forest perfect for nature lovers.', NULL, NULL, NULL, '1 Day', 1200.00, 'east india/kakolat-waterfall-bihar.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(226, 'East India', 'West Bengal', 'Natural Beauty', 'Mirik', 'Mirik Lake Darjeeling Hills', 'The serene Mirik Lake in the Darjeeling hills with boating, mountain views and orange orchards.', NULL, NULL, NULL, '2 Days', 4500.00, 'east india/mirik-lake-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(227, 'East India', 'Odisha', 'Natural Beauty', 'Cuttack', 'Satkosia Gorge Wildlife Odisha', 'Where Mahanadi cuts through the Eastern Ghats â€” home to crocodiles and 300+ bird species.', NULL, NULL, NULL, '3 Days', 5800.00, 'east india/satkosia-gorge-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(228, 'East India', 'Sikkim', 'Natural Beauty', 'Gangtok', 'Nathula Pass Himalayan Border', 'Drive to Nathula Pass at 4,310m â€” the historic Indo-China trade route with stunning mountain vistas.', NULL, NULL, NULL, '2 Days', 6000.00, 'east india/nathula-pass-sikkim.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(229, 'East India', 'West Bengal', 'Natural Beauty', 'Siliguri', 'Dooars River Forest Bengal', 'The Dooars foothills with tea gardens, rivers, forests and national parks â€” Bengal\'s gateway to Bhutan.', NULL, NULL, NULL, '3 Days', 5500.00, 'east india/dooars-river-.west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(230, 'East India', 'Bihar', 'Natural Beauty', 'Gaya', 'Barabar Hills Ancient Caves Bihar', 'The oldest surviving rock-cut caves in India from the Maurya Empire near Gaya.', NULL, NULL, NULL, '1 Day', 1500.00, 'east india/barabar-hills-bihar.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(231, 'East India', 'West Bengal', 'Culture & Festivals', 'Kolkata', 'Kolkata Durga Puja Festival', 'Experience the world\'s largest festival â€” Kolkata\'s Durga Puja with artistic pandals and illuminations.', NULL, NULL, NULL, '4 Days', 8500.00, 'east india/durga-pooja-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(232, 'East India', 'Assam', 'Culture & Festivals', 'Guwahati', 'Bihu Festival Assam', 'Celebrate Bihu in April with energetic Bihu dance, dhol drumming and Assamese cultural traditions.', NULL, NULL, NULL, '3 Days', 6500.00, 'east india/bihu-festival-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(233, 'East India', 'Odisha', 'Culture & Festivals', 'Puri', 'Puri Rath Yatra Pilgrimage', 'The world\'s greatest chariot festival â€” millions watch the colossal chariots of Lord Jagannath.', NULL, NULL, NULL, '3 Days', 7500.00, 'east india/puri-rath-yatra-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(234, 'East India', 'West Bengal', 'Culture & Festivals', 'Birbhum', 'Baul Folk Music Shantiniketan', 'Mystical Baul folk music in Birbhum â€” visit Tagore\'s Shantiniketan and the Poush Mela fair.', NULL, NULL, NULL, '3 Days', 5800.00, 'east india/baul-folk-music-west-bengal.webp', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(235, 'East India', 'West Bengal', 'Culture & Festivals', 'Birbhum', 'Baul Folk Dance West Bengal', 'Baul performers of Bengal combining Hindu and Sufi traditions in devotional song and ecstatic dance.', NULL, NULL, NULL, '2 Days', 4500.00, 'east india/baul-folk-dance-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(236, 'East India', 'Odisha', 'Culture & Festivals', 'Bhubaneswar', 'Odissi Dance Odisha', 'Odissi â€” one of India\'s eight classical dance forms performed at the Mukteswar Dance Festival.', NULL, NULL, NULL, '3 Days', 5500.00, 'east india/odissi-dance-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(237, 'East India', 'Assam', 'Culture & Festivals', 'Guwahati', 'Assamese Handloom Craft Tour', 'Discover Assam\'s handloom traditions â€” see the making of Muga silk with centuries-old techniques.', NULL, NULL, NULL, '2 Days', 4000.00, 'east india/assamese-handloom-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(238, 'East India', 'Sikkim', 'Mountains', 'Gangtok', 'Kanchenjunga Base Trek Sikkim', 'Trek toward the world\'s third highest peak via Goechala for the closest views of Kanchenjunga.', NULL, NULL, NULL, '7 Days', 22000.00, 'east india/kanchanjangha-range-sikkim.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(239, 'East India', 'West Bengal', 'Mountains', 'Darjeeling', 'Sandakphu Singalila Trek Bengal', 'The highest peak in West Bengal at 3,636m on the Singalila Ridge â€” the four-summits Himalayan view.', NULL, NULL, NULL, '6 Days', 18000.00, 'east india/sandakphu-hills-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(240, 'East India', 'West Bengal', 'Mountains', 'Darjeeling', 'Singalila Hills Trek Bengal', 'Trek through Singalila National Park â€” red panda habitat, rhododendron forests and spectacular views.', NULL, NULL, NULL, '5 Days', 15000.00, 'east india/singalila-hills-west-bengal.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(241, 'East India', 'Assam', 'Mountains', 'Haflong', 'Haflong Hill Station Assam', 'Assam\'s only hill station amidst the North Cachar Hills with Haflong Lake and scenic orchid parks.', NULL, NULL, NULL, '3 Days', 5500.00, 'east india/haflong-hill-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(242, 'East India', 'Sikkim', 'Mountains', 'Pelling', 'Eastern Himalayas Sikkim Panorama', 'Experience the Eastern Himalayas from Pelling â€” Kanchenjunga view, Rabdentse ruins and Pemayangtse.', NULL, NULL, NULL, '4 Days', 10500.00, 'east india/eastern-himalayas-sikkim.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(243, 'East India', 'Assam', 'Mountains', 'Karbi Anglong', 'Karbi Anglong Hills Assam', 'The Karbi Anglong plateau â€” home to the Karbi tribe, dense forests and scenic hill viewpoints.', NULL, NULL, NULL, '3 Days', 5200.00, 'east india/karbi-anglong-hills-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(244, 'East India', 'Odisha', 'Mountains', 'Koraput', 'Gandhamardan Hills Odisha', 'Gandhamardan Hills rich in medicinal plants with the Nrusinghanath Temple and Harishankar shrine.', NULL, NULL, NULL, '2 Days', 4000.00, 'east india/gandhamardan-mountains-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(245, 'East India', 'Assam', 'Mountains', 'Dima Hasao', 'North Cachar Hills Assam', 'Scenic North Cachar Hills home to the Dimasa people, pine forests and stunning landscapes.', NULL, NULL, NULL, '3 Days', 5000.00, 'east india/north-cachar-hills-assam.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(246, 'East India', 'Odisha', 'Mountains', 'Gajapati', 'Mahendragiri Hills Odisha', 'Odisha\'s second highest peak at 1501m with dense forests and the Mahendragiri Mukteswar Temple.', NULL, NULL, NULL, '2 Days', 3800.00, 'east india/mahendragiri-hills-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(247, 'East India', 'Odisha', 'Beaches', 'Konark', 'Chandrabhaga Beach Konark', 'Nestled near the Sun Temple at Konark with clean sands, Magha Saptami fair and Konark Beach Festival.', NULL, NULL, NULL, '2 Days', 3200.00, 'east india/chandrabhaga-beach-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(248, 'East India', 'Odisha', 'Beaches', 'Konark', 'Konark Beach Sunset Experience', 'A complete Konark experience â€” Sun Temple visit followed by sunset at Chandrabhaga golden sands.', NULL, NULL, NULL, '1 Day', 2000.00, 'east india/konark-chandrabhaga-beach-odisha.jpg', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38'),
(249, 'East India', 'West Bengal', 'Beaches', 'Bakkhali', 'Bakkhali Mandarmani Beach Tour', 'West Bengal\'s twin beach gems â€” serene Bakkhali mangrove coast and motorable Mandarmani Beach.', NULL, NULL, NULL, '3 Days', 4500.00, 'east india/mandarmani-beach-west-bengal.png', NULL, NULL, NULL, NULL, 'active', '2026-04-10 12:00:38');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `package_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `rating` tinyint(4) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `review` text NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `package_id` (`package_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_customers_email` (`email`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_packages_region` (`region`),
  ADD KEY `idx_packages_state` (`state`),
  ADD KEY `idx_packages_category` (`place_category`),
  ADD KEY `idx_packages_status` (`status`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `package_id` (`package_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `enquiries`
--
ALTER TABLE `enquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=250;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD CONSTRAINT `enquiries_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
