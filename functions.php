<?php
/**
 * Funciones de la aplicación DuoPlus
 */

// Función para obtener parámetros de URL
function getUrlParam($param) {
    return isset($_GET[$param]) ? $_GET[$param] : null;
}

// Función para renderizar JSON
function renderJson($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Función para renderizar HTML
function renderHtml($template, $data = []) {
    extract($data);
    include "templates/$template.php";
}

// Función para obtener usuario actual
function getCurrentUser() {
    if (isset($_SESSION['user_id'])) {
        global $users;
        foreach ($users as $user) {
            if ($user['id'] == $_SESSION['user_id']) {
                return $user;
            }
        }
    }
    return null;
}

// Función para autenticar usuario
function authenticateUser($email, $password) {
    global $users;
    foreach ($users as $user) {
        if ($user['email'] === $email && $password === 'password') {
            $_SESSION['user_id'] = $user['id'];
            return $user;
        }
    }
    return false;
}

// Función para cerrar sesión
function logoutUser() {
    unset($_SESSION['user_id']);
    session_destroy();
}

// Función para manejar peticiones API
function handleApiRequest($action, $method) {
    $endpoint = getUrlParam('endpoint') ?: $action;
    
    switch ($endpoint) {
        case 'login':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $email = $input['email'] ?? '';
                $password = $input['password'] ?? '';
                
                $user = authenticateUser($email, $password);
                
                if ($user) {
                    renderJson([
                        'success' => true,
                        'data' => [
                            'user' => $user,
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
            
        case 'logout':
            logoutUser();
            renderJson([
                'success' => true,
                'message' => 'Sesión cerrada exitosamente'
            ]);
            break;
            
        case 'cards':
            if ($method === 'GET') {
                global $cards;
                $id = getUrlParam('id');
                if ($id) {
                    $card = array_filter($cards, function($c) use ($id) {
                        return $c['id'] == $id;
                    });
                    if (!empty($card)) {
                        renderJson([
                            'success' => true,
                            'data' => array_values($card)[0],
                            'message' => 'Tarjeta obtenida exitosamente'
                        ]);
                    } else {
                        renderJson([
                            'success' => false,
                            'message' => 'Tarjeta no encontrada'
                        ], 404);
                    }
                } else {
                    renderJson([
                        'success' => true,
                        'data' => $cards,
                        'message' => 'Tarjetas obtenidas exitosamente'
                    ]);
                }
            }
            break;
            
        case 'lessons':
            if ($method === 'GET') {
                global $lessons;
                $id = getUrlParam('id');
                if ($id) {
                    $lesson = array_filter($lessons, function($l) use ($id) {
                        return $l['id'] == $id;
                    });
                    if (!empty($lesson)) {
                        renderJson([
                            'success' => true,
                            'data' => array_values($lesson)[0],
                            'message' => 'Lección obtenida exitosamente'
                        ]);
                    } else {
                        renderJson([
                            'success' => false,
                            'message' => 'Lección no encontrada'
                        ], 404);
                    }
                } else {
                    renderJson([
                        'success' => true,
                        'data' => $lessons,
                        'message' => 'Lecciones obtenidas exitosamente'
                    ]);
                }
            }
            break;
            
        case 'progress':
            $user = getCurrentUser();
            if ($user) {
                renderJson([
                    'success' => true,
                    'data' => [
                        'total_lessons' => 12,
                        'completed_lessons' => 8,
                        'in_progress_lessons' => 2,
                        'completion_rate' => 67,
                        'total_cards_used' => 156,
                        'recent_activity' => [
                            ['card' => 'Manzana', 'time' => '2 horas ago'],
                            ['card' => 'Perro', 'time' => '4 horas ago'],
                            ['lesson' => 'Comida Básica', 'time' => '1 día ago']
                        ]
                    ],
                    'message' => 'Progreso obtenido exitosamente'
                ]);
            } else {
                renderJson([
                    'success' => false,
                    'message' => 'Usuario no autenticado'
                ], 401);
            }
            break;
            
        default:
            renderJson([
                'success' => false,
                'message' => 'Endpoint no encontrado'
            ], 404);
    }
}

// Función para manejar peticiones web
function handleWebRequest($action) {
    switch ($action) {
        case 'home':
            global $cards, $lessons;
            renderHtml('home', [
                'cards' => array_slice($cards, 0, 6),
                'lessons' => array_slice($lessons, 0, 3),
                'user' => getCurrentUser()
            ]);
            break;
            
        case 'dashboard':
            $user = getCurrentUser();
            if (!$user) {
                header('Location: ?action=login');
                exit;
            }
            global $cards, $lessons;
            renderHtml('dashboard', [
                'user' => $user,
                'cards' => $cards,
                'lessons' => $lessons
            ]);
            break;
            
        case 'cards':
            global $cards;
            renderHtml('cards', [
                'cards' => $cards,
                'user' => getCurrentUser()
            ]);
            break;
            
        case 'lessons':
            global $lessons;
            renderHtml('lessons', [
                'lessons' => $lessons,
                'user' => getCurrentUser()
            ]);
            break;
            
        case 'login':
            renderHtml('login');
            break;
            
        case 'register':
            renderHtml('register');
            break;
            
        case 'profile':
            $user = getCurrentUser();
            if (!$user) {
                header('Location: ?action=login');
                exit;
            }
            renderHtml('profile', ['user' => $user]);
            break;
            
        case 'admin':
            $user = getCurrentUser();
            if (!$user || $user['role'] !== 'admin') {
                header('Location: ?action=login');
                exit;
            }
            global $users, $cards, $lessons;
            renderHtml('admin', [
                'user' => $user,
                'users' => $users,
                'cards' => $cards,
                'lessons' => $lessons
            ]);
            break;
            
        case 'logout':
            logoutUser();
            header('Location: ?action=home');
            exit;
            
        default:
            global $cards, $lessons;
            renderHtml('home', [
                'cards' => array_slice($cards, 0, 6),
                'lessons' => array_slice($lessons, 0, 3),
                'user' => getCurrentUser()
            ]);
    }
}
?>
