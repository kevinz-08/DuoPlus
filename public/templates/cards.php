<?php
$title = 'Tarjetas - DuoPlus';
ob_start();
?>

<div class="fade-in-up">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-primary mb-2">
                    <i class="fas fa-id-card text-accent"></i>
                    Tarjetas de Comunicación
                </h1>
                <p class="text-secondary">
                    Explora nuestras tarjetas interactivas con soporte multimedia y multilingüe
                </p>
            </div>
            <div class="flex gap-2">
                <select class="form-select" id="categoryFilter" onchange="filterCards()">
                    <option value="">Todas las categorías</option>
                    <option value="comida">Comida</option>
                    <option value="animales">Animales</option>
                    <option value="objetos">Objetos</option>
                    <option value="acciones">Acciones</option>
                    <option value="emociones">Emociones</option>
                    <option value="colores">Colores</option>
                </select>
                <select class="form-select" id="difficultyFilter" onchange="filterCards()">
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
            <div class="stat-number"><?= count($cards) ?></div>
            <div class="stat-label">Total Tarjetas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">6</div>
            <div class="stat-label">Categorías</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">3</div>
            <div class="stat-label">Idiomas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">156</div>
            <div class="stat-label">Usos Totales</div>
        </div>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="cardsGrid">
        <?php foreach ($cards as $card): ?>
            <div class="card hover:shadow-lg transition-all" data-category="<?= $card['category'] ?>" data-difficulty="<?= $card['difficulty_level'] ?>">
                <div class="mb-4">
                    <img src="<?= htmlspecialchars($card['image_url']) ?>" 
                         alt="<?= htmlspecialchars($card['title']) ?>" 
                         class="w-full h-32 object-cover rounded-lg mb-3">
                </div>
                
                <div class="mb-4">
                    <h3 class="text-lg font-semibold mb-2"><?= htmlspecialchars($card['title']) ?></h3>
                    <p class="text-secondary text-sm mb-3"><?= htmlspecialchars($card['description']) ?></p>
                    
                    <div class="flex flex-wrap gap-2 mb-3">
                        <span class="text-xs bg-accent text-white px-2 py-1 rounded-full">
                            <?= ucfirst($card['category']) ?>
                        </span>
                        <span class="text-xs bg-secondary text-primary px-2 py-1 rounded-full">
                            Nivel <?= $card['difficulty_level'] ?>
                        </span>
                        <span class="text-xs bg-success text-white px-2 py-1 rounded-full">
                            <?= ucfirst($card['interaction_method']) ?>
                        </span>
                    </div>
                </div>

                <!-- Translations -->
                <div class="mb-4">
                    <h4 class="text-sm font-semibold mb-2 text-muted">Traducciones:</h4>
                    <div class="space-y-1">
                        <?php foreach ($card['translations'] as $lang => $translation): ?>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-muted"><?= strtoupper($lang) ?>:</span>
                                <span class="font-medium"><?= htmlspecialchars($translation['phrase']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Usage Stats -->
                <div class="mb-4 p-3 bg-secondary rounded-lg">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-muted">Usos:</span>
                        <span class="font-semibold text-accent"><?= $card['usage_count'] ?></span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-muted">RFID:</span>
                        <span class="font-mono text-xs"><?= htmlspecialchars($card['rfid_code']) ?></span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex gap-2">
                    <button class="btn flex-1" onclick="useCard(<?= $card['id'] ?>)">
                        <i class="fas fa-play"></i>
                        Usar
                    </button>
                    <button class="btn btn-secondary" onclick="showCardDetails(<?= $card['id'] ?>)">
                        <i class="fas fa-info"></i>
                    </button>
                    <button class="btn btn-secondary" onclick="playAudio(<?= $card['id'] ?>)">
                        <i class="fas fa-volume-up"></i>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Empty State -->
    <div id="emptyState" class="text-center py-12 hidden">
        <div class="text-6xl mb-4">🔍</div>
        <h3 class="text-xl font-semibold mb-2">No se encontraron tarjetas</h3>
        <p class="text-secondary mb-4">Intenta ajustar los filtros de búsqueda</p>
        <button class="btn btn-secondary" onclick="clearFilters()">
            <i class="fas fa-refresh"></i>
            Limpiar Filtros
        </button>
    </div>
</div>

<!-- Card Details Modal -->
<div id="cardModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-primary rounded-lg p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold" id="modalTitle">Detalles de la Tarjeta</h3>
            <button onclick="closeModal()" class="text-muted hover:text-primary">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div id="modalContent">
            <!-- Content will be loaded here -->
        </div>
        
        <div class="flex gap-2 mt-6">
            <button class="btn flex-1" onclick="useCardFromModal()">
                <i class="fas fa-play"></i>
                Usar Tarjeta
            </button>
            <button class="btn btn-secondary" onclick="closeModal()">
                <i class="fas fa-times"></i>
                Cerrar
            </button>
        </div>
    </div>
</div>

<script>
// Filter cards based on category and difficulty
function filterCards() {
    const categoryFilter = document.getElementById('categoryFilter').value;
    const difficultyFilter = document.getElementById('difficultyFilter').value;
    const cards = document.querySelectorAll('#cardsGrid .card');
    const emptyState = document.getElementById('emptyState');
    let visibleCount = 0;

    cards.forEach(card => {
        const category = card.getAttribute('data-category');
        const difficulty = card.getAttribute('data-difficulty');
        
        const categoryMatch = !categoryFilter || category === categoryFilter;
        const difficultyMatch = !difficultyFilter || difficulty === difficultyFilter;
        
        if (categoryMatch && difficultyMatch) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    // Show/hide empty state
    if (visibleCount === 0) {
        document.getElementById('cardsGrid').style.display = 'none';
        emptyState.classList.remove('hidden');
    } else {
        document.getElementById('cardsGrid').style.display = 'grid';
        emptyState.classList.add('hidden');
    }
}

// Clear all filters
function clearFilters() {
    document.getElementById('categoryFilter').value = '';
    document.getElementById('difficultyFilter').value = '';
    filterCards();
}

// Use a card
function useCard(cardId) {
    // Simulate card usage
    const card = document.querySelector(`[data-card-id="${cardId}"]`);
    if (card) {
        card.classList.add('pulse');
        setTimeout(() => card.classList.remove('pulse'), 2000);
    }
    
    // Show success message
    showNotification('Tarjeta utilizada exitosamente', 'success');
    
    // Here you would typically make an API call to track usage
    console.log('Using card:', cardId);
}

// Show card details in modal
function showCardDetails(cardId) {
    // In a real app, you'd fetch this data from the API
    const cardData = {
        id: cardId,
        title: 'Manzana',
        description: 'Fruta roja y dulce',
        category: 'comida',
        difficulty: 1,
        translations: {
            es: 'Manzana',
            en: 'Apple',
            fr: 'Pomme'
        },
        usage_count: 45,
        rfid_code: 'RFID_APPLE_001'
    };
    
    document.getElementById('modalTitle').textContent = cardData.title;
    document.getElementById('modalContent').innerHTML = `
        <div class="space-y-4">
            <div>
                <h4 class="font-semibold mb-2">Descripción:</h4>
                <p class="text-secondary">${cardData.description}</p>
            </div>
            
            <div>
                <h4 class="font-semibold mb-2">Traducciones:</h4>
                <div class="space-y-1">
                    <div class="flex justify-between">
                        <span>Español:</span>
                        <span class="font-medium">${cardData.translations.es}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Inglés:</span>
                        <span class="font-medium">${cardData.translations.en}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Francés:</span>
                        <span class="font-medium">${cardData.translations.fr}</span>
                    </div>
                </div>
            </div>
            
            <div>
                <h4 class="font-semibold mb-2">Información:</h4>
                <div class="space-y-1 text-sm">
                    <div class="flex justify-between">
                        <span>Categoría:</span>
                        <span class="capitalize">${cardData.category}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Dificultad:</span>
                        <span>Nivel ${cardData.difficulty}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Usos:</span>
                        <span>${cardData.usage_count}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>RFID:</span>
                        <span class="font-mono text-xs">${cardData.rfid_code}</span>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('cardModal').classList.remove('hidden');
    document.getElementById('cardModal').classList.add('flex');
}

// Close modal
function closeModal() {
    document.getElementById('cardModal').classList.add('hidden');
    document.getElementById('cardModal').classList.remove('flex');
}

// Use card from modal
function useCardFromModal() {
    closeModal();
    showNotification('Tarjeta utilizada exitosamente', 'success');
}

// Play audio for a card
function playAudio(cardId) {
    // In a real app, you'd play the actual audio file
    showNotification('Reproduciendo audio...', 'info');
    console.log('Playing audio for card:', cardId);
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
    // Add data attributes to cards for filtering
    const cards = document.querySelectorAll('#cardsGrid .card');
    cards.forEach((card, index) => {
        card.setAttribute('data-card-id', index + 1);
    });
});
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
?>