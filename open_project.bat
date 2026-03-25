@echo off
echo Fun Classes - Opening Project...
echo.

echo Checking if Apache is running...
tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I /N "httpd.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo ✓ Apache is running!
    echo.
    echo Opening Fun Classes in your browser...
    echo.
    echo Available pages:
    echo - Setup: http://localhost/projet_kiro/setup.php
    echo - Test: http://localhost/projet_kiro/test.php  
    echo - Homepage: http://localhost/projet_kiro/index.php
    echo - Login: http://localhost/projet_kiro/login.php
    echo.
    
    REM Open setup page
    start "" "http://localhost/projet_kiro/setup.php"
    
    echo Setup page opened! Follow the instructions to complete setup.
) else (
    echo ✗ Apache is not running!
    echo.
    echo Please start Apache in XAMPP Control Panel first:
    echo 1. Open XAMPP Control Panel
    echo 2. Click "Start" next to Apache
    echo 3. Click "Start" next to MySQL
    echo 4. Run this script again
    echo.
    echo Opening XAMPP Control Panel...
    start "" "C:\xampp\xampp-control.exe"
)

echo.
pause