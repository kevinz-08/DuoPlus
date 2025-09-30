<?php

namespace App\Services;

use App\Models\Lesson;
use App\Models\UserLesson;
use App\Repositories\LessonRepository;
use App\Repositories\CardRepository;
use Carbon\Carbon;

class LessonService
{
    public function __construct(
        private LessonRepository $lessonRepository,
        private CardRepository $cardRepository
    ) {}

    /**
     * Create a new lesson
     */
    public function createLesson(array $data): Lesson
    {
        // Validate that all card IDs exist
        $cardIds = $data['card_ids'];
        $existingCards = $this->cardRepository->getCardsForLesson($cardIds);
        
        if ($existingCards->count() !== count($cardIds)) {
            throw new \InvalidArgumentException('One or more cards do not exist.');
        }

        return Lesson::create($data);
    }

    /**
     * Update an existing lesson
     */
    public function updateLesson(Lesson $lesson, array $data): Lesson
    {
        // Validate that all card IDs exist if provided
        if (isset($data['card_ids'])) {
            $cardIds = $data['card_ids'];
            $existingCards = $this->cardRepository->getCardsForLesson($cardIds);
            
            if ($existingCards->count() !== count($cardIds)) {
                throw new \InvalidArgumentException('One or more cards do not exist.');
            }
        }

        $lesson->update($data);
        return $lesson->fresh();
    }

    /**
     * Delete a lesson
     */
    public function deleteLesson(Lesson $lesson): bool
    {
        // Delete all user lesson assignments
        $lesson->userLessons()->delete();
        
        return $lesson->delete();
    }

    /**
     * Start a lesson for a user
     */
    public function startLesson(Lesson $lesson, $user): UserLesson
    {
        // Check if user already has this lesson assigned
        $userLesson = UserLesson::where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->first();

        if (!$userLesson) {
            // Create new assignment
            $userLesson = UserLesson::create([
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
                'status' => 'assigned',
                'assigned_at' => now(),
            ]);
        }

        // Mark as started
        $userLesson->markAsStarted();

        return $userLesson;
    }

    /**
     * Complete a lesson for a user
     */
    public function completeLesson(Lesson $lesson, $user, ?int $score = null): UserLesson
    {
        $userLesson = UserLesson::where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->first();

        if (!$userLesson) {
            throw new \InvalidArgumentException('Lesson not assigned to user.');
        }

        $userLesson->markAsCompleted($score);

        return $userLesson;
    }

    /**
     * Get daily lessons for a user
     */
    public function getDailyLessons($user): Collection
    {
        $dailyLessons = $this->lessonRepository->getDailyLessons();
        
        // Assign daily lessons to user if not already assigned
        foreach ($dailyLessons as $lesson) {
            $this->assignLessonToUser($lesson, $user);
        }

        return $this->lessonRepository->getUserLessons($user->id)
            ->where('lesson.type', 'daily');
    }

    /**
     * Assign a lesson to a user
     */
    public function assignLessonToUser(Lesson $lesson, $user): UserLesson
    {
        $existingAssignment = UserLesson::where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->first();

        if ($existingAssignment) {
            return $existingAssignment;
        }

        return UserLesson::create([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
            'status' => 'assigned',
            'assigned_at' => now(),
        ]);
    }

    /**
     * Get user's progress
     */
    public function getUserProgress($user): array
    {
        $totalLessons = $this->lessonRepository->getUserLessons($user->id)->count();
        $completedLessons = $this->lessonRepository->getUserCompletedLessons($user->id)->count();
        $inProgressLessons = $this->lessonRepository->getUserInProgressLessons($user->id)->count();
        $assignedLessons = $this->lessonRepository->getUserAssignedLessons($user->id)->count();

        $averageScore = UserLesson::where('user_id', $user->id)
            ->whereNotNull('score')
            ->avg('score');

        $recentActivity = UserLesson::where('user_id', $user->id)
            ->with('lesson')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        return [
            'total_lessons' => $totalLessons,
            'completed_lessons' => $completedLessons,
            'in_progress_lessons' => $inProgressLessons,
            'assigned_lessons' => $assignedLessons,
            'completion_rate' => $totalLessons > 0 ? ($completedLessons / $totalLessons) * 100 : 0,
            'average_score' => round($averageScore, 2),
            'recent_activity' => $recentActivity,
        ];
    }

    /**
     * Generate reinforcement lessons based on user performance
     */
    public function generateReinforcementLessons($user): Collection
    {
        // Get user's weak areas based on card usage and performance
        $weakCards = $this->getWeakCardsForUser($user);
        
        if ($weakCards->isEmpty()) {
            return collect();
        }

        // Create reinforcement lesson
        $lesson = Lesson::create([
            'title' => 'Lección de Refuerzo - ' . now()->format('d/m/Y'),
            'description' => 'Lección de refuerzo basada en tu rendimiento',
            'card_ids' => $weakCards->pluck('id')->toArray(),
            'type' => 'reinforcement',
            'difficulty_level' => $this->calculateUserDifficultyLevel($user),
            'estimated_duration' => $weakCards->count() * 2, // 2 minutes per card
            'instructions' => [
                'es' => 'Practica estas tarjetas para mejorar tu comprensión.',
                'en' => 'Practice these cards to improve your understanding.',
            ],
        ]);

        // Assign to user
        $this->assignLessonToUser($lesson, $user);

        return collect([$lesson]);
    }

    /**
     * Get weak cards for user based on performance
     */
    private function getWeakCardsForUser($user): Collection
    {
        // Get cards with low usage or poor performance
        $cardUsage = \App\Models\CardUsage::where('user_id', $user->id)
            ->selectRaw('card_id, COUNT(*) as usage_count, AVG(score) as avg_score')
            ->groupBy('card_id')
            ->having('usage_count', '<', 3) // Less than 3 uses
            ->orHaving('avg_score', '<', 3) // Average score less than 3
            ->pluck('card_id');

        return \App\Models\Card::whereIn('id', $cardUsage)
            ->active()
            ->limit(5)
            ->get();
    }

    /**
     * Calculate user's difficulty level
     */
    private function calculateUserDifficultyLevel($user): int
    {
        $completedLessons = $this->lessonRepository->getUserCompletedLessons($user->id);
        
        if ($completedLessons->isEmpty()) {
            return 1;
        }

        $averageScore = $completedLessons->avg('score') ?? 0;
        
        if ($averageScore >= 4) {
            return min(5, $completedLessons->avg('lesson.difficulty_level') + 1);
        } elseif ($averageScore >= 3) {
            return $completedLessons->avg('lesson.difficulty_level');
        } else {
            return max(1, $completedLessons->avg('lesson.difficulty_level') - 1);
        }
    }
}
