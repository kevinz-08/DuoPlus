@extends('layouts.app')

@section('title', __('messages.welcome'))

@section('content')
<div class="text-center mb-8">
    <h1 class="text-3xl font-bold text-blue-600 mb-4">{{ __('messages.welcome') }}</h1>
    <p class="text-lg text-gray-600 mb-6">{{ __('messages.welcome_message') }}</p>
    
    @guest
        <div class="space-x-4">
            <a href="{{ route('login') }}" class="btn">{{ __('messages.nav.login') }}</a>
            <a href="{{ route('register') }}" class="btn btn-secondary">{{ __('messages.nav.register') }}</a>
        </div>
    @endguest
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="card bg-blue-50">
        <h2 class="text-xl font-semibold mb-4 text-blue-600">{{ __('messages.cards.title') }}</h2>
        <p class="mb-4">Explora nuestras tarjetas de comunicación interactivas diseñadas para facilitar el aprendizaje y la comunicación.</p>
        <a href="{{ route('cards.index') }}" class="btn">Ver Tarjetas</a>
    </div>

    <div class="card bg-green-50">
        <h2 class="text-xl font-semibold mb-4 text-green-600">{{ __('messages.lessons.title') }}</h2>
        <p class="mb-4">Accede a lecciones personalizadas que se adaptan a tu nivel y necesidades de aprendizaje.</p>
        <a href="{{ route('lessons.index') }}" class="btn">Ver Lecciones</a>
    </div>

    <div class="card bg-yellow-50">
        <h2 class="text-xl font-semibold mb-4 text-yellow-600">Accesibilidad</h2>
        <p class="mb-4">Diseñado con estándares de accesibilidad para usuarios con diferentes necesidades comunicativas.</p>
        <a href="{{ route('profile.edit') }}" class="btn">Configurar</a>
    </div>
</div>

@if(isset($featuredCards) && $featuredCards->count() > 0)
    <div class="mb-8">
        <h2 class="text-2xl font-bold mb-6">Tarjetas Destacadas</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($featuredCards as $card)
                <div class="card text-center">
                    @if($card->image_path)
                        <img src="{{ asset('storage/' . $card->image_path) }}" alt="{{ $card->title }}" class="w-full h-24 object-cover rounded mb-2">
                    @endif
                    <h3 class="font-semibold text-sm">{{ $card->title }}</h3>
                    <p class="text-xs text-gray-600">{{ __('messages.categories.' . $card->category) }}</p>
                    <a href="{{ route('cards.show', $card) }}" class="btn btn-sm mt-2">Ver</a>
                </div>
            @endforeach
        </div>
    </div>
@endif

@if(isset($featuredLessons) && $featuredLessons->count() > 0)
    <div class="mb-8">
        <h2 class="text-2xl font-bold mb-6">Lecciones Destacadas</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($featuredLessons as $lesson)
                <div class="card">
                    <h3 class="text-lg font-semibold mb-2">{{ $lesson->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ $lesson->description }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">{{ __('messages.difficulty.' . $lesson->difficulty_level) }}</span>
                        <a href="{{ route('lessons.show', $lesson) }}" class="btn btn-sm">Comenzar</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="card bg-red-50">
    <h2 class="text-xl font-semibold mb-4 text-red-600">Métodos de Comunicación</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="text-center">
            <div class="text-4xl mb-2">👁️</div>
            <h3 class="font-semibold">{{ __('messages.methods.visual') }}</h3>
            <p class="text-sm text-gray-600">Imágenes, colores y elementos visuales</p>
        </div>
        <div class="text-center">
            <div class="text-4xl mb-2">🔊</div>
            <h3 class="font-semibold">{{ __('messages.methods.auditory') }}</h3>
            <p class="text-sm text-gray-600">Audio, música y sonidos</p>
        </div>
        <div class="text-center">
            <div class="text-4xl mb-2">✋</div>
            <h3 class="font-semibold">{{ __('messages.methods.tactile') }}</h3>
            <p class="text-sm text-gray-600">Tacto, vibración y gestos</p>
        </div>
    </div>
</div>
@endsection
