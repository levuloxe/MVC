<?php
/**
 * User Applications History Page - หน้าประวัติการสมัครงานของผู้ใช้
 * Shows user's own job applications history
 */

$page_icon = 'clock-history';
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-1">
                    <i class="bi bi-clock-history me-2"></i>ประวัติการสมัครงาน
                </h3>
                <p class="text-muted mb-0">รายการใบสมัครงานทั้งหมดของคุณ</p>
            </div>
            <div>
                <a href="index.php?page=jobs" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>หางานเพิ่ม
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-primary text-white border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-file-earmark-text-fill display-6"></i>
                </div>
                <div>
                    <h3 class="mb-1"><?= number_format(count($applications)) ?></h3>
                    <p class="mb-0">ใบสมัครทั้งหมด</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-warning text-white border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-clock-fill display-6"></i>
                </div>
                <div>
                    <h3 class="mb-1">
                        <?= number_format(count(array_filter($applications, fn($app) => $app['status'] === 'รอพิจารณา'))) ?>
                    </h3>
                    <p class="mb-0">รอพิจารณา</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-success text-white border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-check-circle-fill display-6"></i>
                </div>
                <div>
                    <h3 class="mb-1">
                        <?= number_format(count(array_filter($applications, fn($app) => $app['status'] === 'อนุมัติ'))) ?>
                    </h3>
                    <p class="mb-0">อนุมัติ</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-danger text-white border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-x-circle-fill display-6"></i>
                </div>
                <div>
                    <h3 class="mb-1">
                        <?= number_format(count(array_filter($applications, fn($app) => $app['status'] === 'ไม่อนุมัติ'))) ?>
                    </h3>
                    <p class="mb-0">ไม่อนุมัติ</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter and Sort -->
<div class="row mb-4">
    <div class="col-lg-6">
        <!-- Status Filter -->
        <form method="GET" class="d-flex">
            <input type="hidden" name="page" value="candidates">
            <input type="hidden" name="action" value="applications">
            <?php if ($current_sort !== 'date_desc'): ?>
                <input type="hidden" name="sort" value="<?= htmlspecialchars($current_sort) ?>">
            <?php endif; ?>
            
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-funnel"></i>
                </span>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">ทุกสถานะ</option>
                    <option value="รอพิจารณา" <?= ($status_filter === 'รอพิจารณา') ? 'selected' : '' ?>>
                        รอพิจารณา
                    </option>
                    <option value="อนุมัติ" <?= ($status_filter === 'อนุมัติ') ? 'selected' : '' ?>>
                        อนุมัติ
                    </option>
                    <option value="ไม่อนุมัติ" <?= ($status_filter === 'ไม่อนุมัติ') ? 'selected' : '' ?>>
                        ไม่อนุมัติ
                    </option>
                </select>
                <?php if ($status_filter): ?>
                    <a href="index.php?page=candidates&action=applications" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    
    <div class="col-lg-6">
        <!-- Sort Options -->
        <form method="GET" class="d-flex">
            <input type="hidden" name="page" value="candidates">
            <input type="hidden" name="action" value="applications">
            <?php if ($status_filter): ?>
                <input type="hidden" name="status" value="<?= htmlspecialchars($status_filter) ?>">
            <?php endif; ?>
            
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-sort-down"></i>
                </span>
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="date_desc" <?= ($current_sort === 'date_desc') ? 'selected' : '' ?>>
                        วันที่สมัครล่าสุด
                    </option>
                    <option value="date_asc" <?= ($current_sort === 'date_asc') ? 'selected' : '' ?>>
                        วันที่สมัครเก่าสุด
                    </option>
                    <option value="job_title" <?= ($current_sort === 'job_title') ? 'selected' : '' ?>>
                        ชื่อตำแหน่งงาน
                    </option>
                    <option value="company" <?= ($current_sort === 'company') ? 'selected' : '' ?>>
                        ชื่อบริษัท
                    </option>
                    <option value="status" <?= ($current_sort === 'status') ? 'selected' : '' ?>>
                        สถานะ
                    </option>
                </select>
            </div>
        </form>
    </div>
</div>

<!-- Applications List -->
<?php if (empty($applications)): ?>
    <!-- No Applications -->
    <div class="card shadow-sm border-0">
        <div class="card-body text-center py-5">
            <i class="bi bi-inbox display-1 text-muted mb-3"></i>
            <h4 class="text-muted mb-3">ยังไม่มีการสมัครงาน</h4>
            <p class="text-muted mb-4">
                คุณยังไม่ได้สมัครงานตำแหน่งใดเลย<br>
                เริ่มต้นการหางานใหม่ได้เลยตอนนี้
            </p>
            <a href="index.php?page=jobs" class="btn btn-primary btn-lg">
                <i class="bi bi-search me-2"></i>เริ่มหางาน
            </a>
        </div>
    </div>
<?php else: ?>
    <!-- Applications Grid -->
    <div class="row">
        <?php foreach ($applications as $index => $app): ?>
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card h-100 border-0 shadow-sm application-card" data-application-id="<?= $app['application_id'] ?>">
                    <!-- Status Header -->
                    <div class="card-header border-0 <?php
                        switch ($app['status']) {
                            case 'อนุมัติ':
                                echo 'bg-success text-white';
                                break;
                            case 'ไม่อนุมัติ':
                                echo 'bg-danger text-white';
                                break;
                            default:
                                echo 'bg-warning text-dark';
                                break;
                        }
                    ?>">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">
                                    <i class="bi bi-<?php
                                        switch ($app['status']) {
                                            case 'อนุมัติ':
                                                echo 'check-circle';
                                                break;
                                            case 'ไม่อนุมัติ':
                                                echo 'x-circle';
                                                break;
                                            default:
                                                echo 'clock';
                                                break;
                                        }
                                    ?> me-1"></i>
                                    <?= htmlspecialchars($app['status']) ?>
                                </h6>
                            </div>
                            <div>
                                <small><?= formatDate($app['application_date']) ?></small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <!-- Job Information -->
                        <div class="mb-3">
                            <h5 class="card-title mb-2">
                                <a href="index.php?page=jobs&action=detail&id=<?= $app['job_id'] ?>" 
                                   class="text-decoration-none" target="_blank">
                                    <?= htmlspecialchars($app['job_title']) ?>
                                    <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                                </a>
                            </h5>
                            <h6 class="card-subtitle text-muted mb-2">
                                <i class="bi bi-building me-1"></i>
                                <?= htmlspecialchars($app['company_name']) ?>
                            </h6>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-geo-alt me-1"></i>
                                <?= htmlspecialchars($app['company_location'] ?? 'ไม่ระบุ') ?>
                            </p>
                        </div>
                        
                        <!-- Application Details -->
                        <div class="application-details mb-3">
                            <div class="row small text-muted">
                                <div class="col-6">
                                    <strong>รหัสใบสมัคร:</strong><br>
                                    <?= $app['application_id'] ?>
                                </div>
                                <div class="col-6">
                                    <strong>เวลาที่สมัคร:</strong><br>
                                    <?= formatTime($app['application_date']) ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Job Status Info -->
                        <?php if (isset($app['job_deadline'])): ?>
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    <strong>ปิดรับสมัคร:</strong> <?= formatDate($app['job_deadline']) ?>
                                    <?php if (isDatePassed($app['job_deadline'])): ?>
                                        <span class="text-danger">(หมดเขตแล้ว)</span>
                                    <?php else: ?>
                                        <span class="text-success">(เหลือ <?= getDaysUntil($app['job_deadline']) ?> วัน)</span>
                                    <?php endif; ?>
                                </small>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Actions Footer -->
                    <div class="card-footer bg-light border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <!-- View Job -->
                            <a href="index.php?page=jobs&action=detail&id=<?= $app['job_id'] ?>" 
                               class="btn btn-outline-primary btn-sm" target="_blank">
                                <i class="bi bi-eye me-1"></i>ดูงาน
                            </a>
                            
                            <!-- Cancel Application (if pending) -->
                            <?php if ($app['status'] === 'รอพิจารณา'): ?>
                                <button class="btn btn-outline-danger btn-sm" 
                                        onclick="cancelApplication('<?= $app['application_id'] ?>', '<?= htmlspecialchars($app['job_title']) ?>')">
                                    <i class="bi bi-trash me-1"></i>ยกเลิกการสมัคร
                                </button>
                            <?php else: ?>
                                <span class="text-muted small">
                                    <i class="bi bi-info-circle me-1"></i>
                                    <?php if ($app['status'] === 'อนุมัติ'): ?>
                                        การสมัครได้รับการอนุมัติแล้ว
                                    <?php else: ?>
                                        การสมัครไม่ได้รับการอนุมัติ
                                    <?php endif; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Motivational message every 4 applications -->
            <?php if (($index + 1) % 4 === 0 && $index < count($applications) - 1): ?>
                <div class="col-12 mb-4">
                    <div class="card bg-light border-0 text-center py-3">
                        <div class="card-body">
                            <p class="mb-0 text-muted">
                                <i class="bi bi-lightbulb me-1"></i>
                                💡 <strong>เคล็ดลับ:</strong> การติดตามผลการสมัครงานอย่างสม่ำเสมอจะช่วยให้คุณวางแผนการหางานได้ดีขึ้น
                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    
    <!-- Summary Footer -->
    <div class="card bg-light border-0 mt-4">
        <div class="card-body text-center">
            <h6 class="text-muted mb-2">สรุปการสมัครงาน</h6>
            <p class="mb-0">
                คุณได้สมัครงานทั้งหมด <strong><?= count($applications) ?></strong> ตำแหน่ง
                <?php if ($status_filter): ?>
                    (กรองตามสถานะ: <?= htmlspecialchars($status_filter) ?>)
                <?php endif; ?>
            </p>
        </div>
    </div>
<?php endif; ?>

<!-- Cancel Application Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle me-2"></i>ยกเลิกการสมัครงาน
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-question-circle display-1 text-danger"></i>
                </div>
                <h5 class="text-center mb-3">คุณแน่ใจหรือไม่?</h5>
                <p class="text-center text-muted mb-3">
                    คุณต้องการยกเลิกการสมัครงาน<br>
                    <strong id="cancelJobTitle"></strong>
                </p>
                <div class="alert alert-warning">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>หมายเหตุ:</strong> เมื่อยกเลิกแล้ว คุณสามารถสมัครตำแหน่งเดียวกันได้อีกครั้ง
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>ไม่ยกเลิก
                </button>
                <button type="button" class="btn btn-danger" id="confirmCancel">
                    <i class="bi bi-trash me-1"></i>ยืนยันยกเลิก
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.application-card {
    transition: all 0.3s ease;
    border-radius: 12px;
}

.application-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.card-header {
    border-radius: 12px 12px 0 0 !important;
}

.application-details .row > div {
    padding: 0.5rem;
    background: rgba(0,0,0,0.02);
    border-radius: 6px;
    margin-bottom: 0.5rem;
}

/* Status-based styling */
.card-header.bg-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
}

.card-header.bg-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
}

.card-header.bg-danger {
    background: linear-gradient(135deg, #dc3545, #e83e8c) !important;
}

/* Statistics cards animation */
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Mobile responsive */
@media (max-width: 768px) {
    .application-details .row {
        text-align: center;
    }
    
    .card-footer .d-flex {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .card-footer .btn, 
    .card-footer .text-muted {
        width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cancel application functionality
    let currentApplicationId = null;
    const cancelModal = new bootstrap.Modal(document.getElementById('cancelModal'));
    
    window.cancelApplication = function(applicationId, jobTitle) {
        currentApplicationId = applicationId;
        document.getElementById('cancelJobTitle').textContent = jobTitle;
        cancelModal.show();
    };
    
    document.getElementById('confirmCancel').addEventListener('click', function() {
        if (!currentApplicationId) return;
        
        showLoading();
        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>กำลังยกเลิก...';
        
        // Submit cancellation
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'index.php?page=candidates&action=cancel_application';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = 'csrf_token';
        csrfInput.value = '<?= generateCSRFToken() ?>';
        
        const appInput = document.createElement('input');
        appInput.type = 'hidden';
        appInput.name = 'application_id';
        appInput.value = currentApplicationId;
        
        const redirectInput = document.createElement('input');
        redirectInput.type = 'hidden';
        redirectInput.name = 'redirect_to';
        redirectInput.value = 'applications';
        
        form.appendChild(csrfInput);
        form.appendChild(appInput);
        form.appendChild(redirectInput);
        document.body.appendChild(form);
        form.submit();
    });
    
    // Card animations
    document.querySelectorAll('.application-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Auto refresh for status updates
    <?php if (!DEBUG): ?>
    setInterval(() => {
        // Check for application status updates
        if (!document.querySelector('.modal.show')) {
            checkStatusUpdates();
        }
    }, 30000); // 30 seconds
    
    function checkStatusUpdates() {
        // Could implement AJAX polling for real-time status updates
        const lastCheck = localStorage.getItem('lastStatusCheck');
        const now = new Date().getTime();
        if (!lastCheck || (now - parseInt(lastCheck)) > 300000) { // 5 minutes
            localStorage.setItem('lastStatusCheck', now.toString());
            // Subtle notification that updates might be available
        }
    }
    <?php endif; ?>
    
    // Debug information
    if (window.AppConfig.debug) {
        console.log('📋 User applications page loaded');
        console.log('Total applications:', <?= count($applications) ?>);
        console.log('Status filter:', '<?= $status_filter ?>');
        console.log('Current sort:', '<?= $current_sort ?>');
    }
});
</script>