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
    slide.innerHTML = `<img src="${escapeHtml(item.url)}" alt="${escapeHtml(item.judul)}" class="w-full h-full object-cover" onerror="handleImgError(this)">`;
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

  if (profilVisi) profilVisi.textContent = `"${p.visi}"`;
  if (profilDeskripsi) profilDeskripsi.textContent = p.deskripsi;
  if (profilTugasPokok) profilTugasPokok.textContent = p.tugasPokok;

  if (profilMisiList && p.misi) {
    profilMisiList.innerHTML = '';
    p.misi.forEach((m) => {
      const li = document.createElement('li');
      li.className = 'flex items-start gap-2';
      li.innerHTML = `<i class="ph-bold ph-check-circle text-emerald-500 mt-0.5 flex-shrink-0"></i><span>${escapeHtml(m)}</span>`;
      profilMisiList.appendChild(li);
    });
  }

  const fungsiList = document.getElementById('profilFungsiList');
  if (fungsiList) {
    fungsiList.innerHTML = '';
    (p.fungsi || []).forEach((f, i) => {
      const li = document.createElement('li');
      li.className = 'flex items-start gap-2 p-3 rounded-2xl bg-slate-50 border border-slate-200';
      li.innerHTML = `<span class="w-5 h-5 rounded-full bg-jabar-navy text-jabar-gold text-[10px] font-black flex items-center justify-center flex-shrink-0">${i + 1}</span><span>${escapeHtml(f)}</span>`;
      fungsiList.appendChild(li);
    });
  }
}

let activePegawaiSlideItems = [];
let pegawaiMarqueeRaf = null;
let pegawaiMarqueePaused = false;
let pegawaiMarqueeDragging = false;
let pegawaiDragStartX = 0;
let pegawaiDragStartScroll = 0;
let pegawaiPauseTimer = null;

function getOfficialStructuralUnits() {
  return [
    { bidang: 'Pimpinan', nama: 'Kepala UPTD PSDA Ciliwung Cisadane', jabatan: 'Kepala UPTD PSDA WS Ciliwung - Cisadane', foto: 'assets/images/logo-psda.png', nip: '' },
    { bidang: 'Tata Usaha', nama: 'Kepala Subbagian Tata Usaha', jabatan: 'Subbagian Tata Usaha', foto: 'assets/images/logo-psda.png', nip: '' },
    { bidang: 'Satpel SP-01', nama: 'Koordinator Satpel', jabatan: 'Satpel Cimanceuri - Cisadane', foto: 'assets/images/logo-psda.png', nip: '' },
    { bidang: 'Satpel SP-02', nama: 'Koordinator Satpel', jabatan: 'Satpel Kaliangke - Pasanggrahan', foto: 'assets/images/logo-psda.png', nip: '' },
    { bidang: 'Satpel SP-03', nama: 'Koordinator Satpel', jabatan: 'Satpel Ciliwung (Hulu - Hilir)', foto: 'assets/images/logo-psda.png', nip: '' },
    { bidang: 'Satpel SP-04', nama: 'Koordinator Satpel', jabatan: 'Satpel Cikarang - Bekasi', foto: 'assets/images/logo-psda.png', nip: '' },
    { bidang: 'Fungsional', nama: 'Tim Teknis Hidrologi', jabatan: 'Analis Hidrologi & Telemetri AWLR', foto: 'assets/images/logo-psda.png', nip: '' },
    { bidang: 'Fungsional', nama: 'Tim Operasi & Pemeliharaan', jabatan: 'Pengawas Prasarana Sungai & Irigasi', foto: 'assets/images/logo-psda.png', nip: '' }
  ];
}

function createPegawaiCardHTML(peg) {
  const foto = peg.foto || 'assets/images/logo-psda.png';
  return `
    <div class="pegawai-card-box glass-panel rounded-3xl p-4 border border-slate-200/80 hover:shadow-xl transition-shadow flex items-center gap-3.5 group bg-white">
      <img src="${escapeHtml(foto)}" alt="${escapeHtml(peg.nama)}" draggable="false" class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-cover ring-2 ring-slate-100 group-hover:ring-sky-500 transition-all flex-shrink-0 bg-slate-50" onerror="handleImgError(this)">
      <div class="overflow-hidden min-w-0">
        <span class="text-[9px] font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-md uppercase tracking-wider">${escapeHtml(peg.bidang || 'Aparatur')}</span>
        <h4 class="text-xs font-black text-slate-800 truncate mt-1">${escapeHtml(peg.nama)}</h4>
        <p class="text-[11px] font-bold text-sky-600 truncate">${escapeHtml(peg.jabatan)}</p>
        ${peg.nip ? `<p class="text-[10px] text-slate-400 font-mono truncate mt-0.5">NIP: ${escapeHtml(peg.nip)}</p>` : ''}
      </div>
    </div>
  `;
}

function buildPegawaiColumnsHTML(items) {
  let html = '';
  for (let i = 0; i < items.length; i += 2) {
    html += `<div class="pegawai-slide-col">${createPegawaiCardHTML(items[i])}${items[i + 1] ? createPegawaiCardHTML(items[i + 1]) : ''}</div>`;
  }
  return html;
}

function initPegawaiSlider() {
  const track = document.getElementById('pegawaiSliderTrack');
  const viewport = document.getElementById('pegawaiSliderViewport');
  if (!track || !viewport || !currentPSDAData.profil) return;

  const pegawaiList = Array.isArray(currentPSDAData.profil.pegawai) ? currentPSDAData.profil.pegawai : [];
  activePegawaiSlideItems = pegawaiList.length > 0 ? pegawaiList : getOfficialStructuralUnits();

  // Gandakan kolom 1x untuk loop bergulir halus tanpa putus
  const colsHTML = buildPegawaiColumnsHTML(activePegawaiSlideItems);
  track.className = 'pegawai-slider-track';
  track.style.transform = '';
  track.innerHTML = colsHTML + colsHTML;
  viewport.scrollLeft = 0;

  if (!viewport.dataset.marqueeBound) {
    viewport.dataset.marqueeBound = '1';

    // Tahan (hover / sentuh / tekan) untuk berhenti, lepas untuk jalan lagi
    viewport.addEventListener('mouseenter', () => { pegawaiMarqueePaused = true; });
    viewport.addEventListener('mouseleave', () => {
      pegawaiMarqueePaused = false;
      pegawaiMarqueeDragging = false;
      viewport.classList.remove('is-dragging');
    });

    viewport.addEventListener('pointerdown', (e) => {
      if (e.pointerType === 'touch') {
        pegawaiMarqueePaused = true;
        return;
      }
      pegawaiMarqueePaused = true;
      pegawaiMarqueeDragging = true;
      pegawaiDragStartX = e.clientX;
      pegawaiDragStartScroll = viewport.scrollLeft;
      viewport.classList.add('is-dragging');
      if (viewport.setPointerCapture) {
        try { viewport.setPointerCapture(e.pointerId); } catch (_) {}
      }
    });

    viewport.addEventListener('pointermove', (e) => {
      if (!pegawaiMarqueeDragging) return;
      const half = track.scrollWidth / 2;
      let next = pegawaiDragStartScroll - (e.clientX - pegawaiDragStartX);
      if (half > 0) {
        if (next < 0) next += half;
        if (next >= half) next -= half;
      }
      viewport.scrollLeft = next;
    });

    const releasePointer = () => {
      pegawaiMarqueeDragging = false;
      pegawaiMarqueePaused = false;
      viewport.classList.remove('is-dragging');
    };
    viewport.addEventListener('pointerup', releasePointer);
    viewport.addEventListener('pointercancel', releasePointer);
    viewport.addEventListener('touchstart', () => { pegawaiMarqueePaused = true; }, { passive: true });
    viewport.addEventListener('touchend', () => { pegawaiMarqueePaused = false; }, { passive: true });
    viewport.addEventListener('touchcancel', () => { pegawaiMarqueePaused = false; }, { passive: true });
  }

  startPegawaiAutoSlide();
}

function startPegawaiAutoSlide() {
  if (pegawaiMarqueeRaf) cancelAnimationFrame(pegawaiMarqueeRaf);
  const step = () => {
    const viewport = document.getElementById('pegawaiSliderViewport');
    const track = document.getElementById('pegawaiSliderTrack');
    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (viewport && track && !pegawaiMarqueePaused && !pegawaiMarqueeDragging && !reduced) {
      const half = track.scrollWidth / 2;
      if (half > 0) {
        viewport.scrollLeft += 0.65;
        if (viewport.scrollLeft >= half) {
          viewport.scrollLeft -= half;
        }
      }
    }
    pegawaiMarqueeRaf = requestAnimationFrame(step);
  };
  pegawaiMarqueeRaf = requestAnimationFrame(step);
}

function pausePegawaiTemporarily(ms = 1400) {
  pegawaiMarqueePaused = true;
  if (pegawaiPauseTimer) clearTimeout(pegawaiPauseTimer);
  pegawaiPauseTimer = setTimeout(() => { pegawaiMarqueePaused = false; }, ms);
}

function resetPegawaiSlide() {
  const viewport = document.getElementById('pegawaiSliderViewport');
  if (!viewport) return;
  pausePegawaiTemporarily(1800);
  viewport.scrollTo({ left: 0, behavior: 'smooth' });
}

function nextPegawaiSlide() {
  const viewport = document.getElementById('pegawaiSliderViewport');
  const track = document.getElementById('pegawaiSliderTrack');
  if (!viewport || !track) return;
  pausePegawaiTemporarily(1200);
  const col = track.querySelector('.pegawai-slide-col');
  const stepW = col ? col.offsetWidth : 340;
  const half = track.scrollWidth / 2;
  if (half > 0 && viewport.scrollLeft + stepW >= half) {
    viewport.scrollLeft -= half;
  }
  viewport.scrollBy({ left: stepW, behavior: 'smooth' });
}

function prevPegawaiSlide() {
  const viewport = document.getElementById('pegawaiSliderViewport');
  const track = document.getElementById('pegawaiSliderTrack');
  if (!viewport || !track) return;
  pausePegawaiTemporarily(1200);
  const col = track.querySelector('.pegawai-slide-col');
  const stepW = col ? col.offsetWidth : 340;
  const half = track.scrollWidth / 2;
  if (half > 0 && viewport.scrollLeft - stepW < 0) {
    viewport.scrollLeft += half;
  }
  viewport.scrollBy({ left: -stepW, behavior: 'smooth' });
}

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
          ${escapeHtml(sp.kode)}
        </span>
        <span class="text-xs text-slate-400 font-semibold">${escapeHtml(sp.panjangSungai)}</span>
      </div>

      <div class="space-y-1">
        <h4 class="text-base font-black text-jabar-navy group-hover:text-sky-600 transition-colors">
          ${escapeHtml(sp.nama)}
        </h4>
        <p class="text-xs text-slate-500 line-clamp-2">${escapeHtml(sp.cakupan)}</p>
      </div>

      <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 text-center">
        <div class="bg-slate-50 p-2 rounded-xl">
          <p class="text-xs font-black text-slate-800">${escapeHtml(sp.jumlahPos)} Pos</p>
          <p class="text-[9px] text-slate-400">Pos Duga Air</p>
        </div>
        <div class="bg-slate-50 p-2 rounded-xl">
          <p class="text-xs font-black text-slate-800">${escapeHtml(sp.luasIrigasi)}</p>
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
  document.getElementById('satpelDetailKode').textContent = `Kode Satuan: ${escapeHtml(sp.kode)}`;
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

