@echo off
echo ========================================
echo   GMAIL SMTP SETUP - INTERACTIVE GUIDE
echo ========================================
echo.

REM Check current .env config
echo [1/4] Checking current email configuration...
echo.
findstr /C:"MAIL_MAILER" .env
findstr /C:"MAIL_HOST" .env
findstr /C:"MAIL_USERNAME" .env
echo.

REM Guide user
echo [2/4] Next steps:
echo.
echo     1. Open Google Security page (opening browser...)
echo        https://myaccount.google.com/security
echo.
timeout /t 2 /nobreak >nul
start https://myaccount.google.com/security
echo.

echo     2. Enable "2-Step Verification" if not enabled
echo.
echo     3. Find "App passwords" and create new:
echo        - Select app: Mail
echo        - Select device: Windows Computer
echo        - Copy the 16-character password
echo.

echo [3/4] Now edit your .env file:
echo.
echo     Open: .env
echo     Find and replace these 3 lines:
echo.
echo     MAIL_USERNAME=your-email@gmail.com
echo     MAIL_PASSWORD=your-16-char-app-password
echo     MAIL_FROM_ADDRESS=your-email@gmail.com
echo.
echo     Example:
echo     MAIL_USERNAME=nguyenvana@gmail.com
echo     MAIL_PASSWORD=abcdefghijklmnop
echo     MAIL_FROM_ADDRESS=nguyenvana@gmail.com
echo.

pause
echo.

echo [4/4] After updating .env, run these commands:
echo.
echo     1. php artisan config:clear
echo     2. php artisan cache:clear
echo     3. php test-email.php
echo.

set /p continue="Do you want to open .env file now? (Y/N): "
if /i "%continue%"=="Y" (
    start notepad .env
    echo.
    echo .env file opened! Update the email settings.
    echo.
)

echo.
echo After saving .env, press any key to clear cache...
pause >nul

echo.
echo Clearing Laravel cache...
call php artisan config:clear
call php artisan cache:clear
echo.
echo Done! ✓
echo.

set /p test="Do you want to test email now? (Y/N): "
if /i "%test%"=="Y" (
    echo.
    echo Running email test...
    call php test-email.php
)

echo.
echo ========================================
echo   SETUP COMPLETE!
echo ========================================
echo.
echo If you see any errors, check:
echo   - QUICK_UPDATE_GMAIL.md
echo   - SETUP_EMAIL_GMAIL.md
echo.
pause
