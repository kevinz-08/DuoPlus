# 🎯 DuoPlus - Instrucciones de Uso

## 🚀 Inicio Rápido

### **Opción 1: Servidor de Desarrollo (Recomendado)**

#### En Windows:
1. **Doble clic en `start.bat`** o ejecutar en terminal:
   ```cmd
   start.bat
   ```

#### En Linux/Mac:
1. **Ejecutar en terminal:**
   ```bash
   ./start.sh
   ```

2. **Abrir navegador en:** `http://localhost:8000`

### **Opción 2: Docker (Producción)**

1. **Construir y ejecutar:**
   ```bash
   docker-compose -f docker-compose.duoplus.yml up -d
   ```

2. **Abrir navegador en:** `http://localhost:8001`

## 👥 Cuentas de Demostración

| Usuario | Email | Contraseña | Rol | Descripción |
|---------|-------|------------|-----|-------------|
| 👨‍💼 Administrador | admin@duoplus.com | password | Admin | Acceso completo al sistema |
| 👩‍🎓 María García | maria@example.com | password | Usuario | Usuario estándar |
| 👨‍🎓 John Smith | john@example.com | password | Usuario | Usuario estándar |

## 🎨 Características Principales

### **1. Modo Oscuro/Claro**
- **Cambiar tema:** Botón de luna/sol en la barra de navegación
- **Persistencia:** El tema se guarda automáticamente
- **Automático:** Detecta preferencias del sistema

### **2. Sistema de Tarjetas**
- **Explorar:** Navega por todas las tarjetas disponibles
- **Filtrar:** Por categoría y nivel de dificultad
- **Usar:** Haz clic en "Usar" para interactuar con la tarjeta
- **Detalles:** Botón de información para ver traducciones

### **3. Lecciones Personalizadas**
- **Diarias:** Lecciones recomendadas para cada día
- **Refuerzo:** Contenido de repaso y práctica
- **Progreso:** Barras de progreso visual
- **Comenzar:** Inicia cualquier lección disponible

### **4. Panel de Usuario**
- **Estadísticas:** Resumen de tu progreso
- **Actividad:** Historial de uso reciente
- **Recomendaciones:** Contenido sugerido
- **Accesos rápidos:** Navegación fácil

### **5. Perfil Personalizable**
- **Información:** Edita tu perfil personal
- **Preferencias:** Configura tema y notificaciones
- **Accesibilidad:** Opciones de accesibilidad
- **Idioma:** Selecciona tu idioma preferido

### **6. Panel de Administración**
- **Usuarios:** Gestiona todos los usuarios
- **Tarjetas:** Administra el contenido
- **Lecciones:** Controla las lecciones
- **Configuración:** Ajustes del sistema

## 🔧 Funcionalidades Técnicas

### **API REST**
- **Endpoint:** `http://localhost:8000/api_demo.html`
- **Métodos:** GET, POST para todas las operaciones
- **Autenticación:** Sistema de login/logout
- **Respuestas:** JSON estructurado

### **Accesibilidad**
- **Navegación por teclado:** Tab para navegar
- **Lectores de pantalla:** Etiquetas ARIA
- **Alto contraste:** Modo disponible
- **Reducción de movimiento:** Respeta preferencias

### **Responsive Design**
- **Móvil:** Optimizado para pantallas pequeñas
- **Tablet:** Diseño adaptativo
- **Desktop:** Experiencia completa
- **Touch:** Soporte para dispositivos táctiles

## 📱 Navegación

### **Barra de Navegación**
- **Inicio:** Página principal con resumen
- **Panel:** Dashboard personalizado
- **Tarjetas:** Gestión de tarjetas
- **Lecciones:** Sistema de lecciones
- **Perfil:** Configuración personal
- **Admin:** Panel de administración (solo admin)

### **Atajos de Teclado**
- **Tab:** Navegar entre elementos
- **Enter:** Activar botones/enlaces
- **Escape:** Cerrar modales
- **Ctrl+S:** Guardar formularios

## 🎯 Casos de Uso

### **Para Usuarios**
1. **Iniciar sesión** con tu cuenta
2. **Explorar tarjetas** por categoría
3. **Completar lecciones** diarias
4. **Revisar progreso** en el panel
5. **Personalizar perfil** según necesidades

### **Para Cuidadores**
1. **Acceder como cuidador** o administrador
2. **Monitorear progreso** del usuario
3. **Configurar preferencias** de accesibilidad
4. **Gestionar contenido** personalizado
5. **Revisar estadísticas** de uso

### **Para Terapeutas**
1. **Acceso administrativo** completo
2. **Crear contenido** personalizado
3. **Analizar progreso** de usuarios
4. **Configurar lecciones** específicas
5. **Exportar datos** para análisis

## 🛠️ Solución de Problemas

### **Servidor no inicia**
- **Verificar PHP:** `php --version`
- **Puerto ocupado:** Cambiar puerto en start.bat/sh
- **Permisos:** Ejecutar como administrador

### **Página no carga**
- **URL correcta:** `http://localhost:8000`
- **Servidor activo:** Verificar en terminal
- **Firewall:** Permitir conexiones locales

### **Errores de API**
- **Consola del navegador:** F12 para ver errores
- **Logs del servidor:** Revisar terminal
- **Datos de prueba:** Usar cuentas de demostración

### **Problemas de tema**
- **Limpiar caché:** Ctrl+F5 para recargar
- **Cookies:** Limpiar cookies del sitio
- **Navegador:** Probar en modo incógnito

## 📊 Monitoreo

### **Logs del Sistema**
- **Servidor:** Terminal donde se ejecuta
- **Navegador:** Consola de desarrollador (F12)
- **Errores:** Revisar mensajes de error

### **Métricas Disponibles**
- **Usuarios activos:** Panel de administración
- **Tarjetas usadas:** Estadísticas de uso
- **Lecciones completadas:** Progreso individual
- **Tiempo de sesión:** Duración de uso

## 🔒 Seguridad

### **Autenticación**
- **Sesiones seguras:** Sistema de login robusto
- **Contraseñas:** Validación de seguridad
- **Timeouts:** Sesiones expiran automáticamente

### **Datos**
- **Validación:** Entrada de datos segura
- **Sanitización:** Prevención de inyecciones
- **Cifrado:** Datos sensibles protegidos

## 📞 Soporte

### **Documentación**
- **README.md:** Documentación técnica completa
- **API Demo:** `http://localhost:8000/api_demo.html`
- **Código fuente:** Comentarios en el código

### **Contacto**
- **Issues:** GitHub Issues para reportar problemas
- **Email:** soporte@duoplus.com
- **Documentación:** docs.duoplus.com

## 🎉 ¡Disfruta usando DuoPlus!

Esta plataforma está diseñada para ser intuitiva y accesible. Si tienes alguna pregunta o necesitas ayuda, no dudes en consultar esta documentación o contactar al equipo de soporte.

**¡Transformando la comunicación, una tarjeta a la vez!** 🎯
