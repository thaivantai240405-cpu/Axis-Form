@echo off
echo ========================================
echo   RESET MYSQL PASSWORD - AMPPS
echo ========================================
echo.

echo This script will RESET your MySQL root password
echo.

echo Step 1: Stopping MySQL...
taskkill /F /IM mysqld.exe 2>NUL
timeout /t 2 >NUL

echo Step 2: Creating reset script...
echo USE mysql; > reset.sql
echo UPDATE user SET authentication_string=NULL WHERE User='root'; >> reset.sql
echo UPDATE user SET plugin='mysql_native_password' WHERE User='root'; >> reset.sql
echo FLUSH PRIVILEGES; >> reset.sql
echo ALTER USER 'root'@'localhost' IDENTIFIED BY 'mysql'; >> reset.sql
echo ALTER USER 'root'@'127.0.0.1' IDENTIFIED BY 'mysql'; >> reset.sql
echo ALTER USER 'root'@'::1' IDENTIFIED BY 'mysql'; >> reset.sql
echo CREATE USER IF NOT EXISTS 'root'@'%%' IDENTIFIED BY 'mysql'; >> reset.sql
echo GRANT ALL PRIVILEGES ON *.* TO 'root'@'%%' WITH GRANT OPTION; >> reset.sql
echo FLUSH PRIVILEGES; >> reset.sql

echo Step 3: Starting MySQL in safe mode (skip-grant-tables)...
echo This will take 10 seconds...

start /B D:\Ampps\mysql\bin\mysqld.exe --skip-grant-tables --skip-networking=0

timeout /t 10 >NUL

echo Step 4: Executing password reset...
D:\Ampps\mysql\bin\mysql.exe -u root < reset.sql

if errorlevel 1 (
    echo [ERROR] Failed to reset password
    echo.
    echo Manual method:
    echo 1. Stop MySQL completely
    echo 2. Edit D:\Ampps\mysql\my.ini
    echo 3. Add under [mysqld]: skip-grant-tables
    echo 4. Start MySQL
    echo 5. Run: mysql -u root
    echo 6. Run: UPDATE mysql.user SET authentication_string=NULL WHERE User='root';
    echo 7. Run: FLUSH PRIVILEGES;
    echo 8. Run: ALTER USER 'root'@'localhost' IDENTIFIED BY 'mysql';
    echo 9. Remove skip-grant-tables from my.ini
    echo 10. Restart MySQL
    goto cleanup
)

echo [SUCCESS] Password reset completed!

:cleanup
echo Step 5: Stopping MySQL safe mode...
taskkill /F /IM mysqld.exe 2>NUL
timeout /t 2 >NUL

echo Step 6: Deleting reset script...
del reset.sql 2>NUL

echo.
echo ========================================
echo   PASSWORD RESET COMPLETE!
echo ========================================
echo.
echo New MySQL credentials:
echo   Host: 127.0.0.1
echo   Username: root
echo   Password: mysql
echo.
echo Next steps:
echo 1. Start MySQL from Ampps Control Panel
echo 2. Run: php test-mysql-password.php
echo 3. Update your .env file:
echo    DB_PASSWORD=mysql
echo.

pause
