@echo off
echo Starting XAMPP Services for Fun Classes...
echo.

REM Start XAMPP Control Panel
echo Opening XAMPP Control Panel...
start "" "C:\xampp\xampp-control.exe"

echo.
echo XAMPP Control Panel opened!
echo.
echo Instructions:
echo 1. In XAMPP Control Panel, click "Start" for Apache
echo 2. Click "Start" for MySQL
echo 3. Wait for both services to show "Running" status
echo 4. Then open your browser and go to: http://localhost/projet_kiro/setup.php
echo.
echo Press any key to open the setup page in your browser...
pause > nul

REM Open setup page in browser
start "" "http://localhost/projet_kiro/setup.php"

echo.
echo Setup page opened in browser!
echo If the page doesn't load, make sure Apache is running in XAMPP Control Panel.
echo.
pause