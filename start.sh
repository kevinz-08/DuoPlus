#!/bin/bash

echo "========================================"
echo "   DuoPlus - Plataforma de Comunicacion"
echo "========================================"
echo

echo "Iniciando servidor de desarrollo..."
echo

# Verificar si PHP está instalado
if ! command -v php &> /dev/null; then
    echo "ERROR: PHP no está instalado o no está en el PATH"
    echo "Por favor instala PHP 7.4 o superior"
    exit 1
fi

# Cambiar al directorio public
cd public

# Iniciar servidor PHP
echo "Servidor iniciado en: http://localhost:8000"
echo
echo "Cuentas de demostración:"
echo "- Administrador: admin@duoplus.com / password"
echo "- Usuario: maria@example.com / password"
echo "- Usuario: john@example.com / password"
echo
echo "Presiona Ctrl+C para detener el servidor"
echo

php -S localhost:8000
