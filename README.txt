README.txt

Nama Sistem : e-CRM Uptown Cafe and Space (Worksheet 6 – CRM UMBY 2026/2027)

Kelompok    : AAAA Clan, kelas 12D1 (241210020, 241210014, 241210059, 241210037)

Kebutuhan   : Laravel, PHP 8.2, Composer, MySQL/MariaDB, XAMPP, dan browser modern

Struktur    : Laravel terstruktur: app/, bootstrap/, config/, database/, public/, resources/, routes/, storage/, dan tests/

Instalasi   : 1) Salin atau ekstrak folder proyek ke direktori C:\xampp\htdocs\uptown-cafe (atau folder kerja Laravel) 2) Buka terminal pada folder proyek 3) Jalankan composer install 4) Salin file .env.example menjadi .env 5) Buat database uptown_cafe melalui phpMyAdmin 6) Sesuaikan konfigurasi database pada file .env (host 127.0.0.1, user root, password kosong) 7) Jalankan php artisan key:generate 8) Jalankan php artisan migrate 9) Jika tersedia seeder, jalankan php artisan db:seed 10) Jalankan php artisan optimize:clear 11) Jalankan php artisan serve 12) Buka http://127.0.0.1:8000 di browser

Uji cepat   : Pastikan MySQL pada XAMPP berjalan, kemudian jalankan php artisan serve pada folder proyek dan buka http://127.0.0.1:8000

Akun demo   : Admin: admin@uptown.test / password · Pelanggan: akmlaflah@gmail.com / hihu1234 (pastikan akun pelanggan tersedia di database)

Fitur       : Katalog menu, pemesanan, paket acara, reservasi ruang Merapi, registrasi/login, profil pelanggan, poin member, riwayat transaksi, review/testimoni, rekomendasi menu berdasarkan riwayat pembelian, pengaduan pelanggan dengan sistem tiket, panel admin, dan dashboard owner.

Repository  : https://github.com/akmalaflah40/uptown-cafe