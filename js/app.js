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
      if (tmaChartInstance) {
        tmaChartInstance.resize();
        tmaChartInstance.update();
      } else {
        initTMAChart();
      }
    }, 120);
  }
}

function initViewRouting() {
  const hash = window.location.hash.replace('#', '').trim();
  if (hash) {
    switchPublicView(hash);
  }

  window.addEventListener('hashchange', () => {
    const newHash = window.location.hash.replace('#', '').trim();
    if (newHash) {
      switchPublicView(newHash);
    }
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

/**
 * ------------------------------------------------------------------------------
 * 2. HERO BANNER & AUTO-SLIDER (MAKSIMAL 5 FOTO, ROTASI 2 DETIK)
 * ------------------------------------------------------------------------------
 */
function renderHeroContent() {
  const h = currentPSDAData.hero;
  if (!h) return;

  const heroBadge = document.getElementById('heroBadge');
  const heroTagline = document.getElementById('heroTagline');
  const heroDeskripsi = document.getElementById('heroDeskripsi');

  if (heroBadge) heroBadge.textContent = h.badge;
  if (heroTagline) heroTagline.textContent = h.tagline;
  if (heroDeskripsi) heroDeskripsi.textContent = h.deskripsi;
}

function initHeroSlider() {
  const container = document.getElementById('heroSliderContainer');
  if (!container || !currentPSDAData.hero || !currentPSDAData.hero.sliderImages) return;

  container.innerHTML = '';
  // Batasi maksimal 5 foto
  const images = currentPSDAData.hero.sliderImages.slice(0, 5);
  if (images.length === 0) return;

  images.forEach((item, index) => {
    const slide = document.createElement('div');
    slide.className = `hero-slide ${index === 0 ? 'active' : ''}`;
    slide.innerHTML = `
      <img src="${item.url}" alt="${item.judul}" class="w-full h-full object-cover" onerror="handleImgError(this)">
      <div class="absolute bottom-8 right-8 hidden md:block bg-black/60 backdrop-blur-md px-4 py-2.5 rounded-2xl border border-white/10 text-white max-w-sm">
        <p class="text-xs font-bold text-jabar-gold">${item.judul}</p>
        <p class="text-[11px] text-slate-300 mt-0.5">${item.keterangan || ''}</p>
      </div>
    `;
    container.appendChild(slide);
  });

  currentHeroSlideIndex = 0;

  const dots = document.getElementById('heroSlideIndicators');
  if (dots) {
    dots.innerHTML = '';
    images.forEach((_, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.setAttribute('aria-label', `Foto ${i + 1}`);
      b.className = `h-2.5 rounded-full transition-all ${i === 0 ? 'w-6 bg-jabar-gold' : 'w-2.5 bg-white/60'}`;
      b.onclick = () => { setHeroSlide(i); startHeroAutoSlide(); };
      dots.appendChild(b);
    });
  }

  container.onmouseenter = () => { if (heroSlideTimer) clearInterval(heroSlideTimer); };
  container.onmouseleave = () => startHeroAutoSlide();
  startHeroAutoSlide();
}

function setHeroSlide(index) {
  const container = document.getElementById('heroSliderContainer');
  if (!container) return;
  const slides = container.querySelectorAll('.hero-slide');
  if (!slides.length || index >= slides.length) return;
  slides[currentHeroSlideIndex].classList.remove('active');
  currentHeroSlideIndex = index;
  slides[currentHeroSlideIndex].classList.add('active');
  const dots = document.querySelectorAll('#heroSlideIndicators button');
  dots.forEach((d, i) => {
    d.className = `h-2.5 rounded-full transition-all ${i === index ? 'w-6 bg-jabar-gold' : 'w-2.5 bg-white/60'}`;
  });
}

function startHeroAutoSlide() {
  if (heroSlideTimer) clearInterval(heroSlideTimer);
  heroSlideTimer = setInterval(() => {
    const container = document.getElementById('heroSliderContainer');
    const slides = container ? container.querySelectorAll('.hero-slide') : [];
    if (slides.length < 2) return;
    setHeroSlide((currentHeroSlideIndex + 1) % slides.length);
  }, 4500);
}

// Gambar pengganti agar tidak pernah tampil ikon gambar rusak
const FALLBACK_IMG_SVG = 'data:image/svg+xml;utf8,' + encodeURIComponent(
  '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450"><rect width="800" height="450" fill="#e2e8f0"/><text x="400" y="230" font-family="Arial" font-size="28" fill="#64748b" text-anchor="middle">UPTD PSDA CILCIS</text></svg>'
);

function handleImgError(img) {
  if (!img || img.dataset.fallbackApplied) return;
  img.dataset.fallbackApplied = '1';
  img.src = FALLBACK_IMG_SVG;
}

/**
 * ------------------------------------------------------------------------------
 * 3. EFEK ANIMASI PARTIKEL AIR (CANVAS)
 * ------------------------------------------------------------------------------
 */
function initWaterParticleCanvas() {
  const canvas = document.getElementById('particleCanvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');

  let width = (canvas.width = canvas.parentElement.offsetWidth);
  let height = (canvas.height = canvas.parentElement.offsetHeight);

  window.addEventListener('resize', () => {
    if (!canvas.parentElement) return;
    width = canvas.width = canvas.parentElement.offsetWidth;
    height = canvas.height = canvas.parentElement.offsetHeight;
  });

  const bubbles = [];
  const bubbleCount = 40;

  for (let i = 0; i < bubbleCount; i++) {
    bubbles.push({
      x: Math.random() * width,
      y: Math.random() * height,
      radius: Math.random() * 3 + 1,
      speedY: Math.random() * 0.8 + 0.3,
      alpha: Math.random() * 0.4 + 0.1
    });
  }

  function animateParticles() {
    ctx.clearRect(0, 0, width, height);

    bubbles.forEach((b) => {
      b.y -= b.speedY;
      b.x += Math.sin(b.y * 0.02) * 0.4;

      if (b.y < -10) {
        b.y = height + 10;
        b.x = Math.random() * width;
      }

      ctx.beginPath();
      ctx.arc(b.x, b.y, b.radius, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(125, 211, 252, ${b.alpha})`;
      ctx.fill();
    });

    requestAnimationFrame(animateParticles);
  }

  animateParticles();
}

/**
 * ------------------------------------------------------------------------------
 * 4. RENDER REAL-TIME MONITORING TINGGI MUKA AIR (TMA)
 * ------------------------------------------------------------------------------
 */
function renderTMACards() {
  const container = document.getElementById('tmaCardsGrid');
  if (!container || !currentPSDAData.monitoringTMA) return;

  container.innerHTML = '';

  currentPSDAData.monitoringTMA.forEach((pos) => {
    const statusMeta = hitungStatusTMA(pos.tinggi, pos.ambang);

    // Persentase indikator gauge
    const maxGauge = pos.ambang.siaga1 ? pos.ambang.siaga1 + 50 : 250;
    const persentase = Math.min(100, Math.round((pos.tinggi / maxGauge) * 100));

    const kodeStasiun = pos.kodeStasiun || `AWLR-${(pos.id || 'POS').toUpperCase()}`;
    const debitAir = typeof pos.debit !== 'undefined' ? `${pos.debit} m³/dtk` : '-';

    const card = document.createElement('div');
    card.className = `glass-panel rounded-3xl p-6 sm:p-8 border ${statusMeta.border} shadow-lg transition-all hover:shadow-2xl relative overflow-hidden`;

    card.innerHTML = `
      <!-- Status Badge Top -->
      <div class="flex items-start justify-between gap-2 pb-4 border-b border-slate-100">
        <div>
          <div class="flex flex-wrap items-center gap-1.5">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">${pos.sungai}</span>
            <span class="text-[9px] font-mono font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md border border-slate-200">${kodeStasiun}</span>
          </div>
          <h3 class="text-xl sm:text-2xl font-black text-jabar-navy mt-1">${pos.namaPos}</h3>
        </div>
        <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full ${statusMeta.bg} ${statusMeta.badgeColor} text-xs font-black uppercase tracking-wider flex-shrink-0">
          <span class="w-2 h-2 rounded-full ${statusMeta.indicator}"></span>
          <span>${pos.status}</span>
        </div>
      </div>

      <!-- Main Elevation Gauge Display -->
      <div class="py-6 flex items-baseline justify-between gap-4">
        <div>
          <p class="text-xs font-bold text-slate-400 uppercase">Tinggi Muka Air (TMA)</p>
          <div class="flex items-baseline gap-2 mt-1">
            <span class="text-5xl sm:text-6xl font-black ${statusMeta.textColor} tracking-tight">${pos.tinggi}</span>
            <span class="text-xl font-bold text-slate-500">cm</span>
          </div>
          <p class="text-[11px] font-semibold text-slate-500 mt-1">
            Estimasi Debit: <span class="font-bold text-jabar-navy">${debitAir}</span>
          </p>
        </div>

        <!-- Mini Weather & Telemetry Info -->
        <div class="text-right text-xs space-y-1.5">
          <p class="font-bold text-slate-700 flex items-center justify-end gap-1">
            <i class="ph-bold ph-cloud-sun text-sky-500"></i>
            <span>${pos.kondisiCuaca || 'Berawan'}</span>
          </p>
          <p class="text-[11px] text-slate-500">Unit: <span class="font-semibold text-slate-800">${pos.petugasPiket || 'Telemetri AWLR'}</span></p>
          ${pos.koordinatPos ? `<p class="text-[10px] font-mono text-slate-400"><i class="ph-fill ph-map-pin text-rose-500"></i> ${pos.koordinatPos}</p>` : ''}
        </div>
      </div>

      <!-- Progress Meter Bar -->
      <div class="space-y-1.5">
        <div class="flex justify-between text-[11px] font-semibold text-slate-500">
          <span>Level Tampungan: ${persentase}%</span>
          <span>Batas Siaga 4: ${pos.ambang.siaga4} cm | Siaga 1: ${pos.ambang.siaga1} cm</span>
        </div>
        <div class="w-full h-3 rounded-full bg-slate-100 overflow-hidden p-0.5 border border-slate-200">
          <div class="h-full rounded-full transition-all duration-700 ${statusMeta.barColor}" style="width: ${persentase}%"></div>
        </div>
      </div>

      <!-- Card Footer: Last Update -->
      <div class="mt-6 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] text-slate-400">
        <span class="flex items-center gap-1.5 text-sky-600 font-bold">
          <i class="ph-bold ph-broadcast text-sky-500"></i>
          <span>Pos Telemetri AWLR</span>
        </span>
        <span>Update: <strong class="text-slate-600">${formatTanggalIndo(pos.lastUpdate)}</strong></span>
      </div>
    `;

    container.appendChild(card);
  });

  renderBerandaTMAMini();
}

function renderBerandaTMAMini() {
  const grid = document.getElementById('berandaTMAMiniGrid');
  if (!grid || !currentPSDAData.monitoringTMA) return;
  grid.innerHTML = '';
  currentPSDAData.monitoringTMA.forEach((pos) => {
    const st = hitungStatusTMA(pos.tinggi, pos.ambang);
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.onclick = () => switchPublicView('tma');
    btn.className = `text-left p-4 rounded-2xl bg-white border ${st.border} shadow-sm hover:shadow-md transition-all`;
    btn.innerHTML = `
      <p class="text-[11px] font-bold text-slate-500 truncate">${pos.namaPos}</p>
      <p class="mt-1 text-2xl font-black ${st.textColor}">${pos.tinggi} <span class="text-xs font-bold text-slate-400">cm</span></p>
      <span class="mt-1 inline-block text-[10px] font-black px-2 py-0.5 rounded-full ${st.bg} ${st.badgeColor}">${pos.status}</span>`;
    grid.appendChild(btn);
  });
}

async function refreshTMADataManual() {
  showToast('Menghubungi server telemetri resmi BBWS Ciliwung Cisadane & DSDA...', 'info');
  const syncRes = await syncOfficialTMAApi(true);
  if (syncRes.ok && syncRes.data && syncRes.data.monitoringTMA) {
    currentPSDAData = syncRes.data;
    renderTMACards();
    updateTMAChart();
    showToast(syncRes.message || 'Data TMA resmi berhasil disinkronkan!', 'success');
    return;
  }

  const freshData = await fetchPSDAData();
  if (freshData && freshData.monitoringTMA && freshData.monitoringTMA.length) {
    currentPSDAData = freshData;
    renderTMACards();
    updateTMAChart();
    showToast('Data TMA berhasil disegarkan dari server!', 'info');
  }
}

/**
 * ------------------------------------------------------------------------------
 * 5. CHART.JS VISUALISASI HISTORIS TMA MODERN & SMOOTH (4 POS, GRADIENT, CROSSHAIR)
 * ------------------------------------------------------------------------------
 */
const TMA_CHART_PALETTE = [
  { border: '#0ea5e9', top: 'rgba(14, 165, 233, 0.32)', bottom: 'rgba(14, 165, 233, 0.0)' },
  { border: '#10b981', top: 'rgba(16, 185, 129, 0.28)', bottom: 'rgba(16, 185, 129, 0.0)' },
  { border: '#f59e0b', top: 'rgba(245, 158, 11, 0.28)', bottom: 'rgba(245, 158, 11, 0.0)' },
  { border: '#8b5cf6', top: 'rgba(139, 92, 246, 0.28)', bottom: 'rgba(139, 92, 246, 0.0)' }
];

// Plugin kustom Chart.js: Garis Crosshair Vertikal + Garis Batas Ambang Siaga 4
const tmaModernOverlayPlugin = {
  id: 'tmaModernOverlay',
  afterDraw(chart) {
    const { ctx, chartArea, scales } = chart;
    if (!chartArea || !scales.y) return;

    // 1. Garis putus-putus Ambang Siaga 4 untuk pos pertama yang sedang aktif/terlihat
    const posList = (currentPSDAData && currentPSDAData.monitoringTMA) || [];
    let activePos = null;
    for (let i = 0; i < posList.length; i++) {
      if (chart.isDatasetVisible(i)) {
        activePos = posList[i];
        break;
      }
    }

    if (activePos && activePos.ambang && activePos.ambang.siaga4) {
      const siaga4Val = activePos.ambang.siaga4;
      const yPos = scales.y.getPixelForValue(siaga4Val);
      if (yPos >= chartArea.top && yPos <= chartArea.bottom) {
        ctx.save();
        ctx.beginPath();
        ctx.setLineDash([6, 4]);
        ctx.lineWidth = 1.5;
        ctx.strokeStyle = 'rgba(239, 68, 68, 0.65)';
        ctx.moveTo(chartArea.left, yPos);
        ctx.lineTo(chartArea.right, yPos);
        ctx.stroke();

        // Label Ambang Siaga 4
        const labelText = `Batas Siaga 4 (${activePos.namaPos}): ${siaga4Val} cm`;
        ctx.font = '700 10px "Plus Jakarta Sans", sans-serif';
        const textWidth = ctx.measureText(labelText).width;
        const boxX = chartArea.right - textWidth - 16;
        const boxY = Math.max(chartArea.top + 4, yPos - 20);

        ctx.fillStyle = 'rgba(254, 242, 242, 0.92)';
        ctx.strokeStyle = 'rgba(252, 165, 165, 0.9)';
        ctx.setLineDash([]);
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.roundRect(boxX, boxY, textWidth + 12, 17, 6);
        ctx.fill();
        ctx.stroke();

        ctx.fillStyle = '#dc2626';
        ctx.fillText(labelText, boxX + 6, boxY + 12);
        ctx.restore();
      }
    }

    // 2. Garis Crosshair Vertikal saat kursor diarahkan (hover)
    const activeElements = chart.tooltip && chart.tooltip.getActiveElements ? chart.tooltip.getActiveElements() : [];
    if (activeElements.length > 0) {
      const x = activeElements[0].element.x;
      ctx.save();
      ctx.beginPath();
      ctx.setLineDash([4, 4]);
      ctx.lineWidth = 1.5;
      ctx.strokeStyle = 'rgba(15, 43, 92, 0.35)';
      ctx.moveTo(x, chartArea.top);
      ctx.lineTo(x, chartArea.bottom);
      ctx.stroke();
      ctx.restore();
    }
  }
};

function buildTMADatasets(ctx) {
  const posList = (currentPSDAData && currentPSDAData.monitoringTMA) || [];
  return posList.map((pos, idx) => {
    const pal = TMA_CHART_PALETTE[idx % TMA_CHART_PALETTE.length];
    const grad = ctx.createLinearGradient(0, 0, 0, 340);
    grad.addColorStop(0, pal.top);
    grad.addColorStop(1, pal.bottom);

    return {
      label: pos.namaPos,
      data: pos.histori || [],
      borderColor: pal.border,
      backgroundColor: grad,
      fill: true,
      cubicInterpolationMode: 'monotone',
      tension: 0.42,
      borderWidth: 3,
      pointRadius: 0,
      pointHoverRadius: 7,
      pointHoverBackgroundColor: pal.border,
      pointHoverBorderColor: '#ffffff',
      pointHoverBorderWidth: 3,
      pointHitRadius: 20
    };
  });
}

function initTMAChart() {
  const canvas = document.getElementById('tmaChartCanvas');
  if (!canvas || !currentPSDAData.monitoringTMA || !currentPSDAData.monitoringTMA.length) return;

  const firstPos = currentPSDAData.monitoringTMA[0];
  const labels = (firstPos && firstPos.historiWaktu) || ['12:00', '13:00', '14:00', '15:00', '16:00', 'Sekarang'];
  const ctx = canvas.getContext('2d');

  if (tmaChartInstance) {
    tmaChartInstance.destroy();
  }

  tmaChartInstance = new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: buildTMADatasets(ctx)
    },
    plugins: [tmaModernOverlayPlugin],
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: {
        mode: 'index',
        intersect: false
      },
      animation: {
        duration: 1100,
        easing: 'easeOutQuart'
      },
      transitions: {
        active: {
          animation: { duration: 250 }
        }
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: 'rgba(7, 25, 56, 0.94)',
          titleColor: '#f8fafc',
          bodyColor: '#e2e8f0',
          borderColor: 'rgba(212, 175, 55, 0.45)',
          borderWidth: 1,
          titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: '800' },
          bodyFont: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
          padding: 12,
          cornerRadius: 14,
          boxPadding: 6,
          usePointStyle: true,
          callbacks: {
            title: function (items) {
              return items.length ? `Jam Pantauan: ${items[0].label} WIB` : '';
            },
            label: function (ctxItem) {
              const pos = currentPSDAData.monitoringTMA[ctxItem.datasetIndex];
              const val = ctxItem.raw;
              const st = pos ? hitungStatusTMA(val, pos.ambang).text : 'Normal';
              return ` ${ctxItem.dataset.label}: ${val} cm (${st})`;
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          suggestedMax: 350,
          border: { display: false },
          grid: {
            color: 'rgba(226, 232, 240, 0.75)',
            drawTicks: false
          },
          ticks: {
            padding: 10,
            color: '#64748b',
            font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
            callback: (v) => v + ' cm'
          }
        },
        x: {
          border: { display: false },
          grid: { display: false },
          ticks: {
            padding: 8,
            color: '#64748b',
            font: { family: 'Plus Jakarta Sans', size: 11, weight: '700' }
          }
        }
      }
    }
  });

  renderTMAChartLegend();
}

function renderTMAChartLegend() {
  const legendContainer = document.getElementById('tmaChartLegend');
  if (!legendContainer || !currentPSDAData.monitoringTMA) return;

  legendContainer.innerHTML = '';

  currentPSDAData.monitoringTMA.forEach((pos, idx) => {
    const pal = TMA_CHART_PALETTE[idx % TMA_CHART_PALETTE.length];
    const isVisible = tmaChartInstance ? tmaChartInstance.isDatasetVisible(idx) : true;

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = `chart-chip ${isVisible ? '' : 'inactive'}`;
    btn.innerHTML = `
      <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background-color: ${pal.border}"></span>
      <span>${pos.namaPos}</span>
      <span class="font-mono text-[10px] text-slate-400">(${pos.tinggi} cm)</span>
    `;
    btn.onclick = () => toggleTMADataset(idx);
    legendContainer.appendChild(btn);
  });
}

function toggleTMADataset(idx) {
  if (!tmaChartInstance) return;
  const isVisible = tmaChartInstance.isDatasetVisible(idx);
  tmaChartInstance.setDatasetVisibility(idx, !isVisible);
  tmaChartInstance.update();
  renderTMAChartLegend();
}

function updateTMAChart() {
  const canvas = document.getElementById('tmaChartCanvas');
  if (!tmaChartInstance || !canvas) {
    initTMAChart();
    return;
  }

  const posList = currentPSDAData.monitoringTMA || [];
  if (posList.length !== tmaChartInstance.data.datasets.length) {
    initTMAChart();
    return;
  }

  if (posList[0] && posList[0].historiWaktu) {
    tmaChartInstance.data.labels = posList[0].historiWaktu;
  }

  posList.forEach((pos, idx) => {
    if (tmaChartInstance.data.datasets[idx]) {
      tmaChartInstance.data.datasets[idx].data = pos.histori || [];
      tmaChartInstance.data.datasets[idx].label = pos.namaPos;
    }
  });

  tmaChartInstance.update();
  renderTMAChartLegend();
}

/**
 * ------------------------------------------------------------------------------
 * 6. SLIDER FOTO FASILITAS KANTOR DI PROFIL (ROTASI 2 DETIK)
 * ------------------------------------------------------------------------------
 */
function initProfilSlider() {
  const container = document.getElementById('profilSliderContainer');
  const indicators = document.getElementById('profilSlideIndicators');
  const titleEl = document.getElementById('profilSlideTitle');
  const descEl = document.getElementById('profilSlideDesc');

  if (!container || !currentPSDAData.profil || !currentPSDAData.profil.sliderImages) return;

  const images = currentPSDAData.profil.sliderImages;
  if (images.length === 0) return;

  container.innerHTML = '';
  if (indicators) indicators.innerHTML = '';

  images.forEach((item, index) => {
    // Slide Item
    const slide = document.createElement('div');
    slide.className = `profil-slide ${index === 0 ? 'active' : ''}`;
    slide.innerHTML = `<img src="${item.url}" alt="${item.judul}" class="w-full h-full object-cover" onerror="handleImgError(this)">`;
    container.appendChild(slide);

    // Indicator Dot
    if (indicators) {
      const dot = document.createElement('button');
      dot.className = `w-2.5 h-2.5 rounded-full transition-all ${index === 0 ? 'bg-jabar-gold w-6' : 'bg-white/50'}`;
      dot.onclick = () => setProfilSlide(index);
      indicators.appendChild(dot);
    }
  });

  currentProfilSlideIndex = 0;
  if (titleEl) titleEl.textContent = images[0].judul;
  if (descEl) descEl.textContent = images[0].keterangan || '';

  // Rotasi halus setiap 2 DETIK (2000ms)
  if (profilSlideTimer) clearInterval(profilSlideTimer);
  profilSlideTimer = setInterval(() => {
    const slides = container.querySelectorAll('.profil-slide');
    if (!slides.length) return;
    setProfilSlide((currentProfilSlideIndex + 1) % slides.length);
  }, 4500);
}

function setProfilSlide(index) {
  const container = document.getElementById('profilSliderContainer');
  const indicators = document.getElementById('profilSlideIndicators');
  const titleEl = document.getElementById('profilSlideTitle');
  const descEl = document.getElementById('profilSlideDesc');

  if (!container || !currentPSDAData.profil.sliderImages) return;
  const images = currentPSDAData.profil.sliderImages;
  const slides = container.querySelectorAll('.profil-slide');
  if (!slides.length || index >= slides.length) return;

  slides[currentProfilSlideIndex].classList.remove('active');
  currentProfilSlideIndex = index;
  slides[currentProfilSlideIndex].classList.add('active');

  if (titleEl) titleEl.textContent = images[index].judul;
  if (descEl) descEl.textContent = images[index].keterangan || '';

  if (indicators) {
    const dots = indicators.querySelectorAll('button');
    dots.forEach((d, i) => {
      if (i === index) {
        d.className = 'w-6 h-2.5 rounded-full bg-jabar-gold transition-all';
      } else {
        d.className = 'w-2.5 h-2.5 rounded-full bg-white/50 transition-all';
      }
    });
  }
}

/**
 * ------------------------------------------------------------------------------
 * 7. PROFIL TEKS & CAROUSEL PEGAWAI BERGULIR HALUS (ROTASI 2 DETIK)
 * ------------------------------------------------------------------------------
 */
function renderProfilOrganisasi() {
  const p = currentPSDAData.profil;
  if (!p) return;

  const profilVisi = document.getElementById('profilVisi');
  const profilDeskripsi = document.getElementById('profilDeskripsi');
  const profilTugasPokok = document.getElementById('profilTugasPokok');
  const profilMisiList = document.getElementById('profilMisiList');
  const totalBadge = document.getElementById('totalPegawaiBadge');

  if (profilVisi) profilVisi.textContent = `"${p.visi}"`;
  if (profilDeskripsi) profilDeskripsi.textContent = p.deskripsi;
  if (profilTugasPokok) profilTugasPokok.textContent = p.tugasPokok;

  if (profilMisiList && p.misi) {
    profilMisiList.innerHTML = '';
    p.misi.forEach((m) => {
      const li = document.createElement('li');
      li.className = 'flex items-start gap-2';
      li.innerHTML = `<i class="ph-bold ph-check-circle text-emerald-500 mt-0.5 flex-shrink-0"></i><span>${m}</span>`;
      profilMisiList.appendChild(li);
    });
  }

  if (totalBadge && p.pegawai) {
    totalBadge.textContent = p.pegawai.length;
  }

  const fungsiList = document.getElementById('profilFungsiList');
  if (fungsiList) {
    fungsiList.innerHTML = '';
    (p.fungsi || []).forEach((f, i) => {
      const li = document.createElement('li');
      li.className = 'flex items-start gap-2 p-3 rounded-2xl bg-slate-50 border border-slate-200';
      li.innerHTML = `<span class="w-5 h-5 rounded-full bg-jabar-navy text-jabar-gold text-[10px] font-black flex items-center justify-center flex-shrink-0">${i + 1}</span><span>${f}</span>`;
      fungsiList.appendChild(li);
    });
  }
}

function initPegawaiSlider() {
  const track = document.getElementById('pegawaiSliderTrack');
  const viewport = document.getElementById('pegawaiSliderViewport');
  if (!track || !currentPSDAData.profil || !currentPSDAData.profil.pegawai) return;

  const pegawaiList = currentPSDAData.profil.pegawai;
  const navControls = document.getElementById('pegawaiNavControls');
  const totalBadgeEl = document.getElementById('totalPegawaiBadge');

  if (pegawaiList.length === 0) {
    // Belum ada data pejabat definitif: tampilkan struktur jabatan resmi tanpa nama fiktif
    if (pegawaiSlideTimer) clearInterval(pegawaiSlideTimer);
    if (navControls) navControls.classList.add('hidden');
    track.style.transform = 'none';
    track.className = 'pegawai-slider-track grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4';
    const units = [
      ['ph-user-circle', 'Kepala UPTD PSDA WS Ciliwung - Cisadane', 'Pimpinan unit pelaksana teknis'],
      ['ph-folder-open', 'Subbagian Tata Usaha', 'Administrasi, kepegawaian, dan keuangan'],
      ['ph-flask', 'Kelompok Jabatan Fungsional', 'Hidrologi, operasi, dan pemeliharaan'],
      ['ph-map-pin', 'Satpel Cimanceuri - Cisadane', 'Satuan Pelayanan wilayah barat'],
      ['ph-map-pin', 'Satpel Kaliangke - Pasanggrahan', 'Satuan Pelayanan wilayah tengah'],
      ['ph-map-pin', 'Satpel Ciliwung dan Cikarang - Bekasi', 'Satuan Pelayanan wilayah timur']
    ];
    track.innerHTML = units.map(([icon, nama, ket]) => `
      <div class="glass-panel rounded-3xl p-5 border border-slate-200/80 bg-white flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-jabar-navy text-jabar-gold flex items-center justify-center text-2xl flex-shrink-0"><i class="ph-bold ${icon}"></i></div>
        <div class="min-w-0">
          <h4 class="text-xs font-black text-jabar-navy">${nama}</h4>
          <p class="text-[11px] text-slate-500 mt-0.5">${ket}</p>
        </div>
      </div>`).join('') +
      '<p class="col-span-full text-[11px] text-slate-400 text-center pt-2">Data pejabat definitif diperbarui melalui administrasi kepegawaian resmi.</p>';
    if (totalBadgeEl) totalBadgeEl.textContent = 'Struktur UPTD';
    return;
  }

  if (navControls) navControls.classList.remove('hidden');
  track.className = 'pegawai-slider-track flex transition-transform duration-700 ease-in-out';
  track.innerHTML = '';

  pegawaiList.forEach((peg) => {
    const cardWrapper = document.createElement('div');
    cardWrapper.className = 'pegawai-slide-card';
    cardWrapper.innerHTML = `
      <div class="glass-panel rounded-3xl p-5 border border-slate-200/80 hover:shadow-xl transition-all flex items-center gap-4 group bg-white h-full">
        <img src="${peg.foto}" alt="${peg.nama}" class="w-16 h-16 rounded-2xl object-cover ring-2 ring-slate-100 group-hover:ring-sky-500 transition-all flex-shrink-0" onerror="handleImgError(this)">
        <div class="overflow-hidden">
          <span class="text-[9px] font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-md uppercase tracking-wider">${peg.bidang || 'Aparatur'}</span>
          <h4 class="text-xs font-black text-slate-800 truncate mt-1">${peg.nama}</h4>
          <p class="text-[11px] font-bold text-sky-600 truncate">${peg.jabatan}</p>
          <p class="text-[10px] text-slate-400 font-mono mt-0.5">NIP: ${peg.nip}</p>
        </div>
      </div>
    `;
    track.appendChild(cardWrapper);
  });

  currentPegawaiSlideIndex = 0;
  updatePegawaiTrackPosition();

  // Rotasi bergulir halus otomatis setiap 2 DETIK (2000ms)
  startPegawaiAutoSlide();

  // Pause on hover
  if (viewport) {
    viewport.onmouseenter = () => {
      if (pegawaiSlideTimer) clearInterval(pegawaiSlideTimer);
    };
    viewport.onmouseleave = () => {
      startPegawaiAutoSlide();
    };
  }
}

function startPegawaiAutoSlide() {
  if (pegawaiSlideTimer) clearInterval(pegawaiSlideTimer);
  pegawaiSlideTimer = setInterval(() => {
    nextPegawaiSlide();
  }, 2000);
}

function getMaxPegawaiSlideIndex() {
  const pegawaiList = currentPSDAData.profil ? currentPSDAData.profil.pegawai || [] : [];
  let visibleCount = 1;
  if (window.innerWidth >= 1024) {
    visibleCount = 3;
  } else if (window.innerWidth >= 640) {
    visibleCount = 2;
  }
  return Math.max(0, pegawaiList.length - visibleCount);
}

function nextPegawaiSlide() {
  const maxIndex = getMaxPegawaiSlideIndex();
  if (currentPegawaiSlideIndex >= maxIndex) {
    currentPegawaiSlideIndex = 0;
  } else {
    currentPegawaiSlideIndex++;
  }
  updatePegawaiTrackPosition();
}

function prevPegawaiSlide() {
  const maxIndex = getMaxPegawaiSlideIndex();
  if (currentPegawaiSlideIndex <= 0) {
    currentPegawaiSlideIndex = maxIndex;
  } else {
    currentPegawaiSlideIndex--;
  }
  updatePegawaiTrackPosition();
}

function updatePegawaiTrackPosition() {
  const track = document.getElementById('pegawaiSliderTrack');
  if (!track) return;

  let slideWidthPercent = 100;
  if (window.innerWidth >= 1024) {
    slideWidthPercent = 33.333333;
  } else if (window.innerWidth >= 640) {
    slideWidthPercent = 50;
  }

  const offset = currentPegawaiSlideIndex * slideWidthPercent;
  track.style.transform = `translateX(-${offset}%)`;
}

window.addEventListener('resize', () => {
  updatePegawaiTrackPosition();
});

/**
 * ------------------------------------------------------------------------------
 * 8. RENDER WILAYAH SATUAN PELAYANAN (SATPEL)
 * ------------------------------------------------------------------------------
 */
function renderWilayahLayanan() {
  const container = document.getElementById('satpelGridContainer');
  if (!container || !currentPSDAData.wilayahLayanan) return;

  container.innerHTML = '';
  currentPSDAData.wilayahLayanan.forEach((sp) => {
    const card = document.createElement('div');
    card.className = 'glass-panel rounded-3xl p-6 border border-slate-200/80 hover:border-jabar-gold/60 hover:shadow-xl transition-all space-y-4 group cursor-pointer';
    card.onclick = () => openSatpelDetailModal(sp.id);
    card.innerHTML = `
      <div class="flex items-center justify-between">
        <span class="text-[10px] font-black tracking-widest text-jabar-gold bg-jabar-dark px-3 py-1 rounded-lg">
          ${sp.kode}
        </span>
        <span class="text-xs text-slate-400 font-semibold">${sp.panjangSungai}</span>
      </div>

      <div class="space-y-1">
        <h4 class="text-base font-black text-jabar-navy group-hover:text-sky-600 transition-colors">
          ${sp.nama}
        </h4>
        <p class="text-xs text-slate-500 line-clamp-2">${sp.cakupan}</p>
      </div>

      <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 text-center">
        <div class="bg-slate-50 p-2 rounded-xl">
          <p class="text-xs font-black text-slate-800">${sp.jumlahPos} Pos</p>
          <p class="text-[9px] text-slate-400">Pos Duga Air</p>
        </div>
        <div class="bg-slate-50 p-2 rounded-xl">
          <p class="text-xs font-black text-slate-800">${sp.luasIrigasi}</p>
          <p class="text-[9px] text-slate-400">Daerah Irigasi</p>
        </div>
      </div>

      <div class="pt-2 flex items-center justify-between text-xs font-bold text-sky-600 group-hover:text-sky-700">
        <span>Lihat Detail Satpel</span>
        <i class="ph-bold ph-arrow-right"></i>
      </div>
    `;
    container.appendChild(card);
  });
}

function openSatpelDetailModal(spId) {
  const sp = currentPSDAData.wilayahLayanan.find((item) => item.id === spId);
  if (!sp) return;

  const modal = document.getElementById('modalSatpelDetail');
  document.getElementById('satpelDetailNama').textContent = sp.nama;
  document.getElementById('satpelDetailKode').textContent = `Kode Satuan: ${sp.kode}`;
  document.getElementById('satpelDetailCakupan').textContent = sp.cakupan;
  document.getElementById('satpelDetailLuas').textContent = sp.luasIrigasi;
  document.getElementById('satpelDetailSungai').textContent = sp.panjangSungai;
  document.getElementById('satpelDetailKoordinator').textContent = sp.koordinator || 'Koordinator Satpel Wilayah';
  document.getElementById('satpelDetailAlamat').textContent = sp.alamatKantor || 'Kantor Satpel WS Ciliwung Cisadane';

  const setT = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
  setT('satpelDetailDeskripsi', sp.deskripsi || '');
  setT('satpelDetailPos', `${sp.jumlahPos || 0} Pos AWLR`);
  const sungaiEl = document.getElementById('satpelDetailSungaiUtama');
  if (sungaiEl) {
    sungaiEl.innerHTML = '';
    (sp.sungaiUtama || []).forEach((n) => {
      const c = document.createElement('span');
      c.className = 'px-2.5 py-1 rounded-full bg-sky-50 border border-sky-200 text-sky-700 text-[11px] font-bold';
      c.textContent = n;
      sungaiEl.appendChild(c);
    });
  }
  const infraEl = document.getElementById('satpelDetailInfrastruktur');
  if (infraEl) {
    infraEl.innerHTML = '';
    (sp.infrastruktur || []).forEach((n) => {
      const li = document.createElement('li');
      li.textContent = n;
      infraEl.appendChild(li);
    });
  }
  const mapLink = document.getElementById('satpelDetailMapLink');
  if (mapLink) {
    if (sp.koordinat) {
      mapLink.href = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(sp.koordinat)}`;
      mapLink.classList.remove('hidden');
    } else {
      mapLink.classList.add('hidden');
    }
  }

  modal.classList.remove('hidden');
  document.body.classList.add('overflow-hidden');
}

function closeSatpelDetailModal() {
  const modal = document.getElementById('modalSatpelDetail');
  if (modal) {
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }
}

/**
 * ------------------------------------------------------------------------------
 * 9. RENDER BERITA PUBLIKASI
 * ------------------------------------------------------------------------------
 */
let beritaActiveCategory = 'Semua';
let currentBeritaDetail = null;

function renderBeritaCategoryChips() {
  const box = document.getElementById('beritaCategoryChips');
  if (!box) return;
  const cats = ['Semua', ...new Set((currentPSDAData.berita || []).map((b) => b.kategori || 'Publikasi'))];
  box.innerHTML = '';
  cats.forEach((c) => {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = `berita-chip ${c === beritaActiveCategory ? 'active' : ''}`;
    b.textContent = c;
    b.onclick = () => { beritaActiveCategory = c; renderBeritaCategoryChips(); filterBeritaPublik(); };
    box.appendChild(b);
  });
}

function filterBeritaPublik() {
  const mainGrid = document.getElementById('beritaGridContainer');
  if (!mainGrid || !currentPSDAData.berita) return;
  const q = ((document.getElementById('beritaSearchInput') || {}).value || '').trim().toLowerCase();
  const list = currentPSDAData.berita.filter((b) => {
    const catOk = beritaActiveCategory === 'Semua' || (b.kategori || 'Publikasi') === beritaActiveCategory;
    const text = `${b.judul || ''} ${b.ringkasan || ''}`.toLowerCase();
    return catOk && (!q || text.includes(q));
  });
  mainGrid.innerHTML = '';
  if (!list.length) {
    mainGrid.innerHTML = '<p class="col-span-full text-center text-sm text-slate-500 py-10">Tidak ada berita yang sesuai pencarian.</p>';
    return;
  }
  list.forEach((item) => mainGrid.appendChild(createBeritaCard(item)));
}

function openBeritaModal(id) {
  const item = (currentPSDAData.berita || []).find((b) => String(b.id) === String(id));
  if (!item) return;
  currentBeritaDetail = item;
  const modal = document.getElementById('modalDetailBerita');
  if (!modal) return;
  const img = document.getElementById('detailBeritaFoto');
  img.dataset.fallbackApplied = '';
  img.src = item.foto || FALLBACK_IMG_SVG;
  img.alt = item.judul || '';
  document.getElementById('detailBeritaKategori').textContent = item.kategori || 'Publikasi';
  document.getElementById('detailBeritaMeta').textContent = `${formatTanggalIndo(item.tanggal)} • ${item.penulis || 'Humas PSDA'}`;
  document.getElementById('detailBeritaJudul').textContent = item.judul || '';
  document.getElementById('detailBeritaIsi').textContent = item.isi || item.ringkasan || '';
  modal.classList.remove('hidden');
  document.body.classList.add('overflow-hidden');
}

function closeBeritaModal() {
  const modal = document.getElementById('modalDetailBerita');
  if (modal) modal.classList.add('hidden');
  document.body.classList.remove('overflow-hidden');
}

function shareCurrentBerita() {
  if (!currentBeritaDetail) return;
  const url = `${location.origin}${location.pathname}#berita`;
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(url).then(() => showToast('Tautan berita disalin.', 'success'));
  } else {
    showToast(url, 'info');
  }
}

function renderBeritaPublik() {
  const berandaGrid = document.getElementById('berandaBeritaGrid');
  const mainGrid = document.getElementById('beritaGridContainer');
  if (!currentPSDAData.berita) return;

  const beritaList = currentPSDAData.berita;

  // Render 3 berita di Beranda
  if (berandaGrid) {
    berandaGrid.innerHTML = '';
    beritaList.slice(0, 3).forEach((item) => {
      berandaGrid.appendChild(createBeritaCard(item));
    });
  }

  // Render seluruh berita di View Berita (dengan pencarian & kategori)
  if (mainGrid) {
    renderBeritaCategoryChips();
    filterBeritaPublik();
  }
}

function createBeritaCard(item) {
  const card = document.createElement('div');
  card.className = 'glass-panel rounded-3xl overflow-hidden border border-white hover:shadow-2xl transition-all flex flex-col justify-between group bg-white shadow-sm';
  card.innerHTML = `
    <div>
      <div class="relative h-48 overflow-hidden bg-slate-100">
        <img src="${item.foto}" alt="${item.judul}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="handleImgError(this)">
        <span class="absolute top-4 left-4 bg-jabar-navy/90 backdrop-blur-md text-jabar-gold text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">
          ${item.kategori || 'Publikasi'}
        </span>
      </div>
      <div class="p-6 space-y-2.5">
        <p class="text-[10px] text-slate-400 font-mono">${formatTanggalIndo(item.tanggal)} • ${item.penulis || 'Humas PSDA'}</p>
        <h3 class="text-base font-extrabold text-jabar-navy leading-snug group-hover:text-sky-600 transition-colors line-clamp-2">
          ${item.judul}
        </h3>
        <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">
          ${item.ringkasan}
        </p>
      </div>
    </div>

    <div class="px-6 pb-6 pt-2 border-t border-slate-50">
      <button onclick="openBeritaModal('${item.id}')" class="text-xs font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1.5 transition-colors">
        <span>Baca Selengkapnya</span>
        <i class="ph-bold ph-arrow-right"></i>
      </button>
    </div>
  `;
  return card;
}

function bacaBeritaPopup(judulEnc, descEnc) {
  const judul = decodeURIComponent(judulEnc);
  const desc = decodeURIComponent(descEnc);
  alert(`[BERITA UPTD PSDA WS CILIWUNG - CISADANE]\n\n${judul}\n\n${desc}`);
}

/**
 * ------------------------------------------------------------------------------
 * 10. MODAL FORMULIR LAYANAN PUBLIK & DRAG & DROP FILE
 * ------------------------------------------------------------------------------
 */
function setSectionRequired(sectionEl, isRequired) {
  if (!sectionEl) return;
  sectionEl.querySelectorAll('input, textarea, select').forEach((el) => {
    if (isRequired) {
      el.setAttribute('required', 'required');
    } else {
      el.removeAttribute('required');
    }
  });
}

function openServiceModal(type = 'pengaduan') {
  const modal = document.getElementById('modalLayananForm');
  const typeInput = document.getElementById('serviceTypeInput');
  const title = document.getElementById('modalLayananTitle');
  const subtitle = document.getElementById('modalLayananSubtitle');
  const icon = document.getElementById('modalLayananIcon');

  const fPengaduan = document.getElementById('fieldsPengaduan');
  const fNarasumber = document.getElementById('fieldsNarasumber');
  const fPKL = document.getElementById('fieldsPKL');

  if (!modal) return;

  typeInput.value = type;
  clearUploadedFile();

  // Hide all sections & disable required on hidden sections
  fPengaduan.classList.add('hidden');
  fNarasumber.classList.add('hidden');
  fPKL.classList.add('hidden');
  setSectionRequired(fPengaduan, false);
  setSectionRequired(fNarasumber, false);
  setSectionRequired(fPKL, false);

  if (type === 'pengaduan') {
    title.textContent = 'Formulir Pengaduan / Aspirasi Kerusakan Air';
    subtitle.textContent = 'Laporkan kerusakan tanggul, saluran irigasi, atau pencemaran sungai';
    icon.className = 'w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl';
    icon.innerHTML = '<i class="ph-bold ph-megaphone"></i>';
    fPengaduan.classList.remove('hidden');
    setSectionRequired(fPengaduan, true);
  } else if (type === 'narasumber') {
    title.textContent = 'Permohonan Narasumber Teknis';
    subtitle.textContent = 'Undangan narasumber untuk seminar, FGD, atau sosialisasi SDA';
    icon.className = 'w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl';
    icon.innerHTML = '<i class="ph-bold ph-chalkboard-teacher"></i>';
    fNarasumber.classList.remove('hidden');
    setSectionRequired(fNarasumber, true);
  } else if (type === 'pkl') {
    title.textContent = 'Layanan PKL, Magang & Riset Ilmiah';
    subtitle.textContent = 'Pengajuan izin penelitian atau praktik kerja di UPTD PSDA';
    icon.className = 'w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl';
    icon.innerHTML = '<i class="ph-bold ph-student"></i>';
    fPKL.classList.remove('hidden');
    setSectionRequired(fPKL, true);
  }

  modal.classList.remove('hidden');
  document.body.classList.add('overflow-hidden');
}

function closeServiceModal() {
  const modal = document.getElementById('modalLayananForm');
  if (modal) {
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }
}

function closeBuktiLaporanModal() {
  const modal = document.getElementById('modalBuktiLaporan');
  if (modal) {
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }
}

let lastReceiptRecord = null;

function receiptFmtDate(iso) {
  const d = iso ? new Date(iso) : new Date();
  if (isNaN(d.getTime())) return '-';
  return d.toLocaleString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' }) + ' WIB';
}

function buildReceiptHtml(r) {
  const kontak = (currentPSDAData && currentPSDAData.kontak) || {};
  const alamat = kontak.alamat || 'Jl. Paledang No. 35, Bogor, Jawa Barat 16122';
  const telp = kontak.telepon || '(0251) 8355254';
  const mail = kontak.email || 'dissda@jabarprov.go.id';
  const metaLabels = {
    kategori: 'Kategori Laporan', instansi: 'Instansi / Lembaga', tanggalAcara: 'Tanggal Acara',
    nim: 'NIM / NISN', kampus: 'Asal Kampus / Sekolah', jurusan: 'Jurusan / Program Studi', periode: 'Periode Magang'
  };
  const rows = [
    ['Nomor Tiket', `<strong style="font-size:15px;letter-spacing:1px;color:#0f2b5c;">${r.tiket || '-'}</strong>`],
    ['Jenis Layanan', r.labelTipe || r.tipe || '-'],
    ['Tanggal & Waktu Pengiriman', receiptFmtDate(r.tanggal)],
    ['Status', r.status || 'Menunggu Verifikasi'],
    ['Nama Pemohon', r.nama || '-'],
    ['Nomor WhatsApp', r.kontak || '-'],
    ['Email', r.email || '-'],
    ['Lokasi / Instansi', r.lokasi || '-']
  ];
  Object.entries(r.metadata || {}).forEach(([k, v]) => {
    if (v) rows.push([metaLabels[k] || k, v]);
  });
  rows.push(['Rincian Laporan / Pengajuan', `<div style="white-space:pre-line;">${r.detail || '-'}</div>`]);
  rows.push(['Berkas Lampiran', r.lampiran ? 'Terlampir' : 'Tidak ada lampiran']);

  const tr = rows.map(([k, v], i) => `
    <tr style="background:${i % 2 ? '#f8fafc' : '#ffffff'};">
      <td style="width:32%;padding:8px 12px;border:1px solid #cbd5e1;font-weight:bold;color:#334155;vertical-align:top;">${k}</td>
      <td style="padding:8px 12px;border:1px solid #cbd5e1;color:#0f172a;vertical-align:top;">${v}</td>
    </tr>`).join('');

  return `
  <div id="buktiReceiptDoc" style="width:794px;min-height:1000px;box-sizing:border-box;padding:40px 48px;background:#ffffff;color:#0f172a;font-family:'Times New Roman',Georgia,serif;position:relative;">
    <table style="width:100%;border-collapse:collapse;">
      <tr>
        <td style="width:210px;vertical-align:middle;">
          <img src="assets/images/logo-jabar.png" style="height:70px;margin-right:6px;" alt="Jabar">
          <img src="assets/images/logo-dsda.png" style="height:60px;margin-right:6px;" alt="DSDA">
        </td>
        <td style="text-align:center;vertical-align:middle;line-height:1.3;">
          <div style="font-size:14px;font-weight:bold;">PEMERINTAH PROVINSI JAWA BARAT</div>
          <div style="font-size:15px;font-weight:bold;">DINAS SUMBER DAYA AIR</div>
          <div style="font-size:13px;font-weight:bold;">UPTD PENGELOLAAN SUMBER DAYA AIR</div>
          <div style="font-size:13px;font-weight:bold;">WILAYAH SUNGAI CILIWUNG - CISADANE</div>
          <div style="font-size:10.5px;margin-top:4px;">${alamat}</div>
          <div style="font-size:10.5px;">Telp. ${telp} &nbsp;|&nbsp; Email: ${mail}</div>
        </td>
        <td style="width:90px;text-align:right;vertical-align:middle;">
          <img src="assets/images/logo-psda.png" style="height:70px;" alt="PSDA CILCIS">
        </td>
      </tr>
    </table>
    <div style="border-top:3px solid #0f2b5c;border-bottom:1px solid #0f2b5c;height:3px;margin:8px 0 18px;"></div>

    <div style="text-align:center;margin-bottom:16px;">
      <div style="font-size:16px;font-weight:bold;text-decoration:underline;letter-spacing:1px;">BUKTI PENGIRIMAN LAYANAN PUBLIK</div>
      <div style="font-size:11px;color:#475569;margin-top:3px;">Nomor Tiket: ${r.tiket || '-'}</div>
    </div>

    <p style="font-size:12px;line-height:1.6;margin:0 0 12px;text-align:justify;">
      Dengan ini menerangkan bahwa permohonan/laporan berikut telah <strong>diterima</strong> melalui Portal Layanan Publik Online UPTD PSDA Wilayah Sungai Ciliwung - Cisadane dan akan diverifikasi oleh petugas.
    </p>

    <table style="width:100%;border-collapse:collapse;font-size:12px;font-family:Arial,Helvetica,sans-serif;">${tr}</table>

    <p style="font-size:11px;line-height:1.6;margin:16px 0 0;color:#334155;">
      Simpan dokumen ini sebagai bukti. Notifikasi persetujuan akan dikirim otomatis ke email dan nomor WhatsApp yang tercantum di atas.
    </p>

    <table style="width:100%;margin-top:26px;border-collapse:collapse;">
      <tr>
        <td style="width:55%;"></td>
        <td style="text-align:center;font-size:12px;">
          Bogor, ${receiptFmtDate(r.tanggal).replace(/, \d{2}\.\d{2} WIB$/, '')}<br>
          <strong>Admin Pelayanan</strong><br>
          <strong>UPTD PSDA WS Ciliwung - Cisadane</strong>
          <div style="height:46px;"></div>
          <span style="font-size:10px;color:#64748b;">(Dokumen dihasilkan otomatis oleh sistem)</span>
        </td>
      </tr>
    </table>

    <div style="position:absolute;left:48px;right:48px;bottom:18px;border-top:1px solid #cbd5e1;padding-top:6px;font-size:9.5px;color:#64748b;text-align:center;font-family:Arial,sans-serif;">
      Dicetak pada ${receiptFmtDate()} &bull; Portal UPTD PSDA WS Ciliwung - Cisadane
    </div>
  </div>`;
}

function showBuktiLaporanModal(recordData) {
  const modal = document.getElementById('modalBuktiLaporan');
  const preview = document.getElementById('buktiReceiptPreview');
  if (!modal || !preview || !recordData) return;
  lastReceiptRecord = recordData;
  preview.innerHTML = buildReceiptHtml(recordData);
  modal.classList.remove('hidden');
  document.body.classList.add('overflow-hidden');
}

async function downloadBuktiPdf() {
  const el = document.getElementById('buktiReceiptDoc');
  if (!el || !lastReceiptRecord) return;
  const btn = document.getElementById('btnDownloadBukti');
  const filename = `Bukti-Pengiriman-${lastReceiptRecord.tiket || 'PSDA'}.pdf`;

  if (typeof html2pdf === 'undefined') {
    // Fallback: cetak -> Simpan sebagai PDF
    const w = window.open('', '_blank');
    if (w) {
      w.document.write(`<html><head><title>${filename}</title></head><body style="margin:0">${el.outerHTML}</body></html>`);
      w.document.close();
      w.onload = () => w.print();
    }
    return;
  }

  if (btn) btn.disabled = true;
  try {
    await html2pdf().set({
      margin: 0,
      filename,
      image: { type: 'jpeg', quality: 0.98 },
      html2canvas: { scale: 2, useCORS: true, scrollY: 0, windowWidth: 794 },
      jsPDF: { unit: 'px', format: [794, 1123], orientation: 'portrait', hotfixes: ['px_scaling'] }
    }).from(el).save();
    showToast('Bukti pengiriman berhasil diunduh (PDF).', 'success');
  } catch (err) {
    showToast('Gagal membuat PDF, coba lagi.', 'error');
  } finally {
    if (btn) btn.disabled = false;
  }
}

function normalizePhoneInput(rawPhone) {
  let clean = (rawPhone || '').replace(/[^0-9]/g, '');
  if (clean.startsWith('62')) {
    clean = clean.slice(2);
  } else if (clean.startsWith('0')) {
    clean = clean.slice(1);
  }
  return '+62' + clean;
}

function setupDragAndDrop() {
  const dropZone = document.getElementById('dropZone');
  const fileInput = document.getElementById('fileUploadInput');

  if (!dropZone || !fileInput) return;

  dropZone.onclick = () => fileInput.click();

  dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.classList.add('dragover');
  });

  dropZone.addEventListener('dragleave', () => {
    dropZone.classList.remove('dragover');
  });

  dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('dragover');
    if (e.dataTransfer.files.length) {
      handleFileSelected(e.dataTransfer.files);
    }
  });
}

function handleFileSelected(files) {
  if (!files || !files.length) return;
  const file = files[0];

  // Batas 5MB
  if (file.size > 5 * 1024 * 1024) {
    showToast('Ukuran berkas melebihi 5MB!', 'error');
    return;
  }

  uploadedFileObject = file;
  const info = document.getElementById('uploadedFileInfo');
  const nameEl = document.getElementById('uploadedFileName');
  const sizeEl = document.getElementById('uploadedFileSize');

  if (info && nameEl && sizeEl) {
    info.classList.remove('hidden');
    nameEl.textContent = file.name;
    sizeEl.textContent = `(${(file.size / (1024 * 1024)).toFixed(2)} MB)`;
  }
}

function clearUploadedFile() {
  uploadedFileObject = null;
  const info = document.getElementById('uploadedFileInfo');
  const fileInput = document.getElementById('fileUploadInput');
  if (info) info.classList.add('hidden');
  if (fileInput) fileInput.value = '';
}

async function handlePublicServiceSubmit(e) {
  e.preventDefault();
  const type = document.getElementById('serviceTypeInput').value;
  const submitBtn = document.getElementById('btnSubmitService');

  let nama = '';
  let kontak = '';
  let email = '';
  let lokasi = '';
  let detail = '';

  const formData = new FormData();
  formData.append('tipe', type);

  if (type === 'pengaduan') {
    const kat = document.getElementById('pengaduanKategori').value;
    nama = document.getElementById('pengaduanNama').value.trim();
    kontak = normalizePhoneInput(document.getElementById('pengaduanKontak').value);
    email = document.getElementById('pengaduanEmail').value.trim();
    lokasi = document.getElementById('pengaduanLokasi').value.trim();
    detail = `[Kategori: ${kat}] ${document.getElementById('pengaduanDetail').value.trim()}`;
    formData.append('kategori', kat);
  } else if (type === 'narasumber') {
    const instansi = document.getElementById('narasumberInstansi').value.trim();
    const tglAcara = document.getElementById('narasumberTanggal').value;
    nama = `${document.getElementById('narasumberNama').value.trim()} (${instansi})`;
    kontak = normalizePhoneInput(document.getElementById('narasumberKontak').value);
    email = document.getElementById('narasumberEmail').value.trim();
    lokasi = `${instansi} • Acara Tgl: ${tglAcara}`;
    detail = document.getElementById('narasumberDetail').value.trim();
    formData.append('instansi', instansi);
    formData.append('tanggalAcara', tglAcara);
  } else if (type === 'pkl') {
    const nim = document.getElementById('pklNIM').value.trim();
    const kampus = document.getElementById('pklKampus').value.trim();
    const jurusan = document.getElementById('pklJurusan').value.trim();
    const periode = document.getElementById('pklPeriode').value.trim();
    nama = `${document.getElementById('pklNama').value.trim()} (NIM/NISN: ${nim})`;
    kontak = normalizePhoneInput(document.getElementById('pklKontak').value);
    email = document.getElementById('pklEmail').value.trim();
    lokasi = `${kampus} - ${jurusan}`;
    detail = `[Periode Magang: ${periode}] ${document.getElementById('pklDetail').value.trim()}`;
    formData.append('nim', nim);
    formData.append('kampus', kampus);
    formData.append('jurusan', jurusan);
    formData.append('periode', periode);
  }

  formData.append('nama', nama);
  formData.append('kontak', kontak);
  formData.append('email', email);
  formData.append('lokasi', lokasi);
  formData.append('detail', detail);

  if (uploadedFileObject) {
    formData.append('lampiran', uploadedFileObject);
  }

  if (submitBtn) {
    submitBtn.disabled = true;
    submitBtn.innerHTML = `<i class="ph-bold ph-spinner animate-spin text-base text-jabar-gold"></i><span>Mengirim Laporan & Notifikasi...</span>`;
  }

  try {
    let recordData = null;
    try {
      const res = await fetch('api/pengaduan.php', { method: 'POST', body: formData });
      const contentType = res.headers.get('content-type') || '';
      if (contentType.includes('application/json')) {
        const json = await res.json();
        if (!res.ok || json.status !== 'success') {
          showToast(json.message || 'Gagal mengirim permohonan, silakan coba lagi.', 'error');
          return;
        }
        recordData = json.data || {};
      }
    } catch (_) {
      // Fallback untuk mode GitHub Pages Live Demo
    }

    if (!recordData) {
      const labelMap = {
        pengaduan: 'Pengaduan Masyarakat',
        narasumber: 'Permohonan Narasumber',
        pkl: 'Permohonan Magang / PKL'
      };
      recordData = {
        tiket: 'REQ-' + Math.random().toString(36).substring(2, 8).toUpperCase(),
        tipe: type,
        labelTipe: labelMap[type] || 'Layanan Publik',
        nama: nama,
        kontak: kontak,
        email: email,
        lokasi: lokasi,
        detail: detail,
        tanggal: new Date().toISOString(),
        status: 'Menunggu Verifikasi'
      };
      try {
        const list = JSON.parse(localStorage.getItem(PSDA_DEMO_PENGADUAN_KEY) || '[]');
        list.unshift(recordData);
        localStorage.setItem(PSDA_DEMO_PENGADUAN_KEY, JSON.stringify(list));
      } catch (_) {}
    }

    const tiket = recordData.tiket || 'REQ-OK';

    closeServiceModal();
    e.target.reset();
    clearUploadedFile();

    showToast(`Laporan berhasil dikirim. Nomor Tiket: ${tiket}`, 'success');
    showBuktiLaporanModal(recordData);
  } catch (err) {
    showToast('Gagal menghubungi server layanan publik.', 'error');
  } finally {
    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.innerHTML = `<i class="ph-bold ph-paper-plane-right text-base text-jabar-gold"></i><span>Kirim Permohonan Resmi</span>`;
    }
  }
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


/**
 * ------------------------------------------------------------------------------
 * 12. PETA 3D KANTOR (MapLibre GL) & HELPER KOORDINAT
 * ------------------------------------------------------------------------------
 */
const DEFAULT_OFFICE_LAT = -6.597611;
const DEFAULT_OFFICE_LNG = 106.7915;
const DEFAULT_OFFICE_DMS = '6°35\'51.4"S 106°47\'29.4"E';

let officeMapInstance = null;
let officeMapMarker = null;
let officeMapMode = '3d-satelit';
let officeMapOrbitId = null;
let officeMapIframeSrc = '';

function parseOfficeCoordinates(raw) {
  const fallback = { lat: DEFAULT_OFFICE_LAT, lng: DEFAULT_OFFICE_LNG };
  const s = String(raw || '').trim();
  if (!s) return fallback;
  const dms = s.match(/(\d+(?:\.\d+)?)\s*°\s*(\d+(?:\.\d+)?)\s*['′]\s*(\d+(?:\.\d+)?)\s*(?:"|″|'')?\s*([NSns])[\s,;]+(\d+(?:\.\d+)?)\s*°\s*(\d+(?:\.\d+)?)\s*['′]\s*(\d+(?:\.\d+)?)\s*(?:"|″|'')?\s*([EWew])/);
  if (dms) {
    let lat = +dms[1] + +dms[2] / 60 + +dms[3] / 3600;
    let lng = +dms[5] + +dms[6] / 60 + +dms[7] / 3600;
    if (/s/i.test(dms[4])) lat = -lat;
    if (/w/i.test(dms[8])) lng = -lng;
    return { lat, lng };
  }
  const dec = s.match(/(-?\d+(?:\.\d+)?)\s*[,;\s]\s*(-?\d+(?:\.\d+)?)/);
  if (dec) {
    const lat = +dec[1];
    const lng = +dec[2];
    if (Math.abs(lat) <= 90 && Math.abs(lng) <= 180) return { lat, lng };
  }
  return fallback;
}

function formatDecimalToDMS(lat, lng) {
  const part = (v, pos, neg) => {
    const hemi = v >= 0 ? pos : neg;
    const a = Math.abs(v);
    let d = Math.floor(a);
    let m = Math.floor((a - d) * 60);
    let s = Math.round(((a - d) * 60 - m) * 60 * 10) / 10;
    if (s >= 60) { s = 0; m += 1; }
    if (m >= 60) { m = 0; d += 1; }
    return `${d}°${m}'${s.toFixed(1)}"${hemi}`;
  };
  return `${part(lat, 'N', 'S')} ${part(lng, 'E', 'W')}`;
}

function buildGoogleMaps3DUrl(lat, lng) {
  const dms = encodeURIComponent(formatDecimalToDMS(lat, lng)).replace(/%20/g, '+');
  return `https://www.google.com/maps/place/${dms}/@${lat.toFixed(6)},${lng.toFixed(6)},165a,35y,352h,55t/data=!3m1!1e3`;
}

function buildGoogleMapsDirectionsUrl(lat, lng) {
  return `https://www.google.com/maps/dir/?api=1&destination=${lat.toFixed(6)},${lng.toFixed(6)}`;
}

function getOfficeCoords() {
  const k = (currentPSDAData && currentPSDAData.kontak) || {};
  const c = parseOfficeCoordinates(k.koordinatDMS || k.koordinat);
  return { lat: c.lat, lng: c.lng, dms: formatDecimalToDMS(c.lat, c.lng), kontak: k };
}

function syncOfficeMapLinks() {
  const { lat, lng, dms } = getOfficeCoords();
  const url3d = buildGoogleMaps3DUrl(lat, lng);
  const setHref = (id, href) => { const el = document.getElementById(id); if (el) el.href = href; };
  setHref('kontakMaps3DLink', url3d);
  setHref('kontakDirectionsLink', buildGoogleMapsDirectionsUrl(lat, lng));
  setHref('footerAlamatLink', url3d);
  const txt = document.getElementById('kontakKoordinatText');
  if (txt) txt.textContent = `Koordinat: ${dms} (${lat.toFixed(6)}, ${lng.toFixed(6)})`;
  const footerTxt = document.getElementById('footerAlamatText');
  const k = (currentPSDAData && currentPSDAData.kontak) || {};
  if (footerTxt && k.alamat) footerTxt.textContent = k.alamat;

  if (officeMapInstance && officeMapMarker) {
    officeMapMarker.setLngLat([lng, lat]);
    const src = officeMapInstance.getSource && officeMapInstance.getSource('office-building-highlight');
    if (src && src.setData) src.setData(buildOfficeFootprintGeoJSON(lat, lng));
  }

  const setText = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
  setText('gmapsCardCoord', dms);
  if (k.alamat) setText('gmapsCardAddr', `${k.instansi || 'UPTD PSDA WS Ciliwung - Cisadane'} • ${k.alamat}`);
  setHref('gmapsCardExternalLink', url3d);
  setHref('gmapsCardDirLink', buildGoogleMapsDirectionsUrl(lat, lng));
  if (officeMapMode === 'gmaps') loadOfficeGmapsIframe();
}

function buildOfficeFootprintGeoJSON(lat, lng) {
  // Denah bangunan kantor perkiraan (~16 m x 12 m, diputar -12°) sebagai penanda 3D
  const halfW = 8;
  const halfH = 6;
  const rot = (-12 * Math.PI) / 180;
  const mPerDegLat = 111320;
  const mPerDegLng = 111320 * Math.cos((lat * Math.PI) / 180);
  const corners = [[-halfW, -halfH], [halfW, -halfH], [halfW, halfH], [-halfW, halfH], [-halfW, -halfH]];
  const ring = corners.map(([x, y]) => {
    const rx = x * Math.cos(rot) - y * Math.sin(rot);
    const ry = x * Math.sin(rot) + y * Math.cos(rot);
    return [lng + rx / mPerDegLng, lat + ry / mPerDegLat];
  });
  return {
    type: 'FeatureCollection',
    features: [{ type: 'Feature', properties: {}, geometry: { type: 'Polygon', coordinates: [ring] } }]
  };
}

function copyOfficeCoordinates() {
  const { lat, lng, dms } = getOfficeCoords();
  const text = `${dms} (${lat.toFixed(6)}, ${lng.toFixed(6)})`;
  const done = () => showToast('Koordinat kantor disalin.', 'success');
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(text).then(done).catch(() => showToast(text, 'info'));
  } else {
    showToast(text, 'info');
  }
}

function loadOfficeGmapsIframe() {
  const iframe = document.getElementById('officeMapGmapsIframe');
  if (!iframe) return;
  const { lat, lng } = getOfficeCoords();
  const src = `https://maps.google.com/maps?q=${lat.toFixed(6)},${lng.toFixed(6)}&hl=id&z=19&t=h&output=embed`;
  if (officeMapIframeSrc !== src) {
    iframe.src = src;
    officeMapIframeSrc = src;
  }
}

function ensureOffice3DMapReady() {
  if (officeMapInstance) {
    if (officeMapMode !== 'gmaps') officeMapInstance.resize();
    return;
  }
  const container = document.getElementById('officeMap3DCanvas');
  if (!container || !currentPSDAData) return;

  if (typeof maplibregl === 'undefined') {
    setOfficeMapMode('gmaps');
    return;
  }

  const { lat, lng, kontak, dms } = getOfficeCoords();
  try {
    officeMapInstance = new maplibregl.Map({
      container,
      style: 'https://tiles.openfreemap.org/styles/liberty',
      center: [lng, lat],
      zoom: 18.4,
      pitch: 62,
      bearing: -24,
      maxPitch: 78,
      antialias: true
    });
  } catch (err) {
    officeMapInstance = null;
    setOfficeMapMode('gmaps');
    return;
  }

  officeMapInstance.addControl(
    new maplibregl.NavigationControl({ visualizePitch: true, showCompass: true, showZoom: true }),
    'top-right'
  );

  officeMapInstance.on('error', (e) => {
    // Gagal memuat gaya peta sama sekali: gunakan embed Google Maps
    if (e && e.error && !e.sourceId && !officeMapInstance.getLayer('office-3d-buildings')) {
      console.warn('Peta 3D gagal dimuat, beralih ke Google Maps:', e.error);
      if (!officeMapInstance.__fallbackDone) {
        officeMapInstance.__fallbackDone = true;
        setOfficeMapMode('gmaps');
      }
    }
  });

  officeMapInstance.on('load', () => {
    const style = officeMapInstance.getStyle();
    const layers = (style && style.layers) || [];
    const firstSymbol = layers.find((l) => l.type === 'symbol');
    const beforeId = firstSymbol ? firstSymbol.id : undefined;
    const existingBuilding = layers.find((l) => l['source-layer'] === 'building');
    const buildingSource = existingBuilding ? existingBuilding.source : 'openmaptiles';

    officeMapInstance.addSource('esri-world-imagery', {
      type: 'raster',
      tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'],
      tileSize: 256,
      maxzoom: 19,
      attribution: 'Imagery &copy; Esri, Maxar, Earthstar Geographics'
    });
    try {
      officeMapInstance.setSky({
        'sky-color': '#88c6fc',
        'sky-horizon-blend': 0.5,
        'horizon-color': '#f0f6ff',
        'horizon-fog-blend': 0.5,
        'fog-color': '#e6eef8',
        'fog-ground-blend': 0.2
      });
    } catch (_) {}

    officeMapInstance.addLayer({ id: 'office-satellite-layer', type: 'raster', source: 'esri-world-imagery' }, beforeId);

    if (existingBuilding) {
      // Sembunyikan bangunan 2D bawaan agar tidak tumpang tindih dengan ekstrusi 3D
      layers.filter((l) => l['source-layer'] === 'building').forEach((l) => {
        officeMapInstance.setLayoutProperty(l.id, 'visibility', 'none');
      });
    }

    try {
      officeMapInstance.addLayer({
        id: 'office-hybrid-roads',
        type: 'line',
        source: buildingSource,
        'source-layer': 'transportation',
        paint: {
          'line-color': 'rgba(255,255,255,0.42)',
          'line-width': ['interpolate', ['linear'], ['zoom'], 14, 1.2, 18, 3.2]
        }
      }, beforeId);
    } catch (_) {}

    officeMapInstance.addLayer({
      id: 'office-3d-buildings',
      type: 'fill-extrusion',
      source: buildingSource,
      'source-layer': 'building',
      minzoom: 14,
      paint: {
        'fill-extrusion-color': [
          'interpolate', ['linear'], ['coalesce', ['get', 'render_height'], ['get', 'height'], 9],
          0, '#ebe7e0', 20, '#ded9cf', 60, '#c8c1b6'
        ],
        'fill-extrusion-height': ['max', ['coalesce', ['get', 'render_height'], ['get', 'height'], 9], 6.5],
        'fill-extrusion-base': ['coalesce', ['get', 'render_min_height'], ['get', 'min_height'], 0],
        'fill-extrusion-vertical-gradient': true,
        'fill-extrusion-opacity': 0.78
      }
    }, beforeId);

    officeMapInstance.addSource('office-building-highlight', {
      type: 'geojson',
      data: buildOfficeFootprintGeoJSON(lat, lng)
    });
    officeMapInstance.addLayer({
      id: 'office-target-3d',
      type: 'fill-extrusion',
      source: 'office-building-highlight',
      paint: {
        'fill-extrusion-color': '#fde68a',
        'fill-extrusion-height': 12.5,
        'fill-extrusion-base': 0,
        'fill-extrusion-vertical-gradient': true,
        'fill-extrusion-opacity': 0.85
      }
    }, beforeId);

    applyOfficeMapMode();
  });

  const el = document.createElement('div');
  el.className = 'office-3d-pin-wrapper';
  el.innerHTML = '<div class="office-3d-label">Kantor UPTD PSDA CILCIS</div><div class="office-3d-pin"></div><div class="office-3d-pin-ring"></div>';
  const popup = new maplibregl.Popup({ offset: 40, maxWidth: '260px' }).setHTML(`
    <div style="font-weight:800;color:#0f2b5c;margin-bottom:2px;">${kontak.instansi || 'UPTD PSDA WS Ciliwung - Cisadane'}</div>
    <div style="color:#475569;margin-bottom:4px;">${kontak.alamat || ''}</div>
    <div style="color:#0f172a;font-weight:700;margin-bottom:6px;">${dms}</div>
    <div style="display:flex;gap:10px;">
      <a href="${buildGoogleMaps3DUrl(lat, lng)}" target="_blank" rel="noopener noreferrer" style="color:#0284c7;font-weight:700;">Buka 3D di Google Maps</a>
      <a href="${buildGoogleMapsDirectionsUrl(lat, lng)}" target="_blank" rel="noopener noreferrer" style="color:#0284c7;font-weight:700;">Rute</a>
    </div>`);
  officeMapMarker = new maplibregl.Marker({ element: el, anchor: 'bottom' })
    .setLngLat([lng, lat])
    .setPopup(popup)
    .addTo(officeMapInstance);

  ['mousedown', 'touchstart', 'wheel'].forEach((evt) => {
    container.addEventListener(evt, () => stopOfficeMapOrbit(), { passive: true });
  });

  updateTiltButtonLabel();
}

function applyOfficeMapMode() {
  const map = officeMapInstance;
  if (!map || !map.getLayer('office-satellite-layer')) return;
  const sat = officeMapMode === '3d-satelit';
  map.setLayoutProperty('office-satellite-layer', 'visibility', sat ? 'visible' : 'none');
  if (map.getLayer('office-hybrid-roads')) {
    map.setLayoutProperty('office-hybrid-roads', 'visibility', sat ? 'visible' : 'none');
  }
  if (map.getLayer('office-3d-buildings')) {
    map.setPaintProperty('office-3d-buildings', 'fill-extrusion-opacity', sat ? 0.78 : 0.94);
  }
}

function setOfficeMapMode(mode) {
  const valid = ['3d-satelit', '3d-peta', 'gmaps'];
  officeMapMode = valid.includes(mode) ? mode : '3d-satelit';

  valid.forEach((m) => {
    const btn = document.getElementById(`mapModeBtn-${m}`);
    if (btn) btn.classList.toggle('active', m === officeMapMode);
  });

  const canvas = document.getElementById('officeMap3DCanvas');
  const iframe = document.getElementById('officeMapGmapsIframe');
  const cam = document.getElementById('officeMapCamControls');
  const isGmaps = officeMapMode === 'gmaps';

  if (isGmaps) stopOfficeMapOrbit();
  if (canvas) canvas.classList.toggle('hidden', isGmaps);
  if (cam) cam.classList.toggle('hidden', isGmaps);
  const placeCard = document.getElementById('gmapsPlaceCard');
  if (placeCard) placeCard.classList.toggle('hidden', isGmaps);
  if (iframe) iframe.classList.toggle('hidden', !isGmaps);

  if (isGmaps) {
    loadOfficeGmapsIframe();
  } else if (officeMapInstance) {
    applyOfficeMapMode();
    officeMapInstance.resize();
  } else {
    ensureOffice3DMapReady();
  }
}

function updateTiltButtonLabel() {
  const btn = document.getElementById('btnToggle3DTilt');
  if (!btn || !officeMapInstance) return;
  btn.textContent = officeMapInstance.getPitch() > 5 ? '2D' : '3D';
}

function toggleOfficeMapTilt() {
  if (!officeMapInstance) return;
  const to3D = officeMapInstance.getPitch() <= 5;
  officeMapInstance.easeTo({ pitch: to3D ? 60 : 0, duration: 700 });
  const btn = document.getElementById('btnToggle3DTilt');
  if (btn) btn.textContent = to3D ? '2D' : '3D';
}

function stopOfficeMapOrbit() {
  if (officeMapOrbitId) {
    cancelAnimationFrame(officeMapOrbitId);
    officeMapOrbitId = null;
  }
  const btn = document.getElementById('btnOrbit3DMap');
  if (btn) btn.classList.remove('active');
}

function toggleOfficeMapOrbit() {
  if (!officeMapInstance) return;
  if (officeMapOrbitId) {
    stopOfficeMapOrbit();
    return;
  }
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    showToast('Putar otomatis dinonaktifkan karena preferensi gerakan dikurangi.', 'info');
    return;
  }
  if (officeMapInstance.getPitch() <= 5) officeMapInstance.easeTo({ pitch: 60, duration: 500 });
  const btn = document.getElementById('btnOrbit3DMap');
  if (btn) btn.classList.add('active');
  const step = () => {
    officeMapInstance.setBearing((officeMapInstance.getBearing() + 0.25) % 360);
    officeMapOrbitId = requestAnimationFrame(step);
  };
  officeMapOrbitId = requestAnimationFrame(step);
}

function resetOfficeMapCamera() {
  if (!officeMapInstance) return;
  stopOfficeMapOrbit();
  const { lat, lng } = getOfficeCoords();
  officeMapInstance.flyTo({ center: [lng, lat], zoom: 18.4, pitch: 62, bearing: -24, duration: 1200 });
  const btn = document.getElementById('btnToggle3DTilt');
  if (btn) btn.textContent = '2D';
}


/**
 * ------------------------------------------------------------------------------
 * 13. LACAK STATUS TIKET & UX MODAL (ESC / KLIK LATAR)
 * ------------------------------------------------------------------------------
 */
async function handleCekStatusTiket(e) {
  e.preventDefault();
  const input = document.getElementById('cekTiketInput');
  const out = document.getElementById('cekTiketResult');
  if (!input || !out) return;
  const kode = input.value.trim().toUpperCase();
  if (!kode) return;

  const render = (rec) => {
    out.innerHTML = `
      <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs space-y-1">
        <p class="font-black text-emerald-800">Tiket ${rec.tiket}</p>
        <p class="text-slate-700">${rec.labelTipe || 'Layanan Publik'} • ${rec.lokasi || '-'}</p>
        <p class="text-slate-700">Status: <strong class="text-jabar-navy">${rec.status || 'Menunggu Verifikasi'}</strong></p>
        <p class="text-slate-500">Diajukan: ${formatTanggalIndo(rec.tanggal)}${rec.updatedAt ? ' • Diperbarui: ' + formatTanggalIndo(rec.updatedAt) : ''}</p>
      </div>`;
  };
  const renderNotFound = (msg) => {
    out.innerHTML = `<div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-semibold">${msg}</div>`;
  };

  try {
    const res = await fetch(`api/pengaduan.php?action=cek_tiket&tiket=${encodeURIComponent(kode)}`, { cache: 'no-store' });
    const ct = res.headers.get('content-type') || '';
    if (ct.includes('application/json')) {
      const json = await res.json();
      if (json.status === 'success' && json.data) { render(json.data); return; }
      renderNotFound(json.message || 'Nomor tiket tidak ditemukan.');
      return;
    }
  } catch (_) {
    // Mode statis (GitHub Pages): lanjut ke penyimpanan lokal
  }

  try {
    const list = JSON.parse(localStorage.getItem(PSDA_DEMO_PENGADUAN_KEY) || '[]');
    const rec = list.find((r) => String(r.tiket || '').toUpperCase() === kode);
    if (rec) { render(rec); return; }
  } catch (_) {}
  renderNotFound('Nomor tiket tidak ditemukan. Pastikan kode tiket sesuai bukti pengiriman.');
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
