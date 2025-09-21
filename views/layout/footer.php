<?php
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-dark text-light mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <h5 class="mb-3">
                        <i class="bi bi-briefcase-fill me-2"></i>
                        <?= SITE_TITLE ?>
                    </h5>
                    <p class="mb-3">
                        ระบบสมัครงานสำหรับงาน Job Fair ภาควิชาวิทยาการคอมพิวเตอร์<br>
                        ช่วยให้การหางานและการสรรหาบุคลากรเป็นไปอย่างมีประสิทธิภาพ
                    </p>
                    <div class="d-flex">
                        <a href="#" class="text-light me-3" title="Facebook"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="text-light me-3" title="Twitter"><i class="bi bi-twitter fs-4"></i></a>
                        <a href="#" class="text-light me-3" title="LinkedIn"><i class="bi bi-linkedin fs-4"></i></a>
                        <a href="#" class="text-light" title="Instagram"><i class="bi bi-instagram fs-4"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-3">
                    <h6 class="mb-3">เมนูหลัก</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-light text-decoration-none"><i class="bi bi-house me-2"></i>หน้าแรก</a></li>
                        <li class="mb-2"><a href="index.php?page=jobs" class="text-light text-decoration-none"><i class="bi bi-search me-2"></i>ตำแหน่งงาน</a></li>
                        <li class="mb-2"><a href="index.php?page=home&action=about" class="text-light text-decoration-none"><i class="bi bi-info-circle me-2"></i>เกี่ยวกับเรา</a></li>
                        <li class="mb-2"><a href="index.php?page=home&action=contact" class="text-light text-decoration-none"><i class="bi bi-envelope me-2"></i>ติดต่อเรา</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-3">
                    <h6 class="mb-3">ข้อมูลเพิ่มเติม</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php?page=home&action=faq" class="text-light text-decoration-none"><i class="bi bi-question-circle me-2"></i>คำถามที่พบบ่อย</a></li>
                        <li class="mb-2"><a href="index.php?page=home&action=terms" class="text-light text-decoration-none"><i class="bi bi-file-text me-2"></i>ข้อกำหนดการใช้งาน</a></li>
                        <li class="mb-2"><a href="index.php?page=home&action=privacy" class="text-light text-decoration-none"><i class="bi bi-shield-check me-2"></i>นโยบายความเป็นส่วนตัว</a></li>
                        <?php if (DEBUG): ?>
                        <li class="mb-2"><a href="index.php?page=home&action=status" class="text-light text-decoration-none"><i class="bi bi-gear me-2"></i>System Status</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12">
                    <p class="mb-0">
                        <small>
                            &copy; <?= CURRENT_YEAR ?> <?= SITE_TITLE ?>. All rights reserved. 
                            Version <?= APP_VERSION ?>
                            <?php if (DEBUG): ?>
                                <span class="badge bg-warning text-dark ms-2">DEBUG MODE</span>
                            <?php endif; ?>
                        </small>
                    </p>
                </div>
                
                <div class="col-lg-6 col-md-12 text-lg-end text-start mt-3 mt-lg-0">
                    <small class="text-muted">
                        <i class="bi bi-code-slash me-1"></i>
                        Powered by PHP <?= PHP_VERSION ?> & Bootstrap 5
                        <?php if ($is_logged_in): ?>
                            | <i class="bi bi-person me-1"></i>
                            ยินดีต้อนรับ, <?= htmlspecialchars($current_user['name'] ?? 'ผู้ใช้') ?>
                            <?php if ($is_admin): ?>
                                <span class="badge bg-danger ms-1">ADMIN</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </small>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Back to Top Button -->
    <button id="backToTop" class="btn btn-primary position-fixed" 
            style="bottom: 20px; right: 20px; display: none; border-radius: 50%; width: 50px; height: 50px; z-index: 1000;">
        <i class="bi bi-arrow-up"></i>
    </button>
    
    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="position-fixed top-0 start-0 w-100 h-100 d-none" 
         style="background: rgba(0,0,0,0.5); z-index: 9999;">
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="text-center text-white">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">กำลังโหลด...</span>
                </div>
                <p class="h5">กำลังโหลด...</p>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (for convenience) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="public/js/script.js"></script>
    
    <!-- Additional Scripts -->
    <?php if (isset($additional_js)): ?>
        <?php foreach ($additional_js as $js): ?>
            <script src="<?= $js ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <script>
        // Global JavaScript Configuration
        window.AppConfig = {
            baseUrl: '<?= getBaseUrl() ?>',
            csrfToken: '<?= generateCSRFToken() ?>',
            isLoggedIn: <?= $is_logged_in ? 'true' : 'false' ?>,
            isAdmin: <?= $is_admin ? 'true' : 'false' ?>,
            currentPage: '<?= $_GET['page'] ?? 'home' ?>',
            currentAction: '<?= $_GET['action'] ?? 'index' ?>',
            debug: <?= DEBUG ? 'true' : 'false' ?>
        };
        
        // Global utility functions
        function showLoading() {
            document.getElementById('loadingOverlay').classList.remove('d-none');
        }
        
        function hideLoading() {
            document.getElementById('loadingOverlay').classList.add('d-none');
        }
        
        function showAlert(message, type = 'info') {
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="bi bi-${type === 'success' ? 'check-circle' : (type === 'danger' ? 'exclamation-triangle' : 'info-circle')} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            const container = document.querySelector('.container');
            if (container) {
                container.insertAdjacentHTML('afterbegin', alertHtml);
            }
        }
        
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    if (alert.parentNode) {
                        alert.classList.remove('show');
                        setTimeout(() => alert.remove(), 150);
                    }
                }, 5000);
            });
        });
        
        // Back to top functionality
        window.addEventListener('scroll', function() {
            const backToTop = document.getElementById('backToTop');
            if (window.pageYOffset > 300) {
                backToTop.style.display = 'block';
            } else {
                backToTop.style.display = 'none';
            }
        });
        
        document.getElementById('backToTop').addEventListener('click', function() {
            window.scrollTo({top: 0, behavior: 'smooth'});
        });
        
        // Form validation helpers
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        function validateID(id) {
            const re = /^[1-9][0-9]{7}$/;
            return re.test(id);
        }
        
        // AJAX helpers with CSRF
        function ajaxPost(url, data, callback) {
            data.csrf_token = window.AppConfig.csrfToken;
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(data)
            })
            .then(response => response.json())
            .then(callback)
            .catch(error => console.error('Error:', error));
        }
        
        function ajaxGet(url, callback) {
            fetch(url)
                .then(response => response.json())
                .then(callback)
                .catch(error => console.error('Error:', error));
        }
        
        // Debug information (only in debug mode)
        <?php if (DEBUG): ?>
        console.log('🔧 Debug Mode Active');
        console.log('App Config:', window.AppConfig);
        console.log('User Info:', {
            loggedIn: <?= $is_logged_in ? 'true' : 'false' ?>,
            admin: <?= $is_admin ? 'true' : 'false' ?>,
            userId: '<?= getCurrentUserId() ?? '' ?>'
        });
        <?php endif; ?>
    </script>
    
    <!-- Page-specific scripts -->
    <?php if (isset($page_scripts)): ?>
        <script>
            <?= $page_scripts ?>
        </script>
    <?php endif; ?>
    
</body>
</html><?php
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-dark text-light mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <h5 class="mb-3">
                        <i class="bi bi-briefcase-fill me-2"></i>
                        <?= SITE_TITLE ?>
                    </h5>
                    <p class="mb-3">
                        ระบบสมัครงานสำหรับงาน Job Fair ภาควิชาวิทยาการคอมพิวเตอร์<br>
                        ช่วยให้การหางานและการสรรหาบุคลากรเป็นไปอย่างมีประสิทธิภาพ
                    </p>
                    <div class="d-flex">
                        <a href="#" class="text-light me-3" title="Facebook"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="text-light me-3" title="Twitter"><i class="bi bi-twitter fs-4"></i></a>
                        <a href="#" class="text-light me-3" title="LinkedIn"><i class="bi bi-linkedin fs-4"></i></a>
                        <a href="#" class="text-light" title="Instagram"><i class="bi bi-instagram fs-4"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-3">
                    <h6 class="mb-3">เมนูหลัก</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-light text-decoration-none"><i class="bi bi-house me-2"></i>หน้าแรก</a></li>
                        <li class="mb-2"><a href="index.php?page=jobs" class="text-light text-decoration-none"><i class="bi bi-search me-2"></i>ตำแหน่งงาน</a></li>
                        <li class="mb-2"><a href="index.php?page=home&action=about" class="text-light text-decoration-none"><i class="bi bi-info-circle me-2"></i>เกี่ยวกับเรา</a></li>
                        <li class="mb-2"><a href="index.php?page=home&action=contact" class="text-light text-decoration-none"><i class="bi bi-envelope me-2"></i>ติดต่อเรา</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-3">
                    <h6 class="mb-3">ข้อมูลเพิ่มเติม</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php?page=home&action=faq" class="text-light text-decoration-none"><i class="bi bi-question-circle me-2"></i>คำถามที่พบบ่อย</a></li>
                        <li class="mb-2"><a href="index.php?page=home&action=terms" class="text-light text-decoration-none"><i class="bi bi-file-text me-2"></i>ข้อกำหนดการใช้งาน</a></li>
                        <li class="mb-2"><a href="index.php?page=home&action=privacy" class="text-light text-decoration-none"><i class="bi bi-shield-check me-2"></i>นโยบายความเป็นส่วนตัว</a></li>
                        <?php if (DEBUG): ?>
                        <li class="mb-2"><a href="index.php?page=home&action=status" class="text-light text-decoration-none"><i class="bi bi-gear me-2"></i>System Status</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12">
                    <p class="mb-0">
                        <small>
                            &copy; <?= CURRENT_YEAR ?> <?= SITE_TITLE ?>. All rights reserved. 
                            Version <?= APP_VERSION ?>
                            <?php if (DEBUG): ?>
                                <span class="badge bg-warning text-dark ms-2">DEBUG MODE</span>
                            <?php endif; ?>
                        </small>
                    </p>
                </div>
                
                <div class="col-lg-6 col-md-12 text-lg-end text-start mt-3 mt-lg-0">
                    <small class="text-muted">
                        <i class="bi bi-code-slash me-1"></i>
                        Powered by PHP <?= PHP_VERSION ?> & Bootstrap 5
                        <?php if ($is_logged_in): ?>
                            | <i class="bi bi-person me-1"></i>
                            ยินดีต้อนรับ, <?= htmlspecialchars($current_user['name'] ?? 'ผู้ใช้') ?>
                            <?php if ($is_admin): ?>
                                <span class="badge bg-danger ms-1">ADMIN</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </small>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Back to Top Button -->
    <button id="backToTop" class="btn btn-primary position-fixed" 
            style="bottom: 20px; right: 20px; display: none; border-radius: 50%; width: 50px; height: 50px; z-index: 1000;">
        <i class="bi bi-arrow-up"></i>
    </button>
    
    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="position-fixed top-0 start-0 w-100 h-100 d-none" 
         style="background: rgba(0,0,0,0.5); z-index: 9999;">
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="text-center text-white">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">กำลังโหลด...</span>
                </div>
                <p class="h5">กำลังโหลด...</p>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (for convenience) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="public/js/script.js"></script>
    
    <!-- Additional Scripts -->
    <?php if (isset($additional_js)): ?>
        <?php foreach ($additional_js as $js): ?>
            <script src="<?= $js ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <script>
        // Global JavaScript Configuration
        window.AppConfig = {
            baseUrl: '<?= getBaseUrl() ?>',
            csrfToken: '<?= generateCSRFToken() ?>',
            isLoggedIn: <?= $is_logged_in ? 'true' : 'false' ?>,
            isAdmin: <?= $is_admin ? 'true' : 'false' ?>,
            currentPage: '<?= $_GET['page'] ?? 'home' ?>',
            currentAction: '<?= $_GET['action'] ?? 'index' ?>',
            debug: <?= DEBUG ? 'true' : 'false' ?>
        };
        
        // Global utility functions
        function showLoading() {
            document.getElementById('loadingOverlay').classList.remove('d-none');
        }
        
        function hideLoading() {
            document.getElementById('loadingOverlay').classList.add('d-none');
        }
        
        function showAlert(message, type = 'info') {
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="bi bi-${type === 'success' ? 'check-circle' : (type === 'danger' ? 'exclamation-triangle' : 'info-circle')} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            const container = document.querySelector('.container');
            if (container) {
                container.insertAdjacentHTML('afterbegin', alertHtml);
            }
        }
        
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    if (alert.parentNode) {
                        alert.classList.remove('show');
                        setTimeout(() => alert.remove(), 150);
                    }
                }, 5000);
            });
        });
        
        // Back to top functionality
        window.addEventListener('scroll', function() {
            const backToTop = document.getElementById('backToTop');
            if (window.pageYOffset > 300) {
                backToTop.style.display = 'block';
            } else {
                backToTop.style.display = 'none';
            }
        });
        
        document.getElementById('backToTop').addEventListener('click', function() {
            window.scrollTo({top: 0, behavior: 'smooth'});
        });
        
        // Form validation helpers
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        function validateID(id) {
            const re = /^[1-9][0-9]{7}$/;
            return re.test(id);
        }
        
        // AJAX helpers with CSRF
        function ajaxPost(url, data, callback) {
            data.csrf_token = window.AppConfig.csrfToken;
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(data)
            })
            .then(response => response.json())
            .then(callback)
            .catch(error => console.error('Error:', error));
        }
        
        function ajaxGet(url, callback) {
            fetch(url)
                .then(response => response.json())
                .then(callback)
                .catch(error => console.error('Error:', error));
        }
        
        // Debug information (only in debug mode)
        <?php if (DEBUG): ?>
        console.log('🔧 Debug Mode Active');
        console.log('App Config:', window.AppConfig);
        console.log('User Info:', {
            loggedIn: <?= $is_logged_in ? 'true' : 'false' ?>,
            admin: <?= $is_admin ? 'true' : 'false' ?>,
            userId: '<?= getCurrentUserId() ?? '' ?>'
        });
        <?php endif; ?>
    </script>
    
    <!-- Page-specific scripts -->
    <?php if (isset($page_scripts)): ?>
        <script>
            <?= $page_scripts ?>
        </script>
    <?php endif; ?>
    
</body>
</html>