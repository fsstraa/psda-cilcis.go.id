  <!-- ========================================================================= -->
  <!-- 1. LOGIN SCREEN OVERLAY                                                   -->
  <!-- ========================================================================= -->
  <div id="loginScreen" class="fixed inset-0 z-50 bg-jabar-dark flex items-center justify-center p-4 <?php echo $isPhpLoggedIn ? 'hidden' : ''; ?>">
    <div class="glass-panel rounded-3xl p-8 w-full max-w-md shadow-2xl space-y-6 border border-white/20">
      
      <div class="text-center space-y-3">
        <div class="flex items-center justify-center gap-3 mb-2">
          <img src="assets/images/logo-jabar.png" alt="Logo Jawa Barat" class="h-10 w-auto object-contain">
          <img src="assets/images/logo-dsda.png" alt="Logo DSDA Jawa Barat" class="h-9 w-auto object-contain">
          <img src="assets/images/logo-psda.png" alt="Logo UPTD PSDA CILCIS" class="h-10 w-auto object-contain">
        </div>
        <div class="w-14 h-14 rounded-2xl bg-jabar-navy text-jabar-gold border border-jabar-gold flex items-center justify-center text-3xl mx-auto shadow-lg">
          <i class="ph-bold ph-lock-key"></i>
        </div>
        <h2 class="text-xl font-black text-jabar-navy">Panel Admin CMS</h2>
        <p class="text-xs text-slate-500">UPTD PSDA Wilayah Sungai Ciliwung-Cisadane</p>
      </div>

      <form id="adminLoginForm" onsubmit="handleAdminLogin(event)" class="space-y-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Username Admin</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
              <i class="ph-bold ph-user text-base"></i>
            </span>
            <input type="text" id="loginUsername" required autocomplete="username" placeholder="Masukkan username admin" class="w-full text-xs pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-jabar-gold focus:outline-none">
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
              <i class="ph-bold ph-key text-base"></i>
            </span>
            <input type="password" id="loginPassword" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="w-full text-xs pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-jabar-gold focus:outline-none">
            <button type="button" onclick="toggleLoginPassVisibility()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-700" aria-label="Tampilkan kata sandi">
              <i id="loginPassEyeIcon" class="ph-bold ph-eye text-base"></i>
            </button>
          </div>
        </div>

        <div id="demoModeNotice" class="hidden p-3 rounded-2xl bg-amber-50 border border-amber-200 text-[11px] text-amber-800 space-y-2">
          <p class="font-semibold">Mode Pratinjau Statis (GitHub Pages): server autentikasi PHP tidak aktif pada hosting statis.</p>
          <button type="button" onclick="enterStaticDemoPreview()" class="w-full py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs transition-colors">
            Buka Pratinjau Dashboard (Hanya Browser Lokal)
          </button>
        </div>

        <div class="pt-2 space-y-2">
          <button type="submit" class="w-full py-3 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white font-bold text-xs shadow-md border border-jabar-gold/40 transition-all flex items-center justify-center gap-2">
            <i class="ph-bold ph-sign-in text-base text-jabar-gold"></i>
            <span>Masuk ke Panel Kendali</span>
          </button>
          
          <a href="index.php" class="w-full py-2.5 rounded-xl text-center text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors block">
            &larr; Kembali ke Portal Publik
          </a>
        </div>
      </form>

    </div>
  </div>

