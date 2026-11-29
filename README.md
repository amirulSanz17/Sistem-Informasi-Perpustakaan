# Sistem Informasi Perpustakaan Sederhana

[![Live Demo](https://img.shields.io/badge/Live_Demo-librysys.site.je-2ea44f?style=for-the-badge&logo=google-chrome&logoColor=white)](https://librysys.site.je/)

Aplikasi berbasis web untuk membantu pengelolaan kegiatan perpustakaan, mulai dari data buku dan anggota hingga transaksi peminjaman dan pengembalian.

🌐 **Akses Aplikasi (Live Demo):** [https://librysys.site.je/](https://librysys.site.je/)

## Fitur Aplikasi

- Login dan logout pengguna.
- Dashboard untuk melihat ringkasan informasi perpustakaan.
- Pengelolaan kategori buku.
- Pengelolaan data dan stok buku.
- Pengelolaan data anggota.
- Pencatatan peminjaman dan pengembalian buku, termasuk pembaruan stok.
- Hak akses berdasarkan peran:
  - **Admin** dapat mengelola kategori, buku, anggota, peminjaman, serta akun pengguna.
  - **Petugas** dapat mengelola buku, anggota, serta peminjaman dan pengembalian.

## Teknologi yang Digunakan

- PHP 8.3 atau lebih baru
- Laravel 13
- MySQL
- Composer 2.10 atau lebih baru
- HTML, CSS, dan Blade

## Persyaratan Sistem

- PHP 8.3+ beserta ekstensi PHP yang dibutuhkan Laravel, termasuk `pdo_mysql`.
- Composer 2.10+.
- MySQL Server dan klien MySQL.
- Git untuk mengambil kode proyek.
- Browser web modern.

## Instalasi dan Konfigurasi

1. Clone repositori dan masuk ke direktori proyek:

   ```bash
   git clone https://github.com/amirulSanz17/Sistem-Informasi-Perpustakaan.git
   cd Sistem-Informasi-Perpustakaan
   ```

2. Pasang dependensi PHP:

   ```bash
   composer install
   ```

3. Buat database MySQL, misalnya `library_system`, lalu buat file `.env` di direktori utama proyek. Proyek ini tidak menyertakan `.env.example`; isi konfigurasi minimal berikut dan sesuaikan dengan MySQL lokal Anda:

   ```dotenv
   APP_NAME="Sistem Informasi Perpustakaan Sederhana"
   APP_ENV=local
   APP_KEY=
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=library_system
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Buat application key dan jalankan migrasi:

   ```bash
   php artisan key:generate
   php artisan migrate
   ```

5. Seeder data awal perlu dijalankan secara terpisah. Jalankan kategori sebelum buku:

   ```bash
   php artisan db:seed --class="Database\Seeders\CategorySeeder"
   php artisan db:seed --class="Database\Seeders\BookSeeder"
   php artisan db:seed --class="Database\Seeders\MemberSeeder"
   php artisan db:seed --class="Database\Seeders\UserSeeder"
   ```

   Seeder di atas menambahkan data contoh kategori, buku, anggota, serta akun demo. `php artisan migrate --seed` saja tidak menjalankan semua seeder tersebut.

6. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000` di browser.

## Akun Demo

Akun berikut dibuat oleh `UserSeeder` untuk pengujian lokal:

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@gmail.com` | `admin123` |
| Petugas | `petugas@gmail.com` | `petugas123` |

Kredensial ini hanya untuk demo lokal. Jangan gunakan di lingkungan produksi; ganti atau hapus akun demo sebelum aplikasi dipublikasikan.

## Screenshot Aplikasi

### 1. Halaman Login
![Halaman Login](screenshots/login.png)

### 2. Dashboard
![Dashboard](screenshots/dashboard1.png)
![Dashboard](screenshots/dashboard2.png)

### 3. Pengelolaan Buku
![Halaman Buku](screenshots/books.png)

### 3. Pengelolaan Kaategori
![Halaman Caategories](screenshots/categories.png)

### 4. Pengelolaan Anggota
![Halaman Anggota](screenshots/members.png)

### 5. Pengelolaan Peminjaman
![Halaman Peminjaman](screenshots/borrowings.png)

### 5. Pengelolaan User
![Halaman Users](screenshots/users.png)

## Identitas Pemilik Projek

- **Amirul Ichsandina**
- **Annisa Annastia**
- **Arzetti Nisa Zarika**
