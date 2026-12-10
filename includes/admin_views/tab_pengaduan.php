      <!-- TAB 6: DAFTAR ASPIRASI / PENGADUAN / MAGANG / NARASUMBER MASUK -->
      <div id="tab-pengaduan" class="tab-content space-y-6">
        
        <!-- Kartu Statistik Kategori Layanan -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
          <div class="glass-panel rounded-2xl p-4 border border-white flex items-center justify-between">
            <div>
              <p class="text-[10px] font-bold text-slate-400 uppercase">Total Semua Layanan</p>
              <p id="countAllLayanan" class="text-xl font-black text-jabar-navy mt-0.5">0</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center text-lg">
              <i class="ph-bold ph-tray"></i>
            </div>
          </div>

          <div class="glass-panel rounded-2xl p-4 border border-white flex items-center justify-between">
            <div>
              <p class="text-[10px] font-bold text-slate-400 uppercase">Pengaduan Air</p>
              <p id="countPengaduanItem" class="text-xl font-black text-rose-600 mt-0.5">0</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-lg">
              <i class="ph-bold ph-megaphone"></i>
            </div>
          </div>

          <div class="glass-panel rounded-2xl p-4 border border-white flex items-center justify-between">
            <div>
              <p class="text-[10px] font-bold text-slate-400 uppercase">Pengajuan Magang/PKL</p>
              <p id="countPKLItem" class="text-xl font-black text-emerald-600 mt-0.5">0</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg">
              <i class="ph-bold ph-student"></i>
            </div>
          </div>

          <div class="glass-panel rounded-2xl p-4 border border-white flex items-center justify-between">
            <div>
              <p class="text-[10px] font-bold text-slate-400 uppercase">Permohonan Narsum</p>
              <p id="countNarsumItem" class="text-xl font-black text-amber-600 mt-0.5">0</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-lg">
              <i class="ph-bold ph-chalkboard-teacher"></i>
            </div>
          </div>

          <div class="glass-panel rounded-2xl p-4 border border-white flex items-center justify-between">
            <div>
              <p class="text-[10px] font-bold text-slate-400 uppercase">Pengajuan Data</p>
              <p id="countDataItem" class="text-xl font-black text-sky-600 mt-0.5">0</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center text-lg">
              <i class="ph-bold ph-database"></i>
            </div>
          </div>
        </div>

        <!-- Panel Notifikasi: Telegram Admin, Email Admin & Auto-Reply Pelapor -->
        <div class="glass-panel rounded-3xl p-6 border border-white space-y-4">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-xl flex-shrink-0">
                <i class="ph-bold ph-telegram-logo"></i>
              </div>
              <div>
                <h3 class="text-sm font-extrabold text-jabar-navy">Pengaturan Notifikasi Otomatis</h3>
                <p class="text-xs text-slate-500">Laporan baru dikirim ke Telegram bot admin & email admin. Pemohon menerima email bukti, serta email + WhatsApp saat permohonan disetujui.</p>
              </div>
            </div>
            <button type="button" onclick="toggleNotifConfigPanel()" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 self-start sm:self-auto">
              <i class="ph-bold ph-gear"></i>
              <span>Pengaturan Bot / SMTP / WhatsApp</span>
            </button>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-center gap-3">
              <i class="ph-fill ph-telegram-logo text-sky-600 text-2xl"></i>
              <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase">Bot Telegram ADMIN PSDA CILCIS</p>
                <p id="labelTelegramActive" class="font-black text-slate-800">Belum aktif - isi Bot Token</p>
              </div>
            </div>
            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-center gap-3">
              <i class="ph-fill ph-envelope-simple text-sky-600 text-2xl"></i>
              <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase">Email Admin Penerima Laporan</p>
                <p id="labelAdminEmailActive" class="font-black text-slate-800">dissda@jabarprov.go.id</p>
              </div>
            </div>
            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-center gap-3">
              <i class="ph-fill ph-paper-plane-tilt text-amber-600 text-2xl"></i>
              <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase">Email Pengirim Otomatis ke User</p>
                <p id="labelSenderEmailActive" class="font-black text-slate-800">dissda@jabarprov.go.id</p>
              </div>
            </div>
          </div>

          <form id="notifConfigForm" onsubmit="handleSaveNotifConfig(event)" class="hidden pt-3 border-t border-slate-200 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Email Admin & Pengirim Otomatis</label>
                <input type="email" id="cfgAdminEmail" value="dissda@jabarprov.go.id" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Gmail App Password (agar email terkirim via SMTP Gmail)</label>
                <input type="password" id="cfgSmtpPassword" placeholder="16 digit App Password" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Telegram Bot Token (dari @BotFather)</label>
                <input type="password" id="cfgTelegramToken" placeholder="123456789:AA..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Telegram Chat ID Admin (otomatis terdeteksi)</label>
                <input type="text" id="cfgTelegramChatId" placeholder="Terisi otomatis setelah admin menekan /start di bot" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white">
              </div>
              <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Token Gateway WhatsApp Fonnte (untuk WhatsApp otomatis ke pemohon saat disetujui)</label>
                <input type="password" id="cfgFonnteToken" placeholder="Token API Fonnte" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white">
              </div>
            </div>
            <p class="text-[11px] text-slate-500 leading-relaxed">Langkah Telegram: buat bot bernama <strong>ADMIN PSDA CILCIS</strong> lewat @BotFather, tempel token di atas, lalu dari akun Telegram admin buka bot dan tekan <strong>Start</strong>. Klik <strong>Simpan & Tes Telegram</strong>.</p>
            <div class="flex flex-wrap justify-end gap-2">
              <button type="button" onclick="handleTelegramTest()" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow">Simpan & Tes Telegram</button>
              <button type="submit" class="px-5 py-2 rounded-xl bg-jabar-navy text-white text-xs font-bold shadow">Simpan Konfigurasi</button>
            </div>
          </form>
        </div>

        <!-- Daftar Laporan Masuk -->
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-5">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
              <h3 class="text-base font-extrabold text-jabar-navy">Kotak Masuk Pelayanan Publik (Pengaduan, Magang & Narasumber)</h3>
              <p class="text-xs text-slate-500">Daftar seluruh laporan dan permohonan yang dikirimkan pengguna beserta data lengkapnya.</p>
            </div>
            <div class="flex items-center gap-2">
              <button onclick="loadCMSPengaduan()" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1 transition-colors">
                <i class="ph-bold ph-arrows-clockwise"></i>
                <span>Muat Ulang</span>
              </button>
              <button onclick="hapusSemuaPengaduan()" class="px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold flex items-center gap-1 transition-colors">
                <i class="ph-bold ph-trash"></i>
                <span>Kosongkan Semua</span>
              </button>
            </div>
          </div>

          <!-- Filter Kategori -->
          <div class="flex flex-wrap items-center gap-2 text-xs">
            <button type="button" onclick="filterCMSPengaduan('all')" id="filter-layanan-all" class="px-3.5 py-1.5 rounded-xl font-bold bg-jabar-navy text-white">Semua Layanan</button>
            <button type="button" onclick="filterCMSPengaduan('pengaduan')" id="filter-layanan-pengaduan" class="px-3.5 py-1.5 rounded-xl font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Pengaduan Air</button>
            <button type="button" onclick="filterCMSPengaduan('pkl')" id="filter-layanan-pkl" class="px-3.5 py-1.5 rounded-xl font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Pengajuan Magang / PKL</button>
            <button type="button" onclick="filterCMSPengaduan('narasumber')" id="filter-layanan-narasumber" class="px-3.5 py-1.5 rounded-xl font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Permohonan Narasumber</button>
            <button type="button" onclick="filterCMSPengaduan('data')" id="filter-layanan-data" class="px-3.5 py-1.5 rounded-xl font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Pengajuan Data</button>
          </div>

          <div id="cmsPengaduanContainer" class="space-y-4"></div>
        </div>
      </div>

