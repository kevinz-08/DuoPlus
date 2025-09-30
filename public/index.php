<?php
/**
 * DuoPlus - Plataforma Profesional de Comunicación y Aprendizaje
 * Sistema completo con modo oscuro y características profesionales
 */

// Configuración de la aplicación
define('APP_NAME', 'DuoPlus');
define('APP_VERSION', '2.0.0');
define('APP_DEBUG', true);

// Configuración de la base de datos (simulada)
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
    ],
    'theme' => [
        'default' => 'light',
        'available' => ['light', 'dark', 'auto']
    ]
];

// Sistema de sesiones
session_start();

// Función para obtener configuración
function config($key, $default = null) {
    global $config;
    $keys = explode('.', $key);
    $value = $config;
    
    foreach ($keys as $k) {
        if (isset($value[$k])) {
            $value = $value[$k];
        } else {
            return $default;
        }
    }
    
    return $value;
}

// Función para obtener el tema actual
function getCurrentTheme() {
    if (isset($_SESSION['theme'])) {
        return $_SESSION['theme'];
    }
    
    if (isset($_COOKIE['theme'])) {
        return $_COOKIE['theme'];
    }
    
    return config('theme.default', 'light');
}

// Función para cambiar tema
function setTheme($theme) {
    $_SESSION['theme'] = $theme;
    setcookie('theme', $theme, time() + (365 * 24 * 60 * 60), '/');
}

// Manejar cambio de tema
if (isset($_GET['theme'])) {
    $theme = $_GET['theme'];
    if (in_array($theme, config('theme.available'))) {
        setTheme($theme);
    }
    header('Location: ' . str_replace('&theme=' . $theme, '', $_SERVER['REQUEST_URI']));
    exit;
}

// Incluir datos y funciones
require_once 'data.php';
require_once 'functions.php';

// Router principal
$action = getUrlParam('action') ?: 'home';
$method = $_SERVER['REQUEST_METHOD'];

// API Endpoints
if (strpos($_SERVER['REQUEST_URI'], '/api/') !== false || getUrlParam('api')) {
    handleApiRequest($action, $method);
    exit;
}

// Páginas web
handleWebRequest($action);
?>