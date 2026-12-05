# OtoGap — Aplikasi Web Laravel 12

Direktori ini berisi source code inti **OtoGap** (Platform Pencarian, Perbandingan, dan Booking Bengkel Otomotif). Lihat juga [README utama](../README.md) untuk ringkasan lengkap fitur dan arsitektur proyek.

## Persyaratan Sistem

- PHP >= 8.2 (direkomendasikan 8.3+) dengan ekstensi `pdo_mysql`, `mbstring`, `xml`, `fileinfo`
- Composer
- MySQL / MariaDB

## Setup Cepat

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

## Akun Demo

- **Admin**: `admin@otogap.com` / `password`
- **Mitra Bengkel**: `bengkel1@otogap.com` / `password`
- **Customer**: `customer1@otogap.com` / `password`

## Pengujian & Pemeriksaan Kualitas

```bash
php artisan view:cache
php artisan view:clear
php artisan test --testsuite=Unit
```
