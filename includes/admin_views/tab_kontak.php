      <!-- TAB 5: EDIT INFORMASI KONTAK & HERO PORTAL -->
      <div id="tab-kontak" class="tab-content space-y-8">
        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-6">
          <h3 class="text-base font-extrabold text-jabar-navy">Perbarui Informasi Kontak Resmi Instansi</h3>

          <form id="formEditKontak" onsubmit="handleSaveKontakCMS(event)" class="space-y-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Kantor</label>
              <input type="text" id="cmsAlamat" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Titik Koordinat Peta Kantor (format DMS atau desimal)</label>
              <input type="text" id="cmsKoordinat" placeholder="6°35'51.4&quot;S 106°47'29.4&quot;E atau -6.597611, 106.791500" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Telepon</label>
                <input type="text" id="cmsTelepon" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email Resmi</label>
                <input type="email" id="cmsEmail" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jam Pelayanan</label>
                <input type="text" id="cmsJamKerja" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Akun Instagram</label>
                <input type="text" id="cmsInstagram" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end">
              <button type="submit" class="px-6 py-2.5 rounded-xl bg-jabar-navy hover:bg-jabar-blue text-white font-bold text-xs shadow-md border border-jabar-gold/40 transition-all">
                Simpan Perubahan Kontak
              </button>
            </div>
          </form>
        </div>

        <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-4">
          <h3 class="text-base font-extrabold text-jabar-navy">Edit Teks Hero Banner & Tagline Utama</h3>
          <form onsubmit="handleSaveHeroCMS(event)" class="space-y-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Badge Atas</label>
              <input type="text" id="cmsHeroBadge" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Tagline Judul Utama</label>
              <input type="text" id="cmsHeroTagline" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Pengantar</label>
              <textarea id="cmsHeroDeskripsi" rows="3" required class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
            </div>
            <div class="flex justify-end">
              <button type="submit" class="px-5 py-2.5 rounded-xl bg-jabar-navy text-white text-xs font-bold shadow-md transition-all">Simpan Banner Hero</button>
            </div>
          </form>
        </div>

        <div id="securityAccountCard" class="glass-panel rounded-3xl p-6 sm:p-8 border border-white space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-jabar-navy text-jabar-gold flex items-center justify-center text-xl">
              <i class="ph-bold ph-shield-check"></i>
            </div>
            <div>
              <h3 class="text-base font-extrabold text-jabar-navy">Keamanan Akun Administrator (Ganti Username &amp; Kata Sandi)</h3>
              <p class="text-xs text-slate-500">Kata sandi disimpan dalam bentuk hash Bcrypt di server (minimal 8 karakter).</p>
            </div>
          </div>
          <form id="formChangeAdminPass" onsubmit="handleChangeAdminPassword(event)" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Username Administrator</label>
                <input type="text" id="secNewUsername" required minlength="3" maxlength="32" placeholder="admin" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Saat Ini *</label>
                <input type="password" id="secCurrentPassword" required autocomplete="current-password" placeholder="Masukkan kata sandi saat ini" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Baru (Min. 8 Karakter) *</label>
                <input type="password" id="secNewPassword" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter kombinasi kuat" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru *</label>
                <input type="password" id="secConfirmPassword" required minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi baru" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
              </div>
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end">
              <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition-all">
                Perbarui Kredensial Admin
              </button>
            </div>
          </form>
        </div>
      </div>

