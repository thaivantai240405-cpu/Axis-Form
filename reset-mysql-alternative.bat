@echo off
echo ========================================
echo   ALTERNATIVE RESET METHOD
echo ========================================
echo.

echo This method uses my.ini configuration
echo.

echo Step 1: Stopping MySQL...
taskkill /F /IM mysqld.exe 2>NUL
timeout /t 3 >NUL

echo Step 2: Backing up my.ini...
copy "D:\Ampps\mysql\my.ini" "D:\Ampps\mysql\my.ini.backup" >NUL 2>&1

echo Step 3: Adding skip-grant-tables to my.ini...
echo. >> "D:\Ampps\mysql\my.ini"
echo # Temporary - for password reset >> "D:\Ampps\mysql\my.ini"
echo skip-grant-tables >> "D:\Ampps\mysql\my.ini"

echo Step 4: Starting MySQL with skip-grant-tables...
start "" "D:\Ampps\mysql\bin\mysqld.exe"
timeout /t 8 >NUL

echo Step 5: Resetting password via mysql command...
echo USE mysql; > temp_reset.sql
echo UPDATE user SET authentication_string=PASSWORD('mysql') WHERE User='root'; >> temp_reset.sql
echo UPDATE user SET plugin='mysql_native_password' WHERE User='root'; >> temp_reset.sql
echo FLUSH PRIVILEGES; >> temp_reset.sql

D:\Ampps\mysql\bin\mysql.exe -u root < temp_reset.sql

if errorlevel 1 (
    echo.
    echo [WARNING] Automated reset may have failed
    echo Trying alternative method...
    
    D:\Ampps\mysql\bin\mysql.exe -u root -e "ALTER USER 'root'@'localhost' IDENTIFIED BY 'mysql'; FLUSH PRIVILEGES;"
)

del temp_reset.sql 2>NUL

echo Step 6: Stopping MySQL...
taskkill /F /IM mysqld.exe 2>NUL
timeout /t 3 >NUL

echo Step 7: Removing skip-grant-tables from my.ini...
findstr /V "skip-grant-tables" "D:\Ampps\mysql\my.ini" > "D:\Ampps\mysql\my.ini.tmp"
move /Y "D:\Ampps\mysql\my.ini.tmp" "D:\Ampps\mysql\my.ini" >NUL

echo.
echo ========================================
echo   RESET COMPLETE!
echo ========================================
echo.
echo Your new MySQL password is: mysql
echo.
echo Next steps:
echo 1. Open Ampps Control Panel
echo 2. Start MySQL
echo 3. Run: php test-mysql-password.php
echo.
echo If it still fails, restore backup with:
echo   copy "D:\Ampps\mysql\my.ini.backup" "D:\Ampps\mysql\my.ini"
echo.

pause
