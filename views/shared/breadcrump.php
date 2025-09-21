<?php
/**
 * Breadcrumb Navigation Component
 * Shows current page location and navigation path
 */

$current_page = $_GET['page'] ?? 'home';
$current_action = $_GET['action'] ?? 'index';
$breadcrumb_items = [];

// Build breadcrumb based on current page
switch ($current_page) {
    case 'home':
        $breadcrumb_items = [
            ['title' => 'หน้าแรก', 'url' => 'index.php', 'active' => true]
        ];
        break;
        
    case 'jobs':
        $breadcrumb_items = [
            ['title' => 'หน้าแรก', 'url' => 'index.php'],
            ['title' => 'ตำแหน่งงาน', 'url' => 'index.php?page=jobs']
        ];
        
        switch ($current_action) {
            case 'detail':
                $job_title = $job['title'] ?? 'รายละเอียดงาน';
                $breadcrumb_items[] = ['title' => $job_title, 'active' => true];
                break;
            case 'search':
                $breadcrumb_items[] = ['title' => 'ค้นหางาน', 'active' => true];
                break;
            case 'apply':
                $breadcrumb_items[] = ['title' => 'สมัครงาน', 'active' => true];
                break;
            default:
                $breadcrumb_items[1]['active'] = true;
        }
        break;
        
    case 'candidates':
        $breadcrumb_items = [
            ['title' => 'หน้าแรก', 'url' => 'index.php'],
            ['title' => 'บัญชีของฉัน', 'url' => 'index.php?page=candidates']
        ];
        
        switch ($current_action) {
            case 'detail':
                $breadcrumb_items[] = ['title' => 'ข้อมูลส่วนตัว', 'active' => true];
                break;
            case 'edit':
                $breadcrumb_items[] = ['title' => 'แก้ไขข้อมูล', 'active' => true];
                break;
            case 'applications':
                $breadcrumb_items[] = ['title' => 'ประวัติการสมัครงาน', 'active' => true];
                break;
            default:
                $breadcrumb_items[1]['active'] = true;
        }
        break;
        
    case 'admin':
        if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
            $breadcrumb_items = [
                ['title' => 'หน้าแรก', 'url' => 'index.php', 'active' => true]
            ];
            break;
        }
        
        $breadcrumb_items = [
            ['title' => 'หน้าแรก', 'url' => 'index.php'],
            ['title' => 'ระบบจัดการ', 'url' => 'index.php?page=admin']
        ];
        
        switch ($current_action) {
            case 'dashboard':
                $breadcrumb_items[] = ['title' => 'แดชบอร์ด', 'active' => true];
                break;
            case 'jobs':
                $breadcrumb_items[] = ['title' => 'จัดการงาน', 'active' => true];
                break;
            case 'applications':
                $breadcrumb_items[] = ['title' => 'ใบสมัครงาน', 'active' => true];
                break;
            case 'users':
                $breadcrumb_items[] = ['title' => 'ผู้ใช้งาน', 'active' => true];
                break;
            case 'settings':
                $breadcrumb_items[] = ['title' => 'ตั้งค่าระบบ', 'active' => true];
                break;
            default:
                $breadcrumb_items[1]['active'] = true;
        }
        break;
        
    case 'auth':
        $breadcrumb_items = [
            ['title' => 'หน้าแรก', 'url' => 'index.php']
        ];
        
        switch ($current_action) {
            case 'login':
                $breadcrumb_items[] = ['title' => 'เข้าสู่ระบบ', 'active' => true];
                break;
            case 'register':
                $breadcrumb_items[] = ['title' => 'สมัครสมาชิก', 'active' => true];
                break;
            case 'logout':
                $breadcrumb_items[] = ['title' => 'ออกจากระบบ', 'active' => true];
                break;
        }
        break;
        
    default:
        $breadcrumb_items = [
            ['title' => 'หน้าแรก', 'url' => 'index.php'],
            ['title' => ucfirst($current_page), 'active' => true]
        ];
}

// Add search context if present
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $search_term = htmlspecialchars($_GET['q']);
    $breadcrumb_items[] = ['title' => "ค้นหา: {$search_term}", 'active' => true];
}

// Don't show breadcrumb on home page or if only one item
if ($current_page === 'home' || count($breadcrumb_items) <= 1) {
    return;
}
?>

<div class="breadcrumb-container bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb" class="py-2">
            <ol class="breadcrumb mb-0">
                <?php foreach ($breadcrumb_items as $index => $item): ?>
                    <?php if (isset($item['active']) && $item['active']): ?>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?php if (isset($item['icon'])): ?>
                                <i class="bi bi-<?= $item['icon'] ?> me-1"></i>
                            <?php endif; ?>
                            <?= $item['title'] ?>
                        </li>
                    <?php else: ?>
                        <li class="breadcrumb-item">
                            <a href="<?= $item['url'] ?>" class="text-decoration-none">
                                <?php if (isset($item['icon'])): ?>
                                    <i class="bi bi-<?= $item['icon'] ?> me-1"></i>
                                <?php endif; ?>
                                <?= $item['title'] ?>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ol>
            
            <!-- Page Actions (Optional) -->
            <?php if ($current_page === 'jobs' && $current_action === 'index'): ?>
                <div class="breadcrumb-actions">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        พบ <?= number_format($total_jobs ?? 0) ?> ตำแหน่งงาน
                        <?php if (isset($_GET['q'])): ?>
                            สำหรับคำค้นหา "<?= htmlspecialchars($_GET['q']) ?>"
                        <?php endif; ?>
                    </small>
                </div>
            <?php elseif ($current_page === 'candidates' && $current_action === 'applications'): ?>
                <div class="breadcrumb-actions">
                    <small class="text-muted">
                        <i class="bi bi-clock-history me-1"></i>
                        ประวัติการสมัครงาน <?= number_format(count($applications ?? [])) ?> รายการ
                    </small>
                </div>
            <?php elseif ($current_page === 'admin'): ?>
                <div class="breadcrumb-actions">
                    <small class="text-warning">
                        <i class="bi bi-shield-check me-1"></i>
                        โหมดผู้ดูแลระบบ
                    </small>
                </div>
            <?php endif; ?>
        </nav>
    </div>
</div>

<!-- Enhanced Breadcrumb with Schema.org markup -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        <?php foreach ($breadcrumb_items as $index => $item): ?>
        {
            "@type": "ListItem",
            "position": <?= $index + 1 ?>,
            "name": "<?= htmlspecialchars($item['title'], ENT_QUOTES) ?>",
            <?php if (!isset($item['active'])): ?>
            "item": "<?= htmlspecialchars($item['url'], ENT_QUOTES) ?>"
            <?php endif; ?>
        }<?= $index < count($breadcrumb_items) - 1 ? ',' : '' ?>
        <?php endforeach; ?>
    ]
}
</script>

<style>
.breadcrumb-container {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef) !important;
    border-bottom: 1px solid #dee2e6;
}

.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
    font-size: 0.9rem;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    font-weight: bold;
    color: #6c757d;
}

.breadcrumb-item a {
    color: #495057;
    transition: color 0.2s ease;
}

.breadcrumb-item a:hover {
    color: var(--bs-primary);
}

.breadcrumb-item.active {
    color: var(--bs-primary);
    font-weight: 500;
}

.breadcrumb-actions {
    margin-top: 0.25rem;
    padding-top: 0.25rem;
    border-top: 1px solid rgba(0,0,0,0.1);
}

/* Mobile responsive */
@media (max-width: 768px) {
    .breadcrumb {
        font-size: 0.8rem;
        flex-wrap: wrap;
    }
    
    .breadcrumb-item {
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .breadcrumb-actions {
        font-size: 0.75rem;
    }
}

/* Print styles */
@media print {
    .breadcrumb-container {
        background: white !important;
        border: none !important;
    }
    
    .breadcrumb-actions {
        display: none;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enhance breadcrumb with additional functionality
    const breadcrumbContainer = document.querySelector('.breadcrumb-container');
    
    if (!breadcrumbContainer) return;
    
    // Add click tracking
    document.querySelectorAll('.breadcrumb-item a').forEach(link => {
        link.addEventListener('click', function(e) {
            // Track breadcrumb clicks for analytics
            if (typeof gtag !== 'undefined') {
                gtag('event', 'breadcrumb_click', {
                    page_title: this.textContent.trim(),
                    page_location: this.href
                });
            }
        });
    });
    
    // Mobile breadcrumb enhancement
    if (window.innerWidth <= 768) {
        const breadcrumb = document.querySelector('.breadcrumb');
        const items = breadcrumb.querySelectorAll('.breadcrumb-item');
        
        // If too many items, show only last few on mobile
        if (items.length > 3) {
            // Hide middle items except first and last 2
            for (let i = 1; i < items.length - 2; i++) {
                if (i === 1) {
                    items[i].innerHTML = '<span class="text-muted">...</span>';
                } else if (i > 1) {
                    items[i].style.display = 'none';
                }
            }
        }
    }
    
    // Add smooth scroll to breadcrumb links
    document.querySelectorAll('.breadcrumb-item a[href^="#"]').forEach(link => {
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
    
    // Keyboard navigation support
    document.addEventListener('keydown', function(e) {
        if (e.altKey && e.key === 'Home') {
            e.preventDefault();
            const homeLink = document.querySelector('.breadcrumb-item:first-child a');
            if (homeLink) {
                homeLink.click();
            }
        }
    });
    
    // Update page title based on breadcrumb
    const activeItem = document.querySelector('.breadcrumb-item.active');
    if (activeItem) {
        const pageTitle = activeItem.textContent.trim();
        const siteTitle = 'JobPortal';
        
        if (pageTitle && pageTitle !== 'หน้าแรก') {
            document.title = `${pageTitle} - ${siteTitle}`;
        }
    }
    
    // Debug information
    if (window.AppConfig && window.AppConfig.debug) {
        console.log('🍞 Breadcrumb loaded');
        console.log('Current page:', '<?= $current_page ?>');
        console.log('Current action:', '<?= $current_action ?>');
        console.log('Breadcrumb items:', <?= json_encode($breadcrumb_items) ?>);
    }
});
</script>