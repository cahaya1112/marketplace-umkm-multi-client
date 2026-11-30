
# Marketplace UMKM Multi-Client

Sistem marketplace produk UMKM multi-client berbasis web menggunakan Laravel 13.

## Requirements

Pastikan perangkat sudah memiliki:

- PHP 8.4+
- Composer 2.x
- Node.js dan npm
- MariaDB/MySQL
- Redis
- Git

## Tech Stack

- Laravel 13
- Livewire 4
- Laravel Fortify
- Livewire Flux
- MariaDB/MySQL
- Redis
- Laravel Reverb
- Vite
- PHPUnit

## Setup

### 1. Clone Repository

```bash
git clone https://github.com/cahaya1112/marketplace-umkm-multi-client.git
cd marketplace-umkm-multi-client
```

### 2. Menjalankan Backend

Pastikan database MariaDB/MySQL sudah aktif dan konfigurasi
database pada file `.env` sudah sesuai.

Jalankan server Laravel:

```bash
php artisan serve
```

Server secara default dapat diakses melalui:

http://127.0.0.1:8000

---

## Backend API — Integrasi Web dan Mobile

### 1. Deskripsi

Backend menggunakan Laravel sebagai pusat pengelolaan data
dan penyedia REST API untuk mendukung integrasi aplikasi
Marketplace UMKM berbasis Web dan Mobile Flutter.

API menyediakan layanan autentikasi pengguna, katalog produk,
kategori, informasi UMKM, riwayat pesanan, dan status pesanan.

### 2. Base URL API

```text
http://127.0.0.1:8000/api
```

### 3. Daftar Endpoint API

#### A. Autentikasi

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | /auth/register | Registrasi pengguna |
| POST | /auth/login | Login pengguna |
| GET | /auth/me | Mendapatkan informasi pengguna login |
| POST | /auth/logout | Logout dan mencabut token |

#### B. Katalog

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /catalog/produk | Mengambil daftar produk |
| GET | /catalog/produk/{id} | Mengambil detail produk |
| GET | /catalog/kategori | Mengambil daftar kategori |
| GET | /catalog/umkm/{id} | Mengambil informasi UMKM |

#### C. Pesanan

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /orders | Mengambil riwayat pesanan pembeli |
| GET | /orders/{id}/status | Mengambil status pesanan |

### 4. Autentikasi API

Autentikasi API menggunakan Laravel Sanctum dengan
mekanisme Bearer Token.

Untuk mengakses endpoint yang membutuhkan autentikasi,
sertakan header berikut:

```text
Authorization: Bearer {token}
```

Token diperoleh melalui endpoint login.

Endpoint katalog dapat diakses tanpa autentikasi,
sedangkan endpoint pesanan membutuhkan token pembeli.

### 5. Format Response

Response API menggunakan format JSON.

Contoh format response:

```json
{
  "success": true,
  "data": []
}
```

### 6. Pengujian API

Pengujian REST API dilakukan menggunakan Postman.

Hasil pengujian yang telah dilakukan:

| No. | Method | Endpoint | Hasil |
|---|---|---|---|
| 1 | POST | /auth/login | Berhasil (200 OK) |
| 2 | GET | /catalog/produk | Berhasil (200 OK) |
| 3 | GET | /catalog/kategori | Berhasil (200 OK) |
| 4 | GET | /orders | Berhasil (200 OK) |
| 5 | GET | /orders/11/status | Berhasil (200 OK) |

Hasil pengujian menunjukkan bahwa backend berhasil
memproses autentikasi pengguna, mengambil data katalog,
menampilkan riwayat pesanan, dan memperoleh status pesanan
melalui REST API.

### 7. Integrasi Web dan Mobile

Backend Laravel berperan sebagai pusat pengelolaan data
yang digunakan oleh aplikasi Web dan Mobile.

Aplikasi Mobile Flutter mengakses data marketplace
melalui REST API Laravel.

Aplikasi Web dan Mobile menggunakan sumber data
dan database marketplace yang sama.

Integrasi dilakukan agar kedua aplikasi dapat mengakses
data marketplace secara konsisten melalui backend.

Pengujian integrasi lintas aplikasi dilakukan bersama
anggota yang bertanggung jawab pada integrasi Web
dan Mobile.
