<?php
/**
 * ==============================================================================
 * PORTAL WEB UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
 * DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT
 * ------------------------------------------------------------------------------
 * File: includes/footer.php
 * Deskripsi: Footer Templating Modular PHP dengan Logo Gembok Diskret Admin CMS
 * ==============================================================================
 */
?>
<footer class="bg-jabar-dark text-slate-300 text-xs pt-16 pb-8 border-t border-slate-800">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
      
      <!-- Kolom 1: Profil Singkat & Triple Logo Transparan -->
      <div class="space-y-4">
        <div class="flex items-center gap-3">
          <img src="assets/images/logo-jabar.png" alt="Logo Jawa Barat" class="h-9 w-auto object-contain" />
          <img src="assets/images/logo-dsda.png" alt="Logo DSDA Jawa Barat" class="h-8 w-auto object-contain drop-shadow-[0_0_6px_rgba(255,255,255,0.75)]" />
          <img src="assets/images/logo-psda.png" alt="Logo UPTD PSDA CILCIS" class="h-9 w-auto object-contain drop-shadow-[0_0_6px_rgba(255,255,255,0.85)]" />
        </div>
        <div>
          <p class="font-black text-sm text-white">UPTD PSDA CILCIS</p>
          <p class="text-[9px] text-jabar-gold">Dinas Sumber Daya Air Provinsi Jawa Barat</p>
        </div>
        <p class="text-slate-400 text-xs leading-relaxed">
          Unit pelaksana teknis operasional pengelolaan, konservasi, pendayagunaan, dan pengendalian daya rusak air wilayah sungai Ciliwung-Cisadane.
        </p>
      </div>

      <!-- Kolom 2: Navigasi Halaman Cepat -->
      <div class="space-y-3">
        <p class="text-white font-bold text-sm tracking-wider uppercase">Menu Navigasi</p>
        <ul class="space-y-2">
          <li><button onclick="switchPublicView('beranda')" class="hover:text-jabar-gold transition-colors">Beranda Utama</button></li>
          <li><button onclick="switchPublicView('tma')" class="hover:text-jabar-gold transition-colors">Monitoring Elevasi TMA</button></li>
          <li><button onclick="switchPublicView('profil')" class="hover:text-jabar-gold transition-colors">Profil & Pegawai</button></li>
          <li><button onclick="switchPublicView('wilayah')" class="hover:text-jabar-gold transition-colors">4 Satuan Pelayanan</button></li>
          <li><button onclick="switchPublicView('layanan')" class="hover:text-jabar-gold transition-colors">Pengaduan, Narasumber & PKL</button></li>
          <li><button onclick="switchPublicView('berita')" class="hover:text-jabar-gold transition-colors">Kabar & Publikasi</button></li>
          <li><button onclick="switchPublicView('kontak')" class="hover:text-jabar-gold transition-colors">Kontak & Peta Kantor</button></li>
        </ul>
      </div>

      <!-- Kolom 3: Satuan Pelayanan -->
      <div class="space-y-3">
        <p class="text-white font-bold text-sm tracking-wider uppercase">Satuan Pelayanan</p>
        <ul class="space-y-2 text-slate-400">
          <li>• Satpel Cimanceuri - Cisadane</li>
          <li>• Satpel Kaliangke - Pasanggrahan</li>
          <li>• Satpel Ciliwung (Hulu - Hilir)</li>
          <li>• Satpel Cikarang - Bekasi</li>
        </ul>
      </div>

      <!-- Kolom 4: Informasi Kontak Cepat -->
      <div class="space-y-3">
        <p class="text-white font-bold text-sm tracking-wider uppercase">Kontak Informasi</p>
        <ul class="space-y-2 text-slate-400 leading-relaxed">
          <li>
            <a id="footerAlamatLink" href="https://www.google.com/maps/place/6%C2%B035'51.4%22S+106%C2%B047'29.4%22E/@-6.597611,106.791500,165a,35y,352h,55t/data=!3m1!1e3" target="_blank" rel="noopener noreferrer" class="hover:text-jabar-gold transition-colors flex items-center gap-1.5">
              <i class="ph-fill ph-map-pin text-jabar-gold"></i>
              <span id="footerAlamatText">Jl. Paledang No. 35, Bogor 16122</span>
            </a>
          </li>
          <li>
            <a id="footerTelpLink" href="tel:+622518355254" class="hover:text-emerald-400 transition-colors flex items-center gap-1.5">
              <i class="ph-fill ph-phone-call text-emerald-400"></i>
              <span id="footerTelpText">Telp: (0251) 8355254</span>
            </a>
          </li>
          <li>
            <a id="footerEmailLink" href="mailto:dissda@jabarprov.go.id" class="hover:text-sky-400 transition-colors flex items-center gap-1.5">
              <i class="ph-fill ph-envelope-simple text-sky-400"></i>
              <span id="footerEmailText">Email: dissda@jabarprov.go.id</span>
            </a>
          </li>
          <li class="flex items-center gap-1.5">
            <i class="ph-fill ph-clock text-amber-400"></i>
            <span id="footerJamKerjaText">Senin - Jumat 07:30 - 16:00 WIB</span>
          </li>
          <li>
            <a id="footerIgLink" href="https://instagram.com/uptdpsdacilcis" target="_blank" rel="noopener noreferrer" class="hover:text-pink-400 transition-colors flex items-center gap-1.5">
              <i class="ph-bold ph-instagram-logo text-pink-400"></i>
              <span id="footerIgText">@uptdpsdacilcis</span>
            </a>
          </li>
        </ul>
      </div>

    </div>

    <!-- Copyright Bar dengan Logo Gembok Diskret di Bawah -->
    <div class="pt-8 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-slate-500">
      <p>&copy; 2026 UPTD PSDA Wilayah Sungai Ciliwung - Cisadane. Dinas Sumber Daya Air Provinsi Jawa Barat.</p>
      
      <div class="flex items-center gap-3">
        <span id="footerBottomKontak">Jl. Paledang No. 35, Bogor | Telp: (0251) 8355254</span>
        
        <!-- Logo Gembok Admin CMS Diskret di Bawah Sesuai Permintaan -->
        <a href="admin.php" class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-500 hover:text-jabar-gold hover:bg-slate-800 transition-all opacity-40 hover:opacity-100" title="Akses Admin CMS" aria-label="Akses Admin CMS">
          <i class="ph-bold ph-lock-key text-sm"></i>
        </a>
      </div>
    </div>

  </div>
</footer>
