<?php
/**
 * Datos de la aplicacion DuoPlus
 */

// Base de datos simulada
$users = [
    [
        'id' => 1,
        'name' => 'Administrador',
        'email' => 'admin@duoplus.com',
        'role' => 'admin',
        'preferred_language' => 'es',
        'avatar' => '👨‍💼',
        'created_at' => '2024-01-01 00:00:00'
    ],
    [
        'id' => 2,
        'name' => 'María García',
        'email' => 'maria@example.com',
        'role' => 'user',
        'preferred_language' => 'es',
        'avatar' => '👩‍🎓',
        'created_at' => '2024-01-15 10:30:00'
    ],
    [
        'id' => 3,
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'role' => 'user',
        'preferred_language' => 'en',
        'avatar' => '👨‍🎓',
        'created_at' => '2024-01-20 14:15:00'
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
        'image_url' => 'https://via.placeholder.com/200x200/FF6B6B/FFFFFF?text=🍎',
        'translations' => [
            'es' => ['phrase' => 'Manzana', 'audio' => 'audio/apple_es.mp3'],
            'en' => ['phrase' => 'Apple', 'audio' => 'audio/apple_en.mp3'],
            'fr' => ['phrase' => 'Pomme', 'audio' => 'audio/apple_fr.mp3']
        ],
        'usage_count' => 45,
        'created_at' => '2024-01-01 00:00:00'
    ],
    [
        'id' => 2,
        'title' => 'Perro',
        'description' => 'Animal doméstico que ladra',
        'category' => 'animales',
        'difficulty_level' => 1,
        'interaction_method' => 'visual',
        'rfid_code' => 'RFID_DOG_002',
        'image_url' => 'https://via.placeholder.com/200x200/4ECDC4/FFFFFF?text=🐶',
        'translations' => [
            'es' => ['phrase' => 'Perro', 'audio' => 'audio/dog_es.mp3'],
            'en' => ['phrase' => 'Dog', 'audio' => 'audio/dog_en.mp3'],
            'fr' => ['phrase' => 'Chien', 'audio' => 'audio/dog_fr.mp3']
        ],
        'usage_count' => 32,
        'created_at' => '2024-01-02 00:00:00'
    ],
    [
        'id' => 3,
        'title' => 'Casa',
        'description' => 'Lugar donde vivimos',
        'category' => 'objetos',
        'difficulty_level' => 1,
        'interaction_method' => 'visual',
        'rfid_code' => 'RFID_HOUSE_003',
        'image_url' => 'https://via.placeholder.com/200x200/45B7D1/FFFFFF?text=🏠',
        'translations' => [
            'es' => ['phrase' => 'Casa', 'audio' => 'audio/house_es.mp3'],
            'en' => ['phrase' => 'House', 'audio' => 'audio/house_en.mp3'],
            'fr' => ['phrase' => 'Maison', 'audio' => 'audio/house_fr.mp3']
        ],
        'usage_count' => 28,
        'created_at' => '2024-01-03 00:00:00'
    ],
    [
        'id' => 4,
        'title' => 'Comer',
        'description' => 'Acción de ingerir alimentos',
        'category' => 'acciones',
        'difficulty_level' => 2,
        'interaction_method' => 'visual',
        'rfid_code' => 'RFID_EAT_004',
        'image_url' => 'https://via.placeholder.com/200x200/96CEB4/FFFFFF?text=🍽️',
        'translations' => [
            'es' => ['phrase' => 'Comer', 'audio' => 'audio/eat_es.mp3'],
            'en' => ['phrase' => 'Eat', 'audio' => 'audio/eat_en.mp3'],
            'fr' => ['phrase' => 'Manger', 'audio' => 'audio/eat_fr.mp3']
        ],
        'usage_count' => 19,
        'created_at' => '2024-01-04 00:00:00'
    ],
    [
        'id' => 5,
        'title' => 'Feliz',
        'description' => 'Sentimiento de alegría',
        'category' => 'emociones',
        'difficulty_level' => 2,
        'interaction_method' => 'visual',
        'rfid_code' => 'RFID_HAPPY_005',
        'image_url' => 'https://via.placeholder.com/200x200/FFEAA7/FFFFFF?text=😊',
        'translations' => [
            'es' => ['phrase' => 'Feliz', 'audio' => 'audio/happy_es.mp3'],
            'en' => ['phrase' => 'Happy', 'audio' => 'audio/happy_en.mp3'],
            'fr' => ['phrase' => 'Heureux', 'audio' => 'audio/happy_fr.mp3']
        ],
        'usage_count' => 23,
        'created_at' => '2024-01-05 00:00:00'
    ],
    [
        'id' => 6,
        'title' => 'Rojo',
        'description' => 'Color primario',
        'category' => 'colores',
        'difficulty_level' => 1,
        'interaction_method' => 'visual',
        'rfid_code' => 'RFID_RED_006',
        'image_url' => 'https://via.placeholder.com/200x200/FF0000/FFFFFF?text=🔴',
        'translations' => [
            'es' => ['phrase' => 'Rojo', 'audio' => 'audio/red_es.mp3'],
            'en' => ['phrase' => 'Red', 'audio' => 'audio/red_en.mp3'],
            'fr' => ['phrase' => 'Rouge', 'audio' => 'audio/red_fr.mp3']
        ],
        'usage_count' => 15,
        'created_at' => '2024-01-06 00:00:00'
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
        'card_ids' => [1],
        'completion_rate' => 85,
        'created_at' => '2024-01-01 00:00:00'
    ],
    [
        'id' => 2,
        'title' => 'Lección Diaria - Animales',
        'description' => 'Conoce los animales más comunes',
        'type' => 'daily',
        'difficulty_level' => 1,
        'estimated_duration' => 8,
        'card_ids' => [2],
        'completion_rate' => 92,
        'created_at' => '2024-01-02 00:00:00'
    ],
    [
        'id' => 3,
        'title' => 'Refuerzo - Emociones',
        'description' => 'Expresa cómo te sientes',
        'type' => 'reinforcement',
        'difficulty_level' => 2,
        'estimated_duration' => 12,
        'card_ids' => [5],
        'completion_rate' => 78,
        'created_at' => '2024-01-03 00:00:00'
    ]
];
?>
