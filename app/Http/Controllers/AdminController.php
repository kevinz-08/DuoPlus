<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Card;
use App\Models\Lesson;
use App\Models\CardUsage;
use App\Models\UserLesson;
use App\Services\LessonService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class AdminController extends Controller
{
    public function __construct(
        private LessonService $lessonService
    ) {
        $this->middleware('role:admin');
    }

    /**
     * Display the admin dashboard
     */
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_cards' => Card::count(),
            'active_cards' => Card::where('is_active', true)->count(),
            'total_lessons' => Lesson::count(),
            'active_lessons' => Lesson::where('is_active', true)->count(),
            'recent_usage' => CardUsage::where('used_at', '>=', now()->subDays(7))->count(),
            'recent_completions' => UserLesson::where('completed_at', '>=', now()->subDays(7))->count(),
        ];

        $recentUsers = User::latest()->limit(5)->get();
        $recentCards = Card::latest()->limit(5)->get();
        $recentLessons = Lesson::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentCards', 'recentLessons'));
    }

    /**
     * Display users management
     */
    public function users(Request $request): View
    {
        $users = User::with(['userLessons', 'cardUsage'])
            ->when($request->has('role'), function ($query) use ($request) {
                return $query->where('role', $request->role);
            })
            ->when($request->has('is_active'), function ($query) use ($request) {
                return $query->where('is_active', $request->boolean('is_active'));
            })
            ->paginate(15);

        return view('admin.users', compact('users'));
    }

    /**
     * Display reports
     */
    public function reports(Request $request): View
    {
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $usageStats = CardUsage::whereBetween('used_at', [$startDate, $endDate])
            ->selectRaw('
                COUNT(*) as total_usage,
                COUNT(DISTINCT user_id) as unique_users,
                COUNT(DISTINCT card_id) as unique_cards,
                AVG(CASE WHEN score IS NOT NULL THEN score END) as average_score
            ')
            ->first();

        $progressStats = UserLesson::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('
                COUNT(*) as total_assignments,
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_assignments,
                SUM(CASE WHEN status = "in_progress" THEN 1 ELSE 0 END) as in_progress_assignments,
                AVG(CASE WHEN score IS NOT NULL THEN score END) as average_score
            ')
            ->first();

        $topCards = Card::withCount('cardUsage')
            ->orderBy('card_usage_count', 'desc')
            ->limit(10)
            ->get();

        $topLessons = Lesson::withCount('userLessons')
            ->orderBy('user_lessons_count', 'desc')
            ->limit(10)
            ->get();

        return view('admin.reports', compact(
            'usageStats', 
            'progressStats', 
            'topCards', 
            'topLessons',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Get dashboard data via API
     */
    public function dashboardData(): JsonResponse
    {
        $stats = [
            'users' => [
                'total' => User::count(),
                'active' => User::where('is_active', true)->count(),
                'new_this_week' => User::where('created_at', '>=', now()->subWeek())->count(),
            ],
            'cards' => [
                'total' => Card::count(),
                'active' => Card::where('is_active', true)->count(),
                'by_category' => Card::selectRaw('category, COUNT(*) as count')
                    ->groupBy('category')
                    ->pluck('count', 'category'),
            ],
            'lessons' => [
                'total' => Lesson::count(),
                'active' => Lesson::where('is_active', true)->count(),
                'by_type' => Lesson::selectRaw('type, COUNT(*) as count')
                    ->groupBy('type')
                    ->pluck('count', 'type'),
            ],
            'activity' => [
                'recent_usage' => CardUsage::where('used_at', '>=', now()->subDays(7))->count(),
                'recent_completions' => UserLesson::where('completed_at', '>=', now()->subDays(7))->count(),
                'daily_usage' => CardUsage::where('used_at', '>=', now()->subDays(30))
                    ->selectRaw('DATE(used_at) as date, COUNT(*) as count')
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get(),
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
            'message' => 'Dashboard data retrieved successfully'
        ]);
    }
}
