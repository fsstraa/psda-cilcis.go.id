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
  if (t === 'data') {
    return {
      label: 'Permohonan Pengajuan Data',
      bg: 'bg-sky-100 text-sky-800 border-sky-200',
      icon: 'ph-database'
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
  ['all', 'pengaduan', 'pkl', 'narasumber', 'data'].forEach((t) => {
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
          <span class="font-mono font-black text-jabar-navy bg-white px-2 py-0.5 rounded border border-slate-200">${escapeHtml(item.tiket || 'REQ')}</span>
          <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full border ${badge.bg} flex items-center gap-1">
            <i class="ph-bold ${badge.icon}"></i>
            <span>${escapeHtml(item.labelTipe || badge.label)}</span>
          </span>
          <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border ${stClass}">${escapeHtml(item.status || 'Menunggu Verifikasi')}</span>
          <span class="text-[10px] text-slate-400">${formatTanggalIndo(item.tanggal)}</span>
        </div>
        <p class="font-bold text-slate-800">${escapeHtml(item.nama)} • <span class="text-emerald-700">${escapeHtml(item.kontak)}</span> ${item.email ? `• <span class="text-sky-700">${escapeHtml(item.email)}</span>` : ''}</p>
        <p class="text-[11px] text-slate-600 line-clamp-1">${escapeHtml(item.lokasi || '-')} — ${escapeHtml(item.detail)}</p>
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
      `Halo ${escapeHtml(item.nama)}, kami dari Admin Pelayanan UPTD PSDA WS Ciliwung-Cisadane menginformasikan bahwa laporan/pengajuan Anda (${item.labelTipe || badge.label}) dengan Nomor Tiket *${escapeHtml(item.tiket)}* saat ini berstatus: *${escapeHtml(item.status || 'Menunggu Verifikasi')}*. Terima kasih.`
    );
    const mailReplySubject = encodeURIComponent(`[Tindak Lanjut #${escapeHtml(item.tiket)}] ${item.labelTipe || badge.label} - UPTD PSDA CILCIS`);
    const mailReplyBody = encodeURIComponent(
      `Yth. ${escapeHtml(item.nama)},\n\nMenindaklanjuti laporan/permohonan Anda dengan Nomor Tiket ${escapeHtml(item.tiket)} (${item.labelTipe || badge.label}), berikut informasi dari Admin Pelayanan UPTD PSDA WS Ciliwung-Cisadane:\n\nStatus: ${escapeHtml(item.status || 'Menunggu Verifikasi')}\n\nSalam,\nAdmin Pelayanan UPTD PSDA CILCIS\ndissda@jabarprov.go.id`
    );

    const card = document.createElement('div');
    card.className = 'p-5 rounded-3xl bg-slate-50 border border-slate-200/90 hover:border-sky-300 transition-all space-y-3 shadow-sm';
    card.innerHTML = `
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200/80 pb-3">
        <div class="flex flex-wrap items-center gap-2">
          <span class="font-mono font-black text-xs text-jabar-navy bg-white px-2.5 py-1 rounded-lg border border-slate-200 shadow-sm">${escapeHtml(item.tiket || 'TIKET')}</span>
          <span class="text-[11px] font-bold px-3 py-1 rounded-full border ${badge.bg} flex items-center gap-1.5">
            <i class="ph-bold ${badge.icon}"></i>
            <span>${escapeHtml(item.labelTipe || badge.label)}</span>
          </span>
          <span class="text-[11px] font-bold px-2.5 py-1 rounded-full border ${stClass}">${escapeHtml(item.status || 'Menunggu Verifikasi')}</span>
        </div>
        <div class="flex items-center gap-2 text-[11px] text-slate-400">
          <i class="ph-bold ph-clock"></i>
          <span>${formatTanggalIndo(item.tanggal)}</span>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs bg-white p-3.5 rounded-2xl border border-slate-100">
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase">Nama Pemohon / Pelapor</p>
          <p class="font-extrabold text-slate-800 mt-0.5">${escapeHtml(item.nama)}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase">Kontak WhatsApp & Email</p>
          <p class="font-bold text-emerald-700 mt-0.5">${escapeHtml(item.kontak)}</p>
          <p class="text-[11px] text-sky-700 font-semibold">${escapeHtml(item.email || '-')}</p>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase">Lokasi / Instansi / Kampus</p>
          <p class="font-bold text-slate-700 mt-0.5">${escapeHtml(item.lokasi || '-')}</p>
        </div>
      </div>

      <div class="bg-white p-3.5 rounded-2xl border border-slate-100 space-y-1.5">
        <p class="text-[10px] font-bold text-slate-400 uppercase">Rincian Laporan / Pengajuan</p>
        <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line">${escapeHtml(item.detail)}</p>
        ${item.lampiran ? `
          <div class="pt-2">
            <a href="api/lampiran.php?file=${encodeURIComponent(String(item.lampiran).split('/').pop())}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-[11px] font-bold inline-flex items-center gap-1.5">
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
          <select onchange="updateStatusPengaduan('${escapeHtml(item.tiket)}', this.value)" class="text-[11px] font-bold px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700">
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
            <a href="mailto:${escapeHtml(item.email)}?subject=${mailReplySubject}&body=${mailReplyBody}" class="px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold flex items-center gap-1 shadow-sm" title="Balas Email Pelapor">
              <i class="ph-bold ph-envelope"></i>
              <span>Email Pelapor</span>
            </a>
          ` : ''}

          <button onclick="hapusSatuPengaduan('${escapeHtml(item.tiket)}')" class="p-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 transition-colors" title="Hapus Laporan Ini">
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

