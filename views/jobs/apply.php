<?php
/**
 * Job Application Page - หน้าสมัครงาน (ตามโจทย์)
 * Handle job application form
 */

$page_icon = 'person-plus';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Job Information Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-1">
                    <i class="bi bi-person-plus me-2"></i>สมัครงาน
                </h4>
                <p class="mb-0 opacity-75">กรุณาตรวจสอบข้อมูลก่อนยืนยันการสมัคร</p>
            </div>
            
            <div class="card-body">
                <!-- Job Details Summary -->
                <div class="job-summary p-3 mb-4 bg-light rounded">
                    <div class="row">
                        <div class="col-md-8">
                            <h5 class="text-primary mb-2"><?= htmlspecialchars($job['job_title']) ?></h5>
                            <p class="mb-1">
                                <i class="bi bi-building me-1"></i>
                                <strong><?= htmlspecialchars($job['company_name']) ?></strong>
                            </p>
                            <p class="mb-1">
                                <i class="bi bi-geo-alt me-1"></i>
                                <?= htmlspecialchars($job['company_location']) ?>
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="mb-2">
                                <span class="badge bg-success">เปิดรับสมัคร</span>
                            </div>
                            <div class="text-muted small">
                                <i class="bi bi-calendar-event me-1"></i>
                                หมดเขต: <?= formatDate($job['deadline']) ?>
                            </div>
                            <div class="text-success small">
                                <i class="bi bi-clock me-1"></i>
                                เหลือ: <?= getDaysUntil($job['deadline']) ?> วัน
                            </div>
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
                
                <!-- Application Form -->
                <form method="POST" id="applicationForm" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <!-- Applicant Information -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-person-circle me-2"></i>ข้อมูลผู้สมัคร
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">
                                    <i class="bi bi-hash me-1"></i>รหัสผู้สมัคร
                                </label>
                                <input type="text" class="form-control" 
                                       value="<?= htmlspecialchars($current_user['id']) ?>" readonly>
                                <div class="form-text">รหัสประจำตัวในระบบ</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">
                                    <i class="bi bi-person me-1"></i>ชื่อ-นามสกุล
                                </label>
                                <input type="text" class="form-control" 
                                       value="<?= htmlspecialchars($current_user['name']) ?>" readonly>
                                <div class="form-text">ข้อมูลจากระบบ</div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info d-flex align-items-center">
                            <i class="bi bi-info-circle me-2"></i>
                            <div>
                                <strong>หมายเหตุ:</strong> 
                                ข้อมูลส่วนตัวถูกดึงจากระบบโดยอัตโนมัติ หากต้องการแก้ไข
                                <a href="index.php?page=candidates&action=edit" class="alert-link">คลิกที่นี่</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Application Confirmation -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-clipboard-check me-2"></i>การยืนยันการสมัคร
                        </h5>
                        
                        <div class="card border-warning">
                            <div class="card-body">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" 
                                           id="confirmInfo" name="confirm_info" required>
                                    <label class="form-check-label" for="confirmInfo">
                                        <strong>ข้าพเจ้ายืนยันว่า</strong> ข้อมูลส่วนตัวที่แสดงข้างต้นถูกต้อง
                                    </label>
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" 
                                           id="confirmRequirements" name="confirm_requirements" required>
                                    <label class="form-check-label" for="confirmRequirements">
                                        <strong>ข้าพเจ้ายืนยันว่า</strong> ได้อ่านคุณสมบัติผู้สมัครและเข้าใจเงื่อนไขการสมัครงาน
                                    </label>
                                </div>
                                
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           id="confirmTerms" name="confirm_terms" required>
                                    <label class="form-check-label" for="confirmTerms">
                                        <strong>ข้าพเจ้ายืนยันว่า</strong> ต้องการสมัครงานตำแหน่งนี้จริง 
                                        และเข้าใจว่าสามารถสมัครตำแหน่งเดียวกันได้เพียงครั้งเดียว
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Important Notes -->
                    <div class="alert alert-warning">
                        <h6 class="alert-heading">
                            <i class="bi bi-exclamation-triangle me-2"></i>ข้อมูลสำคัญ
                        </h6>
                        <ul class="mb-0">
                            <li><strong>เวลาในการสมัคร:</strong> ระบบจะบันทึกเวลาสมัครงานจากเครื่องของคุณ</li>
                            <li><strong>การยกเลิก:</strong> หากสมัครแล้ว สามารถยกเลิกได้เฉพาะที่มีสถานะ "รอพิจารณา" เท่านั้น</li>
                            <li><strong>การติดตาม:</strong> คุณสามารถติดตามสถานะการสมัครได้ในหน้า "ประวัติการสมัคร"</li>
                            <li><strong>ข้อมูลติดต่อ:</strong> บริษัทจะติดต่อกลับผ่านอีเมลที่ลงทะเบียนไว้</li>
                        </ul>
                    </div>
                    
                    <!-- Submit Buttons -->
                    <div class="d-flex gap-3 justify-content-center">
                        <a href="index.php?page=jobs&action=detail&id=<?= $job['job_id'] ?>" 
                           class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>กลับ
                        </a>
                        
                        <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                            <i class="bi bi-check-circle me-2"></i>
                            ยืนยันการสมัครงาน
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Job Requirements Reminder -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bi bi-list-check me-2"></i>คุณสมบัติผู้สมัคร (เตือนความจำ)
                </h6>
            </div>
            <div class="card-body">
                <div class="job-requirements-summary">
                    <?= nl2br(htmlspecialchars($job['job_requirements'])) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="bi bi-check-circle me-2"></i>ยืนยันการสมัครงาน
                </h5>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-question-circle display-1 text-success"></i>
                </div>
                <h5 class="text-center mb-3">คุณแน่ใจหรือไม่?</h5>
                <p class="text-center text-muted mb-3">
                    เมื่อยืนยันแล้ว ระบบจะบันทึกการสมัครงานของคุณ<br>
                    และคุณจะไม่สามารถสมัครตำแหน่งเดียวกันได้อีก
                </p>
                
                <div class="job-confirm-summary p-3 bg-light rounded">
                    <div class="row">
                        <div class="col-6">
                            <strong>ตำแหน่ง:</strong><br>
                            <span class="text-primary"><?= htmlspecialchars($job['job_title']) ?></span>
                        </div>
                        <div class="col-6">
                            <strong>บริษัท:</strong><br>
                            <?= htmlspecialchars($job['company_name']) ?>
                        </div>
                    </div>
                    <hr class="my-2">
                    <div class="text-center">
                        <strong>เวลาสมัคร:</strong> <span id="applicationTime"></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>ยกเลิก
                </button>
                <button type="button" class="btn btn-success" id="finalSubmit">
                    <i class="bi bi-check-circle me-1"></i>ยืนยันการสมัคร
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.required::after {
    content: ' *';
    color: red;
}

.job-summary {
    border-left: 4px solid var(--bs-primary);
}

.job-requirements-summary {
    line-height: 1.6;
    white-space: pre-line;
    background: rgba(0,0,0,0.02);
    padding: 1rem;
    border-radius: 8px;
    border-left: 4px solid var(--bs-warning);
}

.form-check-input:checked {
    background-color: var(--bs-success);
    border-color: var(--bs-success);
}

.btn-lg {
    padding: 0.75rem 2rem;
    font-size: 1.1rem;
}

/* Animation for form submission */
.form-submitting {
    opacity: 0.6;
    pointer-events: none;
}

.form-submitting .btn {
    position: relative;
}

.form-submitting .btn::after {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    margin: auto;
    border: 2px solid transparent;
    border-top-color: #ffffff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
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
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('applicationForm');
    const submitBtn = document.getElementById('submitBtn');
    const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
    const finalSubmitBtn = document.getElementById('finalSubmit');
    
    // Update application time display
    function updateApplicationTime() {
        const now = new Date();
        const timeString = now.toLocaleDateString('th-TH') + ' ' + 
                          now.toLocaleTimeString('th-TH', {hour: '2-digit', minute: '2-digit'});
        document.getElementById('applicationTime').textContent = timeString;
    }
    
    // Form submission handler
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate form
        if (!validateForm()) {
            return false;
        }
        
        // Update time and show confirmation modal
        updateApplicationTime();
        confirmModal.show();
    });
    
    // Final submit handler (ตามโจทย์ - ดึงเวลาจากเครื่อง)
    finalSubmitBtn.addEventListener('click', function() {
        // Add current timestamp (ดึงเวลาจากเครื่อง)
        const timestampInput = document.createElement('input');
        timestampInput.type = 'hidden';
        timestampInput.name = 'application_timestamp';
        timestampInput.value = new Date().toISOString();
        form.appendChild(timestampInput);
        
        // Show loading state
        form.classList.add('form-submitting');
        finalSubmitBtn.disabled = true;
        finalSubmitBtn.innerHTML = '<span class="me-2"></span>กำลังส่งข้อมูล...';
        
        // Submit form
        form.submit();
    });
    
    function validateForm() {
        let isValid = true;
        const requiredCheckboxes = form.querySelectorAll('input[type="checkbox"][required]');
        
        // Clear previous validation
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        
        // Check required checkboxes
        requiredCheckboxes.forEach(checkbox => {
            if (!checkbox.checked) {
                showFieldError(checkbox, 'กรุณายืนยันข้อมูลนี้');
                isValid = false;
            }
        });
        
        if (!isValid) {
            showAlert('กรุณายืนยันข้อมูลให้ครบถ้วนก่อนส่งใบสมัคร', 'warning');
            // Scroll to first error
            const firstError = document.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
        
        return isValid;
    }
    
    function showFieldError(field, message) {
        field.classList.add('is-invalid');
        
        // Create or update error message
        let errorDiv = field.parentNode.querySelector('.invalid-feedback');
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback';
            field.parentNode.appendChild(errorDiv);
        }
        errorDiv.textContent = message;
    }
    
    // Real-time validation
    document.querySelectorAll('input[type="checkbox"][required]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                this.classList.remove('is-invalid');
                const errorDiv = this.parentNode.querySelector('.invalid-feedback');
                if (errorDiv) {
                    errorDiv.remove();
                }
            }
        });
    });
    
    // Handle browser back/forward
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            // Reset form state if page was cached
            form.classList.remove('form-submitting');
            submitBtn.disabled = false;
            finalSubmitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>ยืนยันการสมัครงาน';
            finalSubmitBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>ยืนยันการสมัคร';
        }
    });
    
    // Debug information
    if (window.AppConfig.debug) {
        console.log('📝 Job application page loaded');
        console.log('Job ID:', <?= json_encode($job['job_id']) ?>);
        console.log('User ID:', <?= json_encode($current_user['id']) ?>);
        console.log('Current time (will be captured on submit):', new Date().toISOString());
    }
});

// Prevent form resubmission on page refresh
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script><?php
/**
 * Job Application Page - หน้าสมัครงาน (ตามโจทย์)
 * Handle job application form
 */

$page_icon = 'person-plus';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Job Information Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-1">
                    <i class="bi bi-person-plus me-2"></i>สมัครงาน
                </h4>
                <p class="mb-0 opacity-75">กรุณาตรวจสอบข้อมูลก่อนยืนยันการสมัคร</p>
            </div>
            
            <div class="card-body">
                <!-- Job Details Summary -->
                <div class="job-summary p-3 mb-4 bg-light rounded">
                    <div class="row">
                        <div class="col-md-8">
                            <h5 class="text-primary mb-2"><?= htmlspecialchars($job['job_title']) ?></h5>
                            <p class="mb-1">
                                <i class="bi bi-building me-1"></i>
                                <strong><?= htmlspecialchars($job['company_name']) ?></strong>
                            </p>
                            <p class="mb-1">
                                <i class="bi bi-geo-alt me-1"></i>
                                <?= htmlspecialchars($job['company_location']) ?>
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="mb-2">
                                <span class="badge bg-success">เปิดรับสมัคร</span>
                            </div>
                            <div class="text-muted small">
                                <i class="bi bi-calendar-event me-1"></i>
                                หมดเขต: <?= formatDate($job['deadline']) ?>
                            </div>
                            <div class="text-success small">
                                <i class="bi bi-clock me-1"></i>
                                เหลือ: <?= getDaysUntil($job['deadline']) ?> วัน
                            </div>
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
                
                <!-- Application Form -->
                <form method="POST" id="applicationForm" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <!-- Applicant Information -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-person-circle me-2"></i>ข้อมูลผู้สมัคร
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">
                                    <i class="bi bi-hash me-1"></i>รหัสผู้สมัคร
                                </label>
                                <input type="text" class="form-control" 
                                       value="<?= htmlspecialchars($current_user['id']) ?>" readonly>
                                <div class="form-text">รหัสประจำตัวในระบบ</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">
                                    <i class="bi bi-person me-1"></i>ชื่อ-นามสกุล
                                </label>
                                <input type="text" class="form-control" 
                                       value="<?= htmlspecialchars($current_user['name']) ?>" readonly>
                                <div class="form-text">ข้อมูลจากระบบ</div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info d-flex align-items-center">
                            <i class="bi bi-info-circle me-2"></i>
                            <div>
                                <strong>หมายเหตุ:</strong> 
                                ข้อมูลส่วนตัวถูกดึงจากระบบโดยอัตโนมัติ หากต้องการแก้ไข
                                <a href="index.php?page=candidates&action=edit" class="alert-link">คลิกที่นี่</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Application Confirmation -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-clipboard-check me-2"></i>การยืนยันการสมัคร
                        </h5>
                        
                        <div class="card border-warning">
                            <div class="card-body">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" 
                                           id="confirmInfo" name="confirm_info" required>
                                    <label class="form-check-label" for="confirmInfo">
                                        <strong>ข้าพเจ้ายืนยันว่า</strong> ข้อมูลส่วนตัวที่แสดงข้างต้นถูกต้อง
                                    </label>
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" 
                                           id="confirmRequirements" name="confirm_requirements" required>
                                    <label class="form-check-label" for="confirmRequirements">
                                        <strong>ข้าพเจ้ายืนยันว่า</strong> ได้อ่านคุณสมบัติผู้สมัครและเข้าใจเงื่อนไขการสมัครงาน
                                    </label>
                                </div>
                                
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           id="confirmTerms" name="confirm_terms" required>
                                    <label class="form-check-label" for="confirmTerms">
                                        <strong>ข้าพเจ้ายืนยันว่า</strong> ต้องการสมัครงานตำแหน่งนี้จริง 
                                        และเข้าใจว่าสามารถสมัครตำแหน่งเดียวกันได้เพียงครั้งเดียว
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Important Notes -->
                    <div class="alert alert-warning">
                        <h6 class="alert-heading">
                            <i class="bi bi-exclamation-triangle me-2"></i>ข้อมูลสำคัญ
                        </h6>
                        <ul class="mb-0">
                            <li><strong>เวลาในการสมัคร:</strong> ระบบจะบันทึกเวลาสมัครงานจากเครื่องของคุณ</li>
                            <li><strong>การยกเลิก:</strong> หากสมัครแล้ว สามารถยกเลิกได้เฉพาะที่มีสถานะ "รอพิจารณา" เท่านั้น</li>
                            <li><strong>การติดตาม:</strong> คุณสามารถติดตามสถานะการสมัครได้ในหน้า "ประวัติการสมัคร"</li>
                            <li><strong>ข้อมูลติดต่อ:</strong> บริษัทจะติดต่อกลับผ่านอีเมลที่ลงทะเบียนไว้</li>
                        </ul>
                    </div>
                    
                    <!-- Submit Buttons -->
                    <div class="d-flex gap-3 justify-content-center">
                        <a href="index.php?page=jobs&action=detail&id=<?= $job['job_id'] ?>" 
                           class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>กลับ
                        </a>
                        
                        <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                            <i class="bi bi-check-circle me-2"></i>
                            ยืนยันการสมัครงาน
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Job Requirements Reminder -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bi bi-list-check me-2"></i>คุณสมบัติผู้สมัคร (เตือนความจำ)
                </h6>
            </div>
            <div class="card-body">
                <div class="job-requirements-summary">
                    <?= nl2br(htmlspecialchars($job['job_requirements'])) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="bi bi-check-circle me-2"></i>ยืนยันการสมัครงาน
                </h5>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-question-circle display-1 text-success"></i>
                </div>
                <h5 class="text-center mb-3">คุณแน่ใจหรือไม่?</h5>
                <p class="text-center text-muted mb-3">
                    เมื่อยืนยันแล้ว ระบบจะบันทึกการสมัครงานของคุณ<br>
                    และคุณจะไม่สามารถสมัครตำแหน่งเดียวกันได้อีก
                </p>
                
                <div class="job-confirm-summary p-3 bg-light rounded">
                    <div class="row">
                        <div class="col-6">
                            <strong>ตำแหน่ง:</strong><br>
                            <span class="text-primary"><?= htmlspecialchars($job['job_title']) ?></span>
                        </div>
                        <div class="col-6">
                            <strong>บริษัท:</strong><br>
                            <?= htmlspecialchars($job['company_name']) ?>
                        </div>
                    </div>
                    <hr class="my-2">
                    <div class="text-center">
                        <strong>เวลาสมัคร:</strong> <span id="applicationTime"></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>ยกเลิก
                </button>
                <button type="button" class="btn btn-success" id="finalSubmit">
                    <i class="bi bi-check-circle me-1"></i>ยืนยันการสมัคร
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.required::after {
    content: ' *';
    color: red;
}

.job-summary {
    border-left: 4px solid var(--bs-primary);
}

.job-requirements-summary {
    line-height: 1.6;
    white-space: pre-line;
    background: rgba(0,0,0,0.02);
    padding: 1rem;
    border-radius: 8px;
    border-left: 4px solid var(--bs-warning);
}

.form-check-input:checked {
    background-color: var(--bs-success);
    border-color: var(--bs-success);
}

.btn-lg {
    padding: 0.75rem 2rem;
    font-size: 1.1rem;
}

/* Animation for form submission */
.form-submitting {
    opacity: 0.6;
    pointer-events: none;
}

.form-submitting .btn {
    position: relative;
}

.form-submitting .btn::after {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    margin: auto;
    border: 2px solid transparent;
    border-top-color: #ffffff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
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
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('applicationForm');
    const submitBtn = document.getElementById('submitBtn');
    const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
    const finalSubmitBtn = document.getElementById('finalSubmit');
    
    // Update application time display
    function updateApplicationTime() {
        const now = new Date();
        const timeString = now.toLocaleDateString('th-TH') + ' ' + 
                          now.toLocaleTimeString('th-TH', {hour: '2-digit', minute: '2-digit'});
        document.getElementById('applicationTime').textContent = timeString;
    }
    
    // Form submission handler
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate form
        if (!validateForm()) {
            return false;
        }
        
        // Update time and show confirmation modal
        updateApplicationTime();
        confirmModal.show();
    });
    
    // Final submit handler (ตามโจทย์ - ดึงเวลาจากเครื่อง)
    finalSubmitBtn.addEventListener('click', function() {
        // Add current timestamp (ดึงเวลาจากเครื่อง)
        const timestampInput = document.createElement('input');
        timestampInput.type = 'hidden';
        timestampInput.name = 'application_timestamp';
        timestampInput.value = new Date().toISOString();
        form.appendChild(timestampInput);
        
        // Show loading state
        form.classList.add('form-submitting');
        finalSubmitBtn.disabled = true;
        finalSubmitBtn.innerHTML = '<span class="me-2"></span>กำลังส่งข้อมูล...';
        
        // Submit form
        form.submit();
    });
    
    function validateForm() {
        let isValid = true;
        const requiredCheckboxes = form.querySelectorAll('input[type="checkbox"][required]');
        
        // Clear previous validation
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        
        // Check required checkboxes
        requiredCheckboxes.forEach(checkbox => {
            if (!checkbox.checked) {
                showFieldError(checkbox, 'กรุณายืนยันข้อมูลนี้');
                isValid = false;
            }
        });
        
        if (!isValid) {
            showAlert('กรุณายืนยันข้อมูลให้ครบถ้วนก่อนส่งใบสมัคร', 'warning');
            // Scroll to first error
            const firstError = document.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
        
        return isValid;
    }
    
    function showFieldError(field, message) {
        field.classList.add('is-invalid');
        
        // Create or update error message
        let errorDiv = field.parentNode.querySelector('.invalid-feedback');
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback';
            field.parentNode.appendChild(errorDiv);
        }
        errorDiv.textContent = message;
    }
    
    // Real-time validation
    document.querySelectorAll('input[type="checkbox"][required]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                this.classList.remove('is-invalid');
                const errorDiv = this.parentNode.querySelector('.invalid-feedback');
                if (errorDiv) {
                    errorDiv.remove();
                }
            }
        });
    });
    
    // Handle browser back/forward
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            // Reset form state if page was cached
            form.classList.remove('form-submitting');
            submitBtn.disabled = false;
            finalSubmitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>ยืนยันการสมัครงาน';
            finalSubmitBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>ยืนยันการสมัคร';
        }
    });
    
    // Debug information
    if (window.AppConfig.debug) {
        console.log('📝 Job application page loaded');
        console.log('Job ID:', <?= json_encode($job['job_id']) ?>);
        console.log('User ID:', <?= json_encode($current_user['id']) ?>);
        console.log('Current time (will be captured on submit):', new Date().toISOString());
    }
});

// Prevent form resubmission on page refresh
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script>