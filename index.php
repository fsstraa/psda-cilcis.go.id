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
  <link rel="stylesheet" href="css/style.css?v=20261209-peg-smooth">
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
    <?php include __DIR__ . '/includes/views/beranda.php'; ?>
    <?php include __DIR__ . '/includes/views/tma.php'; ?>
    <?php include __DIR__ . '/includes/views/profil.php'; ?>
    <?php include __DIR__ . '/includes/views/wilayah.php'; ?>
    <?php include __DIR__ . '/includes/views/layanan.php'; ?>
    <?php include __DIR__ . '/includes/views/berita.php'; ?>
    <?php include __DIR__ . '/includes/views/kontak.php'; ?>
  </main>

  <!-- FOOTER MODULAR PHP DENGAN LOGO GEMBOK ADMIN CMS -->
  <?php include __DIR__ . '/includes/footer.php'; ?>

  <?php include __DIR__ . '/includes/views/modals.php'; ?>

  <div id="toastContainer" class="fixed bottom-6 right-6 z-50 space-y-2 pointer-events-none flex flex-col items-end"></div>

  <!-- SCRIPTS LOGIKA DATA & APLIKASI -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/maplibre-gl@4.7.1/dist/maplibre-gl.js"></script>
  <script src="js/data.js?v=20261211-coords"></script>
  <script src="js/public/core.js?v=20261210-tiket001"></script>
  <script src="js/public/beranda.js?v=20261207-clean"></script>
  <script src="js/public/tma.js?v=20261207-clean"></script>
  <script src="js/public/profil-wilayah.js?v=20261209-peg-smooth"></script>
  <script src="js/public/berita.js?v=20261207-clean"></script>
  <script src="js/public/layanan.js?v=20261210-daily001"></script>
  <script src="js/public/peta-kantor.js?v=20261211-coords"></script>
</body>
</html>
