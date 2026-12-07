# PORTAL RESMI UPTD PSDA WILAYAH SUNGAI CILIWUNG - CISADANE
### DINAS SUMBER DAYA AIR PROVINSI JAWA BARAT

Portal web resmi, interaktif, dan modular berbasis **PHP & JSON Server Storage** untuk **UPTD Pengelolaan Sumber Daya Air (PSDA) Wilayah Sungai Ciliwung-Cisadane** dengan tema **Modern Government x Jawa Barat Identity (Navy Blue & Gold Accent)**.

---

## 📁 Struktur Direktori Project

```text
D:\PSDA-CILCIS.go.id\
├── index.php               # Halaman Utama Portal Publik (Multi-View SPA & PHP Modular)
├── admin.php               # Panel Kendali Admin CMS (Terproteksi Session PHP)
├── api/                    # REST API Endpoints Backend PHP
│   ├── auth.php            # Autentikasi login/logout admin (Bcrypt Password Hash & Session)
│   ├── data.php            # Endpoint GET (Publik + Auto-Sync TMA) & POST (Khusus Admin)
│   ├── tma_resmi.php       # Konektor & Agregator API Telemetri Resmi (BBWS Cilicis, DSDA, PetaBencana)
│   ├── pengaduan.php       # Endpoint pengiriman tiket layanan publik & kotak masuk admin
│   └── upload.php          # Endpoint unggah foto slider & pegawai khusus admin
├── includes/               # Komponen & Tampilan Modular PHP
│   ├── config.php          # Konfigurasi path, keamanan sesi, CSRF, dan helper JSON
│   ├── header.php          # Header & Navbar dengan 3 Logo Resmi Transparan
│   ├── footer.php          # Footer dengan Ikon Gembok Diskret Akses Admin CMS
│   ├── notifier.php        # Pengiriman notifikasi Email/Telegram/WhatsApp
│   ├── views/              # Potongan halaman publik (beranda, tma, profil, wilayah, layanan, berita, kontak, modals)
│   └── admin_views/        # Potongan halaman Admin CMS (login, sidebar, tab_*)
├── data/                   # Penyimpanan Data Permanen Server (Dilindungi .htaccess)
│   ├── .htaccess           # Proteksi akses unduh langsung ke file JSON
│   ├── psda_data.json      # Database utama (TMA 4 Pos, Berita, Profil, Slider, Kontak)
│   └── pengaduan.json      # Database tiket layanan & aspirasi masyarakat
├── uploads/                # Direktori berkas unggahan (Dilindungi .htaccess)
│   ├── .htaccess           # Mencegah eksekusi script di folder upload
│   └── images/             # Penyimpanan foto slider & pegawai yang diunggah admin
├── css/
│   └── style.css           # Custom Styling, Animasi Gelombang Air, Slider & Peta 3D
├── js/
│   ├── data.js             # Modul Fetch API Server, CSRF, escapeHtml & Helper Status TMA
│   ├── public/             # Modul JS Portal Publik (core, beranda, tma, profil-wilayah, berita, layanan, peta-kantor)
│   └── admin/              # Modul JS Admin CMS (auth, tma-kontak, konten, pengaduan)
└── assets/
    └── images/             # Logo Resmi Instansi (PNG Transparan Tanpa Latar Belakang)
        ├── logo-jabar.png  # Logo Pemerintah Provinsi Jawa Barat (Transparan)
        ├── logo-dsda.png   # Logo Dinas Sumber Daya Air Jawa Barat (Transparan)
        └── logo-psda.png   # Logo UPTD PSDA WS Ciliwung-Cisadane (Transparan)
```

---

## 🚀 Cara Menjalankan Project (XAMPP / PHP Built-in Server)

### Cara Cepat via Terminal VS Code (XAMPP PHP CLI)
1. Buka folder `D:\PSDA-CILCIS.go.id\` di **VS Code**.
2. Buka Terminal (`Ctrl + ~`) dan jalankan perintah:
   ```powershell
   C:\xampp\php\php.exe -S localhost:8000
   ```
3. Buka di browser:
   - **Portal Publik**: `http://localhost:8000/index.php`
   - **Panel Admin CMS**: `http://localhost:8000/admin.php` (atau klik ikon gembok di bagian bawah footer)

### Cara via XAMPP Apache (`htdocs`)
1. Salin atau buat junction folder ke `C:\xampp\htdocs\PSDA-CILCIS.go.id`.
2. Nyalakan **Apache** di XAMPP Control Panel.
3. Akses `http://localhost/PSDA-CILCIS.go.id/`.

---

## 🔐 Keamanan & Manajemen Akun Administrator CMS
- **Akses**: Ikon gembok kecil di bagian bawah footer (`admin.php`).
- Kredensial disimpan terenkripsi (Bcrypt) di `data/admin_auth.json` (tidak masuk Git), atau dapat diatur lewat variabel lingkungan `PSDA_ADMIN_USER` dan `PSDA_ADMIN_PASS_HASH`.
- Setelah instalasi di server, **segera ganti username dan kata sandi awal** melalui menu **Kontak & Hero Banner → Keamanan Akun Administrator**. Kata sandi awal bawaan hanya untuk instalasi pertama dan tidak dipublikasikan di repositori ini.
- Berkas rahasia runtime (`data/notifikasi_config.json`, `data/notifikasi_log.json`, `data/admin_auth.json`, `data/login_attempts.json`, `data/sessions/`) diabaikan Git. Jangan pernah menaruh token atau kata sandi di repositori.
