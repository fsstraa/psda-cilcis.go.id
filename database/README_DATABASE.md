# Panduan Integrasi Database (TMA & WebGIS PSDA Cilcis)

Website ini sudah disiapkan agar **langsung berjalan tanpa database** (menggunakan `data/psda_data.json`), namun seluruh struktur database sudah tersedia dan siap dihubungkan kapan saja ketika database Anda sudah jadi.

## Langkah Menghubungkan Database

1. **Import Skema SQL**
   - Jalankan file [`database/schema.sql`](file:///D:/PSDA-CILCIS.go.id/database/schema.sql) ke MySQL / MariaDB Anda (lewat phpMyAdmin, MySQL CLI, atau DBeaver).
   - Skema ini membuat 4 tabel utama:
     - `tma_stations`: Master pos pantau TMA utama (Katulampa, Empang, Depok, Bekasi).
     - `tma_readings`: Riwayat pembacaan TMA real-time, debit, status siaga, cuaca, dan petugas.
     - `webgis_pos_hidrologi`: Data Pos Duga Air (PDA) & Pos Curah Hujan (PCH) dari WebGIS Dinas SDA Jawa Barat.
     - `users`: Tabel pengguna untuk login WebGIS / Admin CMS.

2. **Aktifkan Konfigurasi Database**
   - Buka [`includes/db_config.php`](file:///D:/PSDA-CILCIS.go.id/includes/db_config.php).
   - Ubah `DB_ENABLED` menjadi `true` (atau set environment variable `PSDA_DB_ENABLED=true`), lalu isi `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.

3. **Sinkronisasi Otomatis**
   - Setelah aktif, setiap kali halaman TMA dimuat atau tombol **Segarkan Data** ditekan, `api/tma_resmi.php` otomatis menyimpan pembacaan TMA terbaru dan daftar pos PDA/PCH WebGIS ke database MySQL melalui [`includes/db.php`](file:///D:/PSDA-CILCIS.go.id/includes/db.php).
