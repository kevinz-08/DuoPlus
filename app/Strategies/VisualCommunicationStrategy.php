<?php

namespace App\Strategies;

use App\Models\Card;

class VisualCommunicationStrategy implements CommunicationStrategyInterface
{
    /**
     * Process visual card interaction
     */
    public function processInteraction(Card $card, array $context = []): array
    {
        $language = $context['language'] ?? 'es';
        
        return [
            'method' => 'visual',
            'card_id' => $card->id,
            'title' => $card->title,
            'image_url' => $card->image_path ? asset('storage/' . $card->image_path) : null,
            'phrase' => $card->getPhrase($language),
            'audio_url' => $card->getAudioPath($language) ? asset('storage/' . $card->getAudioPath($language)) : null,
            'interaction_type' => 'display',
            'accessibility_features' => [
                'high_contrast' => true,
                'large_text' => true,
                'image_alt_text' => $card->description,
            ],
            'visual_cues' => [
                'color_coding' => $this->getColorCoding($card->category),
                'icon' => $this->getCategoryIcon($card->category),
            ],
        ];
    }

    /**
     * Get the method name
     */
    public function getMethodName(): string
    {
        return 'visual';
    }

    /**
     * Check if this strategy supports the given method
     */
    public function supports(string $method): bool
    {
        return $method === 'visual';
    }

    /**
     * Get color coding for category
     */
    private function getColorCoding(?string $category): string
    {
        $colorMap = [
            'comida' => '#FF6B6B',
            'animales' => '#4ECDC4',
            'objetos' => '#45B7D1',
            'acciones' => '#96CEB4',
            'emociones' => '#FFEAA7',
            'lugares' => '#DDA0DD',
            'colores' => '#98D8C8',
            'numeros' => '#F7DC6F',
        ];

        return $colorMap[$category] ?? '#95A5A6';
    }

    /**
     * Get icon for category
     */
    private function getCategoryIcon(?string $category): string
    {
        $iconMap = [
            'comida' => '🍎',
            'animales' => '🐶',
            'objetos' => '📦',
            'acciones' => '🏃',
            'emociones' => '😊',
            'lugares' => '🏠',
            'colores' => '🎨',
            'numeros' => '🔢',
        ];

        return $iconMap[$category] ?? '📄';
    }
}
