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
  const fData = document.getElementById('fieldsData');

  if (!modal) return;

  typeInput.value = type;
  clearUploadedFile();

  // Hide all sections & disable required on hidden sections
  fPengaduan.classList.add('hidden');
  fNarasumber.classList.add('hidden');
  fPKL.classList.add('hidden');
  if (fData) fData.classList.add('hidden');
  setSectionRequired(fPengaduan, false);
  setSectionRequired(fNarasumber, false);
  setSectionRequired(fPKL, false);
  setSectionRequired(fData, false);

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
  } else if (type === 'data') {
    title.textContent = 'Formulir Permohonan Pengajuan Data';
    subtitle.textContent = 'Permohonan data hidrologi, hidrometri, dan informasi teknis SDA';
    icon.className = 'w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-xl';
    icon.innerHTML = '<i class="ph-bold ph-database"></i>';
    if (fData) fData.classList.remove('hidden');
    setSectionRequired(fData, true);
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
    nim: 'NIM / NISN', kampus: 'Asal Kampus / Sekolah', jurusan: 'Jurusan / Program Studi', periode: 'Periode Magang',
    jenisData: 'Jenis Data Dimohonkan', periodeData: 'Periode Data'
  };
  const rows = [
    ['Nomor Tiket', `<strong style="font-size:15px;letter-spacing:1px;color:#0f2b5c;">${escapeHtml(r.tiket || '-')}</strong>`],
    ['Jenis Layanan', r.labelTipe || r.tipe || '-'],
    ['Tanggal & Waktu Pengiriman', receiptFmtDate(r.tanggal)],
    ['Status', r.status || 'Menunggu Verifikasi'],
    ['Nama Pemohon', r.nama || '-'],
    ['Nomor WhatsApp', r.kontak || '-'],
    ['Email', r.email || '-'],
    ['Lokasi / Instansi', r.lokasi || '-']
  ];
  Object.entries(r.metadata || {}).forEach(([k, v]) => {
    if (v) rows.push([metaLabels[k] || k, escapeHtml(v)]);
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
          <div style="font-size:10.5px;margin-top:4px;">${escapeHtml(alamat)}</div>
          <div style="font-size:10.5px;">Telp. ${escapeHtml(telp)} &nbsp;|&nbsp; Email: ${escapeHtml(mail)}</div>
        </td>
        <td style="width:90px;text-align:right;vertical-align:middle;">
          <img src="assets/images/logo-psda.png" style="height:70px;" alt="PSDA CILCIS">
        </td>
      </tr>
    </table>
    <div style="border-top:3px solid #0f2b5c;border-bottom:1px solid #0f2b5c;height:3px;margin:8px 0 18px;"></div>

    <div style="text-align:center;margin-bottom:16px;">
      <div style="font-size:16px;font-weight:bold;text-decoration:underline;letter-spacing:1px;">BUKTI PENGIRIMAN LAYANAN PUBLIK</div>
      <div style="font-size:11px;color:#475569;margin-top:3px;">Nomor Tiket: ${escapeHtml(r.tiket || '-')}</div>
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
  } else if (type === 'data') {
    const instansi = document.getElementById('dataInstansi').value.trim();
    const jenisData = document.getElementById('dataJenis').value;
    const periodeData = document.getElementById('dataPeriode').value.trim();
    nama = `${document.getElementById('dataNama').value.trim()} (${instansi})`;
    kontak = normalizePhoneInput(document.getElementById('dataKontak').value);
    email = document.getElementById('dataEmail').value.trim();
    lokasi = `${instansi} • ${jenisData}`;
    detail = `[Jenis Data: ${jenisData} | Periode: ${periodeData}] ${document.getElementById('dataDetail').value.trim()}`;
    formData.append('instansi', instansi);
    formData.append('jenisData', jenisData);
    formData.append('periodeData', periodeData);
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
        pkl: 'Permohonan Magang / PKL',
        data: 'Permohonan Pengajuan Data'
      };
      const prefixMap = { pengaduan: 'ADU', narasumber: 'NRS', pkl: 'PKL', data: 'DAT' };
      recordData = {
        tiket: (prefixMap[type] || 'REQ') + '-' + Math.random().toString(36).substring(2, 8).toUpperCase(),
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
        <p class="font-black text-emerald-800">Tiket ${escapeHtml(rec.tiket)}</p>
        <p class="text-slate-700">${escapeHtml(rec.labelTipe || 'Layanan Publik')} • ${escapeHtml(rec.lokasi || '-')}</p>
        <p class="text-slate-700">Status: <strong class="text-jabar-navy">${escapeHtml(rec.status || 'Menunggu Verifikasi')}</strong></p>
        <p class="text-slate-500">Diajukan: ${formatTanggalIndo(rec.tanggal)}${rec.updatedAt ? ' • Diperbarui: ' + formatTanggalIndo(rec.updatedAt) : ''}</p>
      </div>`;
  };
  const renderNotFound = (msg) => {
    out.innerHTML = `<div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-semibold">${escapeHtml(msg)}</div>`;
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

