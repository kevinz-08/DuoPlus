<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CardUsage extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'card_id',
        'interaction_method',
        'language_used',
        'used_at',
        'context_data',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'used_at' => 'datetime',
            'context_data' => 'array',
        ];
    }

    /**
     * Get the user that used the card
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the card that was used
     */
    public function card()
    {
        return $this->belongsTo(Card::class);
    }

    /**
     * Scope for usage by date range
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('used_at', [$startDate, $endDate]);
    }

    /**
     * Scope for usage by interaction method
     */
    public function scopeByMethod($query, string $method)
    {
        return $query->where('interaction_method', $method);
    }

    /**
     * Scope for usage by language
     */
    public function scopeByLanguage($query, string $language)
    {
        return $query->where('language_used', $language);
    }
}
