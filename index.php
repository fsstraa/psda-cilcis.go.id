<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: index.php
 * Deskripsi: Halaman Utama Portal Publik (PHP Dynamic Architecture)
 * ==============================================================================
 */

require_once __DIR__ . '/includes/config.php';
$siteData = readJsonFile(DATA_FILE, []);
$hero = $siteData['hero'] ?? [
    'badge' => 'Pemerintah Provinsi Jawa Barat',
    'tagline' => 'Pengelolaan Sumber Daya Air Berkelanjutan, Berkeadilan, dan Siaga',
    'deskripsi' => 'UPTD PSDA Wilayah Sungai Ciliwung-Cisadane bertugas menyelenggarakan pemantauan tinggi muka air, operasi & pemeliharaan prasarana jaringan irigasi, serta perlindungan kawasan sungai.'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UPTD PSDA Wilayah Sungai Ciliwung - Cisadane | Dinas Sumber Daya Air Jawa Barat</title>
  <link rel="icon" type="image/png" href="assets/images/logo-psda.png">
  <meta property="og:title" content="UPTD PSDA Wilayah Sungai Ciliwung - Cisadane | Dinas Sumber Daya Air Jawa Barat">
  <meta property="og:description" content="Portal resmi UPTD PSDA WS Ciliwung - Cisadane: pemantauan tinggi muka air, layanan publik, profil wilayah, dan berita.">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="id_ID">
  <meta property="og:image" content="assets/images/logo-psda.png">
  
  <meta name="description" content="Portal Resmi UPTD Pengelolaan Sumber Daya Air Wilayah Sungai Ciliwung - Cisadane, Dinas Sumber Daya Air Pemerintah Provinsi Jawa Barat. Monitoring TMA Katulampa & Empang real-time, layanan publik, dan profil wilayah.">
  <meta name="keywords" content="PSDA, Ciliwung, Cisadane, Katulampa, TMA, Jawa Barat, Dinas SDA, Sungai, Irigasi">

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Tailwind CSS v3 via CDN -->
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

  <!-- Phosphor Icons CDN -->
  <script src="https://unpkg.com/@phosphor-icons/web"></script>

  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Custom CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/maplibre-gl@4.7.1/dist/maplibre-gl.css">
  <link rel="stylesheet" href="css/style.css?v=20261202-sec">
</head>

<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col selection:bg-sky-500 selection:text-white">

  <!-- HEADER MODULAR PHP DENGAN TRIPLE LOGO RESMI & NAV MULTI-VIEW -->
  <a href="#mainWorkspace" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-jabar-navy focus:text-white focus:px-4 focus:py-2 focus:rounded-xl focus:text-xs focus:font-bold">Lewati ke Konten Utama</a>

  <?php include __DIR__ . '/includes/header.php'; ?>

  <!-- ========================================================================= -->
  <!-- MAIN WORKSPACE: SEPARATE VIEW PANELS (SPA NAVIGATION)                     -->
  <!-- ========================================================================= -->
  <main id="mainWorkspace" class="flex-grow">

    <!-- ======================================================================= -->
    <!-- VIEW 1: BERANDA UTAMA (Hero Slider 2s + Particle + Quick Highlights)    -->
    <!-- ======================================================================= -->
    <section id="view-beranda" class="view-panel active">
      
      <!-- Hero Banner dengan Slider Foto 2 Detik & Partikel Air -->
      <div class="relative min-h-[580px] sm:min-h-[640px] bg-jabar-dark text-white overflow-hidden flex flex-col justify-between">
        <canvas id="particleCanvas"></canvas>
        <div id="heroSliderContainer" class="absolute inset-0 w-full h-full z-0"></div>

        <div class="absolute inset-0 bg-gradient-to-t from-jabar-dark via-jabar-dark/70 to-transparent z-10 pointer-events-none"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-jabar-dark via-jabar-dark/60 to-transparent z-10 pointer-events-none"></div>

        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 pb-16 w-full">
          <div class="max-w-3xl space-y-5">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-jabar-gold/40 text-jabar-gold text-xs font-bold shadow-lg">
              <i class="ph-fill ph-seal-check text-sm text-jabar-gold"></i>
              <span id="heroBadge"><?php echo htmlspecialchars($hero['badge']); ?></span>
            </div>

            <h1 id="heroTagline" class="text-3xl sm:text-5xl lg:text-6xl font-black text-white leading-tight tracking-tight">
              <?php echo htmlspecialchars($hero['tagline']); ?>
            </h1>

            <p id="heroDeskripsi" class="text-slate-300 text-sm sm:text-base lg:text-lg font-normal leading-relaxed max-w-2xl">
              <?php echo htmlspecialchars($hero['deskripsi']); ?>
            </p>

            <div class="pt-3 flex flex-wrap items-center gap-3">
              <button onclick="switchPublicView('tma')" class="px-6 py-3.5 rounded-2xl bg-gradient-to-r from-sky-500 to-sky-600 hover:from-sky-600 hover:to-sky-700 text-white font-bold text-xs uppercase tracking-wider shadow-lg shadow-sky-500/30 flex items-center gap-2 transform hover:-translate-y-0.5 transition-all">
                <i class="ph-bold ph-gauge text-base"></i>
                <span>Pantau Data TMA Real-Time</span>
              </button>
              
              <button onclick="switchPublicView('layanan')" class="px-6 py-3.5 rounded-2xl bg-white/15 hover:bg-white/25 text-white font-semibold text-xs backdrop-blur-md border border-white/20 flex items-center gap-2 transition-all">
                <i class="ph-bold ph-paper-plane-tilt text-base"></i>
                <span>Ajukan Layanan Publik</span>
              </button>
            </div>
          </div>
        </div>

        <div id="heroSlideIndicators" class="absolute bottom-20 left-4 sm:left-8 z-20 flex items-center gap-1.5"></div>

        <!-- Wave Effect SVG -->
        <div class="wave-container z-20">
          <svg class="wave-svg" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
            <defs>
              <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
            </defs>
            <g class="wave-animation">
              <use xlink:href="#gentle-wave" x="48" y="0" />
              <use xlink:href="#gentle-wave" x="48" y="3" />
              <use xlink:href="#gentle-wave" x="48" y="5" />
              <use xlink:href="#gentle-wave" x="48" y="7" />
            </g>
          </svg>
        </div>
      </div>

      <!-- Quick Summary Widget Section (TMA Glance & Quick Services) -->
      <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
          
          <!-- Banner Cepat TMA Real-time -->
          <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-sky-200/80 bg-gradient-to-br from-sky-50 to-blue-50/50 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
            <div class="flex items-center gap-4">
              <div class="w-14 h-14 rounded-2xl bg-sky-600 text-white flex items-center justify-center text-3xl shadow-lg shadow-sky-600/30 flex-shrink-0 animate-pulse">
                <i class="ph-bold ph-gauge"></i>
              </div>
              <div>
                <span class="text-[10px] font-bold text-sky-700 uppercase tracking-widest bg-sky-100 px-2.5 py-0.5 rounded-full">Telemetri Siaga Banjir</span>
                <h3 class="text-lg sm:text-xl font-black text-jabar-navy mt-1">Status Pantauan Muka Air Terkini</h3>
                <p class="text-xs text-slate-600 mt-0.5">Bendung Katulampa & Pos Empang termonitor secara real-time dari pos telemetri hulu Ciliwung.</p>
              </div>
            </div>

            <div class="flex items-center gap-3 flex-shrink-0">
              <button onclick="switchPublicView('tma')" class="px-5 py-3 rounded-2xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold shadow-md flex items-center gap-2 transition-all">
                <span>Buka Dashboard Lengkap TMA</span>
                <i class="ph-bold ph-arrow-right"></i>
              </button>
            </div>
          </div>
          <div id="berandaTMAMiniGrid" class="grid grid-cols-2 lg:grid-cols-4 gap-3 -mt-6 w-full"></div>

          <!-- 3 Layanan Cepat -->
          <div>
            <div class="text-center max-w-2xl mx-auto mb-8">
              <span class="text-xs font-bold text-jabar-gold uppercase tracking-widest bg-amber-50 px-3 py-1 rounded-full border border-jabar-gold/30">Pelayanan Terpadu</span>
              <h2 class="text-2xl font-black text-jabar-navy mt-2">Layanan Publik Online</h2>
              <p class="text-xs text-slate-500 mt-1">Pengajuan permohonan masyarakat dapat dilakukan secara cepat dan transparan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
              <!-- Layanan 1 -->
              <div onclick="switchPublicView('layanan'); openServiceModal('pengaduan');" class="glass-panel rounded-3xl p-6 border border-slate-200/80 hover:shadow-xl hover:-translate-y-1 transition-all cursor-pointer group">
                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                  <i class="ph-bold ph-chat-circle-dots"></i>
                </div>
                <h3 class="text-base font-black text-jabar-navy mt-4 group-hover:text-sky-600 transition-colors">Pengaduan & Aspirasi</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Laporan kerusakan tanggul, pendangkalan saluran irigasi, atau potensi banjir di sekitar Anda.</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center text-xs font-bold text-sky-600 gap-1">
                  <span>Isi Formulir</span>
                  <i class="ph-bold ph-arrow-right"></i>
                </div>
              </div>

              <!-- Layanan 2 -->
              <div onclick="switchPublicView('layanan'); openServiceModal('narasumber');" class="glass-panel rounded-3xl p-6 border border-slate-200/80 hover:shadow-xl hover:-translate-y-1 transition-all cursor-pointer group">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                  <i class="ph-bold ph-chalkboard-teacher"></i>
                </div>
                <h3 class="text-base font-black text-jabar-navy mt-4 group-hover:text-sky-600 transition-colors">Permohonan Narasumber</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Undangan narasumber teknis hidrologi, konservasi DAS, dan regulasi air untuk instansi/kampus.</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center text-xs font-bold text-sky-600 gap-1">
                  <span>Ajukan Surat</span>
                  <i class="ph-bold ph-arrow-right"></i>
                </div>
              </div>

              <!-- Layanan 3 -->
              <div onclick="switchPublicView('layanan'); openServiceModal('pkl');" class="glass-panel rounded-3xl p-6 border border-slate-200/80 hover:shadow-xl hover:-translate-y-1 transition-all cursor-pointer group">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                  <i class="ph-bold ph-student"></i>
                </div>
                <h3 class="text-base font-black text-jabar-navy mt-4 group-hover:text-sky-600 transition-colors">Layanan Magang / PKL</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Program Praktik Kerja Lapangan dan izin penelitian data hidrometri bagi mahasiswa & siswa.</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center text-xs font-bold text-sky-600 gap-1">
                  <span>Daftar Magang</span>
                  <i class="ph-bold ph-arrow-right"></i>
                </div>
              </div>
            </div>
          </div>

          <!-- Highlight Berita Terkini di Beranda -->
          <div class="pt-6 border-t border-slate-100">
            <div class="flex items-center justify-between mb-6">
              <div>
                <span class="text-xs font-bold text-sky-600 uppercase tracking-widest">Informasi Terkini</span>
                <h3 class="text-xl font-black text-jabar-navy mt-1">Kabar & Publikasi PSDA</h3>
              </div>
              <button onclick="switchPublicView('berita')" class="text-xs font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                <span>Lihat Semua Berita</span>
                <i class="ph-bold ph-arrow-right"></i>
              </button>
            </div>
            
            <div id="berandaBeritaGrid" class="grid grid-cols-1 md:grid-cols-3 gap-6"></div>
          </div>

        </div>
      </div>
    </section>

    <!-- ======================================================================= -->
    <!-- VIEW 2: MONITORING TINGGI MUKA AIR (TMA REAL-TIME)                        -->
    <!-- ======================================================================= -->
    <section id="view-tma" class="view-panel py-12 bg-slate-50 min-h-[70vh]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-slate-200 pb-6">
          <div>
            <div class="flex items-center gap-2 text-sky-600 font-extrabold text-xs uppercase tracking-widest mb-1">
              <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
              <span>Telemetri & Hidrometri Real-Time</span>
            </div>
            <h2 class="text-2xl sm:text-4xl font-black text-jabar-navy">Pemantauan Tinggi Muka Air (TMA)</h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">Data elevasi air terintegrasi dari seluruh pos pantau utama WS Ciliwung-Cisadane untuk peringatan dini banjir.</p>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <div class="bg-white px-3.5 py-2 rounded-2xl border border-slate-200 text-xs flex items-center gap-2 shadow-sm">
              <i class="ph-bold ph-clock-countdown text-amber-500"></i>
              <span class="text-slate-500">Waktu:</span>
              <span id="tmaSyncTime" class="font-bold text-slate-800">14:00:00 WIB</span>
            </div>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-3 py-2 rounded-2xl text-[11px] font-bold flex items-center gap-1.5">
              <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
              <span>Auto-Refresh Real-Time</span>
            </div>
            <button onclick="refreshTMADataManual()" class="px-3.5 py-2 rounded-2xl bg-jabar-navy hover:bg-jabar-blue text-white border border-jabar-gold/40 text-xs font-bold shadow-sm flex items-center gap-1.5 transition-all" title="Muat Ulang Data TMA Terkini">
              <i class="ph-bold ph-arrows-clockwise text-sm text-jabar-gold"></i>
              <span>Segarkan Data</span>
            </button>
          </div>
        </div>

        <div id="tmaCardsGrid" class="grid grid-cols-1 md:grid-cols-2 gap-8"></div>

        <!-- Visualisasi Historis TMA Modern & Smooth (Chart.js) -->
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xl space-y-5 relative overflow-hidden">
          <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-sky-500 via-emerald-500 to-violet-500"></div>
          <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
              <h3 class="text-base sm:text-lg font-black text-jabar-navy flex items-center gap-2">
                <i class="ph-bold ph-chart-line-up text-sky-600 text-xl"></i>
                <span>Hidrograf Fluktuasi Elevasi TMA Real-Time (6 Jam Terakhir)</span>
              </h3>
              <p class="text-xs text-slate-500 mt-0.5">Klik chip pos pantau di samping untuk menampilkan/menyembunyikan kurva, atau arahkan kursor pada grafik untuk melihat detail crosshair & ambang Siaga 4.</p>
            </div>
            <!-- Interactive Toggle Chips (Diisi dinamis oleh js/app.js) -->
            <div id="tmaChartLegend" class="flex flex-wrap items-center gap-2"></div>
          </div>

          <div class="h-80 sm:h-96 w-full relative">
            <canvas id="tmaChartCanvas"></canvas>
          </div>
        </div>

        <!-- Legend Ambang Batas Siaga Banjir -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-4">
          <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Kriteria Status Siaga Banjir Bendung Katulampa (Batas Elevasi):</h4>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800">
              <span class="font-black text-sm block">Normal</span>
              <span class="text-[11px] text-emerald-600">&le; 50 cm (Aman)</span>
            </div>
            <div class="p-3 rounded-2xl bg-sky-50 border border-sky-200 text-sky-800">
              <span class="font-black text-sm block">Siaga 4</span>
              <span class="text-[11px] text-sky-600">51 - 80 cm</span>
            </div>
            <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800">
              <span class="font-black text-sm block">Siaga 3</span>
              <span class="text-[11px] text-amber-600">81 - 150 cm</span>
            </div>
            <div class="p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800">
              <span class="font-black text-sm block">Siaga 2 / 1</span>
              <span class="text-[11px] text-rose-600">&gt; 150 cm (Bahaya)</span>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- ======================================================================= -->
    <!-- VIEW 3: PROFIL ORGANISASI, SLIDER KANTOR 2S & PEGAWAI BERGULIR 2S       -->
    <!-- ======================================================================= -->
    <section id="view-profil" class="view-panel py-12 bg-white min-h-[70vh]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <div class="text-center max-w-3xl mx-auto space-y-3">
          <span class="text-xs font-bold text-jabar-gold uppercase tracking-widest bg-amber-50 px-3 py-1 rounded-full border border-jabar-gold/30">Tentang Lembaga</span>
          <h2 class="text-2xl sm:text-4xl font-black text-jabar-navy">Profil Lembaga & Direktori Pegawai</h2>
          <p class="text-slate-500 text-xs sm:text-sm">Mengenal kedudukan hukum, tugas pokok, fungsi, fasilitas kantor, dan aparatur pengelola sumber daya air.</p>
        </div>

        <!-- Office & Facility Photo Slider (Bergulir Halus Otomatis 2 Detik) -->
        <div class="relative w-full h-72 sm:h-96 rounded-3xl overflow-hidden shadow-xl border border-slate-200 bg-slate-900 group">
          <div id="profilSliderContainer" class="absolute inset-0 w-full h-full"></div>
          <div class="absolute inset-0 bg-gradient-to-t from-jabar-dark/90 via-jabar-dark/40 to-transparent pointer-events-none"></div>
          
          <div class="absolute bottom-6 left-6 right-6 flex items-end justify-between pointer-events-none">
            <div class="text-white space-y-1 max-w-xl">
              <span class="text-[10px] font-bold text-jabar-gold uppercase tracking-wider bg-black/50 px-3 py-1 rounded-full backdrop-blur-md border border-white/10">Dokumentasi & Fasilitas Kantor</span>
              <h3 id="profilSlideTitle" class="text-lg sm:text-2xl font-black text-white">Gedung Kantor Operasional</h3>
              <p id="profilSlideDesc" class="text-xs text-slate-300">Kantor UPTD PSDA Wilayah Sungai Ciliwung - Cisadane di Jl. Paledang No. 35 Bogor.</p>
            </div>
            
            <div id="profilSlideIndicators" class="flex items-center gap-1.5 pointer-events-auto"></div>
          </div>
        </div>

        <!-- Visi & Misi Cards -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
          <div class="md:col-span-5 space-y-6">
            <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-slate-200/80 space-y-4 shadow-sm">
              <div class="w-12 h-12 rounded-2xl bg-jabar-navy text-jabar-gold flex items-center justify-center text-2xl border border-jabar-gold/40">
                <i class="ph-bold ph-eye"></i>
              </div>
              <h3 class="text-lg font-black text-jabar-navy">Visi Lembaga</h3>
              <p id="profilVisi" class="text-xs sm:text-sm text-slate-700 leading-relaxed font-semibold italic">
                "Terwujudnya Pengelolaan Sumber Daya Air yang Berkelanjutan, Berkeadilan, dan Berwawasan Lingkungan Menuju Jawa Barat Juara Lahir Batin."
              </p>
            </div>

            <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-slate-200/80 space-y-4 shadow-sm">
              <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center text-2xl">
                <i class="ph-bold ph-buildings"></i>
              </div>
              <h3 class="text-lg font-black text-jabar-navy">Kedudukan Organisasi</h3>
              <p id="profilDeskripsi" class="text-xs text-slate-600 leading-relaxed">
                UPTD PSDA Wilayah Sungai Ciliwung-Cisadane berada di bawah naungan Dinas Sumber Daya Air Provinsi Jawa Barat.
              </p>
            </div>
          </div>

          <div class="md:col-span-7 space-y-6">
            <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-slate-200/80 space-y-4 shadow-sm">
              <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl">
                  <i class="ph-bold ph-target"></i>
                </div>
                <h3 class="text-lg font-black text-jabar-navy">Tugas Pokok & Misi Strategis</h3>
              </div>
              <p id="profilTugasPokok" class="text-xs text-slate-600 leading-relaxed font-medium">
                Melaksanakan sebagian tugas teknis operasional Dinas di bidang pengelolaan sumber daya air.
              </p>
              <div class="pt-2">
                <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Misi Pembangunan SDA:</h4>
                <ul id="profilMisiList" class="space-y-2 text-xs text-slate-600"></ul>
              </div>
            </div>

            <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-slate-200/80 space-y-4 shadow-sm">
              <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center text-2xl">
                  <i class="ph-bold ph-list-checks"></i>
                </div>
                <h3 class="text-lg font-black text-jabar-navy">Fungsi Operasional UPTD</h3>
              </div>
              <ul id="profilFungsiList" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs text-slate-600"></ul>
            </div>
          </div>
        </div>

        <!-- Aparatur Pegawai (Bergulir Halus Otomatis Setiap 2 Detik) -->
        <div class="space-y-6 pt-6 border-t border-slate-100">
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
              <span class="text-xs font-bold text-sky-600 uppercase tracking-widest">Sumber Daya Manusia</span>
              <h3 class="text-xl sm:text-2xl font-black text-jabar-navy mt-1">Aparatur Pegawai & Pejabat Struktural</h3>
              <p class="text-slate-500 text-xs">Aparatur sipil negara dan pejabat teknis UPTD PSDA WS Ciliwung-Cisadane (Bergulir halus otomatis setiap 2 detik).</p>
            </div>
            
            <div id="pegawaiNavControls" class="flex items-center gap-2">
              <div class="text-xs font-bold text-slate-600 bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200 mr-2">
                Total: <span id="totalPegawaiBadge" class="text-sky-600 font-black">6</span>
              </div>
              <button onclick="prevPegawaiSlide()" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-sky-600 hover:text-white text-slate-700 flex items-center justify-center transition-all shadow-sm" title="Sebelumnya">
                <i class="ph-bold ph-caret-left text-base"></i>
              </button>
              <button onclick="nextPegawaiSlide()" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-sky-600 hover:text-white text-slate-700 flex items-center justify-center transition-all shadow-sm" title="Selanjutnya">
                <i class="ph-bold ph-caret-right text-base"></i>
              </button>
            </div>
          </div>

          <div id="pegawaiSliderViewport" class="pegawai-slider-viewport overflow-hidden py-3">
            <div id="pegawaiSliderTrack" class="pegawai-slider-track flex transition-transform duration-700 ease-in-out"></div>
          </div>
        </div>

      </div>
    </section>

    <!-- ======================================================================= -->
    <!-- VIEW 4: WILAYAH SATUAN PELAYANAN (SATPEL)                               -->
    <!-- ======================================================================= -->
    <section id="view-wilayah" class="view-panel py-12 bg-slate-50 min-h-[70vh]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-3xl mx-auto space-y-3">
          <span class="text-xs font-bold text-sky-600 uppercase tracking-widest bg-sky-50 px-3 py-1 rounded-full border border-sky-200">Teritorial Layanan</span>
          <h2 class="text-2xl sm:text-4xl font-black text-jabar-navy">4 Satuan Pelayanan (Satpel) Operasional</h2>
          <p class="text-slate-500 text-xs sm:text-sm">Wilayah kerja operasional UPTD PSDA WS Ciliwung-Cisadane mencakup 4 Satuan Pelayanan strategis lintas kabupaten/kota di Jawa Barat.</p>
        </div>

        <div id="satpelGridContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"></div>
      </div>
    </section>

    <!-- ======================================================================= -->
    <!-- VIEW 5: LAYANAN PUBLIK ONLINE                                           -->
    <!-- ======================================================================= -->
    <section id="view-layanan" class="view-panel py-12 bg-white min-h-[70vh]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-3xl mx-auto space-y-3">
          <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">Pelayanan Terbuka</span>
          <h2 class="text-2xl sm:text-4xl font-black text-jabar-navy">Pusat Layanan Publik Online</h2>
          <p class="text-slate-500 text-xs sm:text-sm">Silakan pilih jenis permohonan di bawah ini. Pengisian formulir online dilengkapi pengunggahan berkas digital dan notifikasi tiket resmi.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Card 1: Pengaduan -->
          <div class="glass-panel rounded-3xl p-8 border border-slate-200/80 flex flex-col justify-between hover:shadow-2xl transition-all space-y-6">
            <div class="space-y-4">
              <div class="w-14 h-14 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-3xl">
                <i class="ph-bold ph-megaphone"></i>
              </div>
              <h3 class="text-xl font-black text-jabar-navy">Pengaduan & Aspirasi Kerusakan Air</h3>
              <p class="text-xs text-slate-500 leading-relaxed">
                Laporkan kerusakan pintu air, tanggul jebol, pencemaran aliran sungai, atau hambatan debit saluran irigasi teknis di wilayah Anda.
              </p>
            </div>
            <button onclick="openServiceModal('pengaduan')" class="w-full py-3.5 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs uppercase tracking-wider shadow-md transition-all flex items-center justify-center gap-2">
              <i class="ph-bold ph-pencil-simple-line"></i>
              <span>Buat Laporan Pengaduan</span>
            </button>
          </div>

          <!-- Card 2: Narasumber -->
          <div class="glass-panel rounded-3xl p-8 border border-slate-200/80 flex flex-col justify-between hover:shadow-2xl transition-all space-y-6">
            <div class="space-y-4">
              <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-3xl">
                <i class="ph-bold ph-chalkboard-teacher"></i>
              </div>
              <h3 class="text-xl font-black text-jabar-navy">Permohonan Narasumber Teknis</h3>
              <p class="text-xs text-slate-500 leading-relaxed">
                Pengajuan narasumber/ahli hidrologi, konservasi DAS, dan mitigasi banjir untuk seminar, pelatihan, atau sosialisasi kelembagaan P3A.
              </p>
            </div>
            <button onclick="openServiceModal('narasumber')" class="w-full py-3.5 rounded-2xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs uppercase tracking-wider shadow-md transition-all flex items-center justify-center gap-2">
              <i class="ph-bold ph-envelope"></i>
              <span>Ajukan Permohonan</span>
            </button>
          </div>

          <!-- Card 3: PKL -->
          <div class="glass-panel rounded-3xl p-8 border border-slate-200/80 flex flex-col justify-between hover:shadow-2xl transition-all space-y-6">
            <div class="space-y-4">
              <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-3xl">
                <i class="ph-bold ph-student"></i>
              </div>
              <h3 class="text-xl font-black text-jabar-navy">Layanan Magang / PKL & Riset</h3>
              <p class="text-xs text-slate-500 leading-relaxed">
                Pendaftaran magang industri bagi mahasiswa/SMK serta permohonan data hidrometri untuk penelitian tugas akhir/skripsi.
              </p>
            </div>
            <button onclick="openServiceModal('pkl')" class="w-full py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider shadow-md transition-all flex items-center justify-center gap-2">
              <i class="ph-bold ph-graduation-cap"></i>
              <span>Daftar Magang / Riset</span>
            </button>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          <div class="lg:col-span-6 glass-panel rounded-3xl p-6 sm:p-8 border border-slate-200/80 space-y-4 shadow-sm">
            <h3 class="text-base font-black text-jabar-navy flex items-center gap-2"><i class="ph-bold ph-magnifying-glass text-sky-600 text-xl"></i><span>Lacak Status Tiket Layanan</span></h3>
            <p class="text-xs text-slate-500">Masukkan nomor tiket pada bukti pengiriman untuk melihat status permohonan Anda.</p>
            <form onsubmit="handleCekStatusTiket(event)" class="flex flex-col sm:flex-row gap-2">
              <input type="text" id="cekTiketInput" required placeholder="Contoh: ADU-1A2B3C" class="flex-1 text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none uppercase">
              <button type="submit" class="px-5 py-2.5 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold">Cek Status</button>
            </form>
            <div id="cekTiketResult" aria-live="polite"></div>
          </div>

          <div class="lg:col-span-6 glass-panel rounded-3xl p-6 sm:p-8 border border-slate-200/80 space-y-4 shadow-sm">
            <h3 class="text-base font-black text-jabar-navy flex items-center gap-2"><i class="ph-bold ph-scroll text-jabar-gold text-xl"></i><span>Maklumat &amp; Standar Pelayanan Publik</span></h3>
            <dl class="grid grid-cols-2 gap-3 text-xs">
              <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200"><dt class="text-slate-500 font-semibold">Biaya / Tarif</dt><dd class="font-black text-jabar-navy mt-0.5">Gratis (Rp 0)</dd></div>
              <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200"><dt class="text-slate-500 font-semibold">Waktu Pelayanan</dt><dd class="font-black text-jabar-navy mt-0.5">Senin - Jumat, 07:30 - 16:00 WIB</dd></div>
              <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200"><dt class="text-slate-500 font-semibold">Estimasi Respons</dt><dd class="font-black text-jabar-navy mt-0.5">1 - 3 hari kerja</dd></div>
              <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200"><dt class="text-slate-500 font-semibold">Bukti Layanan</dt><dd class="font-black text-jabar-navy mt-0.5">Tiket &amp; PDF resmi</dd></div>
            </dl>
          </div>
        </div>

      </div>
    </section>

    <!-- ======================================================================= -->
    <!-- VIEW 6: BERITA & INFORMASI PUBLIK                                       -->
    <!-- ======================================================================= -->
    <section id="view-berita" class="view-panel py-12 bg-slate-50 min-h-[70vh]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-6">
          <div>
            <span class="text-xs font-bold text-sky-600 uppercase tracking-widest">Kanal Berita & Pengumuman</span>
            <h2 class="text-2xl sm:text-4xl font-black text-jabar-navy mt-1">Publikasi Informasi Sumber Daya Air</h2>
            <p class="text-slate-500 text-xs sm:text-sm">Dokumentasi kegiatan operasional lapangan, pemeliharaan sungai, dan siaran pers resmi.</p>
          </div>
          <div class="w-full sm:w-72">
            <label for="beritaSearchInput" class="sr-only">Cari berita</label>
            <input type="search" id="beritaSearchInput" oninput="filterBeritaPublik()" placeholder="Cari judul atau topik berita..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
          </div>
        </div>
        <div id="beritaCategoryChips" class="flex flex-wrap gap-2"></div>

        <div id="beritaGridContainer" class="grid grid-cols-1 md:grid-cols-3 gap-8"></div>
      </div>
    </section>

    <!-- ======================================================================= -->
    <!-- VIEW 7: KONTAK KANTOR & PETA INTERAKTIF                                 -->
    <!-- ======================================================================= -->
    <section id="view-kontak" class="view-panel py-12 bg-white min-h-[70vh]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-3xl mx-auto space-y-3">
          <span class="text-xs font-bold text-jabar-gold uppercase tracking-widest bg-amber-50 px-3 py-1 rounded-full border border-jabar-gold/30">Hubungi Kami</span>
          <h2 class="text-2xl sm:text-4xl font-black text-jabar-navy">Kantor Pelayanan & Informasi</h2>
          <p class="text-slate-500 text-xs sm:text-sm">Kami siap melayani kebutuhan informasi dan aspirasi pengelolaan sumber daya air wilayah sungai Ciliwung-Cisadane.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          <div class="lg:col-span-5 space-y-6">
            <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-slate-200/80 space-y-5 shadow-sm">
              <h3 class="text-base font-black text-jabar-navy border-b border-slate-100 pb-3">Informasi Kantor Resmi</h3>

              <div class="space-y-4 text-xs">
                <a id="kontakAlamatLink" href="https://www.google.com/maps/place/6%C2%B035'51.4%22S+106%C2%B047'29.4%22E/@-6.597611,106.791500,165a,35y,352h,55t/data=!3m1!1e3" target="_blank" rel="noopener noreferrer" class="flex items-start gap-3.5 p-2.5 -mx-2.5 rounded-2xl hover:bg-sky-50/70 transition-all group">
                  <div class="w-9 h-9 rounded-xl bg-sky-100 text-sky-700 group-hover:bg-sky-600 group-hover:text-white flex items-center justify-center text-lg flex-shrink-0 mt-0.5 transition-colors">
                    <i class="ph-bold ph-map-pin"></i>
                  </div>
                  <div class="flex-1">
                    <p class="text-slate-400 font-semibold uppercase text-[10px] flex items-center gap-1">
                      <span>Alamat Gedung Kantor</span>
                      <i class="ph-bold ph-arrow-up-right text-[10px] text-sky-600"></i>
                    </p>
                    <p id="kontakAlamat" class="font-bold text-slate-800 group-hover:text-sky-700 mt-0.5 leading-relaxed transition-colors">Jl. Paledang No. 35, Bogor, Jawa Barat 16122</p>
                  </div>
                </a>

                <a id="kontakTeleponLink" href="tel:+622518355254" class="flex items-start gap-3.5 p-2.5 -mx-2.5 rounded-2xl hover:bg-emerald-50/70 transition-all group">
                  <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center text-lg flex-shrink-0 mt-0.5 transition-colors">
                    <i class="ph-bold ph-phone-call"></i>
                  </div>
                  <div class="flex-1">
                    <p class="text-slate-400 font-semibold uppercase text-[10px] flex items-center gap-1">
                      <span>Saluran Telepon Kantor </span>
                      <i class="ph-bold ph-arrow-up-right text-[10px] text-emerald-600"></i>
                    </p>
                    <p id="kontakTelepon" class="font-bold text-slate-800 group-hover:text-emerald-700 mt-0.5 transition-colors">(0251) 8355254</p>
                  </div>
                </a>

                <a id="kontakEmailLink" href="mailto:dissda@jabarprov.go.id" class="flex items-start gap-3.5 p-2.5 -mx-2.5 rounded-2xl hover:bg-blue-50/70 transition-all group">
                  <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 group-hover:bg-blue-600 group-hover:text-white flex items-center justify-center text-lg flex-shrink-0 mt-0.5 transition-colors">
                    <i class="ph-bold ph-envelope"></i>
                  </div>
                  <div class="flex-1">
                    <p class="text-slate-400 font-semibold uppercase text-[10px] flex items-center gap-1">
                      <span>Email Korespondensi </span>
                      <i class="ph-bold ph-arrow-up-right text-[10px] text-blue-600"></i>
                    </p>
                    <p id="kontakEmail" class="font-bold text-slate-800 group-hover:text-blue-700 mt-0.5 transition-colors">dissda@jabarprov.go.id</p>
                  </div>
                </a>

                <div class="flex items-start gap-3.5 p-2.5 -mx-2.5">
                  <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg flex-shrink-0 mt-0.5">
                    <i class="ph-bold ph-clock"></i>
                  </div>
                  <div>
                    <p class="text-slate-400 font-semibold uppercase text-[10px]">Jam Pelayanan</p>
                    <p id="kontakJamKerja" class="font-bold text-slate-800 mt-0.5">Senin - Jumat 07:30 - 16:00 WIB</p>
                  </div>
                </div>

                <a id="kontakInstagramLink" href="https://instagram.com/uptdpsdacilcis" target="_blank" rel="noopener noreferrer" class="flex items-start gap-3.5 p-2.5 -mx-2.5 rounded-2xl hover:bg-pink-50/70 transition-all group">
                  <div class="w-9 h-9 rounded-xl bg-pink-100 text-pink-700 group-hover:bg-pink-600 group-hover:text-white flex items-center justify-center text-lg flex-shrink-0 mt-0.5 transition-colors">
                    <i class="ph-bold ph-instagram-logo"></i>
                  </div>
                  <div class="flex-1">
                    <p class="text-slate-400 font-semibold uppercase text-[10px] flex items-center gap-1">
                      <span>Media Sosial Resmi </span>
                      <i class="ph-bold ph-arrow-up-right text-[10px] text-pink-600"></i>
                    </p>
                    <p id="kontakInstagram" class="font-bold text-slate-800 group-hover:text-pink-600 mt-0.5 transition-colors">@uptdpsdacilcis</p>
                  </div>
                </a>
              </div>
            </div>
          </div>

          <div class="lg:col-span-7">
            <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-slate-200/80 space-y-4 shadow-sm">
              <div class="flex items-start justify-between gap-3 flex-wrap">
                <div>
                  <h3 class="text-base font-black text-jabar-navy">Peta 3D Lokasi Gedung Kantor</h3>
                  <p id="kontakKoordinatText" class="text-[11px] text-slate-500">Koordinat: 6°35'51.4"S 106°47'29.4"E (-6.597611, 106.791500)</p>
                </div>
                <div class="flex items-center gap-3">
                  <a id="kontakDirectionsLink" href="https://www.google.com/maps/dir/?api=1&destination=-6.597611,106.791500" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                    <span>Rute</span>
                    <i class="ph-bold ph-navigation-arrow"></i>
                  </a>
                  <a id="kontakMaps3DLink" href="https://www.google.com/maps/place/6%C2%B035'51.4%22S+106%C2%B047'29.4%22E/@-6.597611,106.791500,165a,35y,352h,55t/data=!3m1!1e3" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                    <span>Buka Google Maps 3D</span>
                    <i class="ph-bold ph-arrow-square-out"></i>
                  </a>
                </div>
              </div>

              <div class="relative h-[380px] sm:h-[430px] w-full rounded-2xl overflow-hidden border border-slate-200 bg-slate-900 shadow-inner">
                <div id="officeMap3DCanvas" class="w-full h-full"></div>
                <iframe id="officeMapGmapsIframe" class="hidden w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Google Maps Lokasi Kantor UPTD PSDA"></iframe>

                <div id="gmapsPlaceCard" class="gmaps-place-card">
                  <div class="gmaps-place-info">
                    <p id="gmapsCardCoord" class="gmaps-place-title">6°35'51.4"S 106°47'29.4"E</p>
                    <p id="gmapsCardAddr" class="gmaps-place-sub">UPTD PSDA WS Ciliwung - Cisadane • Jl. Paledang No. 35, Bogor</p>
                    <a id="gmapsCardExternalLink" href="https://www.google.com/maps/place/6%C2%B035'51.4%22S+106%C2%B047'29.4%22E/@-6.597611,106.791500,165a,35y,352h,55t/data=!3m1!1e3" target="_blank" rel="noopener noreferrer" class="gmaps-place-link">Lihat di Google Maps 3D</a>
                  </div>
                  <a id="gmapsCardDirLink" href="https://www.google.com/maps/dir/?api=1&destination=-6.597611,106.791500" target="_blank" rel="noopener noreferrer" class="gmaps-place-dir" aria-label="Rute">
                    <i class="ph-bold ph-navigation-arrow"></i><span>Rute</span>
                  </a>
                </div>

                <div class="absolute bottom-3 left-3 z-10 flex gap-1 bg-white p-1 rounded-lg shadow-md border border-slate-200">
                  <button type="button" id="mapModeBtn-3d-satelit" onclick="setOfficeMapMode('3d-satelit')" class="map-mode-btn active">3D Satelit</button>
                  <button type="button" id="mapModeBtn-3d-peta" onclick="setOfficeMapMode('3d-peta')" class="map-mode-btn">3D Peta</button>
                  <button type="button" id="mapModeBtn-gmaps" onclick="setOfficeMapMode('gmaps')" class="map-mode-btn">Google Maps</button>
                </div>

                <div id="officeMapCamControls" class="gmaps-ctrl-stack">
                  <button type="button" id="btnToggle3DTilt" onclick="toggleOfficeMapTilt()" class="gmaps-ctrl-btn" title="Ganti 2D / 3D">2D</button>
                  <button type="button" id="btnOrbit3DMap" onclick="toggleOfficeMapOrbit()" class="gmaps-ctrl-btn" title="Putar 360°">360°</button>
                  <button type="button" onclick="resetOfficeMapCamera()" class="gmaps-ctrl-btn" title="Pusatkan ke kantor"><i class="ph-bold ph-crosshair"></i></button>
                </div>
              </div>

              <div class="flex items-center justify-between gap-3 flex-wrap text-[11px] text-slate-500">
                <span>Geser untuk navigasi • Klik kanan / 2 jari untuk memutar sudut 3D</span>
                <button type="button" onclick="copyOfficeCoordinates()" class="font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                  <i class="ph-bold ph-copy"></i><span>Salin koordinat</span>
                </button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

  </main>

  <!-- FOOTER MODULAR PHP DENGAN LOGO GEMBOK ADMIN CMS -->
  <?php include __DIR__ . '/includes/footer.php'; ?>

  <!-- MODAL DETAIL SATUAN PELAYANAN (SATPEL) -->
  <div id="modalSatpelDetail" class="modal-overlay hidden">
    <div class="glass-panel rounded-3xl p-6 sm:p-8 w-full max-w-xl max-h-[90vh] overflow-y-auto shadow-2xl space-y-6">
      <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-jabar-navy text-jabar-gold flex items-center justify-center text-xl border border-jabar-gold/40">
            <i class="ph-bold ph-map-trifold"></i>
          </div>
          <div>
            <h3 id="satpelDetailNama" class="text-base font-black text-jabar-navy">Satuan Pelayanan</h3>
            <p id="satpelDetailKode" class="text-xs text-slate-500 font-mono">Kode: SP-01</p>
          </div>
        </div>
        <button onclick="closeSatpelDetailModal()" class="p-2 rounded-xl hover:bg-slate-100 text-slate-400 hover:text-slate-700">
          <i class="ph-bold ph-x text-lg"></i>
        </button>
      </div>

      <div class="space-y-4 text-xs">
        <div>
          <span class="font-bold text-slate-700 uppercase tracking-wider text-[10px]">Cakupan Teritorial:</span>
          <p id="satpelDetailCakupan" class="text-slate-800 font-semibold mt-0.5 leading-relaxed">-</p>
        </div>

        <p id="satpelDetailDeskripsi" class="text-slate-600 leading-relaxed"></p>

        <div class="grid grid-cols-2 gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200">
          <div>
            <span class="font-bold text-slate-500 uppercase text-[9px]">Pos Pantau:</span>
            <p id="satpelDetailPos" class="font-black text-jabar-navy text-sm mt-0.5">-</p>
          </div>
          <div>
            <span class="font-bold text-slate-500 uppercase text-[9px]">Luas Wilayah:</span>
            <p id="satpelDetailLuas" class="font-black text-jabar-navy text-sm mt-0.5">-</p>
          </div>
          <div>
            <span class="font-bold text-slate-500 uppercase text-[9px]">Panjang Sungai:</span>
            <p id="satpelDetailSungai" class="font-black text-jabar-navy text-sm mt-0.5">-</p>
          </div>
        </div>

        <div>
          <span class="font-bold text-slate-700 uppercase tracking-wider text-[10px]">Sungai Utama:</span>
          <div id="satpelDetailSungaiUtama" class="flex flex-wrap gap-1.5 mt-1"></div>
        </div>

        <div>
          <span class="font-bold text-slate-700 uppercase tracking-wider text-[10px]">Infrastruktur:</span>
          <ul id="satpelDetailInfrastruktur" class="list-disc pl-4 mt-1 text-slate-600 space-y-0.5"></ul>
        </div>

        <div>
          <span class="font-bold text-slate-700 uppercase tracking-wider text-[10px]">Koordinator Satpel:</span>
          <p id="satpelDetailKoordinator" class="text-slate-800 font-bold mt-0.5">-</p>
        </div>

        <div>
          <span class="font-bold text-slate-700 uppercase tracking-wider text-[10px]">Alamat Posko / Kantor:</span>
          <p id="satpelDetailAlamat" class="text-slate-600 mt-0.5">-</p>
        </div>
      </div>

      <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
        <a id="satpelDetailMapLink" href="#" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-sky-600 hover:text-sky-700">Lihat Wilayah di Google Maps</a>
        <button onclick="closeSatpelDetailModal()" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
          Tutup Detail
        </button>
      </div>
    </div>
  </div>

  <!-- MODAL BACA BERITA -->
  <div id="modalDetailBerita" class="modal-overlay hidden" role="dialog" aria-modal="true" aria-labelledby="detailBeritaJudul">
    <div class="glass-panel rounded-3xl w-full max-w-2xl max-h-[92vh] overflow-y-auto shadow-2xl bg-white">
      <img id="detailBeritaFoto" src="" alt="" class="w-full h-56 object-cover" onerror="handleImgError(this)">
      <div class="p-6 sm:p-8 space-y-3">
        <span id="detailBeritaKategori" class="inline-block text-[10px] font-extrabold px-3 py-1 rounded-full bg-jabar-navy text-jabar-gold uppercase tracking-wider"></span>
        <p id="detailBeritaMeta" class="text-[11px] text-slate-400"></p>
        <h3 id="detailBeritaJudul" class="text-xl font-black text-jabar-navy leading-snug"></h3>
        <p id="detailBeritaIsi" class="text-sm text-slate-600 leading-relaxed whitespace-pre-line"></p>
        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
          <button type="button" onclick="shareCurrentBerita()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">Salin Tautan Berita</button>
          <button type="button" onclick="closeBeritaModal()" class="px-4 py-2.5 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL FORMULIR LAYANAN PUBLIK ONLINE -->
  <div id="modalLayananForm" class="modal-overlay hidden">
    <div class="glass-panel rounded-3xl p-6 sm:p-8 w-full max-w-2xl max-h-[92vh] overflow-y-auto shadow-2xl space-y-6">
      
      <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div class="flex items-center gap-3">
          <div id="modalLayananIcon" class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center text-xl">
            <i class="ph-bold ph-paper-plane-tilt"></i>
          </div>
          <div>
            <h3 id="modalLayananTitle" class="text-base font-black text-jabar-navy">Formulir Layanan</h3>
            <p id="modalLayananSubtitle" class="text-xs text-slate-500">Silakan lengkapi formulir di bawah ini</p>
          </div>
        </div>
        <button onclick="closeServiceModal()" class="p-2 rounded-xl hover:bg-slate-100 text-slate-400 hover:text-slate-700">
          <i class="ph-bold ph-x text-lg"></i>
        </button>
      </div>

      <form id="publicServiceForm" onsubmit="handlePublicServiceSubmit(event)" class="space-y-4">
        <input type="hidden" id="serviceTypeInput" value="pengaduan">

        <!-- Form Pengaduan Fields -->
        <div id="fieldsPengaduan" class="space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap (Sesuai KTP) *</label>
              <input type="text" id="pengaduanNama" required placeholder="Nama lengkap Anda" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp / HP (+62) *</label>
              <div class="flex items-center">
                <span class="bg-slate-100 border border-r-0 border-slate-200 px-3 py-2.5 rounded-l-xl text-xs text-slate-600 font-bold">+62</span>
                <input type="tel" id="pengaduanKontak" required placeholder="81234567890" class="w-full text-xs px-3.5 py-2.5 rounded-r-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Email Aktif *</label>
              <input type="email" id="pengaduanEmail" required placeholder="email@domain.com" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Laporan *</label>
              <select id="pengaduanKategori" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white font-medium">
                <option value="Kerusakan Tanggul">Kerusakan Tanggul / Pintu Air</option>
                <option value="Pendangkalan Irigasi">Pendangkalan / Sedimen Saluran Irigasi</option>
                <option value="Pencemaran Air">Pencemaran Limbah Aliran Sungai</option>
                <option value="Banjir dan Genangan">Luapan Banjir / Genangan Pemukiman</option>
                <option value="Lainnya">Lainnya</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Kejadian (Kecamatan, Kelurahan / Desa, Titik Sungai) *</label>
            <input type="text" id="pengaduanLokasi" required placeholder="Contoh: Jl. Tajur No. 12, Kec. Bogor Timur, Sempadan Sungai Ciliwung" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Uraian Detail Laporan Pengaduan *</label>
            <textarea id="pengaduanDetail" rows="3" required placeholder="Jelaskan kronologi, dampak terhadap warga, dan kondisi terkini..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
          </div>
        </div>

        <!-- Form Narasumber Fields -->
        <div id="fieldsNarasumber" class="space-y-4 hidden">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Instansi / Lembaga Pengundang *</label>
              <input type="text" id="narasumberInstansi" placeholder="Nama Universitas / Instansi / Komunitas" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nama PIC Penanggung Jawab *</label>
              <input type="text" id="narasumberNama" placeholder="Nama lengkap PIC" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp PIC (+62) *</label>
              <div class="flex items-center">
                <span class="bg-slate-100 border border-r-0 border-slate-200 px-3 py-2.5 rounded-l-xl text-xs text-slate-600 font-bold">+62</span>
                <input type="tel" id="narasumberKontak" placeholder="81234567890" class="w-full text-xs px-3.5 py-2.5 rounded-r-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Email Aktif *</label>
              <input type="email" id="narasumberEmail" placeholder="email@instansi.ac.id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Acara yang Dimohonkan *</label>
            <input type="date" id="narasumberTanggal" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Topik Bahasan & Tempat Acara *</label>
            <textarea id="narasumberDetail" rows="3" placeholder="Contoh: Webinar Konservasi Air DAS Ciliwung, via Zoom / Aula Kampus..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
          </div>
        </div>

        <!-- Form PKL / Riset Fields -->
        <div id="fieldsPKL" class="space-y-4 hidden">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nama Mahasiswa / Siswa Pemohon *</label>
              <input type="text" id="pklNama" placeholder="Nama lengkap Anda" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk Mahasiswa / NISN *</label>
              <input type="text" id="pklNIM" placeholder="NIM / NISN" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Asal Kampus / Sekolah *</label>
              <input type="text" id="pklKampus" placeholder="Contoh: Institut Pertanian Bogor" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Jurusan / Program Studi *</label>
              <input type="text" id="pklJurusan" placeholder="Contoh: Teknik Sipil & Lingkungan" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp (+62) *</label>
              <div class="flex items-center">
                <span class="bg-slate-100 border border-r-0 border-slate-200 px-3 py-2.5 rounded-l-xl text-xs text-slate-600 font-bold">+62</span>
                <input type="tel" id="pklKontak" placeholder="81234567890" class="w-full text-xs px-3.5 py-2.5 rounded-r-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Email Aktif *</label>
              <input type="email" id="pklEmail" placeholder="mahasiswa@kampus.ac.id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Rencana Periode Magang *</label>
            <input type="text" id="pklPeriode" placeholder="Contoh: 1 Juli - 31 Agustus 2026" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tujuan Magang / Judul Riset *</label>
            <textarea id="pklDetail" rows="2" placeholder="Tuliskan fokus bidang kajian atau tujuan praktik kerja..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
          </div>
        </div>

        <!-- Area Drag & Drop Berkas Lampiran -->
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">
            Unggah Berkas Pendukung (Surat Pengantar / Foto Bukti Lapangan)
          </label>
          <div id="dropZone" class="drop-zone">
            <input type="file" id="fileUploadInput" class="hidden" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" onchange="handleFileSelected(this.files)">
            <div class="space-y-1">
              <i class="ph-bold ph-cloud-arrow-up text-3xl text-sky-600"></i>
              <p class="text-xs font-bold text-slate-700">Tarik & Letakkan Berkas di Sini, atau <span class="text-sky-600 underline">Pilih File</span></p>
              <p class="text-[10px] text-slate-400">Mendukung format PDF, JPG, PNG (Maksimal ukuran 5MB)</p>
            </div>
          </div>
          <div id="uploadedFileInfo" class="hidden mt-2 p-3 bg-emerald-50 rounded-xl border border-emerald-200 flex items-center justify-between text-xs text-emerald-800">
            <span class="flex items-center gap-2">
              <i class="ph-bold ph-file-text text-base"></i>
              <span id="uploadedFileName" class="font-bold">dokumen.pdf</span>
              <span id="uploadedFileSize" class="text-[10px] text-emerald-600">(1.2 MB)</span>
            </span>
            <button type="button" onclick="clearUploadedFile()" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
          </div>
        </div>

        <!-- Tombol Aksi Form -->
        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
          <button type="button" onclick="closeServiceModal()" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
            Batal
          </button>
          <button type="submit" id="btnSubmitService" class="px-6 py-2.5 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold shadow-md border border-jabar-gold/40 flex items-center gap-2 transition-all">
            <i class="ph-bold ph-paper-plane-right text-base text-jabar-gold"></i>
            <span>Kirim Permohonan Resmi</span>
          </button>
        </div>
      </form>

    </div>
  </div>

  <!-- MODAL BUKTI PENGIRIMAN (DAPAT DIUNDUH PDF) -->
  <div id="modalBuktiLaporan" class="modal-overlay hidden">
    <div class="glass-panel rounded-3xl p-5 sm:p-7 w-full max-w-3xl max-h-[94vh] overflow-y-auto shadow-2xl space-y-4">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl shadow-sm">
            <i class="ph-fill ph-check-circle"></i>
          </div>
          <div>
            <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Laporan Berhasil Terkirim</span>
            <h3 class="text-base sm:text-lg font-black text-jabar-navy mt-0.5">Bukti Pengiriman Resmi</h3>
          </div>
        </div>
        <button onclick="closeBuktiLaporanModal()" class="p-2 rounded-xl hover:bg-slate-100 text-slate-400 hover:text-slate-700">
          <i class="ph-bold ph-x text-lg"></i>
        </button>
      </div>

      <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-slate-100 p-3">
        <div id="buktiReceiptPreview" class="mx-auto"></div>
      </div>

      <div class="flex flex-col sm:flex-row items-center justify-end gap-2">
        <button type="button" onclick="downloadBuktiPdf()" id="btnDownloadBukti" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow flex items-center justify-center gap-2 transition-all">
          <i class="ph-bold ph-file-pdf text-base"></i>
          <span>Unduh Bukti (PDF)</span>
        </button>
        <button type="button" onclick="closeBuktiLaporanModal()" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold transition-all">
          Selesai
        </button>
      </div>
    </div>
  </div>

  <div id="toastContainer" class="fixed bottom-6 right-6 z-50 space-y-2 pointer-events-none flex flex-col items-end"></div>

  <!-- SCRIPTS LOGIKA DATA & APLIKASI -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/maplibre-gl@4.7.1/dist/maplibre-gl.js"></script>
  <script src="js/data.js?v=20261202-sec"></script>
  <script src="js/app.js?v=20261202-sec"></script>
</body>
</html>
