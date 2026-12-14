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
  if (cmsData.profil.pegawai.length === 0) {
    tbody.innerHTML = `<tr><td colspan="5" class="p-4 text-center text-xs text-slate-400">Belum ada data pegawai definitif. Tambahkan melalui formulir di atas agar tampil di halaman Profil.</td></tr>`;
    return;
  }
  cmsData.profil.pegawai.forEach((peg) => {
    const tr = document.createElement('tr');
    tr.className = 'hover:bg-slate-50 transition-colors';
    tr.innerHTML = `
      <td class="p-3">
        <img src="${escapeHtml(peg.foto)}" class="slider-thumb object-cover ring-1 ring-slate-200" alt="${escapeHtml(peg.nama)}">
      </td>
      <td class="p-3 font-bold text-slate-800 text-xs">${escapeHtml(peg.nama)}</td>
      <td class="p-3 font-mono text-slate-500 text-xs">${escapeHtml(peg.nip)}</td>
      <td class="p-3 text-sky-600 font-semibold text-xs">${escapeHtml(peg.jabatan)}</td>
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
      <img src="${escapeHtml(item.foto)}" class="w-16 h-12 object-cover rounded-xl flex-shrink-0 border border-slate-200">
      <div class="flex-1 min-w-0">
        <span class="text-[10px] font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-md">${escapeHtml(item.kategori || 'Publikasi')}</span>
        <p class="text-xs font-black text-slate-800 truncate mt-0.5">${escapeHtml(item.judul)}</p>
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
      <img src="${escapeHtml(img.url)}" alt="${escapeHtml(img.judul)}" class="slider-thumb w-24 h-16 object-cover rounded-xl border-2 border-slate-200 group-hover:border-sky-400 transition-all">
      <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity rounded-xl flex flex-col items-center justify-center gap-1">
        <p class="text-[9px] text-white font-bold text-center px-1 leading-tight">${escapeHtml(img.judul)}</p>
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
        <input type="text" id="berandaSlideURL" placeholder="uploads/images/... atau https://..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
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
      <img src="${escapeHtml(img.url)}" alt="${escapeHtml(img.judul)}" class="w-24 h-16 object-cover rounded-xl border-2 border-slate-200 group-hover:border-sky-400 transition-all">
      <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity rounded-xl flex flex-col items-center justify-center gap-1">
        <p class="text-[9px] text-white font-bold text-center px-1 leading-tight">${escapeHtml(img.judul)}</p>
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

