# 📖 Quick Reference Guide

## 🎯 Quick Commands

### Setup (First Time Only)

```powershell
# Run the setup script
.\setup.ps1

# Or manually:
# 1. Backend setup
cd product-list-app\produk-app
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=BukuSeeder

# 2. Frontend setup
cd ..\..\frontend
npm install
```

### Start Development Servers

**Option 1: Automatic (Recommended)**

```powershell
.\start.ps1
```

**Option 2: Manual**

Terminal 1 (Backend):

```powershell
cd product-list-app\produk-app
php artisan serve
```

Terminal 2 (Frontend):

```powershell
cd frontend
npm run dev
```

## 🔗 URLs

- **Frontend**: http://localhost:5173
- **Backend API**: http://localhost:8000/api
- **Backend Root**: http://localhost:8000

## 📚 API Testing

### Get All Books

```powershell
curl http://localhost:8000/api/buku
```

### Get One Book

```powershell
curl http://localhost:8000/api/buku/978-602-00-0088-6
```

### Create Book

```powershell
curl -X POST http://localhost:8000/api/buku `
  -H "Content-Type: application/json" `
  -d '{\"isbn\":\"123-456\",\"judul\":\"Test Book\",\"pengarang\":\"Test Author\",\"tahun\":2024}'
```

### Update Book

```powershell
curl -X PUT http://localhost:8000/api/buku/123-456 `
  -H "Content-Type: application/json" `
  -d '{\"judul\":\"Updated Book\",\"pengarang\":\"Updated Author\",\"tahun\":2024}'
```

### Delete Book

```powershell
curl -X DELETE http://localhost:8000/api/buku/123-456
```

## 🗂️ Project Structure

```
QuizWebdev/
├── frontend/                 # Vue.js App
│   ├── src/
│   │   ├── App.vue          # Main component with CRUD UI
│   │   ├── main.js          # Vue initialization
│   │   └── services/
│   │       └── api.js       # API calls to Laravel
│   ├── index.html
│   ├── package.json
│   └── vite.config.js
│
├── product-list-app/
│   └── produk-app/          # Laravel API
│       ├── app/
│       │   ├── Http/Controllers/
│       │   │   └── BukuController.php   # CRUD endpoints
│       │   └── Models/
│       │       └── Buku.php             # Book model
│       ├── database/
│       │   ├── migrations/              # Database schema
│       │   └── seeders/                 # Sample data
│       ├── routes/
│       │   └── api.php                  # API routes
│       └── config/
│           └── cors.php                 # CORS settings
│
├── README.md                # Full documentation
├── QUICKSTART.md           # This file
├── database.sql            # SQL dump
├── setup.ps1               # Setup script
└── start.ps1              # Start servers script
```

## 🛠️ Common Tasks

### Reset Database

```powershell
cd product-list-app\produk-app
php artisan migrate:fresh --seed
```

### Clear Laravel Cache

```powershell
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### Build Frontend for Production

```powershell
cd frontend
npm run build
```

### Check Laravel Routes

```powershell
cd product-list-app\produk-app
php artisan route:list
```

## 🐛 Common Issues

### Port Already in Use

**Backend (8000):**

```powershell
# Change port
php artisan serve --port=8001

# Update frontend API URL in src/services/api.js
```

**Frontend (5173):**

```powershell
# Vite will auto-assign next available port
npm run dev
```

### CORS Error

1. Check `config/cors.php` has correct frontend URL
2. Restart Laravel server
3. Clear browser cache

### Database Connection Error

1. Check `.env` database credentials
2. Ensure MySQL is running
3. Verify database exists:
   ```sql
   CREATE DATABASE buku_db;
   ```

### Missing Dependencies

```powershell
# Backend
cd product-list-app\produk-app
composer install

# Frontend
cd frontend
npm install
```

## 📊 Database Schema

```sql
buku (
  isbn VARCHAR(255) PRIMARY KEY,
  judul VARCHAR(255) NOT NULL,
  pengarang VARCHAR(255) NOT NULL,
  tahun INT(11) NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
)
```

## 🎨 Features

✅ Create new books
✅ Read/List all books  
✅ Update existing books
✅ Delete books
✅ Responsive UI
✅ Form validation
✅ Beautiful gradient design
✅ Hover animations
✅ Modal forms
✅ Error handling

## 💻 Tech Stack

**Frontend:**

- Vue.js 3 (Composition API)
- Vite (Build tool)
- Axios (HTTP client)
- Modern CSS with animations

**Backend:**

- Laravel 11
- MySQL Database
- RESTful API
- Eloquent ORM

## 📞 Support

For issues or questions:

1. Check the main README.md
2. Review error messages in browser console (F12)
3. Check Laravel logs: `product-list-app/produk-app/storage/logs/laravel.log`

---

✨ **Happy Coding!** ✨
