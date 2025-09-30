<?php
$title = 'Administración - DuoPlus';
ob_start();
?>

<div class="fade-in-up">
    <!-- Admin Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-primary mb-2">
                    <i class="fas fa-cog text-accent"></i>
                    Panel de Administración
                </h1>
                <p class="text-secondary">
                    Gestiona usuarios, tarjetas, lecciones y configuración del sistema
                </p>
            </div>
            <div class="flex gap-2">
                <button class="btn btn-secondary" onclick="exportData()">
                    <i class="fas fa-download"></i>
                    Exportar Datos
                </button>
                <button class="btn btn-secondary" onclick="importData()">
                    <i class="fas fa-upload"></i>
                    Importar Datos
                </button>
            </div>
        </div>
    </div>

    <!-- Admin Stats -->
    <div class="stats-grid mb-8">
        <div class="stat-card">
            <div class="stat-number"><?= count($users) ?></div>
            <div class="stat-label">Total Usuarios</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= count($cards) ?></div>
            <div class="stat-label">Total Tarjetas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= count($lessons) ?></div>
            <div class="stat-label">Total Lecciones</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">95%</div>
            <div class="stat-label">Satisfacción</div>
        </div>
    </div>

    <!-- Admin Tabs -->
    <div class="card mb-8">
        <div class="flex border-b border-color">
            <button class="tab-btn active" onclick="showTab('users')">
                <i class="fas fa-users"></i>
                Usuarios
            </button>
            <button class="tab-btn" onclick="showTab('cards')">
                <i class="fas fa-id-card"></i>
                Tarjetas
            </button>
            <button class="tab-btn" onclick="showTab('lessons')">
                <i class="fas fa-book"></i>
                Lecciones
            </button>
            <button class="tab-btn" onclick="showTab('settings')">
                <i class="fas fa-cog"></i>
                Configuración
            </button>
        </div>
    </div>

    <!-- Users Tab -->
    <div id="usersTab" class="tab-content">
        <div class="card">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold">Gestión de Usuarios</h2>
                <button class="btn" onclick="addUser()">
                    <i class="fas fa-plus"></i>
                    Agregar Usuario
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-color">
                            <th class="text-left py-3 px-4">Usuario</th>
                            <th class="text-left py-3 px-4">Email</th>
                            <th class="text-left py-3 px-4">Rol</th>
                            <th class="text-left py-3 px-4">Idioma</th>
                            <th class="text-left py-3 px-4">Registro</th>
                            <th class="text-left py-3 px-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr class="border-b border-color hover:bg-secondary">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="text-2xl"><?= htmlspecialchars($user['avatar']) ?></div>
                                        <div>
                                            <div class="font-semibold"><?= htmlspecialchars($user['name']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4"><?= htmlspecialchars($user['email']) ?></td>
                                <td class="py-3 px-4">
                                    <span class="text-xs bg-accent text-white px-2 py-1 rounded-full">
                                        <?= ucfirst($user['role']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4"><?= strtoupper($user['preferred_language']) ?></td>
                                <td class="py-3 px-4"><?= date('M Y', strtotime($user['created_at'])) ?></td>
                                <td class="py-3 px-4">
                                    <div class="flex gap-2">
                                        <button class="btn btn-sm btn-secondary" onclick="editUser(<?= $user['id'] ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-error" onclick="deleteUser(<?= $user['id'] ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Cards Tab -->
    <div id="cardsTab" class="tab-content hidden">
        <div class="card">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold">Gestión de Tarjetas</h2>
                <button class="btn" onclick="addCard()">
                    <i class="fas fa-plus"></i>
                    Agregar Tarjeta
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($cards as $card): ?>
                    <div class="card hover:shadow-lg transition-all">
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

                        <div class="flex gap-2">
                            <button class="btn btn-sm flex-1" onclick="editCard(<?= $card['id'] ?>)">
                                <i class="fas fa-edit"></i>
                                Editar
                            </button>
                            <button class="btn btn-sm btn-error" onclick="deleteCard(<?= $card['id'] ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Lessons Tab -->
    <div id="lessonsTab" class="tab-content hidden">
        <div class="card">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold">Gestión de Lecciones</h2>
                <button class="btn" onclick="addLesson()">
                    <i class="fas fa-plus"></i>
                    Agregar Lección
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($lessons as $lesson): ?>
                    <div class="card hover:shadow-lg transition-all">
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
                            <button class="btn btn-sm flex-1" onclick="editLesson(<?= $lesson['id'] ?>)">
                                <i class="fas fa-edit"></i>
                                Editar
                            </button>
                            <button class="btn btn-sm btn-error" onclick="deleteLesson(<?= $lesson['id'] ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Settings Tab -->
    <div id="settingsTab" class="tab-content hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- System Settings -->
            <div class="card">
                <h2 class="text-xl font-semibold mb-6">
                    <i class="fas fa-cog text-accent"></i>
                    Configuración del Sistema
                </h2>
                
                <form id="systemSettingsForm" onsubmit="updateSystemSettings(event)">
                    <div class="form-group">
                        <label for="appName" class="form-label">Nombre de la aplicación</label>
                        <input type="text" id="appName" name="app_name" class="form-input" 
                               value="DuoPlus" required>
                    </div>

                    <div class="form-group">
                        <label for="appVersion" class="form-label">Versión</label>
                        <input type="text" id="appVersion" name="app_version" class="form-input" 
                               value="2.0.0" required>
                    </div>

                    <div class="form-group">
                        <label for="defaultLanguage" class="form-label">Idioma por defecto</label>
                        <select id="defaultLanguage" name="default_language" class="form-select" required>
                            <option value="es" selected>Español</option>
                            <option value="en">English</option>
                            <option value="fr">Français</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="maxUsers" class="form-label">Máximo de usuarios</label>
                        <input type="number" id="maxUsers" name="max_users" class="form-input" 
                               value="1000" min="1" required>
                    </div>

                    <button type="submit" class="btn w-full">
                        <i class="fas fa-save"></i>
                        Guardar Configuración
                    </button>
                </form>
            </div>

            <!-- Security Settings -->
            <div class="card">
                <h2 class="text-xl font-semibold mb-6">
                    <i class="fas fa-shield-alt text-accent"></i>
                    Configuración de Seguridad
                </h2>
                
                <form id="securitySettingsForm" onsubmit="updateSecuritySettings(event)">
                    <div class="form-group">
                        <label class="form-label">Configuración de contraseñas</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="password_requirements" class="mr-2" checked>
                                <span class="text-sm">Requerir contraseñas seguras</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="password_expiry" class="mr-2">
                                <span class="text-sm">Expiración de contraseñas</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="two_factor" class="mr-2">
                                <span class="text-sm">Autenticación de dos factores</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="sessionTimeout" class="form-label">Tiempo de sesión (minutos)</label>
                        <input type="number" id="sessionTimeout" name="session_timeout" class="form-input" 
                               value="60" min="5" max="1440" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Configuración de acceso</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="allow_registration" class="mr-2" checked>
                                <span class="text-sm">Permitir registro público</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="require_verification" class="mr-2" checked>
                                <span class="text-sm">Requerir verificación de email</span>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn w-full">
                        <i class="fas fa-save"></i>
                        Guardar Configuración
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.tab-btn {
    padding: 1rem 1.5rem;
    border: none;
    background: none;
    color: var(--text-secondary);
    cursor: pointer;
    border-bottom: 2px solid transparent;
    transition: all 0.3s ease;
    font-weight: 500;
}

.tab-btn:hover {
    color: var(--accent-primary);
    background: var(--bg-secondary);
}

.tab-btn.active {
    color: var(--accent-primary);
    border-bottom-color: var(--accent-primary);
    background: var(--bg-secondary);
}

.tab-content {
    display: block;
}

.tab-content.hidden {
    display: none;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    text-align: left;
    padding: 0.75rem 1rem;
}

th {
    font-weight: 600;
    color: var(--text-primary);
    background: var(--bg-secondary);
}

tr:hover {
    background: var(--bg-secondary);
}
</style>

<script>
// Tab management
function showTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Show selected tab
    document.getElementById(tabName + 'Tab').classList.remove('hidden');
    
    // Add active class to clicked button
    event.target.classList.add('active');
}

// User management
function addUser() {
    showNotification('Función de agregar usuario en desarrollo', 'info');
}

function editUser(userId) {
    showNotification('Editando usuario ' + userId, 'info');
}

function deleteUser(userId) {
    if (confirm('¿Estás seguro de que quieres eliminar este usuario?')) {
        showNotification('Usuario eliminado', 'success');
    }
}

// Card management
function addCard() {
    showNotification('Función de agregar tarjeta en desarrollo', 'info');
}

function editCard(cardId) {
    showNotification('Editando tarjeta ' + cardId, 'info');
}

function deleteCard(cardId) {
    if (confirm('¿Estás seguro de que quieres eliminar esta tarjeta?')) {
        showNotification('Tarjeta eliminada', 'success');
    }
}

// Lesson management
function addLesson() {
    showNotification('Función de agregar lección en desarrollo', 'info');
}

function editLesson(lessonId) {
    showNotification('Editando lección ' + lessonId, 'info');
}

function deleteLesson(lessonId) {
    if (confirm('¿Estás seguro de que quieres eliminar esta lección?')) {
        showNotification('Lección eliminada', 'success');
    }
}

// Settings management
function updateSystemSettings(event) {
    event.preventDefault();
    showNotification('Configuración del sistema actualizada', 'success');
}

function updateSecuritySettings(event) {
    event.preventDefault();
    showNotification('Configuración de seguridad actualizada', 'success');
}

// Data management
function exportData() {
    showNotification('Exportando datos...', 'info');
    // In a real app, you'd trigger a download
    setTimeout(() => {
        showNotification('Datos exportados exitosamente', 'success');
    }, 2000);
}

function importData() {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = '.json,.csv';
    input.onchange = function(e) {
        const file = e.target.files[0];
        if (file) {
            showNotification('Importando datos...', 'info');
            setTimeout(() => {
                showNotification('Datos importados exitosamente', 'success');
            }, 2000);
        }
    };
    input.click();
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
    // Show users tab by default
    showTab('users');
});
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
?>
