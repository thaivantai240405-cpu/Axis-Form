@echo off
REM Laravel Development Server Launcher
REM This batch file starts the Laravel dev server on port 8000
cd /d "%~dp0"
echo Cleaning up old processes on port 8000...
for /f "tokens=5" %%a in ('netstat -ano ^| findstr ":8000"') do (
    taskkill /F /PID %%a 2>nul
)
timeout /t 1 /nobreak
echo Starting Laravel server on port 8000...
php artisan serve --host=127.0.0.1 --port=8000 --no-reload
pause
