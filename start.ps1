# Start Both Servers Script

Write-Host "==================================" -ForegroundColor Cyan
Write-Host "  Starting Sistem Manajemen Buku " -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""

# Start Laravel Backend in a new window
Write-Host "Starting Laravel Backend..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$PSScriptRoot\backend'; Write-Host 'Laravel Backend Server' -ForegroundColor Green; Write-Host 'Running on: http://localhost:8000' -ForegroundColor Cyan; Write-Host ''; php artisan serve"

# Wait a bit for backend to start
Start-Sleep -Seconds 3

# Start Vue.js Frontend in a new window
Write-Host "Starting Vue.js Frontend..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$PSScriptRoot\frontend'; Write-Host 'Vue.js Frontend Server' -ForegroundColor Green; Write-Host 'Running on: http://localhost:5173' -ForegroundColor Cyan; Write-Host ''; npm run dev"

Write-Host ""
Write-Host "Both servers are starting..." -ForegroundColor Green
Write-Host ""
Write-Host "Access Points:" -ForegroundColor Yellow
Write-Host "   Frontend: http://localhost:5173" -ForegroundColor White
Write-Host "   Backend API: http://localhost:8000/api" -ForegroundColor White
Write-Host ""
Write-Host "Tip: Two PowerShell windows will open for each server" -ForegroundColor Cyan
Write-Host "    Close those windows to stop the servers" -ForegroundColor Cyan
Write-Host ""
Write-Host "Happy coding!" -ForegroundColor Green
