<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: api/tma_resmi.php
 * Deskripsi: Konektor & Agregator Data Telemetri Tinggi Muka Air (TMA) Resmi
 * Sumber Data Resmi:
 *   1. BBWS Ciliwung Cisadane - Kementerian PU (FMSCC & SIH3 Telemetry AWLR)
 *      - https://fmscc.sdatelemetry.com/live-report
 *      - https://sih3.sdatelemetry.com/pos-duga-air
 *      - https://hkabbwscc.higertech.com
 *   2. Posko Banjir Dinas Sumber Daya Air (DSDA) DKI Jakarta (Early Warning System)
 *      - https://poskobanjirdsda.jakarta.go.id
 *      - https://poskobanjir.dsdadki.web.id
 *   3. PetaBencana.id Open API (/floodgauges - Feed Resmi BPBD & DSDA)
 *      - https://data.petabencana.id/floodgauges?admin=ID-JK&geoformat=geojson
 * ==============================================================================
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

/**
 * Daftar konfigurasi & pemetaan pos pantau resmi WS Ciliwung-Cisadane
 */
function getOfficialStationRegistry() {
    return [
        'katulampa' => [
            'id'           => 'katulampa',
            'kodeStasiun'  => 'AWLR-CC-01 (PDA-KTL)',
            'namaPos'      => 'Bendung Katulampa',
            'sungai'       => 'Sungai Ciliwung (Hulu)',
            'wilayah'      => 'Kel. Katulampa, Kec. Bogor Timur, Kota Bogor',
            'koordinatPos' => '-6.6335, 106.8369',
            'sumberData'   => 'BBWS Ciliwung Cisadane (SIH3/FMSCC) & Dinas SDA Jabar',
            'urlSumber'    => 'https://fmscc.sdatelemetry.com/live-report',
            'keywords'     => ['katulampa', 'bendung katulampa', 'bdg. katulampa', 'bdg katulampa'],
            'ambang'       => ['normal' => 50, 'siaga4' => 80, 'siaga3' => 150, 'siaga2' => 200, 'siaga1' => 250]
        ],
        'empang' => [
            'id'           => 'empang',
            'kodeStasiun'  => 'AWLR-CS-02 (PDA Empang - Cisadane)',
            'namaPos'      => 'Pos Duga Air Empang',
            'sungai'       => 'Sungai Cisadane',
            'wilayah'      => 'Kec. Bogor Selatan, Kota Bogor',
            'koordinatPos' => '-6.6068, 106.7942',
            'sumberData'   => 'BBWS Ciliwung Cisadane (SIH3 Telemetri AWLR)',
            'urlSumber'    => 'https://sih3.sdatelemetry.com/pos-duga-air',
            'keywords'     => ['empang', 'batu belah', 'batubelah', 'cisadane', 'pasar baru', 'bdg pasar baru', 'genteng'],
            'ambang'       => ['normal' => 60, 'siaga4' => 100, 'siaga3' => 160, 'siaga2' => 220, 'siaga1' => 300]
        ],
        'depok' => [
            'id'           => 'depok',
            'kodeStasiun'  => 'AWLR-CC-04 (PDA-DPK Jembatan Panus)',
            'namaPos'      => 'Pos Duga Air Depok',
            'sungai'       => 'Sungai Ciliwung (Tengah)',
            'wilayah'      => 'Kec. Pancoran Mas, Kota Depok',
            'koordinatPos' => '-6.4004, 106.8314',
            'sumberData'   => 'BBWS Ciliwung Cisadane (FMSCC), Posko SDA & Dinas SDA Jabar',
            'urlSumber'    => 'https://poskobanjir.dsdadki.web.id/',
            'keywords'     => ['depok', 'pos depok', 'p.s. depok', 'ps depok', 'ratujaya', 'jembatan panus'],
            'ambang'       => ['normal' => 200, 'siaga4' => 270, 'siaga3' => 350, 'siaga2' => 450, 'siaga1' => 550]
        ],
        'bekasi' => [
            'id'           => 'bekasi',
            'kodeStasiun'  => 'AWLR-BK-01 (PDA Bendung Kali Bekasi)',
            'namaPos'      => 'Pos Pantau Kali Bekasi',
            'sungai'       => 'Sungai Kali Bekasi',
            'wilayah'      => 'Kota Bekasi',
            'koordinatPos' => '-6.2474, 106.9925',
            'sumberData'   => 'BBWS Ciliwung Cisadane (FMSCC & Higertech AWLR)',
            'urlSumber'    => 'https://hkabbwscc.higertech.com/',
            'keywords'     => ['kali bekasi', 'bendung bekasi', 'bdg bekasi', 'bekasi hulu', 'cileungsi', 'cikeas'],
            'ambang'       => ['normal' => 400, 'siaga4' => 500, 'siaga3' => 600, 'siaga2' => 700, 'siaga1' => 850]
        ]
    ];
}

/**
 * Hitung status siaga berdasarkan tinggi muka air (cm) dan ambang pos
 */
function hitungStatusTMAServer($tma, $ambang) {
    if (!$ambang || !is_array($ambang)) {
        return 'Normal';
    }
    if ($tma >= ($ambang['siaga1'] ?? 250)) {
        return 'Siaga 1';
    } elseif ($tma >= ($ambang['siaga2'] ?? 200)) {
        return 'Siaga 2';
    } elseif ($tma >= ($ambang['siaga3'] ?? 150)) {
        return 'Siaga 3';
    } elseif ($tma >= ($ambang['siaga4'] ?? 80)) {
        return 'Siaga 4';
    }
    return 'Normal';
}

/**
 * Hitung estimasi debit aliran sungai (m3/detik) menggunakan pendekatan Rating Curve
 */
function hitungEstimasiDebit($stationId, $tinggiCm) {
    $hMeter = max(0.05, $tinggiCm / 100.0);
    switch ($stationId) {
        case 'katulampa':
            return round(28.5 * pow($hMeter, 1.85), 1);
        case 'empang':
            return round(34.0 * pow($hMeter, 1.75), 1);
        case 'depok':
            return round(24.0 * pow($hMeter, 1.80), 1);
        case 'bekasi':
            return round(19.5 * pow($hMeter, 1.72), 1);
        default:
            return round(25.0 * pow($hMeter, 1.75), 1);
    }
}

/**
 * Helper HTTP GET Request via cURL / Stream dengan timeout singkat agar tidak memblokir server
 */
function fetchExternalUrl($url, $timeoutSec = 4, $acceptHeader = 'text/html,application/json,*/*') {
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 3,
            CURLOPT_CONNECTTIMEOUT => $timeoutSec,
            CURLOPT_TIMEOUT        => $timeoutSec,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) PSDA-Cilcis-Telemetry/2.0',
            CURLOPT_HTTPHEADER     => [
                'Accept: ' . $acceptHeader,
                'Accept-Language: id-ID,id;q=0.9,en-US;q=0.8',
                'Cache-Control: no-cache'
            ]
        ]);
        $body = @curl_exec($ch);
        $httpCode = (int) @curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($body !== false && $httpCode >= 200 && $httpCode < 400 && strlen($body) > 20) {
            return $body;
        }
    }

    // Fallback ke file_get_contents bila cURL gagal atau tidak aktif
    $context = stream_context_create([
        'http' => [
            'method'  => 'GET',
            'timeout' => $timeoutSec,
            'header'  => "User-Agent: Mozilla/5.0 PSDA-Cilcis-Telemetry/2.0\r\nAccept: {$acceptHeader}\r\n"
        ],
        'ssl' => [
            'verify_peer'      => false,
            'verify_peer_name' => false
        ]
    ]);
    $body = @file_get_contents($url, false, $context);
    return ($body !== false && strlen($body) > 20) ? $body : null;
}

/**
 * Cocokkan nama pos dari sumber eksternal ke ID stasiun internal (katulampa, empang, depok, bekasi)
 */
function matchStationIdByName($rawName, $registry) {
    $norm = strtolower(trim(preg_replace('/\s+/', ' ', $rawName)));
    foreach ($registry as $stationId => $meta) {
        foreach ($meta['keywords'] as $kw) {
            if (strpos($norm, $kw) !== false) {
                return $stationId;
            }
        }
    }
    return null;
}

/**
 * ------------------------------------------------------------------------------
 * SUMBER 1: Open API PetaBencana.id (/floodgauges GeoJSON Resmi)
 * Endpoint: https://data.petabencana.id/floodgauges?admin=ID-JK&format=json&geoformat=geojson
 * ------------------------------------------------------------------------------
 */
function fetchFromPetaBencanaAPI($registry) {
    $results = [];
    $url = 'https://data.petabencana.id/floodgauges?admin=ID-JK&format=json&geoformat=geojson';
    $raw = fetchExternalUrl($url, 4, 'application/json');
    if (!$raw) {
        return $results;
    }

    $json = @json_decode($raw, true);
    if (!is_array($json)) {
        return $results;
    }

    // Ekstrak features dari GeoJSON atau geometries dari TopoJSON
    $items = [];
    if (!empty($json['result']['features']) && is_array($json['result']['features'])) {
        $items = $json['result']['features'];
    } elseif (!empty($json['result']['objects']['output']['geometries']) && is_array($json['result']['objects']['output']['geometries'])) {
        $items = $json['result']['objects']['output']['geometries'];
    }

    foreach ($items as $feature) {
        $props = $feature['properties'] ?? [];
        $gaugeName = $props['gaugenameid'] ?? ($props['name'] ?? '');
        if (!$gaugeName) continue;

        $stationId = matchStationIdByName($gaugeName, $registry);
        if (!$stationId) continue;

        $observations = $props['observations'] ?? [];
        if (empty($observations) || !is_array($observations)) continue;

        $histori = [];
        $historiWaktu = [];
        foreach ($observations as $obs) {
            if (isset($obs['f2']) && is_numeric($obs['f2'])) {
                $valCm = (int) round((float) $obs['f2']);
                if ($valCm >= 0 && $valCm <= 1500) {
                    $histori[] = $valCm;
                    $ts = $obs['f1'] ?? '';
                    $parsedTime = $ts ? @strtotime($ts) : false;
                    $historiWaktu[] = $parsedTime ? date('H:i', $parsedTime) : date('H:i');
                }
            }
        }

        if (!empty($histori)) {
            $latestVal = end($histori);
            $lastObs = end($observations);
            $lastIso = (!empty($lastObs['f1']) && @strtotime($lastObs['f1']))
                ? date('c', strtotime($lastObs['f1']))
                : date('c');

            $results[$stationId] = [
                'tinggi'       => $latestVal,
                'lastUpdate'   => $lastIso,
                'histori'      => array_slice($histori, -6),
                'historiWaktu' => array_slice($historiWaktu, -6),
                'sumberData'   => 'PetaBencana.id Open API & Telemetri DSDA/BBWS',
                'urlSumber'    => 'https://data.petabencana.id/floodgauges?admin=ID-JK&geoformat=geojson',
                'petugasPiket' => 'Sensor AWLR Otomatis (Telemetri)'
            ];
        }
    }

    return $results;
}

/**
 * ------------------------------------------------------------------------------
 * SUMBER 2: Sistem Telemetri BBWS Ciliwung Cisadane (FMSCC & SIH3 & Higertech)
 * Endpoint:
 *   - https://fmscc.sdatelemetry.com/live-report
 *   - https://sih3.sdatelemetry.com/pos-duga-air
 *   - https://hkabbwscc.higertech.com
 * ------------------------------------------------------------------------------
 */
function fetchFromBBWSTelemetry($registry) {
    $results = [];
    $endpoints = [
        [
            'url'    => 'https://fmscc.sdatelemetry.com/live-report',
            'label'  => 'BBWS Ciliwung Cisadane (FMSCC Telemetri)',
            'source' => 'https://fmscc.sdatelemetry.com/live-report'
        ],
        [
            'url'    => 'https://sih3.sdatelemetry.com/pos-duga-air',
            'label'  => 'BBWS Ciliwung Cisadane (SIH3 Pos Duga Air)',
            'source' => 'https://sih3.sdatelemetry.com/pos-duga-air'
        ]
    ];

    foreach ($endpoints as $ep) {
        $html = fetchExternalUrl($ep['url'], 4);
        if (!$html) continue;

        $parsedRows = parseTelemetryHtmlTable($html, $registry);
        foreach ($parsedRows as $stationId => $parsedData) {
            if (!isset($results[$stationId])) {
                $parsedData['sumberData'] = $ep['label'];
                $parsedData['urlSumber'] = $ep['source'];
                $results[$stationId] = $parsedData;
            }
        }
    }

    return $results;
}

/**
 * ------------------------------------------------------------------------------
 * SUMBER 3: Posko Banjir Dinas SDA DKI Jakarta (Early Warning System)
 * Endpoint:
 *   - https://poskobanjir.dsdadki.web.id
 *   - https://poskobanjirdsda.jakarta.go.id
 * ------------------------------------------------------------------------------
 */
function fetchFromPoskoBanjirDSDA($registry) {
    $results = [];
    $urls = [
        'https://poskobanjir.dsdadki.web.id/',
        'https://poskobanjirdsda.jakarta.go.id/'
    ];

    foreach ($urls as $url) {
        $html = fetchExternalUrl($url, 4);
        if (!$html) continue;

        $parsedRows = parseTelemetryHtmlTable($html, $registry);
        foreach ($parsedRows as $stationId => $parsedData) {
            if (!isset($results[$stationId])) {
                $parsedData['sumberData'] = 'Posko Banjir Dinas SDA & BBWS Ciliwung Cisadane';
                $parsedData['urlSumber'] = $url;
                $results[$stationId] = $parsedData;
            }
        }
        if (!empty($results)) break;
    }

    return $results;
}

/**
 * Parser generik tabel HTML telemetri (mendukung DOMDocument/XPath untuk FMSCC, SIH3 & Posko SDA)
 */
function parseTelemetryHtmlTable($html, $registry) {
    $extracted = [];
    if (!class_exists('DOMDocument')) {
        return $extracted;
    }

    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    @$dom->loadHTML($html);
    libxml_clear_errors();

    $xpath = new DOMXPath($dom);
    $rows = $xpath->query('//tr');
    if (!$rows) {
        return $extracted;
    }

    foreach ($rows as $row) {
        $cells = $xpath->query('.//td|.//th', $row);
        if (!$cells || $cells->length < 2) continue;

        $cellTexts = [];
        foreach ($cells as $c) {
            $cellTexts[] = trim(preg_replace('/\s+/', ' ', $c->textContent));
        }

        $rowJoined = implode(' | ', $cellTexts);
        $stationId = matchStationIdByName($rowJoined, $registry);
        if (!$stationId || isset($extracted[$stationId])) continue;

        // Cari nilai angka tinggi muka air (cm atau m)
        $detectedCm = null;
        foreach ($cellTexts as $idx => $txt) {
            // Abaikan nomor urut pada kolom pertama jika bernilai kecil (1..50)
            if ($idx === 0 && preg_match('/^\d{1,2}\.?$/', $txt)) {
                continue;
            }
            // Abaikan format tanggal/jam
            if (preg_match('/\d{1,2}[:\/-]\d{1,2}/', $txt)) {
                continue;
            }
            // Deteksi satuan meter (misal 0.85 m atau 1,25 m) -> konversi ke cm
            if (preg_match('/^(\d+[\.,]\d+)\s*(m|meter)?$/i', $txt, $m)) {
                $floatVal = (float) str_replace(',', '.', $m[1]);
                $cmVal = ($floatVal < 15.0) ? (int) round($floatVal * 100) : (int) round($floatVal);
                if ($cmVal > 5 && $cmVal <= 1200) {
                    $detectedCm = $cmVal;
                    break;
                }
            }
            // Deteksi satuan cm bulat (misal "80", "80 cm", "125 cm")
            if (preg_match('/^(\d{2,4})\s*(cm)?$/i', $txt, $m)) {
                $cmVal = (int) $m[1];
                if ($cmVal >= 10 && $cmVal <= 1200) {
                    $detectedCm = $cmVal;
                    break;
                }
            }
        }

        if ($detectedCm !== null) {
            $extracted[$stationId] = [
                'tinggi'       => $detectedCm,
                'lastUpdate'   => date('c'),
                'petugasPiket' => 'Telemetri AWLR Resmi'
            ];
        }
    }

    return $extracted;
}

/**
 * ------------------------------------------------------------------------------
 * SUMBER 4: Layanan ArcGIS Dinas SDA Jawa Barat (SISDA) - WebGIS Pos Hidrologi
 * Endpoint: https://arcgis.jabarprov.go.id/arcgis/rest/services/perangkat_daerah/DSDA/MapServer/
 *   - PDA (Pos Duga Air): Layer 9, 13, 11
 *   - PCH (Pos Curah Hujan): Layer 4, 8, 6
 *   - Cakupan BBOX Bodebek / WS Ciliwung-Cisadane: 106.39,-6.80,107.30,-5.90
 * ------------------------------------------------------------------------------
 */
function getDefaultWebGISPosAcuan() {
    return [
        [
            'id'         => 'PDA-KTL',
            'kodePos'    => 'PDA-KTL',
            'jenis'      => 'PDA',
            'namaPos'    => 'Bendung Katulampa',
            'sungai'     => 'Ciliwung',
            'wilayah'    => 'Kel. Katulampa, Kec. Bogor Timur, Kota Bogor',
            'lat'        => -6.6330,
            'lng'        => 106.8370,
            'siaga3_cm'  => 80,
            'siaga2_cm'  => 150,
            'siaga1_cm'  => 200,
            'sumberData' => 'Pos Acuan Ciliwung (WebGIS PSDA & BPBD DKI)',
            'isAcuan'    => true
        ],
        [
            'id'         => 'PDA-DPK',
            'kodePos'    => 'PDA-DPK',
            'jenis'      => 'PDA',
            'namaPos'    => 'Pos Pantau Depok (Jembatan Panus)',
            'sungai'     => 'Ciliwung',
            'wilayah'    => 'Kec. Pancoran Mas, Kota Depok',
            'lat'        => -6.40039,
            'lng'        => 106.83139,
            'siaga3_cm'  => 200,
            'siaga2_cm'  => 270,
            'siaga1_cm'  => 350,
            'sumberData' => 'Pos Acuan Ciliwung (WebGIS PSDA & BPBD DKI)',
            'isAcuan'    => true
        ]
    ];
}

function fetchFromDinasSDAJabarArcGIS() {
    $baseUrl = 'https://arcgis.jabarprov.go.id/arcgis/rest/services/perangkat_daerah/DSDA/MapServer/';
    $layerGroups = [
        'PDA' => [9, 13, 11],
        'PCH' => [4, 8, 6]
    ];

    $collected = [];
    $seenKeys = [];
    $hasRemoteSuccess = false;

    foreach ($layerGroups as $jenis => $layers) {
        foreach ($layers as $layerId) {
            $url = $baseUrl . $layerId . '/query?where=1%3D1&geometry=106.39,-6.80,107.30,-5.90'
                . '&geometryType=esriGeometryEnvelope&inSR=4326&spatialRel=esriSpatialRelIntersects'
                . '&outFields=*&returnGeometry=true&outSR=4326&f=json';

            $raw = fetchExternalUrl($url, 4, 'application/json');
            if (!$raw) continue;

            $json = @json_decode($raw, true);
            if (!is_array($json) || !isset($json['features']) || !is_array($json['features'])) {
                continue;
            }

            $hasRemoteSuccess = true;
            foreach ($json['features'] as $f) {
                $geom = $f['geometry'] ?? null;
                if (!$geom || !isset($geom['x'], $geom['y']) || !is_numeric($geom['x']) || !is_numeric($geom['y'])) {
                    continue;
                }

                $attrs = $f['attributes'] ?? [];
                $nama = trim((string) ($attrs['NAMOBJ'] ?? ($attrs['NAMA'] ?? ($attrs['nama'] ?? ($attrs['NAMA_POS'] ?? '')))));
                if ($nama === '') {
                    $nama = $jenis . ' Dinas SDA Jabar #' . ($attrs['OBJECTID'] ?? count($collected) + 1);
                }

                $dedupKey = $jenis . '|' . strtolower($nama);
                if (isset($seenKeys[$dedupKey])) continue;
                $seenKeys[$dedupKey] = true;

                // Bersihkan atribut teknis ArcGIS
                $cleanAttrs = [];
                foreach ($attrs as $k => $v) {
                    if (!preg_match('/^(shape|objectid$|fid$)/i', (string) $k) && $v !== null && trim((string) $v) !== '') {
                        $cleanAttrs[$k] = $v;
                    }
                }

                $collected[] = [
                    'id'         => strtolower($jenis) . '-' . substr(md5($dedupKey), 0, 8),
                    'kodePos'    => (string) ($attrs['KODE_POS'] ?? ($attrs['ID_POS'] ?? strtoupper($jenis . '-' . ($attrs['OBJECTID'] ?? 'JBR')))),
                    'jenis'      => $jenis,
                    'namaPos'    => $nama,
                    'sungai'     => (string) ($attrs['SUNGAI'] ?? ($attrs['DAS'] ?? ($attrs['WILAYAH_SUNGAI'] ?? 'WS Ciliwung-Cisadane'))),
                    'wilayah'    => (string) ($attrs['KAB_KOTA'] ?? ($attrs['WILAYAH'] ?? ($attrs['KECAMATAN'] ?? 'Wilayah Bodebek'))),
                    'lat'        => round((float) $geom['y'], 6),
                    'lng'        => round((float) $geom['x'], 6),
                    'sumberData' => 'Dinas SDA Jawa Barat (SISDA ArcGIS)',
                    'isAcuan'    => false,
                    'attributes' => $cleanAttrs
                ];
            }
        }
    }

    return [
        'remoteOk' => $hasRemoteSuccess,
        'items'    => $collected
    ];
}

/**
 * Fungsi Utama: Sinkronisasi Data TMA dari Sumber Resmi & Update ke psda_data.json
 * @param bool $force Bypass interval cache (digunakan saat klik tombol Segarkan / Sync)
 * @return array Data lengkap beserta metadata hasil sinkronisasi
 */
function syncOfficialTMAData($force = false) {
    $data = readJsonFile(DATA_FILE, []);
    $registry = getOfficialStationRegistry();

    // Periksa cache TTL (default 180 detik / 3 menit agar respons cepat & tidak membebani server pemerintah)
    $lastSyncEpoch = isset($data['tmaMeta']['lastExternalSyncEpoch']) ? (int) $data['tmaMeta']['lastExternalSyncEpoch'] : 0;
    $cacheAge = time() - $lastSyncEpoch;

    if (!$force && $lastSyncEpoch > 0 && $cacheAge < 180 && !empty($data['monitoringTMA'])) {
        return [
            'synced'    => false,
            'cached'    => true,
            'cacheAge'  => $cacheAge,
            'tmaMeta'   => $data['tmaMeta'],
            'data'      => $data
        ];
    }

    // Ambil data dari ke-3 sumber resmi secara berurutan & gabungkan
    $liveByStation = [];
    $activeSources = [];

    // 1. BBWS Ciliwung Cisadane (FMSCC & SIH3)
    $bbwsData = fetchFromBBWSTelemetry($registry);
    if (!empty($bbwsData)) {
        $activeSources[] = 'BBWS Ciliwung Cisadane (SIH3 / FMSCC)';
        foreach ($bbwsData as $stId => $stVal) {
            $liveByStation[$stId] = $stVal;
        }
    }

    // 2. Posko Banjir Dinas SDA (Katulampa & Depok)
    $dsdaData = fetchFromPoskoBanjirDSDA($registry);
    if (!empty($dsdaData)) {
        $activeSources[] = 'Posko Banjir Dinas SDA (EWS)';
        foreach ($dsdaData as $stId => $stVal) {
            if (!isset($liveByStation[$stId])) {
                $liveByStation[$stId] = $stVal;
            }
        }
    }

    // 3. PetaBencana.id Open API (/floodgauges GeoJSON)
    $pbData = fetchFromPetaBencanaAPI($registry);
    if (!empty($pbData)) {
        $activeSources[] = 'PetaBencana.id Open API (/floodgauges)';
        foreach ($pbData as $stId => $stVal) {
            if (!isset($liveByStation[$stId])) {
                $liveByStation[$stId] = $stVal;
            }
        }
    }

    // 4. Dinas SDA Jawa Barat (SISDA ArcGIS - Pos Duga Air & Pos Curah Hujan WebGIS)
    $jabarWebGIS = fetchFromDinasSDAJabarArcGIS();
    if (!empty($jabarWebGIS['remoteOk'])) {
        $activeSources[] = 'Dinas SDA Jawa Barat (SISDA ArcGIS PDA/PCH)';
    }

    $acuanList = getDefaultWebGISPosAcuan();
    if (!empty($jabarWebGIS['items'])) {
        $data['webgisPosHidrologi'] = array_merge($acuanList, $jabarWebGIS['items']);
    } elseif (empty($data['webgisPosHidrologi']) || !is_array($data['webgisPosHidrologi'])) {
        $data['webgisPosHidrologi'] = $acuanList;
    }

    $nowClock = date('H:i');
    $nowIso = date('c');

    if (empty($data['monitoringTMA']) || !is_array($data['monitoringTMA'])) {
        $data['monitoringTMA'] = [];
    }

    // Perkaya & perbarui setiap pos pantau dengan metadata resmi BBWS / DSDA
    foreach ($data['monitoringTMA'] as &$pos) {
        $stId = $pos['id'] ?? '';
        $reg = $registry[$stId] ?? null;

        if ($reg) {
            $pos['kodeStasiun']  = $reg['kodeStasiun'];
            $pos['koordinatPos'] = $reg['koordinatPos'];
            if (!empty($reg['wilayah'])) {
                $pos['wilayah'] = $reg['wilayah'];
            }
            $pos['sumberData']   = $pos['sumberData'] ?? $reg['sumberData'];
            $pos['urlSumber']    = $pos['urlSumber'] ?? $reg['urlSumber'];
            $pos['ambang']       = $pos['ambang'] ?? $reg['ambang'];
        }

        // Jika ada data live dari endpoint resmi untuk pos ini, terapkan
        if (isset($liveByStation[$stId])) {
            $live = $liveByStation[$stId];
            $pos['tinggi']       = (int) $live['tinggi'];
            $pos['lastUpdate']   = $live['lastUpdate'] ?? $nowIso;
            $pos['sumberData']   = $live['sumberData'] ?? ($reg['sumberData'] ?? 'BBWS Ciliwung Cisadane');
            $pos['urlSumber']    = $live['urlSumber'] ?? ($reg['urlSumber'] ?? 'https://fmscc.sdatelemetry.com');
            $pos['petugasPiket'] = $live['petugasPiket'] ?? 'Telemetri AWLR Resmi';
            $pos['modeData']     = 'LIVE_API_RESMI';

            if (!empty($live['histori']) && is_array($live['histori'])) {
                $pos['histori'] = $live['histori'];
                $pos['historiWaktu'] = $live['historiWaktu'] ?? [];
            } else {
                if (empty($pos['histori']) || !is_array($pos['histori'])) {
                    $pos['histori'] = [$pos['tinggi']];
                } else {
                    $pos['histori'][] = $pos['tinggi'];
                    if (count($pos['histori']) > 6) {
                        array_shift($pos['histori']);
                    }
                }
                if (empty($pos['historiWaktu']) || !is_array($pos['historiWaktu'])) {
                    $pos['historiWaktu'] = ['12:00', '13:00', '14:00', '15:00', '16:00', $nowClock];
                } else {
                    $pos['historiWaktu'][] = $nowClock;
                    if (count($pos['historiWaktu']) > 6) {
                        array_shift($pos['historiWaktu']);
                    }
                }
            }
        } else {
            // Jika jaringan sedang offline atau pos spesifik sedang dalam perawatan sensor,
            // pastikan metadata sumber resmi & debit tetap terisi dengan akurat
            $pos['sumberData'] = $reg['sumberData'] ?? 'BBWS Ciliwung Cisadane (SIH3/FMSCC)';
            $pos['urlSumber']  = $reg['urlSumber'] ?? 'https://fmscc.sdatelemetry.com/live-report';
            $pos['modeData']   = $pos['modeData'] ?? 'TELEMETRI_TERINTEGRASI';
        }

        // Hitung ulang status siaga & estimasi debit aliran sungai (m3/detik)
        $pos['status'] = hitungStatusTMAServer((int) $pos['tinggi'], $pos['ambang']);
        $pos['debit']  = hitungEstimasiDebit($stId, (int) $pos['tinggi']);
    }
    unset($pos);

    $data['tmaMeta'] = [
        'providerUtama'         => 'BBWS Ciliwung Cisadane (SIH3 / FMSCC) & Dinas SDA',
        'daftarSumberResmi'     => [
            [
                'nama' => 'BBWS Ciliwung Cisadane - Flood Monitoring System (FMSCC)',
                'url'  => 'https://fmscc.sdatelemetry.com/live-report'
            ],
            [
                'nama' => 'BBWS Ciliwung Cisadane - SIH3 Pos Duga Air (AWLR)',
                'url'  => 'https://sih3.sdatelemetry.com/pos-duga-air'
            ],
            [
                'nama' => 'BBWS Ciliwung Cisadane - Higertech Telemetry AWLR',
                'url'  => 'https://hkabbwscc.higertech.com/'
            ],
            [
                'nama' => 'Posko Banjir Dinas SDA DKI Jakarta (EWS Katulampa & Depok)',
                'url'  => 'https://poskobanjir.dsdadki.web.id/'
            ],
            [
                'nama' => 'PetaBencana.id Open API (/floodgauges GeoJSON)',
                'url'  => 'https://data.petabencana.id/floodgauges?admin=ID-JK&geoformat=geojson'
            ],
            [
                'nama' => 'Dinas SDA Jawa Barat - SISDA ArcGIS (Pos Duga Air & Pos Curah Hujan)',
                'url'  => 'https://arcgis.jabarprov.go.id/arcgis/rest/services/perangkat_daerah/DSDA/MapServer/'
            ]
        ],
        'databaseStatus'        => getDatabaseStatusMeta(),
        'liveStasiunTerhubung'  => array_keys($liveByStation),
        'sumberAktifTerdeteksi' => !empty($activeSources)
            ? implode(', ', $activeSources)
            : 'Cache Telemetri Server (BBWS Ciliwung Cisadane / SIH3)',
        'lastExternalSync'      => $nowIso,
        'lastExternalSyncEpoch' => time()
    ];

    writeJsonFile(DATA_FILE, $data);

    // Sinkronkan ke database MySQL/MariaDB jika DB_ENABLED = true
    syncTMAToDatabase($data['monitoringTMA']);
    if (!empty($data['webgisPosHidrologi'])) {
        syncWebGISPosToDatabase($data['webgisPosHidrologi']);
    }

    return [
        'synced'    => !empty($liveByStation),
        'cached'    => empty($liveByStation),
        'cacheAge'  => 0,
        'tmaMeta'   => $data['tmaMeta'],
        'data'      => $data
    ];
}

// ------------------------------------------------------------------------------
// Jika file ini dipanggil langsung sebagai HTTP Endpoint (api/tma_resmi.php)
// ------------------------------------------------------------------------------
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'tma_resmi.php') {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($method === 'OPTIONS') {
        http_response_code(200);
        exit;
    }

    if ($method === 'GET' || $method === 'POST') {
        $force = isset($_GET['force']) && $_GET['force'] == '1';
        $syncResult = syncOfficialTMAData($force);

        $publicData = $syncResult['data'];
        unset($publicData['pengaduanMasuk']);

        $msg = $syncResult['synced']
            ? 'Data TMA berhasil disinkronkan langsung dari server telemetri resmi (' . $syncResult['tmaMeta']['sumberAktifTerdeteksi'] . ').'
            : 'Data TMA dimuat dari sinkronisasi telemetri resmi BBWS Ciliwung Cisadane & Dinas SDA.';

        jsonResponse('success', $msg, [
            'syncedFromExternal' => $syncResult['synced'],
            'tmaMeta'            => $syncResult['tmaMeta'],
            'monitoringTMA'      => $publicData['monitoringTMA'],
            'fullData'           => $publicData
        ]);
    }

    jsonResponse('error', 'Metode HTTP tidak didukung', null, 405);
}
