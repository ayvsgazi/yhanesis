-- Upgrade: Öğün bazlı token'lı ödeme (2026-03-27)
-- Bu dosya mevcut kurulumlar için şemayı günceller.

START TRANSACTION;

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

-- Not: Aşağıdaki ALTER komutu, `ogun_id` kolonu zaten varsa hata verir.
-- Var olan kurulumda önce kontrol edip sonra çalıştırın.
ALTER TABLE `islemler` ADD COLUMN `ogun_id` int(10) UNSIGNED NULL AFTER `kurum_id`;

ALTER TABLE `islemler`
  ADD KEY `idx_islemler_ogun` (`ogun_id`),
  ADD KEY `idx_islemler_ogun_tarih` (`ogun_id`,`tarih`),
  ADD UNIQUE KEY `uq_islemler_ogun_kullanici` (`ogun_id`,`kullanici_id`),
  ADD CONSTRAINT `fk_islemler_ogunler` FOREIGN KEY (`ogun_id`) REFERENCES `ogunler` (`ogun_id`) ON DELETE SET NULL ON UPDATE CASCADE;

COMMIT;

