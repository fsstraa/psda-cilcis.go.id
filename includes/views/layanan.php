    <!-- VIEW 5: LAYANAN PUBLIK ONLINE                                           -->
    <!-- ======================================================================= -->
    <section id="view-layanan" class="view-panel py-12 bg-white min-h-[70vh]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-3xl mx-auto space-y-3">
          <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">Pelayanan Terbuka</span>
          <h2 class="text-2xl sm:text-4xl font-black text-jabar-navy">Pusat Layanan Publik Online</h2>
          <p class="text-slate-500 text-xs sm:text-sm">Silakan pilih jenis permohonan di bawah ini. Pengisian formulir online dilengkapi pengunggahan berkas digital dan notifikasi tiket resmi.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Card 1: Pengaduan -->
          <div class="glass-panel rounded-3xl p-8 border border-slate-200/80 flex flex-col justify-between hover:shadow-2xl transition-all space-y-6">
            <div class="space-y-4">
              <div class="w-14 h-14 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-3xl">
                <i class="ph-bold ph-megaphone"></i>
              </div>
              <h3 class="text-xl font-black text-jabar-navy">Pengaduan & Aspirasi Kerusakan Air</h3>
              <p class="text-xs text-slate-500 leading-relaxed">
                Laporkan kerusakan pintu air, tanggul jebol, pencemaran aliran sungai, atau hambatan debit saluran irigasi teknis di wilayah Anda.
              </p>
            </div>
            <button onclick="openServiceModal('pengaduan')" class="w-full py-3.5 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs uppercase tracking-wider shadow-md transition-all flex items-center justify-center gap-2">
              <i class="ph-bold ph-pencil-simple-line"></i>
              <span>Buat Laporan Pengaduan</span>
            </button>
          </div>

          <!-- Card 2: Narasumber -->
          <div class="glass-panel rounded-3xl p-8 border border-slate-200/80 flex flex-col justify-between hover:shadow-2xl transition-all space-y-6">
            <div class="space-y-4">
              <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-3xl">
                <i class="ph-bold ph-chalkboard-teacher"></i>
              </div>
              <h3 class="text-xl font-black text-jabar-navy">Permohonan Narasumber Teknis</h3>
              <p class="text-xs text-slate-500 leading-relaxed">
                Pengajuan narasumber/ahli hidrologi, konservasi DAS, dan mitigasi banjir untuk seminar, pelatihan, atau sosialisasi kelembagaan P3A.
              </p>
            </div>
            <button onclick="openServiceModal('narasumber')" class="w-full py-3.5 rounded-2xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs uppercase tracking-wider shadow-md transition-all flex items-center justify-center gap-2">
              <i class="ph-bold ph-envelope"></i>
              <span>Ajukan Permohonan</span>
            </button>
          </div>

          <!-- Card 3: PKL -->
          <div class="glass-panel rounded-3xl p-8 border border-slate-200/80 flex flex-col justify-between hover:shadow-2xl transition-all space-y-6">
            <div class="space-y-4">
              <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-3xl">
                <i class="ph-bold ph-student"></i>
              </div>
              <h3 class="text-xl font-black text-jabar-navy">Layanan Magang / PKL & Riset</h3>
              <p class="text-xs text-slate-500 leading-relaxed">
                Pendaftaran magang industri bagi mahasiswa/SMK serta permohonan data hidrometri untuk penelitian tugas akhir/skripsi.
              </p>
            </div>
            <button onclick="openServiceModal('pkl')" class="w-full py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider shadow-md transition-all flex items-center justify-center gap-2">
              <i class="ph-bold ph-graduation-cap"></i>
              <span>Daftar Magang / Riset</span>
            </button>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          <div class="lg:col-span-6 glass-panel rounded-3xl p-6 sm:p-8 border border-slate-200/80 space-y-4 shadow-sm">
            <h3 class="text-base font-black text-jabar-navy flex items-center gap-2"><i class="ph-bold ph-magnifying-glass text-sky-600 text-xl"></i><span>Lacak Status Tiket Layanan</span></h3>
            <p class="text-xs text-slate-500">Masukkan nomor tiket pada bukti pengiriman untuk melihat status permohonan Anda.</p>
            <form onsubmit="handleCekStatusTiket(event)" class="flex flex-col sm:flex-row gap-2">
              <input type="text" id="cekTiketInput" required placeholder="Contoh: ADU-1A2B3C" class="flex-1 text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none uppercase">
              <button type="submit" class="px-5 py-2.5 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold">Cek Status</button>
            </form>
            <div id="cekTiketResult" aria-live="polite"></div>
          </div>

          <div class="lg:col-span-6 glass-panel rounded-3xl p-6 sm:p-8 border border-slate-200/80 space-y-4 shadow-sm">
            <h3 class="text-base font-black text-jabar-navy flex items-center gap-2"><i class="ph-bold ph-scroll text-jabar-gold text-xl"></i><span>Maklumat &amp; Standar Pelayanan Publik</span></h3>
            <dl class="grid grid-cols-2 gap-3 text-xs">
              <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200"><dt class="text-slate-500 font-semibold">Biaya / Tarif</dt><dd class="font-black text-jabar-navy mt-0.5">Gratis (Rp 0)</dd></div>
              <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200"><dt class="text-slate-500 font-semibold">Waktu Pelayanan</dt><dd class="font-black text-jabar-navy mt-0.5">Senin - Jumat, 07:30 - 16:00 WIB</dd></div>
              <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200"><dt class="text-slate-500 font-semibold">Estimasi Respons</dt><dd class="font-black text-jabar-navy mt-0.5">1 - 3 hari kerja</dd></div>
              <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200"><dt class="text-slate-500 font-semibold">Bukti Layanan</dt><dd class="font-black text-jabar-navy mt-0.5">Tiket &amp; PDF resmi</dd></div>
            </dl>
          </div>
        </div>

      </div>
    </section>

    <!-- ======================================================================= -->
