@echo off
chcp 65001 >nul
cd /d "%~dp0"
where php >nul 2>nul
if errorlevel 1 (
  echo Откройте консоль модуля PHP в Open Server Panel и запустите start.bat оттуда.
  pause
  exit /b 1
)
php setup.php
if errorlevel 1 (
  pause
  exit /b 1
)
echo Откройте http://127.0.0.1:8000/ в браузере. Для остановки нажмите Ctrl+C.
php -S 127.0.0.1:8000 -t public
pause
