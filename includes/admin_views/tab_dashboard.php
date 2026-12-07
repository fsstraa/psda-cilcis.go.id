      <!-- TAB 0: DASHBOARD IKHTISAR -->
      <div id="tab-dashboard" class="tab-content active space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="glass-panel rounded-3xl p-6 border border-white flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-2xl flex-shrink-0">
              <i class="ph-bold ph-gauge"></i>
            </div>
            <div>
              <p class="text-xs text-slate-400 font-semibold uppercase">Pos Duga Air</p>
              <p id="statTotalPos" class="text-2xl font-black text-jabar-navy">4</p>
              <p class="text-[10px] text-emerald-600 font-bold">Aktif Telemetri</p>
            </div>
          </div>

          <div class="glass-panel rounded-3xl p-6 border border-white flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl flex-shrink-0">
              <i class="ph-bold ph-newspaper"></i>
            </div>
            <div>
              <p class="text-xs text-slate-400 font-semibold uppercase">Berita Publikasi</p>
              <p id="statTotalBerita" class="text-2xl font-black text-jabar-navy">3</p>
              <p class="text-[10px] text-slate-500 font-medium">Artikel Terbit</p>
            </div>
          </div>

          <div class="glass-panel rounded-3xl p-6 border border-white flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl flex-shrink-0">
              <i class="ph-bold ph-users"></i>
            </div>
            <div>
              <p class="text-xs text-slate-400 font-semibold uppercase">Pegawai & Staf</p>
              <p id="statTotalPegawai" class="text-2xl font-black text-jabar-navy">6</p>
              <p class="text-[10px] text-slate-500 font-medium">Data Aparatur</p>
            </div>
          </div>

          <div onclick="switchTab('tab-pengaduan')" class="glass-panel rounded-3xl p-6 border border-white hover:border-rose-200 cursor-pointer transition-all flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-2xl flex-shrink-0">
              <i class="ph-bold ph-tray"></i>
            </div>
            <div>
              <p class="text-xs text-slate-400 font-semibold uppercase">Layanan & Pengaduan</p>
              <p id="statTotalPengaduan" class="text-2xl font-black text-jabar-navy">0</p>
              <p class="text-[10px] text-rose-600 font-bold">Pengaduan, Magang & Narsum</p>
            </div>
          </div>
        </div>

        <!-- Ringkasan Laporan Pelayanan Terbaru di Dashboard Utama -->
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-4">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
              <h3 class="text-base font-extrabold text-jabar-navy flex items-center gap-2">
                <i class="ph-bold ph-bell-ringing text-rose-600"></i>
                <span>Laporan Pelayanan Masuk Terbaru (Pengaduan, Magang/PKL & Narasumber)</span>
              </h3>
              <p class="text-xs text-slate-500">Notifikasi dikirim ke Telegram bot admin & Email Admin (<strong>dissda@jabarprov.go.id</strong>).</p>
            </div>
            <button onclick="switchTab('tab-pengaduan')" class="px-3.5 py-2 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold flex items-center gap-1.5 self-start sm:self-auto">
              <span>Kelola Semua Laporan</span>
              <i class="ph-bold ph-arrow-right"></i>
            </button>
          </div>
          <div id="dashboardRecentPengaduan" class="space-y-3"></div>
        </div>

        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-5">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h3 class="text-base font-extrabold text-jabar-navy">Status TMA Real-Time & Konektor Telemetri</h3>
            <button type="button" onclick="sinkronisasiTMAResmiCMS()" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm transition-all self-start sm:self-auto">
              <i class="ph-bold ph-cloud-arrow-down"></i>
              <span>Sinkronkan API Resmi</span>
            </button>
          </div>

          <!-- Banner Integrasi Sumber API Telemetri Resmi (Khusus Dashboard Admin) -->
          <div class="bg-sky-50/70 rounded-2xl p-4 sm:p-5 border border-sky-200/80 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3">
              <div class="w-10 h-10 rounded-2xl bg-white border border-sky-200 text-sky-600 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                <i class="ph-bold ph-plugs-connected"></i>
              </div>
              <div>
                <div class="flex flex-wrap items-center gap-2">
                  <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-md bg-sky-100 text-sky-800">Konektor API Resmi Aktif</span>
                  <span id="tmaActiveSourceLabel" class="text-xs font-bold text-jabar-navy">Posko Banjir Dinas SDA (EWS)</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-0.5">Terhubung dengan jaringan Pos Duga Air (AWLR) resmi Kementerian PU (BBWS Ciliwung Cisadane), Dinas SDA, & Open API Kebencanaan:</p>
              </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
              <a href="https://fmscc.sdatelemetry.com/live-report" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl bg-white hover:bg-sky-50 text-slate-700 hover:text-sky-700 border border-slate-200 flex items-center gap-1 transition-all shadow-sm">
                <i class="ph-bold ph-broadcast text-sky-600"></i>
                <span>BBWS FMSCC</span>
                <i class="ph-bold ph-arrow-up-right text-[10px]"></i>
              </a>
              <a href="https://sih3.sdatelemetry.com/pos-duga-air" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl bg-white hover:bg-sky-50 text-slate-700 hover:text-sky-700 border border-slate-200 flex items-center gap-1 transition-all shadow-sm">
                <i class="ph-bold ph-waves text-emerald-600"></i>
                <span>SIH3 BBWS Cilicis</span>
                <i class="ph-bold ph-arrow-up-right text-[10px]"></i>
              </a>
              <a href="https://hkabbwscc.higertech.com/" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl bg-white hover:bg-sky-50 text-slate-700 hover:text-sky-700 border border-slate-200 flex items-center gap-1 transition-all shadow-sm">
                <i class="ph-bold ph-cpu text-amber-600"></i>
                <span>Telemetri AWLR</span>
                <i class="ph-bold ph-arrow-up-right text-[10px]"></i>
              </a>
              <a href="https://poskobanjir.dsdadki.web.id/" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl bg-white hover:bg-sky-50 text-slate-700 hover:text-sky-700 border border-slate-200 flex items-center gap-1 transition-all shadow-sm">
                <i class="ph-bold ph-shield-warning text-rose-600"></i>
                <span>Posko SDA</span>
                <i class="ph-bold ph-arrow-up-right text-[10px]"></i>
              </a>
              <a href="api/tma_resmi.php" target="_blank" class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 flex items-center gap-1 transition-all shadow-sm" title="Lihat Output Endpoint JSON Resmi">
                <i class="ph-bold ph-code"></i>
                <span>JSON API</span>
              </a>
            </div>
          </div>

          <div id="dashboardTMAStatus" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs"></div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
          <button onclick="switchTab('tab-tma')" class="glass-panel rounded-2xl p-4 border border-white hover:border-sky-300 text-center hover:shadow-lg transition-all group">
            <i class="ph-bold ph-gauge text-2xl text-sky-600 group-hover:scale-110 transition-transform block mx-auto mb-2"></i>
            <span class="text-xs font-bold text-slate-700">Update TMA</span>
          </button>
          <button onclick="switchTab('tab-berita')" class="glass-panel rounded-2xl p-4 border border-white hover:border-amber-300 text-center hover:shadow-lg transition-all group">
            <i class="ph-bold ph-plus-circle text-2xl text-amber-600 group-hover:scale-110 transition-transform block mx-auto mb-2"></i>
            <span class="text-xs font-bold text-slate-700">Tambah Berita</span>
          </button>
          <button onclick="switchTab('tab-slider')" class="glass-panel rounded-2xl p-4 border border-white hover:border-emerald-300 text-center hover:shadow-lg transition-all group">
            <i class="ph-bold ph-images text-2xl text-emerald-600 group-hover:scale-110 transition-transform block mx-auto mb-2"></i>
            <span class="text-xs font-bold text-slate-700">Kelola Slider</span>
          </button>
          <button onclick="switchTab('tab-profil')" class="glass-panel rounded-2xl p-4 border border-white hover:border-purple-300 text-center hover:shadow-lg transition-all group">
            <i class="ph-bold ph-users text-2xl text-purple-600 group-hover:scale-110 transition-transform block mx-auto mb-2"></i>
            <span class="text-xs font-bold text-slate-700">Kelola Pegawai</span>
          </button>
        </div>
      </div>

