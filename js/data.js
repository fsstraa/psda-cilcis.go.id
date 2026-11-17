/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: js/data.js
 * Deskripsi: Modul API Client & Helper Utilitas Data PSDA (Server-Side PHP JSON)
 * ==============================================================================
 */

/**
 * Mengambil data utama portal dari server PHP (api/data.php)
 * @returns {Promise<Object>} Objek data PSDA dari data/psda_data.json
 */
async function fetchPSDAData() {
  try {
    const res = await fetch('api/data.php', { cache: 'no-store' });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const json = await res.json();
    if (json && json.status === 'success' && json.data) {
      return json.data;
    }
  } catch (error) {
    console.error('Gagal memuat data dari server:', error);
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
 * Menyimpan perubahan data dari Admin CMS ke server PHP (api/data.php)
 * @param {Object} data Objek data PSDA yang telah diperbarui
 * @returns {Promise<{ok: boolean, message: string, unauthorized?: boolean}>}
 */
async function savePSDAData(data) {
  try {
    const res = await fetch('api/data.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
    const json = await res.json();
    if (res.status === 401) {
      return { ok: false, unauthorized: true, message: json.message || 'Sesi login berakhir' };
    }
    if (res.ok && json.status === 'success') {
      window.dispatchEvent(new CustomEvent('psdaDataUpdated', { detail: data }));
      return { ok: true, message: json.message || 'Data berhasil disimpan ke server' };
    }
    return { ok: false, message: (json && json.message) || 'Gagal menyimpan data ke server' };
  } catch (error) {
    console.error('Gagal menyimpan data ke server:', error);
    return { ok: false, message: 'Koneksi ke server gagal' };
  }
}

/**
 * Mengunggah berkas gambar ke server melalui endpoint khusus Admin (api/upload.php)
 * @param {File} fileObj Berkas gambar (JPG/PNG/WebP, maks 5MB)
 * @returns {Promise<{ok: boolean, url?: string, message?: string}>}
 */
async function uploadImageToServer(fileObj) {
  try {
    const formData = new FormData();
    formData.append('image', fileObj);
    const res = await fetch('api/upload.php', {
      method: 'POST',
      body: formData
    });
    const json = await res.json();
    if (res.ok && json.status === 'success' && json.data && json.data.url) {
      return { ok: true, url: json.data.url };
    }
    return { ok: false, message: (json && json.message) || 'Gagal mengunggah gambar' };
  } catch (error) {
    console.error('Gagal mengunggah gambar:', error);
    return { ok: false, message: 'Gagal menghubungi server upload' };
  }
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
