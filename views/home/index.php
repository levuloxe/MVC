<?php
/**
 * Home Page - Welcome page for non-logged in users
 * Shows featured jobs and statistics
 */
?>

<!-- Hero Section -->
<div class="hero-section bg-primary text-white py-5 mb-5 rounded">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="bi bi-briefcase-fill me-3"></i>
                    ยินดีต้อนรับสู่ระบบสมัครงาน Job Fair
                </h1>
                <p class="lead mb-4">
                    ค้นหาตำแหน่งงานที่ใช่สำหรับคุณจากบริษัทชั้นนำ 
                    ระบบที่ทันสมัยและใช้งานง่าย เพื่อโอกาสในการทำงานที่ดีที่สุด
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="index.php?page=jobs" class="btn btn-light btn-lg">
                        <i class="bi bi-search me-2"></i>ดูตำแหน่งงาน
                    </a>
                    <a href="index.php?page=auth&action=login" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>เข้าสู่ระบบ
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <i class="bi bi-people-fill display-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Section -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="text-center mb-4">
            <i class="bi bi-graph-up me-2"></i>สถิติของเรา
        </h2>
    </div>
</div>

<div class="row mb-5">
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card text-center border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="stats-icon bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                     style="width: 60px; height: 60px;">
                    <i class="bi bi-briefcase-fill fs-3"></i>
                </div>
                <h3 class="fw-bold text-primary mb-2"><?= number_format($stats['total_jobs'] ?? 0) ?></h3>
                <p class="text-muted mb-1">ตำแหน่งงานทั้งหมด</p>
                <small class="text-success">
                    <i class="bi bi-check-circle me-1"></i>
                    <?= number_format($stats['open_jobs'] ?? 0) ?> ตำแหน่งเปิดรับสมัคร
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card text-center border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="stats-icon bg-success text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                     style="width: 60px; height: 60px;">
                    <i class="bi bi-building fs-3"></i>
                </div>
                <h3 class="fw-bold text-success mb-2"><?= number_format($stats['companies'] ?? 0) ?></h3>
                <p class="text-muted mb-1">บริษัทที่ร่วมงาน</p>
                <small class="text-muted">
                    <i class="bi bi-geo-alt me-1"></i>
                    หลากหลายสถานที่
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card text-center border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="stats-icon bg-info text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                     style="width: 60px; height: 60px;">
                    <i class="bi bi-people fs-3"></i>
                </div>
                <h3 class="fw-bold text-info mb-2"><?= number_format($stats['candidates'] ?? 0) ?></h3>
                <p class="text-muted mb-1">ผู้สมัครงาน</p>
                <small class="text-muted">
                    <i class="bi bi-person-check me-1"></i>
                    สมาชิกที่ลงทะเบียน
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card text-center border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="stats-icon bg-warning text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                     style="width: 60px; height: 60px;">
                    <i class="bi bi-file-earmark-check fs-3"></i>
                </div>
                <h3 class="fw-bold text-warning mb-2"><?= number_format($stats['total_applications'] ?? 0) ?></h3>
                <p class="text-muted mb-1">ใบสมัครงาน</p>
                <small class="text-muted">
                    <i class="bi bi-clock me-1"></i>
                    ที่ได้รับทั้งหมด
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Featured Jobs Section -->
<?php if (!empty($featured_jobs)): ?>
<div class="row mb-5">
    <div class="col-12">
        <h2 class="text-center mb-4">
            <i class="bi bi-star-fill me-2"></i>ตำแหน่งงานที่น่าสนใจ
        </h2>
        <p class="text-center text-muted mb-4">ตำแหน่งงานล่าสุดจากบริษัทชั้นนำที่เปิดรับสมัคร</p>
    </div>
</div>

<div class="row">
    <?php foreach ($featured_jobs as $job): ?>
        <div class="col-lg-6 col-md-12 mb-4">
            <div class="card h-100 border-0 shadow-sm job-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-2">
                                <a href="index.php?page=jobs&action=detail&id=<?= $job['job_id'] ?>" 
                                   class="text-decoration-none">
                                    <?= htmlspecialchars($job['job_title']) ?>
                                </a>
                            </h5>
                            <h6 class="card-subtitle text-muted mb-2">
                                <i class="bi bi-building me-1"></i>
                                <?= htmlspecialchars($job['company_name']) ?>
                            </h6>
                        </div>
                        <span class="badge bg-success status-badge">เปิดรับสมัคร</span>
                    </div>
                    
                    <div class="mb-3">
                        <p class="card-text text-muted">
                            <i class="bi bi-geo-alt me-1"></i>
                            <?= htmlspecialchars($job['company_location']) ?>
                        </p>
                        
                        <p class="card-text">
                            <?= htmlspecialchars(substr($job['job_description'], 0, 120)) ?>
                            <?php if (strlen($job['job_description']) > 120): ?>...<?php endif; ?>
                        </p>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-calendar me-1"></i>
                            หมดเขต: <?= formatDate($job['deadline']) ?>
                            <?php if (isDatePassed($job['deadline'])): ?>
                                <span class="text-danger">(หมดเขตแล้ว)</span>
                            <?php else: ?>
                                <span class="text-success">(เหลือ <?= getDaysUntil($job['deadline']) ?> วัน)</span>
                            <?php endif; ?>
                        </small>
                        
                        <?php if (isset($job['application_count']) && $job['application_count'] > 0): ?>
                            <small class="text-info">
                                <i class="bi bi-people me-1"></i>
                                <?= number_format($job['application_count']) ?> ผู้สมัคร
                            </small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-3">
                        <a href="index.php?page=jobs&action=detail&id=<?= $job['job_id'] ?>" 
                           class="btn btn-outline-primary">
                            <i class="bi bi-eye me-1"></i>ดูรายละเอียด
                        </a>
                        
                        <?php if (!isDatePassed($job['deadline'])): ?>
                            <a href="index.php?page=auth&action=login" 
                               class="btn btn-primary ms-2">
                                <i class="bi bi-person-plus me-1"></i>สมัครเลย
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="text-center mb-5">
    <a href="index.php?page=jobs" class="btn btn-primary btn-lg">
        <i class="bi bi-search me-2"></i>ดูตำแหน่งงานทั้งหมด
    </a>
</div>
<?php endif; ?>

<!-- Features Section -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="text-center mb-5">
            <i class="bi bi-gear-fill me-2"></i>ทำไมต้องเลือกเรา
        </h2>
    </div>
</div>

<div class="row mb-5">
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="text-center">
            <div class="feature-icon bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                 style="width: 80px; height: 80px;">
                <i class="bi bi-lightning-charge fs-2"></i>
            </div>
            <h4 class="mb-3">สมัครงานง่าย</h4>
            <p class="text-muted">
                ระบบที่ใช้งานง่าย สมัครงานได้ในไม่กี่คลิก 
                ไม่ซับซ้อน ประหยัดเวลา
            </p>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="text-center">
            <div class="feature-icon bg-success text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                 style="width: 80px; height: 80px;">
                <i class="bi bi-shield-check fs-2"></i>
            </div>
            <h4 class="mb-3">ข้อมูลปลอดภัย</h4>
            <p class="text-muted">
                ระบบความปลอดภัยระดับสูง ข้อมูลส่วนตัวได้รับการคุ้มครอง
                ตามมาตรฐานสากล
            </p>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="text-center">
            <div class="feature-icon bg-info text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                 style="width: 80px; height: 80px;">
                <i class="bi bi-graph-up fs-2"></i>
            </div>
            <h4 class="mb-3">ติดตามสถานะ</h4>
            <p class="text-muted">
                ติดตามสถานะการสมัครงานได้แบบ Real-time 
                รู้ผลการพิจารณาทันที
            </p>
        </div>
    </div>
</div>

<!-- Call to Action -->
<div class="card bg-light border-0 mb-5">
    <div class="card-body text-center py-5">
        <h3 class="mb-3">พร้อมที่จะเริ่มต้นหรือยัง?</h3>
        <p class="text-muted mb-4">
            เข้าร่วมกับผู้ใช้หลายพันคนที่ได้งานใหม่ผ่านระบบของเรา
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="index.php?page=auth&action=login" class="btn btn-primary btn-lg">
                <i class="bi bi-box-arrow-in-right me-2"></i>เข้าสู่ระบบ
            </a>
            <a href="index.php?page=jobs" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-search me-2"></i>ดูงานก่อน
            </a>
        </div>
    </div>
</div>

<style>
.hero-section {
    background: linear-gradient(135deg, var(--primary-color), #007bff);
    border-radius: 15px;
}

.job-card:hover {
    transform: translateY(-5px);
    transition: all 0.3s ease;
}

.job-card {
    transition: all 0.3s ease;
}

.stats-icon, .feature-icon {
    transition: all 0.3s ease;
}

.stats-icon:hover, .feature-icon:hover {
    transform: scale(1.1);
}

.card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

@media (max-width: 768px) {
    .display-4 {
        font-size: 2rem;
    }
    
    .lead {
        font-size: 1rem;
    }
    
    .btn-lg {
        font-size: 1rem;
        padding: 0.75rem 1.5rem;
    }
}
</style>

<script>
// Animate statistics on scroll
document.addEventListener('DOMContentLoaded', function() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = entry.target;
                const finalNumber = parseInt(target.textContent.replace(/,/g, ''));
                animateNumber(target, 0, finalNumber, 2000);
                observer.unobserve(target);
            }
        });
    });

    document.querySelectorAll('.stats-card h3, .card h3').forEach(el => {
        if (el.textContent.match(/^\d+/)) {
            observer.observe(el);
        }
    });
});

function animateNumber(element, start, end, duration) {
    const range = end - start;
    const increment = range / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= end) {
            current = end;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current).toLocaleString();
    }, 16);
}

// Track page views (if analytics enabled)
if (window.AppConfig.debug) {
    console.log('📊 Home page loaded');
    console.log('Statistics:', <?= json_encode($stats ?? []) ?>);
}
</script>