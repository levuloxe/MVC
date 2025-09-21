<?php
/**
 * Candidate Detail Page - หน้ารายละเอียดผู้สมัคร (ตามโจทย์)
 * Shows candidate information with sortable applications list
 */

$page_icon = 'person-circle';
$isOwnProfile = ($current_user['id'] === $candidate['candidate_id']);
?>

<div class="row">
    <!-- Candidate Information -->
    <div class="col-lg-4">
        <!-- Profile Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white text-center">
                <!-- Profile Avatar -->
                <div class="profile-avatar mx-auto mb-3">
                    <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center" 
                         style="width: 80px; height: 80px; font-size: 2rem; font-weight: bold;">
                        <?= strtoupper(substr($candidate['first_name'], 0, 1) . substr($candidate['last_name'], 0, 1)) ?>
                    </div>
                </div>
                <h4 class="mb-1"><?= htmlspecialchars($candidate['first_name'] . ' ' . $candidate['last_name']) ?></h4>
                <p class="mb-0 opacity-75">รหัส: <?= htmlspecialchars($candidate['candidate_id']) ?></p>
            </div>
            
            <div class="card-body">
                <!-- Contact Information -->
                <div class="mb-3">
                    <h6 class="text-primary mb-2">
                        <i class="bi bi-envelope me-1"></i>ข้อมูลติดต่อ
                    </h6>
                    <p class="mb-1">
                        <strong>อีเมล:</strong><br>
                        <a href="mailto:<?= htmlspecialchars($candidate['email']) ?>" 
                           class="text-decoration-none">
                            <?= htmlspecialchars($candidate['email']) ?>
                        </a>
                    </p>
                    <?php if (!empty($candidate['phone'])): ?>
                        <p class="mb-1">
                            <strong>โทรศัพท์:</strong><br>
                            <a href="tel:<?= htmlspecialchars($candidate['phone']) ?>" 
                               class="text-decoration-none">
                                <?= htmlspecialchars($candidate['phone']) ?>
                            </a>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($candidate['address'])): ?>
                        <p class="mb-0">
                            <strong>ที่อยู่:</strong><br>
                            <small class="text-muted">
                                <?= nl2br(htmlspecialchars($candidate['address'])) ?>
                            </small>
                        </p>
                    <?php endif; ?>
                </div>
                
                <!-- Registration Information -->
                <div class="mb-3">
                    <h6 class="text-primary mb-2">
                        <i class="bi bi-info-circle me-1"></i>ข้อมูลสมาชิก
                    </h6>
                    <p class="mb-1">
                        <strong>วันที่สมัครสมาชิก:</strong><br>
                        <small class="text-muted">
                            <?= formatDateTime($candidate['created_at'] ?? date('Y-m-d H:i:s')) ?>
                        </small>
                    </p>
                    <p class="mb-0">
                        <strong>สถานะ:</strong>
                        <span class="badge bg-success ms-1">ใช้งานอยู่</span>
                    </p>
                </div>
                
                <!-- Action Buttons -->
                <div class="d-grid gap-2">
                    <?php if ($is_admin): ?>
                        <!-- Admin Actions -->
                        <a href="index.php?page=admin&action=candidates" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>กลับรายการผู้สมัคร
                        </a>
                        
                        <?php if ($candidate['total_applications'] > 0): ?>
                            <button class="btn btn-outline-primary" onclick="exportApplications()">
                                <i class="bi bi-download me-1"></i>ส่งออกใบสมัคร
                            </button>
                        <?php endif; ?>
                        
                    <?php elseif ($isOwnProfile): ?>
                        <!-- Own Profile Actions -->
                        <a href="index.php?page=candidates&action=edit" class="btn btn-primary">
                            <i class="bi bi-pencil me-1"></i>แก้ไขข้อมูล
                        </a>
                        <a href="index.php?page=candidates&action=applications" class="btn btn-outline-info">
                            <i class="bi bi-clock-history me-1"></i>ประวัติการสมัคร
                        </a>
                        <a href="index.php?page=jobs" class="btn btn-outline-success">
                            <i class="bi bi-search me-1"></i>หางาน
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Statistics Card -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bi bi-graph-up me-2"></i>สถิติการสมัครงาน
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="stat-box">
                            <h4 class="text-primary mb-1"><?= number_format($candidate['total_applications'] ?? 0) ?></h4>
                            <small class="text-muted">สมัครทั้งหมด</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="stat-box">
                            <h4 class="text-warning mb-1"><?= number_format($candidate['pending_applications'] ?? 0) ?></h4>
                            <small class="text-muted">รอพิจารณา</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-box">
                            <h4 class="text-success mb-1"><?= number_format($candidate['approved_applications'] ?? 0) ?></h4>
                            <small class="text-muted">อนุมัติ</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-box">
                            <h4 class="text-danger mb-1"><?= number_format($candidate['rejected_applications'] ?? 0) ?></h4>
                            <small class="text-muted">ไม่อนุมัติ</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Applications List -->
    <div class="col-lg-8">
        <!-- Applications Header -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">
                            <i class="bi bi-file-earmark-text me-2"></i>ประวัติการสมัครงาน
                            <span class="badge bg-primary ms-2"><?= count($applications) ?></span>
                        </h5>
                    </div>
                    <div class="col-md-6">
                        <!-- Sort Options (ตามโจทย์ - เรียงใบสมัครได้) -->
                        <form method="GET" class="d-flex justify-content-md-end mt-2 mt-md-0">
                            <input type="hidden" name="page" value="<?= $_GET['page'] ?>">
                            <input type="hidden" name="action" value="<?= $_GET['action'] ?>">
                            <input type="hidden" name="id" value="<?= $_GET['id'] ?>">
                            
                            <div class="input-group" style="max-width: 250px;">
                                <span class="input-group-text">
                                    <i class="bi bi-sort-down"></i>
                                </span>
                                <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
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
            </div>
            
            <div class="card-body p-0">
                <?php if (empty($applications)): ?>
                    <!-- No Applications -->
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                        <h5 class="text-muted mb-3">ยังไม่มีการสมัครงาน</h5>
                        <p class="text-muted mb-3">
                            <?php if ($isOwnProfile): ?>
                                คุณยังไม่ได้สมัครงานตำแหน่งใดเลย
                            <?php else: ?>
                                ผู้สมัครคนนี้ยังไม่ได้สมัครงานตำแหน่งใดเลย
                            <?php endif; ?>
                        </p>
                        <?php if ($isOwnProfile): ?>
                            <a href="index.php?page=jobs" class="btn btn-primary">
                                <i class="bi bi-search me-2"></i>เริ่มหางาน
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <!-- Applications Table -->
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ตำแหน่งงาน</th>
                                    <th>บริษัท</th>
                                    <th>วันที่สมัคร</th>
                                    <th class="text-center">สถานะ</th>
                                    <th class="text-center">การดำเนินการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $app): ?>
                                    <tr class="application-row" data-application-id="<?= $app['application_id'] ?>">
                                        <!-- Job Title -->
                                        <td>
                                            <div>
                                                <div class="fw-semibold">
                                                    <a href="index.php?page=jobs&action=detail&id=<?= $app['job_id'] ?>" 
                                                       class="text-decoration-none" target="_blank">
                                                        <?= htmlspecialchars($app['job_title']) ?>
                                                        <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                                                    </a>
                                                </div>
                                                <small class="text-muted">รหัส: <?= $app['job_id'] ?></small>
                                            </div>
                                        </td>
                                        
                                        <!-- Company -->
                                        <td>
                                            <div>
                                                <div><?= htmlspecialchars($app['company_name']) ?></div>
                                                <small class="text-muted">
                                                    <i class="bi bi-geo-alt me-1"></i>
                                                    <?= htmlspecialchars($app['company_location'] ?? 'ไม่ระบุ') ?>
                                                </small>
                                            </div>
                                        </td>
                                        
                                        <!-- Application Date -->
                                        <td>
                                            <div>
                                                <div><?= formatDate($app['application_date']) ?></div>
                                                <small class="text-muted">
                                                    <?= formatTime($app['application_date']) ?>
                                                </small>
                                            </div>
                                        </td>
                                        
                                        <!-- Status -->
                                        <td class="text-center">
                                            <?php
                                            $statusClass = '';
                                            $statusIcon = '';
                                            switch ($app['status']) {
                                                case 'อนุมัติ':
                                                    $statusClass = 'success';
                                                    $statusIcon = 'check-circle';
                                                    break;
                                                case 'ไม่อนุมัติ':
                                                    $statusClass = 'danger';
                                                    $statusIcon = 'x-circle';
                                                    break;
                                                default:
                                                    $statusClass = 'warning';
                                                    $statusIcon = 'clock';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge bg-<?= $statusClass ?> status-badge">
                                                <i class="bi bi-<?= $statusIcon ?> me-1"></i>
                                                <?= htmlspecialchars($app['status']) ?>
                                            </span>
                                        </td>
                                        
                                        <!-- Actions -->
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <!-- View Job -->
                                                <a href="index.php?page=jobs&action=detail&id=<?= $app['job_id'] ?>" 
                                                   class="btn btn-outline-primary btn-sm" 
                                                   title="ดูรายละเอียดงาน" target="_blank">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                
                                                <!-- Application Actions -->
                                                <?php if ($isOwnProfile && $app['status'] === 'รอพิจารณา'): ?>
                                                    <button class="btn btn-outline-danger btn-sm" 
                                                            onclick="cancelApplication('<?= $app['application_id'] ?>', '<?= htmlspecialchars($app['job_title']) ?>')"
                                                            title="ยกเลิกการสมัคร">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                <?php endif; ?>
                                                
                                                <?php if ($is_admin): ?>
                                                    <!-- Admin Actions -->
                                                    <?php if ($app['status'] === 'รอพิจารณา'): ?>
                                                        <button class="btn btn-outline-success btn-sm" 
                                                                onclick="updateApplicationStatus('<?= $app['application_id'] ?>', 'อนุมัติ')"
                                                                title="อนุมัติ">
                                                            <i class="bi bi-check"></i>
                                                        </button>
                                                        <button class="btn btn-outline-danger btn-sm" 
                                                                onclick="updateApplicationStatus('<?= $app['application_id'] ?>', 'ไม่อนุมัติ')"
                                                                title="ไม่อนุมัติ">
                                                            <i class="bi bi-x"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Applications Summary -->
                    <div class="card-footer bg-light">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <small class="text-muted">ทั้งหมด</small>
                                <div class="fw-bold text-primary"><?= count($applications) ?></div>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">รอพิจารณา</small>
                                <div class="fw-bold text-warning">
                                    <?= count(array_filter($applications, fn($app) => $app['status'] === 'รอพิจารณา')) ?>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">อนุมัติ</small>
                                <div class="fw-bold text-success">
                                    <?= count(array_filter($applications, fn($app) => $app['status'] === 'อนุมัติ')) ?>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">ไม่อนุมัติ</small>
                                <div class="fw-bold text-danger">
                                    <?= count(array_filter($applications, fn($app) => $app['status'] === 'ไม่อนุมัติ')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Application Modal -->
<?php if ($isOwnProfile): ?>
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
<?php endif; ?>

<style>
.profile-avatar {
    width: fit-content;
    margin: 0 auto;
}

.stat-box {
    padding: 0.75rem;
    border-radius: 8px;
    background: rgba(0,0,0,0.02);
    border: 1px solid rgba(0,0,0,0.1);
    transition: all 0.2s ease;
}

.stat-box:hover {
    background: rgba(0,0,0,0.05);
    transform: translateY(-1px);
}

.application-row:hover {
    background-color: rgba(0, 86, 179, 0.05);
}

.status-badge {
    font-size: 0.875rem;
    padding: 0.5rem 0.75rem;
    border-radius: 20px;
}

.table th {
    font-weight: 600;
    color: var(--bs-dark);
    background-color: var(--bs-light) !important;
    border-top: none;
    border-bottom: 2px solid #dee2e6;
}

.table td {
    vertical-align: middle;
    padding: 1rem 0.75rem;
}

.btn-group-sm .btn {
    padding: 0.375rem 0.5rem;
}

/* Card animations */
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Loading states */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .profile-avatar {
        margin-bottom: 1rem;
    }
    
    .stat-box {
        margin-bottom: 0.5rem;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.375rem;
        font-size: 0.75rem;
    }
    
    .status-badge {
        font-size: 0.75rem;
        padding: 0.375rem 0.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($isOwnProfile): ?>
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
        
        form.appendChild(csrfInput);
        form.appendChild(appInput);
        document.body.appendChild(form);
        form.submit();
    });
    <?php endif; ?>
    
    <?php if ($is_admin): ?>
    // Admin functions
    window.updateApplicationStatus = function(applicationId, status) {
        if (!confirm(`คุณแน่ใจหรือไม่ที่จะเปลี่ยนสถานะเป็น "${status}"?`)) {
            return;
        }
        
        showLoading();
        
        const formData = new FormData();
        formData.append('csrf_token', '<?= generateCSRFToken() ?>');
        formData.append('application_id', applicationId);
        formData.append('status', status);
        
        fetch('index.php?page=admin&action=update_application_status', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                showAlert('อัพเดทสถานะเรียบร้อยแล้ว', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showAlert(data.message || 'เกิดข้อผิดพลาด', 'danger');
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            showAlert('เกิดข้อผิดพลาดในการอัพเดทสถานะ', 'danger');
        });
    };
    
    window.exportApplications = function() {
        showLoading();
        const candidateId = '<?= $candidate['candidate_id'] ?>';
        const exportUrl = `index.php?page=admin&action=export&type=applications&candidate_id=${candidateId}&format=csv`;
        
        const iframe = document.createElement('iframe');
        iframe.style.display = 'none';
        iframe.src = exportUrl;
        document.body.appendChild(iframe);
        
        setTimeout(() => {
            document.body.removeChild(iframe);
            hideLoading();
            showAlert('การส่งออกข้อมูลเริ่มต้นแล้ว', 'success');
        }, 2000);
    };
    <?php endif; ?>
    
    // Row animations
    document.querySelectorAll('.application-row').forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.01)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    // Auto refresh (only if no modal is open)
    <?php if (!DEBUG): ?>
    setInterval(() => {
        if (!document.querySelector('.modal.show')) {
            // Check for updates without full refresh
            checkForUpdates();
        }
    }, 60000); // 1 minute
    
    function checkForUpdates() {
        // Could implement AJAX check for application status updates
        // For now, just reload if significant time has passed
        const lastUpdate = localStorage.getItem('lastCandidateUpdate');
        const now = new Date().getTime();
        if (!lastUpdate || (now - parseInt(lastUpdate)) > 300000) { // 5 minutes
            location.reload();
        }
    }
    
    // Store current timestamp
    localStorage.setItem('lastCandidateUpdate', new Date().getTime().toString());
    <?php endif; ?>
    
    // Debug information
    if (window.AppConfig.debug) {
        console.log('👤 Candidate detail page loaded');
        console.log('Candidate ID:', '<?= $candidate['candidate_id'] ?>');
        console.log('Total applications:', <?= count($applications) ?>);
        console.log('Current sort:', '<?= $current_sort ?>');
        console.log('Is own profile:', <?= $isOwnProfile ? 'true' : 'false' ?>);
    }
});
</script>