    <!-- VIEW 6: BERITA & INFORMASI PUBLIK                                       -->
    <!-- ======================================================================= -->
    <section id="view-berita" class="view-panel py-12 bg-slate-50 min-h-[70vh]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-6">
          <div>
            <span class="text-xs font-bold text-sky-600 uppercase tracking-widest">Kanal Berita & Pengumuman</span>
            <h2 class="text-2xl sm:text-4xl font-black text-jabar-navy mt-1">Publikasi Informasi Sumber Daya Air</h2>
            <p class="text-slate-500 text-xs sm:text-sm">Dokumentasi kegiatan operasional lapangan, pemeliharaan sungai, dan siaran pers resmi.</p>
          </div>
          <div class="w-full sm:w-72">
            <label for="beritaSearchInput" class="sr-only">Cari berita</label>
            <input type="search" id="beritaSearchInput" oninput="filterBeritaPublik()" placeholder="Cari judul atau topik berita..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
          </div>
        </div>
        <div id="beritaCategoryChips" class="flex flex-wrap gap-2"></div>

        <div id="beritaGridContainer" class="grid grid-cols-1 md:grid-cols-3 gap-8"></div>
      </div>
    </section>

    <!-- ======================================================================= -->
