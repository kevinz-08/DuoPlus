<?php
$title = 'Registrarse - DuoPlus';
ob_start();
?>

<div class="fade-in-up">
    <div class="max-w-md mx-auto">
        <!-- Register Form -->
        <div class="card">
            <div class="text-center mb-8">
                <div class="text-6xl mb-4">🎯</div>
                <h1 class="text-3xl font-bold text-primary mb-2">DuoPlus</h1>
                <p class="text-secondary">Crea tu cuenta gratuita</p>
            </div>

            <form id="registerForm" onsubmit="handleRegister(event)">
                <div class="form-group">
                    <label for="name" class="form-label">Nombre completo</label>
                    <input type="text" id="name" name="name" class="form-input" required 
                           placeholder="Tu nombre completo" autocomplete="name">
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" id="email" name="email" class="form-input" required 
                           placeholder="tu@email.com" autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" id="password" name="password" class="form-input" required 
                           placeholder="••••••••" autocomplete="new-password">
                    <div class="text-xs text-muted mt-1">
                        Mínimo 8 caracteres, incluye letras y números
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirmPassword" class="form-label">Confirmar contraseña</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" class="form-input" required 
                           placeholder="••••••••" autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label for="language" class="form-label">Idioma preferido</label>
                    <select id="language" name="language" class="form-select" required>
                        <option value="">Selecciona un idioma</option>
                        <option value="es">Español</option>
                        <option value="en">English</option>
                        <option value="fr">Français</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="role" class="form-label">Tipo de usuario</label>
                    <select id="role" name="role" class="form-select" required>
                        <option value="">Selecciona un tipo</option>
                        <option value="user">Usuario</option>
                        <option value="caregiver">Cuidador</option>
                        <option value="therapist">Terapeuta</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="flex items-start">
                        <input type="checkbox" id="terms" name="terms" class="mr-2 mt-1" required>
                        <span class="text-sm text-secondary">
                            Acepto los <a href="#" class="text-accent hover:underline">términos y condiciones</a> 
                            y la <a href="#" class="text-accent hover:underline">política de privacidad</a>
                        </span>
                    </label>
                </div>

                <div class="form-group">
                    <label class="flex items-start">
                        <input type="checkbox" id="newsletter" name="newsletter" class="mr-2 mt-1">
                        <span class="text-sm text-secondary">
                            Quiero recibir noticias y actualizaciones por email
                        </span>
                    </label>
                </div>

                <button type="submit" class="btn w-full mb-4" id="registerBtn">
                    <i class="fas fa-user-plus"></i>
                    Crear Cuenta
                </button>

                <div class="text-center">
                    <p class="text-sm text-secondary">
                        ¿Ya tienes una cuenta? 
                        <a href="?action=login" class="text-accent hover:underline font-medium">
                            Inicia sesión aquí
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Features -->
        <div class="card mt-6">
            <h3 class="text-lg font-semibold mb-4 text-center">¿Qué obtienes con DuoPlus?</h3>
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="text-2xl">🃏</div>
                    <div>
                        <div class="font-semibold">Tarjetas Interactivas</div>
                        <div class="text-sm text-muted">Acceso a cientos de tarjetas de comunicación</div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-2xl">📚</div>
                    <div>
                        <div class="font-semibold">Lecciones Personalizadas</div>
                        <div class="text-sm text-muted">Contenido adaptado a tus necesidades</div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-2xl">♿</div>
                    <div>
                        <div class="font-semibold">Accesibilidad Total</div>
                        <div class="text-sm text-muted">Diseñado para todos los usuarios</div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-2xl">📊</div>
                    <div>
                        <div class="font-semibold">Seguimiento de Progreso</div>
                        <div class="text-sm text-muted">Monitorea tu avance y logros</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Handle register form submission
function handleRegister(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const data = Object.fromEntries(formData.entries());
    
    // Validate form
    if (!validateForm(data)) {
        return;
    }
    
    // Show loading state
    const registerBtn = document.getElementById('registerBtn');
    const originalText = registerBtn.innerHTML;
    registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creando cuenta...';
    registerBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        // Simulate successful registration
        showNotification('¡Cuenta creada exitosamente!', 'success');
        
        // Redirect to login after a short delay
        setTimeout(() => {
            window.location.href = '?action=login';
        }, 2000);
    }, 2000);
}

// Validate form data
function validateForm(data) {
    let isValid = true;
    
    // Validate name
    if (!data.name || data.name.length < 2) {
        showFieldError('name', 'El nombre debe tener al menos 2 caracteres');
        isValid = false;
    }
    
    // Validate email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!data.email || !emailRegex.test(data.email)) {
        showFieldError('email', 'Formato de email inválido');
        isValid = false;
    }
    
    // Validate password
    if (!data.password || data.password.length < 8) {
        showFieldError('password', 'La contraseña debe tener al menos 8 caracteres');
        isValid = false;
    }
    
    // Validate password confirmation
    if (data.password !== data.confirmPassword) {
        showFieldError('confirmPassword', 'Las contraseñas no coinciden');
        isValid = false;
    }
    
    // Validate language
    if (!data.language) {
        showFieldError('language', 'Selecciona un idioma');
        isValid = false;
    }
    
    // Validate role
    if (!data.role) {
        showFieldError('role', 'Selecciona un tipo de usuario');
        isValid = false;
    }
    
    // Validate terms
    if (!data.terms) {
        showNotification('Debes aceptar los términos y condiciones', 'error');
        isValid = false;
    }
    
    return isValid;
}

// Show field error
function showFieldError(fieldName, message) {
    const field = document.getElementById(fieldName);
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

// Real-time validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');
    const inputs = form.querySelectorAll('input, select');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.style.borderColor === 'var(--accent-error)') {
                validateField(this);
            }
        });
    });
    
    // Password confirmation validation
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');
    
    confirmPassword.addEventListener('input', function() {
        if (this.value && password.value !== this.value) {
            this.style.borderColor = 'var(--accent-error)';
            showFieldError('confirmPassword', 'Las contraseñas no coinciden');
        } else {
            this.style.borderColor = 'var(--border-color)';
            clearFieldError(this);
        }
    });
});

// Validate individual field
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
            
        case 'password':
            if (value && value.length < 8) {
                showFieldError(fieldName, 'La contraseña debe tener al menos 8 caracteres');
                return false;
            }
            break;
    }
    
    field.style.borderColor = 'var(--border-color)';
    return true;
}

// Add keyboard navigation
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && e.target.tagName !== 'BUTTON') {
        const form = document.getElementById('registerForm');
        const inputs = form.querySelectorAll('input, select');
        const currentIndex = Array.from(inputs).indexOf(e.target);
        
        if (currentIndex < inputs.length - 1) {
            inputs[currentIndex + 1].focus();
        } else {
            form.dispatchEvent(new Event('submit'));
        }
    }
});
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
?>