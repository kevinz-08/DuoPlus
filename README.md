# 🎯 DuoPlus - Plataforma Profesional de Comunicación y Aprendizaje

Una plataforma web inclusiva diseñada específicamente para personas con trastornos del lenguaje en Colombia, con un sistema completo de modo oscuro y características profesionales.

## ✨ Características Principales

### 🎨 **Diseño Profesional con Modo Oscuro**
- **Tema claro/oscuro**: Cambio dinámico entre modos con persistencia de preferencias
- **Diseño responsivo**: Optimizado para todos los dispositivos
- **Accesibilidad total**: Cumple estándares WCAG 2.1 AA
- **Interfaz moderna**: Diseño limpio y profesional con animaciones suaves

### 🃏 **Sistema de Tarjetas Interactivas**
- **Multimedia**: Imágenes, audio y texto en cada tarjeta
- **Multilingüe**: Soporte para español, inglés y francés
- **Códigos RFID**: Simulación de códigos únicos para cada tarjeta
- **Categorización**: Organizadas por comida, animales, objetos, acciones, emociones y colores
- **Niveles de dificultad**: Sistema de progresión adaptativa

### 📚 **Lecciones Personalizadas**
- **Tipos de lección**: Diarias, refuerzo y avanzadas
- **Seguimiento de progreso**: Monitoreo en tiempo real del avance
- **Duración estimada**: Tiempo aproximado para cada lección
- **Adaptabilidad**: Contenido que se ajusta al nivel del usuario

### 👥 **Gestión de Usuarios**
- **Roles diferenciados**: Usuario, cuidador, terapeuta y administrador
- **Perfiles personalizables**: Configuración individual de preferencias
- **Seguimiento de actividad**: Historial detallado de uso
- **Estadísticas**: Métricas de progreso y rendimiento

### 🔧 **Panel de Administración**
- **Gestión completa**: Usuarios, tarjetas, lecciones y configuración
- **Estadísticas del sistema**: Métricas globales de uso
- **Configuración de seguridad**: Controles de acceso y privacidad
- **Importación/exportación**: Gestión de datos del sistema

## 🚀 Instalación y Uso

### **Requisitos del Sistema**
- PHP 7.4 o superior
- Servidor web (Apache/Nginx) o PHP built-in server
- Navegador web moderno con soporte para CSS3 y JavaScript ES6

### **Instalación Rápida**

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/kevinz-08/duoplus.git
   cd duoplus
   ```

2. **Iniciar el servidor**
   ```bash
   cd public
   php -S localhost:8000
   ```

3. **Acceder a la aplicación**
   - Abrir navegador en: `http://localhost:8000`
   - Usar cuentas de demostración o crear nueva cuenta

### **Cuentas de Demostración**

| Usuario | Email | Contraseña | Rol |
|---------|-------|------------|-----|
| Administrador | admin@duoplus.com | password | Admin |
| María García | maria@example.com | password | Usuario |
| John Smith | john@example.com | password | Usuario |

## 🎯 Funcionalidades Detalladas

### **Página de Inicio**
- Presentación de la plataforma
- Tarjetas y lecciones destacadas
- Métodos de comunicación (visual, auditivo, táctil)
- Estadísticas del sistema
- Acceso rápido a funciones principales

### **Panel de Usuario**
- Resumen personalizado del progreso
- Lecciones diarias recomendadas
- Tarjetas más utilizadas
- Actividad reciente
- Accesos rápidos a funciones

### **Gestión de Tarjetas**
- Vista de cuadrícula con filtros
- Búsqueda por categoría y dificultad
- Detalles completos de cada tarjeta
- Traducciones multilingües
- Estadísticas de uso
- Modal de detalles interactivo

### **Sistema de Lecciones**
- Lecciones organizadas por tipo
- Filtros de dificultad y categoría
- Progreso visual con barras
- Modal de detalles y progreso
- Sistema de pausa y reanudación

### **Perfil de Usuario**
- Información personal editable
- Preferencias de tema y notificaciones
- Configuración de accesibilidad
- Historial de actividad
- Estadísticas personales

### **Panel de Administración**
- Gestión de usuarios con tabla completa
- Administración de tarjetas con vista de cuadrícula
- Control de lecciones y progreso
- Configuración del sistema
- Configuración de seguridad
- Importación/exportación de datos

## 🎨 Sistema de Temas

### **Modo Claro**
- Colores suaves y profesionales
- Alto contraste para legibilidad
- Diseño limpio y minimalista
- Optimizado para uso diurno

### **Modo Oscuro**
- Colores oscuros para reducir fatiga visual
- Contraste optimizado para lectura
- Diseño elegante y moderno
- Ideal para uso nocturno

### **Modo Automático**
- Detección automática de preferencias del sistema
- Cambio dinámico según la hora del día
- Personalización basada en preferencias del usuario

## ♿ Características de Accesibilidad

### **Navegación por Teclado**
- Soporte completo para navegación con Tab
- Atajos de teclado para funciones principales
- Indicadores visuales de foco
- Navegación secuencial lógica

### **Lectores de Pantalla**
- Etiquetas ARIA apropiadas
- Texto alternativo para imágenes
- Estructura semántica correcta
- Descripciones de contexto

### **Alto Contraste**
- Modo de alto contraste disponible
- Colores optimizados para visibilidad
- Bordes definidos para elementos
- Texto legible en todos los fondos

### **Reducción de Movimiento**
- Respeta preferencias de movimiento reducido
- Animaciones opcionales
- Transiciones suaves pero no intrusivas
- Controles de velocidad de animación

## 🔧 Configuración Avanzada

### **Variables de Entorno**
```php
// Configuración de la aplicación
define('APP_NAME', 'DuoPlus');
define('APP_VERSION', '2.0.0');
define('APP_DEBUG', true);

// Configuración de base de datos
$config = [
    'database' => [
        'host' => 'localhost',
        'name' => 'duoplus',
        'user' => 'root',
        'pass' => ''
    ],
    'app' => [
        'url' => 'http://localhost:8000',
        'timezone' => 'America/Bogota',
        'locale' => 'es'
    ]
];
```

### **Personalización de Temas**
```css
:root {
    /* Colores del tema claro */
    --bg-primary: #ffffff;
    --text-primary: #1e293b;
    --accent-primary: #3b82f6;
    /* ... más variables */
}

[data-theme="dark"] {
    /* Colores del tema oscuro */
    --bg-primary: #0f172a;
    --text-primary: #f1f5f9;
    --accent-primary: #60a5fa;
    /* ... más variables */
}
```

## 📊 API Endpoints

### **Autenticación**
- `POST /api/login` - Iniciar sesión
- `POST /api/logout` - Cerrar sesión

### **Tarjetas**
- `GET /api/cards` - Obtener todas las tarjetas
- `GET /api/cards/{id}` - Obtener tarjeta específica

### **Lecciones**
- `GET /api/lessons` - Obtener todas las lecciones
- `GET /api/lessons/{id}` - Obtener lección específica

### **Progreso**
- `GET /api/progress` - Obtener progreso del usuario

## 🛠️ Desarrollo

### **Estructura del Proyecto**
```
DuoPlus/
├── public/                 # Archivos públicos
│   ├── index.php          # Punto de entrada principal
│   ├── .htaccess          # Configuración de Apache
│   └── web.config         # Configuración de IIS
├── templates/             # Plantillas HTML
│   ├── layout.php         # Layout principal
│   ├── home.php           # Página de inicio
│   ├── dashboard.php      # Panel de usuario
│   ├── cards.php          # Gestión de tarjetas
│   ├── lessons.php        # Gestión de lecciones
│   ├── login.php          # Página de login
│   ├── register.php       # Página de registro
│   ├── profile.php        # Perfil de usuario
│   └── admin.php          # Panel de administración
├── data.php               # Datos de la aplicación
├── functions.php          # Funciones auxiliares
└── README.md              # Este archivo
```

### **Tecnologías Utilizadas**
- **Backend**: PHP 7.4+ con arquitectura MVC simplificada
- **Frontend**: HTML5, CSS3, JavaScript ES6
- **Estilos**: CSS personalizado con variables CSS
- **Iconos**: Font Awesome 6.4.0
- **Fuentes**: Inter (Google Fonts)
- **Responsive**: CSS Grid y Flexbox

### **Patrones de Diseño**
- **MVC**: Separación de lógica, datos y presentación
- **Repository**: Abstracción de acceso a datos
- **Strategy**: Diferentes métodos de comunicación
- **Observer**: Sistema de notificaciones
- **Factory**: Creación de objetos de interfaz

## 🚀 Despliegue

### **Despliegue Local**
```bash
# Clonar repositorio
git clone https://github.com/tu-usuario/duoplus.git
cd duoplus

# Iniciar servidor
cd public
php -S localhost:8000
```

### **Despliegue en Producción**
1. Configurar servidor web (Apache/Nginx)
2. Configurar PHP con extensiones necesarias
3. Configurar base de datos MySQL/PostgreSQL
4. Configurar SSL/TLS
5. Configurar variables de entorno
6. Desplegar archivos en directorio web

## 🤝 Contribución

### **Cómo Contribuir**
1. Fork del repositorio
2. Crear rama para nueva funcionalidad
3. Realizar cambios y pruebas
4. Crear pull request con descripción detallada

### **Estándares de Código**
- Código limpio y bien documentado
- Comentarios en español
- Nombres de variables descriptivos
- Indentación consistente (4 espacios)
- Validación de entrada de datos

## 📝 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 📞 Soporte

Para soporte técnico o consultas:
- **Email**: soporte@duoplus.com
- **Documentación**: [docs.duoplus.com](https://docs.duoplus.com)
- **Issues**: [GitHub Issues](https://github.com/tu-usuario/duoplus/issues)

## 🎯 Roadmap

### **Versión 2.1**
- [ ] Integración con base de datos real
- [ ] Sistema de autenticación robusto
- [ ] API REST completa
- [ ] Tests automatizados

### **Versión 2.2**
- [ ] Aplicación móvil nativa
- [ ] Sincronización en tiempo real
- [ ] Análisis avanzado de progreso
- [ ] Integración con dispositivos IoT

### **Versión 3.0**
- [ ] Inteligencia artificial para personalización
- [ ] Realidad aumentada para tarjetas
- [ ] Integración con sistemas de salud
- [ ] Plataforma multi-tenant

---

**DuoPlus** - Transformando la comunicación, una tarjeta a la vez. 🎯