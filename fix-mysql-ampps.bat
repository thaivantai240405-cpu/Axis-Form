@echo off
echo ========================================
echo   AMPPS MYSQL FIX - ERROR 1130
echo ========================================
echo.

echo Current Status:
echo MySQL is BLOCKING localhost connections
echo Error: Host 'localhost' is not allowed to connect
echo.

echo SOLUTIONS (Choose one):
echo.
echo [1] FIX VIA AMPPS CONTROL PANEL (RECOMMENDED)
echo     - Open D:\Ampps\Ampps.exe
echo     - Stop MySQL
echo     - Click "Admin" button next to MySQL
echo     - Go to "Password" tab
echo     - Set password to "mysql" or leave blank
echo     - Click Save
echo     - Start MySQL
echo.

echo [2] FIX VIA my.ini FILE
echo     - Stop MySQL in Ampps
echo     - Open D:\Ampps\mysql\my.ini
echo     - Find [mysqld] section
echo     - Add line: skip-grant-tables
echo     - Save and restart MySQL
echo     - Then run: php fix-mysql-permissions.php
echo.

echo [3] REINSTALL MYSQL IN AMPPS
echo     - Uninstall Ampps
echo     - Download latest version
echo     - Reinstall fresh
echo.

echo [4] SWITCH TO XAMPP (EASIER)
echo     - Download XAMPP from apachefriends.org
echo     - Install (much more stable than Ampps)
echo     - MySQL works out of the box
echo.

echo [5] CHECK IF MYSQL IS RUNNING
echo.

choice /C 12345 /N /M "Choose option (1-5): "

if errorlevel 5 goto check_mysql
if errorlevel 4 goto xampp_info
if errorlevel 3 goto reinstall_info
if errorlevel 2 goto myini_fix
if errorlevel 1 goto ampps_panel

:ampps_panel
echo.
echo Opening Ampps Control Panel...
start "" "D:\Ampps\Ampps.exe"
echo.
echo Follow these steps:
echo 1. Click "Stop" next to MySQL (if running)
echo 2. Click "Admin" button next to MySQL
echo 3. Go to "Password" tab
echo 4. Enter password: mysql (or leave blank)
echo 5. Click "Save"
echo 6. Click "Start" next to MySQL
echo 7. Run: php test-mysql-password.php again
echo.
pause
goto end

:myini_fix
echo.
echo Opening my.ini location...
start "" "D:\Ampps\mysql"
echo.
echo Manual steps:
echo 1. Stop MySQL in Ampps first!
echo 2. Open "my.ini" file in Notepad
echo 3. Find [mysqld] section
echo 4. Add this line: skip-grant-tables
echo 5. Save file
echo 6. Start MySQL in Ampps
echo 7. Run: php fix-mysql-permissions.php
echo 8. Remove skip-grant-tables from my.ini
echo 9. Restart MySQL
echo.
pause
goto end

:reinstall_info
echo.
echo Reinstall Ampps:
echo 1. Backup D:\Ampps\www folder
echo 2. Uninstall Ampps from Control Panel
echo 3. Download from www.ampps.com/downloads
echo 4. Install to D:\Ampps
echo 5. Restore www folder
echo.
pause
goto end

:xampp_info
echo.
echo Switch to XAMPP (RECOMMENDED):
echo 1. Download from apachefriends.org/download.html
echo 2. Install to C:\xampp
echo 3. Start Apache and MySQL from control panel
echo 4. MySQL password is blank by default
echo 5. Update .env:
echo    DB_HOST=127.0.0.1
echo    DB_USERNAME=root
echo    DB_PASSWORD=
echo.
echo XAMPP is MORE STABLE than Ampps!
echo.
pause
goto end

:check_mysql
echo.
echo Checking MySQL process...
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo [OK] MySQL is RUNNING
    echo.
    echo But it's blocking connections!
    echo You need to fix permissions via Option 1 or 2
) else (
    echo [X] MySQL is NOT RUNNING
    echo.
    echo Solution: Start MySQL from Ampps Control Panel
    echo Then run: php test-mysql-password.php
)
echo.
pause
goto end

:end
echo.
echo Script completed.
echo.
pause
