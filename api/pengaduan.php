<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: api/pengaduan.php
 * Deskripsi: REST API Endpoint Formulir Layanan Publik & Kotak Masuk Admin
 * ==============================================================================
 */

require_once __DIR__ . '/../includes/config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ------------------------------------------------------------------------------
// 1. GET: Ambil Daftar Pengaduan Masuk (Wajib Login Admin)
// ------------------------------------------------------------------------------
if ($method === 'GET') {
    requireAdmin();
    $list = readJsonFile(PENGADUAN_FILE, []);
    jsonResponse('success', 'Daftar pengaduan berhasil dimuat', $list);
}

// ------------------------------------------------------------------------------
// 2. DELETE: Kosongkan Kotak Masuk Pengaduan (Wajib Login Admin)
// ------------------------------------------------------------------------------
if ($method === 'DELETE') {
    requireAdmin();
    writeJsonFile(PENGADUAN_FILE, []);
    jsonResponse('success', 'Kotak masuk pengaduan berhasil dikosongkan', []);
}

// ------------------------------------------------------------------------------
// 3. POST: Kirim Permohonan Layanan Publik / Pengaduan (Publik)
// ------------------------------------------------------------------------------
if ($method === 'POST') {
    $contentType = isset($_SERVER['CONTENT_TYPE']) ? trim($_SERVER['CONTENT_TYPE']) : '';

    $tipe = 'pengaduan';
    $nama = '';
    $kontak = '';
    $lokasi = '';
    $detail = '';
    $lampiranNama = null;

    if (strpos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        $body = json_decode($raw, true) ?? [];
        if (($body['action'] ?? '') === 'clear') {
            requireAdmin();
            writeJsonFile(PENGADUAN_FILE, []);
            jsonResponse('success', 'Kotak masuk pengaduan berhasil dikosongkan', []);
        }
        $tipe = $body['tipe'] ?? 'pengaduan';
        $nama = trim($body['nama'] ?? '');
        $kontak = trim($body['kontak'] ?? '');
        $lokasi = trim($body['lokasi'] ?? '');
        $detail = trim($body['detail'] ?? '');
    } else {
        $tipe = $_POST['tipe'] ?? 'pengaduan';
        $nama = trim($_POST['nama'] ?? '');
        $kontak = trim($_POST['kontak'] ?? '');
        $lokasi = trim($_POST['lokasi'] ?? '');
        $detail = trim($_POST['detail'] ?? '');

        // Tangani unggahan berkas dari field 'lampiran' (atau 'berkas')
        $uploadKey = isset($_FILES['lampiran']) ? 'lampiran' : (isset($_FILES['berkas']) ? 'berkas' : null);
        if ($uploadKey && $_FILES[$uploadKey]['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES[$uploadKey];
            $fileSize = $file['size'];
            $fileName = $file['name'];
            $fileTmp  = $file['tmp_name'];

            if ($fileSize <= 5 * 1024 * 1024) {
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
                if (in_array($ext, $allowed, true)) {
                    $cleanName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($fileName));
                    $destPath = UPLOADS_PATH . DIRECTORY_SEPARATOR . $cleanName;
                    if (move_uploaded_file($fileTmp, $destPath)) {
                        $lampiranNama = 'uploads/' . $cleanName;
                    }
                }
            }
        }
    }

    if ($nama === '' || $kontak === '') {
        jsonResponse('error', 'Nama dan kontak WhatsApp wajib diisi', null, 400);
    }

    $tiket = 'REQ-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

    $recordBaru = [
        'tiket' => $tiket,
        'tipe' => htmlspecialchars($tipe, ENT_QUOTES, 'UTF-8'),
        'nama' => htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'),
        'kontak' => htmlspecialchars($kontak, ENT_QUOTES, 'UTF-8'),
        'lokasi' => htmlspecialchars($lokasi, ENT_QUOTES, 'UTF-8'),
        'detail' => htmlspecialchars($detail, ENT_QUOTES, 'UTF-8'),
        'lampiran' => $lampiranNama,
        'tanggal' => date('c'),
        'status' => 'Menunggu Verifikasi'
    ];

    $currentList = readJsonFile(PENGADUAN_FILE, []);
    array_unshift($currentList, $recordBaru);
    writeJsonFile(PENGADUAN_FILE, $currentList);

    jsonResponse('success', "Permohonan berhasil dikirim dengan Nomor Tiket: $tiket", $recordBaru);
}

jsonResponse('error', 'Metode HTTP tidak didukung', null, 405);
