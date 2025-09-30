@echo off
echo ========================================
echo    DuoPlus - Plataforma de Comunicacion
echo ========================================
echo.

echo Verificando PHP...
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP no esta instalado o no esta en el PATH
    echo Por favor instala PHP 7.4 o superior
    echo.
    echo Descarga PHP desde: https://windows.php.net/download/
    pause
    exit /b 1
)

echo PHP encontrado correctamente
echo.

echo Preparando archivos...
REM Cambiar al directorio public
cd /d "%~dp0public"

REM Copiar archivos necesarios si no existen
if not exist "data.php" (
    echo Copiando data.php...
    copy "..\data.php" . >nul 2>&1
)

if not exist "functions.php" (
    echo Copiando functions.php...
    copy "..\functions.php" . >nul 2>&1
)

if not exist "templates" (
    echo Copiando plantillas...
    xcopy "..\templates" templates\ /E /I /Q >nul 2>&1
)

echo Archivos preparados correctamente
echo.

echo Iniciando servidor de desarrollo...
echo.

REM Verificar que el directorio existe
if not exist "index.php" (
    echo ERROR: No se encontro el archivo index.php
    echo Asegurate de que el archivo existe en el directorio public
    pause
    exit /b 1
)

echo Servidor iniciado en: http://localhost:8000
echo.
echo Cuentas de demostracion:
echo - Administrador: admin@duoplus.com / password
echo - Usuario: maria@example.com / password
echo - Usuario: john@example.com / password
echo.
echo Presiona Ctrl+C para detener el servidor
echo.

REM Iniciar servidor PHP
php -S localhost:8000

pause