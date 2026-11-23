<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: api/data.php
 * Deskripsi: REST API Endpoint untuk Membaca (GET Publik) & Menyimpan (POST Admin)
 * ==============================================================================
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/tma_resmi.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ------------------------------------------------------------------------------
// 1. GET: Ambil Data Publik PSDA + Sinkronisasi Otomatis Telemetri Resmi BBWS/DSDA
// ------------------------------------------------------------------------------
if ($method === 'GET') {
    $forceSync = isset($_GET['force_tma']) && $_GET['force_tma'] == '1';
    $syncResult = syncOfficialTMAData($forceSync);
    $data = $syncResult['data'] ?? readJsonFile(DATA_FILE, []);
    // Pastikan data pengaduan warga tidak pernah bocor lewat endpoint publik
    unset($data['pengaduanMasuk']);
    jsonResponse('success', 'Data PSDA & Telemetri Resmi BBWS berhasil dimuat', $data);
}

// ------------------------------------------------------------------------------
// 2. POST: Simpan / Perbarui Data PSDA (Wajib Login Admin)
// ------------------------------------------------------------------------------
if ($method === 'POST') {
    requireAdmin();

    $rawInput = file_get_contents('php://input');
    $payload = json_decode($rawInput, true);

    if (!$payload || !is_array($payload)) {
        jsonResponse('error', 'Payload JSON tidak valid', null, 400);
    }

    // Abaikan key pengaduanMasuk karena pengaduan dikelola terpisah di pengaduan.json
    unset($payload['pengaduanMasuk']);

    $saved = writeJsonFile(DATA_FILE, $payload);

    if ($saved) {
        jsonResponse('success', 'Data PSDA berhasil disimpan ke server', $payload);
    } else {
        jsonResponse('error', 'Gagal menulis ke berkas penyimpanan server', null, 500);
    }
}

jsonResponse('error', 'Metode HTTP tidak didukung', null, 405);
