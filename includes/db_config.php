<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: includes/db_config.php
 * Deskripsi: Konfigurasi Koneksi Database (MySQL / MariaDB via PDO).
 *            Saat database belum siap, DB_ENABLED = false agar portal tetap
 *            berjalan normal menggunakan penyimpanan JSON (data/psda_data.json).
 *            Nanti saat database sudah jadi, ubah DB_ENABLED menjadi true
 *            dan sesuaikan kredensial di bawah (atau lewat Environment Variable).
 * ==============================================================================
 */

define('DB_ENABLED', filter_var(getenv('PSDA_DB_ENABLED') ?: 'false', FILTER_VALIDATE_BOOLEAN));
define('DB_HOST', getenv('PSDA_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('PSDA_DB_PORT') ?: '3306');
define('DB_NAME', getenv('PSDA_DB_NAME') ?: 'psda_cilcis');
define('DB_USER', getenv('PSDA_DB_USER') ?: 'root');
define('DB_PASS', getenv('PSDA_DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');
