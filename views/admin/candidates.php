<?php
/**
 * Admin Candidates List Page - หน้ารายการผู้สมัคร (ตามโจทย์)
 * Shows all candidates with sorting by name (default)
 */

$page_icon = 'people';
?>

<!-- Page Controls -->
<div class="row mb-4">
    <div class="col-lg-8">
        <!-- Search Form -->
        <form method="GET" class="d-flex">
            <input type="hidden" name="page" value="admin">
            <input type="hidden" name="action" value="candidates">
            <?php if ($current_sort !== 'name'): ?>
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
                       placeholder="ค้นหาผู้สมัคร (ชื่อ, อีเมล, รหัส)...">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search me-1"></i>ค้นหา
                </button>
                <?php if ($search_term): ?>
                    <a href="index.php?page=admin&action=candidates" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    
    <div class="col-lg-4">
        <!-- Sort Options (ตามโจทย์ - เรียงตามชื่อเป็นหลัก) -->
        <form method="GET" class="d-flex">
            <input type="hidden" name="page" value="admin">
            <input type="hidden" name="action" value="candidates">
            <?php if ($search_term): ?>
                <input type="hidden" name="search" value="<?= htmlspecialchars($search_term) ?>">
            <?php endif; ?>
            
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-sort-alpha-down"></i>
                </span>
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="name" <?= $current_sort === 'name' ? 'selected' : '' ?>>
                        เรียงตามชื่อ (A-Z)
                    </option>
                    <option value="applications" <?= $current_sort === 'applications' ? 'selected' : '' ?>>
                        เรียงตามจำนวนใบสมัคร
                    </option>
                    <option value="date" <?= $current_sort === 'date' ? 'selected' : '' ?>>
                        เรียงตามวันที่สมัครสมาชิก
                    </option>
                </select>
            </div>
        </form>
    </div>
</div>

<!-- Statistics Summary -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-primary text-white border-0">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-people-fill display-6"></i>
                </div>
                <div>
                    <h3 class="mb-1"><?= number_format($statistics['regular_candidates'] ?? 0) ?></h3>
                    <p class="mb-0">ผู้สมัครทั้งหมด</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-success text-white border-0">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-person-check-fill display-6"></i>
                </div>
                <div>
                    <h3 class="mb-1">
                        <?php 
                        $activeCount = 0;
                        foreach ($candidates as $candidate) {
                            if ($candidate['total_applications'] > 0) $activeCount++;
                        }
                        echo number_format($activeCount);
                        ?>
                    </h3>
                    <p class="mb-0">ผู้สมัครที่มีใบสมัคร</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-warning text-white border-0">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-clock-fill display-6"></i>
                </div>
                <div>
                    <h3 class="mb-1">
                        <?php 
                        $pendingCount = 0;
                        foreach ($candidates as $candidate) {
                            $pendingCount += $candidate['pending_applications'] ?? 0;
                        }
                        echo number_format($pendingCount);
                        ?>
                    </h3>
                    <p class="mb-0">ใบสมัครรอพิจารณา</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-info text-white border-0">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-file-earmark-check-fill display-6"></i>
                </div>
                <div>
                    <h3 class="mb-1">
                        <?php 
                        $totalApps = 0;
                        foreach ($candidates as $candidate) {
                            $totalApps += $candidate['total_applications'] ?? 0;
                        }
                        echo number_format($totalApps);
                        ?>
                    </h3>
                    <p class="mb-0">ใบสมัครทั้งหมด</p>
                </div>
            </div>
        </div>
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
                        รายการผู้สมัคร
                    <?php endif; ?>
                    <span class="badge bg-primary ms-2"><?= count($candidates) ?> คน</span>
                </h5>
            </div>
            
            <div class="text-muted small">
                เรียงตาม: 
                <?php 
                $sortLabels = [
                    'name' => 'ชื่อ (A-Z)',
                    'applications' => 'จำนวนใบสมัคร', 
                    'date' => 'วันที่สมัครสมาชิก'
                ];
                echo $sortLabels[$current_sort] ?? 'ชื่อ (A-Z)';
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Candidates Table -->
<?php if (empty($candidates)): ?>
    <!-- No Candidates Found -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-people display-1 text-muted mb-3"></i>
                    <h4 class="text-muted mb-3">
                        <?php if ($search_term): ?>
                            ไม่พบผู้สมัครที่ค้นหา
                        <?php else: ?>
                            ยังไม่มีผู้สมัครในระบบ
                        <?php endif; ?>
                    </h4>
                    <p class="text-muted mb-4">
                        <?php if ($search_term): ?>
                            ลองใช้คำค้นหาอื่น หรือ
                            <a href="index.php?page=admin&action=candidates" class="text-decoration-none">ดูทั้งหมด</a>
                        <?php else: ?>
                            เมื่อมีผู้สมัครสมาชิกใหม่ จะแสดงที่นี่
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <!-- Candidates Table -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-table me-2"></i>รายการผู้สมัคร
                </h6>
                <div>
                    <button class="btn btn-sm btn-outline-primary" onclick="exportCandidates()">
                        <i class="bi bi-download me-1"></i>ส่งออก CSV
                    </button>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">รหัส</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th>อีเมล</th>
                            <th style="width: 120px;" class="text-center">ใบสมัครทั้งหมด</th>
                            <th style="width: 100px;" class="text-center">รอพิจารณา</th>
                            <th style="width: 100px;" class="text-center">อนุมัติ</th>
                            <th style="width: 120px;">วันที่สมัครสมาชิก</th>
                            <th style="width: 120px;" class="text-center">การดำเนินการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($candidates as $index => $candidate): ?>
                            <tr class="candidate-row" data-candidate-id="<?= $candidate['candidate_id'] ?>">
                                <!-- Candidate ID -->
                                <td>
                                    <strong class="text-primary"><?= htmlspecialchars($candidate['candidate_id']) ?></strong>
                                </td>
                                
                                <!-- Full Name -->
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="candidate-avatar me-2">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 35px; height: 35px; font-size: 14px; font-weight: bold;">
                                                <?= strtoupper(substr($candidate['first_name'], 0, 1) . substr($candidate['last_name'], 0, 1)) ?>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">
                                                <a href="index.php?page=admin&action=candidate_detail&id=<?= $candidate['candidate_id'] ?>" 
                                                   class="text-decoration-none">
                                                    <?= htmlspecialchars($candidate['first_name'] . ' ' . $candidate['last_name']) ?>
                                                </a>
                                            </div>
                                            <small class="text-muted">ID: <?= $candidate['candidate_id'] ?></small>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Email -->
                                <td>
                                    <a href="mailto:<?= htmlspecialchars($candidate['email']) ?>" 
                                       class="text-decoration-none">
                                        <?= htmlspecialchars($candidate['email']) ?>
                                    </a>
                                </td>
                                
                                <!-- Total Applications -->
                                <td class="text-center">
                                    <span class="badge bg-<?= ($candidate['total_applications'] ?? 0) > 0 ? 'primary' : 'light text-dark' ?> fs-6">
                                        <?= number_format($candidate['total_applications'] ?? 0) ?>
                                    </span>
                                </td>
                                
                                <!-- Pending Applications -->
                                <td class="text-center">
                                    <?php if (($candidate['pending_applications'] ?? 0) > 0): ?>
                                        <span class="badge bg-warning fs-6">
                                            <?= number_format($candidate['pending_applications']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Approved Applications -->
                                <td class="text-center">
                                    <?php if (($candidate['approved_applications'] ?? 0) > 0): ?>
                                        <span class="badge bg-success fs-6">
                                            <?= number_format($candidate['approved_applications']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Registration Date -->
                                <td>
                                    <small class="text-muted">
                                        <?= formatDate($candidate['created_at'] ?? date('Y-m-d')) ?>
                                    </small>
                                </td>
                                
                                <!-- Actions -->
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <!-- View Detail -->
                                        <a href="index.php?page=admin&action=candidate_detail&id=<?= $candidate['candidate_id'] ?>" 
                                           class="btn btn-outline-primary btn-sm" 
                                           title="ดูรายละเอียด">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        <!-- View Applications -->
                                        <?php if (($candidate['total_applications'] ?? 0) > 0): ?>
                                            <button class="btn btn-outline-info btn-sm" 
                                                    onclick="viewCandidateApplications('<?= $candidate['candidate_id'] ?>')"
                                                    title="ดูใบสมัครงาน">
                                                <i class="bi bi-file-earmark-text"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-outline-secondary btn-sm" disabled title="ยังไม่มีใบสมัคร">
                                                <i class="bi bi-file-earmark"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Table Footer -->
        <div class="card-footer bg-light">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    แสดง <?= count($candidates) ?> คน
                    <?php if ($search_term): ?>
                        จาก "<?= htmlspecialchars($search_term) ?>"
                    <?php endif; ?>
                </small>
                
                <div class="text-muted small">
                    <i class="bi bi-info-circle me-1"></i>
                    คลิกชื่อเพื่อดูรายละเอียดผู้สมัคร
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Applications Modal -->
<div class="modal fade" id="applicationsModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-file-earmark-text me-2"></i>ประวัติการสมัครงาน
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="applicationsContent">
                    <div class="text-center py-4">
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

<style>
.candidate-row:hover {
    background-color: rgba(0, 86, 179, 0.05);
}

.candidate-avatar {
    flex-shrink: 0;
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

.badge.fs-6 {
    font-size: 0.9rem !important;
    padding: 0.4rem 0.8rem;
}

.btn-group-sm .btn {
    padding: 0.375rem 0.5rem;
}

/* Statistics cards animation */
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Loading states */
.loading-row {
    opacity: 0.6;
    pointer-events: none;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .candidate-avatar {
        display: none;
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.375rem;
        font-size: 0.75rem;
    }
    
    .badge.fs-6 {
        font-size: 0.75rem !important;
        padding: 0.25rem 0.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // View candidate applications
    window.viewCandidateApplications = function(candidateId) {
        const modal = new bootstrap.Modal(document.getElementById('applicationsModal'));
        const content = document.getElementById('applicationsContent');
        
        // Reset content
        content.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">กำลังโหลด...</span>
                </div>
                <p class="mt-2">กำลังโหลดข้อมูล...</p>
            </div>
        `;
        
        modal.show();
        
        // Fetch applications
        fetch(`index.php?page=admin&action=ajax_candidate_applications&candidate_id=${candidateId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let html = `
                        <div class="candidate-header mb-4 p-3 bg-light rounded">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6 class="text-primary mb-1">รหัส: ${candidateId}</h6>
                                    <p class="mb-0">ประวัติการสมัครงานทั้งหมด</p>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <div class="mt-2 mt-md-0">
                                        <a href="index.php?page=admin&action=candidate_detail&id=${candidateId}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>ดูรายละเอียดเต็ม
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    if (data.applications.length === 0) {
                        html += `
                            <div class="text-center py-4">
                                <i class="bi bi-inbox display-1 text-muted"></i>
                                <h5 class="text-muted mt-3">ยังไม่มีการสมัครงาน</h5>
                                <p class="text-muted">ผู้สมัครคนนี้ยังไม่ได้สมัครงานตำแหน่งใดเลย</p>
                            </div>
                        `;
                    } else {
                        html += `
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>ตำแหน่งงาน</th>
                                            <th>บริษัท</th>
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
                            const formattedDate = date.toLocaleDateString('th-TH') + '<br>' + 
                                                date.toLocaleTimeString('th-TH', {hour: '2-digit', minute: '2-digit'});
                            
                            html += `
                                <tr>
                                    <td>
                                        <div class="fw-semibold">${app.job_title}</div>
                                        <small class="text-muted">รหัส: ${app.job_id}</small>
                                    </td>
                                    <td>${app.company_name}</td>
                                    <td><small>${formattedDate}</small></td>
                                    <td><span class="badge bg-${statusClass}">${app.status}</span></td>
                                    <td>
                                        <a href="index.php?page=jobs&action=detail&id=${app.job_id}" 
                                           class="btn btn-sm btn-outline-primary" target="_blank">
                                            <i class="bi bi-eye"></i> ดูงาน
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
                                    <div class="col-md-3">
                                        <h5 class="text-primary mb-1">${data.count}</h5>
                                        <small class="text-muted">สมัครทั้งหมด</small>
                                    </div>
                                    <div class="col-md-3">
                                        <h5 class="text-warning mb-1">${data.applications.filter(a => a.status === 'รอพิจารณา').length}</h5>
                                        <small class="text-muted">รอพิจารณา</small>
                                    </div>
                                    <div class="col-md-3">
                                        <h5 class="text-success mb-1">${data.applications.filter(a => a.status === 'อนุมัติ').length}</h5>
                                        <small class="text-muted">อนุมัติ</small>
                                    </div>
                                    <div class="col-md-3">
                                        <h5 class="text-danger mb-1">${data.applications.filter(a => a.status === 'ไม่อนุมัติ').length}</h5>
                                        <small class="text-muted">ไม่อนุมัติ</small>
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
    
    // Export candidates to CSV
    window.exportCandidates = function() {
        showLoading();
        const currentParams = new URLSearchParams(window.location.search);
        const exportUrl = `index.php?page=admin&action=export&type=candidates&format=csv&${currentParams.toString()}`;
        
        // Create hidden iframe for download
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
    
    // Row hover effects
    document.querySelectorAll('.candidate-row').forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.01)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    // Auto refresh every 2 minutes for real-time updates
    <?php if (!DEBUG): ?>
    setInterval(() => {
        if (!document.querySelector('.modal.show')) {
            // Only refresh if no modal is open
            location.reload();
        }
    }, 120000); // 2 minutes
    <?php endif; ?>
    
    // Debug information
    if (window.AppConfig.debug) {
        console.log('👥 Admin candidates page loaded');
        console.log('Total candidates:', <?= count($candidates) ?>);
        console.log('Current sort:', '<?= $current_sort ?>');
        console.log('Search term:', '<?= $search_term ?>');
        console.log('Statistics:', <?= json_encode($statistics ?? []) ?>);
    }
});

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltips = document.querySelectorAll('[title]');
    tooltips.forEach(tooltip => {
        new bootstrap.Tooltip(tooltip);
    });
});
</script>