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
let currentLayananFilter = 'all';
let pengaduanPollInterval = null;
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
  loadNotifConfigCMS();

  if (pengaduanPollInterval) clearInterval(pengaduanPollInterval);
  pengaduanPollInterval = setInterval(() => {
    loadCMSPengaduan(true);
  }, 15000);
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

function isStaticDemoEnvironment() {
  const host = (window.location.hostname || '').toLowerCase();
  return host.endsWith('github.io') || window.location.protocol === 'file:';
}

function applyAdminSessionMeta(authData) {
  if (!authData) return;
  if (authData.csrfToken) setAdminCsrfToken(authData.csrfToken);
  const userLbl = document.getElementById('sidebarAdminUsername');
  if (userLbl && authData.user) userLbl.textContent = authData.user;
  const userInp = document.getElementById('secNewUsername');
  if (userInp && authData.user) userInp.value = authData.user;
  const banner = document.getElementById('defaultPasswordBanner');
  if (banner) banner.classList.toggle('hidden', !authData.isDefaultPassword);
}

async function checkAuthSession() {
  try {
    const res = await fetch('api/auth.php', { cache: 'no-store' });
    const contentType = res.headers.get('content-type') || '';
    if (res.ok && contentType.includes('application/json')) {
      const json = await res.json();
      if (json.data && json.data.isLoggedIn) {
        applyAdminSessionMeta(json.data);
        showLoginScreen(false);
        renderAllCMSComponents();
        return;
      }
      showLoginScreen(true);
      return;
    }
  } catch (_) {}

  if (isStaticDemoEnvironment()) {
    const demoBox = document.getElementById('demoModeNotice');
    if (demoBox) demoBox.classList.remove('hidden');
    if (sessionStorage.getItem('PSDA_DEMO_AUTH') === 'true') {
      const modeLbl = document.getElementById('sidebarAdminModeLabel');
      if (modeLbl) modeLbl.textContent = 'Pratinjau Lokal (Demo)';
      showLoginScreen(false);
      renderAllCMSComponents();
      return;
    }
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
    const contentType = res.headers.get('content-type') || '';
    if (contentType.includes('application/json')) {
      const authResult = await res.json();
      if (res.ok && authResult.status === 'success') {
        applyAdminSessionMeta(authResult.data || {});
        document.getElementById('loginPassword').value = '';
        showLoginScreen(false);
        cmsData = await fetchPSDAData();
        renderAllCMSComponents();
        showAdminToast('Login berhasil! Selamat datang di Panel CMS PSDA.', 'success');
      } else {
        showAdminToast(authResult.message || 'Username atau kata sandi salah!', 'error');
      }
      return;
    }
  } catch (_) {}

  if (isStaticDemoEnvironment()) {
    const demoBox = document.getElementById('demoModeNotice');
    if (demoBox) demoBox.classList.remove('hidden');
    showAdminToast('Hosting statis terdeteksi. Gunakan tombol Pratinjau Dashboard di bawah formulir.', 'info');
  } else {
    showAdminToast('Gagal menghubungi server autentikasi PHP.', 'error');
  }
}

function enterStaticDemoPreview() {
  if (!isStaticDemoEnvironment()) return;
  sessionStorage.setItem('PSDA_DEMO_AUTH', 'true');
  const modeLbl = document.getElementById('sidebarAdminModeLabel');
  if (modeLbl) modeLbl.textContent = 'Pratinjau Lokal (Demo)';
  showLoginScreen(false);
  renderAllCMSComponents();
  showAdminToast('Mode Pratinjau Statis aktif: perubahan hanya tersimpan di browser perangkat Anda.', 'info');
}

function toggleLoginPassVisibility() {
  const inp = document.getElementById('loginPassword');
  const icon = document.getElementById('loginPassEyeIcon');
  if (!inp) return;
  const show = inp.type === 'password';
  inp.type = show ? 'text' : 'password';
  if (icon) icon.className = show ? 'ph-bold ph-eye-slash text-base' : 'ph-bold ph-eye text-base';
}

function openSecurityPasswordSection() {
  switchTab('tab-kontak');
  setTimeout(() => {
    const card = document.getElementById('securityAccountCard');
    if (card) card.scrollIntoView({ behavior: 'smooth', block: 'center' });
    const cur = document.getElementById('secCurrentPassword');
    if (cur) cur.focus();
  }, 100);
}

async function handleChangeAdminPassword(e) {
  e.preventDefault();
  const newUsername = (document.getElementById('secNewUsername')?.value || '').trim();
  const currentPassword = document.getElementById('secCurrentPassword')?.value || '';
  const newPassword = document.getElementById('secNewPassword')?.value || '';
  const confirmPassword = document.getElementById('secConfirmPassword')?.value || '';

  if (newPassword.length < 8) {
    showAdminToast('Kata sandi baru minimal 8 karakter.', 'error');
    return;
  }
  if (newPassword !== confirmPassword) {
    showAdminToast('Konfirmasi kata sandi baru tidak cocok.', 'error');
    return;
  }

  try {
    const res = await fetch('api/auth.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': getAdminCsrfToken()
      },
      body: JSON.stringify({
        action: 'change_password',
        newUsername,
        currentPassword,
        newPassword
      })
    });
    const contentType = res.headers.get('content-type') || '';
    if (!contentType.includes('application/json')) {
      showAdminToast('Ganti kata sandi hanya tersedia pada server PHP aktif.', 'info');
      return;
    }
    const json = await res.json();
    if (res.ok && json.status === 'success') {
      applyAdminSessionMeta(json.data || { isDefaultPassword: false, user: newUsername });
      document.getElementById('secCurrentPassword').value = '';
      document.getElementById('secNewPassword').value = '';
      document.getElementById('secConfirmPassword').value = '';
      showAdminToast(json.message || 'Kredensial administrator berhasil diperbarui.', 'success');
    } else {
      showAdminToast(json.message || 'Gagal memperbarui kata sandi.', 'error');
    }
  } catch (_) {
    showAdminToast('Gagal menghubungi server.', 'error');
  }
}

async function handleAdminLogout() {
  sessionStorage.removeItem('PSDA_DEMO_AUTH');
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
  const sidebarBadge = document.getElementById('sidebarPengaduanBadge');
  const dashboardTMA = document.getElementById('dashboardTMAStatus');

  if (statPos) statPos.textContent = (cmsData.monitoringTMA || []).length;
  if (statBerita) statBerita.textContent = (cmsData.berita || []).length;
  if (statPegawai) statPegawai.textContent = (cmsData.profil?.pegawai || []).length;
  if (statPengaduan) statPengaduan.textContent = cmsPengaduanList.length;
  if (sidebarBadge) sidebarBadge.textContent = cmsPengaduanList.length;

  // Statistik per kategori di tab Layanan & Pengaduan
  const countAll = document.getElementById('countAllLayanan');
  const countAdu = document.getElementById('countPengaduanItem');
  const countPKL = document.getElementById('countPKLItem');
  const countNarsum = document.getElementById('countNarsumItem');

  if (countAll) countAll.textContent = cmsPengaduanList.length;
  if (countAdu) countAdu.textContent = cmsPengaduanList.filter((i) => (i.tipe || 'pengaduan') === 'pengaduan').length;
  if (countPKL) countPKL.textContent = cmsPengaduanList.filter((i) => i.tipe === 'pkl').length;
  if (countNarsum) countNarsum.textContent = cmsPengaduanList.filter((i) => i.tipe === 'narasumber').length;

  renderDashboardRecentPengaduan();

  const sourceLabelEl = document.getElementById('tmaActiveSourceLabel');
  if (sourceLabelEl && cmsData.tmaMeta && cmsData.tmaMeta.sumberAktifTerdeteksi) {
    sourceLabelEl.textContent = cmsData.tmaMeta.sumberAktifTerdeteksi;
  }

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
      <div class="flex items-start justify-between gap-2">
        <div>
          <div class="flex flex-wrap items-center gap-1.5">
            <span class="text-[10px] font-bold text-slate-400 uppercase">${pos.sungai}</span>
            <span class="text-[9px] font-mono font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md border border-slate-200">${pos.kodeStasiun || 'AWLR-RESMI'}</span>
          </div>
          <h4 class="text-sm font-black text-jabar-navy mt-0.5">${pos.namaPos}</h4>
          <p class="text-[10px] text-sky-600 font-semibold">${pos.sumberData || 'BBWS Ciliwung Cisadane (SIH3/FMSCC)'}</p>
        </div>
        <span class="text-xs font-black px-2.5 py-1 rounded-full ${statusMeta.bg} ${statusMeta.badgeColor} flex-shrink-0">${pos.status}</span>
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

async function sinkronisasiTMAResmiCMS() {
  showAdminToast('Menghubungi server telemetri resmi BBWS Ciliwung Cisadane & DSDA...', 'info');
  const res = await syncOfficialTMAApi(true);
  if (res.ok && res.data && res.data.monitoringTMA) {
    cmsData = res.data;
    renderTMAFormInputs();
    updateDashboardStats();
    showAdminToast(res.message || 'Data TMA resmi berhasil disinkronkan!', 'success');
    return;
  }
  showAdminToast(res.message || 'Gagal menyinkronkan data dari server telemetri.', 'error');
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

  let foto = document.getElementById('newPegawaiFotoURL').value.trim() || 'assets/images/logo-psda.png';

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
  if (prevImg) prevImg.src = 'assets/images/logo-psda.png';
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
        <input type="url" id="berandaSlideURL" placeholder="uploads/images/... atau https://..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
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
  const cmsKoordinat = document.getElementById('cmsKoordinat');
  if (cmsKoordinat) cmsKoordinat.value = k.koordinatDMS || k.koordinat || '';
}

function cmsParseCoord(raw) {
  const s = String(raw || '').trim();
  if (!s) return null;
  const dms = s.match(/(\d+(?:\.\d+)?)\s*°\s*(\d+(?:\.\d+)?)\s*['′]\s*(\d+(?:\.\d+)?)\s*(?:"|″|'')?\s*([NSns])[\s,;]+(\d+(?:\.\d+)?)\s*°\s*(\d+(?:\.\d+)?)\s*['′]\s*(\d+(?:\.\d+)?)\s*(?:"|″|'')?\s*([EWew])/);
  if (dms) {
    let lat = +dms[1] + +dms[2] / 60 + +dms[3] / 3600;
    let lng = +dms[5] + +dms[6] / 60 + +dms[7] / 3600;
    if (/s/i.test(dms[4])) lat = -lat;
    if (/w/i.test(dms[8])) lng = -lng;
    return { lat, lng };
  }
  const dec = s.match(/(-?\d+(?:\.\d+)?)\s*[,;\s]\s*(-?\d+(?:\.\d+)?)/);
  if (dec) return { lat: +dec[1], lng: +dec[2] };
  return null;
}

function cmsToDMS(lat, lng) {
  const part = (v, pos, neg) => {
    const hemi = v >= 0 ? pos : neg;
    let a = Math.abs(v);
    let d = Math.floor(a);
    let m = Math.floor((a - d) * 60);
    let s = Math.round(((a - d) * 60 - m) * 60 * 10) / 10;
    if (s >= 60) { s = 0; m += 1; }
    if (m >= 60) { m = 0; d += 1; }
    return `${d}°${m}'${s.toFixed(1)}"${hemi}`;
  };
  return `${part(lat, 'N', 'S')} ${part(lng, 'E', 'W')}`;
}

async function handleSaveKontakCMS(e) {
  e.preventDefault();
  const koordEl = document.getElementById('cmsKoordinat');
  if (koordEl && koordEl.value.trim()) {
    const c = cmsParseCoord(koordEl.value);
    if (!c || Math.abs(c.lat) > 90 || Math.abs(c.lng) > 180) {
      alert('Format koordinat tidak valid. Gunakan DMS (6°35\'51.4"S 106°47\'29.4"E) atau desimal (-6.597611, 106.791500).');
      return;
    }
    cmsData.kontak.koordinat = `${c.lat.toFixed(6)}, ${c.lng.toFixed(6)}`;
    cmsData.kontak.koordinatDMS = cmsToDMS(c.lat, c.lng);
  }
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
 * 10. DAFTAR PELAYANAN MASUK (PENGADUAN, MAGANG/PKL, NARASUMBER) & NOTIFIKASI
 * ------------------------------------------------------------------------------
 */
function getBadgeMetaForTipe(tipe) {
  const t = (tipe || 'pengaduan').toLowerCase();
  if (t === 'pkl') {
    return {
      label: 'Pengajuan Magang / PKL',
      bg: 'bg-emerald-100 text-emerald-800 border-emerald-200',
      icon: 'ph-student'
    };
  }
  if (t === 'narasumber') {
    return {
      label: 'Permohonan Narasumber',
      bg: 'bg-amber-100 text-amber-800 border-amber-200',
      icon: 'ph-chalkboard-teacher'
    };
  }
  return {
    label: 'Pengaduan & Aspirasi',
    bg: 'bg-rose-100 text-rose-800 border-rose-200',
    icon: 'ph-megaphone'
  };
}

function getStatusBadgeClass(status) {
  const s = (status || '').toLowerCase();
  if (s.includes('selesai') || s.includes('disetujui')) {
    return 'bg-emerald-100 text-emerald-800 border-emerald-300';
  }
  if (s.includes('diproses')) {
    return 'bg-sky-100 text-sky-800 border-sky-300';
  }
  if (s.includes('ditolak')) {
    return 'bg-rose-100 text-rose-800 border-rose-300';
  }
  return 'bg-amber-100 text-amber-800 border-amber-300';
}

async function loadCMSPengaduan(silent = false) {
  const prevCount = cmsPengaduanList.length;
  let loadedFromPHP = false;
  try {
    const res = await fetch('api/pengaduan.php', { cache: 'no-store' });
    const contentType = res.headers.get('content-type') || '';
    if (res.ok && contentType.includes('application/json')) {
      const json = await res.json();
      if (json.status === 'success' && Array.isArray(json.data)) {
        cmsPengaduanList = json.data;
        loadedFromPHP = true;
        if (silent && cmsPengaduanList.length > prevCount && prevCount > 0) {
          const newest = cmsPengaduanList[0];
          showAdminToast(`Laporan baru masuk: #${newest.tiket} (${newest.labelTipe || newest.tipe}) dari ${newest.nama}!`, 'info');
        }
      }
    }
  } catch (_) {}

  if (!loadedFromPHP) {
    try {
      const demoRaw = localStorage.getItem('PSDA_CILCIS_LIVE_PENGADUAN_V1');
      if (demoRaw) {
        cmsPengaduanList = JSON.parse(demoRaw) || [];
      } else {
        const resStatic = await fetch('data/pengaduan.json', { cache: 'no-store' });
        if (resStatic.ok) cmsPengaduanList = (await resStatic.json()) || [];
      }
    } catch (_) {}
  }

  renderCMSPengaduan();
  updateDashboardStats();
}

function filterCMSPengaduan(type) {
  currentLayananFilter = type || 'all';
  ['all', 'pengaduan', 'pkl', 'narasumber'].forEach((t) => {
    const btn = document.getElementById(`filter-layanan-${t}`);
    if (!btn) return;
    if (t === currentLayananFilter) {
      btn.className = 'px-3.5 py-1.5 rounded-xl font-bold bg-jabar-navy text-white shadow-sm';
    } else {
      btn.className = 'px-3.5 py-1.5 rounded-xl font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors';
    }
  });
  renderCMSPengaduan();
}

function renderDashboardRecentPengaduan() {
  const container = document.getElementById('dashboardRecentPengaduan');
  if (!container) return;

  if (!cmsPengaduanList.length) {
    container.innerHTML = `
      <div class="text-center py-6 bg-slate-50 rounded-2xl border border-slate-200/70 text-slate-400 text-xs">
        Belum ada laporan pengaduan, pengajuan magang, atau permohonan narasumber yang masuk.
      </div>
    `;
    return;
  }

  container.innerHTML = '';
  cmsPengaduanList.slice(0, 4).forEach((item) => {
    const badge = getBadgeMetaForTipe(item.tipe);
    const stClass = getStatusBadgeClass(item.status);
    const row = document.createElement('div');
    row.className = 'p-3.5 rounded-2xl bg-slate-50 border border-slate-200 hover:border-sky-300 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs';
    row.innerHTML = `
      <div class="space-y-1">
        <div class="flex flex-wrap items-center gap-2">
          <span class="font-mono font-black text-jabar-navy bg-white px-2 py-0.5 rounded border border-slate-200">${item.tiket || 'REQ'}</span>
          <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full border ${badge.bg} flex items-center gap-1">
            <i class="ph-bold ${badge.icon}"></i>
            <span>${item.labelTipe || badge.label}</span>
          </span>
          <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border ${stClass}">${item.status || 'Menunggu Verifikasi'}</span>
          <span class="text-[10px] text-slate-400">${formatTanggalIndo(item.tanggal)}</span>
        </div>
        <p class="font-bold text-slate-800">${item.nama} • <span class="text-emerald-700">${item.kontak}</span> ${item.email ? `• <span class="text-sky-700">${item.email}</span>` : ''}</p>
        <p class="text-[11px] text-slate-600 line-clamp-1">${item.lokasi} — ${item.detail}</p>
      </div>
      <div class="flex items-center gap-2 flex-shrink-0">
        <button onclick="switchTab('tab-pengaduan')" class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-[11px] font-bold">Detail</button>
      </div>
    `;
    container.appendChild(row);
  });
}

function renderCMSPengaduan() {
  const container = document.getElementById('cmsPengaduanContainer');
  if (!container) return;

  const filteredList = currentLayananFilter === 'all'
    ? cmsPengaduanList
    : cmsPengaduanList.filter((item) => (item.tipe || 'pengaduan') === currentLayananFilter);

  if (filteredList.length === 0) {
    container.innerHTML = `
      <div class="text-center py-10 text-slate-400 bg-slate-50 rounded-2xl border border-slate-200/60">
        <i class="ph-bold ph-tray text-3xl"></i>
        <p class="text-xs font-semibold mt-2">Belum ada laporan atau pengajuan pada kategori ini.</p>
      </div>
    `;
    return;
  }

  container.innerHTML = '';
  filteredList.forEach((item) => {
    const badge = getBadgeMetaForTipe(item.tipe);
    const stClass = getStatusBadgeClass(item.status);
    const userPhoneIntl = (item.kontak || '').replace(/[^0-9]/g, '').replace(/^0/, '62');
    const waReplyMsg = encodeURIComponent(
      `Halo ${item.nama}, kami dari Admin Pelayanan UPTD PSDA WS Ciliwung-Cisadane menginformasikan bahwa laporan/pengajuan Anda (${item.labelTipe || badge.label}) dengan Nomor Tiket *${item.tiket}* saat ini berstatus: *${item.status || 'Menunggu Verifikasi'}*. Terima kasih.`
    );
    const mailReplySubject = encodeURIComponent(`[Tindak Lanjut #${item.tiket}] ${item.labelTipe || badge.label} - UPTD PSDA CILCIS`);
    const mailReplyBody = encodeURIComponent(
      `Yth. ${item.nama},\n\nMenindaklanjuti laporan/permohonan Anda dengan Nomor Tiket ${item.tiket} (${item.labelTipe || badge.label}), berikut informasi dari Admin Pelayanan UPTD PSDA WS Ciliwung-Cisadane:\n\nStatus: ${item.status || 'Menunggu Verifikasi'}\n\nSalam,\nAdmin Pelayanan UPTD PSDA CILCIS\ndissda@jabarprov.go.id`
    );

    const card = document.createElement('div');
    card.className = 'p-5 rounded-3xl bg-slate-50 border border-slate-200/90 hover:border-sky-300 transition-all space-y-3 shadow-sm';
    card.innerHTML = `
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200/80 pb-3">
        <div class="flex flex-wrap items-center gap-2">
          <span class="font-mono font-black text-xs text-jabar-navy bg-white px-2.5 py-1 rounded-lg border border-slate-200 shadow-sm">${item.tiket || 'TIKET'}</span>
          <span class="text-[11px] font-bold px-3 py-1 rounded-full border ${badge.bg} flex items-center gap-1.5">
            <i class="ph-bold ${badge.icon}"></i>
            <span>${item.labelTipe || badge.label}</span>
          </span>
          <span class="text-[11px] font-bold px-2.5 py-1 rounded-full border ${stClass}">${item.status || 'Menunggu Verifikasi'}</span>
        </div>
        <div class="flex items-center gap-2 text-[11px] text-slate-400">
          <i class="ph-bold ph-clock"></i>
          <span>${formatTanggalIndo(item.tanggal)}</span>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs bg-white p-3.5 rounded-2xl border border-slate-100">
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase">Nama Pemohon / Pelapor</p>
          <p class="font-extrabold text-slate-800 mt-0.5">${item.nama}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase">Kontak WhatsApp & Email</p>
          <p class="font-bold text-emerald-700 mt-0.5">${item.kontak}</p>
          <p class="text-[11px] text-sky-700 font-semibold">${item.email || '-'}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase">Lokasi / Instansi / Kampus</p>
          <p class="font-bold text-slate-700 mt-0.5">${item.lokasi || '-'}</p>
        </div>
      </div>

      <div class="bg-white p-3.5 rounded-2xl border border-slate-100 space-y-1.5">
        <p class="text-[10px] font-bold text-slate-400 uppercase">Rincian Laporan / Pengajuan</p>
        <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line">${item.detail}</p>
        ${item.lampiran ? `
          <div class="pt-2">
            <a href="${item.lampiran}" target="_blank" class="px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-[11px] font-bold inline-flex items-center gap-1.5">
              <i class="ph-bold ph-paperclip"></i>
              <span>Buka Berkas Lampiran Pemohon</span>
            </a>
          </div>
        ` : ''}
      </div>

      <!-- Jejak Notifikasi Otomatis -->
      <div class="flex flex-wrap items-center justify-between gap-3 pt-1 text-[11px]">
        <div class="flex flex-wrap items-center gap-2 text-slate-500">
          <span class="inline-flex items-center gap-1 bg-sky-50 text-sky-800 px-2.5 py-1 rounded-lg border border-sky-200 font-semibold">
            <i class="ph-fill ph-envelope-simple text-sky-600"></i>
            <span>Notifikasi Email & Bukti Tiket Otomatis Aktif</span>
          </span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <!-- Ubah Status -->
          <select onchange="updateStatusPengaduan('${item.tiket}', this.value)" class="text-[11px] font-bold px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700">
            <option value="Menunggu Verifikasi" ${(item.status === 'Menunggu Verifikasi') ? 'selected' : ''}>Menunggu Verifikasi</option>
            <option value="Sedang Diproses" ${(item.status === 'Sedang Diproses') ? 'selected' : ''}>Sedang Diproses</option>
            <option value="Selesai / Disetujui" ${(item.status === 'Selesai / Disetujui') ? 'selected' : ''}>Selesai / Disetujui</option>
            <option value="Ditolak" ${(item.status === 'Ditolak') ? 'selected' : ''}>Ditolak</option>
          </select>

          ${userPhoneIntl ? `
            <a href="https://wa.me/${userPhoneIntl}?text=${waReplyMsg}" target="_blank" class="px-3 py-1.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold flex items-center gap-1 shadow-sm" title="Hubungi Pelapor via WhatsApp">
              <i class="ph-bold ph-chat-circle-text"></i>
              <span>Hubungi Pelapor</span>
            </a>
          ` : ''}

          ${item.email ? `
            <a href="mailto:${item.email}?subject=${mailReplySubject}&body=${mailReplyBody}" class="px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold flex items-center gap-1 shadow-sm" title="Balas Email Pelapor">
              <i class="ph-bold ph-envelope"></i>
              <span>Email Pelapor</span>
            </a>
          ` : ''}

          <button onclick="hapusSatuPengaduan('${item.tiket}')" class="p-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 transition-colors" title="Hapus Laporan Ini">
            <i class="ph-bold ph-trash text-sm"></i>
          </button>
        </div>
      </div>
    `;
    container.appendChild(card);
  });
}

async function updateStatusPengaduan(tiket, statusBaru) {
  try {
    const res = await fetch('api/pengaduan.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': getAdminCsrfToken()
      },
      body: JSON.stringify({ action: 'update_status', tiket, status: statusBaru })
    });
    const json = await res.json();
    if (res.ok && json.status === 'success') {
      const ns = (json.data && json.data.notifStatus) || {};
      const waInfo = ns.whatsappSent
        ? 'WhatsApp terkirim otomatis'
        : 'WhatsApp otomatis belum aktif (isi Token Fonnte) - gunakan tombol "Hubungi Pelapor"';
      showAdminToast(`Status #${tiket}: "${statusBaru}". Email dikirim ke pemohon. ${waInfo}.`, ns.whatsappSent ? 'success' : 'info');
      await loadCMSPengaduan(true);
    } else {
      showAdminToast(json.message || 'Gagal memperbarui status laporan.', 'error');
    }
  } catch (err) {
    showAdminToast('Gagal menghubungi server.', 'error');
  }
}

async function hapusSatuPengaduan(tiket) {
  if (!confirm(`Hapus laporan dengan Nomor Tiket #${tiket}?`)) return;
  try {
    const res = await fetch('api/pengaduan.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': getAdminCsrfToken()
      },
      body: JSON.stringify({ action: 'delete_one', tiket })
    });
    const json = await res.json();
    if (res.ok && json.status === 'success') {
      cmsPengaduanList = Array.isArray(json.data) ? json.data : [];
      renderCMSPengaduan();
      updateDashboardStats();
      showAdminToast(`Laporan #${tiket} berhasil dihapus.`, 'info');
    }
  } catch (err) {
    showAdminToast('Gagal menghapus laporan.', 'error');
  }
}

function toggleNotifConfigPanel() {
  const form = document.getElementById('notifConfigForm');
  if (form) form.classList.toggle('hidden');
}

async function loadNotifConfigCMS() {
  try {
    const res = await fetch('api/pengaduan.php?action=config', { cache: 'no-store' });
    if (!res.ok) return;
    const json = await res.json();
    if (json.status === 'success' && json.data && json.data.config) {
      const cfg = json.data.config;
      const set = (id, v) => { const el = document.getElementById(id); if (el) el.value = v || ''; };
      set('cfgAdminEmail', cfg.adminEmail || 'dissda@jabarprov.go.id');
      set('cfgSmtpPassword', cfg.smtpAppPassword);
      set('cfgFonnteToken', cfg.fonnteToken);
      set('cfgTelegramToken', cfg.telegramBotToken);
      set('cfgTelegramChatId', cfg.telegramChatId);

      const lblEmail = document.getElementById('labelAdminEmailActive');
      const lblSender = document.getElementById('labelSenderEmailActive');
      const lblTg = document.getElementById('labelTelegramActive');
      if (lblEmail) lblEmail.textContent = cfg.adminEmail || 'dissda@jabarprov.go.id';
      if (lblSender) lblSender.textContent = cfg.senderEmail || 'dissda@jabarprov.go.id';
      if (lblTg) {
        lblTg.textContent = cfg.telegramBotToken
          ? (cfg.telegramChatId ? 'Aktif - Terhubung' : 'Token terisi - menunggu /start admin')
          : 'Belum aktif - isi Bot Token';
      }
    }
  } catch (_) {}
}

async function postNotifConfig() {
  const val = (id) => document.getElementById(id)?.value.trim() || '';
  const res = await fetch('api/pengaduan.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-Token': getAdminCsrfToken()
    },
    body: JSON.stringify({
      action: 'save_notif_config',
      adminEmail: val('cfgAdminEmail') || 'dissda@jabarprov.go.id',
      smtpAppPassword: val('cfgSmtpPassword'),
      fonnteToken: val('cfgFonnteToken'),
      telegramBotToken: val('cfgTelegramToken'),
      telegramChatId: val('cfgTelegramChatId')
    })
  });
  return res.json().then((json) => ({ ok: res.ok && json.status === 'success', json }));
}

async function handleSaveNotifConfig(e) {
  e.preventDefault();
  try {
    const r = await postNotifConfig();
    if (r.ok) {
      showAdminToast('Konfigurasi notifikasi berhasil disimpan!', 'success');
      await loadNotifConfigCMS();
    } else {
      showAdminToast(r.json.message || 'Gagal menyimpan konfigurasi notifikasi.', 'error');
    }
  } catch (err) {
    showAdminToast('Gagal menghubungi server.', 'error');
  }
}

async function handleTelegramTest() {
  try {
    const saved = await postNotifConfig();
    if (!saved.ok) {
      showAdminToast(saved.json.message || 'Gagal menyimpan konfigurasi.', 'error');
      return;
    }
    const res = await fetch('api/pengaduan.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': getAdminCsrfToken()
      },
      body: JSON.stringify({ action: 'telegram_test' })
    });
    const json = await res.json();
    showAdminToast(json.message || 'Selesai', res.ok && json.status === 'success' ? 'success' : 'error');
    await loadNotifConfigCMS();
  } catch (err) {
    showAdminToast('Gagal menghubungi server.', 'error');
  }
}

async function hapusSemuaPengaduan() {
  if (!confirm('Kosongkan semua daftar laporan pelayanan & pengaduan masuk?')) return;
  try {
    const res = await fetch('api/pengaduan.php', {
      method: 'DELETE',
      headers: { 'X-CSRF-Token': getAdminCsrfToken() }
    });
    if (res.ok) {
      cmsPengaduanList = [];
      renderCMSPengaduan();
      updateDashboardStats();
      showAdminToast('Kotak masuk layanan berhasil dikosongkan.', 'info');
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
