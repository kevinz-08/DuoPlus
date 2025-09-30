<?php

namespace App\Repositories;

use App\Models\Card;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CardRepository
{
    /**
     * Get all cards with optional filters
     */
    public function getAllCards(array $filters = []): Collection
    {
        $query = Card::query();

        if (isset($filters['category'])) {
            $query->byCategory($filters['category']);
        }

        if (isset($filters['interaction_method'])) {
            $query->byMethod($filters['interaction_method']);
        }

        if (isset($filters['difficulty_level'])) {
            $query->byDifficulty($filters['difficulty_level']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderBy('title')->get();
    }

    /**
     * Get filtered cards with pagination
     */
    public function getFilteredCards(array $filters = []): LengthAwarePaginator
    {
        $query = Card::query();

        if (isset($filters['category'])) {
            $query->byCategory($filters['category']);
        }

        if (isset($filters['interaction_method'])) {
            $query->byMethod($filters['interaction_method']);
        }

        if (isset($filters['difficulty_level'])) {
            $query->byDifficulty($filters['difficulty_level']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderBy('title')->paginate(12);
    }

    /**
     * Find card by ID
     */
    public function findById(int $id): ?Card
    {
        return Card::find($id);
    }

    /**
     * Find card by RFID code
     */
    public function findByRfidCode(string $code): ?Card
    {
        return Card::where('rfid_code', $code)->first();
    }

    /**
     * Get card with translations for specific language
     */
    public function getCardWithTranslations(Card $card, string $language = null): Card
    {
        // If no language specified, use user's preferred language or default
        if (!$language) {
            $language = auth()->user()->preferred_language ?? 'es';
        }

        // Add computed attributes for easier access
        $card->current_phrase = $card->getPhrase($language);
        $card->current_audio = $card->getAudioPath($language);
        $card->current_language = $language;

        return $card;
    }

    /**
     * Get cards by category
     */
    public function getCardsByCategory(string $category): Collection
    {
        return Card::byCategory($category)->active()->get();
    }

    /**
     * Get cards by interaction method
     */
    public function getCardsByMethod(string $method): Collection
    {
        return Card::byMethod($method)->active()->get();
    }

    /**
     * Get cards by difficulty level
     */
    public function getCardsByDifficulty(int $level): Collection
    {
        return Card::byDifficulty($level)->active()->get();
    }

    /**
     * Get active cards
     */
    public function getActiveCards(): Collection
    {
        return Card::active()->get();
    }

    /**
     * Search cards by text
     */
    public function searchCards(string $searchTerm): Collection
    {
        return Card::where(function ($query) use ($searchTerm) {
            $query->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
        })->active()->get();
    }

    /**
     * Get cards for lesson
     */
    public function getCardsForLesson(array $cardIds): Collection
    {
        return Card::whereIn('id', $cardIds)->active()->get();
    }

    /**
     * Get most used cards
     */
    public function getMostUsedCards(int $limit = 10): Collection
    {
        return Card::withCount('cardUsage')
            ->orderBy('card_usage_count', 'desc')
            ->limit($limit)
            ->get();
    }
}
