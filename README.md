# Aplikasi Kasir Laravel UI

Aplikasi kasir sederhana berbasis Laravel untuk mengelola kategori, item/barang, keranjang, transaksi, dan riwayat transaksi.

## Teknologi yang Digunakan

- PHP
- Laravel 9
- Laravel UI
- MySQL / MariaDB
- Bootstrap 5
- Vite
- Composer
- Node.js & npm

## Prasyarat

Sebelum menjalankan project ini di komputer lokal, pastikan sudah meng-install:

- Git
- PHP minimal versi 8.0.2
- Composer
- Node.js dan npm
- MySQL atau MariaDB
- XAMPP / Laragon / Laravel Herd / environment lokal sejenis

## Cara Install dan Menjalankan Project

### 1. Clone repository

```bash
git clone https://github.com/Ogik29/apl-kasir-laravel-ui.git
```

Masuk ke folder project:

```bash
cd apl-kasir-laravel-ui
```

### 2. Install dependency Laravel

```bash
composer install
```

### 3. Install dependency frontend

```bash
npm install
```

### 4. Buat file environment

Copy file `.env.example` menjadi `.env`.

Untuk Linux / macOS:

```bash
cp .env.example .env
```

Untuk Windows Command Prompt:

```bash
copy .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Buat database lokal

Buat database baru di MySQL / MariaDB, misalnya:

```sql
CREATE DATABASE apl_kasir_laravel_ui;
```

Atau buat database melalui phpMyAdmin dengan nama:

```text
apl_kasir_laravel_ui
```

### 7. Atur konfigurasi database di file `.env`

Buka file `.env`, lalu sesuaikan bagian berikut:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apl_kasir_laravel_ui
DB_USERNAME=root
DB_PASSWORD=
```

Catatan:

- Jika menggunakan XAMPP default, biasanya `DB_USERNAME=root` dan `DB_PASSWORD=` dikosongkan.
- Jika menggunakan Laragon, biasanya juga sama.
- Jika MySQL kamu memakai password, isi `DB_PASSWORD` sesuai password lokal kamu.

### 8. Jalankan migrasi database

```bash
php artisan migrate
```

Jika ingin menjalankan seeder juga, gunakan:

```bash
php artisan db:seed
```

Atau langsung migrasi ulang beserta seeder:

```bash
php artisan migrate:fresh --seed
```

### 9. Jalankan server Laravel

```bash
php artisan serve
```

Project akan berjalan di:

```text
http://127.0.0.1:8000
```

### 10. Jalankan Vite untuk asset frontend

Buka terminal baru, lalu jalankan:

```bash
npm run dev
```

Biarkan terminal ini tetap berjalan selama proses development.

### 11. Buka aplikasi di browser

Buka URL berikut:

```text
http://127.0.0.1:8000
```

Jika aplikasi meminta login dan belum ada akun, daftar akun terlebih dahulu melalui halaman register.

## Perintah Penting

Menjalankan server Laravel:

```bash
php artisan serve
```

Menjalankan Vite development:

```bash
npm run dev
```

Build asset untuk production:

```bash
npm run build
```

Menjalankan migrasi:

```bash
php artisan migrate
```

Reset database dan jalankan ulang migrasi:

```bash
php artisan migrate:fresh
```

Reset database beserta seeder:

```bash
php artisan migrate:fresh --seed
```

Membersihkan cache Laravel:

```bash
php artisan optimize:clear
```

## Struktur Fitur Utama

Project ini memiliki beberapa fitur utama:

- Login dan register user
- Manajemen kategori
- Manajemen item/barang
- Manajemen keranjang
- Checkout transaksi
- Detail transaksi
- Riwayat transaksi
- Rekap transaksi berdasarkan metode pembayaran

## Troubleshooting

### Error: `No application encryption key has been specified`

Jalankan:

```bash
php artisan key:generate
```

### Error: `SQLSTATE[HY000] [1049] Unknown database`

Pastikan database sudah dibuat dan nama database di file `.env` sudah benar.

Contoh:

```env
DB_DATABASE=apl_kasir_laravel_ui
```

Lalu jalankan kembali:

```bash
php artisan migrate
```

### Error: `Vite manifest not found`

Jalankan salah satu perintah berikut:

```bash
npm run dev
```

atau:

```bash
npm run build
```

### Error: `Class ... not found` atau dependency belum tersedia

Jalankan ulang:

```bash
composer install
```

Jika perlu, jalankan:

```bash
composer dump-autoload
```

### Error setelah mengubah file `.env`

Bersihkan cache konfigurasi:

```bash
php artisan optimize:clear
```

## Catatan Development

Jalankan dua terminal saat development:

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Setelah itu akses aplikasi melalui:

```text
http://127.0.0.1:8000
```

## Kontributor

- Ogik29

## Lisensi

Project ini mengikuti lisensi yang tersedia pada repository.
