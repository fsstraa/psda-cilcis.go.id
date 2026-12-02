<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: admin.php
 * Deskripsi: Panel Admin CMS Berbasis PHP & Session Security
 * ==============================================================================
 */

require_once __DIR__ . '/includes/config.php';

// Cek status autentikasi session
$isPhpLoggedIn = isAdminLoggedIn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Admin CMS | UPTD PSDA WS Ciliwung - Cisadane</title>
  <meta name="csrf-token" content="<?php echo htmlspecialchars(getCsrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          colors: {
            jabar: {
              gold: '#d4af37',
              goldLight: '#f59e0b',
              navy: '#0f2b5c',
              dark: '#071938',
              blue: '#1a4480',
            }
          }
        }
      }
    }
  </script>

  <script src="https://unpkg.com/@phosphor-icons/web"></script>
  <link rel="icon" type="image/png" href="assets/images/logo-psda.png">
  <link rel="stylesheet" href="css/style.css?v=20261202-sec">

  <style>
    .tab-content { display: none; }
    .tab-content.active { display: block; }
    .tab-nav-btn { transition: all 0.2s ease; }
    .slider-thumb {
      width: 80px; height: 60px; object-fit: cover;
      border-radius: 10px; border: 2px solid #e2e8f0;
    }
    .slider-thumb.active-thumb { border-color: #0284c7; }
  </style>
</head>

<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col">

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

    <!-- CONTENT WORKSPACE AREA -->
    <main class="flex-1 overflow-y-auto p-6 sm:p-10">
      <div id="defaultPasswordBanner" class="hidden mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-300 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-amber-900 shadow-sm">
        <div class="flex items-start gap-3">
          <i class="ph-fill ph-warning-octagon text-xl text-amber-600 mt-0.5 flex-shrink-0"></i>
          <div>
            <p class="font-extrabold">Peringatan Keamanan: Kata Sandi Awal Masih Digunakan</p>
            <p class="text-amber-800 mt-0.5">Sebelum portal ditayangkan pada domain resmi <strong>.go.id</strong>, segera ganti username dan kata sandi administrator.</p>
          </div>
        </div>
        <button type="button" onclick="openSecurityPasswordSection()" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold flex-shrink-0">
          Ganti Kata Sandi Sekarang
        </button>
      </div>
      
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200 mb-8">
        <div>
          <span class="text-[10px] font-bold text-sky-600 uppercase tracking-widest bg-sky-50 px-2.5 py-1 rounded-full">Dashboard Administrator</span>
          <h1 id="pageTitle" class="text-2xl font-black text-jabar-navy mt-1">Ikhtisar Portal UPTD PSDA</h1>
        </div>

        <div class="flex items-center gap-3">
          <a href="index.php" target="_blank" class="px-4 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold border border-slate-200 shadow-sm flex items-center gap-1.5 transition-all">
            <i class="ph-bold ph-arrow-square-out text-sm"></i>
            <span>Buka Portal Publik</span>
          </a>
        </div>
      </div>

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

      <!-- TAB 1: UPDATE POS TMA -->
      <div id="tab-tma" class="tab-content space-y-8">
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-6">
          <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
              <h3 class="text-base font-extrabold text-jabar-navy">Sinkronisasi Telemetri Resmi & Override Pos TMA</h3>
              <p class="text-xs text-slate-500 mt-0.5">Terintegrasi dengan BBWS Ciliwung Cisadane (SIH3/FMSCC), Posko Banjir Dinas SDA, & PetaBencana Open API.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <button type="button" onclick="sinkronisasiTMAResmiCMS()" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-md transition-all">
                <i class="ph-bold ph-cloud-arrow-down"></i>
                <span>Tarik Data API Resmi (BBWS / DSDA)</span>
              </button>
              <button type="button" onclick="simulasikanFluktuasiTMA()" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 transition-all">
                <i class="ph-bold ph-arrows-clockwise"></i>
                <span>Uji Simulasi</span>
              </button>
            </div>
          </div>

          <form onsubmit="handleSaveTMA(event)" class="space-y-6">
            <div id="tmaFormContainer" class="grid grid-cols-1 md:grid-cols-2 gap-6"></div>
            <div class="flex justify-end">
              <button type="submit" class="px-6 py-3 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold shadow-md border border-jabar-gold/40 flex items-center gap-2 transition-all">
                <i class="ph-bold ph-floppy-disk text-jabar-gold"></i>
                <span>Simpan & Sinkronisasi Data TMA</span>
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- TAB 2: PROFIL, TUPOKSI & APARATUR PEGAWAI -->
      <div id="tab-profil" class="tab-content space-y-8">
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-6">
          <h3 class="text-base font-extrabold text-jabar-navy">Edit Visi, Misi & Tupoksi Lembaga</h3>
          <form onsubmit="handleSaveTupoksiCMS(event)" class="space-y-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Visi Lembaga</label>
              <textarea id="cmsProfilVisi" rows="2" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Kedudukan & Gambaran Umum</label>
              <textarea id="cmsProfilDeskripsi" rows="3" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Tugas Pokok</label>
              <textarea id="cmsProfilTugasPokok" rows="2" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
            </div>
            <div class="flex justify-end">
              <button type="submit" class="px-5 py-2.5 rounded-xl bg-jabar-navy text-white text-xs font-bold shadow-md">Simpan Teks Tupoksi</button>
            </div>
          </form>
        </div>

        <!-- Kelola Pegawai -->
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-6">
          <h3 class="text-base font-extrabold text-jabar-navy">Manajemen Pegawai & Pejabat Struktural</h3>
          
          <form onsubmit="handleTambahPegawaiCMS(event)" class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
              <i class="ph-bold ph-user-plus text-sky-600"></i>
              <span>Tambah Pegawai Baru</span>
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Lengkap & Gelar</label>
                <input type="text" id="newPegawaiNama" required placeholder="Nama lengkap beserta gelar resmi" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">NIP</label>
                <input type="text" id="newPegawaiNIP" required placeholder="19800101 200501 1 001" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Jabatan</label>
                <input type="text" id="newPegawaiJabatan" required placeholder="Contoh: Koordinator Satpel Ciliwung" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Bidang / Unit</label>
                <input type="text" id="newPegawaiBidang" required placeholder="Pimpinan / Satpel / Hidrologi" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Foto Profil</label>
                <div class="flex gap-3 items-start">
                  <div class="flex-1">
                    <label class="text-[10px] text-sky-700 font-bold mb-1 block">Upload File Foto (JPG/PNG)</label>
                    <input type="file" id="newPegawaiFotoFile" accept="image/*" onchange="previewPegawaiFoto(this)" class="w-full text-xs rounded-xl border border-slate-200 bg-white px-2 py-1.5 cursor-pointer">
                  </div>
                  <div class="flex-1">
                    <label class="text-[10px] text-slate-500 font-bold mb-1 block">ATAU URL Foto Online</label>
                    <input type="url" id="newPegawaiFotoURL" placeholder="https://..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
                  </div>
                  <div class="flex-shrink-0">
                    <label class="text-[10px] text-slate-500 font-bold mb-1 block">Preview</label>
                    <img id="prevPegawaiFoto" src="assets/images/logo-psda.png" alt="Preview" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                  </div>
                </div>
              </div>
            </div>
            <div class="flex justify-end">
              <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow flex items-center gap-1.5 transition-all">
                <i class="ph-bold ph-plus-circle"></i>
                <span>Tambah Pegawai Baru</span>
              </button>
            </div>
          </form>

          <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
              <thead class="bg-slate-100 text-slate-600 font-bold uppercase text-[10px]">
                <tr>
                  <th class="p-3 rounded-l-xl">Foto</th>
                  <th class="p-3">Nama Pegawai</th>
                  <th class="p-3">NIP</th>
                  <th class="p-3">Jabatan</th>
                  <th class="p-3 text-right rounded-r-xl">Aksi</th>
                </tr>
              </thead>
              <tbody id="cmsPegawaiTableBody" class="divide-y divide-slate-100"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- TAB 3: MANAJEMEN BERITA & PENGUMUMAN -->
      <div id="tab-berita" class="tab-content space-y-8">
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-4">
          <h3 class="text-base font-extrabold text-jabar-navy">Tambah Berita / Pengumuman Baru</h3>

          <form id="formTambahBerita" onsubmit="handleTambahBerita(event)" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita</label>
                <input type="text" id="beritaJudul" required placeholder="Tuliskan judul berita..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                <select id="beritaKategori" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white font-medium">
                  <option value="Mitigasi">Mitigasi Banjir</option>
                  <option value="Pemeliharaan">Pemeliharaan</option>
                  <option value="Konservasi">Konservasi</option>
                  <option value="Pengumuman">Pengumuman</option>
                  <option value="Kegiatan">Kegiatan Lapangan</option>
                </select>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Penulis / Unit</label>
                <input type="text" id="beritaPenulis" value="Humas UPTD PSDA" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">URL Foto Dokumentasi</label>
                <input type="text" id="beritaFoto" value="uploads/images/img_20261123_083648_344182fb.jpg" placeholder="uploads/images/... atau URL gambar" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Berita</label>
              <textarea id="beritaRingkasan" rows="3" required placeholder="Deskripsikan berita secara ringkas..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
            </div>

            <div class="flex justify-end">
              <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md flex items-center gap-1.5 transition-all">
                <i class="ph-bold ph-plus-circle"></i>
                <span>Publikasikan Berita</span>
              </button>
            </div>
          </form>
        </div>

        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-4">
          <h3 class="text-base font-extrabold text-jabar-navy">Daftar Berita Aktif</h3>
          <div id="cmsBeritaListContainer" class="space-y-3"></div>
        </div>
      </div>

      <!-- TAB 4: KELOLA FOTO SLIDER -->
      <div id="tab-slider" class="tab-content space-y-8">
        <!-- SLIDER BERANDA -->
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-6">
          <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
              <h3 class="text-base font-extrabold text-jabar-navy flex items-center gap-2">
                <i class="ph-bold ph-house text-jabar-gold"></i>
                <span>Foto Slider Beranda (Maks 5 Foto, Rotasi 2 Detik)</span>
              </h3>
              <p class="text-xs text-slate-500 mt-1">Foto akan bergantian secara otomatis setiap 2 detik di halaman beranda.</p>
            </div>
            <span id="berandaSliderCount" class="text-xs font-black px-3 py-1.5 rounded-full bg-sky-100 text-sky-700 border border-sky-200">0 / 5 Foto</span>
          </div>

          <div id="berandaSliderPreview" class="flex flex-wrap gap-3"></div>

          <div id="berandaSliderAddForm" class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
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
                <input type="url" id="berandaSlideURL" placeholder="uploads/images/... atau https://..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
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
          </div>
        </div>

        <!-- SLIDER PROFIL -->
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-6">
          <div>
            <h3 class="text-base font-extrabold text-jabar-navy flex items-center gap-2">
              <i class="ph-bold ph-buildings text-sky-600"></i>
              <span>Foto Fasilitas Kantor di Halaman Profil (Rotasi 2 Detik)</span>
            </h3>
            <p class="text-xs text-slate-500 mt-1">Foto kantor, ruangan, dan dokumentasi kegiatan yang tampil di halaman Profil Organisasi.</p>
          </div>

          <div id="profilSliderPreview" class="flex flex-wrap gap-3"></div>

          <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
              <i class="ph-bold ph-plus-square text-sky-600"></i>
              <span>Tambah Foto Kantor / Fasilitas</span>
            </h4>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Upload File Gambar (JPG/PNG)</label>
                <input type="file" id="profilSlideFile" accept="image/*" onchange="previewProfilSlide(this)" class="w-full text-xs rounded-xl border border-slate-200 bg-white px-2 py-1.5 cursor-pointer">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">ATAU URL Gambar Online</label>
                <input type="url" id="profilSlideURL" placeholder="uploads/images/... atau https://..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Judul Foto</label>
                <input type="text" id="profilSlideJudul" placeholder="Contoh: Ruang Command Center" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Keterangan</label>
                <input type="text" id="profilSlideKeterangan" placeholder="Deskripsi singkat..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>

            <div id="profilSlidePreviewWrap" class="hidden">
              <label class="block text-[11px] font-bold text-slate-500 mb-1">Preview Foto:</label>
              <img id="profilSlidePreviewImg" src="" alt="Preview" class="h-32 object-cover rounded-xl border border-slate-200">
            </div>

            <div class="flex justify-end gap-2">
              <button type="button" onclick="clearProfilSlideForm()" class="px-4 py-2 rounded-xl bg-slate-200 text-slate-700 text-xs font-bold transition-all hover:bg-slate-300">Reset</button>
              <button type="button" onclick="handleAddProfilSlider()" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow flex items-center gap-1.5 transition-all">
                <i class="ph-bold ph-plus-circle"></i>
                <span>Tambahkan ke Slider Profil</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 5: EDIT INFORMASI KONTAK & HERO PORTAL -->
      <div id="tab-kontak" class="tab-content space-y-8">
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-6">
          <h3 class="text-base font-extrabold text-jabar-navy">Perbarui Informasi Kontak Resmi Instansi</h3>

          <form id="formEditKontak" onsubmit="handleSaveKontakCMS(event)" class="space-y-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Kantor</label>
              <input type="text" id="cmsAlamat" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Titik Koordinat Peta Kantor (format DMS atau desimal)</label>
              <input type="text" id="cmsKoordinat" placeholder="6°35'51.4&quot;S 106°47'29.4&quot;E atau -6.597611, 106.791500" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Telepon</label>
                <input type="text" id="cmsTelepon" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email Resmi</label>
                <input type="email" id="cmsEmail" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jam Pelayanan</label>
                <input type="text" id="cmsJamKerja" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Akun Instagram</label>
                <input type="text" id="cmsInstagram" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end">
              <button type="submit" class="px-6 py-2.5 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white font-bold text-xs shadow-md border border-jabar-gold/40 transition-all">
                Simpan Perubahan Kontak
              </button>
            </div>
          </form>
        </div>

        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-4">
          <h3 class="text-base font-extrabold text-jabar-navy">Edit Teks Hero Banner & Tagline Utama</h3>
          <form onsubmit="handleSaveHeroCMS(event)" class="space-y-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Badge Atas</label>
              <input type="text" id="cmsHeroBadge" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Tagline Judul Utama</label>
              <input type="text" id="cmsHeroTagline" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Pengantar</label>
              <textarea id="cmsHeroDeskripsi" rows="3" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
            </div>
            <div class="flex justify-end">
              <button type="submit" class="px-5 py-2.5 rounded-xl bg-jabar-navy text-white text-xs font-bold shadow-md transition-all">Simpan Banner Hero</button>
            </div>
          </form>
        </div>

        <div id="securityAccountCard" class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-jabar-navy text-jabar-gold flex items-center justify-center text-xl">
              <i class="ph-bold ph-shield-check"></i>
            </div>
            <div>
              <h3 class="text-base font-extrabold text-jabar-navy">Keamanan Akun Administrator (Ganti Username &amp; Kata Sandi)</h3>
              <p class="text-xs text-slate-500">Kata sandi disimpan dalam bentuk hash Bcrypt di server (minimal 8 karakter).</p>
            </div>
          </div>
          <form id="formChangeAdminPass" onsubmit="handleChangeAdminPassword(event)" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Username Administrator</label>
                <input type="text" id="secNewUsername" required minlength="3" maxlength="32" placeholder="admin" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Saat Ini *</label>
                <input type="password" id="secCurrentPassword" required autocomplete="current-password" placeholder="Masukkan kata sandi saat ini" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Baru (Min. 8 Karakter) *</label>
                <input type="password" id="secNewPassword" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter kombinasi kuat" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru *</label>
                <input type="password" id="secConfirmPassword" required minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi baru" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end">
              <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition-all">
                Perbarui Kredensial Admin
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- TAB 6: DAFTAR ASPIRASI / PENGADUAN / MAGANG / NARASUMBER MASUK -->
      <div id="tab-pengaduan" class="tab-content space-y-6">
        
        <!-- Kartu Statistik Kategori Layanan -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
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
          </div>

          <div id="cmsPengaduanContainer" class="space-y-4"></div>
        </div>
      </div>

    </main>
  </div>

  <div id="adminToastContainer" class="fixed bottom-6 right-6 z-50 space-y-2 pointer-events-none flex flex-col items-end"></div>

  <script src="js/data.js?v=20261202-sec"></script>
  <script src="js/cms.js?v=20261202-sec"></script>
</body>
</html>
