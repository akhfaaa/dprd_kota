# Aplikasi Manajemen Agenda & Rapat Komisi I - DPRD Kota Banjarmasin
PHP 7.4+ (PDO MySQL) + MySQL/MariaDB. Tanpa framework.

## Instalasi (XAMPP / Laragon / hosting)
1. Salin folder ini ke `htdocs` (mis. `htdocs/website_dprd_baru`).
2. Buka phpMyAdmin > Import > pilih `database.sql` (membuat database `web_dprdkota`, tabel, akun, dan data contoh).
3. Sesuaikan kredensial database di `config.php` (DB_HOST, DB_NAME, DB_USER, DB_PASS).
4. Pastikan folder `uploads/` bisa ditulis oleh web server.
5. Buka `http://localhost/website_dprd_baru/` lalu login.

## Akun awal
- Admin: `admin` / `admin123` (tambah, ubah, hapus)
- User: `user` / `user123` (hanya melihat data dan laporan)
**Ganti password sebelum dipakai sungguhan.** Ganti lewat menu **Ganti password**. Admin mengelola akun lewat menu **Kelola pengguna**.

## Data contoh tambahan (opsional)
Import `data_contoh.sql` satu kali untuk menambah rapat lengkap (undangan, kehadiran, notulen). Isinya fiktif, untuk demo.

## Modul
Dashboard, Agenda, Rapat, Peserta, Undangan, Kehadiran, Notulen (isi + keputusan), Dokumentasi (unggah foto), 5 Laporan (cetak/PDF): Laporan rapat, Surat undangan, Daftar hadir, Notulen, Rekap kehadiran.

## Struktur
config.php (koneksi + definisi modul) | download.php | pengguna.php, password.php | login.php, logout.php | index.php (dashboard) | crud.php (CRUD semua modul) | laporan.php, laporan_*.php | includes/report.php | includes/layout.php | assets/ | uploads/ | database.sql

## Keamanan
Prepared statement, password bcrypt, token CSRF, validasi unggah foto (JPG/PNG/WEBP maks 5 MB), eksekusi PHP di `uploads/` diblokir (Apache). Gunakan HTTPS saat online.
