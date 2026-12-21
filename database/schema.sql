-- ==============================================================================
-- PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
-- DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
-- ------------------------------------------------------------------------------
-- File: database/schema.sql
-- Deskripsi: Skema Database MySQL / MariaDB untuk Data TMA, Pos PDA/PCH WebGIS,
--            dan Autentikasi Pengguna (Siap pakai saat database sudah jadi).
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `psda_cilcis`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `psda_cilcis`;

-- ------------------------------------------------------------------------------
-- 1. Tabel Master Pos Pantau TMA Utama (Katulampa, Empang, Depok, Bekasi, dll.)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tma_stations` (
  `id` VARCHAR(64) NOT NULL,
  `kode_stasiun` VARCHAR(100) NOT NULL,
  `nama_pos` VARCHAR(150) NOT NULL,
  `sungai` VARCHAR(120) NOT NULL,
  `wilayah` VARCHAR(200) DEFAULT NULL,
  `koordinat_pos` VARCHAR(64) DEFAULT NULL,
  `latitude` DECIMAL(10, 7) DEFAULT NULL,
  `longitude` DECIMAL(10, 7) DEFAULT NULL,
  `ambang_normal` INT NOT NULL DEFAULT 50,
  `ambang_siaga4` INT NOT NULL DEFAULT 80,
  `ambang_siaga3` INT NOT NULL DEFAULT 150,
  `ambang_siaga2` INT NOT NULL DEFAULT 200,
  `ambang_siaga1` INT NOT NULL DEFAULT 250,
  `sumber_data` VARCHAR(200) DEFAULT NULL,
  `url_sumber` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 2. Tabel Riwayat & Pembacaan TMA Real-Time
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tma_readings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `station_id` VARCHAR(64) NOT NULL,
  `tinggi_cm` INT NOT NULL DEFAULT 0,
  `debit_m3s` DECIMAL(10, 2) DEFAULT 0.00,
  `status_siaga` VARCHAR(32) NOT NULL DEFAULT 'Normal',
  `kondisi_cuaca` VARCHAR(64) DEFAULT 'Berawan',
  `petugas_piket` VARCHAR(120) DEFAULT 'Telemetri AWLR',
  `mode_data` VARCHAR(50) DEFAULT 'LIVE_API_RESMI',
  `sumber_data` VARCHAR(200) DEFAULT NULL,
  `recorded_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_station_recorded` (`station_id`, `recorded_at`),
  CONSTRAINT `fk_tma_readings_station`
    FOREIGN KEY (`station_id`) REFERENCES `tma_stations` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 3. Tabel Pos Duga Air (PDA) & Pos Curah Hujan (PCH) Dinas SDA Jabar (WebGIS)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `webgis_pos_hidrologi` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_pos` VARCHAR(64) DEFAULT NULL,
  `jenis` ENUM('PDA', 'PCH') NOT NULL DEFAULT 'PDA',
  `nama_pos` VARCHAR(180) NOT NULL,
  `sungai` VARCHAR(120) DEFAULT NULL,
  `wilayah` VARCHAR(200) DEFAULT NULL,
  `latitude` DECIMAL(10, 7) NOT NULL,
  `longitude` DECIMAL(10, 7) NOT NULL,
  `sumber_data` VARCHAR(150) DEFAULT 'Dinas SDA Jawa Barat (SISDA)',
  `attributes_json` JSON DEFAULT NULL,
  `synced_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_jenis_nama` (`jenis`, `nama_pos`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 4. Tabel Pengguna WebGIS & Admin CMS (untuk autentikasi saat DB aktif)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(64) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(150) DEFAULT NULL,
  `role` ENUM('admin', 'operator', 'viewer') NOT NULL DEFAULT 'operator',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Data Awal Pos Pantau Utama (Selaras dengan WebGIS & Portal PSDA Cilcis)
-- ------------------------------------------------------------------------------
INSERT INTO `tma_stations`
  (`id`, `kode_stasiun`, `nama_pos`, `sungai`, `wilayah`, `koordinat_pos`, `latitude`, `longitude`, `ambang_normal`, `ambang_siaga4`, `ambang_siaga3`, `ambang_siaga2`, `ambang_siaga1`, `sumber_data`, `url_sumber`)
VALUES
  ('katulampa', 'AWLR-CC-01 (PDA-KTL)', 'Bendung Katulampa', 'Sungai Ciliwung (Hulu)', 'Kel. Katulampa, Kec. Bogor Timur, Kota Bogor', '-6.6335, 106.8369', -6.6335000, 106.8369000, 50, 80, 150, 200, 250, 'BBWS Ciliwung Cisadane (SIH3/FMSCC) & Dinas SDA Jabar', 'https://fmscc.sdatelemetry.com/live-report'),
  ('empang', 'AWLR-CS-02 (PDA Empang - Cisadane)', 'Pos Duga Air Empang', 'Sungai Cisadane', 'Kec. Bogor Selatan, Kota Bogor', '-6.6068, 106.7942', -6.6068000, 106.7942000, 60, 100, 160, 220, 300, 'BBWS Ciliwung Cisadane (SIH3 Telemetri AWLR)', 'https://sih3.sdatelemetry.com/pos-duga-air'),
  ('depok', 'AWLR-CC-04 (PDA-DPK Jembatan Panus)', 'Pos Duga Air Depok', 'Sungai Ciliwung (Tengah)', 'Kec. Pancoran Mas, Kota Depok', '-6.4004, 106.8314', -6.4003900, 106.8313900, 200, 270, 350, 450, 550, 'BBWS Ciliwung Cisadane (FMSCC), Posko SDA & Dinas SDA Jabar', 'https://poskobanjir.dsdadki.web.id/'),
  ('bekasi', 'AWLR-BK-01 (PDA Bendung Kali Bekasi)', 'Pos Pantau Kali Bekasi', 'Sungai Kali Bekasi', 'Kota Bekasi', '-6.2474, 106.9925', -6.2474000, 106.9925000, 400, 500, 600, 700, 850, 'BBWS Ciliwung Cisadane (FMSCC & Higertech AWLR)', 'https://hkabbwscc.higertech.com/')
ON DUPLICATE KEY UPDATE
  `kode_stasiun` = VALUES(`kode_stasiun`),
  `nama_pos` = VALUES(`nama_pos`),
  `wilayah` = VALUES(`wilayah`),
  `latitude` = VALUES(`latitude`),
  `longitude` = VALUES(`longitude`);
