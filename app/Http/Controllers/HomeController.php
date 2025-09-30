<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Lesson;
use App\Services\LessonService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private LessonService $lessonService
    ) {}

    /**
     * Display the home page
     */
    public function index(): View
    {
        $featuredCards = Card::active()
            ->withCount('cardUsage')
            ->orderBy('card_usage_count', 'desc')
            ->limit(6)
            ->get();

        $featuredLessons = Lesson::active()
            ->where('type', 'daily')
            ->limit(3)
            ->get();

        return view('home', compact('featuredCards', 'featuredLessons'));
    }

    /**
     * Display the user dashboard
     */
    public function dashboard(): View
    {
        $user = auth()->user();
        
        // Get user's daily lessons
        $dailyLessons = $this->lessonService->getDailyLessons($user);
        
        // Get user's progress
        $progress = $this->lessonService->getUserProgress($user);
        
        // Get recent card usage
        $recentUsage = $user->cardUsage()
            ->with('card')
            ->orderBy('used_at', 'desc')
            ->limit(5)
            ->get();
        
        // Get recommended cards based on usage
        $recommendedCards = Card::active()
            ->whereNotIn('id', $user->cardUsage()->pluck('card_id'))
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('dashboard', compact('dailyLessons', 'progress', 'recentUsage', 'recommendedCards'));
    }
}
