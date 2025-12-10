# Quick Start Script untuk Sistem Manajemen Buku

Write-Host "==================================" -ForegroundColor Cyan
Write-Host "  Setup Sistem Manajemen Buku    " -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""

# Setup Backend
Write-Host "📦 Setting up Laravel Backend..." -ForegroundColor Yellow
Set-Location "backend"

# Check if composer is installed
if (!(Get-Command composer -ErrorAction SilentlyContinue)) {
    Write-Host "❌ Composer not found! Please install Composer first." -ForegroundColor Red
    exit
}

# Install composer dependencies
Write-Host "Installing composer dependencies..." -ForegroundColor Green
composer install

# Copy .env file if not exists
if (!(Test-Path ".env")) {
    Write-Host "Creating .env file..." -ForegroundColor Green
    Copy-Item ".env.example" ".env"
}

# Generate app key
Write-Host "Generating application key..." -ForegroundColor Green
php artisan key:generate

# Database setup
Write-Host ""
Write-Host "📊 Database Setup" -ForegroundColor Yellow
Write-Host "Please make sure you have created the database 'buku_db' in MySQL" -ForegroundColor Cyan
$continue = Read-Host "Have you created the database? (y/n)"

if ($continue -eq "y") {
    Write-Host "Running migrations..." -ForegroundColor Green
    php artisan migrate
    
    Write-Host "Seeding database..." -ForegroundColor Green
    php artisan db:seed --class=BukuSeeder
    
    Write-Host "✅ Backend setup complete!" -ForegroundColor Green
} else {
    Write-Host "⚠️  Please create the database first:" -ForegroundColor Yellow
    Write-Host "   CREATE DATABASE buku_db;" -ForegroundColor White
    Write-Host "Then run: php artisan migrate && php artisan db:seed --class=BukuSeeder" -ForegroundColor White
}

# Setup Frontend
Set-Location "..\frontend"
Write-Host ""
Write-Host "🎨 Setting up Vue.js Frontend..." -ForegroundColor Yellow

# Check if npm is installed
if (!(Get-Command npm -ErrorAction SilentlyContinue)) {
    Write-Host "❌ npm not found! Please install Node.js first." -ForegroundColor Red
    exit
}

Write-Host "Installing npm dependencies..." -ForegroundColor Green
npm install

Write-Host ""
Write-Host "✅ Setup Complete!" -ForegroundColor Green
Write-Host ""
Write-Host "==================================" -ForegroundColor Cyan
Write-Host "  How to Run the Application     " -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Start Backend (in first terminal):" -ForegroundColor Yellow
Write-Host "   cd backend" -ForegroundColor White
Write-Host "   php artisan serve" -ForegroundColor White
Write-Host ""
Write-Host "2. Start Frontend (in second terminal):" -ForegroundColor Yellow
Write-Host "   cd frontend" -ForegroundColor White
Write-Host "   npm run dev" -ForegroundColor White
Write-Host ""
Write-Host "3. Open browser:" -ForegroundColor Yellow
Write-Host "   Frontend: http://localhost:5173" -ForegroundColor White
Write-Host "   Backend API: http://localhost:8000/api" -ForegroundColor White
Write-Host ""
Write-Host "Happy coding! 🚀" -ForegroundColor Green

Set-Location ".."
