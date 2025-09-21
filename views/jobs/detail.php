<?php
/**
 * Job Detail Page
 * Show detailed information about a job position
 */

$page_icon = 'briefcase';
$isExpired = isDatePassed($job['deadline']);
$daysLeft = getDaysUntil($job['deadline']);
?>

<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-1"><?= htmlspecialchars($job['job_title']) ?></h3>
                        <p class="mb-0 opacity-75">
                            <i class="bi bi-building me-1"></i>
                            <?= htmlspecialchars($job['company_name']) ?>
                        </p>
                    </div>
                    <div class="text-end">
                        <?php if (!$isExpired): ?>
                            <span class="badge bg-success fs-6 mb-2">เปิดรับสมัคร</span>
                        <?php else: ?>
                            <span class="badge bg-secondary fs-6 mb-2">ปิดรับสมัคร</span>
                        <?php endif; ?>
                        <br>
                        <small>รหัส: <?= $job['job_id'] ?></small>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Job Description -->
                <div class="mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="bi bi-file-text me-2"></i>รายละเอียดงาน
                    </h5>
                    <div class="job-description">
                        <?= nl2br(htmlspecialchars($job['job_description'])) ?>
                    </div>
                </div>
                
                <!-- Requirements -->
                <div class="mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="bi bi-list-check me-2"></i>คุณสมบัติผู้สมัคร
                    </h5>
                    <div class="job-requirements">
                        <?= nl2br(htmlspecialchars($job['job_requirements'])) ?>
                    </div>
                </div>
                
                <!-- Company Information -->
                <div class="mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="bi bi-building me-2"></i>ข้อมูลบริษัท
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>ชื่อบริษัท:</strong><br>
                                <?= htmlspecialchars($job['company_name']) ?>
                            </div>
                            <div class="mb-3">
                                <strong>ที่อยู่:</strong><br>
                                <?= nl2br(htmlspecialchars($job['company_location'])) ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <?php if (!empty($job['company_website'])): ?>
                                <div class="mb-3">
                                    <strong>เว็บไซต์:</strong><br>
                                    <a href="<?= htmlspecialchars($job['company_website']) ?>" 
                                       target="_blank" class="text-decoration-none">
                                        <?= htmlspecialchars($job['company_website']) ?>
                                        <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($job['company_email'])): ?>
                                <div class="mb-3">
                                    <strong>อีเมล:</strong><br>
                                    <a href="mailto:<?= htmlspecialchars($job['company_email']) ?>" 
                                       class="text-decoration-none">
                                        <?= htmlspecialchars($job['company_email']) ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Application Status for User -->
                <?php if ($is_logged_in && !$is_admin && $user_application): ?>
                    <div class="alert alert-info d-flex align-items-center">
                        <i class="bi bi-info-circle me-2 fs-5"></i>
                        <div>
                            <strong>คุณได้สมัครงานตำแหน่งนี้แล้ว</strong><br>
                            <small>
                                วันที่สมัคร: <?= formatDateTime($user_application['application_date']) ?> 
                                | สถานะ: 
                                <span class="badge bg-<?= $user_application['status'] === 'อนุมัติ' ? 'success' : ($user_application['status'] === 'ไม่อนุมัติ' ? 'danger' : 'warning') ?>">
                                    <?= htmlspecialchars($user_application['status']) ?>
                                </span>
                            </small>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Application Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-event me-2"></i>ข้อมูลการสมัคร
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>วันที่ปิดรับสมัคร:</strong><br>
                    <span class="text-<?= $isExpired ? 'danger' : 'success' ?>">
                        <?= formatDate($job['deadline']) ?>
                    </span>
                </div>
                
                <div class="mb-3">
                    <strong>เวลาที่เหลือ:</strong><br>
                    <?php if ($isExpired): ?>
                        <span class="text-danger">
                            <i class="bi bi-x-circle me-1"></i>หมดเขตแล้ว
                        </span>
                    <?php else: ?>
                        <span class="text-success">
                            <i class="bi bi-clock me-1"></i>
                            อีก <?= $daysLeft ?> วัน
                        </span>
                    <?php endif; ?>
                </div>
                
                <!-- Application Count (Admin only) -->
                <?php if ($is_admin): ?>
                    <div class="mb-3">
                        <strong>จำนวนผู้สมัคร:</strong><br>
                        <span class="text-info">
                            <i class="bi bi-people me-1"></i>
                            <?= number_format($application_count) ?> คน
                        </span>
                    </div>
                <?php endif; ?>
                
                <hr>
                
                <!-- Action Buttons -->
                <div class="d-grid gap-2">
                    <?php if ($is_admin): ?>
                        <!-- Admin Actions -->
                        <button class="btn btn-primary" onclick="viewApplications('<?= $job['job_id'] ?>')">
                            <i class="bi bi-people me-2"></i>
                            ดูรายชื่อผู้สมัคร (<?= $application_count ?>)
                        </button>
                        <a href="index.php?page=admin" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>กลับรายการผู้สมัคร
                        </a>
                        
                    <?php elseif ($is_logged_in): ?>
                        <!-- Logged in User Actions -->
                        <?php if ($can_apply): ?>
                            <a href="index.php?page=jobs&action=apply&job_id=<?= $job['job_id'] ?>" 
                               class="btn btn-primary btn-lg">
                                <i class="bi bi-person-plus me-2"></i>สมัครงานเลย
                            </a>
                            <small class="text-muted text-center">
                                <i class="bi bi-info-circle me-1"></i>
                                คลิกเพื่อไปหน้าสมัครงาน
                            </small>
                        <?php elseif ($user_application): ?>
                            <button class="btn btn-success btn-lg" disabled>
                                <i class="bi bi-check-circle me-2"></i>สมัครงานแล้ว
                            </button>
                            <small class="text-muted text-center">
                                สถานะ: <?= htmlspecialchars($user_application['status']) ?>
                            </small>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-lg" disabled>
                                <i class="bi bi-x-circle me-2"></i>ปิดรับสมัครแล้ว
                            </button>
                        <?php endif; ?>
                        
                        <a href="index.php?page=jobs" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left me-2"></i>กลับรายการงาน
                        </a>
                        
                    <?php else: ?>
                        <!-- Guest User Actions -->
                        <?php if (!$isExpired): ?>
                            <a href="index.php?page=auth&action=login" class="btn btn-primary btn-lg">
                                <i class="bi bi-box-arrow-in-right me-2"></i>เข้าสู่ระบบเพื่อสมัคร
                            </a>
                            <small class="text-muted text-center">
                                <i class="bi bi-info-circle me-1"></i>
                                ต้องเข้าสู่ระบบก่อนสมัครงาน
                            </small>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-lg" disabled>
                                <i class="bi bi-x-circle me-2"></i>หมดเขตสมัครแล้ว
                            </button>
                        <?php endif; ?>
                        
                        <a href="index.php?page=jobs" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left me-2"></i>ดูงานอื่นๆ
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Job Stats -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bi bi-graph-up me-2"></i>สถิติตำแหน่งงาน
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="stat-item">
                            <h4 class="text-primary mb-1"><?= $job['job_id'] ?></h4>
                            <small class="text-muted">รหัสงาน</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-item">
                            <h4 class="text-success mb-1">
                                <?= $job['status'] === 'เปิด' && !$isExpired ? 'เปิด' : 'ปิด' ?>
                            </h4>
                            <small class="text-muted">สถานะ</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Share Job -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bi bi-share me-2"></i>แชร์ตำแหน่งงาน
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary btn-sm" onclick="copyJobLink()">
                        <i class="bi bi-link-45deg me-2"></i>คัดลอกลิงก์
                    </button>
                    <div class="row">
                        <div class="col-6">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(getCurrentUrl()) ?>" 
                               target="_blank" class="btn btn-outline-primary btn-sm w-100">
                                <i class="bi bi-facebook me-1"></i>Facebook
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="https://twitter.com/intent/tweet?url=<?= urlencode(getCurrentUrl()) ?>&text=<?= urlencode($job['job_title'] . ' - ' . $job['company_name']) ?>" 
                               target="_blank" class="btn btn-outline-info btn-sm w-100">
                                <i class="bi bi-twitter me-1"></i>Twitter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Admin Modal for Applications -->
<?php if ($is_admin): ?>
<div class="modal fade" id="applicationsModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-people me-2"></i>รายชื่อผู้สมัครงาน
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="applicationsContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">กำลังโหลด...</span>
                        </div>
                        <p class="mt-2">กำลังโหลดข้อมูลผู้สมัคร...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
.job-description, .job-requirements {
    line-height: 1.6;
    white-space: pre-line;
    background: rgba(0,0,0,0.02);
    padding: 1rem;
    border-radius: 8px;
    border-left: 4px solid var(--primary-color);
}

.stat-item {
    padding: 0.5rem;
    border-radius: 8px;
    background: rgba(0,0,0,0.02);
}

.card {
    border-radius: 12px;
}

.card-header {
    border-radius: 12px 12px 0 0 !important;
}

.btn {
    border-radius: 8px;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .col-lg-8, .col-lg-4 {
        margin-bottom: 1rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .job-description, .job-requirements {
        padding: 0.75rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($is_admin): ?>
    // Admin functionality - view applications
    window.viewApplications = function(jobId) {
        const modal = new bootstrap.Modal(document.getElementById('applicationsModal'));
        const content = document.getElementById('applicationsContent');
        
        modal.show();
        
        // Fetch applications
        fetch(`index.php?page=jobs&action=applications&job_id=${jobId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let html = `
                        <div class="mb-3">
                            <h6 class="text-primary">${data.job.job_title}</h6>
                            <p class="text-muted mb-0">${data.job.company_name}</p>
                        </div>
                    `;
                    
                    if (data.applications.length === 0) {
                        html += `
                            <div class="text-center py-4">
                                <i class="bi bi-inbox display-1 text-muted"></i>
                                <h5 class="text-muted mt-3">ยังไม่มีผู้สมัครงาน</h5>
                                <p class="text-muted">ตำแหน่งนี้ยังไม่มีใครสมัครเข้ามา</p>
                            </div>
                        `;
                    } else {
                        html += `
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>รหัสผู้สมัคร</th>
                                            <th>ชื่อ-นามสกุล</th>
                                            <th>อีเมล</th>
                                            <th>วันที่สมัคร</th>
                                            <th>สถานะ</th>
                                            <th>การดำเนินการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                        `;
                        
                        data.applications.forEach(app => {
                            const statusClass = app.status === 'อนุมัติ' ? 'success' : 
                                              app.status === 'ไม่อนุมัติ' ? 'danger' : 'warning';
                            const date = new Date(app.application_date);
                            const formattedDate = date.toLocaleDateString('th-TH') + ' ' + 
                                                date.toLocaleTimeString('th-TH', {hour: '2-digit', minute: '2-digit'});
                            
                            html += `
                                <tr>
                                    <td><strong>${app.candidate_id}</strong></td>
                                    <td>${app.candidate_name}</td>
                                    <td><a href="mailto:${app.email}" class="text-decoration-none">${app.email}</a></td>
                                    <td>${formattedDate}</td>
                                    <td><span class="badge bg-${statusClass}">${app.status}</span></td>
                                    <td>
                                        <a href="index.php?page=admin&action=candidate_detail&id=${app.candidate_id}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> ดูรายละเอียด
                                        </a>
                                    </td>
                                </tr>
                            `;
                        });
                        
                        html += `
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3 p-3 bg-light rounded">
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <h5 class="text-primary mb-1">${data.count}</h5>
                                        <small class="text-muted">ผู้สมัครทั้งหมด</small>
                                    </div>
                                    <div class="col-md-4">
                                        <h5 class="text-warning mb-1">${data.applications.filter(a => a.status === 'รอพิจารณา').length}</h5>
                                        <small class="text-muted">รอพิจารณา</small>
                                    </div>
                                    <div class="col-md-4">
                                        <h5 class="text-success mb-1">${data.applications.filter(a => a.status === 'อนุมัติ').length}</h5>
                                        <small class="text-muted">อนุมัติ</small>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                    
                    content.innerHTML = html;
                } else {
                    content.innerHTML = '<div class="alert alert-danger">เกิดข้อผิดพลาดในการโหลดข้อมูล</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                content.innerHTML = '<div class="alert alert-danger">เกิดข้อผิดพลาดในการโหลดข้อมูล</div>';
            });
    };
    <?php endif; ?>
    
    // Copy job link functionality
    window.copyJobLink = function() {
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => {
            showAlert('คัดลอกลิงก์เรียบร้อยแล้ว', 'success');
        }).catch(() => {
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = url;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            showAlert('คัดลอกลิงก์เรียบร้อยแล้ว', 'success');
        });
    };
    
    // Track job detail view
    if (window.AppConfig.debug) {
        console.log('📋 Job detail viewed:', <?= json_encode($job['job_id']) ?>);
        console.log('Can apply:', <?= json_encode($can_apply ?? false) ?>);
    }
});
</script>