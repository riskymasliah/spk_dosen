Sistem Penunjang Keputusan Pemilihan Dosen Terbaik Menggunakan Metode WP (Weighted Product).

🚀 Fitur Utama

    Dashboard Statistik: Ringkasan data dosen, kriteria, dan penilaian secara real-time.

    Manajemen Master Data: CRUD Kriteria, Sub-Kriteria, dan Dosen (terintegrasi dengan Data LPPM).

    Sistem Penilaian: Modul kuesioner untuk Mahasiswa, Dosen, dan Pimpinan.

    Algoritma WP (Service-Oriented): Perhitungan otomatis menggunakan Service Class yang terisolasi.

    Keamanan Berlapis: Otentikasi standar Laravel dan Role-Based Access Control (RBAC) menggunakan Middleware.

🛠️ Prasyarat (Prerequisites)

Sebelum memulai, pastikan lingkungan pengembangan Anda sudah terpasang:

    PHP >= 8.3

    Composer

    MySQL >= 8.0

    Web Server (Apache/Nginx)

Panduan Instalasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek di komputer Anda:

1. Persiapan Folder Proyek

Ekstrak file proyek atau jika menggunakan Git:
Bash

git clone [url-repositori-anda]
cd [nama-folder-proyek]

2. Instalasi Dependensi

Jalankan Composer untuk mengunduh semua library yang dibutuhkan:
Bash

composer install

3. Konfigurasi Environment

Salin file .env.example menjadi .env dan buat App Key:
Bash

cp .env.example .env
php artisan key:generate

4. Konfigurasi Database

Buka file .env dan sesuaikan kredensial database Anda:
Code snippet

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_spk_dosen
DB_USERNAME=root
DB_PASSWORD=

5. Migrasi & Sinkronisasi Data

Jalankan migrasi untuk membuat struktur tabel dan memindahkan data dari SQL lama (jika script ETL sudah disiapkan di migration):
Bash

php artisan migrate

Daftar Command Artisan Penting

Sebelum menjalankan proyek, pastikan Anda menjalankan perintah khusus berikut (terutama jika Anda baru saja melakukan migrasi data):
Command Fungsi
php artisan key:generate Menghasilkan kunci enkripsi aplikasi.
php artisan migrate Membuat struktur tabel di database.
php artisan app:hash-legacy-passwords Wajib dijalankan sekali untuk mengubah password plain-text (lama) menjadi hash bcrypt standar Laravel.
php artisan serve Menjalankan server lokal (akses di http://127.0.0.1:8000).
php artisan route:list Mengecek daftar rute dan middleware yang terpasang.

🔐 Akun Akses (Default Roles)

Secara default, sistem memiliki 4 level akses:

    Admin: Mengelola seluruh data master dan user.

    Pimpinan: Melihat hasil perhitungan dan mengunduh laporan.

    Dosen & Mahasiswa: Melakukan penilaian kuesioner.
