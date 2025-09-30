<?php

namespace App\Http\Controllers;

use App\Http\Requests\LessonRequest;
use App\Models\Lesson;
use App\Models\UserLesson;
use App\Repositories\LessonRepository;
use App\Services\LessonService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function __construct(
        private LessonRepository $lessonRepository,
        private LessonService $lessonService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $lessons = $this->lessonRepository->getFilteredLessons($request->all());
        
        if ($request->expectsJson()) {
            return response()->json($lessons);
        }
        
        return view('lessons.index', compact('lessons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('lessons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LessonRequest $request): JsonResponse
    {
        $lesson = $this->lessonService->createLesson($request->validated());
        
        return response()->json([
            'message' => 'Lesson created successfully',
            'lesson' => $lesson
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Lesson $lesson): View|JsonResponse
    {
        $lesson = $this->lessonRepository->getLessonWithCards($lesson);
        
        if (request()->expectsJson()) {
            return response()->json($lesson);
        }
        
        return view('lessons.show', compact('lesson'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lesson $lesson): View
    {
        return view('lessons.edit', compact('lesson'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LessonRequest $request, Lesson $lesson): JsonResponse
    {
        $lesson = $this->lessonService->updateLesson($lesson, $request->validated());
        
        return response()->json([
            'message' => 'Lesson updated successfully',
            'lesson' => $lesson
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lesson $lesson): JsonResponse
    {
        $this->lessonService->deleteLesson($lesson);
        
        return response()->json([
            'message' => 'Lesson deleted successfully'
        ]);
    }

    /**
     * Start a lesson
     */
    public function start(Lesson $lesson): View|JsonResponse
    {
        $userLesson = $this->lessonService->startLesson($lesson, auth()->user());
        
        if (request()->expectsJson()) {
            return response()->json($userLesson);
        }
        
        return view('lessons.play', compact('lesson', 'userLesson'));
    }

    /**
     * Complete a lesson
     */
    public function complete(Request $request, Lesson $lesson): JsonResponse
    {
        $score = $request->input('score');
        $userLesson = $this->lessonService->completeLesson($lesson, auth()->user(), $score);
        
        return response()->json([
            'message' => 'Lesson completed successfully',
            'user_lesson' => $userLesson
        ]);
    }

    /**
     * Get user's daily lessons
     */
    public function daily(): View|JsonResponse
    {
        $lessons = $this->lessonService->getDailyLessons(auth()->user());
        
        if (request()->expectsJson()) {
            return response()->json($lessons);
        }
        
        return view('lessons.daily', compact('lessons'));
    }

    /**
     * Get user's progress
     */
    public function progress(): View|JsonResponse
    {
        $progress = $this->lessonService->getUserProgress(auth()->user());
        
        if (request()->expectsJson()) {
            return response()->json($progress);
        }
        
        return view('lessons.progress', compact('progress'));
    }
}
