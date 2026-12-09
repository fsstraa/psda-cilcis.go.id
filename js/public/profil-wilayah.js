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
  const totalBadge = document.getElementById('totalPegawaiBadge');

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

  if (totalBadge && p.pegawai) {
    totalBadge.textContent = p.pegawai.length;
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

function getOfficialStructuralUnits() {
  return [
    { bidang: 'Pimpinan', nama: 'Pejabat Definitif (Belum Diisi)', jabatan: 'Kepala UPTD PSDA WS Ciliwung - Cisadane', foto: 'assets/images/logo-psda.png', nip: '' },
    { bidang: 'Tata Usaha', nama: 'Pejabat Definitif (Belum Diisi)', jabatan: 'Kepala Subbagian Tata Usaha', foto: 'assets/images/logo-psda.png', nip: '' },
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
    <div class="glass-panel rounded-3xl p-4 sm:p-5 border border-slate-200/80 hover:shadow-xl transition-all flex items-center gap-4 group bg-white h-full">
      <img src="${escapeHtml(foto)}" alt="${escapeHtml(peg.nama)}" class="w-16 h-16 rounded-2xl object-cover ring-2 ring-slate-100 group-hover:ring-sky-500 transition-all flex-shrink-0 bg-slate-50" onerror="handleImgError(this)">
      <div class="overflow-hidden min-w-0">
        <span class="text-[9px] font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-md uppercase tracking-wider">${escapeHtml(peg.bidang || 'Aparatur')}</span>
        <h4 class="text-xs font-black text-slate-800 truncate mt-1">${escapeHtml(peg.nama)}</h4>
        <p class="text-[11px] font-bold text-sky-600 truncate">${escapeHtml(peg.jabatan)}</p>
        ${peg.nip ? `<p class="text-[10px] text-slate-400 font-mono mt-0.5">NIP: ${escapeHtml(peg.nip)}</p>` : ''}
      </div>
    </div>
  `;
}

function initPegawaiSlider() {
  const track = document.getElementById('pegawaiSliderTrack');
  const viewport = document.getElementById('pegawaiSliderViewport');
  if (!track || !currentPSDAData.profil) return;

  const pegawaiList = Array.isArray(currentPSDAData.profil.pegawai) ? currentPSDAData.profil.pegawai : [];
  const navControls = document.getElementById('pegawaiNavControls');
  const totalBadgeEl = document.getElementById('totalPegawaiBadge');

  const isOfficialList = pegawaiList.length > 0;
  activePegawaiSlideItems = isOfficialList ? pegawaiList : getOfficialStructuralUnits();

  if (totalBadgeEl) {
    totalBadgeEl.textContent = isOfficialList ? pegawaiList.length : 'Struktur UPTD';
  }
  if (navControls) navControls.classList.remove('hidden');

  track.className = 'pegawai-slider-track flex transition-transform duration-700 ease-in-out';
  track.innerHTML = '';

  // Susun menjadi 2 baris per kolom agar bergulir horizontal 2 baris
  for (let i = 0; i < activePegawaiSlideItems.length; i += 2) {
    const colWrapper = document.createElement('div');
    colWrapper.className = 'pegawai-slide-col';
    colWrapper.innerHTML = createPegawaiCardHTML(activePegawaiSlideItems[i])
      + (activePegawaiSlideItems[i + 1] ? createPegawaiCardHTML(activePegawaiSlideItems[i + 1]) : '');
    track.appendChild(colWrapper);
  }

  currentPegawaiSlideIndex = 0;
  updatePegawaiTrackPosition();

  // Rotasi bergulir halus otomatis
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
  }, 2500);
}

function getMaxPegawaiSlideIndex() {
  const totalCols = Math.ceil(activePegawaiSlideItems.length / 2);
  let visibleCount = 1;
  if (window.innerWidth >= 1024) {
    visibleCount = 3;
  } else if (window.innerWidth >= 640) {
    visibleCount = 2;
  }
  return Math.max(0, totalCols - visibleCount);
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

