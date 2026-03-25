@echo off
echo Testing Fun Classes Application...
echo.

REM Check if Apache is running
tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I /N "httpd.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo ✓ Apache is running
    echo Opening quick test page...
    start "" "http://localhost/projet_kiro/quick_test.php"
    echo.
    echo Quick test opened in browser!
    echo This will test if all components are working.
) else (
    echo ✗ Apache is not running
    echo Please start Apache in XAMPP Control Panel first
    start "" "C:\xampp\xampp-control.exe"
)

echo.
pause