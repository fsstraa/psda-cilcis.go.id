<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: includes/config.php
 * Deskripsi: Konfigurasi Dasar, Path Konstanta, Autentikasi & Helper JSON Storage
 * ==============================================================================
 */

// Definisi Konstanta Path Folder
define('BASE_PATH', dirname(__DIR__));
define('DATA_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'data');
define('SESSION_PATH', DATA_PATH . DIRECTORY_SEPARATOR . 'sessions');
define('UPLOADS_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'uploads');
define('UPLOADS_IMG_PATH', UPLOADS_PATH . DIRECTORY_SEPARATOR . 'images');
define('DATA_FILE', DATA_PATH . DIRECTORY_SEPARATOR . 'psda_data.json');
define('PENGADUAN_FILE', DATA_PATH . DIRECTORY_SEPARATOR . 'pengaduan.json');
define('NOTIF_LOG_FILE', DATA_PATH . DIRECTORY_SEPARATOR . 'notifikasi_log.json');
define('NOTIF_CONFIG_FILE', DATA_PATH . DIRECTORY_SEPARATOR . 'notifikasi_config.json');

// Pastikan folder data, sessions, uploads, dan uploads/images tersedia
foreach ([DATA_PATH, SESSION_PATH, UPLOADS_PATH, UPLOADS_IMG_PATH] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Mulai session secara aman jika belum aktif (fallback ke folder data/sessions bila tmp sistem tidak writable)
if (session_status() === PHP_SESSION_NONE) {
    $currentSavePath = session_save_path();
    if (!$currentSavePath || !@is_writable($currentSavePath)) {
        if (is_dir(SESSION_PATH) && @is_writable(SESSION_PATH)) {
            session_save_path(SESSION_PATH);
        }
    }
    @session_start([
        'cookie_httponly' => true,
        'use_strict_mode' => true
    ]);
}

// Kredensial Admin (Password di-hash menggunakan Bcrypt: default 'admin123')
define('ADMIN_USER', 'admin');
define('ADMIN_PASS_HASH', '$2y$10$6ybHTQ5ysRZx9I2mEroqlejNVMH7u5OuYZ1BXIfWCFHYntkpWG11y');

// Konfigurasi Kontak Notifikasi Admin & Auto-Reply Layanan Publik
define('ADMIN_NOTIFY_EMAIL', 'fachrysatriaputra27@gmail.com');
define('ADMIN_NOTIFY_NAME', 'Admin Pelayanan UPTD PSDA WS Ciliwung-Cisadane');
define('ADMIN_NOTIFY_WA', '085778837136');
define('ADMIN_NOTIFY_WA_INTL', '6285778837136');

/**
 * Helper untuk response JSON terstandarisasi
 */
function jsonResponse($status, $message, $data = null, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Helper untuk membaca berkas JSON
 */
function readJsonFile($filePath, $fallback = []) {
    if (!file_exists($filePath)) {
        return $fallback;
    }
    $content = file_get_contents($filePath);
    $decoded = json_decode($content, true);
    return is_array($decoded) ? $decoded : $fallback;
}

/**
 * Helper untuk menulis berkas JSON secara aman
 */
function writeJsonFile($filePath, $data) {
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    $res = @file_put_contents($filePath, $json, LOCK_EX);
    if ($res === false) {
        $res = @file_put_contents($filePath, $json);
    }
    return $res !== false;
}

/**
 * Helper untuk memeriksa status login admin PHP
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Middleware wajib login Admin untuk endpoint tulis / sensitif
 */
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        jsonResponse('error', 'Akses ditolak. Silakan login terlebih dahulu.', null, 401);
    }
}
