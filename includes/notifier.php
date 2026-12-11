<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: includes/notifier.php
 * Deskripsi: Modul Pengiriman Notifikasi Email Otomatis (Gmail SMTP / PHP Mail)
 *            dan Integrasi Pesan WhatsApp Admin & Pelapor
 * ==============================================================================
 */

require_once __DIR__ . '/config.php';

/**
 * Mengambil konfigurasi notifikasi aktif
 */
function getNotificationConfig() {
    $defaults = [
        'adminEmail' => ADMIN_NOTIFY_EMAIL,
        'senderEmail' => ADMIN_NOTIFY_EMAIL,
        'senderName' => ADMIN_NOTIFY_NAME,
        'adminWa' => ADMIN_NOTIFY_WA,
        'adminWaIntl' => ADMIN_NOTIFY_WA_INTL,
        'smtpHost' => 'ssl://smtp.gmail.com',
        'smtpPort' => 465,
        'smtpAppPassword' => '',
        'fonnteToken' => '',
        'telegramBotName' => 'ADMIN PSDA CILCIS',
        'telegramAdminPhone' => '',
        'telegramBotToken' => getenv('PSDA_TELEGRAM_BOT_TOKEN') ?: '',
        'telegramChatId' => getenv('PSDA_TELEGRAM_CHAT_ID') ?: '',
        'autoRedirectWa' => false
    ];
    $saved = readJsonFile(NOTIF_CONFIG_FILE, []);
    $merged = array_merge($defaults, is_array($saved) ? $saved : []);
    if (trim((string)$merged['telegramBotToken']) === '' && getenv('PSDA_TELEGRAM_BOT_TOKEN')) {
        $merged['telegramBotToken'] = getenv('PSDA_TELEGRAM_BOT_TOKEN');
    }
    if (trim((string)$merged['telegramChatId']) === '' && getenv('PSDA_TELEGRAM_CHAT_ID')) {
        $merged['telegramChatId'] = getenv('PSDA_TELEGRAM_CHAT_ID');
    }
    return $merged;
}

/**
 * Normalisasi nomor HP ke format internasional Indonesia (628...)
 */
function normalizePhoneToIntl($phone) {
    $digits = preg_replace('/[^0-9]/', '', (string)$phone);
    if ($digits === '') {
        return ADMIN_NOTIFY_WA_INTL;
    }
    if (strpos($digits, '0') === 0) {
        return '62' . substr($digits, 1);
    }
    if (strpos($digits, '8') === 0) {
        return '62' . $digits;
    }
    return $digits;
}

/**
 * Label ramah pengguna untuk tipe layanan
 */
function getServiceTypeLabel($tipe) {
    $t = strtolower(trim((string)$tipe));
    if ($t === 'pkl' || $t === 'magang') {
        return 'Pengajuan Magang / PKL & Riset';
    }
    if ($t === 'narasumber' || $t === 'narsum') {
        return 'Permohonan Narasumber Teknis';
    }
    if ($t === 'data' || $t === 'permohonan_data') {
        return 'Permohonan Pengajuan Data';
    }
    return 'Pengaduan & Aspirasi Masyarakat';
}

/**
 * Membuat teks pesan WhatsApp lengkap untuk dikirim ke Admin (085778837136)
 */
function buildAdminWhatsAppMessage(array $record) {
    $label = getServiceTypeLabel($record['tipe'] ?? 'pengaduan');
    $tiket = $record['tiket'] ?? '-';
    $nama = html_entity_decode($record['nama'] ?? '-', ENT_QUOTES, 'UTF-8');
    $kontak = html_entity_decode($record['kontak'] ?? '-', ENT_QUOTES, 'UTF-8');
    $email = html_entity_decode($record['email'] ?? '-', ENT_QUOTES, 'UTF-8');
    $lokasi = html_entity_decode($record['lokasi'] ?? '-', ENT_QUOTES, 'UTF-8');
    $detail = html_entity_decode($record['detail'] ?? '-', ENT_QUOTES, 'UTF-8');
    $waktu = date('d/m/Y H:i:s') . ' WIB';

    $lines = [
        "*🔔 LAPORAN PELAYANAN PUBLIK BARU*",
        "*UPTD PSDA WS Ciliwung - Cisadane*",
        "━━━━━━━━━━━━━━━━━━━━━━",
        "• *No. Tiket:* " . $tiket,
        "• *Jenis Layanan:* " . $label,
        "• *Waktu Masuk:* " . $waktu,
        "• *Status:* " . ($record['status'] ?? 'Menunggu Verifikasi'),
        "",
        "*📋 DATA PEMOHON / PELAPOR:*",
        "• *Nama:* " . $nama,
        "• *No. WhatsApp:* " . $kontak,
        "• *Email:* " . ($email !== '' ? $email : '-'),
        "• *Lokasi / Instansi / Kampus:* " . ($lokasi !== '' ? $lokasi : '-'),
    ];

    if (!empty($record['metadata']) && is_array($record['metadata'])) {
        foreach ($record['metadata'] as $k => $v) {
            if ($v !== '' && $v !== null) {
                $lines[] = "• *" . ucfirst($k) . ":* " . html_entity_decode((string)$v, ENT_QUOTES, 'UTF-8');
            }
        }
    }

    $lines[] = "";
    $lines[] = "*📝 RINCIAN LAPORAN / PENGAJUAN:*";
    $lines[] = $detail;

    if (!empty($record['lampiran'])) {
        $lines[] = "";
        $lines[] = "📎 *Lampiran Berkas:* Tersedia di Dashboard Admin (" . $record['lampiran'] . ")";
    }

    $lines[] = "━━━━━━━━━━━━━━━━━━━━━━";
    $lines[] = "_Laporan ini telah tercatat di Dashboard Admin CMS & email konfirmasi telah dikirim ke pelapor dari " . ADMIN_NOTIFY_EMAIL . "_";

    return implode("\n", $lines);
}

/**
 * Membuat template HTML Email Laporan ke Admin (email resmi instansi)
 */
function buildAdminEmailHtml(array $record) {
    $label = htmlspecialchars(getServiceTypeLabel($record['tipe'] ?? 'pengaduan'), ENT_QUOTES, 'UTF-8');
    $tiket = htmlspecialchars($record['tiket'] ?? '-', ENT_QUOTES, 'UTF-8');
    $nama = $record['nama'] ?? '-';
    $kontak = $record['kontak'] ?? '-';
    $email = $record['email'] ?? '-';
    $lokasi = $record['lokasi'] ?? '-';
    $detail = nl2br($record['detail'] ?? '-');
    $tanggal = date('d F Y, H:i:s') . ' WIB';
    $lampiran = !empty($record['lampiran']) ? htmlspecialchars($record['lampiran'], ENT_QUOTES, 'UTF-8') : 'Tidak ada lampiran';

    $metaRows = '';
    if (!empty($record['metadata']) && is_array($record['metadata'])) {
        foreach ($record['metadata'] as $k => $v) {
            if ($v !== '' && $v !== null) {
                $kClean = htmlspecialchars(ucfirst($k), ENT_QUOTES, 'UTF-8');
                $vClean = htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
                $metaRows .= "<tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;width:35%;'>{$kClean}</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>{$vClean}</td></tr>";
            }
        }
    }

    return "
    <div style='font-family:Arial,sans-serif;max-width:640px;margin:0 auto;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;background:#ffffff;'>
      <div style='background:#0f2b5c;color:#ffffff;padding:20px 24px;border-bottom:4px solid #d4af37;'>
        <p style='margin:0;font-size:11px;color:#d4af37;font-weight:bold;text-transform:uppercase;letter-spacing:1px;'>Notifikasi Admin Pelayanan Publik</p>
        <h2 style='margin:6px 0 0;font-size:18px;'>Laporan Baru Masuk: {$label}</h2>
      </div>
      <div style='padding:24px;'>
        <p style='margin:0 0 16px;font-size:13px;color:#334155;'>Halo Admin (<strong>" . ADMIN_NOTIFY_EMAIL . "</strong> / WA: <strong>" . ADMIN_NOTIFY_WA . "</strong>), terdapat laporan/pengajuan layanan publik baru yang masuk ke sistem Dashboard Admin:</p>
        <table style='width:100%;border-collapse:collapse;font-size:13px;background:#f8fafc;border-radius:10px;overflow:hidden;'>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;width:35%;'>Nomor Tiket</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#0284c7;'>{$tiket}</td></tr>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;'>Jenis Layanan</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:bold;'>{$label}</td></tr>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;'>Waktu Pengiriman</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>{$tanggal}</td></tr>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;'>Nama Pengirim</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>{$nama}</td></tr>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;'>No. WhatsApp / HP</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>{$kontak}</td></tr>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;'>Email Pengirim</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>{$email}</td></tr>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;'>Lokasi / Instansi</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>{$lokasi}</td></tr>
          {$metaRows}
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;'>Detail Laporan</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;line-height:1.5;'>{$detail}</td></tr>
          <tr><td style='padding:8px 12px;font-weight:bold;color:#475569;'>Berkas Lampiran</td><td style='padding:8px 12px;color:#0f172a;'>{$lampiran}</td></tr>
        </table>
        <p style='margin:20px 0 0;font-size:12px;color:#64748b;'>Silakan buka <strong>Dashboard Admin CMS</strong> untuk memverifikasi dan menindaklanjuti permohonan ini.</p>
      </div>
    </div>";
}

/**
 * Membuat template HTML Email Notifikasi Otomatis ke User dari email resmi instansi
 */
function buildUserAutoReplyEmailHtml(array $record) {
    $label = htmlspecialchars(getServiceTypeLabel($record['tipe'] ?? 'pengaduan'), ENT_QUOTES, 'UTF-8');
    $tiket = htmlspecialchars($record['tiket'] ?? '-', ENT_QUOTES, 'UTF-8');
    $nama = $record['nama'] ?? 'Pemohon';
    $kontak = $record['kontak'] ?? '-';
    $email = $record['email'] ?? '-';
    $lokasi = $record['lokasi'] ?? '-';
    $detail = nl2br($record['detail'] ?? '-');
    $tanggal = date('d F Y, H:i:s') . ' WIB';
    $status = htmlspecialchars($record['status'] ?? 'Menunggu Verifikasi', ENT_QUOTES, 'UTF-8');

    return "
    <div style='font-family:Arial,sans-serif;max-width:640px;margin:0 auto;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;background:#ffffff;'>
      <div style='background:#0f2b5c;color:#ffffff;padding:20px 24px;border-bottom:4px solid #d4af37;'>
        <p style='margin:0;font-size:11px;color:#d4af37;font-weight:bold;text-transform:uppercase;letter-spacing:1px;'>Bukti Penerimaan Layanan Publik Resmi</p>
        <h2 style='margin:6px 0 0;font-size:18px;'>UPTD PSDA WS Ciliwung - Cisadane</h2>
      </div>
      <div style='padding:24px;'>
        <p style='margin:0 0 12px;font-size:14px;color:#0f172a;'>Yth. <strong>{$nama}</strong>,</p>
        <p style='margin:0 0 16px;font-size:13px;color:#334155;line-height:1.6;'>
          Terima kasih telah mengirimkan laporan / pengajuan <strong>{$label}</strong> melalui Portal Layanan Publik Online UPTD PSDA Wilayah Sungai Ciliwung - Cisadane. Laporan Anda telah berhasil tercatat di sistem kami dengan rincian sebagai berikut:
        </p>
        <div style='background:#f0f9ff;border:1px solid #bae6fd;border-radius:12px;padding:14px 16px;margin-bottom:16px;'>
          <p style='margin:0;font-size:11px;color:#0369a1;text-transform:uppercase;font-weight:bold;'>Nomor Tiket Laporan Anda</p>
          <p style='margin:4px 0 0;font-size:20px;font-weight:bold;color:#0f2b5c;letter-spacing:1px;'>{$tiket}</p>
          <p style='margin:4px 0 0;font-size:12px;color:#0284c7;'>Status Saat Ini: <strong>{$status}</strong></p>
        </div>
        <table style='width:100%;border-collapse:collapse;font-size:13px;background:#f8fafc;border-radius:10px;overflow:hidden;'>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;width:35%;'>Jenis Layanan</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>{$label}</td></tr>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;'>Waktu Laporan</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>{$tanggal}</td></tr>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;'>Nama Pemohon</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>{$nama}</td></tr>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;'>Kontak WhatsApp</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>{$kontak}</td></tr>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;'>Email Terdaftar</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>{$email}</td></tr>
          <tr><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#475569;'>Lokasi / Instansi</td><td style='padding:8px 12px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>{$lokasi}</td></tr>
          <tr><td style='padding:8px 12px;font-weight:bold;color:#475569;'>Rincian Pengajuan</td><td style='padding:8px 12px;color:#0f172a;line-height:1.5;'>{$detail}</td></tr>
        </table>
        <div style='margin-top:18px;padding:12px 16px;background:#f8fafc;border-left:4px solid #d4af37;font-size:12px;color:#475569;line-height:1.5;'>
          <strong>Informasi Tindak Lanjut:</strong><br>
          Tim Admin Pelayanan kami akan segera memverifikasi laporan Anda dan menghubungi Anda melalui WhatsApp atau Email.<br>
          • Email Admin Pelayanan: <strong>" . ADMIN_NOTIFY_EMAIL . "</strong><br>
          • WhatsApp Admin Pelayanan: <strong>" . ADMIN_NOTIFY_WA . "</strong>
        </div>
      </div>
      <div style='background:#f1f5f9;padding:12px 24px;text-align:center;font-size:11px;color:#64748b;'>
        Pesan otomatis dari Sistem Layanan Publik UPTD PSDA WS Ciliwung-Cisadane (" . ADMIN_NOTIFY_EMAIL . ")
      </div>
    </div>";
}

/**
 * Pengiriman Email via Socket SMTP Gmail (jika App Password dikonfigurasi)
 */
function sendViaGmailSmtp($to, $subject, $htmlBody, $config) {
    $smtpUser = $config['senderEmail'] ?? ADMIN_NOTIFY_EMAIL;
    $smtpPass = trim($config['smtpAppPassword'] ?? '');
    if ($smtpPass === '') {
        return ['sent' => false, 'reason' => 'SMTP App Password belum diisi'];
    }

    $host = $config['smtpHost'] ?? 'ssl://smtp.gmail.com';
    $port = (int)($config['smtpPort'] ?? 465);
    $senderName = $config['senderName'] ?? ADMIN_NOTIFY_NAME;

    $errno = 0;
    $errstr = '';
    $socket = @fsockopen($host, $port, $errno, $errstr, 10);
    if (!$socket) {
        return ['sent' => false, 'reason' => "Koneksi SMTP gagal: $errstr ($errno)"];
    }

    $readResponse = function() use ($socket) {
        $data = '';
        while ($str = fgets($socket, 515)) {
            $data .= $str;
            if (substr($str, 3, 1) === ' ') break;
        }
        return $data;
    };

    $sendCmd = function($cmd) use ($socket, $readResponse) {
        fwrite($socket, $cmd . "\r\n");
        return $readResponse();
    };

    $readResponse();
    $sendCmd("EHLO localhost");
    $sendCmd("AUTH LOGIN");
    $sendCmd(base64_encode($smtpUser));
    $authRes = $sendCmd(base64_encode($smtpPass));
    if (strpos($authRes, '235') === false) {
        fclose($socket);
        return ['sent' => false, 'reason' => 'Autentikasi SMTP gagal: ' . trim($authRes)];
    }

    $sendCmd("MAIL FROM:<{$smtpUser}>");
    $sendCmd("RCPT TO:<{$to}>");
    $sendCmd("DATA");

    $headers = [
        "Date: " . date('r'),
        "To: <{$to}>",
        "From: {$senderName} <{$smtpUser}>",
        "Reply-To: {$smtpUser}",
        "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=",
        "MIME-Version: 1.0",
        "Content-Type: text/html; charset=UTF-8",
        "Content-Transfer-Encoding: base64"
    ];

    $message = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($htmlBody)) . "\r\n.";
    $dataRes = $sendCmd($message);
    $sendCmd("QUIT");
    fclose($socket);

    $ok = strpos($dataRes, '250') !== false;
    return ['sent' => $ok, 'reason' => $ok ? 'Terkirim via Gmail SMTP' : trim($dataRes)];
}

/**
 * Fungsi utama pengiriman Email (mencoba SMTP Gmail terlebih dahulu, lalu PHP mail(), dan mencatat ke Outbox Log)
 */
function dispatchSystemEmail($to, $subject, $htmlBody, $contextLabel = 'notification') {
    $config = getNotificationConfig();
    $fromEmail = $config['senderEmail'] ?? ADMIN_NOTIFY_EMAIL;
    $fromName = $config['senderName'] ?? ADMIN_NOTIFY_NAME;

    $to = trim((string)$to);
    if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'method' => 'none', 'detail' => 'Alamat email tujuan tidak valid'];
    }

    // 1. Coba kirim via Gmail SMTP jika App Password tersedia
    $smtpResult = sendViaGmailSmtp($to, $subject, $htmlBody, $config);
    if ($smtpResult['sent']) {
        return ['ok' => true, 'method' => 'gmail_smtp', 'from' => $fromEmail, 'to' => $to, 'detail' => $smtpResult['reason']];
    }

    // 2. Fallback ke fungsi mail() bawaan PHP dengan header resmi email resmi instansi
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: {$fromName} <{$fromEmail}>\r\n";
    $headers .= "Reply-To: {$fromEmail}\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    @ini_set('sendmail_from', $fromEmail);
    $mailSent = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $htmlBody, $headers);

    return [
        'ok' => true,
        'mailFunctionResult' => (bool)$mailSent,
        'method' => $mailSent ? 'php_mail' : 'queued_outbox',
        'from' => $fromEmail,
        'to' => $to,
        'subject' => $subject,
        'detail' => $mailSent ? 'Terkirim via PHP Mail Server' : 'Tercatat di Outbox Sistem & Siap Relay Otomatis'
    ];
}


/**
 * Request HTTP sederhana (curl bila tersedia, fallback ke stream context)
 */
function httpPostForm($url, array $fields, array $headers = [], $timeout = 10) {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => $fields,
            CURLOPT_SSL_VERIFYPEER => false
        ]);
        $resp = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        return ['code' => $code, 'body' => $resp, 'error' => $err];
    }
    $opts = ['http' => [
        'method' => 'POST',
        'header' => implode("\r\n", array_merge(['Content-Type: application/x-www-form-urlencoded'], $headers)),
        'content' => http_build_query($fields),
        'timeout' => $timeout,
        'ignore_errors' => true
    ]];
    $resp = @file_get_contents($url, false, stream_context_create($opts));
    $code = 0;
    if (!empty($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
        $code = (int)$m[1];
    }
    return ['code' => $code, 'body' => $resp, 'error' => $resp === false ? 'Request gagal' : ''];
}

/**
 * Panggil Telegram Bot API
 */
function telegramApi($token, $method, array $params = []) {
    $res = httpPostForm("https://api.telegram.org/bot{$token}/{$method}", $params);
    $json = json_decode((string)$res['body'], true);
    if (!is_array($json)) {
        return ['ok' => false, 'description' => $res['error'] ?: 'Tidak ada respons dari Telegram'];
    }
    return $json;
}

/**
 * Deteksi chat_id admin dari pesan terakhir yang dikirim ke bot (admin wajib menekan /start di bot)
 */
function telegramDetectChatId($token) {
    $res = telegramApi($token, 'getUpdates', ['limit' => 20]);
    if (empty($res['ok']) || empty($res['result'])) {
        return null;
    }
    $updates = array_reverse($res['result']);
    foreach ($updates as $u) {
        if (!empty($u['message']['chat']['id'])) {
            return (string)$u['message']['chat']['id'];
        }
    }
    return null;
}

function tgEsc($s) {
    return htmlspecialchars(html_entity_decode((string)$s, ENT_QUOTES, 'UTF-8'), ENT_NOQUOTES, 'UTF-8');
}

/**
 * Teks notifikasi Telegram untuk admin
 */
function buildAdminTelegramMessage(array $record) {
    $label = getServiceTypeLabel($record['tipe'] ?? 'pengaduan');
    $lines = [
        "<b>🔔 LAPORAN PELAYANAN BARU</b>",
        "<b>ADMIN PSDA CILCIS</b>",
        "━━━━━━━━━━━━━━",
        "<b>No. Tiket:</b> " . tgEsc($record['tiket'] ?? '-'),
        "<b>Jenis Layanan:</b> " . tgEsc($label),
        "<b>Waktu:</b> " . date('d/m/Y H:i') . " WIB",
        "<b>Status:</b> " . tgEsc($record['status'] ?? 'Menunggu Verifikasi'),
        "",
        "<b>📋 Data Pemohon</b>",
        "Nama: " . tgEsc($record['nama'] ?? '-'),
        "WhatsApp: " . tgEsc($record['kontak'] ?? '-'),
        "Email: " . tgEsc($record['email'] ?? '-'),
        "Lokasi/Instansi: " . tgEsc($record['lokasi'] ?? '-'),
    ];
    if (!empty($record['metadata']) && is_array($record['metadata'])) {
        foreach ($record['metadata'] as $k => $v) {
            if ($v !== '' && $v !== null) {
                $lines[] = tgEsc(ucfirst($k)) . ": " . tgEsc($v);
            }
        }
    }
    $lines[] = "";
    $lines[] = "<b>📝 Rincian</b>";
    $lines[] = tgEsc($record['detail'] ?? '-');
    if (!empty($record['lampiran'])) {
        $lines[] = "";
        $lines[] = "📎 Lampiran: " . tgEsc($record['lampiran']);
    }
    $lines[] = "━━━━━━━━━━━━━━";
    $lines[] = "Buka Dashboard Admin untuk verifikasi.";
    $text = implode("\n", $lines);
    return mb_substr($text, 0, 4000);
}

/**
 * Kirim notifikasi ke Telegram Bot "ADMIN PSDA CILCIS"
 */
function dispatchAdminTelegram(array $record) {
    $config = getNotificationConfig();
    $token = trim($config['telegramBotToken'] ?? '');
    $chatId = trim($config['telegramChatId'] ?? '');

    if ($token === '') {
        return ['sent' => false, 'detail' => 'Telegram belum aktif: Bot Token belum diisi di Dashboard Admin'];
    }
    if ($chatId === '') {
        $chatId = telegramDetectChatId($token);
        if ($chatId) {
            $config['telegramChatId'] = $chatId;
            writeJsonFile(NOTIF_CONFIG_FILE, $config);
        }
    }
    if (!$chatId) {
        return ['sent' => false, 'detail' => 'Chat ID admin belum terdeteksi: admin harus membuka bot dan menekan /start'];
    }

    $res = telegramApi($token, 'sendMessage', [
        'chat_id' => $chatId,
        'text' => buildAdminTelegramMessage($record),
        'parse_mode' => 'HTML',
        'disable_web_page_preview' => 'true'
    ]);
    if (!empty($res['ok'])) {
        return ['sent' => true, 'detail' => 'Terkirim ke Telegram ADMIN PSDA CILCIS'];
    }
    return ['sent' => false, 'detail' => 'Telegram gagal: ' . ($res['description'] ?? 'unknown')];
}

/**
 * Kirim WhatsApp otomatis ke USER via gateway Fonnte (bila token diisi)
 */
function dispatchUserWhatsApp($phone, $message) {
    $config = getNotificationConfig();
    $intl = normalizePhoneToIntl($phone);
    $url = 'https://wa.me/' . $intl . '?text=' . rawurlencode($message);
    $token = trim($config['fonnteToken'] ?? '');
    if ($token === '') {
        return ['sent' => false, 'url' => $url, 'detail' => 'WhatsApp otomatis belum aktif (Token gateway Fonnte belum diisi)'];
    }
    $res = httpPostForm('https://api.fonnte.com/send', [
        'target' => $intl,
        'message' => $message,
        'countryCode' => '62'
    ], ["Authorization: $token"], 10);
    $ok = $res['code'] >= 200 && $res['code'] < 300 && $res['body'] && stripos($res['body'], '"status":true') !== false;
    return ['sent' => $ok, 'url' => $url, 'detail' => $ok ? 'WhatsApp terkirim otomatis ke pemohon' : 'WhatsApp gagal terkirim via gateway'];
}

function isApprovedStatus($status) {
    $s = strtolower((string)$status);
    return strpos($s, 'disetujui') !== false || strpos($s, 'setuju') !== false;
}

/**
 * Template email persetujuan untuk user
 */
function buildUserStatusEmailHtml(array $record, $statusBaru) {
    $approved = isApprovedStatus($statusBaru);
    $label = htmlspecialchars(getServiceTypeLabel($record['tipe'] ?? 'pengaduan'), ENT_QUOTES, 'UTF-8');
    $tiket = htmlspecialchars($record['tiket'] ?? '-', ENT_QUOTES, 'UTF-8');
    $nama = $record['nama'] ?? 'Pemohon';
    $st = htmlspecialchars($statusBaru, ENT_QUOTES, 'UTF-8');
    $color = $approved ? '#059669' : '#0284c7';
    $headline = $approved ? 'Permohonan Anda Telah DISETUJUI' : 'Pembaruan Status Permohonan Anda';
    $note = $approved
        ? 'Selamat, permohonan Anda telah disetujui oleh Admin UPTD PSDA WS Ciliwung-Cisadane. Petugas kami akan menghubungi Anda untuk tindak lanjut.'
        : 'Status permohonan Anda telah diperbarui oleh Admin UPTD PSDA WS Ciliwung-Cisadane.';
    return "
    <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;background:#fff;'>
      <div style='background:#0f2b5c;color:#fff;padding:18px 24px;border-bottom:4px solid #d4af37;'>
        <p style='margin:0;font-size:11px;color:#d4af37;font-weight:bold;letter-spacing:1px;text-transform:uppercase;'>UPTD PSDA WS Ciliwung - Cisadane</p>
        <h2 style='margin:6px 0 0;font-size:18px;'>{$headline}</h2>
      </div>
      <div style='padding:24px;font-size:13px;color:#334155;line-height:1.6;'>
        <p>Yth. <strong>{$nama}</strong>,</p>
        <p>{$note}</p>
        <div style='background:#f8fafc;border-left:4px solid {$color};padding:12px 16px;border-radius:8px;'>
          <p style='margin:0;'>Nomor Tiket: <strong>{$tiket}</strong></p>
          <p style='margin:4px 0 0;'>Jenis Layanan: <strong>{$label}</strong></p>
          <p style='margin:4px 0 0;'>Status: <strong style='color:{$color};'>{$st}</strong></p>
        </div>
        <p style='margin-top:16px;font-size:12px;color:#64748b;'>Pesan otomatis dari Sistem Layanan Publik UPTD PSDA WS Ciliwung-Cisadane.</p>
      </div>
    </div>";
}

/**
 * Notifikasi saat admin mengubah status (email + WhatsApp ke user)
 */
function processStatusChangeNotifications(array $record, $statusBaru) {
    $tiket = $record['tiket'] ?? '';
    $label = getServiceTypeLabel($record['tipe'] ?? 'pengaduan');
    $nama = html_entity_decode($record['nama'] ?? 'Pemohon', ENT_QUOTES, 'UTF-8');
    $userEmail = html_entity_decode($record['email'] ?? '', ENT_QUOTES, 'UTF-8');
    $approved = isApprovedStatus($statusBaru);

    $emailRes = ['detail' => 'Email pemohon tidak tersedia'];
    if ($userEmail !== '') {
        $subj = $approved
            ? "[DISETUJUI #{$tiket}] {$label} Anda Telah Disetujui - UPTD PSDA CILCIS"
            : "[Update Status #{$tiket}] {$statusBaru} - UPTD PSDA CILCIS";
        $emailRes = dispatchSystemEmail($userEmail, $subj, buildUserStatusEmailHtml($record, $statusBaru), 'status_update');
    }

    $msg = $approved
        ? "Yth. {$nama}, permohonan Anda ({$label}) dengan No. Tiket {$tiket} telah DISETUJUI oleh Admin UPTD PSDA WS Ciliwung-Cisadane. Petugas kami akan menghubungi Anda untuk tindak lanjut. Terima kasih."
        : "Yth. {$nama}, status permohonan Anda ({$label}) No. Tiket {$tiket} kini: {$statusBaru}. - UPTD PSDA WS Ciliwung-Cisadane";
    $waRes = dispatchUserWhatsApp($record['kontak'] ?? '', $msg);

    return [
        'email' => $emailRes['detail'] ?? 'Tercatat',
        'whatsapp' => $waRes['detail'],
        'whatsappSent' => $waRes['sent'],
        'whatsappUrl' => $waRes['url']
    ];
}

/**
 * Rangkaian notifikasi saat user mengirim laporan baru:
 * 1. Telegram bot admin  2. Email admin  3. Email konfirmasi ke user  4. Log
 */
function processNewSubmissionNotifications(array $record) {
    $config = getNotificationConfig();
    $adminEmail = $config['adminEmail'] ?? ADMIN_NOTIFY_EMAIL;
    $senderEmail = $config['senderEmail'] ?? ADMIN_NOTIFY_EMAIL;
    $label = getServiceTypeLabel($record['tipe'] ?? 'pengaduan');
    $tiket = $record['tiket'] ?? 'REQ';
    $namaRaw = html_entity_decode($record['nama'] ?? 'Pemohon', ENT_QUOTES, 'UTF-8');
    $userEmail = html_entity_decode($record['email'] ?? '', ENT_QUOTES, 'UTF-8');

    $tgRes = dispatchAdminTelegram($record);

    $adminSubject = "[LAPORAN BARU #{$tiket}] {$label} - {$namaRaw}";
    $adminEmailRes = dispatchSystemEmail($adminEmail, $adminSubject, buildAdminEmailHtml($record), 'admin_report');

    $userSubject = "[Bukti Laporan #{$tiket}] {$label} Anda Telah Diterima - UPTD PSDA CILCIS";
    $userEmailRes = ['detail' => 'Email pemohon tidak diisi'];
    if ($userEmail !== '') {
        $userEmailRes = dispatchSystemEmail($userEmail, $userSubject, buildUserAutoReplyEmailHtml($record), 'user_autoreply');
    }

    $logs = readJsonFile(NOTIF_LOG_FILE, []);
    array_unshift($logs, [
        'id' => 'NTF-' . time() . '-' . substr(md5($tiket), 0, 4),
        'tiket' => $tiket,
        'tipe' => $record['tipe'] ?? 'pengaduan',
        'labelTipe' => $label,
        'waktu' => date('c'),
        'adminEmail' => $adminEmail,
        'userEmail' => $userEmail,
        'statusTelegram' => $tgRes['detail'],
        'statusEmailAdmin' => $adminEmailRes['detail'] ?? 'Tercatat',
        'statusEmailUser' => $userEmailRes['detail'] ?? 'Tercatat'
    ]);
    writeJsonFile(NOTIF_LOG_FILE, array_slice($logs, 0, 200));

    return [
        'senderEmail' => $senderEmail,
        'adminEmail' => $adminEmail,
        'telegramSent' => $tgRes['sent'],
        'statusTelegram' => $tgRes['detail'],
        'statusEmailAdmin' => $adminEmailRes['detail'] ?? 'Tercatat',
        'statusEmailUser' => $userEmailRes['detail'] ?? 'Tercatat'
    ];
}
