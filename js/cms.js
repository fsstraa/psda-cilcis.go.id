/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: js/cms.js
 * Deskripsi: Logika Panel Kendali Admin CMS (Server-Side PHP Session & JSON API)
 * - Autentikasi Login via Server Session (api/auth.php)
 * - Update TMA Real-time & Simulasi Fluktuasi
 * - Manajemen Profil, Tupoksi & Pegawai (dengan upload gambar ke server)
 * - Manajemen Berita & Pengumuman
 * - Kelola Foto Slider Beranda (Maks 5 Foto)
 * - Kelola Foto Slider Profil/Fasilitas Kantor
 * - Kontak Resmi & Hero Banner
 * - Kotak Masuk Aspirasi/Pengaduan (api/pengaduan.php)
 * ==============================================================================
 */

let cmsData = null;
let cmsPengaduanList = [];
let pendingBerandaSlideFile = null;
let pendingProfilSlideFile = null;
let pendingPegawaiFotoFile = null;

/**
 * Inisialisasi Halaman Admin CMS
 */
document.addEventListener('DOMContentLoaded', async () => {
  cmsData = await fetchPSDAData();
  await checkAuthSession();
});

function renderAllCMSComponents() {
  if (!cmsData) return;
  updateDashboardStats();
  renderTMAFormInputs();
  renderCMSPegawaiTable();
  fillProfilForm();
  renderCMSBeritaList();
  fillKontakForm();
  fillHeroForm();
  renderAdminBerandaSlider();
  renderAdminProfilSlider();
  loadCMSPengaduan();
}

/**
 * Helper penyimpanan terpusat ke server PHP
 */
async function persistCMSData(successMessage, toastType = 'success') {
  const result = await savePSDAData(cmsData);
  if (result.unauthorized) {
    showLoginScreen(true);
    showAdminToast('Sesi login telah berakhir. Silakan login kembali.', 'error');
    return false;
  }
  if (!result.ok) {
    showAdminToast(result.message || 'Gagal menyimpan perubahan ke server.', 'error');
    return false;
  }
  showAdminToast(successMessage, toastType);
  return true;
}

/**
 * ------------------------------------------------------------------------------
 * 1. SISTEM TAB NAVIGASI CMS
 * ------------------------------------------------------------------------------
 */
function switchTab(tabId) {
  document.querySelectorAll('.tab-content').forEach((el) => {
    el.classList.remove('active');
  });

  document.querySelectorAll('.tab-nav-btn').forEach((btn) => {
    btn.className = 'tab-nav-btn w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition-all';
  });

  const targetTab = document.getElementById(tabId);
  if (targetTab) {
    targetTab.classList.add('active');
  }

  const navBtn = document.getElementById(`nav-${tabId}`);
  if (navBtn) {
    navBtn.className = 'tab-nav-btn w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold bg-jabar-navy text-jabar-gold border border-jabar-gold/30 shadow-md';
  }

  const titles = {
    'tab-dashboard': 'Ikhtisar Portal UPTD PSDA',
    'tab-tma': 'Update Data Tinggi Muka Air',
    'tab-profil': 'Manajemen Profil & Pegawai',
    'tab-berita': 'Manajemen Berita & Pengumuman',
    'tab-slider': 'Kelola Foto Slider (Beranda & Profil)',
    'tab-kontak': 'Kontak Resmi & Hero Banner',
    'tab-pengaduan': 'Kotak Masuk Aspirasi & Pengaduan'
  };
  const pageTitle = document.getElementById('pageTitle');
  if (pageTitle) pageTitle.textContent = titles[tabId] || 'Panel CMS';

  if (tabId === 'tab-pengaduan') {
    loadCMSPengaduan();
  }
}

/**
 * ------------------------------------------------------------------------------
 * 2. SISTEM AUTENTIKASI SERVER SESSION (api/auth.php)
 * ------------------------------------------------------------------------------
 */
function showLoginScreen(show) {
  const loginScreen = document.getElementById('loginScreen');
  const adminApp = document.getElementById('adminApp');
  if (show) {
    if (loginScreen) loginScreen.classList.remove('hidden');
    if (adminApp) adminApp.classList.add('hidden');
  } else {
    if (loginScreen) loginScreen.classList.add('hidden');
    if (adminApp) adminApp.classList.remove('hidden');
  }
}

async function checkAuthSession() {
  try {
    const res = await fetch('api/auth.php', { cache: 'no-store' });
    const json = await res.json();
    if (res.ok && json.data && json.data.isLoggedIn) {
      showLoginScreen(false);
      renderAllCMSComponents();
      return;
    }
  } catch (err) {
    console.error('Gagal memeriksa sesi autentikasi:', err);
  }
  showLoginScreen(true);
}

async function handleAdminLogin(e) {
  e.preventDefault();
  const user = document.getElementById('loginUsername').value.trim();
  const pass = document.getElementById('loginPassword').value;

  try {
    const res = await fetch('api/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'login', username: user, password: pass })
    });
    const authResult = await res.json();
    if (res.ok && authResult.status === 'success') {
      showLoginScreen(false);
      cmsData = await fetchPSDAData();
      renderAllCMSComponents();
      showAdminToast('Login berhasil! Selamat datang di Panel CMS PSDA.', 'success');
    } else {
      showAdminToast(authResult.message || 'Username atau password salah!', 'error');
    }
  } catch (err) {
    showAdminToast('Gagal menghubungi server autentikasi PHP.', 'error');
  }
}

async function handleAdminLogout() {
  try {
    await fetch('api/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'logout' })
    });
  } catch (_) {}
  showLoginScreen(true);
  showAdminToast('Berhasil keluar dari sistem CMS.', 'info');
}

/**
 * ------------------------------------------------------------------------------
 * 3. DASHBOARD STATISTIK IKHTISAR
 * ------------------------------------------------------------------------------
 */
function updateDashboardStats() {
  if (!cmsData) return;

  const statPos = document.getElementById('statTotalPos');
  const statBerita = document.getElementById('statTotalBerita');
  const statPegawai = document.getElementById('statTotalPegawai');
  const statPengaduan = document.getElementById('statTotalPengaduan');
  const dashboardTMA = document.getElementById('dashboardTMAStatus');

  if (statPos) statPos.textContent = (cmsData.monitoringTMA || []).length;
  if (statBerita) statBerita.textContent = (cmsData.berita || []).length;
  if (statPegawai) statPegawai.textContent = (cmsData.profil?.pegawai || []).length;
  if (statPengaduan) statPengaduan.textContent = cmsPengaduanList.length;

  if (dashboardTMA && cmsData.monitoringTMA) {
    dashboardTMA.innerHTML = '';
    cmsData.monitoringTMA.forEach((pos) => {
      const statusMeta = hitungStatusTMA(pos.tinggi, pos.ambang);
      const card = document.createElement('div');
      card.className = `p-4 rounded-2xl ${statusMeta.bg} border ${statusMeta.border} flex items-center justify-between`;
      card.innerHTML = `
        <div>
          <p class="text-[10px] font-bold text-slate-500 uppercase">${pos.sungai}</p>
          <p class="font-black text-slate-800 text-sm">${pos.namaPos}</p>
        </div>
        <div class="text-right">
          <p class="text-2xl font-black ${statusMeta.textColor}">${pos.tinggi} <span class="text-sm font-bold">cm</span></p>
          <span class="text-[10px] font-bold ${statusMeta.badgeColor} uppercase">${pos.status}</span>
        </div>
      `;
      dashboardTMA.appendChild(card);
    });
  }
}

/**
 * ------------------------------------------------------------------------------
 * 4. UPDATE DATA TMA (TINGGI MUKA AIR)
 * ------------------------------------------------------------------------------
 */
function renderTMAFormInputs() {
  const container = document.getElementById('tmaFormContainer');
  if (!container || !cmsData.monitoringTMA) return;

  container.innerHTML = '';

  cmsData.monitoringTMA.forEach((pos) => {
    const statusMeta = hitungStatusTMA(pos.tinggi, pos.ambang);

    const card = document.createElement('div');
    card.className = `bg-white rounded-3xl p-6 border ${statusMeta.border} shadow-sm space-y-4`;
    card.innerHTML = `
      <div class="flex items-center justify-between">
        <div>
          <span class="text-[10px] font-bold text-slate-400 uppercase">${pos.sungai}</span>
          <h4 class="text-sm font-black text-jabar-navy">${pos.namaPos}</h4>
        </div>
        <span class="text-xs font-black px-2.5 py-1 rounded-full ${statusMeta.bg} ${statusMeta.badgeColor}">${pos.status}</span>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-1">Tinggi Muka Air (cm)</label>
          <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-sky-500">
            <span class="bg-slate-50 px-3 py-2.5 text-xs font-bold text-slate-500 border-r border-slate-200">${pos.tinggi} cm</span>
            <input type="number" id="input-tma-${pos.id}" value="${pos.tinggi}" min="0" max="900" required class="flex-1 text-xs px-3 py-2.5 bg-white focus:outline-none">
          </div>
        </div>

        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-1">Kondisi Cuaca</label>
          <input type="text" id="input-cuaca-${pos.id}" value="${pos.kondisiCuaca || 'Berawan'}" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
        </div>
      </div>

      <div>
        <label class="block text-[11px] font-bold text-slate-700 mb-1">Petugas Piket</label>
        <input type="text" id="input-petugas-${pos.id}" value="${pos.petugasPiket || 'Piket PSDA'}" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
      </div>

      <div class="text-[10px] text-slate-400 flex items-center justify-between pt-1">
        <span>Batas Siaga 4: ${pos.ambang.siaga4} cm | Siaga 1: ${pos.ambang.siaga1} cm</span>
        <span>Terakhir: ${formatTanggalIndo(pos.lastUpdate)}</span>
      </div>
    `;

    container.appendChild(card);
  });
}

async function handleSaveTMA(e) {
  e.preventDefault();
  const nowISO = new Date().toISOString();
  const nowClock = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

  cmsData.monitoringTMA.forEach((pos) => {
    const tinggiInput = document.getElementById(`input-tma-${pos.id}`);
    const cuacaInput = document.getElementById(`input-cuaca-${pos.id}`);
    const petugasInput = document.getElementById(`input-petugas-${pos.id}`);

    if (tinggiInput) {
      const val = parseInt(tinggiInput.value, 10) || 0;
      pos.tinggi = val;

      const st = hitungStatusTMA(val, pos.ambang);
      pos.status = st.text;

      if (!pos.histori) pos.histori = [];
      pos.histori.push(val);
      if (pos.histori.length > 6) pos.histori.shift();

      if (!pos.historiWaktu) pos.historiWaktu = ['10:00', '11:00', '12:00', '13:00', '14:00', '15:00'];
      pos.historiWaktu.push(nowClock);
      if (pos.historiWaktu.length > 6) pos.historiWaktu.shift();
    }

    if (cuacaInput) pos.kondisiCuaca = cuacaInput.value;
    if (petugasInput) pos.petugasPiket = petugasInput.value;
    pos.lastUpdate = nowISO;
  });

  await persistCMSData('Data TMA berhasil diperbarui & disimpan ke server!');
  renderTMAFormInputs();
  updateDashboardStats();
}

async function simulasikanFluktuasiTMA() {
  const nowClock = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

  cmsData.monitoringTMA.forEach((pos) => {
    const delta = Math.floor(Math.random() * 25) - 12;
    pos.tinggi = Math.max(20, pos.tinggi + delta);

    const st = hitungStatusTMA(pos.tinggi, pos.ambang);
    pos.status = st.text;

    if (!pos.histori) pos.histori = [];
    pos.histori.push(pos.tinggi);
    if (pos.histori.length > 6) pos.histori.shift();

    if (!pos.historiWaktu) pos.historiWaktu = [];
    pos.historiWaktu.push(nowClock);
    if (pos.historiWaktu.length > 6) pos.historiWaktu.shift();

    pos.lastUpdate = new Date().toISOString();
  });

  await persistCMSData('Simulasi fluktuasi TMA acak berhasil diterapkan & disimpan ke server!', 'info');
  renderTMAFormInputs();
  updateDashboardStats();
}

/**
 * ------------------------------------------------------------------------------
 * 5. MANAJEMEN PROFIL & APARATUR PEGAWAI
 * ------------------------------------------------------------------------------
 */
function fillProfilForm() {
  if (!cmsData.profil) return;
  const p = cmsData.profil;

  const visi = document.getElementById('cmsProfilVisi');
  const desc = document.getElementById('cmsProfilDeskripsi');
  const tugas = document.getElementById('cmsProfilTugasPokok');

  if (visi) visi.value = p.visi || '';
  if (desc) desc.value = p.deskripsi || '';
  if (tugas) tugas.value = p.tugasPokok || '';
}

async function handleSaveTupoksiCMS(e) {
  e.preventDefault();
  if (!cmsData.profil) cmsData.profil = {};

  cmsData.profil.visi = document.getElementById('cmsProfilVisi').value;
  cmsData.profil.deskripsi = document.getElementById('cmsProfilDeskripsi').value;
  cmsData.profil.tugasPokok = document.getElementById('cmsProfilTugasPokok').value;

  await persistCMSData('Teks Visi, Misi & Tupoksi berhasil disimpan!');
}

function previewPegawaiFoto(input) {
  if (!input.files || !input.files[0]) return;
  const file = input.files[0];
  if (file.size > 5 * 1024 * 1024) {
    showAdminToast('Ukuran foto melebihi 5MB!', 'error');
    input.value = '';
    return;
  }
  pendingPegawaiFotoFile = file;
  const reader = new FileReader();
  reader.onload = (e) => {
    const prev = document.getElementById('prevPegawaiFoto');
    if (prev) prev.src = e.target.result;
  };
  reader.readAsDataURL(file);
}

function renderCMSPegawaiTable() {
  const tbody = document.getElementById('cmsPegawaiTableBody');
  if (!tbody || !cmsData.profil || !cmsData.profil.pegawai) return;

  tbody.innerHTML = '';
  cmsData.profil.pegawai.forEach((peg) => {
    const tr = document.createElement('tr');
    tr.className = 'hover:bg-slate-50 transition-colors';
    tr.innerHTML = `
      <td class="p-3">
        <img src="${peg.foto}" class="slider-thumb object-cover ring-1 ring-slate-200" alt="${peg.nama}">
      </td>
      <td class="p-3 font-bold text-slate-800 text-xs">${peg.nama}</td>
      <td class="p-3 font-mono text-slate-500 text-xs">${peg.nip}</td>
      <td class="p-3 text-sky-600 font-semibold text-xs">${peg.jabatan}</td>
      <td class="p-3 text-right">
        <button onclick="handleHapusPegawaiCMS(${peg.id})" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50 transition-colors" title="Hapus Pegawai">
          <i class="ph-bold ph-trash text-base"></i>
        </button>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

async function handleTambahPegawaiCMS(e) {
  e.preventDefault();
  const nama = document.getElementById('newPegawaiNama').value.trim();
  const nip = document.getElementById('newPegawaiNIP').value.trim();
  const jabatan = document.getElementById('newPegawaiJabatan').value.trim();
  const bidang = document.getElementById('newPegawaiBidang').value.trim();

  let foto = document.getElementById('newPegawaiFotoURL').value.trim() || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400';

  if (pendingPegawaiFotoFile) {
    const up = await uploadImageToServer(pendingPegawaiFotoFile);
    if (!up.ok) {
      showAdminToast(up.message || 'Gagal mengunggah foto pegawai.', 'error');
      return;
    }
    foto = up.url;
  }

  if (!cmsData.profil.pegawai) cmsData.profil.pegawai = [];

  cmsData.profil.pegawai.push({
    id: Date.now(),
    nama,
    nip,
    jabatan,
    bidang,
    foto
  });

  await persistCMSData(`Pegawai "${nama}" berhasil ditambahkan!`);
  renderCMSPegawaiTable();
  updateDashboardStats();

  e.target.reset();
  pendingPegawaiFotoFile = null;
  const prevImg = document.getElementById('prevPegawaiFoto');
  if (prevImg) prevImg.src = 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100';
}

async function handleHapusPegawaiCMS(id) {
  if (!confirm('Hapus pegawai ini dari direktori?')) return;
  cmsData.profil.pegawai = cmsData.profil.pegawai.filter((p) => p.id !== id);
  await persistCMSData('Pegawai berhasil dihapus.', 'info');
  renderCMSPegawaiTable();
  updateDashboardStats();
}

/**
 * ------------------------------------------------------------------------------
 * 6. MANAJEMEN BERITA & PENGUMUMAN
 * ------------------------------------------------------------------------------
 */
function renderCMSBeritaList() {
  const container = document.getElementById('cmsBeritaListContainer');
  if (!container) return;

  const list = cmsData.berita || [];
  if (list.length === 0) {
    container.innerHTML = `<div class="text-center py-8 text-slate-400 text-xs">Belum ada berita yang dipublikasikan.</div>`;
    return;
  }

  container.innerHTML = '';
  list.forEach((item, idx) => {
    const card = document.createElement('div');
    card.className = 'flex items-center gap-4 p-3 rounded-2xl bg-slate-50 border border-slate-200 hover:border-sky-200 transition-all';
    card.innerHTML = `
      <img src="${item.foto}" class="w-16 h-12 object-cover rounded-xl flex-shrink-0 border border-slate-200">
      <div class="flex-1 min-w-0">
        <span class="text-[10px] font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-md">${item.kategori || 'Publikasi'}</span>
        <p class="text-xs font-black text-slate-800 truncate mt-0.5">${item.judul}</p>
        <p class="text-[10px] text-slate-400">${formatTanggalIndo(item.tanggal)}</p>
      </div>
      <button onclick="handleHapusBeritaCMS(${idx})" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50 transition-colors flex-shrink-0" title="Hapus Berita">
        <i class="ph-bold ph-trash text-base"></i>
      </button>
    `;
    container.appendChild(card);
  });
}

async function handleTambahBerita(e) {
  e.preventDefault();
  const judul = document.getElementById('beritaJudul').value.trim();
  const kategori = document.getElementById('beritaKategori').value;
  const penulis = document.getElementById('beritaPenulis').value.trim();
  const foto = document.getElementById('beritaFoto').value.trim();
  const ringkasan = document.getElementById('beritaRingkasan').value.trim();

  if (!cmsData.berita) cmsData.berita = [];
  cmsData.berita.unshift({
    id: Date.now(),
    judul,
    kategori,
    penulis,
    foto,
    ringkasan,
    tanggal: new Date().toISOString()
  });

  await persistCMSData(`Berita "${judul}" berhasil dipublikasikan!`);
  renderCMSBeritaList();
  updateDashboardStats();
  e.target.reset();
}

async function handleHapusBeritaCMS(index) {
  if (!confirm('Hapus berita ini?')) return;
  cmsData.berita.splice(index, 1);
  await persistCMSData('Berita berhasil dihapus.', 'info');
  renderCMSBeritaList();
  updateDashboardStats();
}

/**
 * ------------------------------------------------------------------------------
 * 7. KELOLA FOTO SLIDER BERANDA (MAKS 5 FOTO, ROTASI 2 DETIK)
 * ------------------------------------------------------------------------------
 */
function renderAdminBerandaSlider() {
  const preview = document.getElementById('berandaSliderPreview');
  const countBadge = document.getElementById('berandaSliderCount');
  const addForm = document.getElementById('berandaSliderAddForm');

  if (!preview || !cmsData.hero) return;

  const images = cmsData.hero.sliderImages || [];

  if (countBadge) {
    countBadge.textContent = `${images.length} / 5 Foto`;
    countBadge.className = `text-xs font-black px-3 py-1.5 rounded-full border ${images.length >= 5 ? 'bg-rose-100 text-rose-700 border-rose-200' : 'bg-sky-100 text-sky-700 border-sky-200'}`;
  }

  if (addForm) {
    if (images.length >= 5) {
      addForm.innerHTML = `<div class="flex items-center gap-3 text-amber-700 bg-amber-50 p-4 rounded-2xl border border-amber-200">
        <i class="ph-bold ph-warning text-xl flex-shrink-0"></i>
        <div>
          <p class="text-xs font-bold">Batas Maksimal 5 Foto Tercapai</p>
          <p class="text-[11px]">Hapus salah satu foto di atas untuk dapat menambah foto baru.</p>
        </div>
      </div>`;
    } else if (!document.getElementById('berandaSlideFile')) {
      addForm.innerHTML = getBerandaAddFormHTML();
    }
  }

  preview.innerHTML = '';

  if (images.length === 0) {
    preview.innerHTML = `<p class="text-xs text-slate-400 italic py-2">Belum ada foto slider beranda. Tambahkan foto di bawah ini.</p>`;
    return;
  }

  images.forEach((img, idx) => {
    const wrap = document.createElement('div');
    wrap.className = 'relative group';
    wrap.innerHTML = `
      <img src="${img.url}" alt="${img.judul}" class="slider-thumb w-24 h-16 object-cover rounded-xl border-2 border-slate-200 group-hover:border-sky-400 transition-all">
      <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity rounded-xl flex flex-col items-center justify-center gap-1">
        <p class="text-[9px] text-white font-bold text-center px-1 leading-tight">${img.judul}</p>
        <button onclick="handleDeleteBerandaSlider(${idx})" class="text-rose-400 hover:text-rose-300 text-lg" title="Hapus">
          <i class="ph-bold ph-trash-simple"></i>
        </button>
      </div>
      <div class="absolute -top-1 -left-1 w-5 h-5 rounded-full bg-jabar-navy text-white text-[9px] font-black flex items-center justify-center border border-jabar-gold">${idx + 1}</div>
    `;
    preview.appendChild(wrap);
  });
}

function getBerandaAddFormHTML() {
  return `
    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
      <i class="ph-bold ph-plus-square text-emerald-600"></i>
      <span>Tambah Foto Slide Beranda</span>
    </h4>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-[11px] font-bold text-slate-700 mb-1">Upload File Gambar (JPG/PNG)</label>
        <input type="file" id="berandaSlideFile" accept="image/*" onchange="previewBerandaSlide(this)" class="w-full text-xs rounded-xl border border-slate-200 bg-white px-2 py-1.5 cursor-pointer">
      </div>
      <div>
        <label class="block text-[11px] font-bold text-slate-700 mb-1">ATAU URL Gambar Online</label>
        <input type="url" id="berandaSlideURL" placeholder="https://images.unsplash.com/..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
      </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-[11px] font-bold text-slate-700 mb-1">Judul Slide</label>
        <input type="text" id="berandaSlideJudul" placeholder="Contoh: Monitoring Bendung Katulampa" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
      </div>
      <div>
        <label class="block text-[11px] font-bold text-slate-700 mb-1">Keterangan</label>
        <input type="text" id="berandaSlideKeterangan" placeholder="Deskripsi singkat foto..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
      </div>
    </div>
    <div id="berandaSlidePreviewWrap" class="hidden">
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Preview Foto:</label>
      <img id="berandaSlidePreviewImg" src="" alt="Preview" class="h-32 object-cover rounded-xl border border-slate-200">
    </div>
    <div class="flex justify-end gap-2">
      <button type="button" onclick="clearBerandaSlideForm()" class="px-4 py-2 rounded-xl bg-slate-200 text-slate-700 text-xs font-bold transition-all hover:bg-slate-300">Reset</button>
      <button type="button" onclick="handleAddBerandaSlider()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow flex items-center gap-1.5 transition-all">
        <i class="ph-bold ph-plus-circle"></i>
        <span>Tambahkan ke Slider Beranda</span>
      </button>
    </div>
  `;
}

function previewBerandaSlide(input) {
  if (!input.files || !input.files[0]) return;
  const file = input.files[0];
  if (file.size > 5 * 1024 * 1024) {
    showAdminToast('Ukuran file melebihi 5MB!', 'error');
    input.value = '';
    return;
  }
  pendingBerandaSlideFile = file;
  const reader = new FileReader();
  reader.onload = (e) => {
    const wrap = document.getElementById('berandaSlidePreviewWrap');
    const img = document.getElementById('berandaSlidePreviewImg');
    if (wrap) wrap.classList.remove('hidden');
    if (img) img.src = e.target.result;
  };
  reader.readAsDataURL(file);
}

function clearBerandaSlideForm() {
  pendingBerandaSlideFile = null;
  const fileInput = document.getElementById('berandaSlideFile');
  const urlInput = document.getElementById('berandaSlideURL');
  const judulInput = document.getElementById('berandaSlideJudul');
  const ketInput = document.getElementById('berandaSlideKeterangan');
  const wrap = document.getElementById('berandaSlidePreviewWrap');
  if (fileInput) fileInput.value = '';
  if (urlInput) urlInput.value = '';
  if (judulInput) judulInput.value = '';
  if (ketInput) ketInput.value = '';
  if (wrap) wrap.classList.add('hidden');
}

async function handleAddBerandaSlider() {
  if (!cmsData.hero) cmsData.hero = {};
  if (!cmsData.hero.sliderImages) cmsData.hero.sliderImages = [];

  if (cmsData.hero.sliderImages.length >= 5) {
    showAdminToast('Batas maksimal 5 foto slider beranda sudah tercapai!', 'error');
    return;
  }

  const urlInput = document.getElementById('berandaSlideURL');
  const judulInput = document.getElementById('berandaSlideJudul');
  const ketInput = document.getElementById('berandaSlideKeterangan');

  let url = urlInput ? urlInput.value.trim() : '';
  const judul = judulInput ? judulInput.value.trim() : 'Foto Slider Beranda';
  const keterangan = ketInput ? ketInput.value.trim() : '';

  if (pendingBerandaSlideFile) {
    const up = await uploadImageToServer(pendingBerandaSlideFile);
    if (!up.ok) {
      showAdminToast(up.message || 'Gagal mengunggah gambar slider.', 'error');
      return;
    }
    url = up.url;
  }

  if (!url) {
    showAdminToast('Silakan upload file foto atau masukkan URL gambar terlebih dahulu!', 'error');
    return;
  }

  cmsData.hero.sliderImages.push({ url, judul: judul || 'Foto Beranda', keterangan });
  await persistCMSData(`Foto "${judul || 'baru'}" berhasil ditambahkan ke slider beranda! (${cmsData.hero.sliderImages.length}/5)`);
  renderAdminBerandaSlider();
  clearBerandaSlideForm();
}

async function handleDeleteBerandaSlider(index) {
  if (!confirm('Hapus foto ini dari slider beranda?')) return;
  cmsData.hero.sliderImages.splice(index, 1);
  await persistCMSData('Foto slider beranda berhasil dihapus.', 'info');
  renderAdminBerandaSlider();
}

/**
 * ------------------------------------------------------------------------------
 * 8. KELOLA FOTO SLIDER PROFIL (FASILITAS KANTOR, ROTASI 2 DETIK)
 * ------------------------------------------------------------------------------
 */
function renderAdminProfilSlider() {
  const preview = document.getElementById('profilSliderPreview');
  if (!preview || !cmsData.profil) return;

  const images = cmsData.profil.sliderImages || [];

  preview.innerHTML = '';

  if (images.length === 0) {
    preview.innerHTML = `<p class="text-xs text-slate-400 italic py-2">Belum ada foto fasilitas kantor. Tambahkan foto di bawah ini.</p>`;
    return;
  }

  images.forEach((img, idx) => {
    const wrap = document.createElement('div');
    wrap.className = 'relative group';
    wrap.innerHTML = `
      <img src="${img.url}" alt="${img.judul}" class="w-24 h-16 object-cover rounded-xl border-2 border-slate-200 group-hover:border-sky-400 transition-all">
      <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity rounded-xl flex flex-col items-center justify-center gap-1">
        <p class="text-[9px] text-white font-bold text-center px-1 leading-tight">${img.judul}</p>
        <button onclick="handleDeleteProfilSlider(${idx})" class="text-rose-400 hover:text-rose-300 text-lg" title="Hapus">
          <i class="ph-bold ph-trash-simple"></i>
        </button>
      </div>
      <div class="absolute -top-1 -left-1 w-5 h-5 rounded-full bg-sky-600 text-white text-[9px] font-black flex items-center justify-center border border-white">${idx + 1}</div>
    `;
    preview.appendChild(wrap);
  });
}

function previewProfilSlide(input) {
  if (!input.files || !input.files[0]) return;
  const file = input.files[0];
  if (file.size > 5 * 1024 * 1024) {
    showAdminToast('Ukuran file melebihi 5MB!', 'error');
    input.value = '';
    return;
  }
  pendingProfilSlideFile = file;
  const reader = new FileReader();
  reader.onload = (e) => {
    const wrap = document.getElementById('profilSlidePreviewWrap');
    const img = document.getElementById('profilSlidePreviewImg');
    if (wrap) wrap.classList.remove('hidden');
    if (img) img.src = e.target.result;
  };
  reader.readAsDataURL(file);
}

function clearProfilSlideForm() {
  pendingProfilSlideFile = null;
  const fileInput = document.getElementById('profilSlideFile');
  const urlInput = document.getElementById('profilSlideURL');
  const judulInput = document.getElementById('profilSlideJudul');
  const ketInput = document.getElementById('profilSlideKeterangan');
  const wrap = document.getElementById('profilSlidePreviewWrap');
  if (fileInput) fileInput.value = '';
  if (urlInput) urlInput.value = '';
  if (judulInput) judulInput.value = '';
  if (ketInput) ketInput.value = '';
  if (wrap) wrap.classList.add('hidden');
}

async function handleAddProfilSlider() {
  if (!cmsData.profil) cmsData.profil = {};
  if (!cmsData.profil.sliderImages) cmsData.profil.sliderImages = [];

  const urlInput = document.getElementById('profilSlideURL');
  const judulInput = document.getElementById('profilSlideJudul');
  const ketInput = document.getElementById('profilSlideKeterangan');

  let url = urlInput ? urlInput.value.trim() : '';
  const judul = judulInput ? judulInput.value.trim() : 'Foto Kantor';
  const keterangan = ketInput ? ketInput.value.trim() : '';

  if (pendingProfilSlideFile) {
    const up = await uploadImageToServer(pendingProfilSlideFile);
    if (!up.ok) {
      showAdminToast(up.message || 'Gagal mengunggah gambar slider profil.', 'error');
      return;
    }
    url = up.url;
  }

  if (!url) {
    showAdminToast('Silakan upload file foto atau masukkan URL gambar terlebih dahulu!', 'error');
    return;
  }

  cmsData.profil.sliderImages.push({ url, judul: judul || 'Fasilitas Kantor', keterangan });
  await persistCMSData(`Foto "${judul || 'kantor'}" berhasil ditambahkan ke slider profil!`);
  renderAdminProfilSlider();
  clearProfilSlideForm();
}

async function handleDeleteProfilSlider(index) {
  if (!confirm('Hapus foto ini dari slider profil kantor?')) return;
  cmsData.profil.sliderImages.splice(index, 1);
  await persistCMSData('Foto slider profil berhasil dihapus.', 'info');
  renderAdminProfilSlider();
}

/**
 * ------------------------------------------------------------------------------
 * 9. EDIT KONTAK RESMI & HERO BANNER
 * ------------------------------------------------------------------------------
 */
function fillKontakForm() {
  const k = cmsData.kontak;
  if (!k) return;

  const cmsAlamat = document.getElementById('cmsAlamat');
  const cmsTelepon = document.getElementById('cmsTelepon');
  const cmsEmail = document.getElementById('cmsEmail');
  const cmsJamKerja = document.getElementById('cmsJamKerja');
  const cmsInstagram = document.getElementById('cmsInstagram');

  if (cmsAlamat) cmsAlamat.value = k.alamat || '';
  if (cmsTelepon) cmsTelepon.value = k.telepon || '';
  if (cmsEmail) cmsEmail.value = k.email || '';
  if (cmsJamKerja) cmsJamKerja.value = k.jamKerja || '';
  if (cmsInstagram) cmsInstagram.value = k.instagram || '';
}

async function handleSaveKontakCMS(e) {
  e.preventDefault();
  cmsData.kontak.alamat = document.getElementById('cmsAlamat').value;
  cmsData.kontak.telepon = document.getElementById('cmsTelepon').value;
  cmsData.kontak.email = document.getElementById('cmsEmail').value;
  cmsData.kontak.jamKerja = document.getElementById('cmsJamKerja').value;
  cmsData.kontak.instagram = document.getElementById('cmsInstagram').value;

  await persistCMSData('Informasi Kontak berhasil diperbarui & disimpan ke server!');
}

function fillHeroForm() {
  const h = cmsData.hero;
  if (!h) return;

  const badge = document.getElementById('cmsHeroBadge');
  const tagline = document.getElementById('cmsHeroTagline');
  const deskripsi = document.getElementById('cmsHeroDeskripsi');

  if (badge) badge.value = h.badge || '';
  if (tagline) tagline.value = h.tagline || '';
  if (deskripsi) deskripsi.value = h.deskripsi || '';
}

async function handleSaveHeroCMS(e) {
  e.preventDefault();
  if (!cmsData.hero) cmsData.hero = {};

  cmsData.hero.badge = document.getElementById('cmsHeroBadge').value;
  cmsData.hero.tagline = document.getElementById('cmsHeroTagline').value;
  cmsData.hero.deskripsi = document.getElementById('cmsHeroDeskripsi').value;

  await persistCMSData('Teks Banner Hero berhasil diperbarui!');
}

/**
 * ------------------------------------------------------------------------------
 * 10. DAFTAR ASPIRASI / PENGADUAN MASUK (api/pengaduan.php)
 * ------------------------------------------------------------------------------
 */
async function loadCMSPengaduan() {
  try {
    const res = await fetch('api/pengaduan.php', { cache: 'no-store' });
    if (res.ok) {
      const json = await res.json();
      if (json.status === 'success' && Array.isArray(json.data)) {
        cmsPengaduanList = json.data;
      }
    }
  } catch (err) {
    console.error('Gagal memuat daftar pengaduan:', err);
  }
  renderCMSPengaduan();
  updateDashboardStats();
}

function renderCMSPengaduan() {
  const container = document.getElementById('cmsPengaduanContainer');
  if (!container) return;

  if (cmsPengaduanList.length === 0) {
    container.innerHTML = `
      <div class="text-center py-8 text-slate-400">
        <i class="ph-bold ph-tray text-3xl"></i>
        <p class="text-xs font-semibold mt-2">Belum ada aspirasi atau pengaduan baru.</p>
      </div>
    `;
    return;
  }

  container.innerHTML = '';
  cmsPengaduanList.forEach((item) => {
    const card = document.createElement('div');
    card.className = 'p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2';
    card.innerHTML = `
      <div class="flex items-center justify-between text-xs">
        <div class="flex items-center gap-2">
          <span class="font-mono font-bold text-sky-600 bg-sky-50 px-2 py-0.5 rounded-md">${item.tiket || 'TIKET'}</span>
          <span class="text-[10px] font-bold uppercase text-slate-500 bg-slate-200 px-2 py-0.5 rounded">${item.tipe}</span>
        </div>
        <span class="text-slate-400 text-[10px]">${formatTanggalIndo(item.tanggal)}</span>
      </div>
      <div>
        <h4 class="text-xs font-bold text-slate-800">${item.nama} (${item.kontak})</h4>
        <p class="text-[11px] text-slate-500 font-medium">${item.lokasi}</p>
        <p class="text-xs text-slate-700 bg-white p-2.5 rounded-xl border border-slate-100 mt-2 leading-relaxed">${item.detail}</p>
        ${item.lampiran ? `<a href="${item.lampiran}" target="_blank" class="text-[10px] text-sky-600 hover:underline font-bold mt-1.5 inline-flex items-center gap-1"><i class="ph-bold ph-paperclip"></i> Lihat Berkas Lampiran</a>` : ''}
      </div>
    `;
    container.appendChild(card);
  });
}

async function hapusSemuaPengaduan() {
  if (!confirm('Kosongkan semua daftar aspirasi masuk?')) return;
  try {
    const res = await fetch('api/pengaduan.php', { method: 'DELETE' });
    if (res.ok) {
      cmsPengaduanList = [];
      renderCMSPengaduan();
      updateDashboardStats();
      showAdminToast('Kotak masuk aspirasi berhasil dikosongkan.', 'info');
    } else {
      showAdminToast('Gagal mengosongkan kotak masuk.', 'error');
    }
  } catch (err) {
    showAdminToast('Gagal menghubungi server.', 'error');
  }
}

/**
 * ------------------------------------------------------------------------------
 * 11. ADMIN TOAST NOTIFICATION
 * ------------------------------------------------------------------------------
 */
function showAdminToast(message, type = 'success') {
  const container = document.getElementById('adminToastContainer');
  if (!container) return;

  const toast = document.createElement('div');
  const colors = {
    success: 'bg-emerald-600',
    info: 'bg-jabar-navy',
    error: 'bg-rose-600'
  };

  const icons = {
    success: 'ph-check-circle',
    info: 'ph-info',
    error: 'ph-warning-circle'
  };

  const bg = colors[type] || colors.info;
  const icon = icons[type] || icons.info;

  toast.className = `toast-item pointer-events-auto flex items-center gap-3 ${bg} text-white px-5 py-3 rounded-2xl shadow-xl text-xs font-bold border border-white/20`;
  toast.innerHTML = `
    <i class="ph-bold ${icon} text-base"></i>
    <span>${message}</span>
  `;

  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(10px)';
    toast.style.transition = 'all 0.3s ease';
    setTimeout(() => toast.remove(), 300);
  }, 4000);
}
