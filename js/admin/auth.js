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
  const countData = document.getElementById('countDataItem');

  if (countAll) countAll.textContent = cmsPengaduanList.length;
  if (countAdu) countAdu.textContent = cmsPengaduanList.filter((i) => (i.tipe || 'pengaduan') === 'pengaduan').length;
  if (countPKL) countPKL.textContent = cmsPengaduanList.filter((i) => i.tipe === 'pkl').length;
  if (countNarsum) countNarsum.textContent = cmsPengaduanList.filter((i) => i.tipe === 'narasumber').length;
  if (countData) countData.textContent = cmsPengaduanList.filter((i) => i.tipe === 'data').length;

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
          <p class="text-[10px] font-bold text-slate-500 uppercase">${escapeHtml(pos.sungai)}</p>
          <p class="font-black text-slate-800 text-sm">${escapeHtml(pos.namaPos)}</p>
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
    <span>${escapeHtml(message)}</span>
  `;

  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(10px)';
    toast.style.transition = 'all 0.3s ease';
    setTimeout(() => toast.remove(), 300);
  }, 4000);
}
