@echo off
REM Smart Laravel Server Launcher
REM Automatically kills old PHP processes and starts fresh server

echo Checking for old Laravel server processes...

REM Find and kill any existing PHP processes on ports 8000-8010
for /f "tokens=5" %%a in ('netstat -ano ^| findstr ":8000\|:8001\|:8002\|:8003\|:8004\|:8005\|:8006\|:8007\|:8008\|:8009\|:8010"') do (
    taskkill /F /PID %%a 2>nul
)

REM Wait a moment for processes to terminate
timeout /t 1 /nobreak

echo.
echo Starting Laravel development server...
echo.

cd /d "%~dp0"

REM Run with explicit port 8000 and no-reload flag
php artisan serve --host=127.0.0.1 --port=8000 --no-reload

pause
