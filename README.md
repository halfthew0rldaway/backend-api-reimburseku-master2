# Reimburseku

Deskripsi singkat mengenai proyek Laravel ini. Jelaskan fitur utama dan tujuan dari aplikasi ini.

## Prasyarat

Sebelum memulai instalasi, pastikan sistem Anda memiliki hal-hal berikut:

* **PHP** (Versi >= 8.1 disarankan, sesuaikan dengan versi Laravel Anda)
* **Composer**
* **MySQL** (Atau MariaDB)
* **Git**

## Langkah-langkah Instalasi

Ikuti langkah-langkah di bawah ini untuk mengatur proyek di lingkungan lokal Anda.

### 1. Clone Repositori

Pertama, clone repositori ini ke mesin lokal Anda:

```bash
git clone (https://github.com/jabarreza232/backend-api-reimburseku.git)
cd backend-api-reimburseku
```

2. Install Dependensi Composer
Jalankan perintah berikut untuk menginstal semua library PHP yang dibutuhkan oleh Laravel:
```bash
composer install
```
3. Konfigurasi Environment (.env)
Salin file .env.example dan ubah namanya menjadi .env:

```bash
cp .env.example .env
```
4. Generate Application Key
Buat kunci aplikasi (APP_KEY) yang unik untuk proyek ini:

```bash
php artisan key:generate
```
Konfigurasi Database (MySQL)
Buka aplikasi manajemen database Anda (seperti phpMyAdmin, DBeaver, atau MySQL CLI) dan buat database baru (misalnya: laravel_app).

Buka file .env di teks editor Anda.

Cari bagian konfigurasi database dan sesuaikan dengan kredensial MySQL lokal Anda:
```bash
Code snippet
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=reimbursekudb
DB_USERNAME=root
DB_PASSWORD=password_database_anda
(Catatan: Jika MySQL Anda tidak menggunakan password, biarkan DB_PASSWORD kosong).
```
Migrasi dan Seeder
Setelah database terhubung, Anda perlu membuat struktur tabel dan mengisi data awal (jika ada).

Menjalankan Migrasi
Untuk menjalankan semua file migrasi dan membuat tabel di database Anda, gunakan perintah:

```bash
php artisan migrate
```
Menjalankan Seeder (Opsional)
Jika Anda ingin mengisi database dengan data dummy/awal yang sudah disiapkan di Seeder, jalankan:

```bash
php artisan db:seed
```
Tips: Anda bisa menjalankan migrasi sekaligus mengisi seeder dengan satu baris perintah berikut:

```bash
php artisan migrate --seed
```
Menjalankan Aplikasi
Setelah semua proses di atas selesai, jalankan server pengembangan lokal Laravel:

```bash
php artisan serve
```
Aplikasi Anda sekarang dapat diakses melalui browser pada alamat:
http://127.0.0.1:8000

