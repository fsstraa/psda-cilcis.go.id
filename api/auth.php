<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: api/auth.php
 * Deskripsi: REST API Autentikasi Admin CMS (Session, Rate-Limit, CSRF & Ganti Sandi)
 * ==============================================================================
 */

require_once __DIR__ . '/../includes/config.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_SECONDS', 600); // 10 menit

function getClientIpAddress() {
    return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
}

function checkLoginRateLimit($ip) {
    $all = readJsonFile(LOGIN_ATTEMPTS_FILE, []);
    $now = time();
    $records = isset($all[$ip]) && is_array($all[$ip]) ? $all[$ip] : [];
    $recent = array_values(array_filter($records, function ($ts) use ($now) {
        return ($now - (int)$ts) < LOGIN_LOCKOUT_SECONDS;
    }));

    if (count($recent) >= MAX_LOGIN_ATTEMPTS) {
        $oldest = min($recent);
        $waitSec = max(60, LOGIN_LOCKOUT_SECONDS - ($now - (int)$oldest));
        $waitMin = (int)ceil($waitSec / 60);
        jsonResponse(
            'error',
            "Terlalu banyak percobaan login gagal. Silakan coba kembali dalam {$waitMin} menit.",
            null,
            429
        );
    }
}

function recordFailedLogin($ip) {
    $all = readJsonFile(LOGIN_ATTEMPTS_FILE, []);
    $now = time();
    foreach ($all as $k => $timestamps) {
        if (!is_array($timestamps)) {
            unset($all[$k]);
            continue;
        }
        $filtered = array_values(array_filter($timestamps, function ($ts) use ($now) {
            return ($now - (int)$ts) < LOGIN_LOCKOUT_SECONDS;
        }));
        if (empty($filtered)) {
            unset($all[$k]);
        } else {
            $all[$k] = $filtered;
        }
    }
    if (!isset($all[$ip])) {
        $all[$ip] = [];
    }
    $all[$ip][] = $now;
    writeJsonFile(LOGIN_ATTEMPTS_FILE, $all);
}

function clearFailedLogins($ip) {
    $all = readJsonFile(LOGIN_ATTEMPTS_FILE, []);
    if (isset($all[$ip])) {
        unset($all[$ip]);
        writeJsonFile(LOGIN_ATTEMPTS_FILE, $all);
    }
}

// 1. GET: Cek Status Login & Token CSRF
if ($method === 'GET') {
    $isLogged = isAdminLoggedIn();
    $creds = getAdminCredentials();
    jsonResponse('success', $isLogged ? 'Admin aktif' : 'Belum login', [
        'isLoggedIn' => $isLogged,
        'user' => $isLogged ? ($_SESSION['admin_user'] ?? $creds['username']) : null,
        'csrfToken' => $isLogged ? getCsrfToken() : null,
        'isDefaultPassword' => $isLogged ? $creds['isDefaultPassword'] : false
    ]);
}

// 2. POST: Login, Logout, atau Ganti Kata Sandi
if ($method === 'POST') {
    $raw = file_get_contents('php://input');
    $body = json_decode($raw, true);
    if (!is_array($body)) {
        $body = $_POST;
    }

    $action = $body['action'] ?? 'login';

    // A. Logout
    if ($action === 'logout') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        @session_destroy();
        jsonResponse('success', 'Logout berhasil');
    }

    // B. Ganti Username & Kata Sandi Admin (Wajib Login + CSRF Valid)
    if ($action === 'change_password') {
        requireAdmin();

        $creds = getAdminCredentials();
        $currentPassword = (string)($body['currentPassword'] ?? '');
        $newPassword = (string)($body['newPassword'] ?? '');
        $newUsername = trim((string)($body['newUsername'] ?? $creds['username']));

        if (!password_verify($currentPassword, $creds['passwordHash'])) {
            jsonResponse('error', 'Kata sandi saat ini tidak sesuai.', null, 400);
        }
        if (!preg_match('/^[a-zA-Z0-9_.-]{3,32}$/', $newUsername)) {
            jsonResponse('error', 'Username baru harus 3-32 karakter (huruf, angka, titik, garis bawah, atau strip).', null, 400);
        }
        if (strlen($newPassword) < 8) {
            jsonResponse('error', 'Kata sandi baru minimal 8 karakter.', null, 400);
        }
        if (strtolower($newPassword) === 'admin123' || strtolower($newPassword) === 'password') {
            jsonResponse('error', 'Gunakan kata sandi baru yang kuat dan tidak mudah ditebak.', null, 400);
        }

        $authData = [
            'username' => $newUsername,
            'passwordHash' => password_hash($newPassword, PASSWORD_BCRYPT),
            'updatedAt' => date('c')
        ];

        if (!writeJsonFile(ADMIN_AUTH_FILE, $authData)) {
            jsonResponse('error', 'Gagal menyimpan kredensial baru ke server.', null, 500);
        }

        session_regenerate_id(true);
        $_SESSION['admin_user'] = $newUsername;
        $_SESSION['last_activity'] = time();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        jsonResponse('success', 'Username dan kata sandi administrator berhasil diperbarui.', [
            'user' => $newUsername,
            'csrfToken' => $_SESSION['csrf_token'],
            'isDefaultPassword' => false
        ]);
    }

    // C. Login Admin
    $ip = getClientIpAddress();
    checkLoginRateLimit($ip);

    $username = trim((string)($body['username'] ?? ''));
    $password = (string)($body['password'] ?? '');
    $creds = getAdminCredentials();

    if ($username === $creds['username'] && password_verify($password, $creds['passwordHash'])) {
        clearFailedLogins($ip);
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $creds['username'];
        $_SESSION['login_time'] = time();
        $_SESSION['last_activity'] = time();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        jsonResponse('success', 'Login berhasil', [
            'isLoggedIn' => true,
            'user' => $creds['username'],
            'csrfToken' => $_SESSION['csrf_token'],
            'isDefaultPassword' => $creds['isDefaultPassword']
        ]);
    }

    recordFailedLogin($ip);
    jsonResponse('error', 'Username atau kata sandi salah.', null, 401);
}

jsonResponse('error', 'Metode HTTP tidak didukung', null, 405);
