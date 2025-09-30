<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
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
        'card_ids',
        'type',
        'difficulty_level',
        'estimated_duration',
        'instructions',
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
            'card_ids' => 'array',
            'instructions' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get user lessons
     */
    public function userLessons()
    {
        return $this->hasMany(UserLesson::class);
    }

    /**
     * Get cards for this lesson
     */
    public function cards()
    {
        return Card::whereIn('id', $this->card_ids ?? []);
    }

    /**
     * Get instruction for specific language
     */
    public function getInstruction(string $language): ?string
    {
        return $this->instructions[$language] ?? null;
    }

    /**
     * Scope for active lessons
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for lessons by type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for daily lessons
     */
    public function scopeDaily($query)
    {
        return $query->where('type', 'daily');
    }

    /**
     * Scope for reinforcement lessons
     */
    public function scopeReinforcement($query)
    {
        return $query->where('type', 'reinforcement');
    }

    /**
     * Scope for lessons by difficulty level
     */
    public function scopeByDifficulty($query, int $level)
    {
        return $query->where('difficulty_level', $level);
    }
}
