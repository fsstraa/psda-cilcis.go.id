    <!-- VIEW 2: DATA TMA & WEBGIS SUMBER DAYA AIR (WEBGIS + TMA REAL-TIME)       -->
    <!-- ======================================================================= -->
    <section id="view-tma" class="view-panel bg-slate-50">
      <!-- Bagian 1: WebGIS Interaktif (Responsif HP & Laptop) -->
      <div class="w-full h-[calc(100vh-10rem)] min-h-[440px] relative bg-slate-100 border-b border-slate-200" style="height: calc(100dvh - 10rem); min-height: 440px;">
        <iframe
          id="webgisTmaFrame"
          src="webgis/index.html?embed=1"
          class="w-full h-full border-0 block"
          title="WebGIS Sumber Daya Air UPTD PSDA WS Ciliwung-Cisadane"
          allowfullscreen>
        </iframe>
        <button
          type="button"
          onclick="document.getElementById('tmaRealtimeSection').scrollIntoView({ behavior: 'smooth' })"
          class="absolute bottom-9 right-3 z-30 px-3.5 py-2 rounded-xl bg-jabar-navy/90 hover:bg-jabar-navy text-white text-[11px] font-bold shadow-lg border border-jabar-gold/40 flex items-center gap-1.5 backdrop-blur transition-all"
          title="Lihat Kartu & Grafik TMA Real-Time">
          <i class="ph-bold ph-chart-line-up text-jabar-gold text-sm"></i>
          <span>Kartu & Grafik TMA</span>
          <i class="ph-bold ph-arrow-down text-xs"></i>
        </button>
      </div>

      <!-- Bagian 2: Monitoring TMA Real-Time & Hidrograf (BBWS & DSDA) -->
      <div id="tmaRealtimeSection" class="py-10 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-10">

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

          <div id="tmaCardsGrid" class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8"></div>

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
              <div id="tmaChartLegend" class="flex flex-wrap items-center gap-2"></div>
            </div>

            <div class="h-72 sm:h-96 w-full relative">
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
      </div>
    </section>

    <!-- ======================================================================= -->