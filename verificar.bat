@echo off
echo ========================================
echo    DuoPlus - Verificacion del Sistema
echo ========================================
echo.

echo Verificando componentes del sistema...
echo.

REM Verificar PHP
echo [1/6] Verificando PHP...
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ PHP no encontrado
    echo    Instala PHP desde: https://windows.php.net/download/
    goto :error
) else (
    echo ✅ PHP encontrado
)

REM Verificar directorio public
echo [2/6] Verificando directorio public...
if not exist "public\index.php" (
    echo ❌ Archivo index.php no encontrado en public
    goto :error
) else (
    echo ✅ Directorio public correcto
)

REM Verificar archivos de plantillas
echo [3/6] Verificando plantillas...
if not exist "public\templates\layout.php" (
    echo ❌ Plantillas no encontradas
    goto :error
) else (
    echo ✅ Plantillas encontradas
)

REM Verificar archivos de datos
echo [4/6] Verificando archivos de datos...
if not exist "public\data.php" (
    echo ❌ Archivo data.php no encontrado
    goto :error
) else (
    echo ✅ Archivos de datos encontrados
)

REM Verificar archivos de funciones
echo [5/6] Verificando archivos de funciones...
if not exist "public\functions.php" (
    echo ❌ Archivo functions.php no encontrado
    goto :error
) else (
    echo ✅ Archivos de funciones encontrados
)

REM Verificar servidor
echo [6/6] Verificando servidor...
netstat -an | findstr :8000 >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Servidor no esta ejecutandose
    echo    Ejecuta: start.bat
    goto :error
) else (
    echo ✅ Servidor ejecutandose en puerto 8000
)

echo.
echo ========================================
echo    ✅ SISTEMA VERIFICADO CORRECTAMENTE
echo ========================================
echo.
echo Puedes acceder a DuoPlus en:
echo http://localhost:8000
echo.
echo Cuentas de demostracion:
echo - admin@duoplus.com / password
echo - maria@example.com / password
echo - john@example.com / password
echo.
echo Caracteristicas disponibles:
echo - Modo oscuro/claro
echo - Sistema de tarjetas interactivas
echo - Lecciones personalizadas
echo - Panel de administracion
echo - API REST funcional
echo.
pause
exit /b 0

:error
echo.
echo ========================================
echo    ❌ ERROR EN LA VERIFICACION
echo ========================================
echo.
echo Por favor corrige los errores antes de continuar
echo.
pause
exit /b 1