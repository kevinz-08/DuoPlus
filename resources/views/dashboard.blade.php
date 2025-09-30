@extends('layouts.app')

@section('title', __('messages.nav.dashboard'))

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-blue-600 mb-4">{{ __('messages.nav.dashboard') }}</h1>
    <p class="text-lg text-gray-600">Bienvenido, {{ auth()->user()->name }}. Aquí puedes ver tu progreso y acceder a tus lecciones.</p>
</div>

<!-- Estadísticas de progreso -->
@if(isset($progress))
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="card bg-blue-50 text-center">
            <div class="text-3xl font-bold text-blue-600">{{ $progress['total_lessons'] }}</div>
            <div class="text-sm text-gray-600">Total Lecciones</div>
        </div>
        <div class="card bg-green-50 text-center">
            <div class="text-3xl font-bold text-green-600">{{ $progress['completed_lessons'] }}</div>
            <div class="text-sm text-gray-600">Completadas</div>
        </div>
        <div class="card bg-yellow-50 text-center">
            <div class="text-3xl font-bold text-yellow-600">{{ $progress['in_progress_lessons'] }}</div>
            <div class="text-sm text-gray-600">En Progreso</div>
        </div>
        <div class="card bg-purple-50 text-center">
            <div class="text-3xl font-bold text-purple-600">{{ round($progress['completion_rate'], 1) }}%</div>
            <div class="text-sm text-gray-600">Tasa de Completado</div>
        </div>
    </div>
@endif

<!-- Lecciones diarias -->
@if(isset($dailyLessons) && $dailyLessons->count() > 0)
    <div class="mb-8">
        <h2 class="text-2xl font-bold mb-6">{{ __('messages.lessons.daily') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($dailyLessons as $userLesson)
                <div class="card">
                    <h3 class="text-lg font-semibold mb-2">{{ $userLesson->lesson->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ $userLesson->lesson->description }}</p>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm text-gray-500">
                            {{ __('messages.difficulty.' . $userLesson->lesson->difficulty_level) }}
                        </span>
                        <span class="text-sm text-gray-500">
                            {{ $userLesson->lesson->estimated_duration }} min
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium 
                            @if($userLesson->status === 'completed') text-green-600
                            @elseif($userLesson->status === 'in_progress') text-yellow-600
                            @else text-gray-600 @endif">
                            @if($userLesson->status === 'completed') Completada
                            @elseif($userLesson->status === 'in_progress') En Progreso
                            @else Asignada @endif
                        </span>
                        <a href="{{ route('lessons.start', $userLesson->lesson) }}" class="btn btn-sm">
                            @if($userLesson->status === 'completed') Ver
                            @elseif($userLesson->status === 'in_progress') Continuar
                            @else Comenzar @endif
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- Tarjetas recomendadas -->
@if(isset($recommendedCards) && $recommendedCards->count() > 0)
    <div class="mb-8">
        <h2 class="text-2xl font-bold mb-6">Tarjetas Recomendadas</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($recommendedCards as $card)
                <div class="card text-center">
                    @if($card->image_path)
                        <img src="{{ asset('storage/' . $card->image_path) }}" 
                             alt="{{ $card->title }}" 
                             class="w-full h-24 object-cover rounded mb-2">
                    @endif
                    <h3 class="font-semibold text-sm">{{ $card->title }}</h3>
                    <p class="text-xs text-gray-600">{{ __('messages.categories.' . $card->category) }}</p>
                    <a href="{{ route('cards.play', $card) }}" class="btn btn-sm mt-2">Jugar</a>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- Uso reciente -->
@if(isset($recentUsage) && $recentUsage->count() > 0)
    <div class="mb-8">
        <h2 class="text-2xl font-bold mb-6">Uso Reciente</h2>
        <div class="card">
            <div class="space-y-4">
                @foreach($recentUsage as $usage)
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 last:border-b-0">
                        <div>
                            <h4 class="font-semibold">{{ $usage->card->title }}</h4>
                            <p class="text-sm text-gray-600">
                                {{ __('messages.categories.' . $usage->card->category) }} • 
                                {{ __('messages.methods.' . $usage->interaction_method) }}
                            </p>
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ $usage->used_at->diffForHumans() }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<!-- Acciones rápidas -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <a href="{{ route('cards.index') }}" class="card hover:shadow-lg transition-shadow">
        <div class="text-center">
            <div class="text-4xl mb-4">🃏</div>
            <h3 class="text-lg font-semibold mb-2">{{ __('messages.nav.cards') }}</h3>
            <p class="text-gray-600">Explora todas las tarjetas disponibles</p>
        </div>
    </a>

    <a href="{{ route('lessons.index') }}" class="card hover:shadow-lg transition-shadow">
        <div class="text-center">
            <div class="text-4xl mb-4">📚</div>
            <h3 class="text-lg font-semibold mb-2">{{ __('messages.nav.lessons') }}</h3>
            <p class="text-gray-600">Accede a todas las lecciones</p>
        </div>
    </a>

    <a href="{{ route('profile.edit') }}" class="card hover:shadow-lg transition-shadow">
        <div class="text-center">
            <div class="text-4xl mb-4">⚙️</div>
            <h3 class="text-lg font-semibold mb-2">{{ __('messages.nav.profile') }}</h3>
            <p class="text-gray-600">Configura tu perfil y preferencias</p>
        </div>
    </a>
</div>
@endsection
