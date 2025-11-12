@echo off
echo ============================================
echo Starting MySQL in Safe Mode (skip-grant-tables)
echo ============================================
echo.

cd /d "D:\Ampps\mysql\bin"

echo Starting MySQL without grant tables...
start "MySQL Safe Mode" mysqld.exe --skip-grant-tables --skip-networking=0

echo.
echo ============================================
echo MySQL started in SAFE MODE!
echo ============================================
echo.
echo Now run: php fix-mysql-permissions.php
echo.
pause
