<?php
/**
 * DuoPlus - Plataforma de Comunicación y Aprendizaje
 * Versión de demostración sin dependencias externas
 */

// Configuración básica
define('APP_NAME', 'DuoPlus');
define('APP_VERSION', '1.0.0');

// Simulación de base de datos en memoria
$users = [
    [
        'id' => 1,
        'name' => 'Administrador',
        'email' => 'admin@duoplus.com',
        'role' => 'admin',
        'preferred_language' => 'es'
    ],
    [
        'id' => 2,
        'name' => 'María García',
        'email' => 'maria@example.com',
        'role' => 'user',
        'preferred_language' => 'es'
    ]
];

$cards = [
    [
        'id' => 1,
        'title' => 'Manzana',
        'description' => 'Fruta roja y dulce',
        'category' => 'comida',
        'difficulty_level' => 1,
        'interaction_method' => 'visual',
        'rfid_code' => 'RFID_APPLE_001',
        'translations' => [
            'es' => ['phrase' => 'Manzana', 'audio' => 'audio/apple_es.mp3'],
            'en' => ['phrase' => 'Apple', 'audio' => 'audio/apple_en.mp3'],
            'fr' => ['phrase' => 'Pomme', 'audio' => 'audio/apple_fr.mp3']
        ]
    ],
    [
        'id' => 2,
        'title' => 'Perro',
        'description' => 'Animal doméstico que ladra',
        'category' => 'animales',
        'difficulty_level' => 1,
        'interaction_method' => 'visual',
        'rfid_code' => 'RFID_DOG_002',
        'translations' => [
            'es' => ['phrase' => 'Perro', 'audio' => 'audio/dog_es.mp3'],
            'en' => ['phrase' => 'Dog', 'audio' => 'audio/dog_en.mp3'],
            'fr' => ['phrase' => 'Chien', 'audio' => 'audio/dog_fr.mp3']
        ]
    ],
    [
        'id' => 3,
        'title' => 'Casa',
        'description' => 'Lugar donde vivimos',
        'category' => 'objetos',
        'difficulty_level' => 1,
        'interaction_method' => 'visual',
        'rfid_code' => 'RFID_HOUSE_003',
        'translations' => [
            'es' => ['phrase' => 'Casa', 'audio' => 'audio/house_es.mp3'],
            'en' => ['phrase' => 'House', 'audio' => 'audio/house_en.mp3'],
            'fr' => ['phrase' => 'Maison', 'audio' => 'audio/house_fr.mp3']
        ]
    ]
];

$lessons = [
    [
        'id' => 1,
        'title' => 'Lección Diaria - Comida Básica',
        'description' => 'Aprende palabras básicas sobre comida',
        'type' => 'daily',
        'difficulty_level' => 1,
        'estimated_duration' => 10,
        'card_ids' => [1]
    ],
    [
        'id' => 2,
        'title' => 'Lección Diaria - Animales',
        'description' => 'Conoce los animales más comunes',
        'type' => 'daily',
        'difficulty_level' => 1,
        'estimated_duration' => 8,
        'card_ids' => [2]
    ]
];

// Función para obtener parámetros de URL
function getUrlParam($param) {
    return isset($_GET[$param]) ? $_GET[$param] : null;
}

// Función para renderizar JSON
function renderJson($data) {
    header('Content-Type: application/json');
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Función para renderizar HTML
function renderHtml($template, $data = []) {
    extract($data);
    include "templates/$template.php";
}

// Router simple
$action = getUrlParam('action') ?: 'home';
$method = $_SERVER['REQUEST_METHOD'];

// API Endpoints
if (strpos($_SERVER['REQUEST_URI'], '/api/') !== false) {
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'cards':
            if ($method === 'GET') {
                renderJson([
                    'success' => true,
                    'data' => $cards,
                    'message' => 'Tarjetas obtenidas exitosamente'
                ]);
            }
            break;
            
        case 'lessons':
            if ($method === 'GET') {
                renderJson([
                    'success' => true,
                    'data' => $lessons,
                    'message' => 'Lecciones obtenidas exitosamente'
                ]);
            }
            break;
            
        case 'login':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $email = $input['email'] ?? '';
                $password = $input['password'] ?? '';
                
                $user = array_filter($users, function($u) use ($email) {
                    return $u['email'] === $email;
                });
                
                if (!empty($user) && $password === 'password') {
                    renderJson([
                        'success' => true,
                        'data' => [
                            'user' => array_values($user)[0],
                            'token' => 'demo_token_' . time()
                        ],
                        'message' => 'Login exitoso'
                    ]);
                } else {
                    renderJson([
                        'success' => false,
                        'message' => 'Credenciales inválidas'
                    ], 401);
                }
            }
            break;
            
        default:
            renderJson([
                'success' => false,
                'message' => 'Endpoint no encontrado'
            ], 404);
    }
}

// Páginas web
switch ($action) {
    case 'home':
        renderHtml('home', ['cards' => $cards, 'lessons' => $lessons]);
        break;
        
    case 'dashboard':
        renderHtml('dashboard', ['user' => $users[1], 'cards' => $cards, 'lessons' => $lessons]);
        break;
        
    case 'cards':
        renderHtml('cards', ['cards' => $cards]);
        break;
        
    case 'lessons':
        renderHtml('lessons', ['lessons' => $lessons]);
        break;
        
    case 'login':
        renderHtml('login');
        break;
        
    case 'register':
        renderHtml('register');
        break;
        
    default:
        renderHtml('home', ['cards' => $cards, 'lessons' => $lessons]);
}
?>
