<?php

namespace App\Repositories;

use App\Models\Lesson;
use App\Models\UserLesson;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class LessonRepository
{
    /**
     * Get all lessons with optional filters
     */
    public function getAllLessons(array $filters = []): Collection
    {
        $query = Lesson::query();

        if (isset($filters['type'])) {
            $query->byType($filters['type']);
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
     * Get filtered lessons with pagination
     */
    public function getFilteredLessons(array $filters = []): LengthAwarePaginator
    {
        $query = Lesson::query();

        if (isset($filters['type'])) {
            $query->byType($filters['type']);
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
     * Find lesson by ID
     */
    public function findById(int $id): ?Lesson
    {
        return Lesson::find($id);
    }

    /**
     * Get lesson with cards
     */
    public function getLessonWithCards(Lesson $lesson): Lesson
    {
        $lesson->load(['cards' => function ($query) {
            $query->whereIn('id', $lesson->card_ids ?? []);
        }]);

        return $lesson;
    }

    /**
     * Get lessons by type
     */
    public function getLessonsByType(string $type): Collection
    {
        return Lesson::byType($type)->active()->get();
    }

    /**
     * Get daily lessons
     */
    public function getDailyLessons(): Collection
    {
        return Lesson::daily()->active()->get();
    }

    /**
     * Get reinforcement lessons
     */
    public function getReinforcementLessons(): Collection
    {
        return Lesson::reinforcement()->active()->get();
    }

    /**
     * Get lessons by difficulty level
     */
    public function getLessonsByDifficulty(int $level): Collection
    {
        return Lesson::byDifficulty($level)->active()->get();
    }

    /**
     * Get active lessons
     */
    public function getActiveLessons(): Collection
    {
        return Lesson::active()->get();
    }

    /**
     * Get user's assigned lessons
     */
    public function getUserLessons($userId): Collection
    {
        return UserLesson::where('user_id', $userId)
            ->with('lesson')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get user's completed lessons
     */
    public function getUserCompletedLessons($userId): Collection
    {
        return UserLesson::where('user_id', $userId)
            ->completed()
            ->with('lesson')
            ->orderBy('completed_at', 'desc')
            ->get();
    }

    /**
     * Get user's in-progress lessons
     */
    public function getUserInProgressLessons($userId): Collection
    {
        return UserLesson::where('user_id', $userId)
            ->inProgress()
            ->with('lesson')
            ->orderBy('started_at', 'desc')
            ->get();
    }

    /**
     * Get user's assigned lessons
     */
    public function getUserAssignedLessons($userId): Collection
    {
        return UserLesson::where('user_id', $userId)
            ->assigned()
            ->with('lesson')
            ->orderBy('assigned_at', 'desc')
            ->get();
    }

    /**
     * Search lessons by text
     */
    public function searchLessons(string $searchTerm): Collection
    {
        return Lesson::where(function ($query) use ($searchTerm) {
            $query->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
        })->active()->get();
    }

    /**
     * Get lesson statistics
     */
    public function getLessonStatistics(Lesson $lesson): array
    {
        $totalAssignments = $lesson->userLessons()->count();
        $completedAssignments = $lesson->userLessons()->completed()->count();
        $inProgressAssignments = $lesson->userLessons()->inProgress()->count();
        $assignedAssignments = $lesson->userLessons()->assigned()->count();

        $averageScore = $lesson->userLessons()
            ->whereNotNull('score')
            ->avg('score');

        return [
            'total_assignments' => $totalAssignments,
            'completed_assignments' => $completedAssignments,
            'in_progress_assignments' => $inProgressAssignments,
            'assigned_assignments' => $assignedAssignments,
            'completion_rate' => $totalAssignments > 0 ? ($completedAssignments / $totalAssignments) * 100 : 0,
            'average_score' => round($averageScore, 2),
        ];
    }
}
