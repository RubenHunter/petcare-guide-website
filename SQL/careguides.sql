-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 23, 2024 at 09:04 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `careguides`
--

-- --------------------------------------------------------

--
-- Table structure for table `blog_comments`
--

DROP TABLE IF EXISTS `blog_comments`;
CREATE TABLE IF NOT EXISTS `blog_comments` (
  `comment_id` int NOT NULL AUTO_INCREMENT,
  `blog_entry_id` int DEFAULT NULL COMMENT 'blog_entry_id(blog_entry)\r\n',
  `commenter_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `comment_content` text COLLATE utf8mb4_general_ci NOT NULL,
  `comment_date` timestamp NOT NULL,
  PRIMARY KEY (`comment_id`),
  KEY `blog_entry_id` (`blog_entry_id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_comments`
--

INSERT INTO `blog_comments` (`comment_id`, `blog_entry_id`, `commenter_name`, `comment_content`, `comment_date`) VALUES
(1, 1, 'rubentestcomment', 'zeer lekkere piemel tschonje tschonje', '2024-10-22 20:53:46'),
(2, 1, 'i should prob but a lower limit to this shouldn\'t I? test treste test test test', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus sagittis diam eu odio congue bibendum. Aliquam lorem nulla, aliquam ut consectetur quis, dapibus at nulla. Nulla ac nunc luctus, consectetur est et, tempus ex. Suspendisse nec libero in justo bibendum vestibulum id at quam. Quisque facilisis tristique commodo. Curabitur dui libero, lobortis sed imperdiet non, volutpat id lacus. Ut', '2024-10-23 13:49:24'),
(3, 1, 'test123', 'testestest', '2024-10-23 14:31:51'),
(5, 2, 'test blog 2', 'testest', '2024-10-23 20:29:30'),
(6, 2, 'test blog 2', 'testest', '2024-10-23 20:30:52'),
(10, 2, 'test blog 2', 'testest', '2024-10-23 20:38:04'),
(11, 3, 'ruben tesyt', 'test', '2024-10-23 20:39:24'),
(13, 3, 'ruben tesyt', 'test', '2024-10-23 20:40:39');

-- --------------------------------------------------------

--
-- Table structure for table `blog_entry`
--

DROP TABLE IF EXISTS `blog_entry`;
CREATE TABLE IF NOT EXISTS `blog_entry` (
  `blog_entry_id` int NOT NULL AUTO_INCREMENT,
  `blog_entry_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `blog_entry_author` varchar(100) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'REQUIRED, for grades',
  `blog_entry_content` varchar(10000) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'the blog itself',
  PRIMARY KEY (`blog_entry_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='The blog that other team members need to be able to post to';

--
-- Dumping data for table `blog_entry`
--

INSERT INTO `blog_entry` (`blog_entry_id`, `blog_entry_title`, `blog_entry_author`, `blog_entry_content`) VALUES
(2, 'Sick pets what to do', 'Ruben Moons', 'You might be questioning what you should <b>actually</b> do when your pet is sick.<br><br>\r\n<b>When is my pet sick?</b><br>\r\nFirst off you might not know when your pet is sick.<br>Some more obvious signs are a lot of sneezing, weird texture to their stool, and if they throw up their food. Of course, these are not the only possible symptoms and there might not be as obvious signs. For example, your pet starts sleeping more and always seems to be more tired than usual. <br><br>\r\n\r\n<b>What to do?</b><br>\r\nTry not to panic, this won\'t solve anything. <br>Also try to avoid diagnosing your pet using the internet, looking information up on the internet can be very helpful but don\'t blindly trust it. <br>I will always recommend visiting a vet or calling a vet if you are not sure your pet is actually sick. Depending on the vet calling could be free. Wrap your pet in a warm blanket give it lots of water to drink and drive to the vet.<br><br>\r\n\r\n<b>What after?</b><br>\r\nAlways ask the vet what to do after the visit since you will need to care for your pet with more caution than usual and you might need to change its diet and routine.<br><br>\r\n\r\nTake good care of your pets :)\r\n'),
(3, 'Adoption centers overpopulation', 'Ruben Moons', 'Adoption centers are in danger and in desperate need of a savior.<br><br>\r\n\r\n<b>The problems</b><br>\r\nAdoption centers are having a huge overpopulation problem at the moment.<br>\r\nOne big causes of overpopulation is uncontrolled breeding because many animals, especially cats and dogs, are bred without regulation, leading to more animals than homes. <br>Also, lots of pets unfortunately get abandoned when they aren\'t to their owner\'s tastes as well.<br><br>\r\n\r\nMoney issues are one of the leading causes of adoption centers closing down. <br>\r\nSince adoption centers rely a lot on public donations and fundraiser for their income they are sometimes forced to make the adoption fee higher which leads to less adoptions and then again overpopulation.<br><br>\r\n\r\n<b>The consequences</b><br>\r\nBecause of these overpopulated shelters, the pets tend to have inadequate care through the strain of resources.<br>\r\nSome shelters are thereby even sometimes forced to resort to euthanasia to control the numbers, which is a controversial and emotional issue.<br><br>\r\n\r\n<b>The solutions</b><br>\r\nEducating and teaching the public about responsible pet ownership can reduce abandonment and overpopulation in the long term. <br>We can also run adoption campaigns to raise awareness and offer affordable services and encourage people to adopt from shelters rather than buy from breeders.<br><br>\r\n\r\nLastly, I wish the call for action and encourage a reader to adopt or support their local shelters through donations or volunteering.\r\n'),
(4, 'Maintaining pets', 'Ruben Moons', 'Maintaining pets is not an easy task. <br>There are a lot of different factors that go into it, such as knowing its diet, training it, making sure it gets enough exercise etc. <br>And on top of that, every pet is different regarding how much attention one should give it. <br>Dogs need a lot of attention by nature as they are a very social species which can be traced down to their evolutionary background. <br>Cats on the other hand require much less by nature they are very independent and lack the need for as much physical exercise as dogs. Rodents are generally considered low-maintenance pets but do require some social attention to stay happy and healthy. <br>\r\nThese are just some of the basic things, the so-called bare minimum. <br>Although not for everyone, if one can learn to love with these obligations pets can go on to become a key part of one’s life. They give joy and uplift pet owners and are just delightful to be around when well-behaved\r\n'),
(5, 'test5', 'test', 'dasdasasdadada');

-- --------------------------------------------------------

--
-- Table structure for table `forum_post`
--

DROP TABLE IF EXISTS `forum_post`;
CREATE TABLE IF NOT EXISTS `forum_post` (
  `forum_post_id` int NOT NULL AUTO_INCREMENT,
  `forum_post_title` varchar(75) COLLATE utf8mb4_general_ci NOT NULL,
  `forum_post_pet` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'Not specified' COMMENT 'the specific pet the post is about',
  `forum_post_poster` varchar(75) COLLATE utf8mb4_general_ci DEFAULT 'Anonymous',
  `forum_post_content` varchar(5000) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`forum_post_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='No links with accounts to keep it simple';
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
