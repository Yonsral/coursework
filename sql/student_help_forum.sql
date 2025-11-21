-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 21, 2025 lúc 06:17 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `student_help_forum`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment_text` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `comments`
--

INSERT INTO `comments` (`comment_id`, `post_id`, `user_id`, `comment_text`, `created_at`) VALUES
(1, 1, 3, 'Use PDO with prepared statements, it’s safer.', '2025-10-24 13:51:13'),
(2, 1, 4, 'You can also use mysqli_connect() for quick tests.', '2025-10-24 13:51:13'),
(3, 2, 5, 'INNER JOIN only returns matching rows from both tables.', '2025-10-24 13:51:13'),
(4, 3, 2, 'Agile is iterative while Waterfall is sequential.', '2025-10-24 13:51:13'),
(5, 4, 3, 'Layer 7 is the application layer where HTTP works.', '2025-10-24 13:51:13'),
(6, 5, 4, 'Use three pointers to reverse a linked list easily.', '2025-10-24 13:51:13'),
(7, 6, 5, 'Round Robin gives each process equal CPU time.', '2025-10-24 13:51:13'),
(8, 7, 2, 'Consistency and simplicity are key UI principles.', '2025-10-24 13:51:13'),
(9, 8, 3, 'Phishing uses fake emails to steal credentials.', '2025-10-24 13:51:13'),
(10, 9, 5, 'AI is broader, ML is a subset focused on learning.', '2025-10-24 13:51:13'),
(11, 11, 1, 'uayyy', '2025-10-24 13:52:51');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `contact_messages`
--

CREATE TABLE `contact_messages` (
  `message_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `sent_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `contact_messages`
--

INSERT INTO `contact_messages` (`message_id`, `name`, `email`, `message`, `sent_at`) VALUES
(1, 'Alice', 'alice@student.com', 'How can I reset my password?', '2025-10-24 13:51:13'),
(2, 'Bob', 'bob@student.com', 'Please approve my account.', '2025-10-24 13:51:13'),
(3, 'Charlie', 'charlie@student.com', 'Can I post images larger than 2MB?', '2025-10-24 13:51:13'),
(4, 'Diana', 'diana@student.com', 'I found a bug on the comment section.', '2025-10-24 13:51:13'),
(5, 'Eve', 'eve@student.com', 'Can you add dark mode feature?', '2025-10-24 13:51:13'),
(6, 'Nguyen Thanh Tung', 'admin@example.com', 'help me,.......', '2025-10-24 13:56:12'),
(7, 'Nguyen Thanh Tung', 'admin@gmail.com', 'Help me,....', '2025-10-24 14:00:28'),
(8, 'Gia Bao', 'admin@gmail.com', 'Hello', '2025-10-24 15:11:37');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `modules`
--

CREATE TABLE `modules` (
  `module_id` int(11) NOT NULL,
  `module_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `modules`
--

INSERT INTO `modules` (`module_id`, `module_name`) VALUES
(1, 'Web Programming'),
(2, 'Database Systems'),
(3, 'Software Engineering'),
(4, 'Computer Networks'),
(5, 'Data Structures'),
(6, 'Operating Systems'),
(7, 'Human Computer Interaction'),
(8, 'Cybersecurity Fundamentals'),
(9, 'AI and Machine Learning'),
(10, 'Cloud Computing'),
(11, 'History'),
(12, 'Biology');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `posts`
--

CREATE TABLE `posts` (
  `post_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `posts`
--

INSERT INTO `posts` (`post_id`, `title`, `content`, `image_path`, `user_id`, `module_id`, `created_at`) VALUES
(1, 'How to connect MySQL with PHP?', 'I need help connecting MySQL database with PHP PDO. Can someone share a working example?', NULL, 2, 1, '2025-10-24 13:51:13'),
(2, 'Difference between INNER JOIN and LEFT JOIN', 'Can someone explain with examples how INNER JOIN differs from LEFT JOIN?', NULL, 3, 2, '2025-10-24 13:51:13'),
(3, 'Agile vs Waterfall methodology', 'What are the main differences between Agile and Waterfall models in software development?', NULL, 4, 3, '2025-10-24 13:51:13'),
(4, 'OSI model layers explained', 'Can someone explain all 7 layers of the OSI model with examples?', NULL, 5, 4, '2025-10-24 13:51:13'),
(5, 'Best way to reverse a linked list', 'I am trying to reverse a singly linked list in C, can anyone help?', NULL, 2, 5, '2025-10-24 13:51:13'),
(6, 'What is process scheduling?', 'I want to understand Round Robin scheduling in Operating Systems.', NULL, 3, 6, '2025-10-24 13:51:13'),
(7, 'UI design principles', 'What are the basic principles for designing user-friendly interfaces?', NULL, 4, 7, '2025-10-24 13:51:13'),
(8, 'What is phishing attack?', 'How does a phishing attack work and how can we prevent it?', NULL, 5, 8, '2025-10-24 13:51:13'),
(9, 'Difference between AI and Machine Learning', 'I’m confused between AI and ML — are they the same thing?', NULL, 2, 9, '2025-10-24 13:51:13'),
(10, 'What is virtualization in cloud computing?', 'Can someone explain what virtualization means and why it is important in cloud computing?', NULL, 3, 10, '2025-10-24 13:51:13'),
(11, 'How improve Critical Thinking in AI trainning?', 'can I do it now?', '/uploads/b6e7df216008ebde.png', 1, 9, '2025-10-24 13:52:39');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('student','admin') DEFAULT 'student',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'GCS230567', 'tungthanh7604@gmail.com', '$2y$10$k6eTIHb0Y3Iy4TGfkyvQo.YhYSvJuSwKmUAJrHatcDQsy8qcQ9tlW', 'student', '2025-10-24 13:47:49'),
(2, 'Admin', 'admin@example.com', '$2y$10$Zt0s7u8W0gPGiE6X1pH2TeD6Gn93nwb3I6qXQbAqLUPxC4xDxrEMK', 'admin', '2025-10-24 13:51:13'),
(3, 'Alice', 'alice@student.com', '$2y$10$Zt0s7u8W0gPGiE6X1pH2TeD6Gn93nwb3I6qXQbAqLUPxC4xDxrEMK', 'student', '2025-10-24 13:51:13'),
(4, 'Bob', 'bob@student.com', '$2y$10$Zt0s7u8W0gPGiE6X1pH2TeD6Gn93nwb3I6qXQbAqLUPxC4xDxrEMK', 'student', '2025-10-24 13:51:13'),
(5, 'Charlie', 'charlie@student.com', '$2y$10$Zt0s7u8W0gPGiE6X1pH2TeD6Gn93nwb3I6qXQbAqLUPxC4xDxrEMK', 'student', '2025-10-24 13:51:13'),
(7, 'admin', 'admin@gmail.com', '$2y$10$NgzN9Mpd0tnICZ7h4IZzlultsRyhNkOzIffXv8X.v1XbaC4RaCT2m', 'admin', '2025-10-24 13:59:51');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Chỉ mục cho bảng `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`module_id`);

--
-- Chỉ mục cho bảng `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `module_id` (`module_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `modules`
--
ALTER TABLE `modules`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `posts_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
