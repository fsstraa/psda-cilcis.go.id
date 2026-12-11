# PORTAL RESMI UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
### DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT

Portal web resmi, interaktif, dan modular untuk **UPTD Pengelolaan Sumber Daya Air (PSDA) Wilayah Sungai Ciliwung-Cisadane** (Dinas Sumber Daya Air Provinsi Jawa Barat). Dirancang dengan identitas visual resmi pemerintah Jawa Barat, responsif di HP maupun PC, serta siap dioperasikan pada server PHP maupun pratinjau statis GitHub Pages.

- **Repositori GitHub**: https://github.com/fsstraa/psda-cilcis.go.id
- **Live Demo Portal Publik**: https://fsstraa.github.io/psda-cilcis.go.id/
- **Live Demo Panel Admin (Pratinjau)**: https://fsstraa.github.io/psda-cilcis.go.id/admin.html

---

## 1. Ringkasan Teknologi & Arsitektur Sistem

| Lapisan | Teknologi yang Digunakan |
| :--- | :--- |
| **Backend & Templating** | PHP 8+ (tanpa framework berat, langsung jalan di XAMPP / Apache / Nginx) |
| **Frontend & UI** | HTML5, Tailwind CSS, Custom CSS (`css/style.css`), Vanilla JavaScript ES6+ (modular) |
| **Visualisasi & Peta** | Chart.js (hidrograf TMA), MapLibre GL JS + Esri/OpenFreeMap (Peta Kantor 3D) |
| **Dokumen Bukti** | `html2pdf.js` (cetak bukti pengajuan ukuran A4 dengan kop surat resmi & tautan tiket) |
| **Penyimpanan Data** | JSON Server Storage (`data/*.json` dilindungi `.htaccess`), dengan fallback `localStorage` untuk demo statis |
| **Notifikasi** | Telegram Bot API, Email (SMTP Gmail / `mail()`), dan WhatsApp (Fonnte / `wa.me`) |
| **CI/CD Demo** | GitHub Actions (`.github/workflows/deploy-pages.yml`) |

### Alur Kerja Sistem Secara Umum

```text
[ Pengunjung / Masyarakat ]
        │
        ▼  (Buka index.php — Multi-View SPA)
┌───────────────────────────────────────────────────────────────────────┐
│  js/data.js + js/public/*                                             │
│  • Ambil konten & TMA: GET api/data.php                               │
│  • Kirim layanan publik: POST api/pengaduan.php                       │
│  • Lacak status tiket:   GET api/pengaduan.php?action=cek_tiket       │
└───────┬──────────────────────────┬────────────────────────┬───────────┘
        │                          │                        │
        ▼                          ▼                        ▼
[ api/data.php ]          [ api/pengaduan.php ]    [ api/tma_resmi.php ]
  Baca/simpan ke            Simpan tiket 001/hari    Tarik data real-time
  data/psda_data.json       ke data/pengaduan.json   BBWS / DSDA / PetaBencana
                                   │
                                   ▼
                         [ includes/notifier.php ]
                    Kirim notif ke Telegram Bot Admin,
                   Email Admin, & Email Bukti ke Pemohon

[ Admin / Petugas ] ──► [ admin.php + js/admin/* ]
                          • Login aman (Bcrypt + Session + Rate Limit)
                          • Edit TMA, Berita, Profil, Pegawai, Slider, Kontak/Peta
                          • Kelola Tiket Layanan & Ubah Status (kirim notif ke pemohon)
                          • Semua request tulis wajib menyertakan X-CSRF-Token
```

---

## 2. Penjelasan Lengkap Struktur File & Folder

### A. Halaman Utama (`Root`)
| File | Fungsi |
| :--- | :--- |
| `index.php` | Kerangka utama portal publik (head, metadata SEO/OpenGraph, pemanggil potongan halaman `includes/views/*` dan skrip `js/public/*`). |
| `admin.php` | Kerangka utama Panel Admin CMS (proteksi sesi PHP, meta `csrf-token`, pemanggil `includes/admin_views/*` dan skrip `js/admin/*`). |
| `.gitignore` | Melindungi berkas sensitif server (`notifikasi_config.json`, `notifikasi_log.json`, `admin_auth.json`, `login_attempts.json`, `sessions/`, lampiran warga) agar tidak ikut ter-upload ke GitHub. |
| `.github/workflows/deploy-pages.yml` | Alur otomatis GitHub Actions: mengompilasi `index.php` & `admin.php` menjadi HTML statis lalu menayangkannya ke GitHub Pages setiap ada *push* ke branch `main`. |

### B. Backend REST API (`api/`)
| File | Fungsi |
| :--- | :--- |
| `api/auth.php` | Autentikasi admin: cek status sesi (`GET`), login dengan pengecekan `Bcrypt` & pembatasan percobaan gagal per IP (`MAX 5x / 10 menit`), logout, serta ganti username & kata sandi admin (`change_password`). |
| `api/data.php` | Endpoint data utama: `GET` untuk mengambil data portal sekaligus menyinkronkan TMA resmi; `POST` (wajib login + CSRF) untuk menyimpan perubahan dari Admin CMS ke `data/psda_data.json`. |
| `api/tma_resmi.php` | Agregator telemetri resmi dari BBWS Ciliwung-Cisadane (FMSCC/SIH3/Higertech), Posko Banjir DSDA, dan PetaBencana.id beserta perhitungan status Siaga 1–4 & estimasi debit. |
| `api/pengaduan.php` | Mengelola layanan publik: menerima kiriman form (Pengaduan, Narasumber, Magang/PKL, Pengajuan Data), membuat nomor tiket harian mulai `001`, validasi MIME lampiran, cek status tiket publik (`cek_tiket` tanpa data pribadi), serta aksi admin (ubah status, hapus, simpan konfigurasi notif, tes Telegram). |
| `api/upload.php` | Endpoint khusus Admin (wajib login + CSRF) untuk mengunggah foto slider & foto pegawai (validasi ukuran maks 5 MB dan tipe gambar JPG/PNG/WebP asli via `getimagesize`) ke `uploads/images/`. |

### C. Modul Inti & Potongan Tampilan PHP (`includes/`)
| File / Folder | Fungsi |
| :--- | :--- |
| `includes/config.php` | Konfigurasi path folder, header keamanan HTTP (`nosniff`, `SAMEORIGIN`, `Referrer-Policy`), sesi aman (`HttpOnly`, `SameSite=Lax`, batas idle 2 jam), generator/verifikator `CSRF Token`, dan helper baca/tulis JSON. |
| `includes/header.php` | Header lengket (*sticky*) dengan 3 logo resmi (Pemprov Jabar, DSDA, UPTD PSDA), menu navigasi desktop, dan menu dropdown HP. |
| `includes/footer.php` | Footer 4 kolom (profil instansi, navigasi cepat, daftar 4 Satpel, kontak tersinkronisasi) + tombol gembok akses Admin CMS. |
| `includes/notifier.php` | Mesin notifikasi otomatis: menyusun dan mengirim pesan Telegram Bot (`sendMessage`), email HTML via SMTP Gmail / `mail()`, dan WhatsApp gateway Fonnte / tautan `wa.me`. |
| `includes/views/` | Potongan HTML halaman publik agar mudah diedit terpisah: `beranda.php`, `tma.php`, `profil.php`, `wilayah.php`, `layanan.php`, `berita.php`, `kontak.php`, dan `modals.php`. |
| `includes/admin_views/` | Potongan HTML dashboard admin: `login.php`, `sidebar.php`, `tab_dashboard.php`, `tab_tma.php`, `tab_profil.php`, `tab_berita.php`, `tab_slider.php`, `tab_kontak.php`, dan `tab_pengaduan.php`. |

### D. Logika Frontend JavaScript (`js/`)
| File | Fungsi |
| :--- | :--- |
| `js/data.js` | Klien API (`fetchPSDAData`, `savePSDAData`, `uploadImageToServer`, `syncOfficialTMAApi`), helper keamanan `escapeHtml()` (anti-XSS), pengelola `X-CSRF-Token`, format tanggal Indonesia, serta `hitungStatusTMA()`. |
| `js/public/core.js` | Pengatur navigasi SPA (`switchPublicView`, routing hash & parameter `?tiket=...`), jam real-time, sinkronisasi kontak topbar/footer, tombol Esc/klik latar modal, dan notifikasi *toast*. |
| `js/public/beranda.js` | Teks & slider foto Hero (4,5 detik + titik indikator), animasi partikel air canvas, serta ringkasan 4 pos TMA terkini di Beranda. |
| `js/public/tma.js` | Kartu elevasi & status siaga 4 pos pantau TMA, tombol segarkan manual, dan grafik hidrograf interaktif Chart.js dengan garis ambang Siaga 4. |
| `js/public/profil-wilayah.js` | Slider foto kantor, daftar Visi/Misi/Fungsi UPTD, **slider 2 baris pegawai/struktur kepegawaian** (bergulir halus real-time, bisa digeser, ditahan untuk berhenti, dan tombol kembali ke awal), serta kartu & modal detail 4 Satpel. |
| `js/public/berita.js` | Daftar berita, filter kategori & pencarian judul/topik, serta modal pembaca artikel lengkap + salin tautan. |
| `js/public/layanan.js` | Modal 4 layanan publik (Pengaduan, Narasumber, Magang/PKL, Pengajuan Data), unggah berkas *drag & drop*, generator **PDF A4 kop surat resmi** via `iframe` terisolasi (nomor tiket dapat diklik), serta fitur **Lacak Status Tiket**. |
| `js/public/peta-kantor.js` | Konversi koordinat DMS/desimal dan **Peta Kantor 3D** berbasis MapLibre GL (mode *3D Satelit*, *3D Peta*, dan embed *Google Maps*, lengkap dengan kontrol 2D/3D, Putar 360°, Pusatkan, Rute, & Salin Koordinat). |
| `js/admin/auth.js` | Login/logout admin, deteksi mode pratinjau statis (GitHub Pages), ganti username & kata sandi, banner peringatan sandi awal, navigasi tab CMS, dan statistik dashboard. |
| `js/admin/tma-kontak.js` | Form edit nilai TMA & sinkronisasi API resmi, edit kontak resmi, titik koordinat peta (DMS/desimal), serta teks Hero Banner. |
| `js/admin/konten.js` | Pengelolaan Visi/Misi/Tupoksi, tambah/hapus Pegawai, tambah/hapus Berita, serta kelola foto Slider Beranda (maks 5) & Slider Profil. |
| `js/admin/pengaduan.js` | Kotak masuk seluruh permohonan layanan (filter kategori, ubah status + notifikasi ke pemohon, hapus laporan), serta form pengaturan Bot Telegram, SMTP Gmail, & WhatsApp Fonnte. |

### E. Aset, Gaya, & Data (`assets/`, `css/`, `data/`, `uploads/`)
| Folder / File | Fungsi |
| :--- | :--- |
| `css/style.css` | Variabel warna identitas Jawa Barat, efek kaca (*glassmorphism*), animasi gelombang air, gaya kartu peta 3D, dan slider pegawai 2 baris. |
| `assets/images/` | Logo resmi PNG transparan (`logo-jabar.png`, `logo-dsda.png`, `logo-psda.png`). |
| `data/` | Penyimpanan data JSON server (`psda_data.json`, `pengaduan.json`) dan berkas runtime privat (`notifikasi_config.json`, `admin_auth.json`, dll.). Dilindungi `data/.htaccess` agar tidak dapat diunduh publik. |
| `uploads/` | `uploads/images/` menyimpan foto publik yang diunggah admin; berkas lampiran warga disimpan di `uploads/` dengan proteksi `uploads/.htaccess` yang memblokir eksekusi skrip. |

---

## 3. Cara Kerja Fitur Utama

1. **Monitoring TMA Real-Time**: Saat portal dibuka atau tombol *Segarkan Data* ditekan, `api/data.php` memanggil `api/tma_resmi.php` untuk mengambil elevasi terkini dari pos pantau (Katulampa, Empang, Depok, Kali Bekasi), menghitung status siaga & debit, lalu menampilkannya sebagai kartu status dan grafik 6 jam terakhir.
2. **Layanan Publik & Penomoran Tiket Harian (`001`)**: Masyarakat memilih salah satu dari 4 layanan (*Pengaduan*, *Narasumber*, *Magang/PKL*, atau *Pengajuan Data*). Sistem membuat nomor tiket berurutan per jenis layanan mulai dari `001` (`ADU-001`, `NRS-001`, `PKL-001`, `DAT-001`) yang otomatis kembali ke `001` setiap berganti hari (WIB), mengirim notifikasi ke Telegram Bot & email admin, serta menerbitkan **Surat Bukti PDF A4** dengan nomor tiket yang bisa diklik langsung untuk melacak status.
3. **Peta Kantor 3D (`6°35'51.4"S 106°47'29.4"E`)**: Pada tab *Kontak*, peta dimuat secara *lazy* saat tab dibuka menggunakan MapLibre GL dengan bangunan 3D, citra satelit, kartu tempat bergaya Google Maps, dan kontrol kamera 2D/3D/360° (otomatis beralih ke iframe Google Maps bila WebGL tidak tersedia).
4. **Mode Server PHP vs Mode Demo GitHub Pages**:
   - **Di Server PHP (XAMPP / VPS / `.go.id`)**: Seluruh perubahan di `admin.php`, unggahan gambar, tiket pengaduan, dan notifikasi Telegram/Email tersimpan **permanen** di server.
   - **Di GitHub Pages (`.github.io`)**: Karena hosting statis tidak menjalankan PHP, `js/data.js` otomatis memakai mode pratinjau lokal (`localStorage`) di browser pengguna masing-masing.

---

## 4. Cara Menjalankan Lokal & Persiapan Server `.go.id`

### Menjalankan di Komputer Lokal (XAMPP PHP CLI)
1. Buka folder `D:\PSDA-CILCIS.go.id\` di terminal.
2. Jalankan server PHP bawaan:
   ```powershell
   C:\xampp\php\php.exe -S localhost:8000
   ```
3. Akses di browser:
   - **Portal Publik**: `http://localhost:8000/index.php`
   - **Panel Admin CMS**: `http://localhost:8000/admin.php`

### Keamanan & Langkah Deploy ke Domain `.go.id`
- **Gunakan server PHP 8+ dengan HTTPS (SSL)** dan pastikan folder `data/` serta `uploads/` memiliki izin tulis (`writable`) oleh proses PHP.
- **Proteksi Direktori**: Pada Apache, `data/.htaccess` dan `uploads/.htaccess` otomatis aktif. Jika server memakai **Nginx**, pastikan memblokir akses HTTP ke `/data/*` dan melarang eksekusi `.php` di dalam `/uploads/*`.
- **Akun Admin**: Kredensial disimpan terenkripsi (`Bcrypt`) di `data/admin_auth.json` (atau variabel lingkungan `PSDA_ADMIN_USER` & `PSDA_ADMIN_PASS_HASH`). Setelah tayang di server resmi, **segera ganti username dan kata sandi awal** melalui menu **Kontak & Hero Banner → Keamanan Akun Administrator**.
- **Pengembangan Lanjutan**: Jika nanti skala data sudah besar atau diwajibkan oleh pengelola server `.go.id`, lapisan backend di `api/*.php` dapat dimigrasikan ke **MySQL / PostgreSQL** tanpa perlu mengubah modul tampilan di `includes/views/` dan `js/public/`.
