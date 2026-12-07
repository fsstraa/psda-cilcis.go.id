      <!-- TAB 1: UPDATE POS TMA -->
      <div id="tab-tma" class="tab-content space-y-8">
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-6">
          <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
              <h3 class="text-base font-extrabold text-jabar-navy">Sinkronisasi Telemetri Resmi & Override Pos TMA</h3>
              <p class="text-xs text-slate-500 mt-0.5">Terintegrasi dengan BBWS Ciliwung Cisadane (SIH3/FMSCC), Posko Banjir Dinas SDA, & PetaBencana Open API.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <button type="button" onclick="sinkronisasiTMAResmiCMS()" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-md transition-all">
                <i class="ph-bold ph-cloud-arrow-down"></i>
                <span>Tarik Data API Resmi (BBWS / DSDA)</span>
              </button>
              <button type="button" onclick="simulasikanFluktuasiTMA()" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 transition-all">
                <i class="ph-bold ph-arrows-clockwise"></i>
                <span>Uji Simulasi</span>
              </button>
            </div>
          </div>

          <form onsubmit="handleSaveTMA(event)" class="space-y-6">
            <div id="tmaFormContainer" class="grid grid-cols-1 md:grid-cols-2 gap-6"></div>
            <div class="flex justify-end">
              <button type="submit" class="px-6 py-3 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold shadow-md border border-jabar-gold/40 flex items-center gap-2 transition-all">
                <i class="ph-bold ph-floppy-disk text-jabar-gold"></i>
                <span>Simpan & Sinkronisasi Data TMA</span>
              </button>
            </div>
          </form>
        </div>
      </div>

