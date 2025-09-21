<?php
/**
 * Jobs Listing Page - หน้าตำแหน่งงานที่เปิด (ตามโจทย์)
 * Shows all open job positions with sorting capabilities
 */

// Set page icon for breadcrumb
$page_icon = 'search';
?>

<!-- Page Controls -->
<div class="row mb-4">
    <div class="col-lg-8">
        <!-- Search Form -->
        <form method="GET" class="d-flex">
            <input type="hidden" name="page" value="jobs">
            <?php if ($current_sort !== 'job_title'): ?>
                <input type="hidden" name="sort" value="<?= htmlspecialchars($current_sort) ?>">
            <?php endif; ?>
            
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" 
                       class="form-control" 
                       name="search" 
                       value="<?= htmlspecialchars($search_term) ?>" 
                       placeholder="ค้นหาตำแหน่งงาน บริษัท หรือสถานที่...">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search me-1"></i>ค้นหา
                </button>
                <?php if ($search_term): ?>
                    <a href="index.php?page=jobs" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    
    <div class="col-lg-4">
        <!-- Sort Options (ตามโจทย์ - เรียงตามชื่อตำแหน่ง/บริษัท/วันหมดเขต) -->
        <form method="GET" class="d-flex">
            <input type="hidden" name="page" value="jobs">
            <?php if ($search_term): ?>
                <input type="hidden" name="search" value="<?= htmlspecialchars($search_term) ?>">
            <?php endif; ?>
            
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-sort-down"></i>
                </span>
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="job_title" <?= $current_sort === 'job_title' ? 'selected' : '' ?>>
                        เรียงตามชื่อตำแหน่ง
                    </option>
                    <option value="company_name" <?= $current_sort === 'company_name' ? 'selected' : '' ?>>
                        เรียงตามชื่อบริษัท
                    </option>
                    <option value="deadline" <?= $current_sort === 'deadline' ? 'selected' : '' ?>>
                        เรียงตามวันหมดเขต
                    </option>
                </select>
            </div>
        </form>
    </div>
</div>

<!-- Results Summary -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">
                    <?php if ($search_term): ?>
                        ผลการค้นหา "<?= htmlspecialchars($search_term) ?>"
                    <?php else: ?>
                        ตำแหน่งงานที่เปิดรับสมัคร
                    <?php endif; ?>
                    <span class="badge bg-primary ms-2"><?= count($jobs) ?> ตำแหน่ง</span>
                </h5>
            </div>
            
            <div class="text-muted small">
                เรียงตาม: 
                <?php 
                $sortLabels = [
                    'job_title' => 'ชื่อตำแหน่ง',
                    'company_name' => 'ชื่อบริษัท', 
                    'deadline' => 'วันหมดเขต'
                ];
                echo $sortLabels[$current_sort] ?? 'ชื่อตำแหน่ง';
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Jobs Grid -->
<?php if (empty($jobs)): ?>
    <!-- No Jobs Found -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-search display-1 text-muted mb-3"></i>
                    <h4 class="text-muted mb-3">
                        <?php if ($search_term): ?>
                            ไม่พบตำแหน่งงานที่ค้นหา
                        <?php else: ?>
                            ไม่มีตำแหน่งงานที่เปิดรับสมัคร
                        <?php endif; ?>
                    </h4>
                    <p class="text-muted mb-4">
                        <?php if ($search_term): ?>
                            ลองใช้คำค้นหาอื่น หรือ
                            <a href="index.php?page=jobs" class="text-decoration-none">ดูงานทั้งหมด</a>
                        <?php else: ?>
                            กรุณาติดตามข่าวสารเพื่อรับข้อมูลตำแหน่งงานใหม่ๆ
                        <?php endif; ?>
                    </p>
                    <a href="index.php" class="btn btn-outline-primary">
                        <i class="bi bi-house me-1"></i>กลับหน้าหลัก
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <!-- Jobs List -->
    <div class="row">
        <?php foreach ($jobs as $index => $job): ?>
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card h-100 border-0 shadow-sm job-card" data-job-id="<?= $job['job_id'] ?>">
                    <div class="card-body">
                        <!-- Job Header -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-2">
                                    <a href="index.php?page=jobs&action=detail&id=<?= $job['job_id'] ?>" 
                                       class="text-decoration-none job-title">
                                        <?= htmlspecialchars($job['job_title']) ?>
                                    </a>
                                </h5>
                                <h6 class="card-subtitle text-muted mb-1">
                                    <i class="bi bi-building me-1"></i>
                                    <?= htmlspecialchars($job['company_name']) ?>
                                </h6>
                                <small class="text-muted">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    <?= htmlspecialchars($job['company_location']) ?>
                                </small>
                            </div>
                            
                            <!-- Status Badge -->
                            <div class="text-end">
                                <?php if ($job['status'] === 'เปิด' && !isDatePassed($job['deadline'])): ?>
                                    <span class="badge bg-success status-badge">เปิดรับสมัคร</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary status-badge">ปิดรับสมัคร</span>
                                <?php endif; ?>
                                
                                <!-- Application Status for logged in users -->
                                <?php if ($is_logged_in && !$is_admin): ?>
                                    <?php if (isset($job['already_applied']) && $job['already_applied']): ?>
                                        <div class="mt-1">
                                            <span class="badge bg-info">สมัครแล้ว</span>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Job Description -->
                        <div class="mb-3">
                            <p class="card-text text-muted mb-2">
                                <?= htmlspecialchars(substr($job['job_description'], 0, 150)) ?>
                                <?php if (strlen($job['job_description']) > 150): ?>...<?php endif; ?>
                            </p>
                        </div>
                        
                        <!-- Job Details -->
                        <div class="job-details mb-3">
                            <div class="row text-sm">
                                <div class="col-6">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        <strong>หมดเขต:</strong><br>
                                        <?= formatDate($job['deadline']) ?>
                                    </small>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        <strong>เวลาเหลือ:</strong><br>
                                        <?php if (isDatePassed($job['deadline'])): ?>
                                            <span class="text-danger">หมดเขตแล้ว</span>
                                        <?php else: ?>
                                            <span class="text-success"><?= getDaysUntil($job['deadline']) ?> วัน</span>
                                        <?php endif; ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Application Count (for admin) -->
                        <?php if ($is_admin): ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small text-muted">
                                    <span>
                                        <i class="bi bi-people me-1"></i>
                                        ผู้สมัคร: <?= number_format($job['total_applications'] ?? 0) ?> คน
                                    </span>
                                    <?php if (($job['pending_applications'] ?? 0) > 0): ?>
                                        <span class="text-warning">
                                            <i class="bi bi-clock me-1"></i>
                                            รอพิจารณา: <?= number_format($job['pending_applications']) ?> คน
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Action Buttons -->
                        <div class="card-actions">
                            <div class="d-flex justify-content-between align-items-center">
                                <!-- View Details -->
                                <a href="index.php?page=jobs&action=detail&id=<?= $job['job_id'] ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>รายละเอียด
                                </a>
                                
                                <div>
                                    <!-- Admin Actions -->
                                    <?php if ($is_admin): ?>
                                        <button class="btn btn-sm btn-outline-info" 
                                                onclick="viewApplications('<?= $job['job_id'] ?>')"
                                                title="ดูรายชื่อผู้สมัคร">
                                            <i class="bi bi-people"></i>
                                            <?= number_format($job['total_applications'] ?? 0) ?>
                                        </button>
                                    <?php else: ?>
                                        <!-- User Actions -->
                                        <?php if ($is_logged_in): ?>
                                            <?php if (isset($job['can_apply']) && $job['can_apply']): ?>
                                                <a href="index.php?page=jobs&action=apply&job_id=<?= $job['job_id'] ?>" 
                                                   class="btn btn-primary">
                                                    <i class="bi bi-person-plus me-1"></i>สมัครเลย
                                                </a>
                                            <?php elseif (isset($job['already_applied']) && $job['already_applied']): ?>
                                                <button class="btn btn-success" disabled>
                                                    <i class="bi bi-check-circle me-1"></i>สมัครแล้ว
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-secondary" disabled>
                                                    <i class="bi bi-x-circle me-1"></i>ปิดรับสมัคร
                                                </button>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <!-- Guest Users -->
                                            <?php if (!isDatePassed($job['deadline'])): ?>
                                                <a href="index.php?page=auth&action=login" 
                                                   class="btn btn-primary"
                                                   title="เข้าสู่ระบบเพื่อสมัครงาน">
                                                    <i class="bi bi-box-arrow-in-right me-1"></i>สมัครงาน
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Card Footer with Quick Info -->
                    <div class="card-footer bg-light border-0">
                        <div class="d-flex justify-content-between align-items-center small text-muted">
                            <span>
                                <i class="bi bi-hash me-1"></i>
                                รหัส: <?= $job['job_id'] ?>
                            </span>
                            <span>
                                <i class="bi bi-calendar-plus me-1"></i>
                                โพสต์: <?= formatDate($job['created_at'] ?? date('Y-m-d')) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Ad banner every 6 jobs (optional) -->
            <?php if (($index + 1) % 6 === 0 && $index < count($jobs) - 1): ?>
                <div class="col-12 mb-4">
                    <div class="card bg-light border-0 text-center py-3">
                        <div class="card-body">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                💡 เคล็ดลับ: อ่านรายละเอียดงานให้ครบก่อนสมัคร เพื่อผลลัพธ์ที่ดีที่สุด
                            </small>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    
    <!-- Load More / Pagination (if needed) -->
    <?php if (count($jobs) >= 20): ?>
        <div class="row">
            <div class="col-12 text-center">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-1"></i>
                    แสดงแล้ว <?= count($jobs) ?> ตำแหน่งงาน 
                    หากต้องการค้นหาเฉพาะ ใช้ช่องค้นหาด้านบน
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Admin Modal for Applications -->
<?php if ($is_admin): ?>
<div class="modal fade" id="applicationsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-people me-2"></i>รายชื่อผู้สมัคร
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="applicationsContent">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">กำลังโหลด...</span>
                        </div>
                        <p class="mt-2">กำลังโหลดข้อมูล...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
.job-card {
    transition: all 0.3s ease;
    border-radius: 12px;
}

.job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.job-title {
    color: var(--primary-color);
    font-weight: 600;
}

.job-title:hover {
    color: var(--bs-primary);
    text-decoration: underline !important;
}

.status-badge {
    font-size: 0.8rem;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
}

.card-footer {
    font-size: 0.85rem;
}

.job-details .col-6 {
    padding: 0.5rem;
    background: rgba(0,0,0,0.02);
    border-radius: 8px;
    margin-bottom: 0.5rem;
}

.card-actions .btn {
    border-radius: 8px;
}

/* Animation for new jobs */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.job-card {
    animation: fadeInUp 0.5s ease;
}

/* Staggered animation */
.job-card:nth-child(1) { animation-delay: 0.1s; }
.job-card:nth-child(2) { animation-delay: 0.2s; }
.job-card:nth-child(3) { animation-delay: 0.3s; }
.job-card:nth-child(4) { animation-delay: 0.4s; }

/* Mobile responsive */
@media (max-width: 768px) {
    .job-details .row {
        text-align: center;
    }
    
    .job-details .col-6 {
        margin-bottom: 0.75rem;
    }
    
    .card-actions .d-flex {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .card-actions .btn {
        width: 100%;
    }
}

/* Loading state */
.job-card.loading {
    opacity: 0.6;
    pointer-events: none;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit sort form when changed (handled by onchange)
    
    // Search functionality
    const searchForm = document.querySelector('form[method="GET"]');
    const searchInput = searchForm?.querySelector('input[name="search"]');
    
    if (searchInput) {
        // Auto-complete or suggestions could be added here
        searchInput.addEventListener('input', function() {
            // Debounced search could be implemented
        });
    }
    
    // Track job views for analytics
    document.querySelectorAll('.job-title').forEach(function(link) {
        link.addEventListener('click', function() {
            const jobId = this.closest('.job-card')?.dataset.jobId;
            if (jobId && window.AppConfig.debug) {
                console.log('Job viewed:', jobId);
            }
        });
    });
    
    <?php if ($is_admin): ?>
    // Admin functionality - view applications
    window.viewApplications = function(jobId) {
        const modal = new bootstrap.Modal(document.getElementById('applicationsModal'));
        const content = document.getElementById('applicationsContent');
        
        // Reset content
        content.innerHTML = `
            <div class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">กำลังโหลด...</span>
                </div>
                <p class="mt-2">กำลังโหลดข้อมูล...</p>
            </div>
        `;
        
        modal.show();
        
        // Fetch applications
        fetch(`index.php?page=jobs&action=applications&job_id=${jobId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let html = `<h6 class="mb-3">${data.job.job_title} - ${data.job.company_name}</h6>`;
                    
                    if (data.applications.length === 0) {
                        html += '<p class="text-muted text-center">ยังไม่มีผู้สมัครงานตำแหน่งนี้</p>';
                    } else {
                        html += '<div class="table-responsive"><table class="table table-sm">';
                        html += '<thead><tr><th>ชื่อ</th><th>อีเมล</th><th>วันที่สมัคร</th><th>สถานะ</th></tr></thead><tbody>';
                        
                        data.applications.forEach(app => {
                            const statusClass = app.status === 'อนุมัติ' ? 'success' : 
                                              app.status === 'ไม่อนุมัติ' ? 'danger' : 'warning';
                            html += `<tr>
                                <td>${app.candidate_name}</td>
                                <td>${app.email}</td>
                                <td>${new Date(app.application_date).toLocaleDateString('th-TH')}</td>
                                <td><span class="badge bg-${statusClass}">${app.status}</span></td>
                            </tr>`;
                        });
                        
                        html += '</tbody></table></div>';
                        html += `<p class="text-muted mt-2">รวม ${data.count} ผู้สมัคร</p>`;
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
    
    // Debug information
    if (window.AppConfig.debug) {
        console.log('💼 Jobs page loaded');
        console.log('Total jobs:', <?= count($jobs) ?>);
        console.log('Current sort:', '<?= $current_sort ?>');
        console.log('Search term:', '<?= $search_term ?>');
    }
});

// Refresh page data every 5 minutes for real-time updates
<?php if (!DEBUG): ?>
setInterval(function() {
    // Could implement auto-refresh for job listings
    // location.reload();
}, 300000); // 5