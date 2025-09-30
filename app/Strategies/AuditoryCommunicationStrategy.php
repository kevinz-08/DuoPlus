<?php

namespace App\Strategies;

use App\Models\Card;

class AuditoryCommunicationStrategy implements CommunicationStrategyInterface
{
    /**
     * Process auditory card interaction
     */
    public function processInteraction(Card $card, array $context = []): array
    {
        $language = $context['language'] ?? 'es';
        
        return [
            'method' => 'auditory',
            'card_id' => $card->id,
            'title' => $card->title,
            'phrase' => $card->getPhrase($language),
            'audio_url' => $card->getAudioPath($language) ? asset('storage/' . $card->getAudioPath($language)) : null,
            'interaction_type' => 'audio_playback',
            'accessibility_features' => [
                'text_to_speech' => true,
                'audio_description' => $card->description,
                'volume_control' => true,
                'playback_speed' => $context['playback_speed'] ?? 1.0,
            ],
            'audio_cues' => [
                'intro_sound' => $this->getIntroSound($card->category),
                'success_sound' => $this->getSuccessSound(),
                'error_sound' => $this->getErrorSound(),
            ],
            'speech_settings' => [
                'voice' => $this->getVoiceForLanguage($language),
                'rate' => $context['speech_rate'] ?? 1.0,
                'pitch' => $context['speech_pitch'] ?? 1.0,
            ],
        ];
    }

    /**
     * Get the method name
     */
    public function getMethodName(): string
    {
        return 'auditory';
    }

    /**
     * Check if this strategy supports the given method
     */
    public function supports(string $method): bool
    {
        return $method === 'auditory';
    }

    /**
     * Get intro sound for category
     */
    private function getIntroSound(?string $category): string
    {
        $soundMap = [
            'comida' => '/sounds/food-intro.mp3',
            'animales' => '/sounds/animal-intro.mp3',
            'objetos' => '/sounds/object-intro.mp3',
            'acciones' => '/sounds/action-intro.mp3',
            'emociones' => '/sounds/emotion-intro.mp3',
            'lugares' => '/sounds/place-intro.mp3',
            'colores' => '/sounds/color-intro.mp3',
            'numeros' => '/sounds/number-intro.mp3',
        ];

        return $soundMap[$category] ?? '/sounds/default-intro.mp3';
    }

    /**
     * Get success sound
     */
    private function getSuccessSound(): string
    {
        return '/sounds/success.mp3';
    }

    /**
     * Get error sound
     */
    private function getErrorSound(): string
    {
        return '/sounds/error.mp3';
    }

    /**
     * Get voice configuration for language
     */
    private function getVoiceForLanguage(string $language): array
    {
        $voiceMap = [
            'es' => ['name' => 'es-ES-Laura', 'gender' => 'female'],
            'en' => ['name' => 'en-US-Joanna', 'gender' => 'female'],
            'fr' => ['name' => 'fr-FR-Celine', 'gender' => 'female'],
        ];

        return $voiceMap[$language] ?? $voiceMap['es'];
    }
}
