  <!-- MODAL DETAIL SATUAN PELAYANAN (SATPEL) -->
  <div id="modalSatpelDetail" class="modal-overlay hidden">
    <div class="glass-panel rounded-3xl p-6 sm:p-8 w-full max-w-xl max-h-[90vh] overflow-y-auto shadow-2xl space-y-6">
      <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-jabar-navy text-jabar-gold flex items-center justify-center text-xl border border-jabar-gold/40">
            <i class="ph-bold ph-map-trifold"></i>
          </div>
          <div>
            <h3 id="satpelDetailNama" class="text-base font-black text-jabar-navy">Satuan Pelayanan</h3>
            <p id="satpelDetailKode" class="text-xs text-slate-500 font-mono">Kode: SP-01</p>
          </div>
        </div>
        <button onclick="closeSatpelDetailModal()" class="p-2 rounded-xl hover:bg-slate-100 text-slate-400 hover:text-slate-700">
          <i class="ph-bold ph-x text-lg"></i>
        </button>
      </div>

      <div class="space-y-4 text-xs">
        <div>
          <span class="font-bold text-slate-700 uppercase tracking-wider text-[10px]">Cakupan Teritorial:</span>
          <p id="satpelDetailCakupan" class="text-slate-800 font-semibold mt-0.5 leading-relaxed">-</p>
        </div>

        <p id="satpelDetailDeskripsi" class="text-slate-600 leading-relaxed"></p>

        <div class="grid grid-cols-2 gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200">
          <div>
            <span class="font-bold text-slate-500 uppercase text-[9px]">Pos Pantau:</span>
            <p id="satpelDetailPos" class="font-black text-jabar-navy text-sm mt-0.5">-</p>
          </div>
          <div>
            <span class="font-bold text-slate-500 uppercase text-[9px]">Luas Wilayah:</span>
            <p id="satpelDetailLuas" class="font-black text-jabar-navy text-sm mt-0.5">-</p>
          </div>
          <div>
            <span class="font-bold text-slate-500 uppercase text-[9px]">Panjang Sungai:</span>
            <p id="satpelDetailSungai" class="font-black text-jabar-navy text-sm mt-0.5">-</p>
          </div>
        </div>

        <div>
          <span class="font-bold text-slate-700 uppercase tracking-wider text-[10px]">Sungai Utama:</span>
          <div id="satpelDetailSungaiUtama" class="flex flex-wrap gap-1.5 mt-1"></div>
        </div>

        <div>
          <span class="font-bold text-slate-700 uppercase tracking-wider text-[10px]">Infrastruktur:</span>
          <ul id="satpelDetailInfrastruktur" class="list-disc pl-4 mt-1 text-slate-600 space-y-0.5"></ul>
        </div>

        <div>
          <span class="font-bold text-slate-700 uppercase tracking-wider text-[10px]">Koordinator Satpel:</span>
          <p id="satpelDetailKoordinator" class="text-slate-800 font-bold mt-0.5">-</p>
        </div>

        <div>
          <span class="font-bold text-slate-700 uppercase tracking-wider text-[10px]">Alamat Posko / Kantor:</span>
          <p id="satpelDetailAlamat" class="text-slate-600 mt-0.5">-</p>
        </div>
      </div>

      <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
        <a id="satpelDetailMapLink" href="#" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-sky-600 hover:text-sky-700">Lihat Wilayah di Google Maps</a>
        <button onclick="closeSatpelDetailModal()" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
          Tutup Detail
        </button>
      </div>
    </div>
  </div>

  <!-- MODAL BACA BERITA -->
  <div id="modalDetailBerita" class="modal-overlay hidden" role="dialog" aria-modal="true" aria-labelledby="detailBeritaJudul">
    <div class="glass-panel rounded-3xl w-full max-w-2xl max-h-[92vh] overflow-y-auto shadow-2xl bg-white">
      <img id="detailBeritaFoto" src="" alt="" class="w-full h-56 object-cover" onerror="handleImgError(this)">
      <div class="p-6 sm:p-8 space-y-3">
        <span id="detailBeritaKategori" class="inline-block text-[10px] font-extrabold px-3 py-1 rounded-full bg-jabar-navy text-jabar-gold uppercase tracking-wider"></span>
        <p id="detailBeritaMeta" class="text-[11px] text-slate-400"></p>
        <h3 id="detailBeritaJudul" class="text-xl font-black text-jabar-navy leading-snug"></h3>
        <p id="detailBeritaIsi" class="text-sm text-slate-600 leading-relaxed whitespace-pre-line"></p>
        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
          <button type="button" onclick="shareCurrentBerita()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">Salin Tautan Berita</button>
          <button type="button" onclick="closeBeritaModal()" class="px-4 py-2.5 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL FORMULIR LAYANAN PUBLIK ONLINE -->
  <div id="modalLayananForm" class="modal-overlay hidden">
    <div class="glass-panel rounded-3xl p-6 sm:p-8 w-full max-w-2xl max-h-[92vh] overflow-y-auto shadow-2xl space-y-6">
      
      <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div class="flex items-center gap-3">
          <div id="modalLayananIcon" class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center text-xl">
            <i class="ph-bold ph-paper-plane-tilt"></i>
          </div>
          <div>
            <h3 id="modalLayananTitle" class="text-base font-black text-jabar-navy">Formulir Layanan</h3>
            <p id="modalLayananSubtitle" class="text-xs text-slate-500">Silakan lengkapi formulir di bawah ini</p>
          </div>
        </div>
        <button onclick="closeServiceModal()" class="p-2 rounded-xl hover:bg-slate-100 text-slate-400 hover:text-slate-700">
          <i class="ph-bold ph-x text-lg"></i>
        </button>
      </div>

      <form id="publicServiceForm" onsubmit="handlePublicServiceSubmit(event)" class="space-y-4">
        <input type="hidden" id="serviceTypeInput" value="pengaduan">

        <!-- Form Pengaduan Fields -->
        <div id="fieldsPengaduan" class="space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap (Sesuai KTP) *</label>
              <input type="text" id="pengaduanNama" required placeholder="Nama lengkap Anda" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp / HP (+62) *</label>
              <div class="flex items-center">
                <span class="bg-slate-100 border border-r-0 border-slate-200 px-3 py-2.5 rounded-l-xl text-xs text-slate-600 font-bold">+62</span>
                <input type="tel" id="pengaduanKontak" required placeholder="81234567890" class="w-full text-xs px-3.5 py-2.5 rounded-r-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Email Aktif *</label>
              <input type="email" id="pengaduanEmail" required placeholder="email@domain.com" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Laporan *</label>
              <select id="pengaduanKategori" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white font-medium">
                <option value="Kerusakan Tanggul">Kerusakan Tanggul / Pintu Air</option>
                <option value="Pendangkalan Irigasi">Pendangkalan / Sedimen Saluran Irigasi</option>
                <option value="Pencemaran Air">Pencemaran Limbah Aliran Sungai</option>
                <option value="Banjir dan Genangan">Luapan Banjir / Genangan Pemukiman</option>
                <option value="Lainnya">Lainnya</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Kejadian (Kecamatan, Kelurahan / Desa, Titik Sungai) *</label>
            <input type="text" id="pengaduanLokasi" required placeholder="Contoh: Jl. Tajur No. 12, Kec. Bogor Timur, Sempadan Sungai Ciliwung" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Uraian Detail Laporan Pengaduan *</label>
            <textarea id="pengaduanDetail" rows="3" required placeholder="Jelaskan kronologi, dampak terhadap warga, dan kondisi terkini..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
          </div>
        </div>

        <!-- Form Narasumber Fields -->
        <div id="fieldsNarasumber" class="space-y-4 hidden">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Instansi / Lembaga Pengundang *</label>
              <input type="text" id="narasumberInstansi" placeholder="Nama Universitas / Instansi / Komunitas" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nama PIC Penanggung Jawab *</label>
              <input type="text" id="narasumberNama" placeholder="Nama lengkap PIC" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp PIC (+62) *</label>
              <div class="flex items-center">
                <span class="bg-slate-100 border border-r-0 border-slate-200 px-3 py-2.5 rounded-l-xl text-xs text-slate-600 font-bold">+62</span>
                <input type="tel" id="narasumberKontak" placeholder="81234567890" class="w-full text-xs px-3.5 py-2.5 rounded-r-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Email Aktif *</label>
              <input type="email" id="narasumberEmail" placeholder="email@instansi.ac.id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Acara yang Dimohonkan *</label>
            <input type="date" id="narasumberTanggal" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Topik Bahasan & Tempat Acara *</label>
            <textarea id="narasumberDetail" rows="3" placeholder="Contoh: Webinar Konservasi Air DAS Ciliwung, via Zoom / Aula Kampus..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
          </div>
        </div>

        <!-- Form PKL / Riset Fields -->
        <div id="fieldsPKL" class="space-y-4 hidden">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nama Mahasiswa / Siswa Pemohon *</label>
              <input type="text" id="pklNama" placeholder="Nama lengkap Anda" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk Mahasiswa / NISN *</label>
              <input type="text" id="pklNIM" placeholder="NIM / NISN" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Asal Kampus / Sekolah *</label>
              <input type="text" id="pklKampus" placeholder="Contoh: Institut Pertanian Bogor" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Jurusan / Program Studi *</label>
              <input type="text" id="pklJurusan" placeholder="Contoh: Teknik Sipil & Lingkungan" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp (+62) *</label>
              <div class="flex items-center">
                <span class="bg-slate-100 border border-r-0 border-slate-200 px-3 py-2.5 rounded-l-xl text-xs text-slate-600 font-bold">+62</span>
                <input type="tel" id="pklKontak" placeholder="81234567890" class="w-full text-xs px-3.5 py-2.5 rounded-r-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Email Aktif *</label>
              <input type="email" id="pklEmail" placeholder="mahasiswa@kampus.ac.id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Rencana Periode Magang *</label>
            <input type="text" id="pklPeriode" placeholder="Contoh: 1 Juli - 31 Agustus 2026" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tujuan Magang / Judul Riset *</label>
            <textarea id="pklDetail" rows="2" placeholder="Tuliskan fokus bidang kajian atau tujuan praktik kerja..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
          </div>
        </div>

        <!-- Form Permohonan Pengajuan Data Fields -->
        <div id="fieldsData" class="space-y-4 hidden">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pemohon *</label>
              <input type="text" id="dataNama" placeholder="Nama lengkap pemohon" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Instansi / Kampus / Lembaga *</label>
              <input type="text" id="dataInstansi" placeholder="Nama instansi, kampus, atau perorangan" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp (+62) *</label>
              <div class="flex items-center">
                <span class="bg-slate-100 border border-r-0 border-slate-200 px-3 py-2.5 rounded-l-xl text-xs text-slate-600 font-bold">+62</span>
                <input type="tel" id="dataKontak" placeholder="81234567890" class="w-full text-xs px-3.5 py-2.5 rounded-r-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Email Aktif *</label>
              <input type="email" id="dataEmail" placeholder="email@domain.com" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Data yang Dimohonkan *</label>
              <select id="dataJenis" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white font-medium">
                <option value="Data Tinggi Muka Air (TMA) & Debit">Data Tinggi Muka Air (TMA) &amp; Debit</option>
                <option value="Data Curah Hujan & Hidrologi">Data Curah Hujan &amp; Hidrologi</option>
                <option value="Data Jaringan Irigasi & Sungai">Data Jaringan Irigasi &amp; Sungai</option>
                <option value="Peta & Informasi Wilayah Sungai">Peta &amp; Informasi Wilayah Sungai</option>
                <option value="Data & Informasi Publik Lainnya">Data &amp; Informasi Publik Lainnya</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Periode / Rentang Waktu Data *</label>
              <input type="text" id="dataPeriode" placeholder="Contoh: Januari - Desember 2026" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Rincian Kebutuhan &amp; Tujuan Penggunaan Data *</label>
            <textarea id="dataDetail" rows="3" placeholder="Jelaskan lokasi/pos sungai, format data yang dibutuhkan, serta tujuan kajian atau penelitian..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
          </div>
        </div>

        <!-- Area Drag & Drop Berkas Lampiran -->
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">
            Unggah Berkas Pendukung (Surat Pengantar / Foto Bukti Lapangan)
          </label>
          <div id="dropZone" class="drop-zone">
            <input type="file" id="fileUploadInput" class="hidden" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" onchange="handleFileSelected(this.files)">
            <div class="space-y-1">
              <i class="ph-bold ph-cloud-arrow-up text-3xl text-sky-600"></i>
              <p class="text-xs font-bold text-slate-700">Tarik & Letakkan Berkas di Sini, atau <span class="text-sky-600 underline">Pilih File</span></p>
              <p class="text-[10px] text-slate-400">Mendukung format PDF, JPG, PNG (Maksimal ukuran 5MB)</p>
            </div>
          </div>
          <div id="uploadedFileInfo" class="hidden mt-2 p-3 bg-emerald-50 rounded-xl border border-emerald-200 flex items-center justify-between text-xs text-emerald-800">
            <span class="flex items-center gap-2">
              <i class="ph-bold ph-file-text text-base"></i>
              <span id="uploadedFileName" class="font-bold">dokumen.pdf</span>
              <span id="uploadedFileSize" class="text-[10px] text-emerald-600">(1.2 MB)</span>
            </span>
            <button type="button" onclick="clearUploadedFile()" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
          </div>
        </div>

        <!-- Tombol Aksi Form -->
        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
          <button type="button" onclick="closeServiceModal()" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
            Batal
          </button>
          <button type="submit" id="btnSubmitService" class="px-6 py-2.5 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold shadow-md border border-jabar-gold/40 flex items-center gap-2 transition-all">
            <i class="ph-bold ph-paper-plane-right text-base text-jabar-gold"></i>
            <span>Kirim Permohonan Resmi</span>
          </button>
        </div>
      </form>

    </div>
  </div>

  <!-- MODAL BUKTI PENGIRIMAN (DAPAT DIUNDUH PDF) -->
  <div id="modalBuktiLaporan" class="modal-overlay hidden">
    <div class="glass-panel rounded-3xl p-5 sm:p-7 w-full max-w-3xl max-h-[94vh] overflow-y-auto shadow-2xl space-y-4">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl shadow-sm">
            <i class="ph-fill ph-check-circle"></i>
          </div>
          <div>
            <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Laporan Berhasil Terkirim</span>
            <h3 class="text-base sm:text-lg font-black text-jabar-navy mt-0.5">Bukti Pengiriman Resmi</h3>
          </div>
        </div>
        <button onclick="closeBuktiLaporanModal()" class="p-2 rounded-xl hover:bg-slate-100 text-slate-400 hover:text-slate-700">
          <i class="ph-bold ph-x text-lg"></i>
        </button>
      </div>

      <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-slate-100 p-3">
        <div id="buktiReceiptPreview" class="mx-auto"></div>
      </div>

      <div class="flex flex-col sm:flex-row items-center justify-end gap-2">
        <button type="button" onclick="downloadBuktiPdf()" id="btnDownloadBukti" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow flex items-center justify-center gap-2 transition-all">
          <i class="ph-bold ph-file-pdf text-base"></i>
          <span>Unduh Bukti (PDF)</span>
        </button>
        <button type="button" onclick="closeBuktiLaporanModal()" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white text-xs font-bold transition-all">
          Selesai
        </button>
      </div>
    </div>
  </div>

