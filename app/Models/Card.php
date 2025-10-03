<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'image_path',
        'rfid_code',
        'interaction_method',
        'translations',
        'category',
        'difficulty_level',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'translations' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get card usage history
     */
    public function cardUsage()
    {
        return $this->hasMany(CardUsage::class);
    }

    /**
     * Get lessons that include this card
     */
    public function lessons()
    {
        return $this->belongsToMany(Lesson::class, 'lesson_cards');
    }

    /**
     * Get translation for specific language
     */
    public function getTranslation(string $language): ?array
    {
        return $this->translations[$language] ?? null;
    }

    /**
     * Get phrase for specific language
     */
    public function getPhrase(string $language): ?string
    {
        $translation = $this->getTranslation($language);
        return $translation['phrase'] ?? null;
    }

    /**
     * Get audio path for specific language
     */
    public function getAudioPath(string $language): ?string
    {
        $translation = $this->getTranslation($language);
        return $translation['audio'] ?? null;
    }

    /**
     * Scope for active cards
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for cards by interaction method
     */
    public function scopeByMethod($query, string $method)
    {
        return $query->where('interaction_method', $method);
    }

    /**
     * Scope for cards by category
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope for cards by difficulty level
     */
    public function scopeByDifficulty($query, int $level)
    {
        return $query->where('difficulty_level', $level);
    }

    /**
     * Get users who favorited this card
     */
    public function favoritedBy()
    {
        return $this->belongsToMany(\App\Models\User::class, 'card_user_favorites')->withTimestamps();
    }
}
