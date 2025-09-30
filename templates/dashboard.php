<?php
$title = 'Panel - DuoPlus';
ob_start();
?>

<div class="fade-in-up">
    <!-- Welcome Header -->
    <div class="mb-8">
        <div class="flex items-center gap-4 mb-4">
            <div class="text-4xl"><?= htmlspecialchars($user['avatar']) ?></div>
            <div>
                <h1 class="text-3xl font-bold text-primary">
                    ¡Hola, <?= htmlspecialchars($user['name']) ?>!
                </h1>
                <p class="text-secondary">
                    Bienvenido de vuelta a tu panel de aprendizaje personalizado
                </p>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid mb-8">
        <div class="stat-card">
            <div class="stat-number">12</div>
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
        <div class="stat-card">
            <div class="stat-number">156</div>
            <div class="stat-label">Tarjetas Usadas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">5</div>
            <div class="stat-label">Días de Racha</div>
        </div>
    </div>

    <!-- Daily Lessons -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-primary">
                <i class="fas fa-calendar-day text-accent"></i>
                Lecciones Diarias
            </h2>
            <a href="?action=lessons" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i>
                Ver Todas
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($lessons as $lesson): ?>
                <div class="card">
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
                        <a href="?action=lessons&id=<?= $lesson['id'] ?>" class="btn flex-1">
                            <i class="fas fa-play"></i>
                            Comenzar
                        </a>
                        <button class="btn btn-secondary" onclick="showLessonDetails(<?= $lesson['id'] ?>)">
                            <i class="fas fa-info"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Recommended Cards -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-primary">
                <i class="fas fa-star text-accent"></i>
                Tarjetas Recomendadas
            </h2>
            <a href="?action=cards" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i>
                Ver Todas
            </a>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <?php foreach (array_slice($cards, 0, 6) as $card): ?>
                <div class="card text-center hover:scale-105 transition-transform">
                    <div class="mb-3">
                        <img src="<?= htmlspecialchars($card['image_url']) ?>" 
                             alt="<?= htmlspecialchars($card['title']) ?>" 
                             class="w-full h-20 object-cover rounded-lg">
                    </div>
                    <h3 class="font-semibold text-sm mb-1"><?= htmlspecialchars($card['title']) ?></h3>
                    <p class="text-xs text-muted capitalize mb-2"><?= htmlspecialchars($card['category']) ?></p>
                    <div class="flex justify-center items-center gap-1 mb-3">
                        <span class="text-xs bg-secondary text-primary px-2 py-1 rounded-full">
                            Nivel <?= $card['difficulty_level'] ?>
                        </span>
                    </div>
                    <a href="?action=cards&id=<?= $card['id'] ?>" class="btn btn-sm w-full">
                        <i class="fas fa-play"></i>
                        Usar
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-primary mb-6">
            <i class="fas fa-history text-accent"></i>
            Actividad Reciente
        </h2>
        
        <div class="card">
            <div class="space-y-4">
                <div class="flex items-center gap-4 py-3 border-b border-color">
                    <div class="w-10 h-10 bg-accent rounded-full flex items-center justify-center">
                        <i class="fas fa-id-card text-white"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold">Usaste la tarjeta "Manzana"</h4>
                        <p class="text-sm text-muted">Método visual • Hace 2 horas</p>
                    </div>
                    <span class="text-xs text-success">+5 pts</span>
                </div>
                
                <div class="flex items-center gap-4 py-3 border-b border-color">
                    <div class="w-10 h-10 bg-success rounded-full flex items-center justify-center">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold">Completaste "Lección Diaria - Animales"</h4>
                        <p class="text-sm text-muted">Puntuación: 85% • Hace 4 horas</p>
                    </div>
                    <span class="text-xs text-success">+20 pts</span>
                </div>
                
                <div class="flex items-center gap-4 py-3 border-b border-color">
                    <div class="w-10 h-10 bg-warning rounded-full flex items-center justify-center">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold">¡Nuevo logro desbloqueado!</h4>
                        <p class="text-sm text-muted">"Primer día completo" • Ayer</p>
                    </div>
                    <span class="text-xs text-warning">🏆</span>
                </div>
                
                <div class="flex items-center gap-4 py-3">
                    <div class="w-10 h-10 bg-accent rounded-full flex items-center justify-center">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold">Usaste la tarjeta "Perro"</h4>
                        <p class="text-sm text-muted">Método auditivo • Ayer</p>
                    </div>
                    <span class="text-xs text-success">+5 pts</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="?action=cards" class="card hover:shadow-lg transition-all text-center group">
            <div class="text-4xl mb-4 group-hover:scale-110 transition-transform">🃏</div>
            <h3 class="text-lg font-semibold mb-2">Explorar Tarjetas</h3>
            <p class="text-secondary">Descubre todas las tarjetas disponibles</p>
        </a>

        <a href="?action=lessons" class="card hover:shadow-lg transition-all text-center group">
            <div class="text-4xl mb-4 group-hover:scale-110 transition-transform">📚</div>
            <h3 class="text-lg font-semibold mb-2">Ver Lecciones</h3>
            <p class="text-secondary">Accede a todas las lecciones</p>
        </a>

        <a href="?action=profile" class="card hover:shadow-lg transition-all text-center group">
            <div class="text-4xl mb-4 group-hover:scale-110 transition-transform">⚙️</div>
            <h3 class="text-lg font-semibold mb-2">Configurar Perfil</h3>
            <p class="text-secondary">Personaliza tu experiencia</p>
        </a>
    </div>
</div>

<script>
function showLessonDetails(lessonId) {
    // Simular modal de detalles
    alert('Mostrando detalles de la lección ' + lessonId);
}

// Cargar datos del progreso via API
document.addEventListener('DOMContentLoaded', function() {
    fetch('?api=1&endpoint=progress')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Progreso cargado:', data.data);
                // Aquí podrías actualizar la UI con datos reales
            }
        })
        .catch(error => {
            console.error('Error cargando progreso:', error);
        });
});
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
?>