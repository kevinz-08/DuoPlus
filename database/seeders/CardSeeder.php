<?php

namespace Database\Seeders;

use App\Models\Card;
use Illuminate\Database\Seeder;

class CardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cards = [
            // Comida
            [
                'title' => 'Manzana',
                'description' => 'Fruta roja y dulce',
                'rfid_code' => 'RFID_APPLE_001',
                'interaction_method' => 'visual',
                'category' => 'comida',
                'difficulty_level' => 1,
                'translations' => [
                    'es' => [
                        'phrase' => 'Manzana',
                        'audio' => 'cards/audio/apple_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Apple',
                        'audio' => 'cards/audio/apple_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Pomme',
                        'audio' => 'cards/audio/apple_fr.mp3',
                    ],
                ],
            ],
            [
                'title' => 'Pan',
                'description' => 'Alimento básico hecho de harina',
                'rfid_code' => 'RFID_BREAD_002',
                'interaction_method' => 'visual',
                'category' => 'comida',
                'difficulty_level' => 1,
                'translations' => [
                    'es' => [
                        'phrase' => 'Pan',
                        'audio' => 'cards/audio/bread_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Bread',
                        'audio' => 'cards/audio/bread_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Pain',
                        'audio' => 'cards/audio/bread_fr.mp3',
                    ],
                ],
            ],
            [
                'title' => 'Agua',
                'description' => 'Líquido transparente para beber',
                'rfid_code' => 'RFID_WATER_003',
                'interaction_method' => 'visual',
                'category' => 'comida',
                'difficulty_level' => 1,
                'translations' => [
                    'es' => [
                        'phrase' => 'Agua',
                        'audio' => 'cards/audio/water_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Water',
                        'audio' => 'cards/audio/water_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Eau',
                        'audio' => 'cards/audio/water_fr.mp3',
                    ],
                ],
            ],

            // Animales
            [
                'title' => 'Perro',
                'description' => 'Animal doméstico que ladra',
                'rfid_code' => 'RFID_DOG_004',
                'interaction_method' => 'visual',
                'category' => 'animales',
                'difficulty_level' => 1,
                'translations' => [
                    'es' => [
                        'phrase' => 'Perro',
                        'audio' => 'cards/audio/dog_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Dog',
                        'audio' => 'cards/audio/dog_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Chien',
                        'audio' => 'cards/audio/dog_fr.mp3',
                    ],
                ],
            ],
            [
                'title' => 'Gato',
                'description' => 'Animal doméstico que maúlla',
                'rfid_code' => 'RFID_CAT_005',
                'interaction_method' => 'visual',
                'category' => 'animales',
                'difficulty_level' => 1,
                'translations' => [
                    'es' => [
                        'phrase' => 'Gato',
                        'audio' => 'cards/audio/cat_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Cat',
                        'audio' => 'cards/audio/cat_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Chat',
                        'audio' => 'cards/audio/cat_fr.mp3',
                    ],
                ],
            ],

            // Objetos
            [
                'title' => 'Casa',
                'description' => 'Lugar donde vivimos',
                'rfid_code' => 'RFID_HOUSE_006',
                'interaction_method' => 'visual',
                'category' => 'objetos',
                'difficulty_level' => 1,
                'translations' => [
                    'es' => [
                        'phrase' => 'Casa',
                        'audio' => 'cards/audio/house_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'House',
                        'audio' => 'cards/audio/house_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Maison',
                        'audio' => 'cards/audio/house_fr.mp3',
                    ],
                ],
            ],
            [
                'title' => 'Coche',
                'description' => 'Vehículo para transportarse',
                'rfid_code' => 'RFID_CAR_007',
                'interaction_method' => 'visual',
                'category' => 'objetos',
                'difficulty_level' => 2,
                'translations' => [
                    'es' => [
                        'phrase' => 'Coche',
                        'audio' => 'cards/audio/car_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Car',
                        'audio' => 'cards/audio/car_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Voiture',
                        'audio' => 'cards/audio/car_fr.mp3',
                    ],
                ],
            ],

            // Acciones
            [
                'title' => 'Comer',
                'description' => 'Acción de ingerir alimentos',
                'rfid_code' => 'RFID_EAT_008',
                'interaction_method' => 'visual',
                'category' => 'acciones',
                'difficulty_level' => 2,
                'translations' => [
                    'es' => [
                        'phrase' => 'Comer',
                        'audio' => 'cards/audio/eat_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Eat',
                        'audio' => 'cards/audio/eat_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Manger',
                        'audio' => 'cards/audio/eat_fr.mp3',
                    ],
                ],
            ],
            [
                'title' => 'Dormir',
                'description' => 'Acción de descansar',
                'rfid_code' => 'RFID_SLEEP_009',
                'interaction_method' => 'visual',
                'category' => 'acciones',
                'difficulty_level' => 2,
                'translations' => [
                    'es' => [
                        'phrase' => 'Dormir',
                        'audio' => 'cards/audio/sleep_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Sleep',
                        'audio' => 'cards/audio/sleep_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Dormir',
                        'audio' => 'cards/audio/sleep_fr.mp3',
                    ],
                ],
            ],

            // Emociones
            [
                'title' => 'Feliz',
                'description' => 'Sentimiento de alegría',
                'rfid_code' => 'RFID_HAPPY_010',
                'interaction_method' => 'visual',
                'category' => 'emociones',
                'difficulty_level' => 2,
                'translations' => [
                    'es' => [
                        'phrase' => 'Feliz',
                        'audio' => 'cards/audio/happy_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Happy',
                        'audio' => 'cards/audio/happy_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Heureux',
                        'audio' => 'cards/audio/happy_fr.mp3',
                    ],
                ],
            ],
            [
                'title' => 'Triste',
                'description' => 'Sentimiento de pena',
                'rfid_code' => 'RFID_SAD_011',
                'interaction_method' => 'visual',
                'category' => 'emociones',
                'difficulty_level' => 2,
                'translations' => [
                    'es' => [
                        'phrase' => 'Triste',
                        'audio' => 'cards/audio/sad_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Sad',
                        'audio' => 'cards/audio/sad_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Triste',
                        'audio' => 'cards/audio/sad_fr.mp3',
                    ],
                ],
            ],

            // Colores
            [
                'title' => 'Rojo',
                'description' => 'Color primario',
                'rfid_code' => 'RFID_RED_012',
                'interaction_method' => 'visual',
                'category' => 'colores',
                'difficulty_level' => 1,
                'translations' => [
                    'es' => [
                        'phrase' => 'Rojo',
                        'audio' => 'cards/audio/red_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Red',
                        'audio' => 'cards/audio/red_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Rouge',
                        'audio' => 'cards/audio/red_fr.mp3',
                    ],
                ],
            ],
            [
                'title' => 'Azul',
                'description' => 'Color primario',
                'rfid_code' => 'RFID_BLUE_013',
                'interaction_method' => 'visual',
                'category' => 'colores',
                'difficulty_level' => 1,
                'translations' => [
                    'es' => [
                        'phrase' => 'Azul',
                        'audio' => 'cards/audio/blue_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Blue',
                        'audio' => 'cards/audio/blue_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Bleu',
                        'audio' => 'cards/audio/blue_fr.mp3',
                    ],
                ],
            ],

            // Números
            [
                'title' => 'Uno',
                'description' => 'Número 1',
                'rfid_code' => 'RFID_ONE_014',
                'interaction_method' => 'visual',
                'category' => 'numeros',
                'difficulty_level' => 1,
                'translations' => [
                    'es' => [
                        'phrase' => 'Uno',
                        'audio' => 'cards/audio/one_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'One',
                        'audio' => 'cards/audio/one_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Un',
                        'audio' => 'cards/audio/one_fr.mp3',
                    ],
                ],
            ],
            [
                'title' => 'Dos',
                'description' => 'Número 2',
                'rfid_code' => 'RFID_TWO_015',
                'interaction_method' => 'visual',
                'category' => 'numeros',
                'difficulty_level' => 1,
                'translations' => [
                    'es' => [
                        'phrase' => 'Dos',
                        'audio' => 'cards/audio/two_es.mp3',
                    ],
                    'en' => [
                        'phrase' => 'Two',
                        'audio' => 'cards/audio/two_en.mp3',
                    ],
                    'fr' => [
                        'phrase' => 'Deux',
                        'audio' => 'cards/audio/two_fr.mp3',
                    ],
                ],
            ],
        ];

        foreach ($cards as $cardData) {
            Card::create($cardData);
        }
    }
}
