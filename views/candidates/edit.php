<?php
/**
 * Edit Candidate Profile Page - หน้าแก้ไขข้อมูลส่วนตัวของผู้ใช้
 * Allow users to update their personal information
 */

$page_icon = 'person-gear';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Page Header -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-1">
                    <i class="bi bi-person-gear me-2"></i>แก้ไขข้อมูลส่วนตัว
                </h4>
                <p class="mb-0 opacity-75">อัพเดทข้อมูลของคุณให้เป็นปัจจุบัน</p>
            </div>
            
            <div class="card-body">
                <!-- Current Info Display -->
                <div class="current-info mb-4 p-3 bg-light rounded">
                    <div class="row">
                        <div class="col-md-2 text-center">
                            <div class="profile-avatar">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold;">
                                    <?= strtoupper(substr($candidate['first_name'], 0, 1) . substr($candidate['last_name'], 0, 1)) ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <h6 class="text-primary mb-1">ข้อมูลปัจจุบัน</h6>
                            <p class="mb-1">
                                <strong>ชื่อ-นามสกุล:</strong> <?= htmlspecialchars($candidate['first_name'] . ' ' . $candidate['last_name']) ?>
                            </p>
                            <p class="mb-1">
                                <strong>อีเมล:</strong> <?= htmlspecialchars($candidate['email']) ?>
                            </p>
                            <p class="mb-0">
                                <strong>รหัสผู้ใช้:</strong> <?= htmlspecialchars($candidate['candidate_id']) ?>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Error Messages -->
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>
                            <strong>เกิดข้อผิดพลาด:</strong><br>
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
                
                <!-- Success Message -->
                <?php if (isset($success) && $success): ?>
                    <div class="alert alert-success d-flex align-items-center mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <div>
                            <strong>สำเร็จ!</strong> ข้อมูลของคุณได้รับการอัพเดทเรียบร้อยแล้ว
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Edit Form -->
                <form method="POST" id="editForm" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <!-- Basic Information -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-person me-2"></i>ข้อมูลส่วนตัว
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label required">
                                    <i class="bi bi-person me-1"></i>ชื่อ
                                </label>
                                <input type="text" class="form-control" id="first_name" name="first_name" 
                                       value="<?= htmlspecialchars($candidate['first_name'] ?? '') ?>" 
                                       required maxlength="50">
                                <div class="invalid-feedback"></div>
                                <div class="form-text">ชื่อจริงของคุณ (ภาษาไทยหรืออังกฤษ)</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label required">
                                    <i class="bi bi-person me-1"></i>นามสกุล
                                </label>
                                <input type="text" class="form-control" id="last_name" name="last_name" 
                                       value="<?= htmlspecialchars($candidate['last_name'] ?? '') ?>" 
                                       required maxlength="50">
                                <div class="invalid-feedback"></div>
                                <div class="form-text">นามสกุลของคุณ (ภาษาไทยหรืออังกฤษ)</div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label required">
                                <i class="bi bi-envelope me-1"></i>อีเมล
                            </label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= htmlspecialchars($candidate['email'] ?? '') ?>" 
                                   required maxlength="100">
                            <div class="invalid-feedback"></div>
                            <div class="form-text">อีเมลนี้จะใช้สำหรับการติดต่อและเข้าสู่ระบบ</div>
                        </div>
                    </div>
                    
                    <!-- Contact Information -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-telephone me-2"></i>ข้อมูลติดต่อ
                        </h5>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">
                                <i class="bi bi-phone me-1"></i>หมายเลขโทรศัพท์
                            </label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?= htmlspecialchars($candidate['phone'] ?? '') ?>" 
                                   maxlength="20" pattern="[0-9\-\+\(\)\s]+">
                            <div class="invalid-feedback"></div>
                            <div class="form-text">เช่น 02-123-4567 หรือ 081-234-5678 (ไม่บังคับ)</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">
                                <i class="bi bi-geo-alt me-1"></i>ที่อยู่
                            </label>
                            <textarea class="form-control" id="address" name="address" rows="3" 
                                      maxlength="500"><?= htmlspecialchars($candidate['address'] ?? '') ?></textarea>
                            <div class="invalid-feedback"></div>
                            <div class="form-text">ที่อยู่ปัจจุบันของคุณ (ไม่บังคับ)</div>
                        </div>
                    </div>
                    
                    <!-- Password Change Section -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-shield-lock me-2"></i>เปลี่ยนรหัสผ่าน
                        </h5>
                        
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>หมายเหตุ:</strong> หากคุณไม่ต้องการเปลี่ยนรหัสผ่าน ให้เว้นช่องนี้ไว้ว่าง
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="new_password" class="form-label">
                                    <i class="bi bi-key me-1"></i>รหัสผ่านใหม่
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="new_password" name="new_password" 
                                           minlength="6" maxlength="50">
                                    <button class="btn btn-outline-secondary" type="button" 
                                            onclick="togglePassword('new_password')">
                                        <i class="bi bi-eye" id="new_password_icon"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback"></div>
                                <div class="form-text">อย่างน้อย 6 ตัวอักษร (ไม่บังคับ)</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label">
                                    <i class="bi bi-key me-1"></i>ยืนยันรหัสผ่านใหม่
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                           minlength="6" maxlength="50">
                                    <button class="btn btn-outline-secondary" type="button" 
                                            onclick="togglePassword('confirm_password')">
                                        <i class="bi bi-eye" id="confirm_password_icon"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback"></div>
                                <div class="form-text">กรุณาใส่รหัสผ่านใหม่อีกครั้ง</div>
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
                    
                    <!-- Current Password Confirmation -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-shield-check me-2"></i>ยืนยันตัวตน
                        </h5>
                        
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>จำเป็นต้องยืนยัน:</strong> กรุณาใส่รหัสผ่านปัจจุบันเพื่อยืนยันการเปลี่ยนแปลง
                        </div>
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label required">
                                <i class="bi bi-key me-1"></i>รหัสผ่านปัจจุบัน
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="current_password" name="current_password" 
                                       required maxlength="50">
                                <button class="btn btn-outline-secondary" type="button" 
                                        onclick="togglePassword('current_password')">
                                    <i class="bi bi-eye" id="current_password_icon"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback"></div>
                            <div class="form-text">รหัสผ่านที่คุณใช้เข้าสู่ระบบในปัจจุบัน</div>
                        </div>
                    </div>
                    
                    <!-- Submit Buttons -->
                    <div class="d-flex gap-3 justify-content-center">
                        <a href="index.php?page=candidates&action=detail&id=<?= $candidate['candidate_id'] ?>" 
                           class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>ยกเลิก
                        </a>
                        
                        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                            <i class="bi bi-check-circle me-2"></i>
                            บันทึกการเปลี่ยนแปลง
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Additional Info -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>ข้อมูลเพิ่มเติม
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">ความปลอดภัย</h6>
                        <ul class="list-unstyled small text-muted">
                            <li><i class="bi bi-check text-success me-1"></i> ข้อมูลของคุณได้รับการเข้ารหัสอย่างปลอดภัย</li>
                            <li><i class="bi bi-check text-success me-1"></i> รหัสผ่านจะถูกเข้ารหัสก่อนบันทึก</li>
                            <li><i class="bi bi-check text-success me-1"></i> เราไม่เก็บรหัสผ่านในรูปแบบข้อความ</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary">คำแนะนำ</h6>
                        <ul class="list-unstyled small text-muted">
                            <li><i class="bi bi-lightbulb text-warning me-1"></i> ใช้รหัสผ่านที่แข็งแรงอย่างน้อย 8 ตัวอักษร</li>
                            <li><i class="bi bi-lightbulb text-warning me-1"></i> ควรมีตัวอักษรพิมพ์ใหญ่ พิมพ์เล็ก และตัวเลข</li>
                            <li><i class="bi bi-lightbulb text-warning me-1"></i> อัพเดทข้อมูลให้เป็นปัจจุบันเสมอ</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.required::after {
    content: ' *';
    color: red;
}

.current-info {
    border-left: 4px solid var(--bs-primary);
}

.profile-avatar {
    margin-bottom: 1rem;
}

.form-control:focus {
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.btn-lg {
    padding: 0.75rem 2rem;
    font-size: 1.1rem;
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

/* Form validation states */
.was-validated .form-control:valid {
    border-color: #28a745;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='m2.3 6.73.94-.94 1.83 1.83 3.58-3.58L8.94 4.04 4.17 8.8 2.3 6.73z'/%3e%3c/svg%3e");
}

.was-validated .form-control:invalid {
    border-color: #dc3545;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 4.6 1.2 1.2m0 1.2-1.2-1.2m-1.2 1.2 1.2-1.2'/%3e%3c/svg%3e");
}

/* Animation for form submission */
.form-submitting {
    opacity: 0.6;
    pointer-events: none;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .d-flex.gap-3 {
        flex-direction: column;
    }
    
    .btn-lg {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .current-info .row {
        text-align: center;
    }
    
    .profile-avatar {
        margin: 0 auto 1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editForm');
    const submitBtn = document.getElementById('submitBtn');
    
    // Password toggle functionality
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
    const newPasswordField = document.getElementById('new_password');
    const confirmPasswordField = document.getElementById('confirm_password');
    const strengthIndicator = document.getElementById('password_strength');
    const strengthBar = strengthIndicator.querySelector('.progress-bar');
    const strengthText = document.getElementById('password_strength_text');
    
    newPasswordField.addEventListener('input', function() {
        const password = this.value;
        
        if (password.length === 0) {
            strengthIndicator.style.display = 'none';
            return;
        }
        
        strengthIndicator.style.display = 'block';
        
        let strength = 0;
        let strengthLabel = '';
        let strengthClass = '';
        
        // Check password strength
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
            strengthLabel = 'รหัสผ่านดี';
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
    
    // Form submission handler
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate all fields
        if (!validateForm()) {
            return false;
        }
        
        // Show confirmation
        if (!confirm('คุณแน่ใจหรือไม่ที่จะบันทึกการเปลี่ยนแปลงข้อมูล?')) {
            return false;
        }
        
        // Show loading state
        form.classList.add('form-submitting');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>กำลังบันทึก...';
        
        // Submit form
        form.submit();
    });
    
    function validateField(field) {
        let isValid = true;
        let errorMessage = '';
        
        // Clear previous validation
        field.classList.remove('is-valid', 'is-invalid');
        
        // Required fields
        if (field.hasAttribute('required') && !field.value.trim()) {
            isValid = false;
            errorMessage = 'กรุณากรอกข้อมูลนี้';
        }
        
        // Specific field validations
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
                
            case 'new_password':
                if (field.value && field.value.length < 6) {
                    isValid = false;
                    errorMessage = 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร';
                }
                break;
                
            case 'confirm_password':
                const newPassword = document.getElementById('new_password').value;
                if (newPassword && field.value !== newPassword) {
                    isValid = false;
                    errorMessage = 'รหัสผ่านไม่ตรงกัน';
                }
                break;
        }
        
        // Apply validation state
        if (isValid && field.value) {
            field.classList.add('is-valid');
        } else if (!isValid) {
            field.classList.add('is-invalid');
            showFieldError(field, errorMessage);
        }
        
        return isValid;
    }
    
    function validateForm() {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');
        
        // Validate all required fields
        requiredFields.forEach(field => {
            if (!validateField(field)) {
                isValid = false;
            }
        });
        
        // Special validation for password confirmation
        const newPassword = document.getElementById('new_password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        
        if (newPassword && confirmPassword !== newPassword) {
            showFieldError(confirmPasswordField, 'รหัสผ่านไม่ตรงกัน');
            isValid = false;
        }
        
        if (!isValid) {
            showAlert('กรุณาแก้ไขข้อมูลที่ไม่ถูกต้องก่อนบันทึก', 'warning');
            // Scroll to first error
            const firstError = form.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
        }
        
        return isValid;
    }
    
    function showFieldError(field, message) {
        field.classList.add('is-invalid');
        
        let errorDiv = field.parentNode.querySelector('.invalid-feedback');
        if (!errorDiv) {
            // Handle input groups
            const parent = field.closest('.input-group') ? field.closest('.input-group').parentNode : field.parentNode;
            errorDiv = parent.querySelector('.invalid-feedback');
        }
        
        if (errorDiv) {
            errorDiv.textContent = message;
        }
    }
    
    // Handle browser back/forward
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            // Reset form state if page was cached
            form.classList.remove('form-submitting');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>บันทึกการเปลี่ยนแปลง';
        }
    });
    
    // Auto-save draft (optional)
    let autoSaveTimeout;
    form.addEventListener('input', function() {
        clearTimeout(autoSaveTimeout);
        autoSaveTimeout = setTimeout(() => {
            // Could implement auto-save to localStorage
            if (window.AppConfig.debug) {
                console.log('Form data could be auto-saved here');
            }
        }, 2000);
    });
    
    // Debug information
    if (window.AppConfig.debug) {
        console.log('✏️ Edit profile page loaded');
        console.log('Candidate ID:', '<?= $candidate['candidate_id'] ?>');
    }
});

// Prevent form resubmission on page refresh
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script>