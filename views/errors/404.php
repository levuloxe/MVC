<?php
/**
 * 404 Error Page - หน้า Page Not Found
 * Displayed when requested page/resource is not found
 */

http_response_code(404);
$page_title = 'ไม่พบหน้าที่ค้นหา - 404';
$page_icon = 'exclamation-triangle';
?>

<div class="container-fluid">
    <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="col-lg-6 col-md-8 text-center">
            <!-- 404 Illustration -->
            <div class="error-illustration mb-4">
                <div class="error-number">
                    <span class="text-primary display-1 fw-bold">4</span>
                    <div class="error-icon mx-3">
                        <i class="bi bi-search text-muted" style="font-size: 8rem;"></i>
                    </div>
                    <span class="text-primary display-1 fw-bold">4</span>
                </div>
            </div>
            
            <!-- Error Message -->
            <div class="error-content">
                <h1 class="h2 text-dark mb-3">ไม่พบหน้าที่คุณค้นหา</h1>
                <p class="text-muted mb-4 fs-5">
                    ขออภัย หน้าที่คุณกำลังค้นหาอาจถูกย้าย ลบ หรือไม่เคยมีอยู่จริง
                </p>
                
                <!-- Error Details -->
                <div class="error-details bg-light p-4 rounded mb-4">
                    <div class="row text-start">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-2">
                                <i class="bi bi-info-circle me-1"></i>รายละเอียดข้อผิดพลาด
                            </h6>
                            <p class="mb-1"><strong>รหัสข้อผิดพลาด:</strong> 404</p>
                            <p class="mb-1"><strong>URL ที่ร้องขอ:</strong> 
                                <code class="text-danger"><?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?></code>
                            </p>
                            <p class="mb-0"><strong>วิธี:</strong> <?= htmlspecialchars($_SERVER['REQUEST_METHOD'] ?? 'GET') ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-success mb-2">
                                <i class="bi bi-lightbulb me-1"></i>สาเหตุที่เป็นไปได้
                            </h6>
                            <ul class="list-unstyled small">
                                <li><i class="bi bi-check text-success me-1"></i> พิมพ์ URL ผิด</li>
                                <li><i class="bi bi-check text-success me-1"></i> หน้าถูกย้ายหรือลบ</li>
                                <li><i class="bi bi-check text-success me-1"></i> ลิงก์เก่าที่หมดอายุ</li>
                                <li><i class="bi bi-check text-success me-1"></i> ไม่มีสิทธิ์เข้าถึง</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="quick-actions">
                    <h6 class="text-dark mb-3">คุณสามารถทำได้:</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="action-card h-100 p-3 border rounded hover-shadow">
                                <i class="bi bi-house-door text-primary display-6 mb-2"></i>
                                <h6>กลับหน้าแรก</h6>
                                <p class="text-muted small">กลับสู่หน้าหลักของเว็บไซต์</p>
                                <a href="index.php" class="btn btn-primary btn-sm">
                                    <i class="bi bi-house-door me-1"></i>หน้าแรก
                                </a>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="action-card h-100 p-3 border rounded hover-shadow">
                                <i class="bi bi-search text-success display-6 mb-2"></i>
                                <h6>ค้นหางาน</h6>
                                <p class="text-muted small">เริ่มค้นหาตำแหน่งงานที่เหมาะสม</p>
                                <a href="index.php?page=jobs" class="btn btn-success btn-sm">
                                    <i class="bi bi-search me-1"></i>หางาน
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Additional Options -->
                    <div class="additional-options mt-4">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-secondary" onclick="history.back()">
                                <i class="bi bi-arrow-left me-1"></i>ย้อนกลับ
                            </button>
                            
                            <button type="button" class="btn btn-outline-secondary" onclick="location.reload()">
                                <i class="bi bi-arrow-clockwise me-1"></i>โหลดใหม่
                            </button>
                            
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="index.php?page=candidates&action=applications" class="btn btn-outline-info">
                                    <i class="bi bi-clock-history me-1"></i>ประวัติการสมัคร
                                </a>
                            <?php else: ?>
                                <a href="index.php?page=auth&action=login" class="btn btn-outline-info">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>เข้าสู่ระบบ
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Popular Pages -->
                <div class="popular-pages mt-5">
                    <h6 class="text-dark mb-3">หน้ายอดนิยม</h6>
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <a href="index.php?page=jobs" class="text-decoration-none">
                                <i class="bi bi-briefcase text-primary me-1"></i>ตำแหน่งงานทั้งหมด
                            </a>
                        </div>
                        <div class="col-md-4 mb-2">
                            <a href="index.php?page=jobs&action=search&type=latest" class="text-decoration-none">
                                <i class="bi bi-clock text-success me-1"></i>งานล่าสุด
                            </a>
                        </div>
                        <div class="col-md-4 mb-2">
                            <a href="index.php?page=jobs&action=search&type=featured" class="text-decoration-none">
                                <i class="bi bi-star text-warning me-1"></i>งานแนะนำ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Help Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 bg-light">
                <div class="card-body text-center py-4">
                    <h6 class="text-dark mb-3">
                        <i class="bi bi-question-circle me-2"></i>ยังคงมีปัญหา?
                    </h6>
                    <p class="text-muted mb-3">
                        หากคุณเชื่อว่านี่คือข้อผิดพลาดของระบบ กรุณาติดต่อเราเพื่อแจ้งปัญหา
                    </p>
                    <div class="contact-options">
                        <a href="mailto:support@example.com" class="btn btn-outline-primary me-2">
                            <i class="bi bi-envelope me-1"></i>ส่งอีเมล
                        </a>
                        <button class="btn btn-outline-secondary" onclick="reportError()">
                            <i class="bi bi-bug me-1"></i>รายงานข้อผิดพลาด
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.error-illustration {
    animation: fadeInUp 0.8s ease-out;
}

.error-number {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 2rem;
}

.error-icon {
    animation: bounce 2s infinite;
    opacity: 0.7;
}

.action-card {
    transition: all 0.3s ease;
    text-align: center;
    background: white;
}

.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.action-card i {
    display: block;
}

.error-details {
    border-left: 4px solid var(--bs-primary);
}

.error-details code {
    word-break: break-all;
    background: rgba(220, 53, 69, 0.1);
    padding: 2px 6px;
    border-radius: 4px;
}

.popular-pages a {
    display: block;
    padding: 0.5rem;
    border-radius: 5px;
    transition: background-color 0.2s;
}

.popular-pages a:hover {
    background-color: rgba(0,0,0,0.05);
}

.additional-options .btn {
    border-radius: 20px;
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-10px);
    }
    60% {
        transform: translateY(-5px);
    }
}

/* Mobile responsive */
@media (max-width: 768px) {
    .error-number {
        flex-direction: column;
    }
    
    .error-number .error-icon {
        margin: 1rem 0 !important;
        font-size: 4rem !important;
    }
    
    .error-number span {
        font-size: 4rem !important;
    }
    
    .error-details .row {
        text-align: center !important;
    }
    
    .btn-group {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-group .btn {
        border-radius: 5px !important;
        margin-bottom: 0.5rem;
    }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .action-card {
        background: var(--bs-dark) !important;
        border-color: var(--bs-secondary) !important;
    }
    
    .error-details {
        background: var(--bs-dark) !important;
        border-left-color: var(--bs-info) !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Track 404 error for analytics (if available)
    if (typeof gtag !== 'undefined') {
        gtag('event', 'page_view', {
            page_title: '404 Error',
            page_location: window.location.href,
            custom_parameter: 'error_404'
        });
    }
    
    // Report error function
    window.reportError = function() {
        const errorInfo = {
            url: window.location.href,
            referrer: document.referrer || 'Direct',
            userAgent: navigator.userAgent,
            timestamp: new Date().toISOString(),
            requestedUrl: '<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?>',
            method: '<?= htmlspecialchars($_SERVER['REQUEST_METHOD'] ?? 'GET') ?>'
        };
        
        // Could send to error reporting service
        if (confirm('ต้องการส่งรายงานข้อผิดพลาดนี้หรือไม่?')) {
            // In real implementation, send to error reporting service
            fetch('/api/error-report', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(errorInfo)
            }).then(() => {
                showAlert('ส่งรายงานข้อผิดพลาดเรียบร้อยแล้ว ขอบคุณสำหรับการแจ้ง', 'success');
            }).catch(() => {
                // Fallback: mailto
                const subject = encodeURIComponent('รายงานข้อผิดพลาด 404 - ' + window.location.href);
                const body = encodeURIComponent(`รายละเอียดข้อผิดพลาด:\n\nURL: ${errorInfo.requestedUrl}\nReferrer: ${errorInfo.referrer}\nTime: ${errorInfo.timestamp}\n\nกรุณาแก้ไขปัญหานี้ ขอบคุณครับ`);
                window.open(`mailto:support@example.com?subject=${subject}&body=${body}`);
            });
        }
    };
    
    // Auto redirect after long time (optional)
    let redirectTimer;
    const startRedirectTimer = () => {
        redirectTimer = setTimeout(() => {
            if (confirm('คุณอยู่ในหน้านี้นานแล้ว ต้องการกลับไปหน้าแรกไหม?')) {
                window.location.href = 'index.php';
            }
        }, 30000); // 30 seconds
    };
    
    // Cancel timer on user interaction
    const cancelRedirectTimer = () => {
        if (redirectTimer) {
            clearTimeout(redirectTimer);
            redirectTimer = null;
        }
    };
    
    // Start timer
    startRedirectTimer();
    
    // Cancel timer on any user interaction
    document.addEventListener('click', cancelRedirectTimer);
    document.addEventListener('scroll', cancelRedirectTimer);
    document.addEventListener('keydown', cancelRedirectTimer);
    
    // Enhanced back button
    const backButton = document.querySelector('button[onclick="history.back()"]');
    if (backButton && (!document.referrer || document.referrer === window.location.href)) {
        // No valid back history, redirect to home instead
        backButton.onclick = () => window.location.href = 'index.php';
        backButton.innerHTML = '<i class="bi bi-house-door me-1"></i>หน้าแรก';
    }
    
    // Animate action cards on hover
    document.querySelectorAll('.action-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Search functionality (if needed)
    const addQuickSearch = () => {
        const searchContainer = document.createElement('div');
        searchContainer.className = 'mt-4';
        searchContainer.innerHTML = `
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form action="index.php" method="GET">
                        <input type="hidden" name="page" value="jobs">
                        <input type="hidden" name="action" value="search">
                        <div class="input-group">
                            <input type="text" class="form-control" name="q" placeholder="ค้นหาตำแหน่งงาน...">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search"></i> ค้นหา
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        `;
        
        const quickActions = document.querySelector('.quick-actions');
        if (quickActions) {
            quickActions.after(searchContainer);
        }
    };
    
    // Add search box
    addQuickSearch();
    
    // Debug information
    if (window.AppConfig && window.AppConfig.debug) {
        console.log('❌ 404 Error page loaded');
        console.log('Requested URL:', '<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?>');
        console.log('Referrer:', document.referrer || 'None');
        console.log('User Agent:', navigator.userAgent);
    }
});

// Prevent memory leaks
window.addEventListener('beforeunload', function() {
    // Clear any timers
    clearTimeout();
});
</script>