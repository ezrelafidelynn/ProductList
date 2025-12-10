# 🔧 Troubleshooting Guide

Common issues and their solutions for the Sistem Manajemen Buku application.

---

## 🚨 Common Issues

### 1. Backend Server Issues

#### ❌ "php: command not found"

**Problem**: PHP is not installed or not in PATH

**Solution**:

```powershell
# Check if PHP is installed
php -v

# If not installed, download from: https://www.php.net/downloads
# Or use XAMPP/Laragon which includes PHP
```

#### ❌ "composer: command not found"

**Problem**: Composer is not installed

**Solution**:

```powershell
# Download and install Composer from: https://getcomposer.org/download/
```

#### ❌ Port 8000 already in use

**Problem**: Another application is using port 8000

**Solution**:

```powershell
# Option 1: Use different port
php artisan serve --port=8001

# Then update frontend API URL in: frontend/src/services/api.js
# Change: baseURL: 'http://localhost:8001/api'

# Option 2: Find and kill process using port 8000
netstat -ano | findstr :8000
taskkill /PID [PID_NUMBER] /F
```

#### ❌ "Class 'BukuController' not found"

**Problem**: Autoload files not generated

**Solution**:

```powershell
cd product-list-app\produk-app
composer dump-autoload
php artisan clear-compiled
php artisan config:clear
```

---

### 2. Database Issues

#### ❌ "SQLSTATE[HY000] [1049] Unknown database 'buku_db'"

**Problem**: Database doesn't exist

**Solution**:

```sql
-- Connect to MySQL and create database
CREATE DATABASE buku_db;
```

Or use command line:

```powershell
mysql -u root -p -e "CREATE DATABASE buku_db;"
```

#### ❌ "SQLSTATE[HY000] [2002] Connection refused"

**Problem**: MySQL server is not running

**Solution**:

```powershell
# Start MySQL service (Windows)
net start MySQL

# Or start via XAMPP/Laragon control panel
```

#### ❌ "Access denied for user 'root'@'localhost'"

**Problem**: Wrong database credentials

**Solution**:

1. Open `.env` file in `product-list-app/produk-app/`
2. Update database credentials:

```env
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

#### ❌ "Nothing to migrate"

**Problem**: Migrations already run or not found

**Solution**:

```powershell
# Reset and run migrations
php artisan migrate:fresh --seed

# Or check migration status
php artisan migrate:status
```

---

### 3. Frontend Issues

#### ❌ "npm: command not found"

**Problem**: Node.js/npm not installed

**Solution**:

```powershell
# Download and install Node.js from: https://nodejs.org/
# This includes npm
```

#### ❌ Port 5173 already in use

**Problem**: Another Vite server is running

**Solution**:

```powershell
# Vite will automatically use next available port (5174, 5175, etc.)
# Or manually specify port in vite.config.js:

export default defineConfig({
  plugins: [vue()],
  server: {
    port: 5174  # Change this
  }
})
```

#### ❌ "Cannot find module 'vue'"

**Problem**: Dependencies not installed

**Solution**:

```powershell
cd frontend
npm install
```

#### ❌ "Failed to fetch" or "Network Error"

**Problem**: Backend not running or wrong URL

**Solution**:

1. Ensure backend is running: `php artisan serve`
2. Check API URL in `frontend/src/services/api.js`:

```javascript
baseURL: "http://localhost:8000/api"; // Should match your backend
```

---

### 4. CORS Issues

#### ❌ "Access to XMLHttpRequest has been blocked by CORS policy"

**Problem**: CORS not configured properly

**Solution**:

1. Check `product-list-app/produk-app/config/cors.php`:

```php
'allowed_origins' => ['http://localhost:5173', 'http://localhost:3000'],
```

2. Add your frontend URL if using different port

3. Restart Laravel server:

```powershell
# Press Ctrl+C to stop, then run again
php artisan serve
```

4. Clear browser cache (Ctrl+Shift+Delete)

5. Install Laravel CORS package if missing:

```powershell
composer require fruitcake/laravel-cors
```

---

### 5. API Issues

#### ❌ "404 Not Found" for API endpoints

**Problem**: Routes not registered

**Solution**:

```powershell
# Check routes
php artisan route:list

# Clear route cache
php artisan route:clear
php artisan route:cache
```

#### ❌ "500 Internal Server Error"

**Problem**: Server-side error

**Solution**:

1. Enable debug mode in `.env`:

```env
APP_DEBUG=true
```

2. Check Laravel logs:

```powershell
# View last 50 lines
Get-Content product-list-app\produk-app\storage\logs\laravel.log -Tail 50
```

3. Common fixes:

```powershell
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

#### ❌ "419 Page Expired" or CSRF Token Mismatch

**Problem**: CSRF protection (shouldn't affect API, but if it does)

**Solution**:
API routes are exempt from CSRF by default. If you encounter this:

1. Ensure you're using `/api/buku` not just `/buku`
2. Check that requests go to API routes
3. Verify middleware in `bootstrap/app.php`

---

### 6. Data Issues

#### ❌ "Duplicate entry for key 'PRIMARY'"

**Problem**: ISBN already exists

**Solution**:
ISBN must be unique. Either:

- Use a different ISBN
- Delete existing book first
- Update the existing book instead

#### ❌ "The isbn field is required"

**Problem**: Missing required field

**Solution**:
Ensure all required fields are provided:

```json
{
  "isbn": "required",
  "judul": "required",
  "pengarang": "required",
  "tahun": "required (integer)"
}
```

---

### 7. Performance Issues

#### ❌ App is slow

**Problem**: Various reasons

**Solutions**:

```powershell
# 1. Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 2. Enable production mode in .env
APP_ENV=production
APP_DEBUG=false

# 3. Optimize frontend
cd frontend
npm run build  # Creates optimized production build
```

---

### 8. Setup Script Issues

#### ❌ Setup script fails

**Problem**: Various setup issues

**Solution**:
Run commands manually:

```powershell
# Backend
cd product-list-app\produk-app
composer install
copy .env.example .env
php artisan key:generate

# Frontend
cd ..\..\frontend
npm install
```

---

## 🛠️ Diagnostic Commands

### Check System Requirements

```powershell
# PHP version (need 8.1+)
php -v

# Composer version
composer -V

# Node.js version (need 18+)
node -v

# npm version
npm -v

# MySQL version
mysql --version
```

### Check Laravel Health

```powershell
cd product-list-app\produk-app

# List all routes
php artisan route:list

# Check migrations
php artisan migrate:status

# Test database connection
php artisan tinker
# Then type: DB::connection()->getPdo();

# View Laravel version
php artisan --version
```

### Check Frontend

```powershell
cd frontend

# Check for syntax errors
npm run build

# View dependencies
npm list --depth=0
```

---

## 🔍 Debugging Tips

### Backend Debugging

1. **Enable detailed errors**:

```env
# .env file
APP_DEBUG=true
LOG_LEVEL=debug
```

2. **Check logs**:

```powershell
# Real-time log viewing
Get-Content -Path "product-list-app\produk-app\storage\logs\laravel.log" -Wait -Tail 50
```

3. **Use tinker**:

```powershell
php artisan tinker

# Test model
$books = App\Models\Buku::all();
```

### Frontend Debugging

1. **Browser Console** (F12):

   - Check Console tab for JavaScript errors
   - Check Network tab for API requests
   - Look for red errors

2. **Vue DevTools**:

   - Install Vue DevTools browser extension
   - Inspect component data and props

3. **Network Inspection**:
   - Open Network tab (F12)
   - Look at XHR/Fetch requests
   - Check request/response data

---

## 🆘 Still Having Issues?

### Steps to Get Help

1. **Check Error Messages**:

   - Browser console (F12)
   - Laravel logs
   - Terminal output

2. **Verify Prerequisites**:

   - PHP 8.1+ installed
   - Composer installed
   - Node.js 18+ installed
   - MySQL running
   - Database created

3. **Try Clean Install**:

```powershell
# Backend
cd product-list-app\produk-app
Remove-Item -Recurse -Force vendor/
composer install
php artisan config:clear
php artisan cache:clear

# Frontend
cd ..\..\frontend
Remove-Item -Recurse -Force node_modules/
npm install
```

4. **Reset Database**:

```powershell
cd product-list-app\produk-app
php artisan migrate:fresh --seed
```

5. **Check Documentation**:
   - README.md - Setup instructions
   - QUICKSTART.md - Common tasks
   - ARCHITECTURE.md - System design

---

## 📋 Pre-Flight Checklist

Before starting the application:

- [ ] PHP 8.1+ installed and in PATH
- [ ] Composer installed
- [ ] Node.js 18+ and npm installed
- [ ] MySQL/MariaDB installed and running
- [ ] Database `buku_db` created
- [ ] `.env` file configured
- [ ] Composer dependencies installed
- [ ] npm dependencies installed
- [ ] Migrations run
- [ ] Port 8000 available for backend
- [ ] Port 5173 available for frontend

---

## 🎯 Quick Fixes

**If nothing works, nuclear option**:

```powershell
# 1. Stop all servers (Ctrl+C)

# 2. Clean Laravel
cd product-list-app\produk-app
Remove-Item -Recurse -Force vendor/
Remove-Item .env
composer install
copy .env.example .env
php artisan key:generate

# 3. Clean frontend
cd ..\..\frontend
Remove-Item -Recurse -Force node_modules/
npm install

# 4. Reset database
mysql -u root -p -e "DROP DATABASE IF EXISTS buku_db; CREATE DATABASE buku_db;"

# 5. Run migrations
cd ..\product-list-app\produk-app
php artisan migrate --seed

# 6. Start fresh
php artisan serve
# (In new terminal)
cd ..\..\frontend
npm run dev
```

---

**Remember**: Most issues can be solved by:

1. Reading error messages carefully
2. Checking logs
3. Verifying all services are running
4. Clearing caches
5. Restarting servers

Good luck! 🍀
