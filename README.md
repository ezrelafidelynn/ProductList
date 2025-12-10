# 📚 Sistem Manajemen Buku

Website sederhana untuk mengelola koleksi buku dengan Vue.js frontend dan Laravel backend.

## 🏗️ Struktur Proyek

```
QuizWebdev/
├── frontend/                    # Vue.js Frontend
│   ├── src/
│   │   ├── App.vue             # Komponen utama
│   │   ├── main.js             # Entry point
│   │   └── services/
│   │       └── api.js          # API service
│   ├── index.html
│   ├── package.json
│   └── vite.config.js
│
└── product-list-app/
    └── produk-app/              # Laravel Backend
        ├── app/
        │   ├── Http/Controllers/
        │   │   └── BukuController.php
        │   └── Models/
        │       └── Buku.php
        ├── database/
        │   ├── migrations/
        │   │   └── 2025_11_26_000001_create_buku_table.php
        │   └── seeders/
        │       └── BukuSeeder.php
        ├── routes/
        │   ├── api.php
        │   └── web.php
        └── config/
            └── cors.php
```

## 🚀 Cara Menjalankan

### Prerequisites

- PHP 8.1+
- Composer
- Node.js 18+
- MySQL/MariaDB
- Git

### Backend (Laravel)

1. **Masuk ke direktori Laravel:**

   ```powershell
   cd product-list-app\produk-app
   ```

2. **Install dependencies:**

   ```powershell
   composer install
   ```

3. **Copy file .env:**

   ```powershell
   copy .env.example .env
   ```

4. **Generate application key:**

   ```powershell
   php artisan key:generate
   ```

5. **Konfigurasi database di `.env`:**

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=buku_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Buat database:**

   ```sql
   CREATE DATABASE buku_db;
   ```

7. **Jalankan migrasi dan seeder:**

   ```powershell
   php artisan migrate
   php artisan db:seed --class=BukuSeeder
   ```

8. **Jalankan server:**
   ```powershell
   php artisan serve
   ```
   Backend akan berjalan di: http://localhost:8000

### Frontend (Vue.js)

1. **Buka terminal baru dan masuk ke direktori frontend:**

   ```powershell
   cd frontend
   ```

2. **Install dependencies:**

   ```powershell
   npm install
   ```

3. **Jalankan development server:**
   ```powershell
   npm run dev
   ```
   Frontend akan berjalan di: http://localhost:5173

## 📋 Fitur

✅ **CRUD Lengkap:**

- Tambah buku baru
- Lihat daftar semua buku
- Edit informasi buku
- Hapus buku

✅ **Data Buku:**

- ISBN (Primary Key)
- Judul
- Pengarang
- Tahun Terbit

✅ **UI Modern:**

- Desain responsive
- Animasi smooth
- Form modal untuk input
- Kartu buku yang menarik

## 🔌 API Endpoints

Base URL: `http://localhost:8000/api`

| Method | Endpoint       | Deskripsi        |
| ------ | -------------- | ---------------- |
| GET    | `/buku`        | Ambil semua buku |
| GET    | `/buku/{isbn}` | Ambil satu buku  |
| POST   | `/buku`        | Tambah buku baru |
| PUT    | `/buku/{isbn}` | Update buku      |
| DELETE | `/buku/{isbn}` | Hapus buku       |

### Contoh Request Body (POST/PUT):

```json
{
  "isbn": "978-602-00-0088-6",
  "judul": "5 Sistem Populer dengan Java",
  "pengarang": "Yuniar Supardi",
  "tahun": 2012
}
```

## 🛠️ Teknologi

**Frontend:**

- Vue.js 3
- Vite
- Axios
- CSS3

**Backend:**

- Laravel 11
- MySQL
- RESTful API

## 📝 Catatan

- Pastikan backend berjalan di port 8000
- Pastikan frontend berjalan di port 5173
- CORS sudah dikonfigurasi untuk koneksi lokal
- Data sample akan di-seed otomatis saat migrasi

## 🐛 Troubleshooting

**Error CORS:**

- Pastikan file `config/cors.php` sudah benar
- Restart Laravel server

**Database Connection Error:**

- Cek kredensial database di `.env`
- Pastikan MySQL service berjalan
- Pastikan database sudah dibuat

**Frontend tidak bisa connect ke backend:**

- Pastikan backend berjalan di http://localhost:8000
- Cek console browser untuk error detail
- Cek network tab di browser DevTools

## 📸 Screenshot

Aplikasi menampilkan:

- Header dengan gradient ungu
- Tombol tambah buku
- Grid kartu buku dengan efek hover
- Form modal untuk tambah/edit
- Konfirmasi hapus

---

**Dibuat dengan ❤️ menggunakan Vue.js dan Laravel**
