<<<<<<< HEAD
# E-Library MTsN 2 Pontianak

Sistem Informasi Perpustakaan Digital berbasis Web menggunakan Framework Laravel.

**Kerja Praktek — Muhammad Taufiq Fauzan (D1041231023)**
Program Studi Teknik Informatika, Universitas Tanjungpura 2026

---

## Tech Stack
- PHP 8.2+
- Laravel 12
- SQLite (database lokal)
- Blade Templating

## Cara Menjalankan

### 1. Install dependencies
```bash
composer install
```

### 2. Salin file .env
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Buat file database SQLite
```bash
touch database/database.sqlite
```

### 4. Jalankan migrasi & seeder
```bash
php artisan migrate --seed
```

### 5. Jalankan server
```bash
php artisan serve
```

Akses di: **http://localhost:8000**

---

## Akun Default (setelah seeder)

| Email | Password | Role |
|-------|----------|------|
| admin@mtsn2ptk.sch.id | admin123 | Admin |

---

## Fitur Sistem (MVP)

- ✅ Autentikasi (login/logout)
- ✅ Dashboard admin dengan statistik
- ✅ Manajemen katalog buku (CRUD)
- ✅ Manajemen data anggota (siswa & guru)
- ✅ Sistem sirkulasi (peminjaman & pengembalian)
- ✅ Manajemen tamu pengunjung
- ✅ Katalog publik dengan pencarian & filter
- ✅ Laporan sederhana

---

## Struktur Direktori Penting

```
app/
├── Http/
│   ├── Controllers/       # AuthController, BukuController, dst
│   └── Middleware/        # AdminMiddleware
├── Models/                # User, Buku, Anggota, Peminjaman, dst
database/
├── migrations/            # Semua tabel
└── seeders/               # Data awal (admin, kategori, buku contoh)
resources/views/
├── layouts/admin.blade.php  # Layout utama admin
├── dashboard.blade.php
├── login.blade.php
├── katalog.blade.php
├── buku/                  # index, create, edit
├── anggota/               # index, create, edit
├── peminjaman/            # index, create
├── pengembalian/          # index, create
└── tamu/                  # index, create
```
=======
# ProgressKPELibrary1
UI awal untuk Tampilan awal dan Login
>>>>>>> 0d9fb1f4d69c56cf33b30ef55d69e63a2ec467f1
