-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 04, 2025 at 06:13 PM
-- Server version: 5.7.36
-- PHP Version: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `finalgreen`
--

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
CREATE TABLE IF NOT EXISTS `product` (
  `product_id` char(36) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`product_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `name`, `description`, `quantity`, `price`, `image`, `category_id`) VALUES
('1', 'banana ', 'Bananas are a delicious and nutritious fruit perfect for snacking.', 1, '1222.00', 'uploads/banana.jpg', 2),
('2', 'red apple', ' Apples are nutritious, providing vitamins and fiber.', 1, '122.00', 'uploads/apple-red.jpg', 2),
('3', 'green apple', ' Apples are nutritious, providing vitamins and fiber.', 1, '222.00', 'uploads/apple-green.jpg', 2),
('4', 'Avocado', 'An avocado is a creamy, nutrient-dense fruit with a mild flavor, popular in dishes like guacamole.', 1, '250.00', 'uploads/avocado.jpg', 2),
('5', 'Grapes', 'Grapes are delicious, juicy fruits that come in various colors and are perfect for snacking.', 1, '500.00', 'uploads/grapes.jpg', 2),
('6', 'Guvava', 'Guava is a tropical fruit known for its sweet flavor, vibrant color, and high vitamin C content.', 1, '400.00', 'uploads/guava.jpg', 2),
('7', 'Delum', 'Fresh delum', 1, '650.00', 'uploads/delum.jpg', 2),
('8', 'Woodapple', 'Fresh woodapple', 1, '150.00', 'uploads/woodapple.jpg', 2),
('9', 'Watermelon', 'fresh watermelon', 1, '450.00', 'uploads/watermelon.jpg', 2),
('10', 'Beef', 'fresh beef', 1, '850.00', 'uploads/6.jpg', 3),
('12', 'Batana', 'fresh batana', 1, '147.00', 'uploads/batana.jpg', 1),
('11', 'Cabbage', 'Cabbage is rich in vitamins C and K, ', 1, '200.00', 'uploads/cabbage.jpg', 1),
('13', 'Brinjals', 'fresh and healthy ', 1, '300.00', 'uploads/brinjals.jpg', 1),
('14', 'Potatoes', 'fresh potatoes for you from the farm', 1, '500.00', 'uploads/potatoes.jpg', 1),
('15', 'bitter Gourd', 'fresh ', 1, '350.00', 'uploads/bitterGourd.jpg', 1),
('16', 'Ash Plantains', 'fresh', 1, '450.00', 'uploads/ashPlantains.jpg', 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
