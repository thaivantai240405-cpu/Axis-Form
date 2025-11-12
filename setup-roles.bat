@echo off
echo ============================================
echo   CAI DAT HE THONG PHAN QUYEN CHI TIET
echo ============================================
echo.

echo [1/3] Chay migration...
php artisan migrate --force

echo.
echo [2/3] Tao tai khoan test...
php create-manager.php
echo.
php create-staff.php

echo.
echo [3/3] Hien thi danh sach...
php list-all-roles.php

echo.
echo ============================================
echo   HOAN THANH CAI DAT!
echo ============================================
pause
