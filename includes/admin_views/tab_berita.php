      <!-- TAB 3: MANAJEMEN BERITA & PENGUMUMAN -->
      <div id="tab-berita" class="tab-content space-y-8">
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-4">
          <h3 class="text-base font-extrabold text-jabar-navy">Tambah Berita / Pengumuman Baru</h3>

          <form id="formTambahBerita" onsubmit="handleTambahBerita(event)" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita</label>
                <input type="text" id="beritaJudul" required placeholder="Tuliskan judul berita..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                <select id="beritaKategori" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white font-medium">
                  <option value="Mitigasi">Mitigasi Banjir</option>
                  <option value="Pemeliharaan">Pemeliharaan</option>
                  <option value="Konservasi">Konservasi</option>
                  <option value="Pengumuman">Pengumuman</option>
                  <option value="Kegiatan">Kegiatan Lapangan</option>
                </select>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Penulis / Unit</label>
                <input type="text" id="beritaPenulis" value="Humas UPTD PSDA" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">URL Foto Dokumentasi</label>
                <input type="text" id="beritaFoto" value="uploads/images/img_20261123_083648_344182fb.jpg" placeholder="uploads/images/... atau URL gambar" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Berita</label>
              <textarea id="beritaRingkasan" rows="3" required placeholder="Deskripsikan berita secara ringkas..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
            </div>

            <div class="flex justify-end">
              <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md flex items-center gap-1.5 transition-all">
                <i class="ph-bold ph-plus-circle"></i>
                <span>Publikasikan Berita</span>
              </button>
            </div>
          </form>
        </div>

        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-4">
          <h3 class="text-base font-extrabold text-jabar-navy">Daftar Berita Aktif</h3>
          <div id="cmsBeritaListContainer" class="space-y-3"></div>
        </div>
      </div>

