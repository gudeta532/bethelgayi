-- phpMyAdmin SQL Dump
-- version 3.4.5
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jun 21, 2012 at 01:55 AM
-- Server version: 5.5.16
-- PHP Version: 5.3.8

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `hu library`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminlogin`
--

CREATE TABLE IF NOT EXISTS `adminlogin` (
  `username` varchar(88) NOT NULL,
  `password` varchar(99) NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE IF NOT EXISTS `book` (
  `bookcode` varchar(44) NOT NULL,
  `booktitle` char(12) NOT NULL,
  `author` char(26) NOT NULL,
  `edition` varchar(77) NOT NULL,
  `price` float(55,0) NOT NULL,
  PRIMARY KEY (`bookcode`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`bookcode`, `booktitle`, `author`, `edition`, `price`) VALUES
('2w', 'berhanu', 'kidane', '3w', 12),
('css4', 'sad', 'gorge', '2nd', 4),
('css6', 'system', 'gorgee', '3rd', 54),
('gfh', 'hjn', 'vvvvvvvvv', '5fff', 33),
('h', 'hhhhh', 'jjjj', '5g', 8),
('h5', 'qqqqqqqq', 'ssssssssss', 'aaaaaasssssss', 999998912),
('is34', 'bio', 'adm', '4th', 6),
('oop2', 'java', 'solomon', '4th', 55555),
('qqqqqqqqq', 'ssssssssssss', 'aaaaaaaaaa', '2nd', 2222222336),
('sd6', 'we', 'yes', '5th', 2345),
('vvvvvvvvvvvv', 'dddddddddd', 'aaaaaaaaaaaaaaaa', '4rth', 12345);

-- --------------------------------------------------------

--
-- Table structure for table `borrower`
--

CREATE TABLE IF NOT EXISTS `borrower` (
  `Borrow_ID` varchar(11) NOT NULL,
  `Borrow_Date` varchar(22) NOT NULL,
  `Return_Date` varchar(22) NOT NULL,
  `Due_Date` varchar(11) NOT NULL,
  `Fine` float NOT NULL,
  PRIMARY KEY (`Borrow_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `borrower`
--

INSERT INTO `borrower` (`Borrow_ID`, `Borrow_Date`, `Return_Date`, `Due_Date`, `Fine`) VALUES
('3/5', '2/9', '5/8', '4/01', 2.9),
('3/6', '1/3/212', '1/1/2121', '1/6/2111', 3.3),
('5/7', '7/0', '4/0/6', '3/6/8', 2.9);

-- --------------------------------------------------------

--
-- Table structure for table `clerk`
--

CREATE TABLE IF NOT EXISTS `clerk` (
  `username` varchar(44) NOT NULL,
  `password` varchar(66) NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `internal user login`
--

CREATE TABLE IF NOT EXISTS `internal user login` (
  `Username` varchar(10) NOT NULL,
  `Password` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `internal user login`
--

INSERT INTO `internal user login` (`Username`, `Password`) VALUES
('guf', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE IF NOT EXISTS `login` (
  `Username` varchar(30) NOT NULL,
  `Password` varchar(15) NOT NULL,
  `firstname` char(20) NOT NULL,
  `lastname` char(20) NOT NULL,
  `usertype` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`Username`, `Password`, `firstname`, `lastname`, `usertype`) VALUES
('dollaa', '123456', '', '', 'Internal user'),
('abaaboo', '123456', '', '', 'External user'),
('akaakaa', '123456', 'abdi', 'tolasaa', 'Adminstrator'),
('', '', 'berhanu', 'abdeta', ''),
('lalisaa', '123456', 'lalisa', 'Admasu', 'External User'),
('tolasaa', '123abc', 'tolasaa', 'lataa', 'Adminstrator'),
('hassen', '123456', 'hassen', 'terefe', 'External User'),
('gudata', '123abcd', 'gudeta', 'tasisa', 'Internal user'),
('john', 'asas11', 'jorje', 'love', 'Adminstrator'),
('brihanu', '123456', 'brihanude', 'abdeta', 'External User'),
('afedi', '123456', 'afendi', 'abdi', 'External User'),
('eeeeeee', '123456', 'df', 'ghh', 'External User'),
('wwwwww', '123456', 'doyo', 'unda', 'Internal user'),
('wwwwww', '123456', 'doyo', 'unda', 'Internal user'),
('usename', '123456', 'gudeta', 'yohanis', 'Adminstrator'),
('gudeta', '123456', 'Gudeta', 'Yohanis', 'Adminstrator'),
('berhanu', '123456', 'berhanu', 'abdeta', 'Internal user'),
('lelisa', '1234567', 'lelisa', 'admasu', 'External User'),
('hassen', '123456', 'hassen', 'terefe', 'External User'),
('hassen', '12345', 'ali', 'hussen', 'External User'),
('hassen', '12345', 'ali', 'hussen', 'External User'),
('begasha', '123456', 'begasha', 'terefe', 'External User');

-- --------------------------------------------------------

--
-- Table structure for table `manager`
--

CREATE TABLE IF NOT EXISTS `manager` (
  `username` varchar(56) NOT NULL,
  `password` varchar(88) NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE IF NOT EXISTS `register` (
  `username` int(88) NOT NULL,
  `password` int(45) NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`username`, `password`) VALUES
(0, 1234);

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE IF NOT EXISTS `signup` (
  `FirstName` varchar(45) NOT NULL,
  `LastName` varchar(66) NOT NULL,
  `username` varchar(77) NOT NULL,
  `password` varchar(88) NOT NULL,
  `Sex` varchar(44) NOT NULL,
  `country` varchar(33) NOT NULL,
  `Year` varchar(66) NOT NULL,
  `Dateofbirth` varchar(55) NOT NULL,
  PRIMARY KEY (`FirstName`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `signup`
--

INSERT INTO `signup` (`FirstName`, `LastName`, `username`, `password`, `Sex`, `country`, `Year`, `Dateofbirth`) VALUES
('olee', 'mangashaa', 'root', '', 'Male', 'Ethiopia', '2002', '4');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE IF NOT EXISTS `user` (
  `user_id` varchar(15) NOT NULL,
  `usertype` varchar(30) NOT NULL,
  `dormnumber` varchar(15) NOT NULL,
  `FirstName` char(30) NOT NULL,
  `LastName` char(30) NOT NULL,
  `Department` char(30) NOT NULL,
  `Sex` char(67) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `user and book registration`
--

CREATE TABLE IF NOT EXISTS `user and book registration` (
  `user_id` varchar(15) NOT NULL,
  `usertype` varchar(30) NOT NULL,
  `Dormnumber` varchar(20) NOT NULL,
  `FirstName` char(20) NOT NULL,
  `LastName` char(20) NOT NULL,
  `Department` char(30) NOT NULL,
  `Sex` char(15) NOT NULL,
  `bookcode` varchar(20) NOT NULL,
  `booktitle` char(20) NOT NULL,
  `author` char(20) NOT NULL,
  `edition` varchar(15) NOT NULL,
  `price` int(20) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user and book registration`
--

INSERT INTO `user and book registration` (`user_id`, `usertype`, `Dormnumber`, `FirstName`, `LastName`, `Department`, `Sex`, `bookcode`, `booktitle`, `author`, `edition`, `price`) VALUES
('45/66', 'grssjh', 'ddd5', 'fffffffffffghgh', 'rrrrrrrrrrrrrrrrrrr', 'ddddddddddh', 'male', 'ddddddt', 'hhhhhhh', 'juuuuuuuu', '5th', 555);

-- --------------------------------------------------------

--
-- Table structure for table `userbookregistration`
--

CREATE TABLE IF NOT EXISTS `userbookregistration` (
  `user_id` varchar(20) NOT NULL,
  `usertype` varchar(20) NOT NULL,
  `Dormnumber` varchar(30) NOT NULL,
  `firstname` char(20) NOT NULL,
  `lastname` char(20) NOT NULL,
  `Department` char(20) NOT NULL,
  `Sex` char(20) NOT NULL,
  `bookcode` varchar(20) NOT NULL,
  `booktitle` text NOT NULL,
  `author` char(20) NOT NULL,
  `edition` varchar(20) NOT NULL,
  `price` float NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `userbookregistration`
--

INSERT INTO `userbookregistration` (`user_id`, `usertype`, `Dormnumber`, `firstname`, `lastname`, `Department`, `Sex`, `bookcode`, `booktitle`, `author`, `edition`, `price`) VALUES
('2233/5', 'studentde', 'sat56', 'tyr', 'tre', 'IS', 'Male', 'er34', 'rtt', 'gh', '3edt', 89),
('2270/01', 'graduate', 'DMC12', 'girma', 'tesfaye', 'IS', 'Male', 'css6', 'system', 'gorgee', '3rd', 54),
('2945/01', 'undergraduate', 'sat15', 'Berhanu', 'Abdeta', 'is', 'Male', 'cdd3', 'oop', 'fixed', '4th', 278),
('2962/01', 'ddddddddd', 'ffffffff', 'rrtttttttt', 'ssssssss', 'jjjjjjjjjj', 'Female', 'css4', 'hffffffffff', 'hhhhhhhhhh', '7th', 45679),
('2966/01', 'studentde', 'saqt15', 'hassen', 'terefe', 'is', 'Male', 'rr', 'dd', 'gg', '5g', 4),
('2970/01', 'wwwwwwww', 'dddddddgggghh', 'ddddddd', 'ghghhhh', 'ddddddddd', 'Female', 'ffgfff', 'xxxxxxxxxx', 'kkkkkk', 'f5', 3456);

-- --------------------------------------------------------

--
-- Table structure for table `userlogin`
--

CREATE TABLE IF NOT EXISTS `userlogin` (
  `username` varchar(10) NOT NULL,
  `password` varchar(77) NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `userlogin`
--

INSERT INTO `userlogin` (`username`, `password`) VALUES
('gude', '1234');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
