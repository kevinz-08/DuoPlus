<?php
$title = 'Iniciar Sesión - DuoPlus';
ob_start();
?>

<div class="fade-in-up">
    <div class="max-w-md mx-auto">
        <!-- Login Form -->
        <div class="card">
            <div class="text-center mb-8">
                <div class="text-6xl mb-4">🎯</div>
                <h1 class="text-3xl font-bold text-primary mb-2">DuoPlus</h1>
                <p class="text-secondary">Inicia sesión en tu cuenta</p>
            </div>

            <form id="loginForm" onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" id="email" name="email" class="form-input" required 
                           placeholder="tu@email.com" autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" id="password" name="password" class="form-input" required 
                           placeholder="••••••••" autocomplete="current-password">
                </div>

                <div class="form-group">
                    <label class="flex items-center">
                        <input type="checkbox" id="remember" name="remember" class="mr-2">
                        <span class="text-sm text-secondary">Recordar mi sesión</span>
                    </label>
                </div>

                <button type="submit" class="btn w-full mb-4" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i>
                    Iniciar Sesión
                </button>

                <div class="text-center">
                    <a href="#" class="text-sm text-accent hover:underline">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>
            </form>
        </div>

        <!-- Demo Accounts -->
        <div class="card mt-6">
            <h3 class="text-lg font-semibold mb-4 text-center">Cuentas de Demostración</h3>
            <div class="space-y-3">
                <div class="p-3 bg-secondary rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="text-2xl">👨‍💼</div>
                        <div class="flex-1">
                            <div class="font-semibold">Administrador</div>
                            <div class="text-sm text-muted">admin@duoplus.com</div>
                        </div>
                        <button class="btn btn-sm" onclick="fillDemoAccount('admin@duoplus.com', 'password')">
                            Usar
                        </button>
                    </div>
                </div>

                <div class="p-3 bg-secondary rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="text-2xl">👩‍🎓</div>
                        <div class="flex-1">
                            <div class="font-semibold">María García</div>
                            <div class="text-sm text-muted">maria@example.com</div>
                        </div>
                        <button class="btn btn-sm" onclick="fillDemoAccount('maria@example.com', 'password')">
                            Usar
                        </button>
                    </div>
                </div>

                <div class="p-3 bg-secondary rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="text-2xl">👨‍🎓</div>
                        <div class="flex-1">
                            <div class="font-semibold">John Smith</div>
                            <div class="text-sm text-muted">john@example.com</div>
                        </div>
                        <button class="btn btn-sm" onclick="fillDemoAccount('john@example.com', 'password')">
                            Usar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Register Link -->
        <div class="text-center mt-6">
            <p class="text-secondary">
                ¿No tienes una cuenta? 
                <a href="?action=register" class="text-accent hover:underline font-medium">
                    Regístrate aquí
                </a>
            </p>
        </div>
    </div>
</div>

<script>
// Handle login form submission
function handleLogin(event) {
    event.preventDefault();
    
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const remember = document.getElementById('remember').checked;
    
    // Show loading state
    const loginBtn = document.getElementById('loginBtn');
    const originalText = loginBtn.innerHTML;
    loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Iniciando sesión...';
    loginBtn.disabled = true;
    
    // Simulate API call
    fetch('?api=1&endpoint=login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            email: email,
            password: password,
            remember: remember
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('¡Inicio de sesión exitoso!', 'success');
            
            // Redirect to dashboard after a short delay
            setTimeout(() => {
                window.location.href = '?action=dashboard';
            }, 1000);
        } else {
            showNotification(data.message || 'Error al iniciar sesión', 'error');
            loginBtn.innerHTML = originalText;
            loginBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión', 'error');
        loginBtn.innerHTML = originalText;
        loginBtn.disabled = false;
    });
}

// Fill demo account credentials
function fillDemoAccount(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
    
    // Focus on password field
    document.getElementById('password').focus();
    
    showNotification('Credenciales de demostración cargadas', 'info');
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

// Add keyboard navigation
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && e.target.tagName !== 'BUTTON') {
        const form = document.getElementById('loginForm');
        const inputs = form.querySelectorAll('input');
        const currentIndex = Array.from(inputs).indexOf(e.target);
        
        if (currentIndex < inputs.length - 1) {
            inputs[currentIndex + 1].focus();
        } else {
            form.dispatchEvent(new Event('submit'));
        }
    }
});

// Add form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    
    // Real-time validation
    emailInput.addEventListener('blur', function() {
        const email = this.value;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (email && !emailRegex.test(email)) {
            this.style.borderColor = 'var(--accent-error)';
            showFieldError(this, 'Formato de email inválido');
        } else {
            this.style.borderColor = 'var(--border-color)';
            clearFieldError(this);
        }
    });
    
    passwordInput.addEventListener('blur', function() {
        const password = this.value;
        
        if (password && password.length < 6) {
            this.style.borderColor = 'var(--accent-error)';
            showFieldError(this, 'La contraseña debe tener al menos 6 caracteres');
        } else {
            this.style.borderColor = 'var(--border-color)';
            clearFieldError(this);
        }
    });
});

// Show field error
function showFieldError(field, message) {
    clearFieldError(field);
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error text-xs text-error mt-1';
    errorDiv.textContent = message;
    
    field.parentNode.appendChild(errorDiv);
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