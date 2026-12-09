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
              <p class="text-slate-500 text-xs">Tampilan 2 baris bergulir halus secara real-time. Tahan untuk berhenti atau geser untuk melihat jajaran pegawai.</p>
            </div>
            
            <div id="pegawaiNavControls" class="flex items-center gap-2">
              <button type="button" onclick="resetPegawaiSlide()" class="px-3 h-9 rounded-xl bg-slate-100 hover:bg-jabar-navy hover:text-white text-slate-700 text-xs font-bold flex items-center gap-1.5 transition-all shadow-sm" title="Ulang dari Kepala UPTD">
                <i class="ph-bold ph-arrow-counter-clockwise text-sm"></i>
                <span>Awal</span>
              </button>
              <button type="button" onclick="prevPegawaiSlide()" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-sky-600 hover:text-white text-slate-700 flex items-center justify-center transition-all shadow-sm" title="Geser Kiri">
                <i class="ph-bold ph-caret-left text-base"></i>
              </button>
              <button type="button" onclick="nextPegawaiSlide()" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-sky-600 hover:text-white text-slate-700 flex items-center justify-center transition-all shadow-sm" title="Geser Kanan">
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
