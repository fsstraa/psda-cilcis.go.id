/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: js/app.js
 * Deskripsi: Logika Halaman Utama Publik Multi-View SPA
 * - Switch Public Views (Halaman Terpisah, Bukan Mode Gulir)
 * - Auto-Slider Foto Beranda (Maksimal 5 Foto, Siklus 2 Detik)
 * - Auto-Slider Foto Fasilitas Kantor di Profil (Siklus 2 Detik)
 * - Carousel Pegawai Bergulir Halus (Siklus 2 Detik)
 * - Pemantauan Real-time Tinggi Muka Air (Katulampa & Empang)
 * - Chart.js Visualisasi Historis Elevasi Air
 * - Efek Partikel Air Canvas
 * - Modal Satuan Pelayanan & Layanan Publik (Pengaduan, Narasumber, PKL)
 * ==============================================================================
 */

// Global State & Timers
let currentPSDAData = null;
let tmaChartInstance = null;
let heroSlideTimer = null;
let currentHeroSlideIndex = 0;
let profilSlideTimer = null;
let currentProfilSlideIndex = 0;
let pegawaiSlideTimer = null;
let currentPegawaiSlideIndex = 0;
let uploadedFileObject = null;

/**
 * Inisialisasi Aplikasi Saat DOM Selesai Dimuat
 */
document.addEventListener('DOMContentLoaded', async () => {
  // 1. Muat master data (LocalStorage / Fallback JSON / API)
  currentPSDAData = await syncWithServerPHP();

  // 2. Render seluruh komponen
  renderKontakTopbar();
  renderHeroContent();
  initHeroSlider();
  initWaterParticleCanvas();
  renderTMACards();
  initTMAChart();
  initProfilSlider();
  renderProfilOrganisasi();
  initPegawaiSlider();
  renderWilayahLayanan();
  renderBeritaPublik();
  setupDragAndDrop();

  // 3. Inisialisasi Ticker Jam Real-time
  setInterval(updateLiveClock, 1000);
  updateLiveClock();

  // 4. Deteksi URL Hash untuk Routing Multi-View SPA (e.g. #tma, #profil)
  initViewRouting();

  // 5. Polling otomatis ke server setiap 60 detik untuk sinkronisasi TMA & konten
  setInterval(async () => {
    const freshData = await fetchPSDAData();
    if (freshData && freshData.monitoringTMA && freshData.monitoringTMA.length) {
      currentPSDAData = freshData;
      renderTMACards();
      updateTMAChart();
    }
  }, 60000);

  window.addEventListener('psdaDataUpdated', (event) => {
    currentPSDAData = event.detail;
    refreshAllViews();
  });
});

/**
 * ------------------------------------------------------------------------------
 * MULTI-VIEW SPA SWITCHER (Halaman Terpisah, Bukan Mode Gulir)
 * ------------------------------------------------------------------------------
 */
function switchPublicView(viewName) {
  const validViews = ['beranda', 'tma', 'profil', 'wilayah', 'layanan', 'berita', 'kontak'];
  const target = validViews.includes(viewName) ? viewName : 'beranda';

  // Sembunyikan semua panel view dan tampilkan view terpilih
  document.querySelectorAll('.view-panel').forEach((panel) => {
    panel.classList.remove('active');
  });

  const activePanel = document.getElementById(`view-${target}`);
  if (activePanel) {
    activePanel.classList.add('active');
  }

  // Perbarui status aktif pada tombol navigasi desktop
  document.querySelectorAll('[data-view-target]').forEach((btn) => {
    if (btn.getAttribute('data-view-target') === target) {
      btn.classList.add('active-nav');
    } else {
      btn.classList.remove('active-nav');
    }
  });

  document.querySelectorAll('.mobile-nav-link').forEach((btn) => {
    btn.classList.toggle('active-nav', btn.getAttribute('data-view-target') === target);
  });

  // Gulir halaman ke posisi atas secara mulus
  window.scrollTo({ top: 0, behavior: 'smooth' });

  // Sinkronisasi URL Hash tanpa loncatan kasar
  if (history.pushState) {
    history.pushState(null, null, `#${target}`);
  } else {
    window.location.hash = `#${target}`;
  }

  if (target !== 'kontak') {
    stopOfficeMapOrbit();
  }

  // Tindakan spesifik per view
  if (target === 'kontak') {
    setTimeout(() => ensureOffice3DMapReady(), 80);
  }
  if (target === 'tma') {
    setTimeout(() => {
      if (typeof ensureWebGISTMAReady === 'function') {
        ensureWebGISTMAReady();
      }
      if (tmaChartInstance) {
        tmaChartInstance.resize();
        tmaChartInstance.update();
      } else {
        initTMAChart();
      }
    }, 100);
  }
}

function applyRouteFromHash(rawHash) {
  const clean = String(rawHash || '').replace('#', '').trim();
  if (!clean) return;
  const [viewPart, queryPart] = clean.split('?');
  switchPublicView(viewPart);
  if (queryPart) {
    const params = new URLSearchParams(queryPart);
    const tiket = (params.get('tiket') || '').trim();
    if (tiket && viewPart === 'layanan' && typeof cekStatusTiketByCode === 'function') {
      setTimeout(() => {
        const inp = document.getElementById('cekTiketInput');
        if (inp) {
          inp.value = tiket.toUpperCase();
          inp.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        cekStatusTiketByCode(tiket);
      }, 150);
    }
  }
}

function initViewRouting() {
  applyRouteFromHash(window.location.hash);

  window.addEventListener('hashchange', () => {
    applyRouteFromHash(window.location.hash);
  });
}

function toggleMobileNav() {
  const menu = document.getElementById('mobileNavMenu');
  if (menu) {
    menu.classList.toggle('hidden');
  }
}

function refreshAllViews() {
  renderKontakTopbar();
  renderHeroContent();
  initHeroSlider();
  renderTMACards();
  updateTMAChart();
  initProfilSlider();
  renderProfilOrganisasi();
  initPegawaiSlider();
  renderWilayahLayanan();
  renderBeritaPublik();
}

/**
 * Live Clock Ticker
 */
function updateLiveClock() {
  const syncTimeEl = document.getElementById('tmaSyncTime');
  if (syncTimeEl) {
    syncTimeEl.textContent = new Date().toLocaleTimeString('id-ID') + " WIB";
  }
}

/**
 * ------------------------------------------------------------------------------
 * 1. RENDER INFORMASI KONTAK RESMI & TOPBAR
 * ------------------------------------------------------------------------------
 */
function renderKontakTopbar() {
  const k = currentPSDAData.kontak;
  if (!k) return;

  const kontakAlamat = document.getElementById('kontakAlamat');
  const kontakTelepon = document.getElementById('kontakTelepon');
  const kontakEmail = document.getElementById('kontakEmail');
  const kontakJamKerja = document.getElementById('kontakJamKerja');
  const kontakInstagram = document.getElementById('kontakInstagram');

  const kontakAlamatLink = document.getElementById('kontakAlamatLink');
  const kontakTeleponLink = document.getElementById('kontakTeleponLink');
  const kontakEmailLink = document.getElementById('kontakEmailLink');
  const kontakInstagramLink = document.getElementById('kontakInstagramLink');

  if (kontakAlamat) kontakAlamat.textContent = k.alamat;
  if (kontakTelepon) kontakTelepon.textContent = k.telepon;
  if (kontakEmail) kontakEmail.textContent = k.email;
  if (kontakJamKerja) kontakJamKerja.textContent = k.jamKerja;
  if (kontakInstagram) kontakInstagram.textContent = k.instagram;

  if (kontakAlamatLink && k.alamat) {
    const c = parseOfficeCoordinates(k.koordinatDMS || k.koordinat);
    kontakAlamatLink.href = buildGoogleMaps3DUrl(c.lat, c.lng);
  }
  syncOfficeMapLinks();

  const setTxt = (id, v) => { const el = document.getElementById(id); if (el && v) el.textContent = v; };
  setTxt('footerTelpText', k.telepon ? `Telp: ${k.telepon}` : '');
  setTxt('footerEmailText', k.email ? `Email: ${k.email}` : '');
  setTxt('footerJamKerjaText', k.jamKerja);
  setTxt('footerIgText', k.instagram);
  setTxt('footerBottomKontak', k.alamat && k.telepon ? `${k.alamat} | Telp: ${k.telepon}` : '');
  const fTel = document.getElementById('footerTelpLink');
  if (fTel && k.telepon) {
    const d = k.telepon.replace(/[^0-9+]/g, '');
    fTel.href = `tel:${d.startsWith('0') ? '+62' + d.slice(1) : d}`;
  }
  const fMail = document.getElementById('footerEmailLink');
  if (fMail && k.email) fMail.href = `mailto:${k.email.trim()}`;
  const fIg = document.getElementById('footerIgLink');
  if (fIg && k.instagram) fIg.href = `https://instagram.com/${k.instagram.replace('@', '').trim()}`;
  if (kontakTeleponLink && k.telepon) {
    const digits = k.telepon.replace(/[^0-9+]/g, '');
    const telHref = digits.startsWith('0') ? '+62' + digits.slice(1) : digits;
    kontakTeleponLink.href = `tel:${telHref}`;
  }
  if (kontakEmailLink && k.email) {
    kontakEmailLink.href = `mailto:${k.email.trim()}`;
  }
  if (kontakInstagramLink && k.instagram) {
    const handle = k.instagram.replace('@', '').trim();
    kontakInstagramLink.href = `https://instagram.com/${handle}`;
  }
}


function handleImgError(img) {
  if (!img || img.dataset.fallbackApplied) return;
  img.dataset.fallbackApplied = '1';
  img.src = FALLBACK_IMG_SVG;
}


/**
 * ------------------------------------------------------------------------------
 * 11. TOAST NOTIFICATION UTILITY
 * ------------------------------------------------------------------------------
 */
function showToast(message, type = 'success') {
  const container = document.getElementById('toastContainer');
  if (!container) return;

  const toast = document.createElement('div');
  const colors = {
    success: 'bg-emerald-600',
    info: 'bg-jabar-navy',
    error: 'bg-rose-600'
  };

  const bg = colors[type] || colors.info;
  toast.className = `toast-item pointer-events-auto flex items-center gap-3 ${bg} text-white px-5 py-3 rounded-2xl shadow-xl text-xs font-bold border border-white/20`;
  toast.innerHTML = `
    <i class="ph-bold ph-check-circle text-base"></i>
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



document.addEventListener('keydown', (ev) => {
  if (ev.key !== 'Escape') return;
  document.querySelectorAll('.modal-overlay:not(.hidden)').forEach((m) => m.classList.add('hidden'));
  document.body.classList.remove('overflow-hidden');
});

document.addEventListener('click', (ev) => {
  const t = ev.target;
  if (t && t.classList && t.classList.contains('modal-overlay')) {
    t.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }
});
