  <!-- ========================================================================= -->
  <!-- 2. MAIN CMS DASHBOARD                                                     -->
  <!-- ========================================================================= -->
  <div id="adminApp" class="flex-1 flex flex-col md:flex-row <?php echo $isPhpLoggedIn ? '' : 'hidden'; ?> min-h-screen">
    
    <!-- SIDEBAR macOS-LIKE -->
    <aside class="w-full md:w-64 bg-jabar-dark text-slate-300 flex flex-col justify-between border-r border-slate-800 flex-shrink-0">
      <div>
        <div class="p-6 border-b border-slate-800/80">
          <div class="flex items-center gap-2 mb-4">
            <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
            <span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>
            <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
            <span class="text-[10px] font-mono text-slate-500 ml-2">cms.psda.cilcis</span>
          </div>
          <div class="flex items-center gap-2.5">
            <img src="assets/images/logo-psda.png" alt="Logo PSDA" class="h-9 w-auto object-contain drop-shadow-[0_0_6px_rgba(255,255,255,0.85)]">
            <div>
              <h2 class="text-xs font-black text-white">CMS PSDA CILCIS</h2>
              <p class="text-[9px] text-jabar-gold">Provinsi Jawa Barat</p>
            </div>
          </div>
        </div>

        <nav class="p-4 space-y-1.5 text-xs">
          <button onclick="switchTab('tab-dashboard')" id="nav-tab-dashboard" class="tab-nav-btn w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold bg-jabar-navy text-jabar-gold border border-jabar-gold/30 shadow-md">
            <i class="ph-bold ph-chart-polar text-base"></i>
            <span>Dashboard Ikhtisar</span>
          </button>

          <button onclick="switchTab('tab-tma')" id="nav-tab-tma" class="tab-nav-btn w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition-all">
            <i class="ph-bold ph-gauge text-base"></i>
            <span>Update Pos TMA</span>
          </button>
          
          <button onclick="switchTab('tab-profil')" id="nav-tab-profil" class="tab-nav-btn w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition-all">
            <i class="ph-bold ph-identification-card text-base"></i>
            <span>Profil & Pegawai</span>
          </button>

          <button onclick="switchTab('tab-berita')" id="nav-tab-berita" class="tab-nav-btn w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition-all">
            <i class="ph-bold ph-newspaper text-base"></i>
            <span>Manajemen Berita</span>
          </button>
          
          <button onclick="switchTab('tab-slider')" id="nav-tab-slider" class="tab-nav-btn w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition-all">
            <i class="ph-bold ph-images text-base"></i>
            <span>Kelola Foto Slider</span>
          </button>
          
          <button onclick="switchTab('tab-kontak')" id="nav-tab-kontak" class="tab-nav-btn w-full flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition-all">
            <i class="ph-bold ph-address-book text-base"></i>
            <span>Kontak & Hero Banner</span>
          </button>

          <button onclick="switchTab('tab-pengaduan')" id="nav-tab-pengaduan" class="tab-nav-btn w-full flex items-center justify-between px-4 py-2.5 rounded-xl font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition-all">
            <span class="flex items-center gap-3">
              <i class="ph-bold ph-tray text-base"></i>
              <span>Layanan & Pengaduan</span>
            </span>
            <span id="sidebarPengaduanBadge" class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white">0</span>
          </button>
        </nav>
      </div>

      <div class="p-4 border-t border-slate-800 bg-slate-950 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-full bg-jabar-gold/20 text-jabar-gold flex items-center justify-center text-xs font-bold">
            ADM
          </div>
          <div class="text-[11px]">
            <p id="sidebarAdminUsername" class="font-bold text-white">Administrator</p>
            <p id="sidebarAdminModeLabel" class="text-[9px] text-emerald-400">Sesi Terenkripsi Aktif</p>
          </div>
        </div>
        <button onclick="handleAdminLogout()" title="Keluar dari CMS" class="p-2 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-slate-900 transition-colors">
          <i class="ph-bold ph-sign-out text-lg"></i>
        </button>
      </div>
    </aside>

