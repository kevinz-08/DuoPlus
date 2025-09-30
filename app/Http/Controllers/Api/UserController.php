<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $users = User::with(['userLessons', 'cardUsage'])
            ->when($request->has('role'), function ($query) use ($request) {
                return $query->where('role', $request->role);
            })
            ->when($request->has('is_active'), function ($query) use ($request) {
                return $query->where('is_active', $request->boolean('is_active'));
            })
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $users,
            'message' => 'Users retrieved successfully'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:user,admin'],
            'preferred_language' => ['required', 'string', 'in:es,en,fr'],
            'communication_preferences' => ['nullable', 'array'],
            'accessibility_settings' => ['nullable', 'array'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'preferred_language' => $request->preferred_language,
            'communication_preferences' => $request->communication_preferences ?? [],
            'accessibility_settings' => $request->accessibility_settings ?? [],
        ]);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'User created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): JsonResponse
    {
        $user->load(['userLessons.lesson', 'cardUsage.card']);
        
        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'User retrieved successfully'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['sometimes', 'confirmed', Rules\Password::defaults()],
            'role' => ['sometimes', 'in:user,admin'],
            'preferred_language' => ['sometimes', 'string', 'in:es,en,fr'],
            'communication_preferences' => ['sometimes', 'array'],
            'accessibility_settings' => ['sometimes', 'array'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $updateData = $request->only([
            'name', 'email', 'role', 'preferred_language', 
            'communication_preferences', 'accessibility_settings', 'is_active'
        ]);

        if ($request->has('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return response()->json([
            'success' => true,
            'data' => $user->fresh(),
            'message' => 'User updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): JsonResponse
    {
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }

    /**
     * Get user profile
     */
    public function profile(): JsonResponse
    {
        $user = auth()->user();
        $user->load(['userLessons.lesson', 'cardUsage.card']);
        
        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'User profile retrieved successfully'
        ]);
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['sometimes', 'confirmed', Rules\Password::defaults()],
            'preferred_language' => ['sometimes', 'string', 'in:es,en,fr'],
            'communication_preferences' => ['sometimes', 'array'],
            'accessibility_settings' => ['sometimes', 'array'],
        ]);

        $updateData = $request->only([
            'name', 'email', 'preferred_language', 
            'communication_preferences', 'accessibility_settings'
        ]);

        if ($request->has('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return response()->json([
            'success' => true,
            'data' => $user->fresh(),
            'message' => 'Profile updated successfully'
        ]);
    }

    /**
     * Get user statistics
     */
    public function statistics(User $user): JsonResponse
    {
        $statistics = [
            'total_lessons' => $user->userLessons()->count(),
            'completed_lessons' => $user->completedLessons()->count(),
            'in_progress_lessons' => $user->inProgressLessons()->count(),
            'total_card_usage' => $user->cardUsage()->count(),
            'recent_card_usage' => $user->cardUsage()
                ->where('used_at', '>=', now()->subDays(7))
                ->count(),
            'average_score' => $user->userLessons()
                ->whereNotNull('score')
                ->avg('score'),
            'favorite_categories' => $user->cardUsage()
                ->with('card')
                ->get()
                ->groupBy('card.category')
                ->map->count()
                ->sortDesc()
                ->take(5),
        ];

        return response()->json([
            'success' => true,
            'data' => $statistics,
            'message' => 'User statistics retrieved successfully'
        ]);
    }
}
