@echo off
echo ========================================
echo  CakeERP Server Starting...
echo ========================================
echo.

REM Check if PHP is installed
php -v >nul 2>&1
if errorlevel 1 (
    echo ERROR: PHP is not installed or not in PATH
    echo Please install PHP 8.0 or higher from https://windows.php.net/
    pause
    exit /b 1
)

echo Starting PHP development server...
echo.
echo Access URLs:
echo   Local:    http://localhost:8000
echo   Mobile:   See mobile-setup.php
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.

REM Start PHP server
php -S localhost:8000 -t .
