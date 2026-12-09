      <!-- TAB 2: PROFIL, TUPOKSI & APARATUR PEGAWAI -->
      <div id="tab-profil" class="tab-content space-y-8">
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-6">
          <h3 class="text-base font-extrabold text-jabar-navy">Edit Visi, Misi & Tupoksi Lembaga</h3>
          <form onsubmit="handleSaveTupoksiCMS(event)" class="space-y-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Visi Lembaga</label>
              <textarea id="cmsProfilVisi" rows="2" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Kedudukan & Gambaran Umum</label>
              <textarea id="cmsProfilDeskripsi" rows="3" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Tugas Pokok</label>
              <textarea id="cmsProfilTugasPokok" rows="2" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
            </div>
            <div class="flex justify-end">
              <button type="submit" class="px-5 py-2.5 rounded-xl bg-jabar-navy text-white text-xs font-bold shadow-md">Simpan Teks Tupoksi</button>
            </div>
          </form>
        </div>

        <!-- Kelola Pegawai -->
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-6">
          <h3 class="text-base font-extrabold text-jabar-navy">Manajemen Pegawai & Pejabat Struktural</h3>
          
          <form onsubmit="handleTambahPegawaiCMS(event)" class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-4">
            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
              <i class="ph-bold ph-user-plus text-sky-600"></i>
              <span>Tambah Pegawai Baru</span>
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Lengkap & Gelar</label>
                <input type="text" id="newPegawaiNama" required placeholder="Nama lengkap beserta gelar resmi" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">NIP (Opsional)</label>
                <input type="text" id="newPegawaiNIP" placeholder="19800101 200501 1 001" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Jabatan</label>
                <input type="text" id="newPegawaiJabatan" required placeholder="Contoh: Koordinator Satpel Ciliwung" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Bidang / Unit</label>
                <input type="text" id="newPegawaiBidang" required placeholder="Pimpinan / Satpel / Hidrologi" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Foto Profil</label>
                <div class="flex gap-3 items-start">
                  <div class="flex-1">
                    <label class="text-[10px] text-sky-700 font-bold mb-1 block">Upload File Foto (JPG/PNG)</label>
                    <input type="file" id="newPegawaiFotoFile" accept="image/*" onchange="previewPegawaiFoto(this)" class="w-full text-xs rounded-xl border border-slate-200 bg-white px-2 py-1.5 cursor-pointer">
                  </div>
                  <div class="flex-1">
                    <label class="text-[10px] text-slate-500 font-bold mb-1 block">ATAU URL / Path Foto</label>
                    <input type="text" id="newPegawaiFotoURL" placeholder="uploads/images/... atau https://..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
                  </div>
                  <div class="flex-shrink-0">
                    <label class="text-[10px] text-slate-500 font-bold mb-1 block">Preview</label>
                    <img id="prevPegawaiFoto" src="assets/images/logo-psda.png" alt="Preview" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                  </div>
                </div>
              </div>
            </div>
            <div class="flex justify-end">
              <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow flex items-center gap-1.5 transition-all">
                <i class="ph-bold ph-plus-circle"></i>
                <span>Tambah Pegawai Baru</span>
              </button>
            </div>
          </form>

          <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
              <thead class="bg-slate-100 text-slate-600 font-bold uppercase text-[10px]">
                <tr>
                  <th class="p-3 rounded-l-xl">Foto</th>
                  <th class="p-3">Nama Pegawai</th>
                  <th class="p-3">NIP</th>
                  <th class="p-3">Jabatan</th>
                  <th class="p-3 text-right rounded-r-xl">Aksi</th>
                </tr>
              </thead>
              <tbody id="cmsPegawaiTableBody" class="divide-y divide-slate-100"></tbody>
            </table>
          </div>
        </div>
      </div>

