<?php
<?php
/**
 * Logout Page - Job Fair MVC System
 * Handles user logout and displays logout confirmation
 */

// Start secure session
require_once __DIR__ . '/../../utils/security.php';
startSecureSession();

// Check if user is logged in
$wasLoggedIn = isLoggedIn();
$userName = $_SESSION['user_name'] ?? 'ผู้ใช้';
$userRole = $_SESSION['user_role'] ?? '';

// Perform logout
if ($wasLoggedIn) {
    // Log security event
    logSecurityEvent('user_logout', "User {$userName} logged out", 'info');
    
    // Clear user session
    logoutUser();
}

// Redirect URL after logout
$redirectUrl = $_GET['redirect'] ?? 'index.php';
$redirectUrl = validateRedirectURL($redirectUrl, 'index.php');

// Auto-redirect after 3 seconds
$autoRedirect = !isset($_GET['stay']);

include_once __DIR__ . '/../layouts/header.php';
?>

<div class="min-vh-100 d-flex align-items-center bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow">
                    <div class="card-body p-5 text-center">
                        <?php if ($wasLoggedIn): ?>
                            <!-- Successful Logout -->
                            <div class="mb-4">
                                <div class="logout-icon mb-3">
                                    <i class="fas fa-sign-out-alt fa-4x text-success"></i>
                                </div>
                                <h2 class="h4 text-dark mb-3">ออกจากระบบเรียบร้อย</h2>
                                <p class="text-muted mb-4">
                                    ขอบคุณที่ใช้บริการระบบหางาน Job Fair<br>
                                    <small class="text-muted">คุณ<?= escapeHtml($userName) ?> ได้ออกจากระบบแล้ว</small>
                                </p>
                            </div>
                            
                            <div class="logout-actions">
                                <?php if ($autoRedirect): ?>
                                    <!-- Auto Redirect Countdown -->
                                    <div class="alert alert-info mb-4">
                                        <i class="fas fa-clock me-2"></i>
                                        <span id="countdown-text">กำลังเปลี่ยนหน้าใน <strong id="countdown">3</strong> วินาที...</span>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="d-grid gap-2">
                                    <!-- Primary Actions -->
                                    <a href="index.php?page=auth&action=login" class="btn btn-primary btn-lg">
                                        <i class="fas fa-sign-in-alt me-2"></i>
                                        เข้าสู่ระบบอีกครั้ง
                                    </a>
                                    
                                    <a href="index.php" class="btn btn-outline-primary">
                                        <i class="fas fa-home me-2"></i>
                                        กลับสู่หน้าแรก
                                    </a>
                                    
                                    <!-- Alternative Actions -->
                                    <div class="mt-3">
                                        <small class="text-muted d-block mb-2">หรือ</small>
                                        <div class="btn-group w-100" role="group">
                                            <a href="index.php?page=jobs" class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-search me-1"></i>
                                                ดูงาน
                                            </a>
                                            <a href="index.php?page=auth&action=register" class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-user-plus me-1"></i>
                                                สมัครสมาชิก
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Security Notice -->
                                <div class="mt-4 p-3 bg-light rounded">
                                    <small class="text-muted">
                                        <i class="fas fa-shield-alt me-1 text-success"></i>
                                        <strong>เพื่อความปลอดภัย:</strong> กรุณาปิดเบราว์เซอร์หากคุณใช้งานจากคอมพิวเตอร์สาธารณะ
                                    </small>
                                </div>
                            </div>
                            
                        <?php else: ?>
                            <!-- Already Logged Out -->
                            <div class="mb-4">
                                <div class="logout-icon mb-3">
                                    <i class="fas fa-exclamation-circle fa-4x text-warning"></i>
                                </div>
                                <h2 class="h4 text-dark mb-3">คุณไม่ได้เข้าสู่ระบบ</h2>
                                <p class="text-muted mb-4">
                                    คุณไม่ได้เข้าสู่ระบบอยู่แล้ว หรือเซสชันหมดอายุแล้ว
                                </p>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="index.php?page=auth&action=login" class="btn btn-primary btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    เข้าสู่ระบบ
                                </a>
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-home me-2"></i>
                                    กลับสู่หน้าแรก
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Additional Information -->
                <div class="text-center mt-4">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <h6 class="text-muted mb-3">บริการของเรา</h6>
                            <div class="d-flex justify-content-center gap-3 flex-wrap">
                                <a href="index.php?page=jobs" class="text-decoration-none">
                                    <small class="text-muted">
                                        <i class="fas fa-briefcase me-1"></i>
                                        หางาน
                                    </small>
                                </a>
                                <a href="index.php?page=companies" class="text-decoration-none">
                                    <small class="text-muted">
                                        <i class="fas fa-building me-1"></i>
                                        บริษัท
                                    </small>
                                </a>
                                <a href="index.php?page=about" class="text-decoration-none">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        เกี่ยวกับเรา
                                    </small>
                                </a>
                                <a href="index.php?page=contact" class="text-decoration-none">
                                    <small class="text-muted">
                                        <i class="fas fa-phone me-1"></i>
                                        ติดต่อ
                                    </small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($wasLoggedIn && $autoRedirect): ?>
<!-- Auto Redirect Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    let countdown = 3;
    const countdownElement = document.getElementById('countdown');
    const countdownText = document.getElementById('countdown-text');
    
    const timer = setInterval(function() {
        countdown--;
        
        if (countdownElement) {
            countdownElement.textContent = countdown;
        }
        
        if (countdown <= 0) {
            clearInterval(timer);
            
            if (countdownText) {
                countdownText.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>กำลังเปลี่ยนหน้า...';
            }
            
            // Redirect after countdown
            setTimeout(function() {
                window.location.href = '<?= escapeJs($redirectUrl) ?>';
            }, 500);
        }
    }, 1000);
    
    // Allow user to cancel auto-redirect
    document.addEventListener('click', function(e) {
        if (e.target.tagName === 'A' || e.target.closest('a')) {
            clearInterval(timer);
        }
    });
    
    // Cancel redirect on any key press
    document.addEventListener('keypress', function() {
        clearInterval(timer);
        if (countdownText) {
            countdownText.innerHTML = '<i class="fas fa-hand-paper me-2 text-warning"></i>การเปลี่ยนหน้าอัตโนมัติถูกยกเลิก';
        }
    });
});
</script>
<?php endif; ?>

<!-- Custom Styles -->
<style>
.logout-icon i {
    animation: fadeInScale 0.6s ease-out;
}

@keyframes fadeInScale {
    0% {
        opacity: 0;
        transform: scale(0.5);
    }
    100% {
        opacity: 1;
        transform: scale(1);
    }
}

.logout-actions {
    animation: fadeInUp 0.8s ease-out 0.3s both;
}

@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(20px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

.card {
    border: none;
    border-radius: 15px;
}

.btn {
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.alert {
    border-radius: 10px;
    border: none;
}

#countdown {
    font-size: 1.2em;
    color: #0d6efd;
}

.bg-light {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%) !important;
}

/* Mobile Responsive */
@media (max-width: 576px) {
    .card-body {
        padding: 2rem 1.5rem !important;
    }
    
    .logout-icon i {
        font-size: 2.5rem !important;
    }
    
    .btn-group .btn {
        font-size: 0.875rem;
        padding: 0.375rem 0.5rem;
    }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .bg-light {
        background: linear-gradient(135deg, #212529 0%, #343a40 100%) !important;
    }
    
    .card {
        background-color: #2d3436;
        color: #ffffff;
    }
    
    .text-dark {
        color: #ffffff !important;
    }
    
    .text-muted {
        color: #adb5bd !important;
    }
}

/* Print styles */
@media print {
    .logout-actions,
    .btn,
    .alert {
        display: none !important;
    }
    
    .card {
        box-shadow: none !important;
        border: 1px solid #dee2e6 !important;
    }
}
</style>

<!-- Additional Security Headers -->
<script>
// Prevent back button after logout
if (window.history && window.history.pushState) {
    window.history.pushState('', null, './');
    window.addEventListener('popstate', function() {
        window.history.pushState('', null, './');
    });
}

// Clear any cached data
if ('caches' in window) {
    caches.keys().then(function(names) {
        names.forEach(function(name) {
            caches.delete(name);
        });
    });
}

// Log logout event for analytics
if (typeof gtag !== 'undefined') {
    gtag('event', 'logout', {
        'event_category': 'engagement',
        'event_label': 'user_logout'
    });
}

// Clear localStorage related to user session
try {
    const keysToRemove = [];
    for (let i = 0; i < localStorage.length; i++) {
        const key = localStorage.key(i);
        if (key && (key.includes('user_') || key.includes('session_') || key.includes('auth_'))) {
            keysToRemove.push(key);
        }
    }
    keysToRemove.forEach(key => localStorage.removeItem(key));
} catch (e) {
    console.log('localStorage clear failed:', e);
}

// Clear sessionStorage
try {
    sessionStorage.clear();
} catch (e) {
    console.log('sessionStorage clear failed:', e);
}
</script>

<!-- SEO and Meta Tags -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "ออกจากระบบ - Job Fair",
    "description": "ออกจากระบบหางาน Job Fair เรียบร้อยแล้ว",
    "url": "<?= getCurrentUrl() ?>",
    "isPartOf": {
        "@type": "WebSite",
        "name": "Job Fair - ระบบหางาน",
        "url": "<?= getBaseUrl() ?>"
    }
}
</script>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>