# Sistem Kepegawaian Teknik

Sistem Kepegawaian Teknik adalah aplikasi manajemen kepegawaian berbasis web yang dibangun menggunakan Laravel untuk mendukung proses administrasi pegawai teknik, khususnya di lingkungan pendidikan atau organisasi yang membutuhkan pengelolaan surat tugas, kepangkatan, dan jabatan fungsional.

## Deskripsi Proyek

Aplikasi ini menyediakan antar muka terpusat bagi:
- Dosen untuk membuat dan mengajukan surat tugas, pengajuan kepangkatan, dan pengajuan jabatan fungsional.
- Operator untuk mengelola biodata pegawai, memverifikasi dokumen, dan memproses pengajuan.
- Admin untuk mengelola data pengguna dan melihat log aktivitas.
- Pimpinan untuk menyetujui atau menolak pengajuan berdasarkan jenisnya.

Sistem mendukung autentikasi pengguna, manajemen peran (Admin, Operator, Dosen, Pimpinan), dan proteksi akses menggunakan middleware khusus.

## Fitur Utama

- Autentikasi dan manajemen sesi login.
- Role-based access control (Admin, Operator, Dosen, Pimpinan).
- Pengajuan Surat Tugas dengan status dan proses validasi.
- Pengajuan Kepangkatan dan Jabatan Fungsional.
- Verifikasi berkas oleh Operator.
- Persetujuan pengajuan oleh Pimpinan.
- Manajemen pengguna dan log aktivitas untuk audit.
- Profil pegawai dan direktori pegawai.

## Teknologi yang Digunakan

- PHP 8.2
- Laravel 12
- Composer
- Blade template engine
- Vite + npm
- MySQL / MariaDB / SQLite (database relasional)
- PHPUnit untuk pengujian

## Struktur Proyek

- `app/Http/Controllers/` — kontroler aplikasi.
- `app/Models/` — model Eloquent untuk entitas bisnis.
- `database/migrations/` — migrasi skema database.
- `resources/views/` — tampilan Blade.
- `routes/web.php` — rute web dan middleware.
- `public/` — aset publik.

## Instalasi

1. Salin proyek ke lingkungan kerja lokal.
2. Pastikan PHP, Composer, dan Node.js/NPM sudah terpasang.
3. Jalankan:
   ```bash
   composer install
   npm install
   ```
4. Salin file environment:
   ```bash
   copy .env.example .env
   ```
5. Buat kunci aplikasi:
   ```bash
   php artisan key:generate
   ```
6. Sesuaikan konfigurasi database di `.env`.
7. Jalankan migrasi:
   ```bash
   php artisan migrate
   ```
8. Jalankan Vite:
   ```bash
   npm run dev
   ```
9. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

## Konfigurasi

Pada file `.env`, atur nilai berikut sesuai lingkungan:

- `APP_NAME`
- `APP_URL`
- `DB_CONNECTION`
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

Jika ingin menggunakan SQLite, buat file `database/database.sqlite` dan set `DB_CONNECTION=sqlite`.

## Penggunaan

- Buka `http://127.0.0.1:8000` setelah menjalankan server.
- Login melalui halaman `/login`.
- Gunakan menu dashboard untuk mengakses fitur sesuai peran.

## Kontribusi

1. Fork repositori ini.
2. Buat branch fitur: `git checkout -b fitur-baru`.
3. Commit perubahan: `git commit -m "Tambah fitur ..."`.
4. Push ke branch pada fork Anda.
5. Ajukan Pull Request.

## Lisensi

Proyek ini menggunakan lisensi MIT.

---

Jika Anda ingin menambahkan dokumentasi lebih lanjut, seperti panduan untuk developer, diagram alur atau contoh data, README ini bisa dikembangkan lagi.
