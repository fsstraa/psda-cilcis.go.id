<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: api/lampiran.php
 * Deskripsi: Endpoint Unduh Berkas Lampiran Pengaduan (Wajib Login Admin)
 * ==============================================================================
 */

require_once __DIR__ . '/../includes/config.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    jsonResponse('error', 'Metode HTTP tidak didukung', null, 405);
}

requireAdmin();

$rawFile = (string)($_GET['file'] ?? '');
$name = basename($rawFile);
if ($name === '' || $name[0] === '.' || !preg_match('/^[a-zA-Z0-9_.\-]+$/', $name)) {
    jsonResponse('error', 'Nama berkas tidak valid', null, 400);
}

$uploadsRoot = realpath(UPLOADS_PATH);
$targetPath = realpath(UPLOADS_PATH . DIRECTORY_SEPARATOR . $name);
if (!$uploadsRoot || !$targetPath || strpos($targetPath, $uploadsRoot . DIRECTORY_SEPARATOR) !== 0 || !is_file($targetPath)) {
    jsonResponse('error', 'Berkas lampiran tidak ditemukan', null, 404);
}

$ext = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));
$mimeMap = [
    'pdf'  => 'application/pdf',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'doc'  => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
];
if (!isset($mimeMap[$ext])) {
    jsonResponse('error', 'Tipe berkas tidak diizinkan', null, 403);
}

header('Content-Type: ' . $mimeMap[$ext]);
header('Content-Length: ' . filesize($targetPath));
header('Content-Disposition: inline; filename="' . $name . '"');
header('Cache-Control: private, no-store');
readfile($targetPath);
exit;
