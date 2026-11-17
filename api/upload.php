<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: api/upload.php
 * Deskripsi: Endpoint Unggah Gambar Khusus Admin (Slider Beranda, Profil, Pegawai)
 * ==============================================================================
 */

require_once __DIR__ . '/../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse('error', 'Metode HTTP tidak didukung', null, 405);
}

requireAdmin();

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    jsonResponse('error', 'Berkas gambar tidak ditemukan atau gagal diunggah', null, 400);
}

$file = $_FILES['image'];

// Validasi ukuran maks 5MB
if ($file['size'] > 5 * 1024 * 1024) {
    jsonResponse('error', 'Ukuran gambar melebihi batas maksimal 5MB', null, 400);
}

// Validasi MIME asli berkas gambar
$imgInfo = @getimagesize($file['tmp_name']);
$allowedMimes = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp'
];

if (!$imgInfo || !isset($allowedMimes[$imgInfo['mime']])) {
    jsonResponse('error', 'Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.', null, 400);
}

$ext = $allowedMimes[$imgInfo['mime']];
$filename = 'img_' . date('Ymd_His') . '_' . substr(bin2hex(random_bytes(4)), 0, 8) . '.' . $ext;
$destPath = UPLOADS_IMG_PATH . DIRECTORY_SEPARATOR . $filename;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    jsonResponse('error', 'Gagal menyimpan gambar ke direktori server', null, 500);
}

jsonResponse('success', 'Gambar berhasil diunggah', [
    'url' => 'uploads/images/' . $filename
]);
