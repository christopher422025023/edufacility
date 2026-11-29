# EduFacility - Sistem Reservasi Fasilitas

Aplikasi web peminjaman fasilitas kampus (PHP native, OOP + MVC, MySQL, Bootstrap).
Project UAS Pemrograman Web Lanjutan I - Sistem Informasi UKRIDA.

## Cara menjalankan (XAMPP)
1. Clone repo ke `C:/xampp/htdocs/edufacility`
2. Jalankan Apache dan MySQL di XAMPP
3. Buka phpMyAdmin, import `database/edufacility.sql`
4. Salin `app/config/config.example.php` menjadi `app/config/config.php`, lalu sesuaikan kredensial database
5. Buka http://localhost/edufacility/public

Akun uji (dari seed): admin@edufacility.test / admin123, mahasiswa@edufacility.test / peminjam123

## Struktur
- `app/core` : inti MVC (Database, App/router, Controller, Auth, Validator)
- `app/models` : akses data (satu class per tabel)
- `app/controllers` : alur request
- `app/views` : tampilan
- `public` : front controller dan aset
- `database` : file SQL

## Alur kerja Git
- Branch utama: `main` (jangan commit langsung)
- Satu fitur = satu branch: `feature/nama-fitur`, lalu pull request
- Commit kecil dengan pesan jelas, contoh: `feat: tambah form pengajuan`

## Anggota dan tugas
(isi sesuai pembagian kelompok)
