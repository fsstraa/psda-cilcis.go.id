<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: api/auth.php
 * Deskripsi: REST API Endpoint Autentikasi Admin CMS (Session & Password Hash)
 * ==============================================================================
 */

require_once __DIR__ . '/../includes/config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 1. GET: Cek Status Login
if ($method === 'GET') {
    $isLogged = isAdminLoggedIn();
    jsonResponse('success', $isLogged ? 'Admin aktif' : 'Belum login', [
        'isLoggedIn' => $isLogged,
        'user' => $isLogged ? ($_SESSION['admin_user'] ?? ADMIN_USER) : null
    ]);
}

// 2. POST: Aksi Login atau Logout
if ($method === 'POST') {
    $raw = file_get_contents('php://input');
    $body = json_decode($raw, true) ?? $_POST;

    $action = $body['action'] ?? 'login';

    if ($action === 'logout') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        jsonResponse('success', 'Logout berhasil');
    }

    $username = trim($body['username'] ?? '');
    $password = (string)($body['password'] ?? '');

    if ($username === ADMIN_USER && password_verify($password, ADMIN_PASS_HASH)) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = ADMIN_USER;
        $_SESSION['login_time'] = time();

        jsonResponse('success', 'Login berhasil', [
            'isLoggedIn' => true,
            'user' => ADMIN_USER
        ]);
    } else {
        jsonResponse('error', 'Username atau password salah', null, 401);
    }
}

jsonResponse('error', 'Metode HTTP tidak didukung', null, 405);
