<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'preferred_language',
        'communication_preferences',
        'accessibility_settings',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'communication_preferences' => 'array',
            'accessibility_settings' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Get user's assigned lessons
     */
    public function userLessons()
    {
        return $this->hasMany(UserLesson::class);
    }

    /**
     * Get user's card usage history
     */
    public function cardUsage()
    {
        return $this->hasMany(CardUsage::class);
    }

    /**
     * Get user's completed lessons
     */
    public function completedLessons()
    {
        return $this->userLessons()->where('status', 'completed');
    }

    /**
     * Get user's in-progress lessons
     */
    public function inProgressLessons()
    {
        return $this->userLessons()->where('status', 'in_progress');
    }

    /**
     * Get user's daily lessons
     */
    public function dailyLessons()
    {
        return $this->userLessons()
            ->whereHas('lesson', function ($query) {
                $query->where('type', 'daily');
            });
    }

    /**
     * Get user's favorite cards
     */
    public function favorites()
    {
        return $this->belongsToMany(\App\Models\Card::class, 'card_user_favorites')->withTimestamps();
    }
}
