# AntriIn — Antrian Online untuk Semua

Aplikasi **antrian online** berbasis web (PHP native + MySQL). Tempat usaha/instansi (venue) bisa mendaftar, mengelola loket antrian, dan menampilkan nomor antrian di layar TV — lengkap dengan panel admin dan API.

## Fitur

- **Venue** — instansi/bisnis pemakai antrian (nama, slug, logo, alamat, warna tema, password admin)
- **Loket** — counter antrian per venue
- **Tampilan TV** — nomor antrian real-time di layar TV (`tv.php`)
- **Panel admin** — kelola venue & loket (`admin.php`)
- **API** — `venue.php`, `queue.php`, `admin.php` untuk integrasi (mobile/app)
- **Installer** — `install.php` + `schema.sql` (database `antrian_db`)
- **Halaman statis** — about, contact, privacy, ToS (siap AdSense)

## Tech

- PHP (native, tanpa framework)
- MySQL / MariaDB (`antrian_db`, utf8mb4)
- Berjalan di XAMPP / server PHP built-in (`router.php`)

## Struktur

```
antrian/
├── index.php        # Landing: daftar venue aktif + pencarian
├── tv.php           # Tampilan nomor antrian untuk layar TV
├── admin.php        # Panel admin venue
├── v.php            # Halaman detail venue
├── api/             # Endpoint API (venue, queue, admin)
│   ├── venue.php
│   ├── queue.php
│   └── admin.php
├── inc/             # functions.php, ads.php, cookie-banner, legal
├── assets/          # CSS/JS
├── uploads/         # Upload logo/dokumen
├── config.php       # Koneksi database & identitas pengelola
├── schema.sql       # Skema database (antrian_db)
├── install.php      # Installer
└── router.php       # Router untuk PHP built-in server
```

## Cara menjalankan (lokal)

1. Salin ke `htdocs/` (XAMPP) atau jalankan dengan PHP built-in server:
   ```bash
   php -S localhost:8080 router.php
   ```
2. Buka `install.php` untuk membuat database & tabel (atau import `schema.sql` manual)
3. Sesuaikan `config.php` dengan kredensial MySQL
4. Daftarkan venue pertama di `index.php` / `admin.php`

## Lisensi

MIT
