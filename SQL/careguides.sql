-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 23, 2024 at 02:35 PM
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
  `commenter_name` varchar(255) NOT NULL,
  `comment_content` text NOT NULL,
  `comment_date` timestamp NOT NULL,
  PRIMARY KEY (`comment_id`),
  KEY `blog_entry_id` (`blog_entry_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `blog_comments`
--

INSERT INTO `blog_comments` (`comment_id`, `blog_entry_id`, `commenter_name`, `comment_content`, `comment_date`) VALUES
(1, 1, 'rubentestcomment', 'zeer lekkere piemel tschonje tschonje', '2024-10-22 20:53:46'),
(2, 1, 'i should prob but a lower limit to this shouldn\'t I? test treste test test test', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus sagittis diam eu odio congue bibendum. Aliquam lorem nulla, aliquam ut consectetur quis, dapibus at nulla. Nulla ac nunc luctus, consectetur est et, tempus ex. Suspendisse nec libero in justo bibendum vestibulum id at quam. Quisque facilisis tristique commodo. Curabitur dui libero, lobortis sed imperdiet non, volutpat id lacus. Ut', '2024-10-23 13:49:24'),
(3, 1, 'test123', 'testestest', '2024-10-23 14:31:51');

-- --------------------------------------------------------

--
-- Table structure for table `blog_entry`
--

DROP TABLE IF EXISTS `blog_entry`;
CREATE TABLE IF NOT EXISTS `blog_entry` (
  `blog_entry_id` int NOT NULL AUTO_INCREMENT,
  `blog_entry_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `blog_entry_author` varchar(100) NOT NULL COMMENT 'REQUIRED, for grades',
  `blog_entry_content` varchar(10000) NOT NULL COMMENT 'the blog itself',
  PRIMARY KEY (`blog_entry_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='The blog that other team members need to be able to post to';

--
-- Dumping data for table `blog_entry`
--

INSERT INTO `blog_entry` (`blog_entry_id`, `blog_entry_title`, `blog_entry_author`, `blog_entry_content`) VALUES
(1, 'test1', 'rubentest', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam consectetur sagittis urna id sollicitudin. Nunc bibendum nisi quis sapien dapibus, nec vestibulum felis dictum. Suspendisse at aliquet nisi. Aliquam egestas magna ut dictum mattis. Phasellus ac mauris faucibus, ultrices neque eu, consectetur sapien. Donec ut urna arcu. Quisque mollis accumsan dignissim. Donec ante massa, pretium a enim vitae, euismod congue risus. Nullam sed congue sem. Nam et ipsum porttitor, pulvinar velit quis, bibendum nisl. Proin mattis lectus euismod facilisis elementum.\r\n\r\nNunc accumsan interdum justo vitae sodales. Nulla vel est at diam efficitur venenatis. Aenean gravida leo non tempor aliquam. Praesent vitae tortor blandit, viverra tortor a, tincidunt felis. Proin nec orci libero. Mauris vulputate, lorem ac egestas auctor, neque orci dignissim turpis, sit amet aliquet erat nisi nec eros. Proin at pellentesque tortor, sed bibendum erat. Nam eget ipsum porttitor, convallis lectus eget, hendrerit ante. Donec sit amet purus auctor, viverra est sed, pulvinar ex. Aliquam erat magna, fringilla imperdiet aliquet sed, ullamcorper nec purus. Praesent sollicitudin orci id sapien venenatis bibendum.\r\n\r\nNulla posuere est nibh, eu commodo augue pretium ac. Sed ut ullamcorper erat. Sed nec tortor tellus. Mauris imperdiet erat a maximus elementum. Pellentesque ullamcorper velit sed tellus porta eleifend. Curabitur vitae elit ac nisi sodales bibendum a vel nulla. Nullam vestibulum, odio vitae convallis tempus, enim justo dapibus leo, at semper magna eros venenatis orci. Curabitur sed urna non justo cursus finibus. Aenean efficitur tortor lacus, at tempor felis congue a. Aenean commodo hendrerit tincidunt. In efficitur a tortor in posuere. Aliquam semper sapien quis luctus laoreet. Nam scelerisque metus non gravida laoreet.\r\n\r\nPhasellus consectetur tortor vel venenatis sodales. Curabitur nec magna ultricies, dignissim nunc non, eleifend elit. Maecenas ac enim non nulla commodo laoreet. In efficitur quis nibh non tempor. Vivamus dignissim bibendum ipsum non luctus. Curabitur sodales sapien accumsan turpis dapibus pharetra. Praesent nisi nisl, facilisis id luctus in, placerat eu eros. Sed ullamcorper enim sed pulvinar mollis. Donec egestas felis ut arcu iaculis varius. Phasellus porta laoreet orci id congue. Pellentesque et felis lacus. Maecenas vehicula rutrum magna sed varius. Mauris tempor leo ac nisi suscipit vehicula. Vestibulum iaculis rutrum sodales.\r\n\r\nVestibulum quis nibh in tortor rutrum pretium nec at nulla. Maecenas id arcu ipsum. Duis tincidunt id libero eu auctor. Phasellus ullamcorper odio tempus, tempor metus id, fringilla arcu. Phasellus gravida, tellus sed tempor venenatis, metus neque sollicitudin ex, ut tincidunt leo tortor nec nunc. Aliquam condimentum scelerisque accumsan. Proin et nibh arcu. Sed quis lacinia purus. Nunc non dui suscipit, accumsan lorem nec, scelerisque ex. Nullam ut arcu vitae massa pretium iaculis a nec ante. Donec egestas mauris tincidunt lacus imperdiet tristique. Fusce eget tortor arcu. Fusce venenatis urna dolor, in hendrerit orci euismod a. Aliquam accumsan sem eget arcu placerat, sit amet tempor odio dapibus. Proin non nisl metus. Nullam in condimentum neque.');

-- --------------------------------------------------------

--
-- Table structure for table `forum_post`
--

DROP TABLE IF EXISTS `forum_post`;
CREATE TABLE IF NOT EXISTS `forum_post` (
  `forum_post_id` int NOT NULL AUTO_INCREMENT,
  `forum_post_title` varchar(75) NOT NULL,
  `forum_post_pet` varchar(50) DEFAULT 'Not specified' COMMENT 'the specific pet the post is about',
  `forum_post_poster` varchar(75) DEFAULT 'Anonymous',
  `forum_post_content` varchar(5000) NOT NULL,
  PRIMARY KEY (`forum_post_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='No links with accounts to keep it simple';
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
