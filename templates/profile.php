<?php
$title = 'Perfil - DuoPlus';
ob_start();
?>

<div class="fade-in-up">
    <!-- Profile Header -->
    <div class="card mb-8">
        <div class="flex items-center gap-6">
            <div class="text-6xl"><?= htmlspecialchars($user['avatar']) ?></div>
            <div class="flex-1">
                <h1 class="text-3xl font-bold text-primary mb-2">
                    <?= htmlspecialchars($user['name']) ?>
                </h1>
                <p class="text-secondary mb-2"><?= htmlspecialchars($user['email']) ?></p>
                <div class="flex items-center gap-4">
                    <span class="text-sm bg-accent text-white px-3 py-1 rounded-full">
                        <?= ucfirst($user['role']) ?>
                    </span>
                    <span class="text-sm text-muted">
                        <i class="fas fa-calendar"></i>
                        Miembro desde <?= date('M Y', strtotime($user['created_at'])) ?>
                    </span>
                </div>
            </div>
            <div class="flex gap-2">
                <button class="btn btn-secondary" onclick="editProfile()">
                    <i class="fas fa-edit"></i>
                    Editar
                </button>
                <button class="btn btn-secondary" onclick="changePassword()">
                    <i class="fas fa-key"></i>
                    Cambiar Contraseña
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid mb-8">
        <div class="stat-card">
            <div class="stat-number">12</div>
            <div class="stat-label">Lecciones Completadas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">156</div>
            <div class="stat-label">Tarjetas Usadas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">5</div>
            <div class="stat-label">Días de Racha</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">67%</div>
            <div class="stat-label">Tasa de Completado</div>
        </div>
    </div>

    <!-- Profile Settings -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Personal Information -->
        <div class="card">
            <h2 class="text-xl font-semibold mb-6">
                <i class="fas fa-user text-accent"></i>
                Información Personal
            </h2>
            
            <form id="profileForm" onsubmit="updateProfile(event)">
                <div class="form-group">
                    <label for="profileName" class="form-label">Nombre completo</label>
                    <input type="text" id="profileName" name="name" class="form-input" 
                           value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="profileEmail" class="form-label">Correo electrónico</label>
                    <input type="email" id="profileEmail" name="email" class="form-input" 
                           value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="profileLanguage" class="form-label">Idioma preferido</label>
                    <select id="profileLanguage" name="language" class="form-select" required>
                        <option value="es" <?= $user['preferred_language'] === 'es' ? 'selected' : '' ?>>Español</option>
                        <option value="en" <?= $user['preferred_language'] === 'en' ? 'selected' : '' ?>>English</option>
                        <option value="fr" <?= $user['preferred_language'] === 'fr' ? 'selected' : '' ?>>Français</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="profileRole" class="form-label">Tipo de usuario</label>
                    <select id="profileRole" name="role" class="form-select" required>
                        <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Usuario</option>
                        <option value="caregiver" <?= $user['role'] === 'caregiver' ? 'selected' : '' ?>>Cuidador</option>
                        <option value="therapist" <?= $user['role'] === 'therapist' ? 'selected' : '' ?>>Terapeuta</option>
                    </select>
                </div>

                <button type="submit" class="btn w-full">
                    <i class="fas fa-save"></i>
                    Guardar Cambios
                </button>
            </form>
        </div>

        <!-- Preferences -->
        <div class="card">
            <h2 class="text-xl font-semibold mb-6">
                <i class="fas fa-cog text-accent"></i>
                Preferencias
            </h2>
            
            <form id="preferencesForm" onsubmit="updatePreferences(event)">
                <div class="form-group">
                    <label class="form-label">Tema de la aplicación</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="radio" name="theme" value="light" class="mr-2" 
                                   <?= getCurrentTheme() === 'light' ? 'checked' : '' ?>>
                            <span class="text-sm">Claro</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="theme" value="dark" class="mr-2" 
                                   <?= getCurrentTheme() === 'dark' ? 'checked' : '' ?>>
                            <span class="text-sm">Oscuro</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="theme" value="auto" class="mr-2" 
                                   <?= getCurrentTheme() === 'auto' ? 'checked' : '' ?>>
                            <span class="text-sm">Automático</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Notificaciones</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="notifications_email" class="mr-2" checked>
                            <span class="text-sm">Notificaciones por email</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="notifications_push" class="mr-2" checked>
                            <span class="text-sm">Notificaciones push</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="notifications_lessons" class="mr-2" checked>
                            <span class="text-sm">Recordatorios de lecciones</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Accesibilidad</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="accessibility_high_contrast" class="mr-2">
                            <span class="text-sm">Alto contraste</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="accessibility_large_text" class="mr-2">
                            <span class="text-sm">Texto grande</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="accessibility_screen_reader" class="mr-2">
                            <span class="text-sm">Soporte para lectores de pantalla</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn w-full">
                    <i class="fas fa-save"></i>
                    Guardar Preferencias
                </button>
            </form>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="card mt-8">
        <h2 class="text-xl font-semibold mb-6">
            <i class="fas fa-history text-accent"></i>
            Actividad Reciente
        </h2>
        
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

<!-- Edit Profile Modal -->
<div id="editProfileModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-primary rounded-lg p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold">Editar Perfil</h3>
            <button onclick="closeEditModal()" class="text-muted hover:text-primary">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="editProfileForm" onsubmit="saveProfileEdit(event)">
            <div class="form-group">
                <label for="editName" class="form-label">Nombre completo</label>
                <input type="text" id="editName" name="name" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="editEmail" class="form-label">Correo electrónico</label>
                <input type="email" id="editEmail" name="email" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="editLanguage" class="form-label">Idioma preferido</label>
                <select id="editLanguage" name="language" class="form-select" required>
                    <option value="es">Español</option>
                    <option value="en">English</option>
                    <option value="fr">Français</option>
                </select>
            </div>

            <div class="flex gap-2 mt-6">
                <button type="submit" class="btn flex-1">
                    <i class="fas fa-save"></i>
                    Guardar
                </button>
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()">
                    <i class="fas fa-times"></i>
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Update profile
function updateProfile(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const data = Object.fromEntries(formData.entries());
    
    // Show loading state
    const submitBtn = event.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
    submitBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        showNotification('Perfil actualizado exitosamente', 'success');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 1500);
}

// Update preferences
function updatePreferences(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const data = Object.fromEntries(formData.entries());
    
    // Handle theme change
    if (data.theme) {
        window.location.href = '?theme=' + data.theme;
        return;
    }
    
    // Show loading state
    const submitBtn = event.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
    submitBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        showNotification('Preferencias actualizadas exitosamente', 'success');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 1500);
}

// Edit profile
function editProfile() {
    const modal = document.getElementById('editProfileModal');
    const form = document.getElementById('editProfileForm');
    
    // Fill form with current data
    document.getElementById('editName').value = '<?= htmlspecialchars($user['name']) ?>';
    document.getElementById('editEmail').value = '<?= htmlspecialchars($user['email']) ?>';
    document.getElementById('editLanguage').value = '<?= $user['preferred_language'] ?>';
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

// Close edit modal
function closeEditModal() {
    const modal = document.getElementById('editProfileModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Save profile edit
function saveProfileEdit(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const data = Object.fromEntries(formData.entries());
    
    // Show loading state
    const submitBtn = event.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
    submitBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        showNotification('Perfil actualizado exitosamente', 'success');
        closeEditModal();
        
        // Update main form
        document.getElementById('profileName').value = data.name;
        document.getElementById('profileEmail').value = data.email;
        document.getElementById('profileLanguage').value = data.language;
        
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 1500);
}

// Change password
function changePassword() {
    const newPassword = prompt('Ingresa tu nueva contraseña:');
    if (newPassword && newPassword.length >= 8) {
        showNotification('Contraseña actualizada exitosamente', 'success');
    } else if (newPassword) {
        showNotification('La contraseña debe tener al menos 8 caracteres', 'error');
    }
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
    // Add real-time validation
    const form = document.getElementById('profileForm');
    const inputs = form.querySelectorAll('input, select');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
    });
});

// Validate field
function validateField(field) {
    const value = field.value.trim();
    const fieldName = field.name;
    
    clearFieldError(field);
    
    switch (fieldName) {
        case 'name':
            if (value && value.length < 2) {
                showFieldError(fieldName, 'El nombre debe tener al menos 2 caracteres');
                return false;
            }
            break;
            
        case 'email':
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (value && !emailRegex.test(value)) {
                showFieldError(fieldName, 'Formato de email inválido');
                return false;
            }
            break;
    }
    
    field.style.borderColor = 'var(--border-color)';
    return true;
}

// Show field error
function showFieldError(fieldName, message) {
    const field = document.getElementById('profile' + fieldName.charAt(0).toUpperCase() + fieldName.slice(1));
    if (field) {
        field.style.borderColor = 'var(--accent-error)';
        clearFieldError(field);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error text-xs text-error mt-1';
        errorDiv.textContent = message;
        
        field.parentNode.appendChild(errorDiv);
    }
}

// Clear field error
function clearFieldError(field) {
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
}
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
?>
