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
          
          <!-- Banner Cepat WebGIS & Data TMA -->
          <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-sky-200/80 bg-gradient-to-br from-sky-50 to-blue-50/50 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
            <div class="flex items-center gap-4">
              <div class="w-14 h-14 rounded-2xl bg-sky-600 text-white flex items-center justify-center text-3xl shadow-lg shadow-sky-600/30 flex-shrink-0 animate-pulse">
                <i class="ph-bold ph-map-trifold"></i>
              </div>
              <div>
                <span class="text-[10px] font-bold text-sky-700 uppercase tracking-widest bg-sky-100 px-2.5 py-0.5 rounded-full">WebGIS Hidrologi & TMA</span>
                <h3 class="text-lg sm:text-xl font-black text-jabar-navy mt-1">Peta Interaktif WebGIS Sumber Daya Air</h3>
                <p class="text-xs text-slate-600 mt-0.5">Pos Duga Air (PDA), Pos Curah Hujan (PCH), CH Satelit, Irigasi, Situ, dan Peta 3D WS Ciliwung-Cisadane.</p>
              </div>
            </div>

            <div class="flex items-center gap-3 flex-shrink-0">
              <button onclick="switchPublicView('tma')" class="px-5 py-3 rounded-2xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold shadow-md flex items-center gap-2 transition-all">
                <span>Buka WebGIS Data TMA</span>
                <i class="ph-bold ph-arrow-right"></i>
              </button>
            </div>
          </div>
          <div id="berandaTMAMiniGrid" class="grid grid-cols-2 lg:grid-cols-4 gap-3 -mt-6 w-full"></div>

          <!-- 4 Layanan Cepat -->
          <div>
            <div class="text-center max-w-2xl mx-auto mb-8">
              <span class="text-xs font-bold text-jabar-gold uppercase tracking-widest bg-amber-50 px-3 py-1 rounded-full border border-jabar-gold/30">Pelayanan Terpadu</span>
              <h2 class="text-2xl font-black text-jabar-navy mt-2">Layanan Publik Online</h2>
              <p class="text-xs text-slate-500 mt-1">Pengajuan permohonan masyarakat dapat dilakukan secara cepat dan transparan.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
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

              <!-- Layanan 4 -->
              <div onclick="switchPublicView('layanan'); openServiceModal('data');" class="glass-panel rounded-3xl p-6 border border-slate-200/80 hover:shadow-xl hover:-translate-y-1 transition-all cursor-pointer group">
                <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                  <i class="ph-bold ph-database"></i>
                </div>
                <h3 class="text-base font-black text-jabar-navy mt-4 group-hover:text-sky-600 transition-colors">Pengajuan Data</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Permohonan data hidrologi, elevasi TMA, curah hujan, dan informasi teknis SDA resmi.</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center text-xs font-bold text-sky-600 gap-1">
                  <span>Ajukan Data</span>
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
