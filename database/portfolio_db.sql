-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 07, 2026 at 04:32 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portfolio_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Branding'),
(2, 'Web'),
(3, 'Motion'),
(4, 'Trend Forecasting'),
(5, 'Content Strategy'),
(6, 'Editorial Design'),
(7, 'Creative Direction'),
(8, 'Product Concept'),
(9, 'Brand Identity'),
(10, 'Visual Planning');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `last_name` varchar(60) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `first_name` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_messages_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
CREATE TABLE IF NOT EXISTS `projects` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `summary` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `hero_image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `theme` varchar(60) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `overview` text COLLATE utf8mb4_general_ci NOT NULL,
  `client` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `date` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `tools` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `challenge_research` text COLLATE utf8mb4_general_ci NOT NULL,
  `creative_process` text COLLATE utf8mb4_general_ci NOT NULL,
  `process_images` text COLLATE utf8mb4_general_ci NOT NULL,
  `final_solution` text COLLATE utf8mb4_general_ci NOT NULL,
  `solution_images` text COLLATE utf8mb4_general_ci NOT NULL,
  `video_file` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `video_poster` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reflection` text COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_projects_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `user_id`, `title`, `thumbnail`, `summary`, `hero_image`, `tagline`, `theme`, `overview`, `client`, `role`, `date`, `tools`, `challenge_research`, `creative_process`, `process_images`, `final_solution`, `solution_images`, `video_file`, `video_poster`, `url`, `reflection`) VALUES
(1, 1, 'Classic Drink Rebranding - Squeezit', 'portfolio-pic/portfolio-squeezit.webp', 'Revived a classic drink brand with eco-friendly packaging, a promo website, and a story video.', 'casestudy-squeezit/squeezit-hero.png', 'SQUEEZE THE BURST', 'theme-squeezit', 'This project rebrands the discontinued 90s juice brand \"Squeezit\" for today\'s consumers. I handled everything from planning and branding to web coding, creating a new logo, a sustainable label free bottle, a promotional website, and a brand story video based on three traits: Delightful, Playful, and Boosting.', 'Individual School Project', 'Brand & Web Designer, Motion Designer, Front-End Developer', '2025', 'illustrator.svg,photoshop.svg,aftereffect.svg,premierepro.svg,vscode.svg,indesign.svg,figma.svg,c4d.svg', 'The goal was to bring a discontinued juice brand back to life as a vitamin rich tropical fruit juice made with lemon, mango, coconut, and orange. Inspired by the name \"Squeezit\" and its soft plastic bottle, I focused on combining a fun, squeezing experience with eco-friendly packaging to appeal to modern consumers.', 'Starting from the brand name, I branched out into three core brand personality traits: Delightful, Playful, and Boosting. For sustainability, I designed a label-free bottle without extra paper or plastic wraps, printing product details directly onto the bottle using washable ink.', 'squeezit/brand_delightful.jpg,squeezit/brand_playful.jpg,squeezit/brand_boosting.jpg', 'For the logo, I shaped the letter \"i\" like a squeezed bottle with a splashing drop, and added water-splash marks around the letters to capture the playful squeezing action. On the website, I balanced bright colors with clean white space, soft gradient backgrounds, rounded fonts, and flexible frames.', 'squeezit/squeezit_logo.svg,squeezit/pro_bottle_800.png', 'squeezit_brand.mp4', 'casestudy-squeezit/squeezit-video.png', '#', 'Completing this entire project from brand strategy and bottle design to motion graphics and front-end coding taught me how to connect different media into one consistent brand story. I learned how to balance bright, playful themes with white space and soft gradients for a polished look, and how to merge fun user interaction with sustainable packaging design.'),
(2, 1, 'Samsung Design Net', 'portfolio-pic/portfolio-samsungdesignnet.webp', 'Forecasted year-ahead fashion and lifestyle trends for Samsung\'s internal platform, now creating monthly global retail and inspiration reports remotely.', 'casestudy-squeezit/squeezit-hero.png', 'SQUEEZE THE BURST', 'theme-squeezit', 'This project rebrands the discontinued 90s juice brand \"Squeezit\" for today\'s consumers. I handled everything from planning and branding to web coding, creating a new logo, a sustainable label free bottle, a promotional website, and a brand story video based on three traits: Delightful, Playful, and Boosting.', 'Individual School Project', 'Brand & Web Designer, Motion Designer, Front-End Developer', '2025', 'illustrator.svg,photoshop.svg,aftereffect.svg,premierepro.svg,vscode.svg,indesign.svg,figma.svg,c4d.svg', 'The goal was to bring a discontinued juice brand back to life as a vitamin rich tropical fruit juice made with lemon, mango, coconut, and orange. Inspired by the name \"Squeezit\" and its soft plastic bottle, I focused on combining a fun, squeezing experience with eco-friendly packaging to appeal to modern consumers.', 'Starting from the brand name, I branched out into three core brand personality traits: Delightful, Playful, and Boosting. For sustainability, I designed a label-free bottle without extra paper or plastic wraps, printing product details directly onto the bottle using washable ink.', 'squeezit/brand_delightful.jpg,squeezit/brand_playful.jpg,squeezit/brand_boosting.jpg', 'For the logo, I shaped the letter \"i\" like a squeezed bottle with a splashing drop, and added water-splash marks around the letters to capture the playful squeezing action. On the website, I balanced bright colors with clean white space, soft gradient backgrounds, rounded fonts, and flexible frames.', 'squeezit/squeezit_logo.svg,squeezit/pro_bottle_800.png', 'squeezit_brand.mp4', 'casestudy-squeezit/squeezit-video.png', NULL, 'Completing this entire project from brand strategy and bottle design to motion graphics and front-end coding taught me how to connect different media into one consistent brand story. I learned how to balance bright, playful themes with white space and soft gradients for a polished look, and how to merge fun user interaction with sustainable packaging design.'),
(3, 1, 'Retro-Futuristic Speaker Lamp - Discos', 'portfolio-pic/portfolio-bluetoothspeaker.webp', 'Created a retro-futuristic lamp-speaker concept for a space-like camping vibe, brought to life through design and motion.', 'casestudy-squeezit/squeezit-hero.png', 'SQUEEZE THE BURST', 'theme-squeezit', 'This project rebrands the discontinued 90s juice brand \"Squeezit\" for today\'s consumers. I handled everything from planning and branding to web coding, creating a new logo, a sustainable label free bottle, a promotional website, and a brand story video based on three traits: Delightful, Playful, and Boosting.', 'Individual School Project', 'Brand & Web Designer, Motion Designer, Front-End Developer', '2025', 'illustrator.svg,photoshop.svg,aftereffect.svg,premierepro.svg,vscode.svg,indesign.svg,figma.svg,c4d.svg', 'The goal was to bring a discontinued juice brand back to life as a vitamin rich tropical fruit juice made with lemon, mango, coconut, and orange. Inspired by the name \"Squeezit\" and its soft plastic bottle, I focused on combining a fun, squeezing experience with eco-friendly packaging to appeal to modern consumers.', 'Starting from the brand name, I branched out into three core brand personality traits: Delightful, Playful, and Boosting. For sustainability, I designed a label-free bottle without extra paper or plastic wraps, printing product details directly onto the bottle using washable ink.', 'squeezit/brand_delightful.jpg,squeezit/brand_playful.jpg,squeezit/brand_boosting.jpg', 'For the logo, I shaped the letter \"i\" like a squeezed bottle with a splashing drop, and added water-splash marks around the letters to capture the playful squeezing action. On the website, I balanced bright colors with clean white space, soft gradient backgrounds, rounded fonts, and flexible frames.', 'squeezit/squeezit_logo.svg,squeezit/pro_bottle_800.png', 'squeezit_brand.mp4', 'casestudy-squeezit/squeezit-video.png', '#', 'Completing this entire project from brand strategy and bottle design to motion graphics and front-end coding taught me how to connect different media into one consistent brand story. I learned how to balance bright, playful themes with white space and soft gradients for a polished look, and how to merge fun user interaction with sustainable packaging design.'),
(4, 1, 'Tween Skincare Brand - ceci', 'portfolio-pic/portfolio-ceci.webp', 'Built a gentle, French-minimalist skincare brand for tweens, spanning brand guidelines and a playful promo video.', 'casestudy-squeezit/squeezit-hero.png', 'SQUEEZE THE BURST', 'theme-squeezit', 'This project rebrands the discontinued 90s juice brand \"Squeezit\" for today\'s consumers. I handled everything from planning and branding to web coding, creating a new logo, a sustainable label free bottle, a promotional website, and a brand story video based on three traits: Delightful, Playful, and Boosting.', 'Individual School Project', 'Brand & Web Designer, Motion Designer, Front-End Developer', '2025', 'illustrator.svg,photoshop.svg,aftereffect.svg,premierepro.svg,vscode.svg,indesign.svg,figma.svg,c4d.svg', 'The goal was to bring a discontinued juice brand back to life as a vitamin rich tropical fruit juice made with lemon, mango, coconut, and orange. Inspired by the name \"Squeezit\" and its soft plastic bottle, I focused on combining a fun, squeezing experience with eco-friendly packaging to appeal to modern consumers.', 'Starting from the brand name, I branched out into three core brand personality traits: Delightful, Playful, and Boosting. For sustainability, I designed a label-free bottle without extra paper or plastic wraps, printing product details directly onto the bottle using washable ink.', 'squeezit/brand_delightful.jpg,squeezit/brand_playful.jpg,squeezit/brand_boosting.jpg', 'For the logo, I shaped the letter \"i\" like a squeezed bottle with a splashing drop, and added water-splash marks around the letters to capture the playful squeezing action. On the website, I balanced bright colors with clean white space, soft gradient backgrounds, rounded fonts, and flexible frames.', 'squeezit/squeezit_logo.svg,squeezit/pro_bottle_800.png', 'squeezit_brand.mp4', 'casestudy-squeezit/squeezit-video.png', NULL, 'Completing this entire project from brand strategy and bottle design to motion graphics and front-end coding taught me how to connect different media into one consistent brand story. I learned how to balance bright, playful themes with white space and soft gradients for a polished look, and how to merge fun user interaction with sustainable packaging design.');

-- --------------------------------------------------------

--
-- Table structure for table `project_categories`
--

DROP TABLE IF EXISTS `project_categories`;
CREATE TABLE IF NOT EXISTS `project_categories` (
  `project_id` int UNSIGNED NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  PRIMARY KEY (`project_id`,`category_id`),
  KEY `fk_pc_category` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_categories`
--

INSERT INTO `project_categories` (`project_id`, `category_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(3, 3),
(4, 3),
(2, 4),
(2, 5),
(2, 6),
(3, 7),
(3, 8),
(4, 9),
(4, 10);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'Hee Jin Cheon', 'heejin@example.com', 'placeholder_password');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_messages_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `fk_projects_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `project_categories`
--
ALTER TABLE `project_categories`
  ADD CONSTRAINT `fk_pc_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pc_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
