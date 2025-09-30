# DuoPlus - Script de inicio para PowerShell
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "   DuoPlus - Plataforma de Comunicacion" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Verificar PHP
Write-Host "Verificando PHP..." -ForegroundColor Yellow
try {
    $phpVersion = php --version 2>$null
    if ($LASTEXITCODE -ne 0) {
        throw "PHP no encontrado"
    }
    Write-Host "PHP encontrado correctamente" -ForegroundColor Green
} catch {
    Write-Host "ERROR: PHP no esta instalado o no esta en el PATH" -ForegroundColor Red
    Write-Host "Por favor instala PHP 7.4 o superior" -ForegroundColor Red
    Write-Host "Descarga PHP desde: https://windows.php.net/download/" -ForegroundColor Red
    Read-Host "Presiona Enter para salir"
    exit 1
}

Write-Host ""

# Cambiar al directorio public
$scriptPath = Split-Path -Parent $MyInvocation.MyCommand.Path
$publicPath = Join-Path $scriptPath "public"

if (-not (Test-Path $publicPath)) {
    Write-Host "ERROR: Directorio public no encontrado" -ForegroundColor Red
    Read-Host "Presiona Enter para salir"
    exit 1
}

Set-Location $publicPath

# Preparar archivos necesarios
Write-Host "Preparando archivos..." -ForegroundColor Yellow

if (-not (Test-Path "data.php")) {
    Write-Host "Copiando data.php..." -ForegroundColor Yellow
    Copy-Item "..\data.php" . -Force
}

if (-not (Test-Path "functions.php")) {
    Write-Host "Copiando functions.php..." -ForegroundColor Yellow
    Copy-Item "..\functions.php" . -Force
}

if (-not (Test-Path "templates")) {
    Write-Host "Copiando plantillas..." -ForegroundColor Yellow
    Copy-Item "..\templates" . -Recurse -Force
}

Write-Host "Archivos preparados correctamente" -ForegroundColor Green
Write-Host ""

# Verificar archivo index.php
if (-not (Test-Path "index.php")) {
    Write-Host "ERROR: No se encontro el archivo index.php" -ForegroundColor Red
    Write-Host "Asegurate de que el archivo existe en el directorio public" -ForegroundColor Red
    Read-Host "Presiona Enter para salir"
    exit 1
}

Write-Host "Iniciando servidor de desarrollo..." -ForegroundColor Yellow
Write-Host ""
Write-Host "Servidor iniciado en: http://localhost:8000" -ForegroundColor Green
Write-Host ""
Write-Host "Cuentas de demostracion:" -ForegroundColor Cyan
Write-Host "- Administrador: admin@duoplus.com / password" -ForegroundColor White
Write-Host "- Usuario: maria@example.com / password" -ForegroundColor White
Write-Host "- Usuario: john@example.com / password" -ForegroundColor White
Write-Host ""
Write-Host "Presiona Ctrl+C para detener el servidor" -ForegroundColor Yellow
Write-Host ""

# Iniciar servidor PHP
php -S localhost:8000