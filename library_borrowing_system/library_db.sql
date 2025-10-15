-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 15, 2025 at 01:55 PM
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
-- Database: `library_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `author` varchar(100) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `isbn` varchar(30) DEFAULT NULL,
  `published_year` year(4) DEFAULT NULL,
  `copies_total` int(11) DEFAULT 1,
  `copies_available` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `copies` int(11) DEFAULT 0,
  `cover_image` varchar(255) DEFAULT NULL,
  `status` enum('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `category`, `isbn`, `published_year`, `copies_total`, `copies_available`, `created_at`, `copies`, `cover_image`, `status`) VALUES
(1, 'The Great Gatsby', 'F. Scott Fitzgerald', NULL, NULL, NULL, 1, 1, '2025-10-14 02:19:56', 5, 'https://images-na.ssl-images-amazon.com/images/I/81af+MCATTL.jpg', ''),
(3, '1984', 'George Orwell', NULL, NULL, NULL, 1, 1, '2025-10-14 02:21:11', 1, 'https://images-na.ssl-images-amazon.com/images/I/71kxa1-0mfL.jpg', ''),
(4, 'The Catcher in the Rye', 'J.D. Salinger', NULL, NULL, NULL, 1, 1, '2025-10-14 02:21:50', 3, 'https://images-na.ssl-images-amazon.com/images/I/81OthjkJBuL.jpg', ''),
(5, 'Pride and Prejudice', 'Jane Austen', NULL, NULL, NULL, 1, 1, '2025-10-14 02:22:18', 7, 'https://images-na.ssl-images-amazon.com/images/I/91HHqVTAJQL.jpg', ''),
(6, 'The Past Is Rising', 'Unknown', 'Fiction', NULL, NULL, 1, 1, '2025-10-14 12:52:58', 0, 'https://www.rockingbookcovers.com/wp-content/uploads/2021/02/Book-Cover-Design-Example-1.jpg', 'borrowed'),
(9, 'Never Ending Sky', 'J.F. Gratto', 'Fiction', NULL, NULL, 1, 1, '2025-10-14 12:52:58', 0, 'https://mediamodifier.com/wp-content/uploads/2019/07/fiction-book-cover-template.jpg', 'borrowed'),
(10, 'The Serpent & the Wings of Night', 'Carissa Broadbent', 'Fiction', NULL, NULL, 1, 1, '2025-10-14 12:52:58', 0, 'https://www.thebookdesigner.com/wp-content/uploads/2021/04/The-Serpent-and-the-Wings-of-Night.jpg', 'borrowed'),
(11, 'Sunsets Never Wait', 'Jonathan Cullen', 'Fiction', NULL, NULL, 1, 1, '2025-10-14 12:52:58', 0, 'https://99designs.com/inspiration/book-covers/fiction/sunsets-never-wait.jpg', 'borrowed'),
(13, 'The Dragon Knight’s Curse', 'Unknown', 'Fiction', NULL, NULL, 1, 1, '2025-10-14 12:52:58', 0, 'https://ebooklaunch.com/wp-content/uploads/2021/06/The-Dragon-Knight-Curse.jpg', 'borrowed'),
(15, 'The Jinn-Bot of Shantimport', 'Samit Basu', 'Fiction', NULL, NULL, 1, 1, '2025-10-14 12:52:58', 0, 'https://theportalist.com/wp-content/uploads/2021/06/The-Jinn-Bot-of-Shantimport.jpg', 'borrowed'),
(16, 'Educated', 'Tara Westover', 'Non-Fiction', NULL, NULL, 1, 1, '2025-10-14 12:54:16', 0, 'https://images-na.ssl-images-amazon.com/images/I/81WojUxbbFL.jpg', 'borrowed'),
(17, 'Becoming', 'Michelle Obama', 'Non-Fiction', NULL, NULL, 1, 1, '2025-10-14 12:54:16', 0, 'https://images-na.ssl-images-amazon.com/images/I/81h2gWPTYJL.jpg', 'borrowed'),
(18, 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'Non-Fiction', NULL, NULL, 1, 1, '2025-10-14 12:54:16', 0, 'https://images-na.ssl-images-amazon.com/images/I/713jIoMO3UL.jpg', 'borrowed'),
(19, 'Atomic Habits', 'James Clear', 'Non-Fiction', NULL, NULL, 1, 1, '2025-10-14 12:54:16', 0, 'https://images-na.ssl-images-amazon.com/images/I/91bYsX41DVL.jpg', 'borrowed'),
(20, 'The Body', 'Bill Bryson', 'Non-Fiction', NULL, NULL, 1, 1, '2025-10-14 12:54:16', 0, 'https://images-na.ssl-images-amazon.com/images/I/71E0dF4z4lL.jpg', 'borrowed'),
(21, 'Outliers', 'Malcolm Gladwell', 'Non-Fiction', NULL, NULL, 1, 1, '2025-10-14 12:54:16', 0, 'https://images-na.ssl-images-amazon.com/images/I/71GgqHgJgBL.jpg', 'borrowed'),
(22, 'The Wright Brothers', 'David McCullough', 'Non-Fiction', NULL, NULL, 1, 1, '2025-10-14 12:54:16', 0, 'https://images-na.ssl-images-amazon.com/images/I/81nq+oZtmIL.jpg', 'borrowed'),
(25, 'The Subtle Art of Not Giving a F*ck', 'Mark Manson', 'Non-Fiction', NULL, NULL, 1, 1, '2025-10-14 12:54:16', 0, 'https://images-na.ssl-images-amazon.com/images/I/71QKQ9mwV7L.jpg', 'borrowed'),
(27, 'The Gene', 'Siddhartha Mukherjee', 'Science', NULL, NULL, 1, 1, '2025-10-14 12:54:54', 0, 'https://images-na.ssl-images-amazon.com/images/I/81g6G7iTfCL.jpg', 'borrowed'),
(30, 'The Immortal Life of Henrietta Lacks', 'Rebecca Skloot', 'Science', NULL, NULL, 1, 1, '2025-10-14 12:54:54', 0, 'https://images-na.ssl-images-amazon.com/images/I/81j8DazwEDL.jpg', 'borrowed'),
(31, 'The Elegant Universe', 'Brian Greene', 'Science', NULL, NULL, 1, 1, '2025-10-14 12:54:54', 0, 'https://images-na.ssl-images-amazon.com/images/I/91KkWf50SoL.jpg', 'borrowed'),
(32, 'Silent Spring', 'Rachel Carson', 'Science', NULL, NULL, 1, 1, '2025-10-14 12:54:54', 0, 'https://images-na.ssl-images-amazon.com/images/I/71zx8mHzF1L.jpg', 'borrowed'),
(33, 'The Selfish Gene', 'Richard Dawkins', 'Science', NULL, NULL, 1, 1, '2025-10-14 12:54:54', 0, 'https://images-na.ssl-images-amazon.com/images/I/81HfDsVd5QL.jpg', 'borrowed'),
(34, 'Surely You’re Joking, Mr. Feynman!', 'Richard P. Feynman', 'Science', NULL, NULL, 1, 1, '2025-10-14 12:54:54', 0, 'https://images-na.ssl-images-amazon.com/images/I/71iqy06-KML.jpg', 'borrowed'),
(35, 'Physics of the Impossible', 'Michio Kaku', 'Science', NULL, NULL, 1, 1, '2025-10-14 12:54:54', 0, 'https://images-na.ssl-images-amazon.com/images/I/71FhDR6xXJL.jpg', 'borrowed'),
(36, 'Guns, Germs, and Steel', 'Jared Diamond', 'History', NULL, NULL, 1, 1, '2025-10-14 12:55:12', 0, 'https://images-na.ssl-images-amazon.com/images/I/81m1jQYJtKL.jpg', 'borrowed'),
(37, 'The Diary of a Young Girl', 'Anne Frank', 'History', NULL, NULL, 1, 1, '2025-10-14 12:55:12', 0, 'https://images-na.ssl-images-amazon.com/images/I/81Y5WuARqpL.jpg', 'borrowed'),
(39, 'Team of Rivals', 'Doris Kearns Goodwin', 'History', NULL, NULL, 1, 1, '2025-10-14 12:55:12', 0, 'https://images-na.ssl-images-amazon.com/images/I/91czqzwYsmL.jpg', 'borrowed'),
(40, 'The Rise and Fall of the Third Reich', 'William L. Shirer', 'History', NULL, NULL, 1, 1, '2025-10-14 12:55:12', 0, 'https://images-na.ssl-images-amazon.com/images/I/91aXpoC+1WL.jpg', 'borrowed'),
(42, 'The Wright Brothers', 'David McCullough', 'History', NULL, NULL, 1, 1, '2025-10-14 12:55:12', 0, 'https://images-na.ssl-images-amazon.com/images/I/81nq+oZtmIL.jpg', 'borrowed'),
(43, 'SPQR: A History of Ancient Rome', 'Mary Beard', 'History', NULL, NULL, 1, 1, '2025-10-14 12:55:12', 0, 'https://images-na.ssl-images-amazon.com/images/I/81q0Uv3e9FL.jpg', 'borrowed'),
(44, 'The Silk Roads', 'Peter Frankopan', 'History', NULL, NULL, 1, 1, '2025-10-14 12:55:12', 0, 'https://images-na.ssl-images-amazon.com/images/I/91L1kGqkTWL.jpg', 'borrowed'),
(45, 'The Pioneers', 'David McCullough', 'History', NULL, NULL, 1, 1, '2025-10-14 12:55:12', 0, 'https://images-na.ssl-images-amazon.com/images/I/81+9H9G+VYL.jpg', 'borrowed');

-- --------------------------------------------------------

--
-- Table structure for table `borrowers`
--

CREATE TABLE `borrowers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token`, `expires_at`) VALUES
(3, 3, '99a76466e25d91af5eb6e7d4228bce1e', '2025-10-14 05:58:09'),
(4, 3, '891d10d59aad3066a71f1480f0ed304ccc5346804e60c5814889b5b62cfc44d2', '2025-10-14 05:59:32'),
(5, 4, '4ce9d946cd488b940939897cb55e907bea4411039f958a8fc81006a3522b9619', '2025-10-14 06:06:02');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reservation_date` datetime DEFAULT current_timestamp(),
  `status` enum('active','cancelled','fulfilled') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `book_id`, `reservation_date`, `status`) VALUES
(1, 3, 3, '2025-10-14 13:58:06', 'cancelled'),
(2, 3, 3, '2025-10-14 13:58:31', 'cancelled'),
(3, 5, 3, '2025-10-14 13:58:40', 'cancelled'),
(4, 5, 3, '2025-10-14 14:12:01', 'cancelled'),
(5, 3, 3, '2025-10-14 14:29:27', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `borrower_id` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_borrowed` datetime DEFAULT current_timestamp(),
  `date_returned` datetime DEFAULT NULL,
  `status` enum('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions_archive`
--

CREATE TABLE `transactions_archive` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `borrower_id` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_borrowed` datetime DEFAULT current_timestamp(),
  `date_returned` datetime DEFAULT NULL,
  `status` enum('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions_archive`
--

INSERT INTO `transactions_archive` (`id`, `user_id`, `book_id`, `borrower_id`, `borrow_date`, `due_date`, `return_date`, `created_at`, `date_borrowed`, `date_returned`, `status`) VALUES
(6, 3, 4, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 02:45:12', '2025-10-14 10:45:12', '2025-10-14 10:49:35', 'returned'),
(7, 3, 3, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 03:40:03', '2025-10-14 11:40:03', '2025-10-14 11:40:55', 'returned'),
(8, 3, 3, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 03:42:30', '2025-10-14 11:42:30', '2025-10-14 11:43:23', 'returned'),
(9, 3, 5, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 03:42:36', '2025-10-14 11:42:36', '2025-10-14 11:43:21', 'returned'),
(10, 3, 4, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 03:42:44', '2025-10-14 11:42:44', '2025-10-14 11:43:19', 'returned'),
(11, 3, 1, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 03:42:47', '2025-10-14 11:42:47', '2025-10-14 11:43:17', 'returned'),
(12, 3, 3, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:08:58', '2025-10-14 13:08:58', '2025-10-14 13:09:40', 'returned'),
(13, 5, 1, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:14:18', '2025-10-14 13:14:18', '2025-10-14 13:14:21', 'returned'),
(14, 3, 5, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:16:21', '2025-10-14 13:16:21', '2025-10-14 13:27:19', 'returned'),
(15, 5, 5, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:16:37', '2025-10-14 13:16:37', '2025-10-14 13:27:51', 'returned'),
(16, 3, 3, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:27:05', '2025-10-14 13:27:05', '2025-10-14 13:27:27', 'returned'),
(17, 3, 5, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:27:22', '2025-10-14 13:27:22', '2025-10-14 13:27:29', 'returned'),
(18, 3, 3, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:27:31', '2025-10-14 13:27:31', '2025-10-14 13:27:34', 'returned'),
(19, 3, 3, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:27:36', '2025-10-14 13:27:36', '2025-10-14 13:37:18', 'returned'),
(20, 3, 5, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:35:04', '2025-10-14 13:35:04', '2025-10-14 13:37:16', 'returned'),
(21, 3, 3, 0, '2025-10-14', '2025-10-14', NULL, '2025-10-14 05:37:46', '2025-10-14 13:37:46', '2025-10-14 13:38:39', 'returned'),
(22, 3, 3, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:41:07', '2025-10-14 13:41:07', '2025-10-14 13:41:10', 'returned'),
(23, 3, 3, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:43:04', '2025-10-14 13:43:04', '2025-10-14 13:43:07', 'returned'),
(24, 3, 5, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:48:38', '2025-10-14 13:48:38', '2025-10-14 13:48:42', 'returned'),
(25, 3, 3, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:48:59', '2025-10-14 13:48:59', '2025-10-14 13:49:27', 'returned'),
(26, 3, 3, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 05:52:42', '2025-10-14 13:52:42', '2025-10-14 13:58:53', 'returned'),
(27, 5, 3, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 06:12:00', '2025-10-14 14:12:00', '2025-10-14 15:03:58', 'returned'),
(28, 3, 5, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 06:18:15', '2025-10-14 14:18:15', '2025-10-14 15:03:49', 'returned'),
(29, 3, 4, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 06:18:18', '2025-10-14 14:18:18', '2025-10-14 15:03:47', 'returned'),
(30, 3, 1, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 06:18:21', '2025-10-14 14:18:21', '2025-10-14 15:03:45', 'returned'),
(31, 5, 5, 0, '2025-10-14', '2025-10-21', NULL, '2025-10-14 06:44:25', '2025-10-14 14:44:25', '2025-10-14 15:04:01', 'returned');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `year` varchar(10) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `fullname`, `email`, `course`, `year`, `address`, `role`, `created_at`) VALUES
(3, 'miketzy', 'miketzy', '$2y$10$OTwEnKhMqTzVpY5a.ZWmyOzKV/wSTCjY2B2xUYcKM9RA3Ao.kzMcq', '', 'mikeandrewdaliva3@gmail.com', 'bsit', '2', 'KAUSWAGAN, MANJUYOD, NEGROS ORIENTAL', 'user', '2025-10-14 01:54:43'),
(4, NULL, 'admin', '$2y$10$n3Kx2lysTyab1L07fWNQd.l2z0J6nfaOxHJj.XIlrPiCmo5vec5j2', 'Administrator', 'admin@gmail.com', 'N/A', 'N/A', 'System Office', 'admin', '2025-10-14 02:05:41'),
(5, 'Yeste Dado', 'dado', '$2y$10$lz89q0CRvV5eEgPaS1g8Qu8yPb7WYmUUdp2U.DiI/Z1HKUbX1pApC', '', 'dado@gmail.com', 'BSIT', '2', 'asfbasionfasf', 'user', '2025-10-14 05:11:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`);

--
-- Indexes for table `borrowers`
--
ALTER TABLE `borrowers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `fk_transactions_users` (`user_id`);

--
-- Indexes for table `transactions_archive`
--
ALTER TABLE `transactions_archive`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `fk_transactions_users` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `borrowers`
--
ALTER TABLE `borrowers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `transactions_archive`
--
ALTER TABLE `transactions_archive`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrowers`
--
ALTER TABLE `borrowers`
  ADD CONSTRAINT `borrowers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_transactions_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
