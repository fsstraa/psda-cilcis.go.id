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
  document.getElementById('detailBeritaMeta').textContent = `${formatTanggalIndo(item.tanggal)} • ${escapeHtml(item.penulis || 'Humas PSDA')}`;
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
        <img src="${escapeHtml(item.foto)}" alt="${escapeHtml(item.judul)}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="handleImgError(this)">
        <span class="absolute top-4 left-4 bg-jabar-navy/90 backdrop-blur-md text-jabar-gold text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">
          ${escapeHtml(item.kategori || 'Publikasi')}
        </span>
      </div>
      <div class="p-6 space-y-2.5">
        <p class="text-[10px] text-slate-400 font-mono">${formatTanggalIndo(item.tanggal)} • ${escapeHtml(item.penulis || 'Humas PSDA')}</p>
        <h3 class="text-base font-extrabold text-jabar-navy leading-snug group-hover:text-sky-600 transition-colors line-clamp-2">
          ${escapeHtml(item.judul)}
        </h3>
        <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">
          ${escapeHtml(item.ringkasan)}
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

