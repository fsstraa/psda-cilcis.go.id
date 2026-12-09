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
  <link rel="stylesheet" href="css/style.css?v=20261207-clean">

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

  <?php include __DIR__ . '/includes/admin_views/login.php'; ?>

  <?php include __DIR__ . '/includes/admin_views/sidebar.php'; ?>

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

      <?php include __DIR__ . '/includes/admin_views/tab_dashboard.php'; ?>
      <?php include __DIR__ . '/includes/admin_views/tab_tma.php'; ?>
      <?php include __DIR__ . '/includes/admin_views/tab_profil.php'; ?>
      <?php include __DIR__ . '/includes/admin_views/tab_berita.php'; ?>
      <?php include __DIR__ . '/includes/admin_views/tab_slider.php'; ?>
      <?php include __DIR__ . '/includes/admin_views/tab_kontak.php'; ?>
      <?php include __DIR__ . '/includes/admin_views/tab_pengaduan.php'; ?>
    </main>
  </div>

  <div id="adminToastContainer" class="fixed bottom-6 right-6 z-50 space-y-2 pointer-events-none flex flex-col items-end"></div>

  <script src="js/data.js?v=20261207-clean"></script>
  <script src="js/admin/auth.js?v=20261207-clean"></script>
  <script src="js/admin/tma-kontak.js?v=20261207-clean"></script>
  <script src="js/admin/konten.js?v=20261209-peg-smooth"></script>
  <script src="js/admin/pengaduan.js?v=20261207-clean"></script>
</body>
</html>
