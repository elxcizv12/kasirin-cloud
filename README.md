# Kasirin

**Kasirin** adalah aplikasi web kasir sederhana berbasis Laravel yang digunakan untuk mencatat kategori, item/barang, transaksi, dan riwayat transaksi. Aplikasi ini dikembangkan sebagai project tugas besar mata kuliah **Komputasi Awan dan Virtualisasi**, dengan target deployment pada **Azure Virtual Machine**.

Aplikasi ini memiliki fitur dasar kasir seperti pengelolaan barang, pencatatan transaksi, metode pembayaran, serta riwayat transaksi. Pada versi deployment, aplikasi dijalankan pada server cloud menggunakan konfigurasi mandiri berbasis VPS/VM.

## Teknologi yang Digunakan

* PHP 8.0+
* Laravel 9
* MySQL / MariaDB
* Bootstrap 5 CDN
* CSS dan JavaScript lokal pada folder `public`
* Nginx + PHP-FPM untuk deployment di Azure VM

## Fitur Utama

* Login dan register user
* Dashboard dengan ringkasan data
* Manajemen kategori
* Manajemen item/barang
* Transaksi menggunakan keranjang
* Checkout dengan metode pembayaran CASH dan QRIS
* Riwayat transaksi
* Detail transaksi dalam bentuk nota sederhana
* Validasi input dan notifikasi error/success

## Prasyarat Local Development

Sebelum menjalankan project secara lokal, pastikan sudah menginstall:

* PHP minimal versi 8.0.2
* Composer
* MySQL / MariaDB
* XAMPP, Laragon, atau environment lokal sejenis
* Git

## Cara Install dan Menjalankan Project di Local

### 1. Clone repository

```bash
git clone https://github.com/USERNAME_GITHUB/kasirin-laravel.git
cd kasirin-laravel
```

> Ganti `USERNAME_GITHUB/kasirin-laravel` sesuai dengan repository GitHub yang digunakan.

### 2. Install dependency Laravel

```bash
composer install
```

### 3. Buat file environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows PowerShell:

```bash
copy .env.example .env
```

Untuk Linux/macOS:

```bash
cp .env.example .env
```

Kemudian sesuaikan konfigurasi database pada file `.env`.

Contoh konfigurasi local menggunakan Laragon/XAMPP:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=komputasisem6
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Jika database lokal menggunakan password, isi bagian `DB_PASSWORD` sesuai password MySQL lokal.

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Buat database lokal

Buat database baru di MySQL/MariaDB dengan nama:

```sql
CREATE DATABASE komputasisem6;
```

Atau buat melalui HeidiSQL/phpMyAdmin dengan nama:

```text
komputasisem6
```

### 6. Jalankan migrasi database

```bash
php artisan migrate
```

Jika ingin melakukan reset database sekaligus menjalankan seeder:

```bash
php artisan migrate:fresh --seed
```

### 7. Jalankan server Laravel

```bash
php artisan serve
```

Akses aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

> Catatan: Aplikasi ini tidak memerlukan `npm run dev` atau Vite untuk menjalankan tampilan. Styling menggunakan Bootstrap 5 via CDN serta file CSS/JS lokal di folder `public`.

## Konfigurasi untuk Deployment Azure VM

Pada deployment cloud, aplikasi dijalankan pada **Azure Virtual Machine** menggunakan:

* Ubuntu Server
* Nginx
* PHP-FPM
* MySQL Server
* Composer
* Git

Contoh konfigurasi `.env` untuk server Azure VM:

```env
APP_NAME=Kasirin
APP_ENV=production
APP_DEBUG=false
APP_URL=http://PUBLIC_IP_AZURE

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=komputasisem6
DB_USERNAME=kasirin_user
DB_PASSWORD=your_database_password
```

> Ganti `PUBLIC_IP_AZURE` dengan IP publik Azure VM dan ganti `your_database_password` dengan password database yang dibuat di server.

Pada deployment Azure VM, aplikasi tidak dijalankan menggunakan `php artisan serve`, tetapi menggunakan **Nginx** dan **PHP-FPM** agar lebih sesuai untuk lingkungan server.

## Perintah Penting

| Perintah                           | Keterangan                                         |
| ---------------------------------- | -------------------------------------------------- |
| `php artisan serve`                | Menjalankan server Laravel untuk local development |
| `php artisan migrate`              | Menjalankan migrasi database                       |
| `php artisan migrate:fresh --seed` | Reset database dan menjalankan seeder              |
| `php artisan optimize:clear`       | Membersihkan cache konfigurasi Laravel             |
| `php artisan key:generate`         | Membuat application key Laravel                    |
| `composer install`                 | Menginstall dependency Laravel                     |
| `composer dump-autoload`           | Memperbarui autoload Composer                      |

## Catatan Keamanan

File `.env` tidak boleh diunggah ke GitHub karena berisi konfigurasi sensitif seperti `APP_KEY`, username database, password database, dan konfigurasi environment lainnya.

Pastikan file berikut tidak ikut masuk ke repository:

```text
.env
vendor
node_modules
storage/logs
```

Pada deployment cloud, disarankan menggunakan user database khusus seperti `kasirin_user`, bukan user `root`, untuk meningkatkan keamanan database.

## Troubleshooting

### Error: `No application encryption key has been specified`

Jalankan perintah berikut:

```bash
php artisan key:generate
```

### Error: `SQLSTATE[HY000] [1049] Unknown database`

Pastikan database sudah dibuat dan nama database di file `.env` sudah benar. Setelah itu jalankan:

```bash
php artisan migrate
```

### Error: `Access denied for user`

Pastikan konfigurasi database pada file `.env` sudah sesuai dengan username dan password MySQL/MariaDB yang digunakan.

Setelah mengubah file `.env`, jalankan:

```bash
php artisan optimize:clear
```

### Error: `Class ... not found`

Jalankan:

```bash
composer dump-autoload
```

### Error setelah mengubah konfigurasi `.env`

Jalankan:

```bash
php artisan optimize:clear
```

## Keterangan Project

Project ini dibuat untuk memenuhi tugas besar mata kuliah **Komputasi Awan dan Virtualisasi**. Fokus utama project adalah melakukan deployment aplikasi web sederhana pada layanan cloud berbasis **Virtual Machine**, sehingga mahasiswa memahami proses konfigurasi server, deployment aplikasi, koneksi database, dan pengelolaan aplikasi pada lingkungan cloud.
