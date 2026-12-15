Write-Host "Starting HookChronicle (Laravel 13 + Python 3.13 FastAPI)..." -ForegroundColor Cyan

Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$PSScriptRoot'; php artisan serve --host=127.0.0.1 --port=8000"

if (Test-Path "$PSScriptRoot\engine\.venv\Scripts\uvicorn.exe") {
    Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$PSScriptRoot\engine'; .\.venv\Scripts\uvicorn.exe main:app --host 127.0.0.1 --port 8001 --reload"
} else {
    Write-Host "Python venv belum terpasang di engine\.venv. Jalankan: python -m venv engine\.venv; engine\.venv\Scripts\pip install -r engine\requirements.txt" -ForegroundColor Yellow
}
