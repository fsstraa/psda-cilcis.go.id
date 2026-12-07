      <!-- TAB 4: KELOLA FOTO SLIDER -->
      <div id="tab-slider" class="tab-content space-y-8">
        <!-- SLIDER BERANDA -->
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-6">
          <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
              <h3 class="text-base font-extrabold text-jabar-navy flex items-center gap-2">
                <i class="ph-bold ph-house text-jabar-gold"></i>
                <span>Foto Slider Beranda (Maks 5 Foto, Rotasi 4,5 Detik)</span>
              </h3>
              <p class="text-xs text-slate-500 mt-1">Foto akan bergantian secara otomatis setiap 4,5 detik di halaman beranda.</p>
            </div>
            <span id="berandaSliderCount" class="text-xs font-black px-3 py-1.5 rounded-full bg-sky-100 text-sky-700 border border-sky-200">0 / 5 Foto</span>
          </div>

          <div id="berandaSliderPreview" class="flex flex-wrap gap-3"></div>

          <div id="berandaSliderAddForm" class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
              <i class="ph-bold ph-plus-square text-emerald-600"></i>
              <span>Tambah Foto Slide Beranda</span>
            </h4>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Upload File Gambar (JPG/PNG)</label>
                <input type="file" id="berandaSlideFile" accept="image/*" onchange="previewBerandaSlide(this)" class="w-full text-xs rounded-xl border border-slate-200 bg-white px-2 py-1.5 cursor-pointer">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">ATAU URL Gambar Online</label>
                <input type="text" id="berandaSlideURL" placeholder="uploads/images/... atau https://..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Judul Slide</label>
                <input type="text" id="berandaSlideJudul" placeholder="Contoh: Monitoring Bendung Katulampa" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Keterangan</label>
                <input type="text" id="berandaSlideKeterangan" placeholder="Deskripsi singkat foto..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>

            <div id="berandaSlidePreviewWrap" class="hidden">
              <label class="block text-[11px] font-bold text-slate-500 mb-1">Preview Foto:</label>
              <img id="berandaSlidePreviewImg" src="" alt="Preview" class="h-32 object-cover rounded-xl border border-slate-200">
            </div>

            <div class="flex justify-end gap-2">
              <button type="button" onclick="clearBerandaSlideForm()" class="px-4 py-2 rounded-xl bg-slate-200 text-slate-700 text-xs font-bold transition-all hover:bg-slate-300">Reset</button>
              <button type="button" onclick="handleAddBerandaSlider()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow flex items-center gap-1.5 transition-all">
                <i class="ph-bold ph-plus-circle"></i>
                <span>Tambahkan ke Slider Beranda</span>
              </button>
            </div>
          </div>
        </div>

        <!-- SLIDER PROFIL -->
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-6">
          <div>
            <h3 class="text-base font-extrabold text-jabar-navy flex items-center gap-2">
              <i class="ph-bold ph-buildings text-sky-600"></i>
              <span>Foto Fasilitas Kantor di Halaman Profil (Rotasi 4,5 Detik)</span>
            </h3>
            <p class="text-xs text-slate-500 mt-1">Foto kantor, ruangan, dan dokumentasi kegiatan yang tampil di halaman Profil Organisasi.</p>
          </div>

          <div id="profilSliderPreview" class="flex flex-wrap gap-3"></div>

          <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
              <i class="ph-bold ph-plus-square text-sky-600"></i>
              <span>Tambah Foto Kantor / Fasilitas</span>
            </h4>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Upload File Gambar (JPG/PNG)</label>
                <input type="file" id="profilSlideFile" accept="image/*" onchange="previewProfilSlide(this)" class="w-full text-xs rounded-xl border border-slate-200 bg-white px-2 py-1.5 cursor-pointer">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">ATAU URL Gambar Online</label>
                <input type="text" id="profilSlideURL" placeholder="uploads/images/... atau https://..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Judul Foto</label>
                <input type="text" id="profilSlideJudul" placeholder="Contoh: Ruang Command Center" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Keterangan</label>
                <input type="text" id="profilSlideKeterangan" placeholder="Deskripsi singkat..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>

            <div id="profilSlidePreviewWrap" class="hidden">
              <label class="block text-[11px] font-bold text-slate-500 mb-1">Preview Foto:</label>
              <img id="profilSlidePreviewImg" src="" alt="Preview" class="h-32 object-cover rounded-xl border border-slate-200">
            </div>

            <div class="flex justify-end gap-2">
              <button type="button" onclick="clearProfilSlideForm()" class="px-4 py-2 rounded-xl bg-slate-200 text-slate-700 text-xs font-bold transition-all hover:bg-slate-300">Reset</button>
              <button type="button" onclick="handleAddProfilSlider()" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow flex items-center gap-1.5 transition-all">
                <i class="ph-bold ph-plus-circle"></i>
                <span>Tambahkan ke Slider Profil</span>
              </button>
            </div>
          </div>
        </div>
      </div>

