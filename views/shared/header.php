<?php
/**
 * Header Navigation Component
 * Main navigation bar for the application
 */

$current_page = $_GET['page'] ?? 'home';
$current_action = $_GET['action'] ?? 'index';
$is_logged_in = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
$user_name = $_SESSION['user_name'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-briefcase-fill me-2"></i>
            <span class="d-none d-sm-inline">JobPortal</span>
            <span class="d-inline d-sm-none">JP</span>
        </a>
        
        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="mainNavbar">
            <!-- Left Navigation -->
            <ul class="navbar-nav me-auto">
                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page === 'home') ? 'active' : '' ?>" 
                       href="index.php">
                        <i class="bi bi-house-door me-1"></i>หน้าแรก
                    </a>
                </li>
                
                <!-- Jobs -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= ($current_page === 'jobs') ? 'active' : '' ?>" 
                       href="#" id="jobsDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-briefcase me-1"></i>งาน
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="index.php?page=jobs">
                                <i class="bi bi-list me-1"></i>ตำแหน่งงานทั้งหมด
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="index.php?page=jobs&action=search&type=latest">
                                <i class="bi bi-clock me-1"></i>งานล่าสุด
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="index.php?page=jobs&action=search&type=featured">
                                <i class="bi bi-star me-1"></i>งานแนะนำ
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="index.php?page=jobs&action=search">
                                <i class="bi bi-search me-1"></i>ค้นหางาน
                            </a>
                        </li>
                    </ul>
                </li>
                
                <?php if ($is_logged_in): ?>
                    <!-- My Applications -->
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page === 'candidates' && $current_action === 'applications') ? 'active' : '' ?>" 
                           href="index.php?page=candidates&action=applications">
                            <i class="bi bi-clock-history me-1"></i>
                            <span class="d-none d-lg-inline">ประวัติการสมัคร</span>
                            <span class="d-inline d-lg-none">ประวัติ</span>
                        </a>
                    </li>
                    
                    <?php if ($is_admin): ?>
                        <!-- Admin -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-warning" href="#" id="adminDropdown" 
                               role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-gear me-1"></i>จัดการ
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="index.php?page=admin&action=dashboard">
                                        <i class="bi bi-speedometer2 me-1"></i>แดชบอร์ด
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="index.php?page=admin&action=jobs">
                                        <i class="bi bi-briefcase me-1"></i>จัดการงาน
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="index.php?page=admin&action=applications">
                                        <i class="bi bi-file-earmark-text me-1"></i>ใบสมัครงาน
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="index.php?page=admin&action=users">
                                        <i class="bi bi-people me-1"></i>ผู้ใช้งาน
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="index.php?page=admin&action=settings">
                                        <i class="bi bi-sliders me-1"></i>ตั้งค่าระบบ
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            
            <!-- Right Navigation -->
            <ul class="navbar-nav">
                <?php if ($is_logged_in): ?>
                    <!-- Notifications -->
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" id="notificationDropdown" 
                           role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-bell"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                                  id="notificationBadge" style="display: none;">
                                0
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end notification-dropdown" style="width: 320px;">
                            <li class="dropdown-header d-flex justify-content-between align-items-center">
                                <span>การแจ้งเตือน</span>
                                <button class="btn btn-sm btn-outline-secondary" onclick="markAllAsRead()">
                                    อ่านทั้งหมด
                                </button>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <div id="notificationsList">
                                <li class="dropdown-item-text text-center text-muted py-3">
                                    <i class="bi bi-bell-slash me-1"></i>ไม่มีการแจ้งเตือนใหม่
                                </li>
                            </div>
                            <li><hr class="dropdown-divider"></li>
                            <li class="text-center">
                                <a class="dropdown-item" href="index.php?page=notifications">
                                    ดูการแจ้งเตือนทั้งหมด
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    <!-- User Menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" 
                           role="button" data-bs-toggle="dropdown">
                            <div class="user-avatar me-2">
                                <?= strtoupper(substr($user_name, 0, 1)) ?>
                            </div>
                            <span class="d-none d-md-inline"><?= htmlspecialchars($user_name) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-header">
                                <div class="text-primary fw-bold"><?= htmlspecialchars($user_name) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($user_email) ?></small>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="index.php?page=candidates&action=detail&id=<?= $_SESSION['user_id'] ?>">
                                    <i class="bi bi-person me-1"></i>โปรไฟล์
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?page=candidates&action=edit">
                                    <i class="bi bi-pencil me-1"></i>แก้ไขข้อมูล
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?page=candidates&action=applications">
                                    <i class="bi bi-clock-history me-1"></i>ประวัติการสมัคร
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="index.php?page=settings">
                                    <i class="bi bi-sliders me-1"></i>ตั้งค่า
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="index.php?page=auth&action=logout">
                                    <i class="bi bi-box-arrow-right me-1"></i>ออกจากระบบ
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                <?php else: ?>
                    <!-- Guest Menu -->
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=auth&action=login">
                            <i class="bi bi-box-arrow-in-right me-1"></i>
                            <span class="d-none d-sm-inline">เข้าสู่ระบบ</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm ms-2" href="index.php?page=auth&action=register">
                            <i class="bi bi-person-plus me-1"></i>
                            <span class="d-none d-sm-inline">สมัครสมาชิก</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Quick Search Bar (Optional) -->
<?php if ($current_page === 'home' || $current_page === 'jobs'): ?>
<div class="bg-light border-bottom">
    <div class="container">
        <div class="py-3">
            <form action="index.php" method="GET" class="row g-2 align-items-center">
                <input type="hidden" name="page" value="jobs">
                <input type="hidden" name="action" value="search">
                
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control" name="q" 
                               placeholder="ค้นหาตำแหน่งงาน..." 
                               value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="col-md-3">
                    <select name="location" class="form-select">
                        <option value="">ทุกจังหวัด</option>
                        <option value="กรุงเทพ" <?= ($_GET['location'] ?? '') === 'กรุงเทพ' ? 'selected' : '' ?>>กรุงเทพมหานคร</option>
                        <option value="นนทบุรี" <?= ($_GET['location'] ?? '') === 'นนทบุรี' ? 'selected' : '' ?>>นนทบุรี</option>
                        <option value="ปทุมธานี" <?= ($_GET['location'] ?? '') === 'ปทุมธานี' ? 'selected' : '' ?>>ปทุมธานี</option>
                        <option value="สมุทรปราการ" <?= ($_GET['location'] ?? '') === 'สมุทรปราการ' ? 'selected' : '' ?>>สมุทรปราการ</option>
                        <option value="เชียงใหม่" <?= ($_GET['location'] ?? '') === 'เชียงใหม่' ? 'selected' : '' ?>>เชียงใหม่</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">ทุกหมวดหมู่</option>
                        <option value="IT" <?= ($_GET['category'] ?? '') === 'IT' ? 'selected' : '' ?>>เทคโนโลยีสารสนเทศ</option>
                        <option value="Sales" <?= ($_GET['category'] ?? '') === 'Sales' ? 'selected' : '' ?>>ขาย/การตลาด</option>
                        <option value="Accounting" <?= ($_GET['category'] ?? '') === 'Accounting' ? 'selected' : '' ?>>บัญชี/การเงิน</option>
                        <option value="HR" <?= ($_GET['category'] ?? '') === 'HR' ? 'selected' : '' ?>>ทรัพยากรบุคคล</option>
                        <option value="Engineering" <?= ($_GET['category'] ?? '') === 'Engineering' ? 'selected' : '' ?>>วิศวกรรม</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>ค้นหา
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
.navbar-brand {
    font-size: 1.5rem;
    text-decoration: none !important;
}

.navbar-nav .nav-link {
    border-radius: 5px;
    margin: 0 2px;
    transition: all 0.2s ease;
}

.navbar-nav .nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateY(-1px);
}

.navbar-nav .nav-link.active {
    background: rgba(255, 255, 255, 0.2);
    font-weight: 500;
}

.user-avatar {
    width: 32px;
    height: 32px;
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.9rem;
}

.notification-dropdown {
    max-height: 400px;
    overflow-y: auto;
}

.dropdown-menu {
    border: 0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    border-radius: 10px;
}

.dropdown-item {
    padding: 0.75rem 1rem;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background: var(--bs-primary);
    color: white;
    transform: translateX(5px);
}

.dropdown-item i {
    width: 16px;
}

/* Mobile responsive */
@media (max-width: 991px) {
    .navbar-collapse {
        background: rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        margin-top: 10px;
        padding: 15px;
    }
    
    .navbar-nav .nav-link {
        padding: 0.75rem 1rem;
        margin: 2px 0;
    }
}

/* Notification animations */
.notification-item {
    animation: slideInRight 0.3s ease;
}

.notification-item.unread {
    background: rgba(13, 110, 253, 0.1);
    border-left: 3px solid var(--bs-primary);
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Search bar styling */
.bg-light {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef) !important;
}

.input-group-text {
    background: white;
    border-right: 0;
}

.form-control:focus {
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Notification system
    let notificationCount = 0;
    
    function loadNotifications() {
        <?php if ($is_logged_in): ?>
        fetch('/api/notifications')
            .then(response => response.json())
            .then(data => {
                updateNotifications(data.notifications || []);
                notificationCount = data.unread_count || 0;
                updateNotificationBadge();
            })
            .catch(error => {
                console.log('Notifications not available:', error);
            });
        <?php endif; ?>
    }
    
    function updateNotifications(notifications) {
        const notificationsList = document.getElementById('notificationsList');
        
        if (notifications.length === 0) {
            notificationsList.innerHTML = `
                <li class="dropdown-item-text text-center text-muted py-3">
                    <i class="bi bi-bell-slash me-1"></i>ไม่มีการแจ้งเตือนใหม่
                </li>`;
            return;
        }
        
        notificationsList.innerHTML = notifications.map(notification => `
            <li class="notification-item ${notification.is_read ? '' : 'unread'}">
                <a class="dropdown-item" href="${notification.link || '#'}" 
                   onclick="markAsRead('${notification.id}')">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <i class="bi bi-${notification.icon || 'info-circle'} text-primary"></i>
                        </div>
                        <div class="flex-grow-1 ms-2">
                            <div class="fw-semibold">${notification.title}</div>
                            <div class="small text-muted">${notification.message}</div>
                            <div class="small text-muted">
                                <i class="bi bi-clock me-1"></i>${notification.time_ago}
                            </div>
                        </div>
                        ${!notification.is_read ? '<div class="flex-shrink-0"><span class="badge bg-primary">ใหม่</span></div>' : ''}
                    </div>
                </a>
            </li>
        `).join('');
    }
    
    function updateNotificationBadge() {
        const badge = document.getElementById('notificationBadge');
        if (notificationCount > 0) {
            badge.textContent = notificationCount > 99 ? '99+' : notificationCount;
            badge.style.display = 'inline';
        } else {
            badge.style.display = 'none';
        }
    }
    
    window.markAsRead = function(notificationId) {
        fetch(`/api/notifications/${notificationId}/read`, {
            method: 'POST'
        }).then(() => {
            notificationCount = Math.max(0, notificationCount - 1);
            updateNotificationBadge();
        });
    };
    
    window.markAllAsRead = function() {
        fetch('/api/notifications/mark-all-read', {
            method: 'POST'
        }).then(() => {
            notificationCount = 0;
            updateNotificationBadge();
            loadNotifications();
        });
    };
    
    // Load notifications initially
    loadNotifications();
    
    // Refresh notifications every 30 seconds
    setInterval(loadNotifications, 30000);
    
    // Active menu highlighting
    const currentPath = window.location.search;
    document.querySelectorAll('.nav-link').forEach(link => {
        if (link.getAttribute('href') === currentPath || 
            (currentPath.includes(link.getAttribute('href')) && link.getAttribute('href') !== 'index.php')) {
            link.classList.add('active');
        }
    });
    
    // Smooth navbar collapse on mobile
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    if (navbarToggler) {
        navbarToggler.addEventListener('click', function() {
            setTimeout(() => {
                navbarCollapse.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 300);
        });
    }
    
    // Close mobile menu when clicking on a link
    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 992) {
                const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                    toggle: false
                });
                bsCollapse.hide();
            }
        });
    });
    
    // Search form enhancement
    const searchForm = document.querySelector('form[action="index.php"]');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const searchInput = this.querySelector('input[name="q"]');
            if (!searchInput.value.trim()) {
                e.preventDefault();
                searchInput.focus();
                searchInput.placeholder = 'กรุณาใส่คำค้นหา...';
                setTimeout(() => {
                    searchInput.placeholder = 'ค้นหาตำแหน่งงาน...';
                }, 2000);
            }
        });
    }
    
    // Debug information
    if (window.AppConfig && window.AppConfig.debug) {
        console.log('🧭 Header loaded');
        console.log('User logged in:', <?= $is_logged_in ? 'true' : 'false' ?>);
        console.log('Is admin:', <?= $is_admin ? 'true' : 'false' ?>);
        console.log('Current page:', '<?= $current_page ?>');
    }
});
</script>