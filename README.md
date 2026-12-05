# OtoGap — Platform Pencarian & Booking Bengkel Otomotif

OtoGap adalah aplikasi web berbasis **Laravel 12** dan **MySQL** untuk menemukan bengkel mobil dan motor terdekat melalui peta interaktif, membandingkan estimasi tarif serta layanan secara berdampingan, melakukan booking jadwal servis secara online, hingga mengelola riwayat servis digital.

---

## Fitur Utama

### Pelanggan & Pengunjung
- **Pencarian Geo-Spatial & Peta Interaktif**: Filter bengkel berdasarkan lokasi GPS, radius (km), area peta (bounds), kota, kategori, jenis kendaraan (`mobil` / `motor` / `semua`), rentang harga, rating minimal, dan status buka saat ini. Didukung **Leaflet.js**, **MarkerCluster**, dan rute jalan via **OSRM**.
- **Perbandingan Bengkel (`/bengkel/bandingkan`)**: Floating tray pemilihan hingga 3 bengkel untuk perbandingan rating, estimasi tarif, lokasi, jam operasional, cakupan kendaraan, dan kategori layanan.
- **Booking & Slot Dinamis**: Validasi ketersediaan slot per jam (`GET /booking/slots`), pencegahan *double-booking* (maksimal 2 antrean per slot), kalkulasi subtotal, serta validasi promo real-time (`HEMAT20`, `SERVIS10`, `OTOGAP50`, atau promo dinamis dari Admin).
- **Reschedule, Pembatalan & Invoice**: Ubah jadwal atau batalkan booking berstatus *Menunggu*, pantau progres 4 tahap, serta cetak/unduh **Invoice**.
- **Buku Servis Digital**: Otomatis mencatat riwayat servis dan estimasi servis berikutnya saat bengkel menyelesaikan booking.
- **Notifikasi In-App**: Lonceng notifikasi di navbar serta halaman Pusat Notifikasi (`/notifications`).

### Mitra Bengkel
- **Registrasi Mitra & Profil Bengkel**: Pendaftaran langsung sebagai mitra bengkel di `/register`, pengaturan profil, upload foto & galeri, jam operasional per hari, serta *pin picker* koordinat peta.
- **Manajemen Layanan & Booking**: Tambah, edit, dan hapus layanan tarif; konfirmasi status booking, tandai pembayaran Lunas, dan **Export CSV** laporan booking.
- **Balasan Ulasan**: Balas ulasan pelanggan yang telah menyelesaikan booking langsung dari dashboard bengkel.
- **Statistik Pendapatan Lunas**: Ringkasan total transaksi berstatus `paid` beserta metrik antrean servis.

### Admin Platform
- **Analytics & Monitoring**: Ringkasan kunjungan situs, distribusi pengguna, bengkel, booking, dan **Total Pendapatan Lunas**.
- **Kelola Pengguna, Bengkel, Kategori & Kota**: Verifikasi mitra bengkel, kelola peran user, kategori layanan, dan daftar kota.
- **Manajemen Kode Promo (`/admin/promos`)**: CRUD promo berbasis database (`percent` / `fixed`, batas maksimum potongan, minimal transaksi, kuota penggunaan, dan pembatasan booking pertama).
- **Laporan CSV (`/admin/bookings/export`)**: Ekspor seluruh data booking beserta potongan promo dengan encoding UTF-8 BOM.

---

## Tech Stack

- **Backend**: PHP 8.3+, Laravel 12, MySQL
- **Frontend**: Blade Templates, Vanilla JS, Custom CSS Design System (*Warm Slate + Charcoal + Signal Burnt Orange*), Lucide Icons, Leaflet + MarkerCluster
- **Quality & CI**: PHPUnit Unit Tests, GitHub Actions CI (`.github/workflows/ci.yml`), PWA Web App Manifest (`public/manifest.json`)

---

## Panduan Instalasi Lokal

```bash
cd laravel-app
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database MySQL pada `.env` (contoh database `otogap`), lalu jalankan migrasi, seeder, dan *storage link*:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Akses aplikasi melalui `http://127.0.0.1:8000`.

---

## Akun Demo (Hasil Seeder)

| Peran | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@otogap.com` | `password` |
| **Mitra Bengkel** | `bengkel0@otogap.com` .. `bengkel9@otogap.com` | `password` |
| **Pelanggan** | `customer0@otogap.com` .. `customer19@otogap.com` | `password` |

---

## Pengujian & Referensi Lainnya

- **Dokumentasi REST API**: Lihat [API.md](API.md) untuk daftar lengkap endpoint `/api/*`, parameter filter, dan contoh payload Sanctum.
- **Unit Test Suite**:

```bash
cd laravel-app
php artisan test --testsuite=Unit
```
