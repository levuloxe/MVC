<?php
/**
 * 403 Forbidden Error Page - หน้าไม่มีสิทธิ์เข้าถึง
 * Displayed when user doesn't have permission to access resource
 */

http_response_code(403);
$page_title = 'ไม่มีสิทธิ์เข้าถึง - 403';
$page_icon = 'shield-x';
?>

<div class="container-fluid">
    <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="col-lg-6 col-md-8 text-center">
            <!-- 403 Illustration -->
            <div class="error-illustration mb-4">
                <div class="forbidden-icon">
                    <div class="shield-container">
                        <i class="bi bi-shield-fill-x text-danger" style="font-size: 8rem;"></i>
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill text-warning"></i>
                        </div>
                    </div>
                </div>
                <div class="error-code mt-3">
                    <span class="text-danger display-1 fw-bold">403</span>
                </div>
            </div>
            
            <!-- Error Message -->
            <div class="error-content">
                <h1 class="h2 text-dark mb-3">ไม่มีสิทธิ์เข้าถึง</h1>
                <p class="text-muted mb-4 fs-5">
                    ขออภัย คุณไม่มีสิทธิ์เข้าถึงหน้าหรือทำงานนี้ กรุณาตรวจสอบสิทธิ์การใช้งาน
                </p>
                
                <!-- Access Details -->
                <div class="access-details bg-light p-4 rounded mb-4">
                    <div class="row text-start">
                        <div class="col-md-6">
                            <h6 class="text-danger mb-2">
                                <i class="bi bi-info-circle me-1"></i>รายละเอียดการเข้าถึง
                            </h6>
                            <p class="mb-1"><strong>รหัสข้อผิดพลาด:</strong> 403 Forbidden</p>
                            <p class="mb-1"><strong>สถานะผู้ใช้:</strong> 
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <span class="badge bg-success">เข้าสู่ระบบแล้ว</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">ยังไม่เข้าสู่ระบบ</span>
                                <?php endif; ?>
                            </p>
                            <p class="mb-0"><strong>ระดับสิทธิ์:</strong> 
                                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                                    <span class="badge bg-primary">ผู้ดูแลระบบ</span>
                                <?php elseif (isset($_SESSION['user_id'])): ?>
                                    <span class="badge bg-info">ผู้ใช้ทั่วไป</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">ผู้เยี่ยมชม</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-warning mb-2">
                                <i class="bi bi-lightbulb me-1"></i>สาเหตุที่เป็นไปได้
                            </h6>
                            <ul class="list-unstyled small">
                                <?php if (!isset($_SESSION['user_id'])): ?>
                                    <li><i class="bi bi-x text-danger me-1"></i> ยังไม่ได้เข้าสู่ระบบ</li>
                                    <li><i class="bi bi-x text-danger me-1"></i> จำเป็นต้องสมัครสมาชิก</li>
                                <?php else: ?>
                                    <li><i class="bi bi-x text-danger me-1"></i> ไม่มีสิทธิ์เข้าถึงหน้านี้</li>
                                    <li><i class="bi bi-x text-danger me-1"></i> ต้องการสิทธิ์ผู้ดูแลระบบ</li>
                                <?php endif; ?>
                                <li><i class="bi bi-x text-danger me-1"></i> บัญชีถูกระงับ</li>
                                <li><i class="bi bi-x text-danger me-1"></i> เซสชันหมดอายุ</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Action Based on User Status -->
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <!-- Not Logged In -->
                    <div class="auth-required mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-person-check me-2"></i>จำเป็นต้องเข้าสู่ระบบ
                        </h5>
                        <p class="text-muted mb-4">
                            คุณต้องเข้าสู่ระบบก่อนเพื่อเข้าถึงหน้านี้
                        </p>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="auth-card h-100 p-4 border rounded hover-shadow">
                                    <i class="bi bi-box-arrow-in-right text-primary display-6 mb-3"></i>
                                    <h6>เข้าสู่ระบบ</h6>
                                    <p class="text-muted small">หากคุณมีบัญชีผู้ใช้แล้ว</p>
                                    <a href="index.php?page=auth&action=login&redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" 
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>เข้าสู่ระบบ
                                    </a>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="auth-card h-100 p-4 border rounded hover-shadow">
                                    <i class="bi bi-person-plus text-success display-6 mb-3"></i>
                                    <h6>สมัครสมาชิก</h6>
                                    <p class="text-muted small">หากคุณยังไม่มีบัญชีผู้ใช้</p>
                                    <a href="index.php?page=auth&action=register" class="btn btn-success btn-sm">
                                        <i class="bi bi-person-plus me-1"></i>สมัครสมาชิก
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                <?php else: ?>
                    <!-- Logged In But No Permission -->
                    <div class="permission-denied mb-4">
                        <h5 class="text-warning mb-3">
                            <i class="bi bi-shield-exclamation me-2"></i>สิทธิ์ไม่เพียงพอ
                        </h5>
                        <p class="text-muted mb-4">
                            คุณเข้าสู่ระบบแล้ว แต่ไม่มีสิทธิ์เข้าถึงหน้านี้
                        </p>
                        
                        <div class="current-user-info bg-info bg-opacity-10 p-3 rounded mb-4">
                            <h6 class="text-info mb-2">ข้อมูลผู้ใช้ปัจจุบัน</h6>
                            <p class="mb-1"><strong>ชื่อผู้ใช้:</strong> <?= htmlspecialchars($_SESSION['user_name'] ?? 'ไม่ระบุ') ?></p>
                            <p class="mb-1"><strong>อีเมล:</strong> <?= htmlspecialchars($_SESSION['user_email'] ?? 'ไม่ระบุ') ?></p>
                            <p class="mb-0"><strong>ประเภท:</strong> 
                                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                                    ผู้ดูแลระบบ
                                <?php else: ?>
                                    ผู้ใช้ทั่วไป
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Alternative Actions -->
                <div class="alternative-actions">
                    <h6 class="text-dark mb-3">สิ่งที่คุณสามารถทำได้:</h6>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="action-card h-100 p-3 border rounded hover-shadow">
                                <i class="bi bi-house-door text-primary display-6 mb-2"></i>
                                <h6>กลับหน้าแรก</h6>
                                <p class="text-muted small">กลับสู่หน้าหลักของเว็บไซต์</p>
                                <a href="index.php" class="btn btn-primary btn-sm">
                                    <i class="bi bi-house-door me-1"></i>หน้าแรก
                                </a>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="action-card h-100 p-3 border rounded hover-shadow">
                                <i class="bi bi-search text-success display-6 mb-2"></i>
                                <h6>ค้นหางาน</h6>
                                <p class="text-muted small">ดูตำแหน่งงานที่เปิดรับสมัคร</p>
                                <a href="index.php?page=jobs" class="btn btn-success btn-sm">
                                    <i class="bi bi-search me-1"></i>หางาน
                                </a>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="action-card h-100 p-3 border rounded hover-shadow">
                                <i class="bi bi-question-circle text-info display-6 mb-2"></i>
                                <h6>ติดต่อเรา</h6>
                                <p class="text-muted small">สอบถามเกี่ยวกับสิทธิ์การใช้งาน</p>
                                <button onclick="contactSupport()" class="btn btn-info btn-sm">
                                    <i class="bi bi-envelope me-1"></i>ติดต่อ
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Navigation Options -->
                <div class="navigation-options mt-4">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary" onclick="history.back()">
                            <i class="bi bi-arrow-left me-1"></i>ย้อนกลับ
                        </button>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="index.php?page=candidates&action=applications" class="btn btn-outline-info">
                                <i class="bi bi-clock-history me-1"></i>ประวัติของฉัน
                            </a>
                            
                            <a href="index.php?page=auth&action=logout" class="btn btn-outline-danger">
                                <i class="bi bi-box-arrow-right me-1"></i>ออกจากระบบ
                            </a>
                        <?php endif; ?>
                        
                        <button type="button" class="btn btn-outline-secondary" onclick="location.reload()">
                            <i class="bi bi-arrow-clockwise me-1"></i>โหลดใหม่
                        </button>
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
                        <i class="bi bi-headset me-2"></i>ต้องการความช่วยเหลือ?
                    </h6>
                    <p class="text-muted mb-3">
                        หากคุณคิดว่าควรมีสิทธิ์เข้าถึงหน้านี้ กรุณาติดต่อผู้ดูแลระบบ
                    </p>
                    <div class="contact-options">
                        <a href="mailto:admin@example.com?subject=Access Denied - 403 Error" class="btn btn-outline-primary me-2">
                            <i class="bi bi-envelope me-1"></i>ส่งอีเมลแจ้ง
                        </a>
                        <button class="btn btn-outline-secondary" onclick="requestAccess()">
                            <i class="bi bi-key me-1"></i>ขอสิทธิ์เข้าถึง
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

.shield-container {
    position: relative;
    display: inline-block;
}

.lock-overlay {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: white;
    border-radius: 50%;
    padding: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    animation: shake 0.5s ease-in-out 2s;
}

.auth-card,
.action-card {
    transition: all 0.3s ease;
    text-align: center;
    background: white;
    cursor: pointer;
}

.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.access-details {
    border-left: 4px solid var(--bs-danger);
}

.current-user-info {
    border-left: 4px solid var(--bs-info);
}

.auth-required .auth-card:hover {
    border-color: var(--bs-primary);
}

.permission-denied {
    animation: pulse 2s infinite;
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

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.8; }
    100% { opacity: 1; }
}

/* Mobile responsive */
@media (max-width: 768px) {
    .shield-container i {
        font-size: 4rem !important;
    }
    
    .lock-overlay {
        bottom: 5px;
        right: 5px;
    }
    
    .error-code span {
        font-size: 3rem !important;
    }
    
    .btn-group {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-group .btn {
        border-radius: 5px !important;
        margin-bottom: 0.5rem;
    }
    
    .access-details .row,
    .current-user-info {
        text-align: center !important;
    }
}

/* Status-based styling */
.badge.bg-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
}

.badge.bg-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
}

.badge.bg-danger {
    background: linear-gradient(135deg, #dc3545, #e83e8c) !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Track 403 error for security monitoring
    if (typeof gtag !== 'undefined') {
        gtag('event', 'security_event', {
            event_category: 'access_denied',
            event_label: '403_forbidden',
            page_location: window.location.href,
            custom_parameter: 'access_denied_403'
        });
    }
    
    // Contact support function
    window.contactSupport = function() {
        const userInfo = {
            url: window.location.href,
            referrer: document.referrer || 'Direct',
            timestamp: new Date().toISOString(),
            userAgent: navigator.userAgent,
            <?php if (isset($_SESSION['user_id'])): ?>
            userId: '<?= $_SESSION['user_id'] ?>',
            userEmail: '<?= $_SESSION['user_email'] ?? '' ?>',
            userType: '<?= isset($_SESSION['is_admin']) && $_SESSION['is_admin'] ? 'admin' : 'user' ?>',
            <?php endif; ?>
            requestedResource: '<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?>'
        };
        
        const subject = encodeURIComponent('ขอความช่วยเหลือ - ไม่สามารถเข้าถึงหน้าได้ (403)');
        const body = encodeURIComponent(`รายละเอียดปัญหา:

URL ที่ไม่สามารถเข้าถึงได้: ${userInfo.url}
เวลาที่เกิดปัญหา: ${userInfo.timestamp}
${userInfo.userId ? `รหัสผู้ใช้: ${userInfo.userId}` : 'สถานะ: ยังไม่ได้เข้าสู่ระบบ'}

กรุณาตรวจสอบและแก้ไขปัญหาให้ด้วย ขอบคุณครับ`);
        
        window.open(`mailto:admin@example.com?subject=${subject}&body=${body}`);
    };
    
    // Request access function
    window.requestAccess = function() {
        <?php if (isset($_SESSION['user_id'])): ?>
        if (confirm('ต้องการส่งคำขอสิทธิ์เข้าถึงไปยังผู้ดูแลระบบหรือไม่?')) {
            // In real implementation, send request to admin
            showAlert('ส่งคำขอสิทธิ์เรียบร้อยแล้ว ผู้ดูแลระบบจะพิจารณาภายใน 24 ชั่วโมง', 'info', 5000);
            
            // Could implement actual request system
            fetch('/api/access-request', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    userId: '<?= $_SESSION['user_id'] ?>',
                    requestedUrl: window.location.href,
                    timestamp: new Date().toISOString()
                })
            }).catch(() => {
                // Fallback to email
                contactSupport();
            });
        }
        <?php else: ?>
        showAlert('กรุณาเข้าสู่ระบบก่อนเพื่อขอสิทธิ์เข้าถึง', 'warning');
        setTimeout(() => {
            window.location.href = 'index.php?page=auth&action=login&redirect=' + encodeURIComponent(window.location.pathname);
        }, 2000);
        <?php endif; ?>
    };
    
    // Auto-redirect for logged out users
    <?php if (!isset($_SESSION['user_id'])): ?>
    let redirectTimer = setTimeout(() => {
        if (confirm('คุณยังไม่ได้เข้าสู่ระบบ ต้องการไปหน้าเข้าสู่ระบบหรือไม่?')) {
            window.location.href = 'index.php?page=auth&action=login&redirect=' + encodeURIComponent(window.location.pathname);
        }
    }, 15000); // 15 seconds
    
    // Cancel timer on user interaction
    document.addEventListener('click', () => {
        clearTimeout(redirectTimer);
    });
    <?php endif; ?>
    
    // Enhanced back button functionality
    const backButton = document.querySelector('button[onclick="history.back()"]');
    if (backButton) {
        // Check if there's a valid back history
        if (!document.referrer || document.referrer === window.location.href) {
            backButton.onclick = () => window.location.href = 'index.php';
            backButton.innerHTML = '<i class="bi bi-house-door me-1"></i>หน้าแรก';
        }
    }
    
    // Animate action cards
    document.querySelectorAll('.action-card, .auth-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Session timeout warning (if logged in)
    <?php if (isset($_SESSION['user_id'])): ?>
    const sessionTimeout = 30 * 60 * 1000; // 30 minutes
    let warningShown = false;
    
    setTimeout(() => {
        if (!warningShown) {
            warningShown = true;
            if (confirm('เซสชันของคุณกำลังจะหมดอายุ ต้องการต่ออายุหรือไม่?')) {
                // Refresh session
                fetch('/api/refresh-session', { method: 'POST' })
                    .then(() => location.reload())
                    .catch(() => location.reload());
            }
        }
    }, sessionTimeout - 300000); // Warn 5 minutes before timeout
    <?php endif; ?>
    
    // Debug information
    if (window.AppConfig && window.AppConfig.debug) {
        console.log('🚫 403 Forbidden page loaded');
        console.log('Requested URL:', '<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?>');
        console.log('User logged in:', <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>);
        console.log('User is admin:', <?= isset($_SESSION['is_admin']) && $_SESSION['is_admin'] ? 'true' : 'false' ?>);
    }
});
</script><?php
/**
 * 403 Forbidden Error Page - หน้าไม่มีสิทธิ์เข้าถึง
 * Displayed when user doesn't have permission to access resource
 */

http_response_code(403);
$page_title = 'ไม่มีสิทธิ์เข้าถึง - 403';
$page_icon = 'shield-x';
?>

<div class="container-fluid">
    <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="col-lg-6 col-md-8 text-center">
            <!-- 403 Illustration -->
            <div class="error-illustration mb-4">
                <div class="forbidden-icon">
                    <div class="shield-container">
                        <i class="bi bi-shield-fill-x text-danger" style="font-size: 8rem;"></i>
                        <div class="lock-overlay">
                            <i class="bi bi-lock-fill text-warning"></i>
                        </div>
                    </div>
                </div>
                <div class="error-code mt-3">
                    <span class="text-danger display-1 fw-bold">403</span>
                </div>
            </div>
            
            <!-- Error Message -->
            <div class="error-content">
                <h1 class="h2 text-dark mb-3">ไม่มีสิทธิ์เข้าถึง</h1>
                <p class="text-muted mb-4 fs-5">
                    ขออภัย คุณไม่มีสิทธิ์เข้าถึงหน้าหรือทำงานนี้ กรุณาตรวจสอบสิทธิ์การใช้งาน
                </p>
                
                <!-- Access Details -->
                <div class="access-details bg-light p-4 rounded mb-4">
                    <div class="row text-start">
                        <div class="col-md-6">
                            <h6 class="text-danger mb-2">
                                <i class="bi bi-info-circle me-1"></i>รายละเอียดการเข้าถึง
                            </h6>
                            <p class="mb-1"><strong>รหัสข้อผิดพลาด:</strong> 403 Forbidden</p>
                            <p class="mb-1"><strong>สถานะผู้ใช้:</strong> 
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <span class="badge bg-success">เข้าสู่ระบบแล้ว</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">ยังไม่เข้าสู่ระบบ</span>
                                <?php endif; ?>
                            </p>
                            <p class="mb-0"><strong>ระดับสิทธิ์:</strong> 
                                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                                    <span class="badge bg-primary">ผู้ดูแลระบบ</span>
                                <?php elseif (isset($_SESSION['user_id'])): ?>
                                    <span class="badge bg-info">ผู้ใช้ทั่วไป</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">ผู้เยี่ยมชม</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-warning mb-2">
                                <i class="bi bi-lightbulb me-1"></i>สาเหตุที่เป็นไปได้
                            </h6>
                            <ul class="list-unstyled small">
                                <?php if (!isset($_SESSION['user_id'])): ?>
                                    <li><i class="bi bi-x text-danger me-1"></i> ยังไม่ได้เข้าสู่ระบบ</li>
                                    <li><i class="bi bi-x text-danger me-1"></i> จำเป็นต้องสมัครสมาชิก</li>
                                <?php else: ?>
                                    <li><i class="bi bi-x text-danger me-1"></i> ไม่มีสิทธิ์เข้าถึงหน้านี้</li>
                                    <li><i class="bi bi-x text-danger me-1"></i> ต้องการสิทธิ์ผู้ดูแลระบบ</li>
                                <?php endif; ?>
                                <li><i class="bi bi-x text-danger me-1"></i> บัญชีถูกระงับ</li>
                                <li><i class="bi bi-x text-danger me-1"></i> เซสชันหมดอายุ</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Action Based on User Status -->
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <!-- Not Logged In -->
                    <div class="auth-required mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-person-check me-2"></i>จำเป็นต้องเข้าสู่ระบบ
                        </h5>
                        <p class="text-muted mb-4">
                            คุณต้องเข้าสู่ระบบก่อนเพื่อเข้าถึงหน้านี้
                        </p>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="auth-card h-100 p-4 border rounded hover-shadow">
                                    <i class="bi bi-box-arrow-in-right text-primary display-6 mb-3"></i>
                                    <h6>เข้าสู่ระบบ</h6>
                                    <p class="text-muted small">หากคุณมีบัญชีผู้ใช้แล้ว</p>
                                    <a href="index.php?page=auth&action=login&redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" 
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>เข้าสู่ระบบ
                                    </a>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="auth-card h-100 p-4 border rounded hover-shadow">
                                    <i class="bi bi-person-plus text-success display-6 mb-3"></i>
                                    <h6>สมัครสมาชิก</h6>
                                    <p class="text-muted small">หากคุณยังไม่มีบัญชีผู้ใช้</p>
                                    <a href="index.php?page=auth&action=register" class="btn btn-success btn-sm">
                                        <i class="bi bi-person-plus me-1"></i>สมัครสมาชิก
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                <?php else: ?>
                    <!-- Logged In But No Permission -->
                    <div class="permission-denied mb-4">
                        <h5 class="text-warning mb-3">
                            <i class="bi bi-shield-exclamation me-2"></i>สิทธิ์ไม่เพียงพอ
                        </h5>
                        <p class="text-muted mb-4">
                            คุณเข้าสู่ระบบแล้ว แต่ไม่มีสิทธิ์เข้าถึงหน้านี้
                        </p>
                        
                        <div class="current-user-info bg-info bg-opacity-10 p-3 rounded mb-4">
                            <h6 class="text-info mb-2">ข้อมูลผู้ใช้ปัจจุบัน</h6>
                            <p class="mb-1"><strong>ชื่อผู้ใช้:</strong> <?= htmlspecialchars($_SESSION['user_name'] ?? 'ไม่ระบุ') ?></p>
                            <p class="mb-1"><strong>อีเมล:</strong> <?= htmlspecialchars($_SESSION['user_email'] ?? 'ไม่ระบุ') ?></p>
                            <p class="mb-0"><strong>ประเภท:</strong> 
                                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                                    ผู้ดูแลระบบ
                                <?php else: ?>
                                    ผู้ใช้ทั่วไป
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Alternative Actions -->
                <div class="alternative-actions">
                    <h6 class="text-dark mb-3">สิ่งที่คุณสามารถทำได้:</h6>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="action-card h-100 p-3 border rounded hover-shadow">
                                <i class="bi bi-house-door text-primary display-6 mb-2"></i>
                                <h6>กลับหน้าแรก</h6>
                                <p class="text-muted small">กลับสู่หน้าหลักของเว็บไซต์</p>
                                <a href="index.php" class="btn btn-primary btn-sm">
                                    <i class="bi bi-house-door me-1"></i>หน้าแรก
                                </a>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="action-card h-100 p-3 border rounded hover-shadow">
                                <i class="bi bi-search text-success display-6 mb-2"></i>
                                <h6>ค้นหางาน</h6>
                                <p class="text-muted small">ดูตำแหน่งงานที่เปิดรับสมัคร</p>
                                <a href="index.php?page=jobs" class="btn btn-success btn-sm">
                                    <i class="bi bi-search me-1"></i>หางาน
                                </a>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="action-card h-100 p-3 border rounded hover-shadow">
                                <i class="bi bi-question-circle text-info display-6 mb-2"></i>
                                <h6>ติดต่อเรา</h6>
                                <p class="text-muted small">สอบถามเกี่ยวกับสิทธิ์การใช้งาน</p>
                                <button onclick="contactSupport()" class="btn btn-info btn-sm">
                                    <i class="bi bi-envelope me-1"></i>ติดต่อ
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Navigation Options -->
                <div class="navigation-options mt-4">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary" onclick="history.back()">
                            <i class="bi bi-arrow-left me-1"></i>ย้อนกลับ
                        </button>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="index.php?page=candidates&action=applications" class="btn btn-outline-info">
                                <i class="bi bi-clock-history me-1"></i>ประวัติของฉัน
                            </a>
                            
                            <a href="index.php?page=auth&action=logout" class="btn btn-outline-danger">
                                <i class="bi bi-box-arrow-right me-1"></i>ออกจากระบบ
                            </a>
                        <?php endif; ?>
                        
                        <button type="button" class="btn btn-outline-secondary" onclick="location.reload()">
                            <i class="bi bi-arrow-clockwise me-1"></i>โหลดใหม่
                        </button>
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
                        <i class="bi bi-headset me-2"></i>ต้องการความช่วยเหลือ?
                    </h6>
                    <p class="text-muted mb-3">
                        หากคุณคิดว่าควรมีสิทธิ์เข้าถึงหน้านี้ กรุณาติดต่อผู้ดูแลระบบ
                    </p>
                    <div class="contact-options">
                        <a href="mailto:admin@example.com?subject=Access Denied - 403 Error" class="btn btn-outline-primary me-2">
                            <i class="bi bi-envelope me-1"></i>ส่งอีเมลแจ้ง
                        </a>
                        <button class="btn btn-outline-secondary" onclick="requestAccess()">
                            <i class="bi bi-key me-1"></i>ขอสิทธิ์เข้าถึง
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

.shield-container {
    position: relative;
    display: inline-block;
}

.lock-overlay {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: white;
    border-radius: 50%;
    padding: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    animation: shake 0.5s ease-in-out 2s;
}

.auth-card,
.action-card {
    transition: all 0.3s ease;
    text-align: center;
    background: white;
    cursor: pointer;
}

.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.access-details {
    border-left: 4px solid var(--bs-danger);
}

.current-user-info {
    border-left: 4px solid var(--bs-info);
}

.auth-required .auth-card:hover {
    border-color: var(--bs-primary);
}

.permission-denied {
    animation: pulse 2s infinite;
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

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.8; }
    100% { opacity: 1; }
}

/* Mobile responsive */
@media (max-width: 768px) {
    .shield-container i {
        font-size: 4rem !important;
    }
    
    .lock-overlay {
        bottom: 5px;
        right: 5px;
    }
    
    .error-code span {
        font-size: 3rem !important;
    }
    
    .btn-group {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-group .btn {
        border-radius: 5px !important;
        margin-bottom: 0.5rem;
    }
    
    .access-details .row,
    .current-user-info {
        text-align: center !important;
    }
}

/* Status-based styling */
.badge.bg-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
}

.badge.bg-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
}

.badge.bg-danger {
    background: linear-gradient(135deg, #dc3545, #e83e8c) !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Track 403 error for security monitoring
    if (typeof gtag !== 'undefined') {
        gtag('event', 'security_event', {
            event_category: 'access_denied',
            event_label: '403_forbidden',
            page_location: window.location.href,
            custom_parameter: 'access_denied_403'
        });
    }
    
    // Contact support function
    window.contactSupport = function() {
        const userInfo = {
            url: window.location.href,
            referrer: document.referrer || 'Direct',
            timestamp: new Date().toISOString(),
            userAgent: navigator.userAgent,
            <?php if (isset($_SESSION['user_id'])): ?>
            userId: '<?= $_SESSION['user_id'] ?>',
            userEmail: '<?= $_SESSION['user_email'] ?? '' ?>',
            userType: '<?= isset($_SESSION['is_admin']) && $_SESSION['is_admin'] ? 'admin' : 'user' ?>',
            <?php endif; ?>
            requestedResource: '<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?>'
        };
        
        const subject = encodeURIComponent('ขอความช่วยเหลือ - ไม่สามารถเข้าถึงหน้าได้ (403)');
        const body = encodeURIComponent(`รายละเอียดปัญหา:

URL ที่ไม่สามารถเข้าถึงได้: ${userInfo.url}
เวลาที่เกิดปัญหา: ${userInfo.timestamp}
${userInfo.userId ? `รหัสผู้ใช้: ${userInfo.userId}` : 'สถานะ: ยังไม่ได้เข้าสู่ระบบ'}

กรุณาตรวจสอบและแก้ไขปัญหาให้ด้วย ขอบคุณครับ`);
        
        window.open(`mailto:admin@example.com?subject=${subject}&body=${body}`);
    };
    
    // Request access function
    window.requestAccess = function() {
        <?php if (isset($_SESSION['user_id'])): ?>
        if (confirm('ต้องการส่งคำขอสิทธิ์เข้าถึงไปยังผู้ดูแลระบบหรือไม่?')) {
            // In real implementation, send request to admin
            showAlert('ส่งคำขอสิทธิ์เรียบร้อยแล้ว ผู้ดูแลระบบจะพิจารณาภายใน 24 ชั่วโมง', 'info', 5000);
            
            // Could implement actual request system
            fetch('/api/access-request', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    userId: '<?= $_SESSION['user_id'] ?>',
                    requestedUrl: window.location.href,
                    timestamp: new Date().toISOString()
                })
            }).catch(() => {
                // Fallback to email
                contactSupport();
            });
        }
        <?php else: ?>
        showAlert('กรุณาเข้าสู่ระบบก่อนเพื่อขอสิทธิ์เข้าถึง', 'warning');
        setTimeout(() => {
            window.location.href = 'index.php?page=auth&action=login&redirect=' + encodeURIComponent(window.location.pathname);
        }, 2000);
        <?php endif; ?>
    };
    
    // Auto-redirect for logged out users
    <?php if (!isset($_SESSION['user_id'])): ?>
    let redirectTimer = setTimeout(() => {
        if (confirm('คุณยังไม่ได้เข้าสู่ระบบ ต้องการไปหน้าเข้าสู่ระบบหรือไม่?')) {
            window.location.href = 'index.php?page=auth&action=login&redirect=' + encodeURIComponent(window.location.pathname);
        }
    }, 15000); // 15 seconds
    
    // Cancel timer on user interaction
    document.addEventListener('click', () => {
        clearTimeout(redirectTimer);
    });
    <?php endif; ?>
    
    // Enhanced back button functionality
    const backButton = document.querySelector('button[onclick="history.back()"]');
    if (backButton) {
        // Check if there's a valid back history
        if (!document.referrer || document.referrer === window.location.href) {
            backButton.onclick = () => window.location.href = 'index.php';
            backButton.innerHTML = '<i class="bi bi-house-door me-1"></i>หน้าแรก';
        }
    }
    
    // Animate action cards
    document.querySelectorAll('.action-card, .auth-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Session timeout warning (if logged in)
    <?php if (isset($_SESSION['user_id'])): ?>
    const sessionTimeout = 30 * 60 * 1000; // 30 minutes
    let warningShown = false;
    
    setTimeout(() => {
        if (!warningShown) {
            warningShown = true;
            if (confirm('เซสชันของคุณกำลังจะหมดอายุ ต้องการต่ออายุหรือไม่?')) {
                // Refresh session
                fetch('/api/refresh-session', { method: 'POST' })
                    .then(() => location.reload())
                    .catch(() => location.reload());
            }
        }
    }, sessionTimeout - 300000); // Warn 5 minutes before timeout
    <?php endif; ?>
    
    // Debug information
    if (window.AppConfig && window.AppConfig.debug) {
        console.log('🚫 403 Forbidden page loaded');
        console.log('Requested URL:', '<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?>');
        console.log('User logged in:', <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>);
        console.log('User is admin:', <?= isset($_SESSION['is_admin']) && $_SESSION['is_admin'] ? 'true' : 'false' ?>);
    }
});
</script>