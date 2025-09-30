<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Card;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get card IDs by category
        $comidaCards = Card::where('category', 'comida')->pluck('id')->toArray();
        $animalesCards = Card::where('category', 'animales')->pluck('id')->toArray();
        $objetosCards = Card::where('category', 'objetos')->pluck('id')->toArray();
        $accionesCards = Card::where('category', 'acciones')->pluck('id')->toArray();
        $emocionesCards = Card::where('category', 'emociones')->pluck('id')->toArray();
        $coloresCards = Card::where('category', 'colores')->pluck('id')->toArray();
        $numerosCards = Card::where('category', 'numeros')->pluck('id')->toArray();

        $lessons = [
            // Lecciones diarias
            [
                'title' => 'Lección Diaria - Comida Básica',
                'description' => 'Aprende palabras básicas sobre comida',
                'card_ids' => array_slice($comidaCards, 0, 3),
                'type' => 'daily',
                'difficulty_level' => 1,
                'estimated_duration' => 10,
                'instructions' => [
                    'es' => 'Toca cada tarjeta para escuchar la palabra y ver la imagen.',
                    'en' => 'Touch each card to hear the word and see the image.',
                    'fr' => 'Touchez chaque carte pour entendre le mot et voir l\'image.',
                ],
            ],
            [
                'title' => 'Lección Diaria - Animales',
                'description' => 'Conoce los animales más comunes',
                'card_ids' => $animalesCards,
                'type' => 'daily',
                'difficulty_level' => 1,
                'estimated_duration' => 8,
                'instructions' => [
                    'es' => 'Identifica cada animal y repite su nombre.',
                    'en' => 'Identify each animal and repeat its name.',
                    'fr' => 'Identifiez chaque animal et répétez son nom.',
                ],
            ],
            [
                'title' => 'Lección Diaria - Colores',
                'description' => 'Aprende los colores básicos',
                'card_ids' => $coloresCards,
                'type' => 'daily',
                'difficulty_level' => 1,
                'estimated_duration' => 6,
                'instructions' => [
                    'es' => 'Asocia cada color con su nombre.',
                    'en' => 'Associate each color with its name.',
                    'fr' => 'Associez chaque couleur à son nom.',
                ],
            ],
            [
                'title' => 'Lección Diaria - Números',
                'description' => 'Cuenta del 1 al 2',
                'card_ids' => $numerosCards,
                'type' => 'daily',
                'difficulty_level' => 1,
                'estimated_duration' => 5,
                'instructions' => [
                    'es' => 'Cuenta los números en orden.',
                    'en' => 'Count the numbers in order.',
                    'fr' => 'Comptez les nombres dans l\'ordre.',
                ],
            ],

            // Lecciones de refuerzo
            [
                'title' => 'Refuerzo - Objetos del Hogar',
                'description' => 'Practica con objetos que encuentras en casa',
                'card_ids' => $objetosCards,
                'type' => 'reinforcement',
                'difficulty_level' => 2,
                'estimated_duration' => 12,
                'instructions' => [
                    'es' => 'Relaciona cada objeto con su uso en el hogar.',
                    'en' => 'Relate each object to its use in the home.',
                    'fr' => 'Reliez chaque objet à son utilisation à la maison.',
                ],
            ],
            [
                'title' => 'Refuerzo - Emociones',
                'description' => 'Expresa cómo te sientes',
                'card_ids' => $emocionesCards,
                'type' => 'reinforcement',
                'difficulty_level' => 2,
                'estimated_duration' => 10,
                'instructions' => [
                    'es' => 'Identifica cada emoción y cuándo la sientes.',
                    'en' => 'Identify each emotion and when you feel it.',
                    'fr' => 'Identifiez chaque émotion et quand vous la ressentez.',
                ],
            ],
            [
                'title' => 'Refuerzo - Acciones Diarias',
                'description' => 'Aprende acciones que haces todos los días',
                'card_ids' => $accionesCards,
                'type' => 'reinforcement',
                'difficulty_level' => 2,
                'estimated_duration' => 8,
                'instructions' => [
                    'es' => 'Imita cada acción mientras dices la palabra.',
                    'en' => 'Imitate each action while saying the word.',
                    'fr' => 'Imitez chaque action en disant le mot.',
                ],
            ],

            // Lecciones personalizadas
            [
                'title' => 'Mi Primera Lección',
                'description' => 'Una lección fácil para comenzar',
                'card_ids' => array_merge(
                    array_slice($comidaCards, 0, 2),
                    array_slice($animalesCards, 0, 2)
                ),
                'type' => 'custom',
                'difficulty_level' => 1,
                'estimated_duration' => 15,
                'instructions' => [
                    'es' => 'Esta es tu primera lección. Tómate tu tiempo.',
                    'en' => 'This is your first lesson. Take your time.',
                    'fr' => 'C\'est votre première leçon. Prenez votre temps.',
                ],
            ],
            [
                'title' => 'Lección Avanzada',
                'description' => 'Para usuarios con más experiencia',
                'card_ids' => array_merge(
                    $comidaCards,
                    $animalesCards,
                    $objetosCards
                ),
                'type' => 'custom',
                'difficulty_level' => 3,
                'estimated_duration' => 20,
                'instructions' => [
                    'es' => 'Completa todas las tarjetas en el menor tiempo posible.',
                    'en' => 'Complete all cards in the shortest time possible.',
                    'fr' => 'Complétez toutes les cartes dans le temps le plus court possible.',
                ],
            ],
        ];

        foreach ($lessons as $lessonData) {
            Lesson::create($lessonData);
        }
    }
}
