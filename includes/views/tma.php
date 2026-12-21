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

        <!-- Peta WebGIS Sebaran Pos TMA, PDA & PCH (Integrasi Dinas SDA Jabar & BBWS) -->
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xl space-y-5 relative overflow-hidden">
          <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-jabar-navy via-sky-500 to-emerald-500"></div>
          <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
              <div class="flex items-center gap-2 text-[11px] font-extrabold text-sky-600 uppercase tracking-wider mb-1">
                <i class="ph-bold ph-map-trifold"></i>
                <span>WebGIS Hidrologi WS Ciliwung - Cisadane</span>
              </div>
              <h3 class="text-base sm:text-lg font-black text-jabar-navy">Peta Sebaran Pos Duga Air (PDA) & Pos Curah Hujan (PCH)</h3>
              <p class="text-xs text-slate-500 mt-0.5">Integrasi titik pos pantau TMA utama dengan layanan ArcGIS Dinas SDA Jawa Barat (SISDA) wilayah Bodebek.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <button type="button" onclick="setTMAWebGISFilter('all')" data-webgis-filter="all" class="webgis-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-jabar-navy text-white transition-all">Semua Pos</button>
              <button type="button" onclick="setTMAWebGISFilter('tma')" data-webgis-filter="tma" class="webgis-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all">TMA Utama</button>
              <button type="button" onclick="setTMAWebGISFilter('PDA')" data-webgis-filter="PDA" class="webgis-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all">PDA Jabar</button>
              <button type="button" onclick="setTMAWebGISFilter('PCH')" data-webgis-filter="PCH" class="webgis-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all">PCH Hujan</button>
            </div>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 relative rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 h-80 sm:h-[420px]">
              <div id="tmaWebgisMap" class="w-full h-full"></div>
              <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur px-3 py-2 rounded-xl border border-slate-200 shadow-md text-[11px] space-y-1 pointer-events-none">
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 border border-white shadow-sm"></span><span class="font-semibold text-slate-700">Pos TMA Utama (Live)</span></div>
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-cyan-600 border border-white shadow-sm"></span><span class="font-semibold text-slate-700">Pos Duga Air (PDA Jabar)</span></div>
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-sky-600 border border-white shadow-sm"></span><span class="font-semibold text-slate-700">Pos Curah Hujan (PCH Jabar)</span></div>
              </div>
            </div>

            <div class="flex flex-col justify-between bg-slate-50/80 rounded-2xl border border-slate-200/80 p-4 space-y-3 h-80 sm:h-[420px]">
              <div class="flex items-center justify-between border-b border-slate-200 pb-2.5">
                <span class="text-xs font-extrabold text-jabar-navy uppercase tracking-wider">Daftar Pos Terintegrasi</span>
                <span id="tmaWebgisCountBadge" class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-700">0 Pos</span>
              </div>
              <div id="tmaWebgisPosList" class="flex-1 overflow-y-auto space-y-2 pr-1"></div>
              <div id="tmaDbStatusBadge" class="text-[10px] text-slate-500 bg-white px-3 py-2 rounded-xl border border-slate-200 flex items-center gap-2">
                <i class="ph-bold ph-database text-sky-600"></i>
                <span>Mode Penyimpanan: JSON (Siap terhubung ke Database MySQL)</span>
              </div>
            </div>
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
