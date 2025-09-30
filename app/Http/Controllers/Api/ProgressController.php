<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CardUsage;
use App\Models\UserLesson;
use App\Services\LessonService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class ProgressController extends Controller
{
    public function __construct(
        private LessonService $lessonService
    ) {}

    /**
     * Get user progress
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $progress = $this->lessonService->getUserProgress($user);
        
        return response()->json([
            'success' => true,
            'data' => $progress,
            'message' => 'User progress retrieved successfully'
        ]);
    }

    /**
     * Get specific user progress
     */
    public function userProgress(User $user): JsonResponse
    {
        $progress = $this->lessonService->getUserProgress($user);
        
        return response()->json([
            'success' => true,
            'data' => $progress,
            'message' => 'User progress retrieved successfully'
        ]);
    }

    /**
     * Get usage report
     */
    public function usageReport(Request $request): JsonResponse
    {
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        
        $usage = CardUsage::with(['card', 'user'])
            ->whereBetween('used_at', [$startDate, $endDate])
            ->when($request->has('user_id'), function ($query) use ($request) {
                return $query->where('user_id', $request->user_id);
            })
            ->when($request->has('card_id'), function ($query) use ($request) {
                return $query->where('card_id', $request->card_id);
            })
            ->when($request->has('interaction_method'), function ($query) use ($request) {
                return $query->where('interaction_method', $request->interaction_method);
            })
            ->get();

        $statistics = [
            'total_usage' => $usage->count(),
            'unique_users' => $usage->pluck('user_id')->unique()->count(),
            'unique_cards' => $usage->pluck('card_id')->unique()->count(),
            'usage_by_method' => $usage->groupBy('interaction_method')->map->count(),
            'usage_by_language' => $usage->groupBy('language_used')->map->count(),
            'usage_by_category' => $usage->groupBy('card.category')->map->count(),
            'daily_usage' => $usage->groupBy(function ($item) {
                return $item->used_at->format('Y-m-d');
            })->map->count(),
            'hourly_usage' => $usage->groupBy(function ($item) {
                return $item->used_at->format('H:00');
            })->map->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'usage' => $usage,
                'statistics' => $statistics,
                'date_range' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ],
            ],
            'message' => 'Usage report generated successfully'
        ]);
    }

    /**
     * Get progress report
     */
    public function progressReport(Request $request): JsonResponse
    {
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        
        $userLessons = UserLesson::with(['lesson', 'user'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->when($request->has('user_id'), function ($query) use ($request) {
                return $query->where('user_id', $request->user_id);
            })
            ->when($request->has('lesson_id'), function ($query) use ($request) {
                return $query->where('lesson_id', $request->lesson_id);
            })
            ->get();

        $statistics = [
            'total_assignments' => $userLessons->count(),
            'completed_assignments' => $userLessons->where('status', 'completed')->count(),
            'in_progress_assignments' => $userLessons->where('status', 'in_progress')->count(),
            'assigned_assignments' => $userLessons->where('status', 'assigned')->count(),
            'completion_rate' => $userLessons->count() > 0 
                ? ($userLessons->where('status', 'completed')->count() / $userLessons->count()) * 100 
                : 0,
            'average_score' => $userLessons->whereNotNull('score')->avg('score'),
            'progress_by_lesson_type' => $userLessons->groupBy('lesson.type')->map(function ($lessons) {
                return [
                    'total' => $lessons->count(),
                    'completed' => $lessons->where('status', 'completed')->count(),
                    'completion_rate' => $lessons->count() > 0 
                        ? ($lessons->where('status', 'completed')->count() / $lessons->count()) * 100 
                        : 0,
                ];
            }),
            'progress_by_difficulty' => $userLessons->groupBy('lesson.difficulty_level')->map(function ($lessons) {
                return [
                    'total' => $lessons->count(),
                    'completed' => $lessons->where('status', 'completed')->count(),
                    'completion_rate' => $lessons->count() > 0 
                        ? ($lessons->where('status', 'completed')->count() / $lessons->count()) * 100 
                        : 0,
                ];
            }),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'user_lessons' => $userLessons,
                'statistics' => $statistics,
                'date_range' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ],
            ],
            'message' => 'Progress report generated successfully'
        ]);
    }

    /**
     * Get dashboard statistics
     */
    public function dashboardStats(): JsonResponse
    {
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $totalCards = \App\Models\Card::count();
        $activeCards = \App\Models\Card::where('is_active', true)->count();
        $totalLessons = \App\Models\Lesson::count();
        $activeLessons = \App\Models\Lesson::where('is_active', true)->count();
        
        $recentUsage = CardUsage::where('used_at', '>=', now()->subDays(7))->count();
        $recentCompletions = UserLesson::where('completed_at', '>=', now()->subDays(7))->count();
        
        $topCards = \App\Models\Card::withCount('cardUsage')
            ->orderBy('card_usage_count', 'desc')
            ->limit(5)
            ->get();
            
        $topLessons = \App\Models\Lesson::withCount('userLessons')
            ->orderBy('user_lessons_count', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'users' => [
                    'total' => $totalUsers,
                    'active' => $activeUsers,
                ],
                'cards' => [
                    'total' => $totalCards,
                    'active' => $activeCards,
                ],
                'lessons' => [
                    'total' => $totalLessons,
                    'active' => $activeLessons,
                ],
                'activity' => [
                    'recent_usage' => $recentUsage,
                    'recent_completions' => $recentCompletions,
                ],
                'top_cards' => $topCards,
                'top_lessons' => $topLessons,
            ],
            'message' => 'Dashboard statistics retrieved successfully'
        ]);
    }
}
