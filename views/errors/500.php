<?php
/**
 * 500 Internal Server Error Page - หน้าข้อผิดพลาดของเซิร์ฟเวอร์
 * Displayed when server encounters an unexpected error
 */

http_response_code(500);
$page_title = 'เกิดข้อผิดพลาดของระบบ - 500';
$page_icon = 'exclamation-triangle';
?>

<div class="container-fluid">
    <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="col-lg-6 col-md-8 text-center">
            <!-- 500 Illustration -->
            <div class="error-illustration mb-4">
                <div class="server-error-icon">
                    <i class="bi bi-server text-danger" style="font-size: 6rem;"></i>
                    <div class="error-sparks">
                        <i class="bi bi-lightning-fill text-warning spark-1"></i>
                        <i class="bi bi-lightning-fill text-warning spark-2"></i>
                        <i class="bi bi-lightning-fill text-warning spark-3"></i>
                    </div>
                </div>
                <div class="error-code mt-3">
                    <span class="text-danger display-1 fw-bold">500</span>
                </div>
            </div>
            
            <!-- Error Message -->
            <div class="error-content">
                <h1 class="h2 text-dark mb-3">เกิดข้อผิดพลาดของระบบ</h1>
                <p class="text-muted mb-4 fs-5">
                    ขออภัย ระบบเกิดข้อผิดพลาดภายใน เราได้รับทราบปัญหานี้แล้วและกำลังดำเนินการแก้ไข
                </p>
                
                <!-- Error Info -->
                <div class="error-info bg-danger bg-opacity-10 p-4 rounded mb-4">
                    <div class="row text-start">
                        <div class="col-md-6">
                            <h6 class="text-danger mb-2">
                                <i class="bi bi-exclamation-triangle me-1"></i>รายละเอียดข้อผิดพลาด
                            </h6>
                            <p class="mb-1"><strong>รหัสข้อผิดพลาด:</strong> 500</p>
                            <p class="mb-1"><strong>เวลาเกิดข้อผิดพลาด:</strong> <?= date('d/m/Y H:i:s') ?></p>
                            <p class="mb-1"><strong>รหัสอ้างอิง:</strong> 
                                <code class="text-danger"><?= uniqid('ERR-') ?></code>
                            </p>
                            <p class="mb-0"><strong>สถานะเซิร์ฟเวอร์:</strong> 
                                <span class="badge bg-danger">ข้อผิดพลาดภายใน</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-info mb-2">
                                <i class="bi bi-info-circle me-1"></i>สิ่งที่เรากำลังทำ
                            </h6>
                            <ul class="list-unstyled small">
                                <li><i class="bi bi-check text-success me-1"></i> บันทึกข้อผิดพลาดแล้ว</li>
                                <li><i class="bi bi-check text-success me-1"></i> แจ้งทีมพัฒนาแล้ว</li>
                                <li><i class="bi bi-clock text-warning me-1"></i> กำลังตรวจสอบระบบ</li>
                                <li><i class="bi bi-wrench text-info me-1"></i> เริ่มดำเนินการแก้ไข</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- What You Can Do -->
                <div class="user-actions mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="bi bi-lightbulb me-2"></i>สิ่งที่คุณสามารถทำได้
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="action-card h-100 p-4 border rounded hover-shadow">
                                <i class="bi bi-arrow-clockwise text-primary display-6 mb-3"></i>
                                <h6>ลองใหม่</h6>
                                <p class="text-muted small">รีเฟรชหน้าเพจ บางครั้งอาจแก้ปัญหาได้</p>
                                <button onclick="location.reload()" class="btn btn-primary btn-sm">
                                    <i class="bi bi-arrow-clockwise me-1"></i>รีเฟรช
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="action-card h-100 p-4 border rounded hover-shadow">
                                <i class="bi bi-clock text-warning display-6 mb-3"></i>
                                <h6>รอสักครู่</h6>
                                <p class="text-muted small">ระบบอาจกำลังปรับปรุง ลองใหม่ในอีกไม่กี่นาที</p>
                                <button onclick="delayedRetry()" class="btn btn-warning btn-sm">
                                    <i class="bi bi-clock me-1"></i>รอ 2 นาที
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="action-card h-100 p-4 border rounded hover-shadow">
                                <i class="bi bi-house-door text-success display-6 mb-3"></i>
                                <h6>กลับหน้าแรก</h6>
                                <p class="text-muted small">กลับไปยังหน้าหลักและเริ่มต้นใหม่</p>
                                <a href="index.php" class="btn btn-success btn-sm">
                                    <i class="bi bi-house-door me-1"></i>หน้าแรก
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Alternative Pages -->
                <div class="alternative-pages mb-4">
                    <h6 class="text-dark mb-3">หรือไปยังหน้าอื่น:</h6>
                    <div class="btn-group flex-wrap" role="group">
                        <a href="index.php?page=jobs" class="btn btn-outline-primary">
                            <i class="bi bi-briefcase me-1"></i>ดูงาน
                        </a>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="index.php?page=candidates&action=applications" class="btn btn-outline-info">
                                <i class="bi bi-clock-history me-1"></i>ประวัติของฉัน
                            </a>
                        <?php else: ?>
                            <a href="index.php?page=auth&action=login" class="btn btn-outline-secondary">
                                <i class="bi bi-box-arrow-in-right me-1"></i>เข้าสู่ระบบ
                            </a>
                        <?php endif; ?>
                        
                        <button onclick="history.back()" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>ย้อนกลับ
                        </button>
                    </div>
                </div>
                
                <!-- System Status -->
                <div class="system-status">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>สถานะระบบ:</strong> กำลังตรวจสอบและแก้ไข
                        <div class="mt-2">
                            <small>อัพเดทล่าสุด: <?= date('H:i:s') ?> น.</small>
                            <button onclick="checkSystemStatus()" class="btn btn-sm btn-outline-warning ms-2">
                                <i class="bi bi-arrow-clockwise me-1"></i>ตรวจสอบสถานะ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Detailed Help Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 bg-light">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="bi bi-question-circle me-2"></i>คำถามที่พบบ่อย
                            </h6>
                            <div class="faq-list">
                                <div class="mb-3">
                                    <strong>Q: เกิดอะไรขึ้นกับระบบ?</strong>
                                    <p class="small text-muted mb-1">A: เซิร์ฟเวอร์เกิดข้อผิดพลาดภายใน ทีมงานกำลังแก้ไขอย่างเร่งด่วน</p>
                                </div>
                                <div class="mb-3">
                                    <strong>Q: ข้อมูลของฉันปลอดภัยไหม?</strong>
                                    <p class="small text-muted mb-1">A: ข้อมูลของคุณปลอดภัย ปัญหานี้ไม่ส่งผลต่อฐานข้อมูล</p>
                                </div>
                                <div class="mb-3">
                                    <strong>Q: ใช้เวลาแก้ไขนานไหม?</strong>
                                    <p class="small text-muted mb-1">A: โดยปกติแก้ไขได้ภายใน 15-30 นาที</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="text-success mb-3">
                                <i class="bi bi-telephone me-2"></i>ติดต่อสนับสนุน
                            </h6>
                            <p class="text-muted mb-3">
                                หากปัญหายังคงอยู่ กรุณาติดต่อทีมสนับสนุนเพื่อความช่วยเหลือ
                            </p>
                            <div class="contact-methods">
                                <div class="mb-2">
                                    <button onclick="reportError()" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-bug me-1"></i>รายงานข้อผิดพลาด
                                    </button>
                                </div>
                                <div class="mb-2">
                                    <a href="mailto:support@example.com?subject=Server Error 500 - <?= urlencode($_SERVER['REQUEST_URI'] ?? '') ?>" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-envelope me-1"></i>ส่งอีเมล
                                    </a>
                                </div>
                                <div>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>ทีมสนับสนุนออนไลน์ 24/7
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Auto Retry Countdown -->
    <div id="autoRetryCountdown" class="row mt-3" style="display: none;">
        <div class="col-12 text-center">
            <div class="alert alert-info">
                <i class="bi bi-arrow-clockwise me-2"></i>
                <strong>การรีเฟรชอัตโนมัติ:</strong> 
                จะลองใหม่อีกครั้งในอีก <span id="countdown">60</span> วินาที
                <button onclick="cancelAutoRetry()" class="btn btn-sm btn-outline-secondary ms-2">ยกเลิก</button>
            </div>
        </div>
    </div>
</div>

<style>
.error-illustration {
    animation: fadeInUp 0.8s ease-out;
}

.server-error-icon {
    position: relative;
    display: inline-block;
    animation: shake 0.5s ease-in-out infinite alternate;
}

.error-sparks {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
}

.spark-1 {
    position: absolute;
    top: 10%;
    right: 20%;
    animation: sparkle 2s ease-in-out infinite;
}

.spark-2 {
    position: absolute;
    bottom: 20%;
    left: 15%;
    animation: sparkle 2s ease-in-out infinite 0.5s;
}

.spark-3 {
    position: absolute;
    top: 60%;
    right: 10%;
    animation: sparkle 2s ease-in-out infinite 1s;
}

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

.error-info {
    border-left: 4px solid var(--bs-danger);
}

.system-status .alert {
    animation: pulse 2s infinite;
}

.faq-list strong {
    color: var(--bs-primary);
}

.contact-methods .btn {
    width: 150px;
    text-align: left;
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
    from { transform: rotate(-2deg); }
    to { transform: rotate(2deg); }
}

@keyframes sparkle {
    0%, 100% { opacity: 0; transform: scale(0.8); }
    50% { opacity: 1; transform: scale(1.2); }
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.8; }
    100% { opacity: 1; }
}

/* Mobile responsive */
@media (max-width: 768px) {
    .server-error-icon i {
        font-size: 4rem !important;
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
    
    .error-info .row {
        text-align: center !important;
    }
    
    .contact-methods .btn {
        width: 100%;
        text-align: center;
        margin-bottom: 0.5rem;
    }
}

/* Loading states */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

.retry-button.loading {
    position: relative;
}

.retry-button.loading::after {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    top: 50%;
    left: 50%;
    margin: -8px 0 0 -8px;
    border: 2px solid transparent;
    border-top-color: #ffffff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let autoRetryTimer;
    let countdownTimer;
    let retryCount = 0;
    const maxRetries = 3;
    
    // Track 500 error for monitoring
    if (typeof gtag !== 'undefined') {
        gtag('event', 'exception', {
            description: 'server_error_500',
            fatal: false,
            custom_parameter: window.location.href
        });
    }
    
    // Auto retry functionality
    function startAutoRetry() {
        const countdownElement = document.getElementById('countdown');
        const autoRetryDiv = document.getElementById('autoRetryCountdown');
        
        if (retryCount >= maxRetries) {
            showAlert('ระบบยังคงมีปัญหา กรุณาติดต่อทีมสนับสนุน', 'danger');
            return;
        }
        
        autoRetryDiv.style.display = 'block';
        let seconds = 60;
        
        countdownTimer = setInterval(() => {
            seconds--;
            countdownElement.textContent = seconds;
            
            if (seconds <= 0) {
                clearInterval(countdownTimer);
                location.reload();
            }
        }, 1000);
    }
    
    window.cancelAutoRetry = function() {
        if (countdownTimer) {
            clearInterval(countdownTimer);
            document.getElementById('autoRetryCountdown').style.display = 'none';
        }
    };
    
    window.delayedRetry = function() {
        const btn = event.target;
        btn.disabled = true;
        btn.classList.add('loading');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>กำลังรอ...';
        
        setTimeout(() => {
            location.reload();
        }, 120000); // 2 minutes
    };
    
    window.checkSystemStatus = function() {
        const btn = event.target;
        const originalText = btn.innerHTML;
        
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>ตรวจสอบ...';
        
        // Simulate system check
        setTimeout(() => {
            // In real implementation, check actual system status
            fetch('/api/system-status')
                .then(response => {
                    if (response.ok) {
                        showAlert('ระบบกลับมาทำงานปกติแล้ว กำลังรีเฟรชหน้า...', 'success');
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        showAlert('ระบบยังคงมีปัญหา กรุณาลองใหม่ในอีกครั้ง', 'warning');
                    }
                })
                .catch(() => {
                    showAlert('ระบบยังคงมีปัญหา กรุณาลองใหม่ในอีกไม่กี่นาที', 'warning');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
        }, 2000);
    };
    
    window.reportError = function() {
        const errorInfo = {
            url: window.location.href,
            timestamp: new Date().toISOString(),
            userAgent: navigator.userAgent,
            referrer: document.referrer || 'Direct',
            <?php if (isset($_SESSION['user_id'])): ?>
            userId: '<?= $_SESSION['user_id'] ?>',
            <?php endif; ?>
            errorCode: 500,
            retryCount: retryCount
        };
        
        if (confirm('ต้องการส่งรายงานข้อผิดพลาดนี้หรือไม่?')) {
            // Send error report
            fetch('/api/error-report', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(errorInfo)
            }).then(() => {
                showAlert('ส่งรายงานข้อผิดพลาดเรียบร้อยแล้ว ขอบคุณสำหรับการแจ้ง', 'success');
            }).catch(() => {
                // Fallback to email
                const subject = encodeURIComponent('รายงานข้อผิดพลาด 500 - Server Error');
                const body = encodeURIComponent(`รายละเอียดข้อผิดพลาด:

URL: ${errorInfo.url}
เวลา: ${errorInfo.timestamp}
จำนวนครั้งที่ลองใหม่: ${errorInfo.retryCount}
User Agent: ${errorInfo.userAgent}

กรุณาตรวจสอบและแก้ไขปัญหาให้ด้วย ขอบคุณครับ`);
                window.open(`mailto:support@example.com?subject=${subject}&body=${body}`);
            });
        }
    };
    
    // Animate action cards
    document.querySelectorAll('.action-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Start auto retry after 5 seconds
    setTimeout(() => {
        startAutoRetry();
    }, 5000);
    
    // Monitor network connectivity
    window.addEventListener('online', function() {
        showAlert('การเชื่อมต่อกลับมาแล้ว กำลังลองเข้าถึงระบบใหม่...', 'info');
        setTimeout(() => location.reload(), 2000);
    });
    
    window.addEventListener('offline', function() {
        showAlert('การเชื่อมต่ออินเทอร์เน็ตขาดหาย กรุณาตรวจสอบการเชื่อมต่อ', 'warning');
        cancelAutoRetry();
    });
    
    // Debug information
    if (window.AppConfig && window.AppConfig.debug) {
        console.log('💥 500 Server Error page loaded');
        console.log('URL:', window.location.href);
        console.log('Timestamp:', new Date().toISOString());
        console.log('Retry count:', retryCount);
    }
});

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    if (countdownTimer) {
        clearInterval(countdownTimer);
    }
    if (autoRetryTimer) {
        clearTimeout(autoRetryTimer);
    }
});
</script>