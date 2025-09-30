<?php
$title = 'Inicio - DuoPlus';
ob_start();
?>

<div class="fade-in-up">
    <!-- Hero Section -->
    <div class="text-center mb-12">
        <div class="mb-6">
            <h1 class="text-4xl font-bold text-primary mb-4">
                Bienvenido a <span class="text-accent">DuoPlus</span>
            </h1>
            <p class="text-xl text-secondary mb-8">
                Plataforma profesional de comunicación y aprendizaje para personas con trastornos del lenguaje
            </p>
        </div>
        
        <?php if (!getCurrentUser()): ?>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="?action=login" class="btn btn-lg">
                    <i class="fas fa-sign-in-alt"></i>
                    Iniciar Sesión
                </a>
                <a href="?action=register" class="btn btn-secondary btn-lg">
                    <i class="fas fa-user-plus"></i>
                    Registrarse
                </a>
            </div>
        <?php else: ?>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="?action=dashboard" class="btn btn-lg">
                    <i class="fas fa-tachometer-alt"></i>
                    Ir al Panel
                </a>
                <a href="?action=cards" class="btn btn-secondary btn-lg">
                    <i class="fas fa-id-card"></i>
                    Ver Tarjetas
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Features Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <div class="card text-center">
            <div class="text-6xl mb-4">🃏</div>
            <h2 class="text-xl font-semibold mb-4 text-accent">Tarjetas Interactivas</h2>
            <p class="text-secondary mb-6">
                Explora nuestras tarjetas de comunicación con soporte multimedia, 
                traducciones multilingües y códigos RFID únicos.
            </p>
            <a href="?action=cards" class="btn">
                <i class="fas fa-eye"></i>
                Ver Tarjetas
            </a>
        </div>

        <div class="card text-center">
            <div class="text-6xl mb-4">📚</div>
            <h2 class="text-xl font-semibold mb-4 text-accent">Lecciones Personalizadas</h2>
            <p class="text-secondary mb-6">
                Accede a lecciones adaptativas que se ajustan a tu nivel y 
                necesidades de aprendizaje específicas.
            </p>
            <a href="?action=lessons" class="btn">
                <i class="fas fa-book-open"></i>
                Ver Lecciones
            </a>
        </div>

        <div class="card text-center">
            <div class="text-6xl mb-4">♿</div>
            <h2 class="text-xl font-semibold mb-4 text-accent">Accesibilidad Total</h2>
            <p class="text-secondary mb-6">
                Diseñado con estándares de accesibilidad para usuarios con 
                diferentes necesidades comunicativas y cognitivas.
            </p>
            <a href="?action=register" class="btn">
                <i class="fas fa-universal-access"></i>
                Comenzar
            </a>
        </div>
    </div>

    <!-- Featured Cards -->
    <?php if (!empty($cards)): ?>
    <div class="mb-12">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-primary">Tarjetas Destacadas</h2>
            <a href="?action=cards" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i>
                Ver Todas
            </a>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            <?php foreach ($cards as $card): ?>
                <div class="card text-center hover:scale-105 transition-transform">
                    <div class="mb-4">
                        <img src="<?= htmlspecialchars($card['image_url']) ?>" 
                             alt="<?= htmlspecialchars($card['title']) ?>" 
                             class="w-full h-24 object-cover rounded-lg mb-3">
                    </div>
                    <h3 class="font-semibold text-sm mb-1"><?= htmlspecialchars($card['title']) ?></h3>
                    <p class="text-xs text-muted capitalize mb-2"><?= htmlspecialchars($card['category']) ?></p>
                    <div class="flex justify-center items-center gap-2 mb-3">
                        <span class="text-xs bg-secondary text-primary px-2 py-1 rounded-full">
                            Nivel <?= $card['difficulty_level'] ?>
                        </span>
                        <span class="text-xs text-muted">
                            <i class="fas fa-play"></i> <?= $card['usage_count'] ?>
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
    <?php endif; ?>

    <!-- Featured Lessons -->
    <?php if (!empty($lessons)): ?>
    <div class="mb-12">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-primary">Lecciones Destacadas</h2>
            <a href="?action=lessons" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i>
                Ver Todas
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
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
                    
                    <a href="?action=lessons&id=<?= $lesson['id'] ?>" class="btn w-full">
                        <i class="fas fa-play"></i>
                        Comenzar Lección
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Communication Methods -->
    <div class="card bg-secondary">
        <h2 class="text-2xl font-bold text-primary mb-6 text-center">Métodos de Comunicación</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="text-6xl mb-4">👁️</div>
                <h3 class="text-lg font-semibold mb-2">Visual</h3>
                <p class="text-secondary text-sm">
                    Imágenes, colores contrastantes, iconos grandes y elementos visuales 
                    diseñados para facilitar la comprensión.
                </p>
            </div>
            <div class="text-center">
                <div class="text-6xl mb-4">🔊</div>
                <h3 class="text-lg font-semibold mb-2">Auditivo</h3>
                <p class="text-secondary text-sm">
                    Audio, música, sonidos y texto a voz para usuarios que prefieren 
                    el canal auditivo de comunicación.
                </p>
            </div>
            <div class="text-center">
                <div class="text-6xl mb-4">✋</div>
                <h3 class="text-lg font-semibold mb-2">Táctil</h3>
                <p class="text-secondary text-sm">
                    Tacto, vibración, gestos y retroalimentación háptica para 
                    una experiencia multisensorial completa.
                </p>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="stats-grid mt-12">
        <div class="stat-card">
            <div class="stat-number">500+</div>
            <div class="stat-label">Usuarios Activos</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">1,200+</div>
            <div class="stat-label">Tarjetas Creadas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">50+</div>
            <div class="stat-label">Lecciones Disponibles</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">95%</div>
            <div class="stat-label">Satisfacción del Usuario</div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>