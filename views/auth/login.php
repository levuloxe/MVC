<?php
/**
 * Login Page
 * Handle user authentication
 */
?>

<div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white text-center py-4">
                <h3 class="mb-0">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    เข้าสู่ระบบ
                </h3>
                <p class="mb-0 opacity-75">กรุณาเข้าสู่ระบบเพื่อใช้งาน</p>
            </div>
            
            <div class="card-body p-4">
                <!-- Error Messages -->
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($errors) && !empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>เกิดข้อผิดพลาด:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <!-- Login Form -->
                <form method="POST" action="index.php?page=auth&action=login" id="loginForm">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope me-1"></i>อีเมล
                        </label>
                        <input type="email" 
                               class="form-control form-control-lg" 
                               id="email" 
                               name="email" 
                               value="<?= htmlspecialchars($email ?? '') ?>"
                               placeholder="กรุณากรอกอีเมล"
                               required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock me-1"></i>รหัสผ่าน
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control form-control-lg" 
                                   id="password" 
                                   name="password" 
                                   placeholder="กรุณากรอกรหัสผ่าน"
                                   required>
                            <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                            <label class="form-check-label" for="remember">
                                จดจำการเข้าสู่ระบบ
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            เข้าสู่ระบบ
                        </button>
                    </div>
                </form>
                
                <!-- Demo Accounts (only in debug mode) -->
                <?php if (DEBUG): ?>
                    <div class="mt-4 p-3 bg-light rounded">
                        <h6 class="text-muted mb-2">
                            <i class="bi bi-info-circle me-1"></i>
                            บัญชีทดสอบ (Debug Mode)
                        </h6>
                        <div class="row">
                            <div class="col-6">
                                <button type="button" class="btn btn-sm btn-outline-primary w-100 mb-2" 
                                        onclick="fillDemoAccount('admin@example.com', 'admin123')">
                                    <i class="bi bi-person-badge me-1"></i>Admin
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-sm btn-outline-success w-100 mb-2" 
                                        onclick="fillDemoAccount('user@example.com', 'user123')">
                                    <i class="bi bi-person me-1"></i>User
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="card-footer text-center bg-light">
                <div class="small text-muted">
                    <div class="mb-2">
                        <a href="index.php" class="text-decoration-none">
                            <i class="bi bi-arrow-left me-1"></i>กลับหน้าหลัก
                        </a>
                    </div>
                    
                    <?php if (file_exists('views/auth/register.php')): ?>
                        <div class="mb-2">
                            ยังไม่มีบัญชี? 
                            <a href="index.php?page=auth&action=register" class="text-decoration-none">
                                สมัครสมาชิก
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div>
                        <a href="index.php?page=home&action=contact" class="text-decoration-none">
                            <i class="bi bi-question-circle me-1"></i>
                            ต้องการความช่วยเหลือ?
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- System Information -->
        <div class="text-center mt-3">
            <small class="text-muted">
                <?= SITE_TITLE ?> v<?= APP_VERSION ?>
                <?php if (DEBUG): ?>
                    <span class="badge bg-warning text-dark ms-2">DEBUG</span>
                <?php endif; ?>
            </small>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 15px;
    overflow: hidden;
}

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(0, 86, 179, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), #007bff);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #004494, #0056b3);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.card-header {
    background: linear-gradient(135deg, var(--primary-color), #007bff) !important;
}

.alert {
    border-radius: 10px;
}

.form-check-input:checked {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

/* Loading animation */
.btn:disabled {
    opacity: 0.7;
}

.btn.loading {
    position: relative;
}

.btn.loading::after {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    margin: auto;
    border: 2px solid transparent;
    border-top-color: #ffffff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Mobile responsiveness */
@media (max-width: 576px) {
    .col-lg-5 {
        margin: 0 15px;
    }
    
    .card-body {
        padding: 2rem 1.5rem !important;
    }
    
    .form-control-lg {
        font-size: 1rem;
        padding: 0.75rem 1rem;
    }
    
    .btn-lg {
        font-size: 1rem;
        padding: 0.75rem 1.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const submitBtn = document.getElementById('submitBtn');
    const togglePassword = document.getElementById('togglePassword');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');
    
    // Toggle password visibility
    togglePassword.addEventListener('click', function() {
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
        
        togglePasswordIcon.className = type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
    
    // Form validation
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Clear previous validation
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        
        // Email validation
        if (!emailInput.value.trim()) {
            showFieldError(emailInput, 'กรุณากรอกอีเมล');
            isValid = false;
        } else if (!validateEmail(emailInput.value)) {
            showFieldError(emailInput, 'รูปแบบอีเมลไม่ถูกต้อง');
            isValid = false;
        }
        
        // Password validation
        if (!passwordInput.value.trim()) {
            showFieldError(passwordInput, 'กรุณากรอกรหัสผ่าน');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            return false;
        }
        
        // Show loading state
        showLoading();
        submitBtn.disabled = true;
        submitBtn.classList.add('loading');
        submitBtn.innerHTML = '<span class="me-2"></span>กำลังเข้าสู่ระบบ...';
    });
    
    function showFieldError(field, message) {
        field.classList.add('is-invalid');
        const feedback = field.parentNode.querySelector('.invalid-feedback') || 
                        field.nextElementSibling;
        if (feedback) {
            feedback.textContent = message;
        }
    }
    
    // Auto-focus first empty field
    if (!emailInput.value) {
        emailInput.focus();
    } else if (!passwordInput.value) {
        passwordInput.focus();
    }
    
    // Demo account functionality (debug mode only)
    <?php if (DEBUG): ?>
    window.fillDemoAccount = function(email, password) {
        emailInput.value = email;
        passwordInput.value = password;
        emailInput.focus();
    };
    <?php endif; ?>
    
    // Handle browser back/forward
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            // Reset form state if page was cached
            submitBtn.disabled = false;
            submitBtn.classList.remove('loading');
            submitBtn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>เข้าสู่ระบบ';
            hideLoading();
        }
    });
    
    // Debug information
    if (window.AppConfig.debug) {
        console.log('🔐 Login page loaded');
        console.log('CSRF Token:', '<?= $csrf_token ?>');
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Enter key in any field submits form
    if (e.key === 'Enter' && (e.target.id === 'email' || e.target.id === 'password')) {
        e.target.form.requestSubmit();
    }
});
</script><?php
/**
 * Login Page
 * Handle user authentication
 */
?>

<div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white text-center py-4">
                <h3 class="mb-0">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    เข้าสู่ระบบ
                </h3>
                <p class="mb-0 opacity-75">กรุณาเข้าสู่ระบบเพื่อใช้งาน</p>
            </div>
            
            <div class="card-body p-4">
                <!-- Error Messages -->
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($errors) && !empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>เกิดข้อผิดพลาด:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <!-- Login Form -->
                <form method="POST" action="index.php?page=auth&action=login" id="loginForm">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope me-1"></i>อีเมล
                        </label>
                        <input type="email" 
                               class="form-control form-control-lg" 
                               id="email" 
                               name="email" 
                               value="<?= htmlspecialchars($email ?? '') ?>"
                               placeholder="กรุณากรอกอีเมล"
                               required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock me-1"></i>รหัสผ่าน
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control form-control-lg" 
                                   id="password" 
                                   name="password" 
                                   placeholder="กรุณากรอกรหัสผ่าน"
                                   required>
                            <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                            <label class="form-check-label" for="remember">
                                จดจำการเข้าสู่ระบบ
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            เข้าสู่ระบบ
                        </button>
                    </div>
                </form>
                
                <!-- Demo Accounts (only in debug mode) -->
                <?php if (DEBUG): ?>
                    <div class="mt-4 p-3 bg-light rounded">
                        <h6 class="text-muted mb-2">
                            <i class="bi bi-info-circle me-1"></i>
                            บัญชีทดสอบ (Debug Mode)
                        </h6>
                        <div class="row">
                            <div class="col-6">
                                <button type="button" class="btn btn-sm btn-outline-primary w-100 mb-2" 
                                        onclick="fillDemoAccount('admin@example.com', 'admin123')">
                                    <i class="bi bi-person-badge me-1"></i>Admin
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-sm btn-outline-success w-100 mb-2" 
                                        onclick="fillDemoAccount('user@example.com', 'user123')">
                                    <i class="bi bi-person me-1"></i>User
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="card-footer text-center bg-light">
                <div class="small text-muted">
                    <div class="mb-2">
                        <a href="index.php" class="text-decoration-none">
                            <i class="bi bi-arrow-left me-1"></i>กลับหน้าหลัก
                        </a>
                    </div>
                    
                    <?php if (file_exists('views/auth/register.php')): ?>
                        <div class="mb-2">
                            ยังไม่มีบัญชี? 
                            <a href="index.php?page=auth&action=register" class="text-decoration-none">
                                สมัครสมาชิก
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div>
                        <a href="index.php?page=home&action=contact" class="text-decoration-none">
                            <i class="bi bi-question-circle me-1"></i>
                            ต้องการความช่วยเหลือ?
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- System Information -->
        <div class="text-center mt-3">
            <small class="text-muted">
                <?= SITE_TITLE ?> v<?= APP_VERSION ?>
                <?php if (DEBUG): ?>
                    <span class="badge bg-warning text-dark ms-2">DEBUG</span>
                <?php endif; ?>
            </small>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 15px;
    overflow: hidden;
}

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(0, 86, 179, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), #007bff);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #004494, #0056b3);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.card-header {
    background: linear-gradient(135deg, var(--primary-color), #007bff) !important;
}

.alert {
    border-radius: 10px;
}

.form-check-input:checked {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

/* Loading animation */
.btn:disabled {
    opacity: 0.7;
}

.btn.loading {
    position: relative;
}

.btn.loading::after {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    margin: auto;
    border: 2px solid transparent;
    border-top-color: #ffffff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Mobile responsiveness */
@media (max-width: 576px) {
    .col-lg-5 {
        margin: 0 15px;
    }
    
    .card-body {
        padding: 2rem 1.5rem !important;
    }
    
    .form-control-lg {
        font-size: 1rem;
        padding: 0.75rem 1rem;
    }
    
    .btn-lg {
        font-size: 1rem;
        padding: 0.75rem 1.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const submitBtn = document.getElementById('submitBtn');
    const togglePassword = document.getElementById('togglePassword');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');
    
    // Toggle password visibility
    togglePassword.addEventListener('click', function() {
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
        
        togglePasswordIcon.className = type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
    
    // Form validation
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Clear previous validation
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        
        // Email validation
        if (!emailInput.value.trim()) {
            showFieldError(emailInput, 'กรุณากรอกอีเมล');
            isValid = false;
        } else if (!validateEmail(emailInput.value)) {
            showFieldError(emailInput, 'รูปแบบอีเมลไม่ถูกต้อง');
            isValid = false;
        }
        
        // Password validation
        if (!passwordInput.value.trim()) {
            showFieldError(passwordInput, 'กรุณากรอกรหัสผ่าน');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            return false;
        }
        
        // Show loading state
        showLoading();
        submitBtn.disabled = true;
        submitBtn.classList.add('loading');
        submitBtn.innerHTML = '<span class="me-2"></span>กำลังเข้าสู่ระบบ...';
    });
    
    function showFieldError(field, message) {
        field.classList.add('is-invalid');
        const feedback = field.parentNode.querySelector('.invalid-feedback') || 
                        field.nextElementSibling;
        if (feedback) {
            feedback.textContent = message;
        }
    }
    
    // Auto-focus first empty field
    if (!emailInput.value) {
        emailInput.focus();
    } else if (!passwordInput.value) {
        passwordInput.focus();
    }
    
    // Demo account functionality (debug mode only)
    <?php if (DEBUG): ?>
    window.fillDemoAccount = function(email, password) {
        emailInput.value = email;
        passwordInput.value = password;
        emailInput.focus();
    };
    <?php endif; ?>
    
    // Handle browser back/forward
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            // Reset form state if page was cached
            submitBtn.disabled = false;
            submitBtn.classList.remove('loading');
            submitBtn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>เข้าสู่ระบบ';
            hideLoading();
        }
    });
    
    // Debug information
    if (window.AppConfig.debug) {
        console.log('🔐 Login page loaded');
        console.log('CSRF Token:', '<?= $csrf_token ?>');
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Enter key in any field submits form
    if (e.key === 'Enter' && (e.target.id === 'email' || e.target.id === 'password')) {
        e.target.form.requestSubmit();
    }
});
</script>