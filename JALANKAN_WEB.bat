@echo off
title Server Web Desa Bumirejo - Kecamatan Mungkid
color 0A
echo ========================================================
echo   PORTAL RESMI PEMERINTAH DESA BUMIREJO, KEC. MUNGKID
echo   ENGINE: OpenSID Theme Standar Moduler
echo ========================================================
echo.
echo Sedang menjalankan web server lokal di http://localhost:8000 ...
echo Browser akan otomatis terbuka dalam 2 detik.
echo Tekan Ctrl + C di jendela ini jika ingin menghentikan server.
echo.

start "" http://localhost:8000
"C:\xampp\php\php.exe" -S localhost:8000
pause

