<?php
/**
 * Footer Component
 * Site footer with links and information
 */

$current_year = date('Y');
?>

<footer class="bg-dark text-light mt-5">
    <!-- Main Footer -->
    <div class="container py-5">
        <div class="row">
            <!-- Company Info -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h5 class="mb-3">
                    <i class="bi bi-briefcase-fill me-2"></i>JobPortal
                </h5>
                <p class="text-muted">
                    แพลตฟอร์มหางานออนไลน์ที่ช่วยเชื่อมโยงผู้หางานกับนายจ้าง 
                    เพื่อสร้างโอกาสในการทำงานที่ดีที่สุด
                </p>
                
                <!-- Social Links -->
                <div class="social-links">
                    <h6 class="mb-2">ติดตามเรา:</h6>
                    <a href="#" class="text-light me-3" title="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" class="text-light me-3" title="Twitter">
                        <i class="bi bi-twitter"></i>
                    </a>
                    <a href="#" class="text-light me-3" title="LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="#" class="text-light me-3" title="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="#" class="text-light" title="Line">
                        <i class="bi bi-line"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="mb-3">เมนูหลัก</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="index.php" class="text-muted">หน้าแรก</a></li>
                    <li><a href="index.php?page=jobs" class="text-muted">หางาน</a></li>
                    <li><a href="index.php?page=jobs&action=search&type=latest" class="text-muted">งานล่าสุด</a></li>
                    <li><a href="index.php?page=jobs&action=search&type=featured" class="text-muted">งานแนะนำ</a></li>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <li><a href="index.php?page=auth&action=register" class="text-muted">สมัครสมาชิก</a></li>
                        <li><a href="index.php?page=auth&action=login" class="text-muted">เข้าสู่ระบบ</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <!-- Job Categories -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="mb-3">หมวดหมู่งาน</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="index.php?page=jobs&category=IT" class="text-muted">เทคโนโลยีสารสนเทศ</a></li>
                    <li><a href="index.php?page=jobs&category=Sales" class="text-muted">ขาย/การตลาด</a></li>
                    <li><a href="index.php?page=jobs&category=Accounting" class="text-muted">บัญชี/การเงิน</a></li>
                    <li><a href="index.php?page=jobs&category=HR" class="text-muted">ทรัพยากรบุคคล</a></li>
                    <li><a href="index.php?page=jobs&category=Engineering" class="text-muted">วิศวกรรม</a></li>
                </ul>
            </div>
            
            <!-- Support -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="mb-3">ช่วยเหลือ</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="index.php?page=help" class="text-muted">คำถามที่พบบ่อย</a></li>
                    <li><a href="index.php?page=help&action=guide" class="text-muted">คู่มือการใช้งาน</a></li>
                    <li><a href="index.php?page=contact" class="text-muted">ติดต่อเรา</a></li>
                    <li><a href="index.php?page=terms" class="text-muted">เงื่อนไขการใช้งาน</a></li>
                    <li><a href="index.php?page=privacy" class="text-muted">นโยบายความเป็นส่วนตัว</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="mb-3">ติดต่อ</h6>
                <div class="contact-info">
                    <div class="mb-2">
                        <i class="bi bi-geo-alt me-2"></i>
                        <small class="text-muted">
                            123 ถนนสุขุมวิท<br>
                            กรุงเทพฯ 10110
                        </small>
                    </div>
                    <div class="mb-2">
                        <i class="bi bi-telephone me-2"></i>
                        <small class="text-muted">
                            <a href="tel:0212345678" class="text-muted">02-123-4567</a>
                        </small>
                    </div>
                    <div class="mb-2">
                        <i class="bi bi-envelope me-2"></i>
                        <small class="text-muted">
                            <a href="mailto:info@jobportal.com" class="text-muted">info@jobportal.com</a>
                        </small>
                    </div>
                    <div class="mb-2">
                        <i class="bi bi-clock me-2"></i>
                        <small class="text-muted">
                            จันทร์-ศุกร์ 9:00-18:00
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Newsletter Signup -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="newsletter-section bg-primary bg-opacity-10 p-4 rounded">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h6 class="mb-2">รับข่าวสารงานใหม่</h6>
                            <p class="mb-0 text-muted small">
                                สมัครรับข่าวสารและงานใหม่ล่าสุดส่งตรงถึงอีเมลของคุณ
                            </p>
                        </div>
                        <div class="col-md-6">
                            <form class="newsletter-form" onsubmit="subscribeNewsletter(event)">
                                <div class="input-group">
                                    <input type="email" class="form-control" 
                                           placeholder="อีเมลของคุณ" required>
                                    <button class="btn btn-primary" type="submit">
                                        <i class="bi bi-send me-1"></i>สมัคร
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Bottom -->
    <div class="border-top border-secondary">
        <div class="container py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <small class="text-muted">
                        © <?= $current_year ?> JobPortal. All rights reserved.
                    </small>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="text-muted">
                        Made with <i class="bi bi-heart-fill text-danger"></i> in Thailand
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Back to Top Button -->
    <button class="btn btn-primary btn-floating" id="backToTop" 
            onclick="scrollToTop()" title="กลับด้านบน">
        <i class="bi bi-arrow-up"></i>
    </button>
</footer>

<!-- Quick Stats Modal (Optional) -->
<div class="modal fade" id="statsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">สถิติการใช้งาน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <h3 class="text-primary" id="totalJobs">0</h3>
                        <p class="mb-0">ตำแหน่งงาน</p>
                    </div>
                    <div class="col-6 mb-3">
                        <h3 class="text-success" id="totalUsers">0</h3>
                        <p class="mb-0">ผู้ใช้งาน</p>
                    </div>
                    <div class="col-6">
                        <h3 class="text-info" id="totalApplications">0</h3>
                        <p class="mb-0">ใบสมัครงาน</p>
                    </div>
                    <div class="col-6">
                        <h3 class="text-warning" id="successRate">0%</h3>
                        <p class="mb-0">อัตราสำเร็จ</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
footer {
    margin-top: auto;
}

.footer-links li {
    margin-bottom: 0.5rem;
}

.footer-links a {
    text-decoration: none;
    transition: color 0.2s ease;
}

.footer-links a:hover {
    color: var(--bs-primary) !important;
    padding-left: 5px;
}

.social-links a {
    display: inline-block;
    width: 40px;
    height: 40px;
    line-height: 40px;
    text-align: center;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    text-decoration: none;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.social-links a:hover {
    background: var(--bs-primary);
    transform: translateY(-3px);
}

.newsletter-section {
    border: 1px solid rgba(13, 110, 253, 0.2);
}

.contact-info a {
    text-decoration: none;
}

.contact-info a:hover {
    color: var(--bs-primary) !important;
}

.btn-floating {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.btn-floating.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.btn-floating:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
}

/* Mobile responsive */
@media (max-width: 768px) {
    .social-links {
        text-align: center;
        margin-top: 1rem;
    }
    
    .newsletter-form {
        margin-top: 1rem;
    }
    
    .btn-floating {
        bottom: 20px;
        right: 20px;
        width: 45px;
        height: 45px;
    }
}

/* Dark theme footer */
footer {
    background: linear-gradient(135deg, #212529, #343a40) !important;
}

/* Animation for stats */
.stat-number {
    animation: countUp 2s ease-out;
}

@keyframes countUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Back to top functionality
    const backToTopBtn = document.getElementById('backToTop');
    
    function toggleBackToTop() {
        if (window.pageYOffset > 300) {
            backToTopBtn.classList.add('show');
        } else {
            backToTopBtn.classList.remove('show');
        }
    }
    
    window.addEventListener('scroll', toggleBackToTop);
    
    window.scrollToTop = function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    };
    
    // Newsletter subscription
    window.subscribeNewsletter = function(event) {
        event.preventDefault();
        const form = event.target;
        const email = form.querySelector('input[type="email"]').value;
        const button = form.querySelector('button');
        const originalText = button.innerHTML;
        
        // Show loading
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>กำลังสมัคร...';
        
        // Simulate subscription (replace with actual API call)
        setTimeout(() => {
            // Success simulation
            showAlert('สมัครรับข่าวสารเรียบร้อยแล้ว ขอบคุณครับ!', 'success');
            form.reset();
            
            // Reset button
            button.disabled = false;
            button.innerHTML = originalText;
            
            // In real implementation:
            // fetch('/api/newsletter/subscribe', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ email: email })
            // }).then(response => response.json())
            //   .then(data => {
            //       if (data.success) {
            //           showAlert('สมัครรับข่าวสารเรียบร้อยแล้ว', 'success');
            //       } else {
            //           showAlert(data.message || 'เกิดข้อผิดพลาด', 'error');
            //       }
            //   }).finally(() => {
            //       button.disabled = false;
            //       button.innerHTML = originalText;
            //   });
        }, 2000);
    };
    
    // Load site statistics
    function loadStats() {
        // Simulate loading stats (replace with actual API)
        const stats = {
            jobs: Math.floor(Math.random() * 1000) + 500,
            users: Math.floor(Math.random() * 5000) + 2000,
            applications: Math.floor(Math.random() * 10000) + 5000,
            success_rate: Math.floor(Math.random() * 30) + 70
        };
        
        // Animate numbers
        animateValue('totalJobs', 0, stats.jobs, 2000);
        animateValue('totalUsers', 0, stats.users, 2000);
        animateValue('totalApplications', 0, stats.applications, 2000);
        animateValue('successRate', 0, stats.success_rate, 2000, '%');
    }
    
    function animateValue(elementId, start, end, duration, suffix = '') {
        const element = document.getElementById(elementId);
        if (!element) return;
        
        const startTimestamp = performance.now();
        
        function step(timestamp) {
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = value.toLocaleString() + suffix;
            
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        }
        
        requestAnimationFrame(step);
    }
    
    // Load stats when modal is shown
    const statsModal = document.getElementById('statsModal');
    if (statsModal) {
        statsModal.addEventListener('shown.bs.modal', loadStats);
    }
    
    // Smooth scrolling for footer links
    document.querySelectorAll('.footer-links a[href^="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Social link tracking
    document.querySelectorAll('.social-links a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const platform = this.title.toLowerCase();
            
            // Track social clicks
            if (typeof gtag !== 'undefined') {
                gtag('event', 'social_click', {
                    social_network: platform,
                    event_category: 'footer'
                });
            }
            
            // Show message since these are demo links
            showAlert(`การเชื่อมต่อ ${platform} จะเปิดใช้งานเร็วๆ นี้`, 'info');
        });
    });
    
    // Dynamic copyright year update
    const currentYear = new Date().getFullYear();
    document.querySelectorAll('footer').forEach(footer => {
        footer.innerHTML = footer.innerHTML.replace(/© \d{4}/, `© ${currentYear}`);
    });
    
    // Footer visibility animation
    const footer = document.querySelector('footer');
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const footerObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeInUp 0.6s ease-out';
            }
        });
    }, observerOptions);
    
    if (footer) {
        footerObserver.observe(footer);
    }
    
    // Debug information
    if (window.AppConfig && window.AppConfig.debug) {
        console.log('🦶 Footer loaded');
        console.log('Current year:', currentYear);
    }
});

// Utility function for showing alerts (if not already defined)
if (typeof showAlert === 'undefined') {
    window.showAlert = function(message, type = 'info', duration = 5000) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
        `;
        
        document.body.appendChild(alertDiv);
        
        setTimeout(() => {
            if (alertDiv.parentElement) {
                alertDiv.remove();
            }
        }, duration);
    };
}
</script>