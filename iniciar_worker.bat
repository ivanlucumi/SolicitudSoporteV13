@echo off
title Worker de Importaciones en Segundo Plano
echo Iniciando worker de Laravel en segundo plano...
echo Por favor, no cierres esta ventana mientras importas archivos.
c:\laragon\bin\php\php-8.1.10\php.exe artisan queue:work
pause
