@echo off
echo Starting CakeERP...
echo.

REM Start PHP server in background
start /B php -S localhost:8000 -t .

REM Wait for server to start
timeout /t 2 /nobreak >nul

REM Open browser to localhost
echo Opening browser...
start http://localhost:8000

REM Also show mobile setup
echo.
echo ============================================
echo  Mobile Access Information:
echo ============================================
echo.
echo 1. On your Android phone, connect to same WiFi
echo 2. Open Chrome and visit:
echo.
ipconfig | findstr /C:"IPv4"
echo    http://<above-ip>:8000
echo.
echo 3. Or scan QR code (if generator available)
echo.
echo For detailed instructions: See MOBILE.md
echo ============================================
echo.
pause
