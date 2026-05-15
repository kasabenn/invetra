# 📦 Invetra - Logistics & Inventory Command Center

[![Laravel Version](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![License](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![Status](https://img.shields.io/badge/Status-Dosen--Ready-success.svg)]()

**Invetra** adalah sistem manajemen inventaris barang modern yang dirancang untuk efisiensi logistik tinggi. Dibangun menggunakan **Laravel 11**, aplikasi ini menggabungkan arsitektur backend yang kokoh dengan antarmuka pengguna yang premium dan interaktif.

---

## ✨ Unique Selling Points
- **Gothic Modern Intro**: Pengalaman login sinematik dengan animasi teks gothic yang modern.
- **Dynamic Dashboards**: Dashboard berbeda untuk Admin dan Staff dengan statistik real-time.
- **Automated Inventory Tracking**: Stok barang terupdate otomatis setiap kali ada transaksi masuk atau keluar.
- **Professional UI/UX**: Desain bersih, responsif, dan menggunakan standar industri terkini.

---

## 🛠️ Tech Stack
- **Backend**: PHP 8.2+ & Laravel 11.x
- **Frontend**: Blade Engine, Vanilla CSS (Premium Custom Design)
- **Database**: MySQL / MariaDB
- **Authentication**: Laravel Breeze (Modified for Role-based Access)
- **Icons & Fonts**: Font Awesome 6, Google Fonts (Cinzel, Outfit, Inter)

---

## 👥 Akun Akses Default
Gunakan akun berikut untuk melakukan testing pada sistem:

| Role | Username | Password |
| :--- | :--- | :--- |
| **Admin** | `adminven` | `password` |
| **Staff** | `staffven` | `password` |

---

## 📋 Fitur Utama
### 🔐 Authentication & Authorization
- **Multi-Role Login**: Redireksi otomatis berdasarkan hak akses (Admin/Staff).
- **Custom Middleware**: Proteksi route tingkat tinggi untuk mencegah akses ilegal.

### 📊 Admin (Owner) Panel
- **Master Data Barang**: CRUD data barang lengkap dengan kategori (Elektronik, Furniture, dll).
- **Supplier Directory**: Manajemen daftar pemasok barang.
- **Global Monitoring**: Melihat total stok dan aset di seluruh gudang.

### 📦 Staff (Operator) Panel
- **Recording Barang Masuk**: Pencatatan barang datang dari supplier dengan update stok instan.
- **Recording Barang Keluar**: Pencatatan pengeluaran barang dengan validasi stok (mencegah stok minus).
- **Staff Dashboard**: Monitoring barang kritis (stok menipis).

---

## 📐 Arsitektur Sistem

### Entity Relationship Diagram (ERD)
```mermaid
erDiagram
    USERS {
        int id PK
        string username
        string role
        string password
    }
    BARANGS ||--o{ BARANG_MASUKS : "recorded_as"
    BARANGS ||--o{ BARANG_KELUARS : "recorded_as"
    BARANGS {
        int id PK
        string nama_barang
        int stok
        decimal harga
        string kategori
    }
    SUPPLIERS {
        int id PK
        string nama_supplier
        string status
    }
```

---

## 🚀 Panduan Instalasi Lokal

Ikuti langkah berikut untuk menjalankan Invetra di komputer lokal Anda:

1. **Clone Repository**
   ```bash
   git clone https://github.com/username/invetra.git
   cd invetra
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install && npm run dev
   ```

3. **Konfigurasi Environment**
   - Salin file `.env.example` menjadi `.env`.
   - Pastikan MySQL di XAMPP sudah menyala.
   - Buat database baru di phpMyAdmin dengan nama `inventaris-db`.
   - Sesuaikan konfigurasi database di file `.env`.

4. **Generate Key & Migrate**
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

5. **Jalankan Aplikasi**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di: `http://127.0.0.1:8000`

---

## 🧪 Testing
Aplikasi ini sudah dilengkapi dengan unit & feature testing untuk menjamin validitas logika bisnis:
```bash
php artisan test
```

---

## 📸 Tampilan Aplikasi
*(Visualisasi premium tersedia di halaman login dan dashboard)*

1. **Intro Page**: Animasi Gothic Modern yang sinematik.
2. **Dashboard Admin**: Chart statistik dan tabel pengiriman supplier dinamis.
3. **Data Barang**: Tabel inventaris dengan kategori otomatis.

---
**Developed with ❤️ for Academic Excellence.**
