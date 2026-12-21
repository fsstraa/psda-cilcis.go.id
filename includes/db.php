<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: includes/db.php
 * Deskripsi: Layer Abstraksi Database PDO (MySQL/MariaDB) dengan Fallback Aman
 *            ke JSON apabila database belum diaktifkan atau belum tersedia.
 * ==============================================================================
 */

require_once __DIR__ . '/db_config.php';

/**
 * Periksa apakah mode database diaktifkan dan ekstensi PDO MySQL tersedia
 */
function isDatabaseConfigured() {
    return defined('DB_ENABLED') && DB_ENABLED === true && class_exists('PDO');
}

/**
 * Dapatkan koneksi PDO singleton (mengembalikan null jika DB nonaktif/gagal)
 * @return PDO|null
 */
function getDbConnection() {
    static $pdo = null;
    static $attempted = false;

    if (!isDatabaseConfigured()) {
        return null;
    }

    if ($attempted) {
        return $pdo;
    }
    $attempted = true;

    try {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 3,
        ]);
        return $pdo;
    } catch (Throwable $e) {
        error_log('[PSDA DB] Koneksi database gagal, fallback ke JSON: ' . $e->getMessage());
        $pdo = null;
        return null;
    }
}

/**
 * Sinkronkan array monitoringTMA ke tabel tma_stations & tma_readings
 * (Otomatis berjalan saat DB_ENABLED = true)
 */
function syncTMAToDatabase(array $monitoringTMA) {
    $pdo = getDbConnection();
    if (!$pdo || empty($monitoringTMA)) {
        return false;
    }

    try {
        $stmtStation = $pdo->prepare("
            INSERT INTO tma_stations (
                id, kode_stasiun, nama_pos, sungai, wilayah, koordinat_pos,
                latitude, longitude, ambang_normal, ambang_siaga4,
                ambang_siaga3, ambang_siaga2, ambang_siaga1, sumber_data, url_sumber
            ) VALUES (
                :id, :kode_stasiun, :nama_pos, :sungai, :wilayah, :koordinat_pos,
                :latitude, :longitude, :ambang_normal, :ambang_siaga4,
                :ambang_siaga3, :ambang_siaga2, :ambang_siaga1, :sumber_data, :url_sumber
            )
            ON DUPLICATE KEY UPDATE
                kode_stasiun = VALUES(kode_stasiun),
                nama_pos = VALUES(nama_pos),
                sungai = VALUES(sungai),
                wilayah = VALUES(wilayah),
                koordinat_pos = VALUES(koordinat_pos),
                latitude = VALUES(latitude),
                longitude = VALUES(longitude),
                sumber_data = VALUES(sumber_data),
                url_sumber = VALUES(url_sumber)
        ");

        $stmtReading = $pdo->prepare("
            INSERT INTO tma_readings (
                station_id, tinggi_cm, debit_m3s, status_siaga,
                kondisi_cuaca, petugas_piket, mode_data, sumber_data, recorded_at
            ) VALUES (
                :station_id, :tinggi_cm, :debit_m3s, :status_siaga,
                :kondisi_cuaca, :petugas_piket, :mode_data, :sumber_data, :recorded_at
            )
        ");

        foreach ($monitoringTMA as $pos) {
            if (empty($pos['id'])) continue;

            $lat = null;
            $lng = null;
            if (!empty($pos['koordinatPos']) && preg_match('/(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)/', $pos['koordinatPos'], $m)) {
                $lat = (float) $m[1];
                $lng = (float) $m[2];
            }

            $amb = $pos['ambang'] ?? [];
            $stmtStation->execute([
                ':id'            => $pos['id'],
                ':kode_stasiun'  => $pos['kodeStasiun'] ?? strtoupper($pos['id']),
                ':nama_pos'      => $pos['namaPos'] ?? $pos['id'],
                ':sungai'        => $pos['sungai'] ?? '-',
                ':wilayah'       => $pos['wilayah'] ?? null,
                ':koordinat_pos' => $pos['koordinatPos'] ?? null,
                ':latitude'      => $lat,
                ':longitude'     => $lng,
                ':ambang_normal' => (int) ($amb['normal'] ?? 50),
                ':ambang_siaga4' => (int) ($amb['siaga4'] ?? 80),
                ':ambang_siaga3' => (int) ($amb['siaga3'] ?? 150),
                ':ambang_siaga2' => (int) ($amb['siaga2'] ?? 200),
                ':ambang_siaga1' => (int) ($amb['siaga1'] ?? 250),
                ':sumber_data'   => $pos['sumberData'] ?? null,
                ':url_sumber'    => $pos['urlSumber'] ?? null,
            ]);

            $recordedAt = !empty($pos['lastUpdate']) && strtotime($pos['lastUpdate'])
                ? date('Y-m-d H:i:s', strtotime($pos['lastUpdate']))
                : date('Y-m-d H:i:s');

            $stmtReading->execute([
                ':station_id'    => $pos['id'],
                ':tinggi_cm'     => (int) ($pos['tinggi'] ?? 0),
                ':debit_m3s'     => (float) ($pos['debit'] ?? 0),
                ':status_siaga'  => $pos['status'] ?? 'Normal',
                ':kondisi_cuaca' => $pos['kondisiCuaca'] ?? 'Berawan',
                ':petugas_piket' => $pos['petugasPiket'] ?? 'Telemetri AWLR',
                ':mode_data'     => $pos['modeData'] ?? 'LIVE_API_RESMI',
                ':sumber_data'   => $pos['sumberData'] ?? null,
                ':recorded_at'   => $recordedAt,
            ]);
        }

        return true;
    } catch (Throwable $e) {
        error_log('[PSDA DB] Gagal sinkronisasi TMA ke DB: ' . $e->getMessage());
        return false;
    }
}

/**
 * Simpan daftar Pos Duga Air (PDA) & Pos Curah Hujan (PCH) Dinas SDA Jabar ke DB
 */
function syncWebGISPosToDatabase(array $posList) {
    $pdo = getDbConnection();
    if (!$pdo || empty($posList)) {
        return false;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO webgis_pos_hidrologi (
                kode_pos, jenis, nama_pos, sungai, wilayah,
                latitude, longitude, sumber_data, attributes_json, synced_at
            ) VALUES (
                :kode_pos, :jenis, :nama_pos, :sungai, :wilayah,
                :latitude, :longitude, :sumber_data, :attributes_json, NOW()
            )
            ON DUPLICATE KEY UPDATE
                kode_pos = VALUES(kode_pos),
                sungai = VALUES(sungai),
                wilayah = VALUES(wilayah),
                latitude = VALUES(latitude),
                longitude = VALUES(longitude),
                sumber_data = VALUES(sumber_data),
                attributes_json = VALUES(attributes_json),
                synced_at = NOW()
        ");

        foreach ($posList as $item) {
            if (empty($item['namaPos']) || !isset($item['lat'], $item['lng'])) continue;
            $stmt->execute([
                ':kode_pos'        => $item['kodePos'] ?? null,
                ':jenis'           => ($item['jenis'] ?? 'PDA') === 'PCH' ? 'PCH' : 'PDA',
                ':nama_pos'        => $item['namaPos'],
                ':sungai'          => $item['sungai'] ?? null,
                ':wilayah'         => $item['wilayah'] ?? null,
                ':latitude'        => (float) $item['lat'],
                ':longitude'       => (float) $item['lng'],
                ':sumber_data'     => $item['sumberData'] ?? 'Dinas SDA Jawa Barat (SISDA)',
                ':attributes_json' => json_encode($item['attributes'] ?? [], JSON_UNESCAPED_UNICODE),
            ]);
        }
        return true;
    } catch (Throwable $e) {
        error_log('[PSDA DB] Gagal sinkronisasi pos WebGIS ke DB: ' . $e->getMessage());
        return false;
    }
}

/**
 * Ambil status koneksi database untuk metadata API
 */
function getDatabaseStatusMeta() {
    if (!isDatabaseConfigured()) {
        return [
            'enabled'   => false,
            'connected' => false,
            'mode'      => 'JSON_FALLBACK',
            'message'   => 'Database belum diaktifkan (menggunakan data/psda_data.json). Siap dihubungkan lewat includes/db_config.php.'
        ];
    }

    $pdo = getDbConnection();
    return [
        'enabled'   => true,
        'connected' => $pdo !== null,
        'mode'      => $pdo ? 'MYSQL_PDO' : 'JSON_FALLBACK',
        'message'   => $pdo ? 'Terhubung ke database MySQL/MariaDB.' : 'Koneksi database gagal, fallback ke JSON.'
    ];
}
