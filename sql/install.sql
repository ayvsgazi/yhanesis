-- Yemekhane Takip Sistemi (New MVC) - Kurulum SQL
--
-- Notlar:
-- - Paylasimli hostingte DB olusturma yetkiniz yoksa "CREATE DATABASE" satirlarini silin.
-- - Varsayilan demo kullanicilar:
--   admin@ayavas.gen.tr / Admin1234!
--   sef@ayavas.gen.tr   / Sef1234!
--   gise@ayavas.gen.tr  / Gise1234!
--   user@ayavas.gen.tr  / Kullanici1234!

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET NAMES utf8mb4 */;

-- DB (istege bagli)
CREATE DATABASE IF NOT EXISTS `yavasryt_yemekhane` CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE `yavasryt_yemekhane`;

-- --------------------------------------------------------
-- arsiv_islemler
CREATE TABLE IF NOT EXISTS `arsiv_islemler` (
  `arsiv_islem_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kurum_id` int(10) UNSIGNED DEFAULT NULL,
  `kurum_adi` varchar(100) NOT NULL,
  `kurum_kodu` varchar(20) NOT NULL,
  `kullanici_ad_soyad` varchar(120) NOT NULL,
  `kullanici_email` varchar(100) DEFAULT NULL,
  `kullanici_rol` enum('admin','sef','bakiye_yoneticisi','kullanici') NOT NULL,
  `tutar` decimal(10,2) NOT NULL,
  `aciklama` varchar(255) NOT NULL,
  `tarih` datetime NOT NULL,
  `donem_etiket` varchar(50) DEFAULT NULL,
  `arsivleme_tarihi` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`arsiv_islem_id`),
  KEY `idx_arsiv_islemler_kurum_kodu` (`kurum_kodu`),
  KEY `idx_arsiv_islemler_tarih` (`tarih`),
  KEY `idx_arsiv_islemler_arsivleme` (`arsivleme_tarihi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------
-- arsiv_kullanicilar
CREATE TABLE IF NOT EXISTS `arsiv_kullanicilar` (
  `arsiv_kullanici_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kurum_id` int(10) UNSIGNED DEFAULT NULL,
  `kurum_adi` varchar(100) NOT NULL,
  `kurum_kodu` varchar(20) NOT NULL,
  `ad` varchar(50) NOT NULL,
  `soyad` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `rol` enum('admin','sef','bakiye_yoneticisi','kullanici') NOT NULL,
  `bakiye` decimal(10,2) NOT NULL DEFAULT 0.00,
  `donem_etiket` varchar(50) DEFAULT NULL,
  `kapanis_tarihi` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`arsiv_kullanici_id`),
  KEY `idx_arsiv_kurum_kodu` (`kurum_kodu`),
  KEY `idx_arsiv_kapanis` (`kapanis_tarihi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------
-- kurumlar
CREATE TABLE IF NOT EXISTS `kurumlar` (
  `kurum_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kurum_adi` varchar(100) NOT NULL,
  `kurum_kodu` varchar(20) NOT NULL,
  `yemek_ucreti` decimal(10,2) NOT NULL DEFAULT 0.00,
  `toplam_kasa` decimal(15,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`kurum_id`),
  UNIQUE KEY `uq_kurum_kodu` (`kurum_kodu`),
  KEY `idx_kurum_adi` (`kurum_adi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT IGNORE INTO `kurumlar` (`kurum_id`, `kurum_adi`, `kurum_kodu`, `yemek_ucreti`, `toplam_kasa`) VALUES
(1, 'SISTEM', '0', 0.00, 0.00),
(2, 'Demo Kurum', '26040', 50.00, 0.00);

-- --------------------------------------------------------
-- kullanicilar
CREATE TABLE IF NOT EXISTS `kullanicilar` (
  `kullanici_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kurum_id` int(10) UNSIGNED DEFAULT NULL,
  `ad` varchar(50) NOT NULL,
  `soyad` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `bakiye` decimal(10,2) NOT NULL DEFAULT 0.00,
  `rol` enum('admin','sef','bakiye_yoneticisi','kullanici') NOT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `verification_token` varchar(64) DEFAULT NULL,
  `token_expires` datetime DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`kullanici_id`),
  UNIQUE KEY `uq_email` (`email`),
  KEY `idx_kurum_id` (`kurum_id`),
  KEY `idx_rol` (`rol`),
  CONSTRAINT `fk_kullanicilar_kurumlar` FOREIGN KEY (`kurum_id`) REFERENCES `kurumlar` (`kurum_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- Demo users (bcrypt / PHP password_hash compatible)
INSERT IGNORE INTO `kullanicilar`
(`kullanici_id`, `kurum_id`, `ad`, `soyad`, `email`, `sifre`, `bakiye`, `rol`, `is_verified`, `verification_token`, `token_expires`, `verified_at`) VALUES
(1, 1, 'Admin', 'Yonetici', 'admin@ayavas.gen.tr', '$2y$10$gSgsDrRAiX.fUHSGJi89NeI49/ZyPc9924c3gEMT19IvdjbeeRQN2', 0.00, 'admin', 1, NULL, NULL, NOW()),
(2, 2, 'Sef', 'Demo', 'sef@ayavas.gen.tr', '$2y$10$idrbvY8jdEalW2zIt1R1zeF.u3UtiGL2x1r9V/vagGz0T6LpOmjyO', 0.00, 'sef', 1, NULL, NULL, NOW()),
(3, 2, 'Gise', 'Gorevli', 'gise@ayavas.gen.tr', '$2y$10$Ok5ic7DcpvaLfXeZwuFIJeivbmOoxAEj7/P0.yGu3jOPkHmn.g0ze', 0.00, 'bakiye_yoneticisi', 1, NULL, NULL, NOW()),
(4, 2, 'Test', 'Kullanici', 'user@ayavas.gen.tr', '$2y$10$IHOnOLZvhtvHFN5IBdsvJ.mnykVO4Zq9GWR76FOhfbsl8ytI40sK6', 200.00, 'kullanici', 1, NULL, NULL, NOW());

-- --------------------------------------------------------
-- ogunler (Şef tarafından başlatılan günlük/aktif öğünler)
CREATE TABLE IF NOT EXISTS `ogunler` (
  `ogun_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kurum_id` int(10) UNSIGNED NOT NULL,
  `ogun_tarihi` date NOT NULL,
  `token` varchar(16) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`ogun_id`),
  UNIQUE KEY `uq_ogun_token` (`token`),
  KEY `idx_ogun_kurum_tarih` (`kurum_id`,`ogun_tarihi`),
  KEY `idx_ogun_active` (`kurum_id`,`ogun_tarihi`,`is_active`),
  CONSTRAINT `fk_ogunler_kurumlar` FOREIGN KEY (`kurum_id`) REFERENCES `kurumlar` (`kurum_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------
-- islemler
CREATE TABLE IF NOT EXISTS `islemler` (
  `islem_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kullanici_id` int(10) UNSIGNED NOT NULL,
  `kurum_id` int(10) UNSIGNED NOT NULL,
  `ogun_id` int(10) UNSIGNED DEFAULT NULL,
  `tutar` decimal(10,2) NOT NULL,
  `aciklama` varchar(255) NOT NULL,
  `tarih` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`islem_id`),
  KEY `idx_islemler_kurum` (`kurum_id`),
  KEY `idx_islemler_kullanici` (`kullanici_id`),
  KEY `idx_islemler_ogun` (`ogun_id`),
  KEY `idx_islemler_ogun_tarih` (`ogun_id`,`tarih`),
  UNIQUE KEY `uq_islemler_ogun_kullanici` (`ogun_id`,`kullanici_id`),
  KEY `idx_islemler_tarih` (`tarih`),
  CONSTRAINT `fk_islemler_kullanicilar` FOREIGN KEY (`kullanici_id`) REFERENCES `kullanicilar` (`kullanici_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_islemler_kurumlar` FOREIGN KEY (`kurum_id`) REFERENCES `kurumlar` (`kurum_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_islemler_ogunler` FOREIGN KEY (`ogun_id`) REFERENCES `ogunler` (`ogun_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------
-- menuler
CREATE TABLE IF NOT EXISTS `menuler` (
  `menu_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kurum_id` int(10) UNSIGNED NOT NULL,
  `tarih` date NOT NULL,
  `corba` varchar(100) DEFAULT NULL,
  `ana_yemek` varchar(100) DEFAULT NULL,
  `ara_sicak` varchar(100) DEFAULT NULL,
  `salata` varchar(100) DEFAULT NULL,
  `tatli` varchar(100) DEFAULT NULL,
  `icecek` varchar(100) DEFAULT NULL,
  `diger` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`menu_id`),
  UNIQUE KEY `uq_menu_kurum_tarih` (`kurum_id`,`tarih`),
  KEY `idx_menu_tarih` (`tarih`),
  CONSTRAINT `fk_menuler_kurumlar` FOREIGN KEY (`kurum_id`) REFERENCES `kurumlar` (`kurum_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

COMMIT;
