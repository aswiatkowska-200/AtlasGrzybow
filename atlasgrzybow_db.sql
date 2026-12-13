-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 06:39 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `atlasgrzybow_db`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `ciekawostki`
--

CREATE TABLE `ciekawostki` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tytul` varchar(150) NOT NULL,
  `tresc` text NOT NULL,
  `zrodlo` varchar(255) DEFAULT NULL,
  `obrazek` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ciekawostki`
--

INSERT INTO `ciekawostki` (`id`, `user_id`, `tytul`, `tresc`, `zrodlo`, `obrazek`, `status`, `created_at`) VALUES
(3, 5, 'Zupa grzybowa', 'Lubię zupę grzybową.', '', NULL, 1, '2026-12-13 15:20:35'),
(6, 4, 'Konkurencyjna stronka', 'hihihaha', 'https://www.grzyby.pl/', NULL, 1, '2026-12-13 15:31:53'),
(9, 6, 'Wyjście na grzyby', 'Witam, fota z wyjścia na grzyby. Pozdrawiam', '', './img/633050579090e_o_xlarge.jpg', 1, '2026-12-13 16:26:47'),
(11, 6, 'Grzyby z podkarpackich lasów', 'Takie grzyby z podkarpackich lasów.', 'https://d-art.ppstatic.pl/kadry/k/r/1/1a/7f/633050579090e_o_medium.jpg', '', 1, '2026-12-13 16:31:00'),
(13, 5, 'Dzień dobry', 'Pozdrowienia z lasu', '', './img/zdj3.jpg', 1, '2026-12-13 16:50:39');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `email`, `pass`, `role`, `created_at`) VALUES
(1, 'Basia', 'Baśkowa', 'baska@gmail.com', '$2y$10$wM0cDKz9JOLvC5cIF9yTOOX4luvXCdnmnbSkjiBYwMEcFOKYcSBF.', 1, '2026-12-13 13:30:00'),
(3, 'Irena', 'Irenkowa', 'irena@gmail.com', '$2y$10$fRk7Zz4zcPB8lk6m0Vnu4OfZ1saUzmvs9TZukYJaHvfxopVaLGgpS', 0, '2026-12-13 13:35:17'),
(4, 'Ania', 'Ania', 'ania@gmail.com', '$2y$10$h/IBkQf0aQ9xpT4rAFwUxOAXXPGPy4bC7geYIj6n2gN5w5ZcEaqA.', 1, '2026-12-13 14:42:48'),
(5, 'Asia', 'Asia', 'asia@gmail.com', '$2y$10$uWW2B/C5KclasFSEGth8jeXIFzFJ4O4AkiF3w7xMibdRYog6ZyL3K', 0, '2026-12-13 14:43:38'),
(6, 'Marek', 'Marek', 'marek@gmail.com', '$2y$10$c0SOVW4xWzcyJxW/A38zyOY5/8ipHm2hw3b0Od6uI/uNseNBZkBHy', 0, '2026-12-13 16:23:56'),
(7, 'Kunegunda', 'Kunegundówna', 'kunegunda@gmail.com', '$2y$10$mVC6xE.Bz/Gvtalp0jmmeuMaxTL.UzotU.KDLL08894alDVhat2RO', 0, '2026-12-13 17:23:29'),
(9, 'Iga', 'Świątek', 'iga.swiatek@gmail.com', '$2y$10$EfZd3fgpc9.omKV3sn2Z2OtQT3g6zGVqezjjk26zhR5X79.muXnE2', 0, '2026-12-13 17:32:44');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `wiadomosci`
--

CREATE TABLE `wiadomosci` (
  `id` int(11) NOT NULL,
  `imie` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `temat` varchar(150) NOT NULL,
  `wiadomosc` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wiadomosci`
--

INSERT INTO `wiadomosci` (`id`, `imie`, `email`, `temat`, `wiadomosc`, `created_at`) VALUES
(1, 'Ania', 'ania@gmail.com', 'Współpraca', 'Witam i pozdrawiam serdecznie', '2026-12-13 15:43:33'),
(2, 'x', 'x@gmail.com', 'xx', 'xx', '2026-12-13 15:44:22'),
(3, 'mariusz', 'mariusz@gmail.com', 'pozdrawiam', 'Z pozdrowieniami - Mariusz', '2026-12-13 15:48:16'),
(5, 'Asia', 'asia@gmail.com', 'kontakt', 'poproszę o wiadomość', '2026-12-13 16:52:04');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `ciekawostki`
--
ALTER TABLE `ciekawostki`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeksy dla tabeli `wiadomosci`
--
ALTER TABLE `wiadomosci`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ciekawostki`
--
ALTER TABLE `ciekawostki`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `wiadomosci`
--
ALTER TABLE `wiadomosci`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ciekawostki`
--
ALTER TABLE `ciekawostki`
  ADD CONSTRAINT `ciekawostki_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
