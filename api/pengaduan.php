<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: api/pengaduan.php
 * Deskripsi: REST API Endpoint Formulir Layanan Publik (Pengaduan, Magang/PKL,
 *            Narasumber), Kotak Masuk Dashboard Admin & Notifikasi Email/WA
 * ==============================================================================
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/notifier.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ------------------------------------------------------------------------------
// 1. GET: Ambil Daftar Pengaduan / Layanan Masuk & Konfigurasi (Wajib Login Admin)
// ------------------------------------------------------------------------------
if ($method === 'GET') {
    // Aksi publik: cek status tiket (hanya metadata aman, tanpa data pribadi)
    if (($_GET['action'] ?? '') === 'cek_tiket') {
        $kode = strtoupper(trim($_GET['tiket'] ?? ''));
        if ($kode === '') {
            jsonResponse('error', 'Nomor tiket wajib diisi', null, 400);
        }
        foreach (readJsonFile(PENGADUAN_FILE, []) as $item) {
            if (strtoupper($item['tiket'] ?? '') === $kode) {
                jsonResponse('success', 'Data tiket ditemukan', [
                    'tiket' => $item['tiket'],
                    'labelTipe' => $item['labelTipe'] ?? getServiceTypeLabel($item['tipe'] ?? 'pengaduan'),
                    'lokasi' => $item['lokasi'] ?? '-',
                    'tanggal' => $item['tanggal'] ?? null,
                    'updatedAt' => $item['updatedAt'] ?? null,
                    'status' => $item['status'] ?? 'Menunggu Verifikasi'
                ]);
            }
        }
        jsonResponse('error', 'Nomor tiket tidak ditemukan. Pastikan kode tiket sesuai bukti pengiriman.', null, 404);
    }

    requireAdmin();
    $action = $_GET['action'] ?? 'list';

    if ($action === 'config') {
        $cfg = getNotificationConfig();
        $logs = readJsonFile(NOTIF_LOG_FILE, []);
        jsonResponse('success', 'Konfigurasi notifikasi berhasil dimuat', [
            'config' => $cfg,
            'logs' => array_slice($logs, 0, 50)
        ]);
    }

    $list = readJsonFile(PENGADUAN_FILE, []);
    // Lengkapi record lama bila belum punya atribut labelTipe
    foreach ($list as &$item) {
        if (empty($item['labelTipe'])) {
            $item['labelTipe'] = getServiceTypeLabel($item['tipe'] ?? 'pengaduan');
        }
    }
    unset($item);

    jsonResponse('success', 'Daftar permohonan layanan berhasil dimuat', $list);
}

// ------------------------------------------------------------------------------
// 2. DELETE: Kosongkan Kotak Masuk Pengaduan (Wajib Login Admin)
// ------------------------------------------------------------------------------
if ($method === 'DELETE') {
    requireAdmin();
    writeJsonFile(PENGADUAN_FILE, []);
    jsonResponse('success', 'Kotak masuk layanan berhasil dikosongkan', []);
}

// ------------------------------------------------------------------------------
// 3. POST: Kirim Permohonan Layanan Publik (Publik) atau Aksi Admin
// ------------------------------------------------------------------------------
if ($method === 'POST') {
    $contentType = isset($_SERVER['CONTENT_TYPE']) ? trim($_SERVER['CONTENT_TYPE']) : '';

    // Tangani request JSON (Admin Actions atau JSON Submit)
    if (strpos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        $body = json_decode($raw, true) ?? [];
        $action = $body['action'] ?? '';

        if ($action === 'clear') {
            requireAdmin();
            writeJsonFile(PENGADUAN_FILE, []);
            jsonResponse('success', 'Kotak masuk layanan berhasil dikosongkan', []);
        }

        if ($action === 'delete_one') {
            requireAdmin();
            $tiketTarget = trim($body['tiket'] ?? '');
            $currentList = readJsonFile(PENGADUAN_FILE, []);
            $filtered = array_values(array_filter($currentList, function ($r) use ($tiketTarget) {
                return ($r['tiket'] ?? '') !== $tiketTarget;
            }));
            writeJsonFile(PENGADUAN_FILE, $filtered);
            jsonResponse('success', "Laporan dengan tiket $tiketTarget berhasil dihapus", $filtered);
        }

        if ($action === 'update_status') {
            requireAdmin();
            $tiketTarget = trim($body['tiket'] ?? '');
            $statusBaru = trim($body['status'] ?? 'Diproses');
            $currentList = readJsonFile(PENGADUAN_FILE, []);
            $updatedRecord = null;

            foreach ($currentList as &$r) {
                if (($r['tiket'] ?? '') === $tiketTarget) {
                    $r['status'] = htmlspecialchars($statusBaru, ENT_QUOTES, 'UTF-8');
                    $r['updatedAt'] = date('c');
                    $updatedRecord = $r;
                    break;
                }
            }
            unset($r);

            if (!$updatedRecord) {
                jsonResponse('error', 'Tiket laporan tidak ditemukan', null, 404);
            }

            writeJsonFile(PENGADUAN_FILE, $currentList);

            // Notifikasi otomatis ke user: email + WhatsApp (persetujuan / perubahan status)
            $notif = processStatusChangeNotifications($updatedRecord, $statusBaru);
            $updatedRecord['notifStatus'] = $notif;

            jsonResponse('success', "Status tiket $tiketTarget diperbarui menjadi: $statusBaru", $updatedRecord);
        }

        if ($action === 'telegram_test') {
            requireAdmin();
            $cfg = getNotificationConfig();
            $token = trim($cfg['telegramBotToken'] ?? '');
            if ($token === '') {
                jsonResponse('error', 'Bot Token Telegram belum diisi', null, 400);
            }
            $chatId = telegramDetectChatId($token);
            if ($chatId) {
                $cfg['telegramChatId'] = $chatId;
                writeJsonFile(NOTIF_CONFIG_FILE, $cfg);
            } else {
                $chatId = trim($cfg['telegramChatId'] ?? '');
            }
            if (!$chatId) {
                jsonResponse('error', 'Chat ID belum terdeteksi. Buka bot ADMIN PSDA CILCIS di Telegram dari akun admin lalu tekan /start, kemudian coba lagi.', null, 400);
            }
            $res = telegramApi($token, 'sendMessage', [
                'chat_id' => $chatId,
                'text' => "✅ Tes koneksi berhasil.\nBot ADMIN PSDA CILCIS aktif. Notifikasi laporan pelayanan akan masuk ke chat ini."
            ]);
            if (!empty($res['ok'])) {
                jsonResponse('success', 'Pesan tes terkirim ke Telegram admin', ['chatId' => $chatId]);
            }
            jsonResponse('error', 'Telegram gagal: ' . ($res['description'] ?? 'unknown'), null, 400);
        }

        if ($action === 'save_notif_config') {
            requireAdmin();
            $currentCfg = getNotificationConfig();
            $keep = function ($key) use ($body, $currentCfg) {
                if (!isset($body[$key])) {
                    return $currentCfg[$key] ?? '';
                }
                $val = trim((string)$body[$key]);
                // Jangan hapus token/sandi yang sudah tersimpan bila kolom dikosongkan
                return $val !== '' ? $val : ($currentCfg[$key] ?? '');
            };
            $newCfg = array_merge($currentCfg, [
                'adminEmail' => trim($body['adminEmail'] ?? ADMIN_NOTIFY_EMAIL) ?: ADMIN_NOTIFY_EMAIL,
                'senderEmail' => trim($body['adminEmail'] ?? ADMIN_NOTIFY_EMAIL) ?: ADMIN_NOTIFY_EMAIL,
                'smtpAppPassword' => $keep('smtpAppPassword'),
                'fonnteToken' => $keep('fonnteToken'),
                'telegramBotToken' => $keep('telegramBotToken'),
                'telegramChatId' => $keep('telegramChatId')
            ]);
            writeJsonFile(NOTIF_CONFIG_FILE, $newCfg);
            jsonResponse('success', 'Konfigurasi notifikasi berhasil disimpan secara permanen di server', $newCfg);
        }
    }

    // --------------------------------------------------------------------------
    // Proses Pengiriman Formulir Publik (Pengaduan, Magang/PKL, Narasumber)
    // --------------------------------------------------------------------------
    $source = (strpos($contentType, 'application/json') !== false)
        ? (json_decode(file_get_contents('php://input'), true) ?? [])
        : $_POST;

    $tipe = strtolower(trim($source['tipe'] ?? 'pengaduan'));
    if (!in_array($tipe, ['pengaduan', 'pkl', 'narasumber'], true)) {
        $tipe = 'pengaduan';
    }

    $nama = trim($source['nama'] ?? '');
    $kontak = trim($source['kontak'] ?? '');
    $email = trim($source['email'] ?? '');
    $lokasi = trim($source['lokasi'] ?? '');
    $detail = trim($source['detail'] ?? '');
    $lampiranNama = null;

    // Metadata spesifik sesuai jenis permohonan
    $metadata = [];
    if ($tipe === 'pengaduan') {
        $metadata['kategori'] = trim($source['kategori'] ?? 'Umum');
    } elseif ($tipe === 'narasumber') {
        $metadata['instansi'] = trim($source['instansi'] ?? '');
        $metadata['tanggalAcara'] = trim($source['tanggalAcara'] ?? '');
    } elseif ($tipe === 'pkl') {
        $metadata['nim'] = trim($source['nim'] ?? '');
        $metadata['kampus'] = trim($source['kampus'] ?? '');
        $metadata['jurusan'] = trim($source['jurusan'] ?? '');
        $metadata['periode'] = trim($source['periode'] ?? '');
    } elseif ($tipe === 'data') {
        $metadata['instansi'] = trim($source['instansi'] ?? '');
        $metadata['jenisData'] = trim($source['jenisData'] ?? '');
        $metadata['periodeData'] = trim($source['periodeData'] ?? '');
    }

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
            $mimeOk = true;
            if (in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
                $imgInfo = @getimagesize($fileTmp);
                $mimeOk = $imgInfo && in_array($imgInfo['mime'] ?? '', ['image/jpeg', 'image/png'], true);
            } elseif ($ext === 'pdf' && function_exists('finfo_open')) {
                $finfo = @finfo_open(FILEINFO_MIME_TYPE);
                $mime = $finfo ? @finfo_file($finfo, $fileTmp) : '';
                if ($finfo) @finfo_close($finfo);
                $mimeOk = ($mime === 'application/pdf');
            }
            if (in_array($ext, $allowed, true) && $mimeOk) {
                $cleanName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($fileName));
                $destPath = UPLOADS_PATH . DIRECTORY_SEPARATOR . $cleanName;
                if (move_uploaded_file($fileTmp, $destPath)) {
                    $lampiranNama = 'uploads/' . $cleanName;
                }
            }
        }
    }

    if ($nama === '' || $kontak === '') {
        jsonResponse('error', 'Nama dan nomor kontak WhatsApp wajib diisi', null, 400);
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsonResponse('error', 'Alamat email aktif wajib diisi dengan benar untuk menerima bukti laporan otomatis', null, 400);
    }

    // Buat kode tiket berurutan mulai dari 001 per jenis layanan & reset tiap berganti hari (WIB)
    $prefixMap = [
        'pengaduan' => 'ADU',
        'narasumber' => 'NRS',
        'pkl' => 'PKL',
        'data' => 'DAT'
    ];
    $prefix = $prefixMap[$tipe] ?? 'REQ';
    $currentList = readJsonFile(PENGADUAN_FILE, []);
    $wibTz = new DateTimeZone('Asia/Jakarta');
    $todayWib = (new DateTimeImmutable('now', $wibTz))->format('Y-m-d');
    $maxSeq = 0;
    foreach ($currentList as $existingItem) {
        $itemDate = '';
        if (!empty($existingItem['tanggal'])) {
            try {
                $itemDate = (new DateTimeImmutable((string)$existingItem['tanggal']))->setTimezone($wibTz)->format('Y-m-d');
            } catch (Exception $e) {
                $itemDate = substr((string)$existingItem['tanggal'], 0, 10);
            }
        }
        if ($itemDate === $todayWib && preg_match('/^' . preg_quote($prefix, '/') . '-(\d+)$/i', (string)($existingItem['tiket'] ?? ''), $m)) {
            $maxSeq = max($maxSeq, (int)$m[1]);
        }
    }
    $tiket = $prefix . '-' . str_pad((string)($maxSeq + 1), 3, '0', STR_PAD_LEFT);

    $sanitizedMeta = [];
    foreach ($metadata as $mk => $mv) {
        if ($mv !== '') {
            $sanitizedMeta[$mk] = htmlspecialchars($mv, ENT_QUOTES, 'UTF-8');
        }
    }

    $recordBaru = [
        'tiket' => $tiket,
        'tipe' => htmlspecialchars($tipe, ENT_QUOTES, 'UTF-8'),
        'labelTipe' => getServiceTypeLabel($tipe),
        'nama' => htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'),
        'kontak' => htmlspecialchars($kontak, ENT_QUOTES, 'UTF-8'),
        'email' => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
        'lokasi' => htmlspecialchars($lokasi, ENT_QUOTES, 'UTF-8'),
        'detail' => htmlspecialchars($detail, ENT_QUOTES, 'UTF-8'),
        'metadata' => $sanitizedMeta,
        'lampiran' => $lampiranNama,
        'tanggal' => date('c'),
        'status' => 'Menunggu Verifikasi'
    ];

    // Simpan ke data/pengaduan.json (Dashboard Admin) terlebih dahulu agar laporan tidak hilang
    array_unshift($currentList, $recordBaru);
    writeJsonFile(PENGADUAN_FILE, $currentList);

    // Notifikasi otomatis: Telegram admin, Email admin, Email konfirmasi ke user
    $notifSummary = processNewSubmissionNotifications($recordBaru);

    $currentList[0]['notifikasi'] = [
        'statusTelegram' => $notifSummary['statusTelegram'],
        'statusEmailAdmin' => $notifSummary['statusEmailAdmin'],
        'statusEmailUser' => $notifSummary['statusEmailUser']
    ];
    writeJsonFile(PENGADUAN_FILE, $currentList);

    $responsePayload = $currentList[0];
    $responsePayload['notifDetail'] = $notifSummary;

    jsonResponse('success', "Laporan berhasil dikirim dengan Nomor Tiket: $tiket", $responsePayload);
}

jsonResponse('error', 'Metode HTTP tidak didukung', null, 405);
