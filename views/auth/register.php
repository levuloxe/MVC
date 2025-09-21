<?php
/**
 * Register Page - หน้าสมัครสมาชิก
 * User registration form
 */

$page_icon = 'person-plus';
?>

<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <!-- Register Card -->
        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center py-4">
                <div class="register-icon mb-3">
                    <i class="bi bi-person-plus-fill display-1"></i>
                </div>
                <h3 class="mb-1">สมัครสมาชิกใหม่</h3>
                <p class="mb-0 opacity-75">เริ่มต้นการหางานกับเรา</p>
            </div>
            
            <div class="card-body p-4">
                <!-- Success Message -->
                <?php if (isset($success) && $success): ?>
                    <div class="alert alert-success d-flex align-items-center mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <div>
                            <strong>สมัครสมาชิกสำเร็จ!</strong><br>
                            กรุณาเข้าสู่ระบบเพื่อเริ่มใช้งาน
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <a href="index.php?page=auth&action=login" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i>เข้าสู่ระบบ
                        </a>
                    </div>
                    
                <?php else: ?>
                    <!-- Error Messages -->
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div>
                                <strong>สมัครสมาชิกไม่สำเร็จ!</strong><br>
                                <?= htmlspecialchars($error) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($errors) && !empty($errors)): ?>
                        <div class="alert alert-danger mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>กรุณาแก้ไขข้อมูลต่อไปนี้:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach ($errors as $err): ?>
                                    <li><?= htmlspecialchars($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Registration Form -->
                    <form method="POST" id="registerForm" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        
                        <!-- Name Fields -->
                        <div class="mb-4">
                            <h6 class="text-success mb-3">
                                <i class="bi bi-person me-1"></i>ข้อมูลส่วนตัว
                            </h6>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label required">
                                        ชื่อ
                                    </label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" 
                                           value="<?= htmlspecialchars($form_data['first_name'] ?? '') ?>"
                                           required maxlength="50" autofocus>
                                    <div class="invalid-feedback"></div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label required">
                                        นามสกุล
                                    </label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" 
                                           value="<?= htmlspecialchars($form_data['last_name'] ?? '') ?>"
                                           required maxlength="50">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact Information -->
                        <div class="mb-4">
                            <h6 class="text-success mb-3">
                                <i class="bi bi-envelope me-1"></i>ข้อมูลติดต่อ
                            </h6>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label required">
                                    อีเมล
                                </label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($form_data['email'] ?? '') ?>"
                                       required maxlength="100">
                                <div class="invalid-feedback"></div>
                                <div class="form-text">อีเมลนี้จะใช้สำหรับเข้าสู่ระบบ</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">
                                    หมายเลขโทรศัพท์
                                </label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?= htmlspecialchars($form_data['phone'] ?? '') ?>"
                                       maxlength="20" pattern="[0-9\-\+\(\)\s]+">
                                <div class="invalid-feedback"></div>
                                <div class="form-text">เช่น 02-123-4567 หรือ 081-234-5678 (ไม่บังคับ)</div>
                            </div>
                        </div>
                        
                        <!-- Address -->
                        <div class="mb-4">
                            <h6 class="text-success mb-3">
                                <i class="bi bi-geo-alt me-1"></i>ที่อยู่
                            </h6>
                            
                            <div class="mb-3">
                                <label for="address" class="form-label">
                                    ที่อยู่ปัจจุบัน
                                </label>
                                <textarea class="form-control" id="address" name="address" rows="3" 
                                          maxlength="500"><?= htmlspecialchars($form_data['address'] ?? '') ?></textarea>
                                <div class="invalid-feedback"></div>
                                <div class="form-text">ที่อยู่ของคุณ (ไม่บังคับ)</div>
                            </div>
                        </div>
                        
                        <!-- Password -->
                        <div class="mb-4">
                            <h6 class="text-success mb-3">
                                <i class="bi bi-shield-lock me-1"></i>ตั้งรหัสผ่าน
                            </h6>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label required">
                                        รหัสผ่าน
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="password" name="password" 
                                               required minlength="6" maxlength="50">
                                        <button class="btn btn-outline-secondary" type="button" 
                                                onclick="togglePassword('password')">
                                            <i class="bi bi-eye" id="password_icon"></i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="confirm_password" class="form-label required">
                                        ยืนยันรหัสผ่าน
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                               required minlength="6" maxlength="50">
                                        <button class="btn btn-outline-secondary" type="button" 
                                                onclick="togglePassword('confirm_password')">
                                            <i class="bi bi-eye" id="confirm_password_icon"></i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            
                            <!-- Password Strength Indicator -->
                            <div id="password_strength" class="mt-2" style="display: none;">
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                </div>
                                <small class="form-text" id="password_strength_text"></small>
                            </div>
                        </div>
                        
                        <!-- Terms and Conditions -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" 
                                       value="1" required>
                                <label class="form-check-label" for="terms">
                                    ข้าพเจ้ายอมรับ <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal" class="text-decoration-none">เงื่อนไขการใช้งาน</a>
                                    และ <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal" class="text-decoration-none">นโยบายความเป็นส่วนตัว</a>
                                </label>
                                <div class="invalid-feedback">กรุณายอมรับเงื่อนไขการใช้งาน</div>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-success btn-lg" id="registerBtn">
                                <i class="bi bi-person-plus me-2"></i>
                                สมัครสมาชิก
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
                
                <!-- Login Link -->
                <div class="text-center">
                    <small class="text-muted">มีบัญชีผู้ใช้แล้ว?</small><br>
                    <a href="index.php?page=auth&action=login" class="text-decoration-none">
                        <i class="bi bi-box-arrow-in-right me-1"></i>เข้าสู่ระบบ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">เงื่อนไขการใช้งาน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6>1. การใช้งานระบบ</h6>
                <p>ผู้ใช้ต้องใช้งานระบบอย่างถูกต้องและเหมาะสม ไม่ทำการใดๆ ที่อาจเป็นอันตรายต่อระบบ</p>
                
                <h6>2. ข้อมูลส่วนบุคคล</h6>
                <p>ผู้ใช้ต้องให้ข้อมูลที่ถูกต้องและเป็นปัจจุบัน รับผิดชอบต่อการใช้งานบัญชีของตน</p>
                
                <h6>3. การสมัครงาน</h6>
                <p>ผู้ใช้สามารถสมัครงานได้ตามตำแหน่งที่เปิดรับ การสมัครถือว่าเป็นการแสดงความประสงค์จริง</p>
                
                <h6>4. ความรับผิดชอบ</h6>
                <p>ระบบไม่รับประกันการได้งาน ผู้ใช้เข้าใจและยอมรับความเสี่ยงในการหางาน</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
            </div>
        </div>
    </div>
</div>

<!-- Privacy Modal -->
<div class="modal fade" id="privacyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">นโยบายความเป็นส่วนตัว</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6>การเก็บรวบรวมข้อมูล</h6>
                <p>เราเก็บรวบรวมข้อมูลส่วนบุคคลที่จำเป็นสำหรับการให้บริการเท่านั้น</p>
                
                <h6>การใช้ข้อมูล</h6>
                <p>ข้อมูลของคุณจะถูกใช้เพื่อการให้บริการ การติดต่อ และการปรับปรุงระบบ</p>
                
                <h6>การคุ้มครองข้อมูล</h6>
                <p>เราใช้มาตรการรักษาความปลอดภัยที่เหมาะสมเพื่อปกป้องข้อมูลของคุณ</p>
                
                <h6>การเปิดเผยข้อมูล</h6>
                <p>เราจะไม่เปิดเผยข้อมูลส่วนบุคคลแก่บุคคลที่สาม เว้นแต่ได้รับความยินยอม</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
            </div>
        </div>
    </div>
</div>

<style>
.required::after {
    content: ' *';
    color: red;
}

.card {
    border-radius: 15px;
    overflow: hidden;
}

.card-header {
    border-radius: 15px 15px 0 0 !important;
    background: linear-gradient(135deg, var(--bs-success), #198754) !important;
}

.register-icon {
    animation: fadeInDown 0.8s ease-out;
}

.form-control:focus {
    border-color: var(--bs-success);
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
    border-radius: 10px;
}

/* Password strength indicator */
.progress-bar.weak {
    background-color: #dc3545;
}

.progress-bar.fair {
    background-color: #fd7e14;
}

.progress-bar.good {
    background-color: #ffc107;
}

.progress-bar.strong {
    background-color: #28a745;
}

/* Form validation */
.was-validated .form-control:valid,
.form-control.is-valid {
    border-color: #28a745;
}

.was-validated .form-control:invalid,
.form-control.is-invalid {
    border-color: #dc3545;
}

.btn.loading {
    position: relative;
    color: transparent !important;
}

.btn.loading::after {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    top: 50%;
    left: 50%;
    margin: -8px 0 0 -8px;
    border: 2px solid transparent;
    border-top-color: #ffffff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Mobile responsive */
@media (max-width: 576px) {
    .card {
        margin: 0 10px;
    }
    
    .card-body {
        padding: 1.5rem !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');
    const submitBtn = document.getElementById('registerBtn');
    
    // Password toggle
    window.togglePassword = function(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById(fieldId + '_icon');
        
        if (field.type === 'password') {
            field.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            field.type = 'password';
            icon.className = 'bi bi-eye';
        }
    };
    
    // Password strength checker
    const passwordField = document.getElementById('password');
    const confirmPasswordField = document.getElementById('confirm_password');
    const strengthIndicator = document.getElementById('password_strength');
    const strengthBar = strengthIndicator.querySelector('.progress-bar');
    const strengthText = document.getElementById('password_strength_text');
    
    passwordField.addEventListener('input', function() {
        const password = this.value;
        
        if (password.length === 0) {
            strengthIndicator.style.display = 'none';
            return;
        }
        
        strengthIndicator.style.display = 'block';
        
        let strength = 0;
        let strengthLabel = '';
        let strengthClass = '';
        
        // Calculate password strength
        if (password.length >= 6) strength += 25;
        if (password.length >= 8) strength += 25;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 25;
        if (/\d/.test(password)) strength += 15;
        if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength += 10;
        
        if (strength < 40) {
            strengthLabel = 'รหัสผ่านอ่อน';
            strengthClass = 'weak';
        } else if (strength < 60) {
            strengthLabel = 'รหัสผ่านปานกลาง';
            strengthClass = 'fair';
        } else if (strength < 80) {
            strengthLabel = 'รหัsผ่านดี';
            strengthClass = 'good';
        } else {
            strengthLabel = 'รหัสผ่านแข็งแรง';
            strengthClass = 'strong';
        }
        
        strengthBar.style.width = strength + '%';
        strengthBar.className = `progress-bar ${strengthClass}`;
        strengthText.textContent = strengthLabel;
    });
    
    // Real-time validation
    form.addEventListener('input', function(e) {
        validateField(e.target);
    });
    
    // Form submission
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!validateForm()) {
                return false;
            }
            
            submitBtn.disabled = true;
            submitBtn.classList.add('loading');
            
            setTimeout(() => {
                form.submit();
            }, 500);
        });
    }
    
    function validateField(field) {
        let isValid = true;
        let errorMessage = '';
        
        field.classList.remove('is-valid', 'is-invalid');
        
        // Required validation
        if (field.hasAttribute('required') && !field.value.trim()) {
            isValid = false;
            errorMessage = 'กรุณากรอกข้อมูลนี้';
        }
        
        // Specific validations
        switch (field.name) {
            case 'first_name':
            case 'last_name':
                if (field.value && field.value.length < 2) {
                    isValid = false;
                    errorMessage = 'ต้องมีอย่างน้อย 2 ตัวอักษร';
                }
                break;
                
            case 'email':
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (field.value && !emailRegex.test(field.value)) {
                    isValid = false;
                    errorMessage = 'รูปแบบอีเมลไม่ถูกต้อง';
                }
                break;
                
            case 'phone':
                if (field.value && field.value.length < 9) {
                    isValid = false;
                    errorMessage = 'หมายเลขโทรศัพท์ไม่ถูกต้อง';
                }
                break;
                
            case 'password':
                if (field.value && field.value.length < 6) {
                    isValid = false;
                    errorMessage = 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร';
                }
                break;
                
            case 'confirm_password':
                const password = document.getElementById('password').value;
                if (field.value && field.value !== password) {
                    isValid = false;
                    errorMessage = 'รหัสผ่านไม่ตรงกัน';
                }
                break;
                
            case 'terms':
                if (field.type === 'checkbox' && !field.checked) {
                    isValid = false;
                    errorMessage = 'กรุณายอมรับเงื่อนไขการใช้งาน';
                }
                break;
        }
        
        // Apply validation state
        if (isValid && field.value) {
            field.classList.add('is-valid');
        } else if (!isValid) {
            field.classList.add('is-invalid');
            const feedback = field.parentNode.querySelector('.invalid-feedback') || 
                           field.parentNode.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.textContent = errorMessage;
            }
        }
        
        return isValid;
    }
    
    function validateForm() {
        let isValid = true;
        const fields = form.querySelectorAll('input, textarea');
        
        fields.forEach(field => {
            if (!validateField(field)) {
                isValid = false;
            }
        });
        
        if (!isValid) {
            showAlert('กรุณาแก้ไขข้อมูลที่ไม่ถูกต้องก่อนสมัครสมาชิก', 'warning');
            const firstError = form.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
        }
        
        return isValid;
    }
    
    // Debug information
    if (window.AppConfig.debug) {
        console.log('📝 Register page loaded');
    }
});
</script>