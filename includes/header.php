<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: includes/header.php
 * Deskripsi: Header Templating Modular PHP (Top Bar & Sticky Navbar)
 * ==============================================================================
 */

require_once __DIR__ . '/config.php';
?>
<!-- STICKY HEADER & NAVBAR (TRIPLE LOGO ASLI JABAR - DSDA - UPTD) -->
<header class="sticky top-0 z-40 glass-header shadow-sm transition-all">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-20">
      
      <!-- Logo Branding Triple Asli (Tanpa Latar Belakang) -->
      <a href="#beranda" onclick="switchPublicView('beranda'); return false;" class="flex items-center gap-3.5 group">
        <div class="flex items-center gap-3">
          <!-- Logo Pemprov Jawa Barat -->
          <img src="assets/images/logo-jabar.png" alt="Logo Provinsi Jawa Barat" class="h-11 w-auto object-contain group-hover:scale-105 transition-transform" />
          
          <!-- Logo Dinas SDA Jawa Barat -->
          <img src="assets/images/logo-dsda.png" alt="Logo Dinas Sumber Daya Air" class="h-9 w-auto object-contain group-hover:scale-105 transition-transform" />
          
          <!-- Logo UPTD PSDA Ciliwung Cisadane -->
          <img src="assets/images/logo-psda.png" alt="Logo UPTD PSDA WS Ciliwung Cisadane" class="h-11 w-auto object-contain group-hover:scale-105 transition-transform" />
        </div>

        <div class="hidden sm:flex flex-col ml-1 border-l border-slate-300 pl-3">
          <span class="text-[10px] font-extrabold text-jabar-gold uppercase tracking-wider">Provinsi Jawa Barat</span>
          <span class="text-sm sm:text-base font-black text-jabar-navy leading-none">UPTD PSDA CILCIS</span>
          <span class="text-[10px] text-slate-500 font-medium">WS Ciliwung - Cisadane</span>
        </div>
      </a>

      <!-- Desktop Navigation: Multi-View Switching (Halaman Terpisah) -->
      <nav class="hidden lg:flex items-center gap-1 bg-slate-100/90 p-1.5 rounded-2xl border border-slate-200 shadow-inner">
        <button onclick="switchPublicView('beranda')" data-view-target="beranda" class="nav-link active-nav px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-sky-600 hover:bg-white transition-all">
          Beranda
        </button>
        <button onclick="switchPublicView('tma')" data-view-target="tma" class="nav-link px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-sky-600 hover:bg-white transition-all flex items-center gap-1.5">
          <span>Data TMA</span>
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
        </button>
        <button onclick="switchPublicView('profil')" data-view-target="profil" class="nav-link px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-sky-600 hover:bg-white transition-all">
          Profil & Pegawai
        </button>
        <button onclick="switchPublicView('wilayah')" data-view-target="wilayah" class="nav-link px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-sky-600 hover:bg-white transition-all">
          Wilayah Layanan
        </button>
        <button onclick="switchPublicView('layanan')" data-view-target="layanan" class="nav-link px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-sky-600 hover:bg-white transition-all">
          Layanan Publik
        </button>
        <button onclick="switchPublicView('berita')" data-view-target="berita" class="nav-link px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-sky-600 hover:bg-white transition-all">
          Berita
        </button>
        <button onclick="switchPublicView('kontak')" data-view-target="kontak" class="nav-link px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-sky-600 hover:bg-white transition-all">
          Kontak
        </button>
      </nav>

      <!-- Right Side: Mobile Toggle (Header CMS Button Sesuai Permintaan Disembunyikan) -->
      <div class="flex items-center gap-2">
        <button id="mobileMenuBtn" class="lg:hidden p-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors" onclick="toggleMobileNav()" aria-label="Toggle Menu">
          <i class="ph-bold ph-list text-2xl" id="mobileMenuIcon"></i>
        </button>
      </div>

    </div>
  </div>

  <!-- Mobile Dropdown Navigation Menu -->
  <div id="mobileNavMenu" class="hidden lg:hidden bg-white border-b border-slate-200 px-6 py-4 space-y-2 shadow-xl">
    <button onclick="switchPublicView('beranda'); toggleMobileNav();" data-view-target="beranda" class="mobile-nav-link block w-full text-left py-2 text-sm font-semibold text-slate-700 hover:text-sky-600 border-b border-slate-100">Beranda</button>
    <button onclick="switchPublicView('tma'); toggleMobileNav();" data-view-target="tma" class="mobile-nav-link block w-full text-left py-2 text-sm font-semibold text-slate-700 hover:text-sky-600 border-b border-slate-100 flex items-center justify-between">
      <span>Monitoring TMA Real-Time</span>
      <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
    </button>
    <button onclick="switchPublicView('profil'); toggleMobileNav();" data-view-target="profil" class="mobile-nav-link block w-full text-left py-2 text-sm font-semibold text-slate-700 hover:text-sky-600 border-b border-slate-100">Profil & Struktur Pegawai</button>
    <button onclick="switchPublicView('wilayah'); toggleMobileNav();" data-view-target="wilayah" class="mobile-nav-link block w-full text-left py-2 text-sm font-semibold text-slate-700 hover:text-sky-600 border-b border-slate-100">Wilayah Satuan Pelayanan</button>
    <button onclick="switchPublicView('layanan'); toggleMobileNav();" data-view-target="layanan" class="mobile-nav-link block w-full text-left py-2 text-sm font-semibold text-slate-700 hover:text-sky-600 border-b border-slate-100">Layanan Publik Online</button>
    <button onclick="switchPublicView('berita'); toggleMobileNav();" data-view-target="berita" class="mobile-nav-link block w-full text-left py-2 text-sm font-semibold text-slate-700 hover:text-sky-600 border-b border-slate-100">Berita & Informasi</button>
    <button onclick="switchPublicView('kontak'); toggleMobileNav();" data-view-target="kontak" class="mobile-nav-link block w-full text-left py-2 text-sm font-semibold text-slate-700 hover:text-sky-600">Kontak Kantor</button>
  </div>
</header>
