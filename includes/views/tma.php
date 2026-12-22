    <!-- VIEW 2: PETA & TMA (WEBGIS SUMBER DAYA AIR + STATUS & GRAFIK TMA)         -->
    <!-- ======================================================================= -->
    <section id="view-tma" class="view-panel bg-slate-50">
      <div class="w-full px-2 sm:px-4 lg:px-6 py-2 sm:py-3">
        <div class="w-full h-[calc(100dvh-7.5rem)] min-h-[500px] sm:min-h-[580px] lg:h-[calc(100dvh-6.5rem)] lg:min-h-[640px] relative bg-slate-100 rounded-xl sm:rounded-2xl overflow-hidden border border-slate-200 shadow-md">
          <iframe
            id="webgisTmaFrame"
            src="webgis/index.html?embed=1"
            class="w-full h-full border-0 block"
            title="WebGIS Sumber Daya Air UPTD PSDA WS Ciliwung-Cisadane"
            allowfullscreen>
          </iframe>
        </div>
      </div>

      <!-- Modal Status & Grafik TMA Real-Time (Dibuka dari Layer "STATUS TMA") -->
      <div id="statusTmaModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm overflow-y-auto p-3 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="statusTmaModalTitle" onclick="if (event.target === this) closeStatusTmaModal()">
        <div class="max-w-7xl mx-auto bg-slate-50 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-2xl overflow-hidden my-2 sm:my-4">
          <div class="bg-white border-b border-slate-200 px-4 sm:px-6 py-4 flex items-center justify-between gap-3 sticky top-0 z-10">
            <div class="min-w-0">
              <div class="flex items-center gap-2 text-sky-600 font-extrabold text-[11px] uppercase tracking-widest">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                <span>Telemetri &amp; Hidrometri Real-Time</span>
              </div>
              <h2 id="statusTmaModalTitle" class="text-lg sm:text-2xl font-black text-jabar-navy truncate">Status &amp; Grafik Tinggi Muka Air (TMA)</h2>
            </div>
            <button type="button" onclick="closeStatusTmaModal()" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 flex items-center justify-center transition-colors shrink-0" aria-label="Tutup Status TMA">
              <i class="ph-bold ph-x text-xl"></i>
            </button>
          </div>

          <div class="p-4 sm:p-6 lg:p-8 space-y-6 sm:space-y-8">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b border-slate-200 pb-4">
              <p class="text-slate-500 text-xs sm:text-sm max-w-2xl">Data elevasi air terintegrasi dari seluruh pos pantau utama WS Ciliwung-Cisadane untuk peringatan dini banjir.</p>
              <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3">
                <div class="bg-white px-3 py-2 rounded-xl sm:rounded-2xl border border-slate-200 text-[11px] sm:text-xs flex items-center justify-center sm:justify-start gap-1.5 shadow-sm min-h-[40px]">
                  <i class="ph-bold ph-clock-countdown text-amber-500 shrink-0"></i>
                  <span class="text-slate-500">Waktu:</span>
                  <span id="tmaSyncTime" class="font-bold text-slate-800 tabular-nums">14:00:00 WIB</span>
                </div>
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-3 py-2 rounded-xl sm:rounded-2xl text-[11px] font-bold flex items-center justify-center sm:justify-start gap-1.5 min-h-[40px]">
                  <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                  <span>Auto-Refresh</span>
                </div>
                <button type="button" onclick="refreshTMADataManual()" class="col-span-2 sm:col-span-1 px-4 py-2 rounded-xl sm:rounded-2xl bg-jabar-navy hover:bg-jabar-blue text-white border border-jabar-gold/40 text-xs font-bold shadow-sm flex items-center justify-center gap-1.5 transition-all min-h-[40px]" title="Muat Ulang Data TMA Terkini">
                  <i class="ph-bold ph-arrows-clockwise text-sm text-jabar-gold"></i>
                  <span>Segarkan Data</span>
                </button>
              </div>
            </div>

            <div id="tmaCardsGrid" class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6"></div>

            <!-- Visualisasi Historis TMA Modern & Smooth (Chart.js) -->
            <div id="tmaGrafikSection" class="glass-panel rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-8 border border-slate-200/80 shadow-xl space-y-4 sm:space-y-5 relative overflow-hidden">
              <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-sky-500 via-emerald-500 to-violet-500"></div>
              <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 sm:gap-4 border-b border-slate-100 pb-4">
                <div>
                  <h3 class="text-sm sm:text-lg font-black text-jabar-navy flex items-center gap-2">
                    <i class="ph-bold ph-chart-line-up text-sky-600 text-lg sm:text-xl shrink-0"></i>
                    <span>Hidrograf Fluktuasi Elevasi TMA Real-Time (6 Jam Terakhir)</span>
                  </h3>
                  <p class="text-[11px] sm:text-xs text-slate-500 mt-1">Klik chip pos pantau untuk menampilkan/menyembunyikan kurva, atau sentuh/arahkan kursor pada grafik untuk melihat detail crosshair &amp; ambang Siaga 4.</p>
                </div>
                <div id="tmaChartLegend" class="flex flex-wrap items-center gap-2"></div>
              </div>

              <div class="h-64 sm:h-80 lg:h-96 w-full relative">
                <canvas id="tmaChartCanvas"></canvas>
              </div>
            </div>

            <!-- Legend Ambang Batas Siaga Banjir -->
            <div id="tmaSiagaSection" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-slate-200/80 shadow-sm space-y-3 sm:space-y-4">
              <h4 class="text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wider">Kriteria Status Siaga Banjir Bendung Katulampa (Batas Elevasi):</h4>
              <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3 text-xs">
                <div class="p-3 rounded-xl sm:rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800">
                  <span class="font-black text-sm block">Normal</span>
                  <span class="text-[11px] text-emerald-600">&le; 50 cm (Aman)</span>
                </div>
                <div class="p-3 rounded-xl sm:rounded-2xl bg-sky-50 border border-sky-200 text-sky-800">
                  <span class="font-black text-sm block">Siaga 4</span>
                  <span class="text-[11px] text-sky-600">51 - 80 cm</span>
                </div>
                <div class="p-3 rounded-xl sm:rounded-2xl bg-amber-50 border border-amber-200 text-amber-800">
                  <span class="font-black text-sm block">Siaga 3</span>
                  <span class="text-[11px] text-amber-600">81 - 150 cm</span>
                </div>
                <div class="p-3 rounded-xl sm:rounded-2xl bg-rose-50 border border-rose-200 text-rose-800">
                  <span class="font-black text-sm block">Siaga 2 / 1</span>
                  <span class="text-[11px] text-rose-600">&gt; 150 cm (Bahaya)</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ======================================================================= -->