# Referensi REST API OtoGap

Dokumentasi resmi endpoint REST API (`/api/*`) untuk integrasi mobile, client eksternal, maupun monitoring admin. Endpoint terproteksi menggunakan autentikasi **Laravel Sanctum** (`Authorization: Bearer <token>`).

---

## Autentikasi

### `POST /api/register`
Mendaftarkan akun pelanggan baru dan langsung mengembalikan token Sanctum.

**Request Body (JSON):**
```json
{
  "name": "Budi Santoso",
  "email": "budi@example.com",
  "password": "password123"
}
```

**Response (`201 Created`):**
```json
{
  "user": {
    "id": 25,
    "name": "Budi Santoso",
    "email": "budi@example.com",
    "role": "customer"
  },
  "token": "1|..."
}
```

### `POST /api/login`
**Request Body (JSON):** `{ "email": "...", "password": "..." }`  
Mengembalikan `200 OK` dengan `user` + `token`, `401` jika kredensial salah, atau `403` jika akun dinonaktifkan.

### `POST /api/logout` *(Auth Required)*
Menghapus access token aktif saat ini.

### `GET /api/user` *(Auth Required)*
Mengembalikan profil pengguna terautentikasi (`id`, `name`, `email`, `role`, `phone`).

---

## Bengkel & Katalog Publik

### `GET /api/workshops`
Menampilkan daftar bengkel aktif dengan dukungan filter dan kalkulasi jarak geo-spatial.

**Query Parameters:**
| Parameter | Keterangan |
| :--- | :--- |
| `category` / `kategori` | Filter nama kategori layanan |
| `city` / `lokasi` | Filter nama kota |
| `service` / `layanan` | Filter nama layanan |
| `vehicle_type` | `mobil` atau `motor` |
| `rating_min` | Rating minimal (contoh `4.0`) |
| `min_price`, `max_price` | Rentang tarif layanan |
| `lat`, `lng`, `radius` | Koordinat pengguna & radius (km) via Haversine SQL |
| `sort` | `rating`, `price` (`harga`), atau `nearest` |

**Contoh:**
```bash
curl "http://127.0.0.1:8000/api/workshops?city=Malang&vehicle_type=mobil&sort=rating"
```

### `GET /api/workshops/{slug}`
Mengembalikan detail lengkap bengkel beserta daftar `services`, `reviews`, `gallery_urls`, dan status `is_open_now`.

### `GET /api/categories`
Mengembalikan daftar kategori layanan (`id`, `name`, `description`, `icon`, `services_count`).

### `GET /api/stats`
Mengembalikan ringkasan statistik publik platform (`total_workshops`, `total_customers`, `completed_bookings`, `avg_rating`, `total_cities`).

---

## Booking *(Auth Required)*

### `GET /api/bookings`
Mengembalikan daftar booking milik pengguna yang sedang login, lengkap dengan relasi `workshop`, `vehicle`, `bookingDetails.service`, dan `transaction.paymentMethod`.

### `POST /api/bookings`
Membuat pesanan servis baru dengan validasi kapasitas slot (`< 2` antrean per slot jam) dan evaluasi kode promo.

**Request Body (JSON):**
```json
{
  "workshop_id": 1,
  "vehicle_id": 2,
  "booking_date": "2026-12-10",
  "booking_time": "10:00",
  "services": [1, 3],
  "payment_method_id": 1,
  "promo_code": "HEMAT20",
  "notes": "Cek rem depan"
}
```

**Response:** `201 Created` dengan detail booking dan transaksi, atau `422 Unprocessable Entity` jika slot penuh / layanan tidak valid.

---

## Analytics Admin *(Auth + `role:admin`)*

| Method & Path | Keterangan |
| :--- | :--- |
| `GET /api/activities?days=7` | Statistik kunjungan harian & `unique_visitors` dari tabel `activities` |
| `GET /api/analytics/overview?days=7` | Grafik kunjungan, `top_pages`, distribusi `user_types`, dan ringkasan `stats` |
| `GET /api/analytics/recent-activity?limit=10` | Daftar `WebsiteVisit` terbaru |

## Autentikasi Token (Laravel Sanctum)

- `POST /api/register` dan `POST /api/login` mengembalikan `token`.
- Kirim header `Authorization: Bearer <token>` pada rute terproteksi (`/api/user`, `/api/bookings`, dst.).
- `POST /api/logout` mencabut token yang sedang dipakai.
- Token kedaluwarsa otomatis sesuai `SANCTUM_TOKEN_EXPIRATION` (menit, default 10080 = 7 hari).
- `/api/bookings` hanya untuk peran `customer`; `/api/analytics/*` dan `/api/activities` hanya untuk `admin`.

