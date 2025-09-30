<?php

namespace App\Strategies;

use App\Models\Card;

class TactileCommunicationStrategy implements CommunicationStrategyInterface
{
    /**
     * Process tactile card interaction
     */
    public function processInteraction(Card $card, array $context = []): array
    {
        $language = $context['language'] ?? 'es';
        
        return [
            'method' => 'tactile',
            'card_id' => $card->id,
            'title' => $card->title,
            'phrase' => $card->getPhrase($language),
            'audio_url' => $card->getAudioPath($language) ? asset('storage/' . $card->getAudioPath($language)) : null,
            'interaction_type' => 'touch_feedback',
            'accessibility_features' => [
                'haptic_feedback' => true,
                'vibration_patterns' => $this->getVibrationPattern($card->category),
                'touch_gestures' => true,
                'braille_support' => true,
            ],
            'tactile_cues' => [
                'texture' => $this->getTextureForCategory($card->category),
                'shape' => $this->getShapeForCategory($card->category),
                'size' => $this->getSizeForDifficulty($card->difficulty_level),
            ],
            'gesture_commands' => [
                'tap' => 'play_audio',
                'double_tap' => 'repeat_phrase',
                'long_press' => 'show_details',
                'swipe_left' => 'next_card',
                'swipe_right' => 'previous_card',
            ],
            'haptic_patterns' => [
                'success' => [100, 50, 100],
                'error' => [200, 100, 200, 100, 200],
                'confirmation' => [150, 75, 150],
            ],
        ];
    }

    /**
     * Get the method name
     */
    public function getMethodName(): string
    {
        return 'tactile';
    }

    /**
     * Check if this strategy supports the given method
     */
    public function supports(string $method): bool
    {
        return $method === 'tactile';
    }

    /**
     * Get vibration pattern for category
     */
    private function getVibrationPattern(?string $category): array
    {
        $patternMap = [
            'comida' => [100, 50, 100, 50, 100],
            'animales' => [200, 100, 200],
            'objetos' => [150, 75, 150, 75, 150],
            'acciones' => [300, 150, 300],
            'emociones' => [100, 100, 100, 100],
            'lugares' => [250, 125, 250, 125, 250],
            'colores' => [75, 75, 75, 75, 75, 75],
            'numeros' => [50, 50, 50, 50, 50, 50, 50, 50, 50, 50],
        ];

        return $patternMap[$category] ?? [100, 50, 100];
    }

    /**
     * Get texture for category
     */
    private function getTextureForCategory(?string $category): string
    {
        $textureMap = [
            'comida' => 'smooth',
            'animales' => 'fuzzy',
            'objetos' => 'rough',
            'acciones' => 'bumpy',
            'emociones' => 'soft',
            'lugares' => 'textured',
            'colores' => 'smooth',
            'numeros' => 'raised',
        ];

        return $textureMap[$category] ?? 'smooth';
    }

    /**
     * Get shape for category
     */
    private function getShapeForCategory(?string $category): string
    {
        $shapeMap = [
            'comida' => 'circle',
            'animales' => 'oval',
            'objetos' => 'square',
            'acciones' => 'triangle',
            'emociones' => 'heart',
            'lugares' => 'rectangle',
            'colores' => 'diamond',
            'numeros' => 'hexagon',
        ];

        return $shapeMap[$category] ?? 'circle';
    }

    /**
     * Get size for difficulty level
     */
    private function getSizeForDifficulty(int $difficulty): string
    {
        $sizeMap = [
            1 => 'large',
            2 => 'large',
            3 => 'medium',
            4 => 'medium',
            5 => 'small',
        ];

        return $sizeMap[$difficulty] ?? 'medium';
    }
}
