/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: js/data.js
 * Deskripsi: Modul API Client & Helper Utilitas Data PSDA (Server-Side PHP JSON)
 * ==============================================================================
 */

const PSDA_DEMO_STORAGE_KEY = 'PSDA_CILCIS_LIVE_DEMO_V2';
try { localStorage.removeItem('PSDA_CILCIS_LIVE_DEMO_V1'); } catch (_) {}
const PSDA_DEMO_PENGADUAN_KEY = 'PSDA_CILCIS_LIVE_PENGADUAN_V1';

/**
 * Escape karakter HTML berbahaya untuk mencegah XSS saat merender teks ke innerHTML
 * @param {*} str
 * @returns {string}
 */
function escapeHtml(str) {
  return String(str == null ? '' : str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function getAdminCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute('content') || '' : '';
}

function setAdminCsrfToken(token) {
  if (!token) return;
  let meta = document.querySelector('meta[name="csrf-token"]');
  if (!meta) {
    meta = document.createElement('meta');
    meta.setAttribute('name', 'csrf-token');
    document.head.appendChild(meta);
  }
  meta.setAttribute('content', token);
}

/**
 * Mengambil data utama portal dari server PHP (api/data.php)
 * dengan fallback otomatis ke data/psda_data.json & LocalStorage untuk GitHub Pages Live Demo
 * @returns {Promise<Object>} Objek data PSDA
 */
async function fetchPSDAData() {
  try {
    const res = await fetch('api/data.php', { cache: 'no-store' });
    const contentType = res.headers.get('content-type') || '';
    if (res.ok && contentType.includes('application/json')) {
      const json = await res.json();
      if (json && json.status === 'success' && json.data) {
        return json.data;
      }
    }
  } catch (_) {
    // Fallback ke mode statis (GitHub Pages)
  }

  // Fallback Mode Live Demo (GitHub Pages): cek LocalStorage dulu, lalu data/psda_data.json
  try {
    const localRaw = localStorage.getItem(PSDA_DEMO_STORAGE_KEY);
    if (localRaw) {
      const parsed = JSON.parse(localRaw);
      if (parsed && parsed.monitoringTMA) {
        // Migrasi cache lama: perbarui koordinat kantor bila masih default lama
        if (parsed.kontak && (!parsed.kontak.koordinat || ['-6.5976, 106.7915', '-6.597611, 106.791500'].includes(parsed.kontak.koordinat.trim()))) {
          parsed.kontak.koordinat = '-6.600227, 106.791299';
          parsed.kontak.koordinatDMS = '6°36\'0.8"S 106°47\'28.7"E';
          try { localStorage.setItem(PSDA_DEMO_STORAGE_KEY, JSON.stringify(parsed)); } catch (_) {}
        }
        return parsed;
      }
    }
  } catch (_) {}

  try {
    const resJson = await fetch('data/psda_data.json', { cache: 'no-store' });
    if (resJson.ok) {
      const staticData = await resJson.json();
      if (staticData && staticData.monitoringTMA) return staticData;
    }
  } catch (err) {
    console.error('Gagal memuat data fallback:', err);
  }

  return {
    kontak: {},
    hero: { sliderImages: [] },
    profil: { misi: [], fungsi: [], sliderImages: [], pegawai: [] },
    monitoringTMA: [],
    wilayahLayanan: [],
    berita: []
  };
}

/**
 * Alias kompatibilitas untuk inisialisasi awal
 */
async function syncWithServerPHP() {
  return fetchPSDAData();
}

/**
 * Memicu sinkronisasi langsung ke endpoint API Telemetri Resmi
 * (BBWS Ciliwung Cisadane SIH3/FMSCC, Posko Banjir Dinas SDA, PetaBencana Open API)
 * @param {boolean} force Bypass cache interval server
 * @returns {Promise<{ok: boolean, message: string, data?: Object, tmaMeta?: Object, syncedFromExternal?: boolean}>}
 */
async function syncOfficialTMAApi(force = true) {
  try {
    const url = `api/tma_resmi.php${force ? '?force=1' : ''}`;
    const res = await fetch(url, { cache: 'no-store' });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const json = await res.json();
    if (json && json.status === 'success' && json.data) {
      return {
        ok: true,
        message: json.message || 'Berhasil sinkronisasi data TMA resmi',
        data: json.data.fullData,
        tmaMeta: json.data.tmaMeta,
        syncedFromExternal: Boolean(json.data.syncedFromExternal)
      };
    }
    return { ok: false, message: (json && json.message) || 'Gagal menyinkronkan data TMA resmi' };
  } catch (error) {
    console.error('Gagal menghubungi endpoint telemetri resmi:', error);
    return { ok: false, message: 'Gagal menghubungi konektor telemetri server' };
  }
}

/**
 * Menyimpan perubahan data dari Admin CMS ke server PHP (api/data.php)
 * @param {Object} data Objek data PSDA yang telah diperbarui
 * @returns {Promise<{ok: boolean, message: string, unauthorized?: boolean}>}
 */
async function savePSDAData(data) {
  try {
    localStorage.setItem(PSDA_DEMO_STORAGE_KEY, JSON.stringify(data));
  } catch (_) {}

  try {
    const res = await fetch('api/data.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': getAdminCsrfToken()
      },
      body: JSON.stringify(data)
    });
    const contentType = res.headers.get('content-type') || '';
    if (contentType.includes('application/json')) {
      const json = await res.json();
      if (res.status === 401) {
        return { ok: false, unauthorized: true, message: json.message || 'Sesi login berakhir' };
      }
      if (res.ok && json.status === 'success') {
        window.dispatchEvent(new CustomEvent('psdaDataUpdated', { detail: data }));
        return { ok: true, message: json.message || 'Data berhasil disimpan ke server' };
      }
      return { ok: false, message: (json && json.message) || 'Gagal menyimpan data ke server' };
    }
  } catch (_) {
    // Fallback mode GitHub Pages
  }

  window.dispatchEvent(new CustomEvent('psdaDataUpdated', { detail: data }));
  return { ok: true, message: 'Perubahan berhasil disimpan (Mode Live Demo)' };
}

/**
 * Mengunggah berkas gambar ke server melalui endpoint khusus Admin (api/upload.php)
 * dengan fallback FileReader DataURL pada mode GitHub Pages Live Demo
 * @param {File} fileObj Berkas gambar (JPG/PNG/WebP, maks 5MB)
 * @returns {Promise<{ok: boolean, url?: string, message?: string}>}
 */
async function uploadImageToServer(fileObj) {
  try {
    const formData = new FormData();
    formData.append('image', fileObj);
    const res = await fetch('api/upload.php', {
      method: 'POST',
      headers: { 'X-CSRF-Token': getAdminCsrfToken() },
      body: formData
    });
    const contentType = res.headers.get('content-type') || '';
    if (res.ok && contentType.includes('application/json')) {
      const json = await res.json();
      if (json.status === 'success' && json.data && json.data.url) {
        return { ok: true, url: json.data.url };
      }
      return { ok: false, message: (json && json.message) || 'Gagal mengunggah gambar' };
    }
  } catch (_) {
    // Fallback ke DataURL untuk GitHub Pages
  }

  return new Promise((resolve) => {
    const reader = new FileReader();
    reader.onload = (e) => resolve({ ok: true, url: e.target.result });
    reader.onerror = () => resolve({ ok: false, message: 'Gagal membaca berkas gambar' });
    reader.readAsDataURL(fileObj);
  });
}

/**
 * Format tanggal Indonesia ramah pengguna
 * @param {string|Date} dateStr
 * @returns {string} Contoh: "7 November 2026, 17:30 WIB"
 */
function formatTanggalIndo(dateStr) {
  if (!dateStr) return "-";
  const date = new Date(dateStr);
  if (isNaN(date.getTime())) return dateStr;

  return date.toLocaleString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  }) + " WIB";
}

/**
 * Penentu status visual TMA berdasarkan elevasi dan ambang batas pos
 * @param {number} tma Tinggi muka air (cm)
 * @param {Object} ambang Batas normal, siaga4, siaga3, siaga2, siaga1
 */
function hitungStatusTMA(tma, ambang) {
  if (!ambang) {
    return {
      text: "Normal (Aman)", badge: "status-normal", color: "#10b981",
      border: "border-emerald-200", bg: "bg-emerald-50", badgeColor: "text-emerald-700",
      indicator: "bg-emerald-500 animate-ping", textColor: "text-emerald-600",
      barColor: "bg-emerald-500"
    };
  }

  if (tma >= ambang.siaga1) {
    return {
      text: "Siaga 1 - Bencana", badge: "status-siaga1", color: "#ef4444",
      border: "border-rose-300", bg: "bg-rose-50", badgeColor: "text-rose-700",
      indicator: "bg-rose-500 animate-ping", textColor: "text-rose-600",
      barColor: "bg-rose-500"
    };
  } else if (tma >= ambang.siaga2) {
    return {
      text: "Siaga 2 - Kritis", badge: "status-siaga2", color: "#f97316",
      border: "border-orange-300", bg: "bg-orange-50", badgeColor: "text-orange-700",
      indicator: "bg-orange-500 animate-ping", textColor: "text-orange-600",
      barColor: "bg-orange-500"
    };
  } else if (tma >= ambang.siaga3) {
    return {
      text: "Siaga 3 - Waspada", badge: "status-siaga3", color: "#eab308",
      border: "border-amber-300", bg: "bg-amber-50", badgeColor: "text-amber-700",
      indicator: "bg-amber-500 animate-ping", textColor: "text-amber-600",
      barColor: "bg-amber-500"
    };
  } else if (tma >= ambang.siaga4) {
    return {
      text: "Siaga 4 - Hati-hati", badge: "status-siaga4", color: "#0ea5e9",
      border: "border-sky-300", bg: "bg-sky-50", badgeColor: "text-sky-700",
      indicator: "bg-sky-500 animate-ping", textColor: "text-sky-600",
      barColor: "bg-sky-500"
    };
  }

  return {
    text: "Normal (Aman)", badge: "status-normal", color: "#10b981",
    border: "border-emerald-200", bg: "bg-emerald-50", badgeColor: "text-emerald-700",
    indicator: "bg-emerald-500 animate-ping", textColor: "text-emerald-600",
    barColor: "bg-emerald-500"
  };
}
