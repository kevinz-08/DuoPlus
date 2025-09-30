<?php
$title = 'Lecciones - DuoPlus';
ob_start();
?>

<div class="fade-in-up">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-primary mb-2">
                    <i class="fas fa-book text-accent"></i>
                    Lecciones de Aprendizaje
                </h1>
                <p class="text-secondary">
                    Accede a lecciones personalizadas diseñadas para tu nivel y necesidades
                </p>
            </div>
            <div class="flex gap-2">
                <select class="form-select" id="typeFilter" onchange="filterLessons()">
                    <option value="">Todos los tipos</option>
                    <option value="daily">Diarias</option>
                    <option value="reinforcement">Refuerzo</option>
                    <option value="advanced">Avanzadas</option>
                </select>
                <select class="form-select" id="difficultyFilter" onchange="filterLessons()">
                    <option value="">Todos los niveles</option>
                    <option value="1">Nivel 1</option>
                    <option value="2">Nivel 2</option>
                    <option value="3">Nivel 3</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid mb-8">
        <div class="stat-card">
            <div class="stat-number"><?= count($lessons) ?></div>
            <div class="stat-label">Total Lecciones</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">8</div>
            <div class="stat-label">Completadas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">2</div>
            <div class="stat-label">En Progreso</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">67%</div>
            <div class="stat-label">Tasa de Completado</div>
        </div>
    </div>

    <!-- Daily Lessons -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-primary mb-6">
            <i class="fas fa-calendar-day text-accent"></i>
            Lecciones Diarias
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="lessonsGrid">
            <?php foreach ($lessons as $lesson): ?>
                <div class="card hover:shadow-lg transition-all" data-type="<?= $lesson['type'] ?>" data-difficulty="<?= $lesson['difficulty_level'] ?>">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-semibold"><?= htmlspecialchars($lesson['title']) ?></h3>
                        <span class="text-xs bg-accent text-white px-2 py-1 rounded-full">
                            <?= ucfirst($lesson['type']) ?>
                        </span>
                    </div>
                    
                    <p class="text-secondary mb-4"><?= htmlspecialchars($lesson['description']) ?></p>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-muted">Dificultad:</span>
                            <span class="font-medium">Nivel <?= $lesson['difficulty_level'] ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-muted">Duración:</span>
                            <span class="font-medium"><?= $lesson['estimated_duration'] ?> min</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-muted">Progreso:</span>
                            <span class="font-medium text-success"><?= $lesson['completion_rate'] ?>%</span>
                        </div>
                    </div>
                    
                    <div class="w-full bg-tertiary rounded-full h-2 mb-4">
                        <div class="bg-accent h-2 rounded-full" style="width: <?= $lesson['completion_rate'] ?>%"></div>
                    </div>
                    
                    <div class="flex gap-2">
                        <button class="btn flex-1" onclick="startLesson(<?= $lesson['id'] ?>)">
                            <i class="fas fa-play"></i>
                            Comenzar
                        </button>
                        <button class="btn btn-secondary" onclick="showLessonDetails(<?= $lesson['id'] ?>)">
                            <i class="fas fa-info"></i>
                        </button>
                        <button class="btn btn-secondary" onclick="resumeLesson(<?= $lesson['id'] ?>)">
                            <i class="fas fa-redo"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Empty State -->
    <div id="emptyState" class="text-center py-12 hidden">
        <div class="text-6xl mb-4">📚</div>
        <h3 class="text-xl font-semibold mb-2">No se encontraron lecciones</h3>
        <p class="text-secondary mb-4">Intenta ajustar los filtros de búsqueda</p>
        <button class="btn btn-secondary" onclick="clearFilters()">
            <i class="fas fa-refresh"></i>
            Limpiar Filtros
        </button>
    </div>
</div>

<!-- Lesson Details Modal -->
<div id="lessonModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-primary rounded-lg p-6 max-w-2xl w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold" id="modalTitle">Detalles de la Lección</h3>
            <button onclick="closeModal()" class="text-muted hover:text-primary">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div id="modalContent">
            <!-- Content will be loaded here -->
        </div>
        
        <div class="flex gap-2 mt-6">
            <button class="btn flex-1" onclick="startLessonFromModal()">
                <i class="fas fa-play"></i>
                Comenzar Lección
            </button>
            <button class="btn btn-secondary" onclick="closeModal()">
                <i class="fas fa-times"></i>
                Cerrar
            </button>
        </div>
    </div>
</div>

<!-- Lesson Progress Modal -->
<div id="progressModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-primary rounded-lg p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold">Progreso de la Lección</h3>
            <button onclick="closeProgressModal()" class="text-muted hover:text-primary">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="space-y-4">
            <div class="text-center">
                <div class="text-4xl font-bold text-accent mb-2" id="progressPercentage">0%</div>
                <div class="text-muted">Completado</div>
            </div>
            
            <div class="w-full bg-tertiary rounded-full h-4">
                <div class="bg-accent h-4 rounded-full transition-all duration-500" id="progressBar" style="width: 0%"></div>
            </div>
            
            <div class="text-center text-sm text-muted">
                <span id="currentStep">0</span> de <span id="totalSteps">0</span> pasos completados
            </div>
        </div>
        
        <div class="flex gap-2 mt-6">
            <button class="btn flex-1" onclick="continueLesson()">
                <i class="fas fa-play"></i>
                Continuar
            </button>
            <button class="btn btn-secondary" onclick="pauseLesson()">
                <i class="fas fa-pause"></i>
                Pausar
            </button>
        </div>
    </div>
</div>

<script>
// Filter lessons based on type and difficulty
function filterLessons() {
    const typeFilter = document.getElementById('typeFilter').value;
    const difficultyFilter = document.getElementById('difficultyFilter').value;
    const lessons = document.querySelectorAll('#lessonsGrid .card');
    const emptyState = document.getElementById('emptyState');
    let visibleCount = 0;

    lessons.forEach(lesson => {
        const type = lesson.getAttribute('data-type');
        const difficulty = lesson.getAttribute('data-difficulty');
        
        const typeMatch = !typeFilter || type === typeFilter;
        const difficultyMatch = !difficultyFilter || difficulty === difficultyFilter;
        
        if (typeMatch && difficultyMatch) {
            lesson.style.display = 'block';
            visibleCount++;
        } else {
            lesson.style.display = 'none';
        }
    });

    // Show/hide empty state
    if (visibleCount === 0) {
        document.getElementById('lessonsGrid').style.display = 'none';
        emptyState.classList.remove('hidden');
    } else {
        document.getElementById('lessonsGrid').style.display = 'grid';
        emptyState.classList.add('hidden');
    }
}

// Clear all filters
function clearFilters() {
    document.getElementById('typeFilter').value = '';
    document.getElementById('difficultyFilter').value = '';
    filterLessons();
}

// Start a lesson
function startLesson(lessonId) {
    // Simulate starting a lesson
    showNotification('Iniciando lección...', 'info');
    
    // In a real app, you'd redirect to the lesson interface
    console.log('Starting lesson:', lessonId);
    
    // Show progress modal
    showProgressModal();
}

// Resume a lesson
function resumeLesson(lessonId) {
    showNotification('Reanudando lección...', 'info');
    console.log('Resuming lesson:', lessonId);
    showProgressModal();
}

// Show lesson details in modal
function showLessonDetails(lessonId) {
    // In a real app, you'd fetch this data from the API
    const lessonData = {
        id: lessonId,
        title: 'Lección Diaria - Comida Básica',
        description: 'Aprende palabras básicas sobre comida',
        type: 'daily',
        difficulty: 1,
        duration: 10,
        completion_rate: 85,
        cards: ['Manzana', 'Perro', 'Casa'],
        objectives: [
            'Identificar alimentos básicos',
            'Asociar palabras con imágenes',
            'Practicar pronunciación'
        ]
    };
    
    document.getElementById('modalTitle').textContent = lessonData.title;
    document.getElementById('modalContent').innerHTML = `
        <div class="space-y-4">
            <div>
                <h4 class="font-semibold mb-2">Descripción:</h4>
                <p class="text-secondary">${lessonData.description}</p>
            </div>
            
            <div>
                <h4 class="font-semibold mb-2">Objetivos:</h4>
                <ul class="list-disc list-inside space-y-1 text-sm">
                    ${lessonData.objectives.map(obj => `<li>${obj}</li>`).join('')}
                </ul>
            </div>
            
            <div>
                <h4 class="font-semibold mb-2">Tarjetas incluidas:</h4>
                <div class="flex flex-wrap gap-2">
                    ${lessonData.cards.map(card => `<span class="text-xs bg-accent text-white px-2 py-1 rounded-full">${card}</span>`).join('')}
                </div>
            </div>
            
            <div>
                <h4 class="font-semibold mb-2">Información:</h4>
                <div class="space-y-1 text-sm">
                    <div class="flex justify-between">
                        <span>Tipo:</span>
                        <span class="capitalize">${lessonData.type}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Dificultad:</span>
                        <span>Nivel ${lessonData.difficulty}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Duración:</span>
                        <span>${lessonData.duration} minutos</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Progreso:</span>
                        <span class="text-success">${lessonData.completion_rate}%</span>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('lessonModal').classList.remove('hidden');
    document.getElementById('lessonModal').classList.add('flex');
}

// Close modal
function closeModal() {
    document.getElementById('lessonModal').classList.add('hidden');
    document.getElementById('lessonModal').classList.remove('flex');
}

// Start lesson from modal
function startLessonFromModal() {
    closeModal();
    showNotification('Iniciando lección...', 'info');
    showProgressModal();
}

// Show progress modal
function showProgressModal() {
    document.getElementById('progressModal').classList.remove('hidden');
    document.getElementById('progressModal').classList.add('flex');
    
    // Simulate progress
    let progress = 0;
    const interval = setInterval(() => {
        progress += Math.random() * 10;
        if (progress > 100) progress = 100;
        
        document.getElementById('progressPercentage').textContent = Math.round(progress) + '%';
        document.getElementById('progressBar').style.width = progress + '%';
        document.getElementById('currentStep').textContent = Math.round(progress / 10);
        document.getElementById('totalSteps').textContent = '10';
        
        if (progress >= 100) {
            clearInterval(interval);
            setTimeout(() => {
                closeProgressModal();
                showNotification('¡Lección completada!', 'success');
            }, 1000);
        }
    }, 500);
}

// Close progress modal
function closeProgressModal() {
    document.getElementById('progressModal').classList.add('hidden');
    document.getElementById('progressModal').classList.remove('flex');
}

// Continue lesson
function continueLesson() {
    showNotification('Continuando lección...', 'info');
}

// Pause lesson
function pauseLesson() {
    showNotification('Lección pausada', 'info');
    closeProgressModal();
}

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
        type === 'success' ? 'bg-success text-white' :
        type === 'error' ? 'bg-error text-white' :
        'bg-accent text-white'
    }`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Add data attributes to lessons for filtering
    const lessons = document.querySelectorAll('#lessonsGrid .card');
    lessons.forEach((lesson, index) => {
        lesson.setAttribute('data-lesson-id', index + 1);
    });
});
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
?>