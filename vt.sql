-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 09 Oca 2026, 11:37:32
-- Sunucu sürümü: 10.1.38-MariaDB
-- PHP Sürümü: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `vt`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `giris_bilgileri`
--

CREATE TABLE `giris_bilgileri` (
  `id` int(11) NOT NULL,
  `kadi` varchar(11) COLLATE utf8_turkish_ci NOT NULL,
  `sifre` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

--
-- Tablo döküm verisi `giris_bilgileri`
--

INSERT INTO `giris_bilgileri` (`id`, `kadi`, `sifre`) VALUES
(1, 'umut', 123),
(2, 'ahmet', 123),
(3, 'mehmet', 123);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `uyeler`
--

CREATE TABLE `uyeler` (
  `ad` varchar(50) COLLATE utf8_turkish_ci NOT NULL,
  `mail` varchar(50) COLLATE utf8_turkish_ci NOT NULL,
  `telefon` bigint(20) NOT NULL,
  `sifre` bigint(20) NOT NULL,
  `adres` text COLLATE utf8_turkish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

--
-- Tablo döküm verisi `uyeler`
--

INSERT INTO `uyeler` (`ad`, `mail`, `telefon`, `sifre`, `adres`) VALUES
('', '', 0, 0, ''),
('ddsds', 'dsdsds', 5555, 0, 'rrf'),
('sa', 'bobba@gmail.com', 5325711200, 123456, 'bfdgnfgdg'),
('sa', 'bobba@gmail.com', 5325711200, 123456, 'bfdgnfgdg'),
('sa', 'bobba@gmail.com', 5325711200, 123456, 'bfdgnfgdg'),
('as', 'dddffgfdg@gmail.com', 5325711200, 123456, 'lgvuköhlj'),
('umut', 'umut@gmail.com', 5325711200, 123456, 'açişediş.dsvşiedsfvsişiş.dsv'),
('can', 'can@gmail.com', 5325711200, 123456, 'dsfvrfewrfrewfv'),
('ahmet', 'mehmet', 5, 123456, 'merhaba'),
('merhaba', 'test@gmail.com', 5325711200, 123456, 'lşwsdlşedwflşewf\r\n'),
('dünya', 'dunya@gmail.com', 5325711200, 123456, 'asaedsdeda'),
('hello', 'world@gmail.com', 5325711200, 123456, 'skskssl'),
('umutcan', 'umutcan@gmail.com', 532571200, 123456, 'BAĞLARBAŞI'),
('umutcan', 'umutcan@gmail.com', 532571200, 123456, 'BAĞLARBAŞI'),
('umut', 'mm', 0, 0, 'dslçşsdşsdiş\r\n'),
('umut', 'mm', 0, 0, 'dslçşsdşsdiş\r\n'),
('', '', 0, 0, ''),
('dfsdsfdsf', 'fdsfdssdffdsdsffds', 0, 0, 'fdsdsffds'),
('merhabalar', 'merhabalar@gmail.com', 3290320909320932, 123456, 'efwkölewrfkklpewrföklfşer');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
