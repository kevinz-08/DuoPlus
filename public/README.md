# DuoPlus - Directorio Public

Este directorio contiene los archivos públicos de la aplicación DuoPlus.

## 📁 Estructura

```
public/
├── index.php          # Punto de entrada principal de Laravel
├── .htaccess          # Configuración de Apache
├── web.config         # Configuración de IIS
├── demo.php           # Versión de demostración
└── README.md          # Este archivo
```

## 🚀 Cómo usar

### Opción 1: Versión de demostración (Recomendada)
```bash
# Desde el directorio raíz del proyecto
php -S localhost:8000
# Luego accede a: http://localhost:8000
```

### Opción 2: Con servidor web (Apache/Nginx)
```bash
# Configura el DocumentRoot de tu servidor web para apuntar a este directorio
# Ejemplo para Apache:
DocumentRoot /ruta/a/DuoPlus/public
```

### Opción 3: Con Docker
```bash
# Usa el docker-compose.yml incluido
docker-compose up -d
# Accede a: http://localhost:8001
```

## 🔧 Configuración

### Apache
El archivo `.htaccess` está configurado para:
- Redireccionar URLs con trailing slash
- Enviar todas las peticiones a `index.php`
- Manejar headers de autorización

### IIS
El archivo `web.config` está configurado para:
- Redireccionar URLs con trailing slash
- Enviar todas las peticiones a `index.php`

## 📝 Notas

- Si tienes problemas con Composer/SSL, usa la versión de demostración
- La versión de demostración funciona sin dependencias externas
- Para producción, instala las dependencias de Laravel con Composer
