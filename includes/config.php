<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: includes/config.php
 * Deskripsi: Konfigurasi Dasar, Path Konstanta, Keamanan Sesi, CSRF & Helper JSON
 * ==============================================================================
 */

// Definisi Konstanta Path Folder & Berkas
define('BASE_PATH', dirname(__DIR__));
define('DATA_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'data');
define('SESSION_PATH', DATA_PATH . DIRECTORY_SEPARATOR . 'sessions');
define('UPLOADS_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'uploads');
define('UPLOADS_IMG_PATH', UPLOADS_PATH . DIRECTORY_SEPARATOR . 'images');
define('DATA_FILE', DATA_PATH . DIRECTORY_SEPARATOR . 'psda_data.json');
define('PENGADUAN_FILE', DATA_PATH . DIRECTORY_SEPARATOR . 'pengaduan.json');
define('NOTIF_LOG_FILE', DATA_PATH . DIRECTORY_SEPARATOR . 'notifikasi_log.json');
define('NOTIF_CONFIG_FILE', DATA_PATH . DIRECTORY_SEPARATOR . 'notifikasi_config.json');
define('ADMIN_AUTH_FILE', DATA_PATH . DIRECTORY_SEPARATOR . 'admin_auth.json');
define('LOGIN_ATTEMPTS_FILE', DATA_PATH . DIRECTORY_SEPARATOR . 'login_attempts.json');
define('ADMIN_IDLE_TIMEOUT', 7200); // 2 jam tidak aktif otomatis logout

// Pastikan folder data, sessions, uploads, dan uploads/images tersedia
foreach ([DATA_PATH, SESSION_PATH, UPLOADS_PATH, UPLOADS_IMG_PATH] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Header keamanan dasar untuk respons HTTP web (diabaikan pada mode CLI build)
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

// Mulai session secara aman jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    $currentSavePath = session_save_path();
    if (!$currentSavePath || !@is_writable($currentSavePath)) {
        if (is_dir(SESSION_PATH) && @is_writable(SESSION_PATH)) {
            session_save_path(SESSION_PATH);
        }
    }
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    @session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => $isHttps,
        'use_strict_mode' => true
    ]);
}

// Kredensial Bootstrap Awal (Segera ganti melalui menu Keamanan Akun di CMS atau env server)
define('ADMIN_USER', 'admin');
define('ADMIN_PASS_HASH', '$2y$10$6ybHTQ5ysRZx9I2mEroqlejNVMH7u5OuYZ1BXIfWCFHYntkpWG11y');

// Default Kontak Notifikasi Resmi Instansi (Override lokal disimpan di data/notifikasi_config.json)
define('ADMIN_NOTIFY_EMAIL', 'dissda@jabarprov.go.id');
define('ADMIN_NOTIFY_NAME', 'Admin Pelayanan UPTD PSDA WS Ciliwung-Cisadane');
define('ADMIN_NOTIFY_WA', '');
define('ADMIN_NOTIFY_WA_INTL', '622518355254');

/**
 * Helper untuk response JSON terstandarisasi
 */
function jsonResponse($status, $message, $data = null, $code = 200) {
    http_response_code($code);
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
    }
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
    $content = @file_get_contents($filePath);
    if ($content === false) {
        return $fallback;
    }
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
 * Ambil kredensial admin aktif (data/admin_auth.json -> ENV -> Bootstrap)
 */
function getAdminCredentials() {
    if (file_exists(ADMIN_AUTH_FILE)) {
        $stored = readJsonFile(ADMIN_AUTH_FILE, []);
        if (!empty($stored['username']) && !empty($stored['passwordHash'])) {
            return [
                'username' => (string)$stored['username'],
                'passwordHash' => (string)$stored['passwordHash'],
                'isDefaultPassword' => false
            ];
        }
    }

    $envUser = getenv('PSDA_ADMIN_USER');
    $envHash = getenv('PSDA_ADMIN_PASS_HASH');
    if (!empty($envUser) && !empty($envHash)) {
        return [
            'username' => (string)$envUser,
            'passwordHash' => (string)$envHash,
            'isDefaultPassword' => false
        ];
    }

    return [
        'username' => ADMIN_USER,
        'passwordHash' => ADMIN_PASS_HASH,
        'isDefaultPassword' => true
    ];
}

/**
 * Ambil atau buat token CSRF berbasis session
 */
function getCsrfToken() {
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifikasi token CSRF dari header X-CSRF-Token atau body
 */
function verifyCsrfToken($providedToken = null) {
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    if ($sessionToken === '') {
        return false;
    }
    if ($providedToken === null) {
        $providedToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
    }
    return is_string($providedToken) && $providedToken !== '' && hash_equals($sessionToken, $providedToken);
}

/**
 * Helper untuk memeriksa status login admin PHP beserta batas waktu idle
 */
function isAdminLoggedIn() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        return false;
    }
    if (isset($_SESSION['last_activity']) && (time() - (int)$_SESSION['last_activity'] > ADMIN_IDLE_TIMEOUT)) {
        $_SESSION = [];
        @session_destroy();
        return false;
    }
    $_SESSION['last_activity'] = time();
    return true;
}

/**
 * Middleware wajib login Admin + proteksi CSRF untuk operasi tulis/hapus
 */
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        jsonResponse('error', 'Akses ditolak atau sesi berakhir. Silakan login kembali.', null, 401);
    }
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    if (in_array($method, ['POST', 'PUT', 'DELETE', 'PATCH'], true)) {
        if (!verifyCsrfToken()) {
            jsonResponse('error', 'Token keamanan (CSRF) tidak valid atau kedaluwarsa. Silakan muat ulang halaman Admin.', null, 403);
        }
    }
}
