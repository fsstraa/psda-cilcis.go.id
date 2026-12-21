/**
 * ------------------------------------------------------------------------------
 * 4. UPDATE DATA TMA (TINGGI MUKA AIR)
 * ------------------------------------------------------------------------------
 */
function renderTMAFormInputs() {
  const container = document.getElementById('tmaFormContainer');
  if (!container || !cmsData.monitoringTMA) return;

  container.innerHTML = '';

  if (!cmsData.monitoringTMA.length) {
    container.innerHTML = `
      <div class="md:col-span-2 bg-sky-50 border border-sky-200 rounded-2xl p-6 text-center space-y-2">
        <p class="text-sm font-bold text-jabar-navy">Data TMA Publik Menggunakan WebGIS Terintegrasi</p>
        <p class="text-xs text-slate-600">Tampilan dan data TMA publik saat ini menggunakan modul WebGIS (Pos Duga Air & Pos Curah Hujan) pada folder <code>webgis/</code>.</p>
      </div>
    `;
    return;
  }

  cmsData.monitoringTMA.forEach((pos) => {
    const statusMeta = hitungStatusTMA(pos.tinggi, pos.ambang);
    const amb = pos.ambang || {};

    const card = document.createElement('div');
    card.className = `bg-white rounded-3xl p-6 border ${statusMeta.border} shadow-sm space-y-4`;
    card.innerHTML = `
      <div class="flex items-start justify-between gap-2">
        <div>
          <div class="flex flex-wrap items-center gap-1.5">
            <span class="text-[10px] font-bold text-slate-400 uppercase">${escapeHtml(pos.sungai)}</span>
            <span class="text-[9px] font-mono font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md border border-slate-200">${escapeHtml(pos.kodeStasiun || 'AWLR-RESMI')}</span>
          </div>
          <h4 class="text-sm font-black text-jabar-navy mt-0.5">${escapeHtml(pos.namaPos)}</h4>
          <p class="text-[10px] text-sky-600 font-semibold">${escapeHtml(pos.sumberData || 'BBWS Ciliwung Cisadane (SIH3/FMSCC)')}</p>
        </div>
        <span class="text-xs font-black px-2.5 py-1 rounded-full ${statusMeta.bg} ${statusMeta.badgeColor} flex-shrink-0">${escapeHtml(pos.status)}</span>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-1">Tinggi Muka Air (cm)</label>
          <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-sky-500">
            <span class="bg-slate-50 px-3 py-2.5 text-xs font-bold text-slate-500 border-r border-slate-200">${escapeHtml(pos.tinggi)} cm</span>
            <input type="number" id="input-tma-${escapeHtml(pos.id)}" value="${escapeHtml(pos.tinggi)}" min="0" max="900" required class="flex-1 text-xs px-3 py-2.5 bg-white focus:outline-none">
          </div>
        </div>

        <div>
          <label class="block text-[11px] font-bold text-slate-700 mb-1">Kondisi Cuaca</label>
          <input type="text" id="input-cuaca-${escapeHtml(pos.id)}" value="${escapeHtml(pos.kondisiCuaca || 'Berawan')}" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
        </div>
      </div>

      <div>
        <label class="block text-[11px] font-bold text-slate-700 mb-1">Petugas Piket</label>
        <input type="text" id="input-petugas-${escapeHtml(pos.id)}" value="${escapeHtml(pos.petugasPiket || 'Piket PSDA')}" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
      </div>

      <div class="text-[10px] text-slate-400 flex items-center justify-between pt-1">
        <span>Batas Siaga 4: ${escapeHtml(amb.siaga4 ?? '-')} cm | Siaga 1: ${escapeHtml(amb.siaga1 ?? '-')} cm</span>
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
      alert('Format koordinat tidak valid. Gunakan DMS (6°36\'0.8"S 106°47\'28.7"E) atau desimal (-6.600227, 106.791299).');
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

