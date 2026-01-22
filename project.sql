-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 11, 2025 at 06:09 PM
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
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(10) NOT NULL,
  `name` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int(10) NOT NULL,
  `product_name` varchar(20) NOT NULL,
  `product_price` int(10) NOT NULL,
  `product_description` varchar(200) NOT NULL,
  `product_img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `product_name`, `product_price`, `product_description`, `product_img`) VALUES
(4, 'Urban Blaze: Manches', 4000, 'Sneakers', 'https://prod-img.thesouledstore.com/public/theSoul/storage/mobile-cms-media-prod/product-images/Artboard_4_m5i8t26.jpg?format=webp&w=360&dpr=1.5'),
(5, 'Souled: Autumn', 2999, 'Sneakers\r\n\r\n', 'https://prod-img.thesouledstore.com/public/theSoul/storage/mobile-cms-media-prod/product-images/Artboard_6_xrlmtvz.jpg?format=webp&w=360&dpr=1.5'),
(6, 'Fumes: Eclipse', 2799, 'Sneakers', 'https://prod-img.thesouledstore.com/public/theSoul/storage/mobile-cms-media-prod/product-images/tile_4_1_3ncvp8l.jpg?format=webp&w=360&dpr=1.5'),
(7, 'Fumes: Storm', 3000, 'Sneakers', 'https://prod-img.thesouledstore.com/public/theSoul/storage/mobile-cms-media-prod/product-images/tile_2_yENKKbK.jpg?format=webp&w=360&dpr=1.5'),
(8, 'Reverb: Sandstorm', 2999, 'Sneakers', 'https://prod-img.thesouledstore.com/public/theSoul/storage/mobile-cms-media-prod/product-images/tile_3_UfX7Lu4.jpg?format=webp&w=360&dpr=1.5'),
(9, 'Souled: Warhead', 3999, 'Sneakers', 'https://prod-img.thesouledstore.com/public/theSoul/storage/mobile-cms-media-prod/product-images/Artboard_4_2_JtiX6PR.png?format=webp&w=360&dpr=1.5'),
(10, 'Urban Blaze: Athens', 3999, 'Sneakers', 'https://prod-img.thesouledstore.com/public/theSoul/uploads/catalog/product/1745475547_4106929.jpg?format=webp&w=480&dpr=1.5'),
(11, 'Fumes NX: Storm', 4000, 'Sneakers', 'https://prod-img.thesouledstore.com/public/theSoul/storage/mobile-cms-media-prod/product-images/Artboard_6_DnLKUBr.jpg?format=webp&w=360&dpr=1.5'),
(12, 'Nike Air Jordan 1', 5000, 'sneakers', 'https://static.nike.com/a/images/t_PDP_1280_v1/f_auto,q_auto:eco/20547d52-3e1b-4c3d-b917-f0d7e0eb8bdf/custom-nike-air-force-1-low-by-you-shoes.png');

-- --------------------------------------------------------

--
-- Table structure for table `p_order`
--

CREATE TABLE `p_order` (
  `order_id` int(10) NOT NULL,
  `user_id` int(10) DEFAULT NULL,
  `product_nm` varchar(20) NOT NULL,
  `price` int(10) NOT NULL,
  `contact_no` int(10) NOT NULL,
  `address` varchar(30) NOT NULL,
  `city` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `p_order`
--

INSERT INTO `p_order` (`order_id`, `user_id`, `product_nm`, `price`, `contact_no`, `address`, `city`) VALUES
(8, 1, 'Souled: Autumn', 2999, 2147483647, 'rivera spring', 'ahemadabad'),
(20, 3, 'Urban Blaze: Manches', 4000, 787787878, 'pramukh nagar', 'upleta');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(5) NOT NULL,
  `name` varchar(20) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `username`, `password`, `email`) VALUES
(1, 'krish sojitra', 'krish_', 'krish', 'krishsojitra840@gmail.com'),
(3, 'abhi suva', 'abhi_', 'abhi', 'abhi12@gmail.com'),
(4, 'anuj makwana', 'anuj_', 'anuj', 'anuj840@gmail.com'),
(6, 'man vagadiya', 'man_', 'man', 'man12@gmail.com'),
(9, 'prince ambaliya', 'prince_', 'prince', 'prince840@gmail.com'),
(10, 'shubham', 'shubham_', 's123', 'shubham840@gmail.com'),
(11, 'jay', 'jay_', 'jay', 'jay1@gmail.com'),
(12, 'ashwin', 'ashwin', 'abc', 'ashwin@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`,`password`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `p_order`
--
ALTER TABLE `p_order`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `p_order`
--
ALTER TABLE `p_order`
  MODIFY `order_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
