-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 09, 2026 at 04:48 PM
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
-- Database: `chinese_zodiac`
--

-- --------------------------------------------------------

--
-- Table structure for table `event_calendar`
--

CREATE TABLE `event_calendar` (
  `EventID` int(11) NOT NULL,
  `EventDate` date DEFAULT NULL,
  `Title` varchar(50) DEFAULT NULL,
  `Description` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_calendar`
--

INSERT INTO `event_calendar` (`EventID`, `EventDate`, `Title`, `Description`) VALUES
(1, '2026-05-15', 'Finals', ''),
(3, '2026-05-11', 'Monday', 'Monday');

-- --------------------------------------------------------

--
-- Table structure for table `profile_pictures`
--

CREATE TABLE `profile_pictures` (
  `profile_id` int(11) NOT NULL,
  `profile_title` varchar(100) NOT NULL,
  `picture_link` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `randomproverb`
--

CREATE TABLE `randomproverb` (
  `proverb_number` int(11) DEFAULT NULL,
  `proverb` varchar(150) DEFAULT NULL,
  `display_count` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `randomproverb`
--

INSERT INTO `randomproverb` (`proverb_number`, `proverb`, `display_count`) VALUES
(1, 'Nothing in life is to be feared, it is only to be understood.', 0),
(2, 'Not only can water float a boat, it can sink it also.', 0),
(3, 'When reading, don\'t let a single word escape your attention; one word may be worth a thousand pieces of gold.', 0),
(4, 'Good things will only come once. Bad things will always come in groups.', 0),
(5, 'When the wind changes direction, some people build walls while others build windmills', 0),
(6, 'Destroy the seed of evil, or it will grow up to your ruin.', 0);

-- --------------------------------------------------------

--
-- Table structure for table `visit_counter`
--

CREATE TABLE `visit_counter` (
  `id` int(11) NOT NULL,
  `counter` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visit_counter`
--

INSERT INTO `visit_counter` (`id`, `counter`) VALUES
(1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `zodiacfeedback`
--

CREATE TABLE `zodiacfeedback` (
  `message_date` date DEFAULT NULL,
  `message_time` time DEFAULT NULL,
  `sender` varchar(40) DEFAULT NULL,
  `message` varchar(250) DEFAULT NULL,
  `public_message` enum('Y','N') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `zodiacfeedback`
--

INSERT INTO `zodiacfeedback` (`message_date`, `message_time`, `sender`, `message`, `public_message`) VALUES
('2026-05-09', '10:08:10', 'Frank', 'Hello', 'N'),
('2026-05-09', '10:08:24', 'Frank', 'Hello!', 'Y'),
('2026-05-09', '10:31:59', 'Frank', 'Test', 'Y');

-- --------------------------------------------------------

--
-- Table structure for table `zodiacsigns`
--

CREATE TABLE `zodiacsigns` (
  `Sign` varchar(10) DEFAULT NULL,
  `President` varchar(75) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `zodiacsigns`
--

INSERT INTO `zodiacsigns` (`Sign`, `President`) VALUES
('Rat', 'George Washington');

-- --------------------------------------------------------

--
-- Table structure for table `zodiacyears`
--

CREATE TABLE `zodiacyears` (
  `year` int(11) DEFAULT NULL,
  `sign` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `zodiacyears`
--

INSERT INTO `zodiacyears` (`year`, `sign`) VALUES
(1900, 'Rat'),
(1901, 'Ox'),
(1902, 'Tiger'),
(1903, 'Rabbit'),
(1904, 'Dragon'),
(1905, 'Snake'),
(1906, 'Horse'),
(1907, 'Goat'),
(1908, 'Monkey'),
(1909, 'Rooster'),
(1910, 'Dog'),
(1911, 'Pig'),
(1912, 'Rat'),
(1913, 'Ox'),
(1914, 'Tiger'),
(1915, 'Rabbit'),
(1916, 'Dragon'),
(1917, 'Snake'),
(1918, 'Horse'),
(1919, 'Goat'),
(1920, 'Monkey'),
(1921, 'Rooster'),
(1922, 'Dog'),
(1923, 'Pig'),
(1924, 'Rat'),
(1925, 'Ox'),
(1926, 'Tiger'),
(1927, 'Rabbit'),
(1928, 'Dragon'),
(1929, 'Snake'),
(1930, 'Horse'),
(1931, 'Goat'),
(1932, 'Monkey'),
(1933, 'Rooster'),
(1934, 'Dog'),
(1935, 'Pig'),
(1936, 'Rat'),
(1937, 'Ox'),
(1938, 'Tiger'),
(1939, 'Rabbit'),
(1940, 'Dragon'),
(1941, 'Snake'),
(1942, 'Horse'),
(1943, 'Goat'),
(1944, 'Monkey'),
(1945, 'Rooster'),
(1946, 'Dog'),
(1947, 'Pig'),
(1948, 'Rat'),
(1949, 'Ox'),
(1950, 'Tiger'),
(1951, 'Rabbit'),
(1952, 'Dragon'),
(1953, 'Snake'),
(1954, 'Horse'),
(1955, 'Goat'),
(1956, 'Monkey'),
(1957, 'Rooster'),
(1958, 'Dog'),
(1959, 'Pig'),
(1960, 'Rat'),
(1961, 'Ox'),
(1962, 'Tiger'),
(1963, 'Rabbit'),
(1964, 'Dragon'),
(1965, 'Snake'),
(1966, 'Horse'),
(1967, 'Goat'),
(1968, 'Monkey'),
(1969, 'Rooster'),
(1970, 'Dog'),
(1971, 'Pig'),
(1972, 'Rat'),
(1973, 'Ox'),
(1974, 'Tiger'),
(1975, 'Rabbit'),
(1976, 'Dragon'),
(1977, 'Snake'),
(1978, 'Horse'),
(1979, 'Goat'),
(1980, 'Monkey'),
(1981, 'Rooster'),
(1982, 'Dog'),
(1983, 'Pig'),
(1984, 'Rat'),
(1985, 'Ox'),
(1986, 'Tiger'),
(1987, 'Rabbit'),
(1988, 'Dragon'),
(1989, 'Snake'),
(1990, 'Horse'),
(1991, 'Goat'),
(1992, 'Monkey'),
(1993, 'Rooster'),
(1994, 'Dog'),
(1995, 'Pig'),
(1996, 'Rat'),
(1997, 'Ox'),
(1998, 'Tiger'),
(1999, 'Rabbit'),
(2000, 'Dragon'),
(2001, 'Snake'),
(2002, 'Horse'),
(2003, 'Goat'),
(2004, 'Monkey'),
(2005, 'Rooster'),
(2006, 'Dog'),
(2007, 'Pig'),
(2008, 'Rat'),
(2009, 'Ox'),
(2010, 'Tiger'),
(2011, 'Rabbit'),
(2012, 'Dragon'),
(2013, 'Snake'),
(2014, 'Horse'),
(2015, 'Goat'),
(2016, 'Monkey'),
(2017, 'Rooster'),
(2018, 'Dog'),
(2019, 'Pig'),
(2020, 'Rat'),
(2021, 'Ox'),
(2022, 'Tiger'),
(2023, 'Rabbit'),
(2024, 'Dragon'),
(2025, 'Snake'),
(2026, 'Horse');

-- --------------------------------------------------------

--
-- Table structure for table `zodiac_profiles`
--

CREATE TABLE `zodiac_profiles` (
  `profile_id` int(10) UNSIGNED NOT NULL,
  `first_name` varchar(25) NOT NULL,
  `last_name` varchar(25) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_name` varchar(25) NOT NULL,
  `user_password` varchar(25) NOT NULL,
  `user_sign` varchar(25) NOT NULL,
  `user_profile` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `event_calendar`
--
ALTER TABLE `event_calendar`
  ADD PRIMARY KEY (`EventID`);

--
-- Indexes for table `visit_counter`
--
ALTER TABLE `visit_counter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `zodiac_profiles`
--
ALTER TABLE `zodiac_profiles`
  ADD PRIMARY KEY (`profile_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `event_calendar`
--
ALTER TABLE `event_calendar`
  MODIFY `EventID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `visit_counter`
--
ALTER TABLE `visit_counter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `zodiac_profiles`
--
ALTER TABLE `zodiac_profiles`
  MODIFY `profile_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
