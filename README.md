# Kasirin

Kasirin adalah aplikasi web kasir sederhana berbasis Laravel yang digunakan untuk mencatat kategori, item/barang, transaksi, dan riwayat transaksi. Aplikasi ini disiapkan untuk deployment pada Azure Virtual Machine sebagai tugas Komputasi Awan dan Virtualisasi.

## Teknologi yang Digunakan

- PHP 8.0+
- Laravel 9
- MySQL / MariaDB
- Bootstrap 5 (CDN)
- Laravel Sanctum

## Prasyarat

- PHP minimal versi 8.0.2
- Composer
- MySQL atau MariaDB
- XAMPP / Laragon / environment lokal sejenis

## Cara Install dan Menjalankan Project

### 1. Clone repository

```bash
git clone https://github.com/Ogik29/apl-kasir-laravel-ui.git
cd apl-kasir-laravel-ui
```

### 2. Install dependency Laravel

```bash
composer install
```

### 3. Buat file environment

Copy file `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=komputasisem6
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Jalankan migrasi database

```bash
php artisan migrate
```

Atau migrasi ulang beserta seeder (jika ada):

```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan server Laravel

```bash
php artisan serve
```

Akses di: http://127.0.0.1:8000

> **Catatan:** Aplikasi ini tidak memerlukan `npm run dev` atau Vite. Styling menggunakan Bootstrap 5 via CDN dan file CSS/JS lokal di folder `public/`.

## Fitur Utama

- Login dan register user
- Dashboard dengan ringkasan data
- Manajemen kategori
- Manajemen item/barang
- Transaksi dengan keranjang
- Checkout dengan metode QRIS / CASH
- Riwayat transaksi
- Nota detail transaksi

## Perintah Penting

| Perintah | Keterangan |
|----------|------------|
| `php artisan serve` | Menjalankan server Laravel |
| `php artisan migrate` | Menjalankan migrasi database |
| `php artisan migrate:fresh --seed` | Reset database + seeder |
| `php artisan optimize:clear` | Membersihkan cache |

## Troubleshooting

### Error: `No application encryption key has been specified`

```bash
php artisan key:generate
```

### Error: `SQLSTATE[HY000] [1049] Unknown database`

Pastikan database sudah dibuat dan nama database di file `.env` sudah benar. Lalu jalankan:

```bash
php artisan migrate
```

### Error: `Class ... not found`

```bash
composer dump-autoload
```

### Error setelah mengubah file `.env`

```bash
php artisan optimize:clear
```
