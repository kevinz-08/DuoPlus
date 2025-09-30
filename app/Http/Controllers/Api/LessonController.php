<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LessonRequest;
use App\Models\Lesson;
use App\Repositories\LessonRepository;
use App\Services\LessonService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LessonController extends Controller
{
    public function __construct(
        private LessonRepository $lessonRepository,
        private LessonService $lessonService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $lessons = $this->lessonRepository->getFilteredLessons($request->all());
        
        return response()->json([
            'success' => true,
            'data' => $lessons,
            'message' => 'Lessons retrieved successfully'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LessonRequest $request): JsonResponse
    {
        $lesson = $this->lessonService->createLesson($request->validated());
        
        return response()->json([
            'success' => true,
            'data' => $lesson,
            'message' => 'Lesson created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Lesson $lesson): JsonResponse
    {
        $lesson = $this->lessonRepository->getLessonWithCards($lesson);
        
        return response()->json([
            'success' => true,
            'data' => $lesson,
            'message' => 'Lesson retrieved successfully'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LessonRequest $request, Lesson $lesson): JsonResponse
    {
        $lesson = $this->lessonService->updateLesson($lesson, $request->validated());
        
        return response()->json([
            'success' => true,
            'data' => $lesson,
            'message' => 'Lesson updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lesson $lesson): JsonResponse
    {
        $this->lessonService->deleteLesson($lesson);
        
        return response()->json([
            'success' => true,
            'message' => 'Lesson deleted successfully'
        ]);
    }

    /**
     * Start a lesson
     */
    public function start(Lesson $lesson): JsonResponse
    {
        $userLesson = $this->lessonService->startLesson($lesson, auth()->user());
        
        return response()->json([
            'success' => true,
            'data' => $userLesson,
            'message' => 'Lesson started successfully'
        ]);
    }

    /**
     * Complete a lesson
     */
    public function complete(Request $request, Lesson $lesson): JsonResponse
    {
        $score = $request->input('score');
        $userLesson = $this->lessonService->completeLesson($lesson, auth()->user(), $score);
        
        return response()->json([
            'success' => true,
            'data' => $userLesson,
            'message' => 'Lesson completed successfully'
        ]);
    }

    /**
     * Get user's daily lessons
     */
    public function daily(): JsonResponse
    {
        $lessons = $this->lessonService->getDailyLessons(auth()->user());
        
        return response()->json([
            'success' => true,
            'data' => $lessons,
            'message' => 'Daily lessons retrieved successfully'
        ]);
    }

    /**
     * Get user's progress
     */
    public function progress(): JsonResponse
    {
        $progress = $this->lessonService->getUserProgress(auth()->user());
        
        return response()->json([
            'success' => true,
            'data' => $progress,
            'message' => 'User progress retrieved successfully'
        ]);
    }

    /**
     * Get lessons by type
     */
    public function byType(string $type): JsonResponse
    {
        $lessons = $this->lessonRepository->getLessonsByType($type);
        
        return response()->json([
            'success' => true,
            'data' => $lessons,
            'message' => 'Lessons retrieved by type successfully'
        ]);
    }

    /**
     * Get lessons by difficulty level
     */
    public function byDifficulty(int $level): JsonResponse
    {
        $lessons = $this->lessonRepository->getLessonsByDifficulty($level);
        
        return response()->json([
            'success' => true,
            'data' => $lessons,
            'message' => 'Lessons retrieved by difficulty successfully'
        ]);
    }

    /**
     * Generate reinforcement lessons
     */
    public function generateReinforcement(): JsonResponse
    {
        $lessons = $this->lessonService->generateReinforcementLessons(auth()->user());
        
        return response()->json([
            'success' => true,
            'data' => $lessons,
            'message' => 'Reinforcement lessons generated successfully'
        ]);
    }

    /**
     * Get lesson statistics
     */
    public function statistics(Lesson $lesson): JsonResponse
    {
        $statistics = $this->lessonRepository->getLessonStatistics($lesson);
        
        return response()->json([
            'success' => true,
            'data' => $statistics,
            'message' => 'Lesson statistics retrieved successfully'
        ]);
    }
}
