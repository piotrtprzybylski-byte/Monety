-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2026 at 09:07 PM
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
-- Database: `monety`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `dane`
--

CREATE TABLE `dane` (
  `id_dane` int(11) NOT NULL,
  `id_flagi` int(11) NOT NULL,
  `id_stopy` int(11) NOT NULL,
  `nominal` varchar(50) NOT NULL,
  `nr_kat` varchar(30) NOT NULL,
  `rok` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dane`
--

INSERT INTO `dane` (`id_dane`, `id_flagi`, `id_stopy`, `nominal`, `nr_kat`, `rok`) VALUES
(1, 1, 6, 'Lek', 'km#3423', 1925),
(2, 6, 2, 'Hondurus Brytyjski', 'bre#342515', 1903);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `flagi`
--

CREATE TABLE `flagi` (
  `id_flagi` int(11) NOT NULL,
  `kraj` varchar(50) NOT NULL,
  `img` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flagi`
--

INSERT INTO `flagi` (`id_flagi`, `kraj`, `img`) VALUES
(1, 'Albania', 'gfx/Albania.jpg'),
(2, 'Algieria', 'gfx/Algieria.jpg'),
(3, 'Australia', 'gfx/Australia.jpg'),
(4, 'Barbados', 'gfx/Barbados.jpg'),
(5, 'Belgia', 'gfx/Belgia.jpg'),
(6, 'Belize', 'gfx/Belize.jpg'),
(7, 'Bermudy', 'gfx/Bermudy.jpg'),
(8, 'Bhutan', 'gfx/Bhutan.jpg'),
(9, 'Boliwia', 'gfx/Boliwia.jpg');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `stopy`
--

CREATE TABLE `stopy` (
  `id_stopu` int(11) NOT NULL,
  `stop` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stopy`
--

INSERT INTO `stopy` (`id_stopu`, `stop`) VALUES
(1, 'Aluminium'),
(2, 'Brąz'),
(3, 'Mosiądz'),
(4, 'Stal'),
(5, 'Miedź'),
(6, 'Nikiel');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `dane`
--
ALTER TABLE `dane`
  ADD PRIMARY KEY (`id_dane`),
  ADD KEY `id_flagi` (`id_flagi`),
  ADD KEY `id_stopy` (`id_stopy`);

--
-- Indeksy dla tabeli `flagi`
--
ALTER TABLE `flagi`
  ADD PRIMARY KEY (`id_flagi`);

--
-- Indeksy dla tabeli `stopy`
--
ALTER TABLE `stopy`
  ADD PRIMARY KEY (`id_stopu`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dane`
--
ALTER TABLE `dane`
  MODIFY `id_dane` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `flagi`
--
ALTER TABLE `flagi`
  MODIFY `id_flagi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `stopy`
--
ALTER TABLE `stopy`
  MODIFY `id_stopu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dane`
--
ALTER TABLE `dane`
  ADD CONSTRAINT `dane_ibfk_1` FOREIGN KEY (`id_flagi`) REFERENCES `flagi` (`id_flagi`),
  ADD CONSTRAINT `dane_ibfk_2` FOREIGN KEY (`id_stopy`) REFERENCES `stopy` (`id_stopu`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
