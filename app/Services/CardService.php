<?php

namespace App\Services;

use App\Models\Card;
use App\Models\CardUsage;
use App\Repositories\CardRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CardService
{
    public function __construct(
        private CardRepository $cardRepository
    ) {}

    /**
     * Create a new card
     */
    public function createCard(array $data): Card
    {
        // Handle image upload
        if (isset($data['image'])) {
            $data['image_path'] = $this->storeImage($data['image']);
        }

        // Handle audio files for translations
        if (isset($data['translations'])) {
            $data['translations'] = $this->processTranslations($data['translations']);
        }

        // Generate RFID code if not provided
        if (empty($data['rfid_code'])) {
            $data['rfid_code'] = $this->generateRfidCode();
        }

        return Card::create($data);
    }

    /**
     * Update an existing card
     */
    public function updateCard(Card $card, array $data): Card
    {
        // Handle image upload
        if (isset($data['image'])) {
            // Delete old image
            if ($card->image_path) {
                Storage::disk('public')->delete($card->image_path);
            }
            $data['image_path'] = $this->storeImage($data['image']);
        }

        // Handle audio files for translations
        if (isset($data['translations'])) {
            $data['translations'] = $this->processTranslations($data['translations'], $card);
        }

        $card->update($data);
        return $card->fresh();
    }

    /**
     * Delete a card
     */
    public function deleteCard(Card $card): bool
    {
        // Delete associated files
        if ($card->image_path) {
            Storage::disk('public')->delete($card->image_path);
        }

        // Delete audio files
        if ($card->translations) {
            foreach ($card->translations as $translation) {
                if (isset($translation['audio']) && $translation['audio']) {
                    Storage::disk('public')->delete($translation['audio']);
                }
            }
        }

        return $card->delete();
    }

    /**
     * Record card usage
     */
    public function recordUsage(Card $card, $user, array $context = []): CardUsage
    {
        return CardUsage::create([
            'user_id' => $user->id,
            'card_id' => $card->id,
            'interaction_method' => $context['interaction_method'] ?? $card->interaction_method,
            'language_used' => $context['language'] ?? $user->preferred_language ?? 'es',
            'used_at' => now(),
            'context_data' => $context,
        ]);
    }

    /**
     * Store image file
     */
    private function storeImage(UploadedFile $image): string
    {
        $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();
        return $image->storeAs('cards/images', $filename, 'public');
    }

    /**
     * Process translations and handle audio files
     */
    private function processTranslations(array $translations, ?Card $card = null): array
    {
        $processedTranslations = [];

        foreach ($translations as $language => $translation) {
            $processedTranslation = [
                'phrase' => $translation['phrase'] ?? '',
            ];

            // Handle audio file upload
            if (isset($translation['audio']) && $translation['audio'] instanceof UploadedFile) {
                $audioPath = $this->storeAudio($translation['audio'], $language);
                $processedTranslation['audio'] = $audioPath;
            } elseif (isset($translation['audio']) && is_string($translation['audio'])) {
                // Keep existing audio path
                $processedTranslation['audio'] = $translation['audio'];
            } elseif ($card && $card->translations && isset($card->translations[$language]['audio'])) {
                // Keep existing audio from current card
                $processedTranslation['audio'] = $card->translations[$language]['audio'];
            }

            $processedTranslations[$language] = $processedTranslation;
        }

        return $processedTranslations;
    }

    /**
     * Store audio file
     */
    private function storeAudio(UploadedFile $audio, string $language): string
    {
        $filename = Str::uuid() . '_' . $language . '.' . $audio->getClientOriginalExtension();
        return $audio->storeAs('cards/audio', $filename, 'public');
    }

    /**
     * Generate unique RFID code
     */
    private function generateRfidCode(): string
    {
        do {
            $code = 'RFID_' . Str::random(8);
        } while (Card::where('rfid_code', $code)->exists());

        return $code;
    }

    /**
     * Get card statistics
     */
    public function getCardStatistics(Card $card): array
    {
        $totalUsage = $card->cardUsage()->count();
        $recentUsage = $card->cardUsage()
            ->where('used_at', '>=', now()->subDays(7))
            ->count();

        $usageByMethod = $card->cardUsage()
            ->selectRaw('interaction_method, COUNT(*) as count')
            ->groupBy('interaction_method')
            ->pluck('count', 'interaction_method')
            ->toArray();

        $usageByLanguage = $card->cardUsage()
            ->selectRaw('language_used, COUNT(*) as count')
            ->groupBy('language_used')
            ->pluck('count', 'language_used')
            ->toArray();

        return [
            'total_usage' => $totalUsage,
            'recent_usage' => $recentUsage,
            'usage_by_method' => $usageByMethod,
            'usage_by_language' => $usageByLanguage,
        ];
    }
}
