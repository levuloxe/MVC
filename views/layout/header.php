<?php
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? SITE_TITLE ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="public/css/style.css" rel="stylesheet">
    
    <!-- Meta Tags -->
    <meta name="description" content="ระบบสมัครงาน Job Fair - ภาควิชาวิทยาการคอมพิวเตอร์">
    <meta name="keywords" content="สมัครงาน, Job Fair, งาน, ตำแหน่งงาน">
    <meta name="author" content="<?= APP_NAME ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="public/images/favicon.ico">
    
    <!-- CSRF Token (for AJAX) -->
    <meta name="csrf-token" content="<?= generateCSRFToken() ?>">
    
    <?php if (isset($additional_css)): ?>
        <?php foreach ($additional_css as $css): ?>
            <link href="<?= $css ?>" rel="stylesheet">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <style>
        :root {
            --primary-color: #0056b3;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #0dcaf0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .navbar-brand {
            font-weight: bold;
            color: var(--primary-color) !important;
        }
        
        .navbar-nav .nav-link {
            font-weight: 500;
            margin: 0 8px;
        }
        
        .navbar-nav .nav-link.active {
            color: var(--primary-color) !important;
            background-color: rgba(0, 86, 179, 0.1);
            border-radius: 6px;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #004494;
            border-color: #004494;
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-radius: 12px;
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--primary-color), #007bff);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        
        .breadcrumb {
            background-color: rgba(255,255,255,0.1);
            border-radius: 8px;
        }
        
        .breadcrumb-item a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
        }
        
        .breadcrumb-item a:hover {
            color: white;
        }
        
        .breadcrumb-item.active {
            color: white;
        }
        
        .table {
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .table thead th {
            background-color: var(--light-color);
            border: none;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .alert {
            border-radius: 12px;
            border: none;
        }
        
        .status-badge {
            font-size: 0.875em;
            padding: 0.375rem 0.75rem;
            border-radius: 20px;
        }
        
        .status-open {
            background-color: var(--success-color);
            color: white;
        }
        
        .status-closed {
            background-color: var(--secondary-color);
            color: white;
        }
        
        .status-pending {
            background-color: var(--warning-color);
            color: var(--dark-color);
        }
        
        .status-approved {
            background-color: var(--success-color);
            color: white;
        }
        
        .status-rejected {
            background-color: var(--danger-color);
            color: white;
        }
        
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
        
        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .stats-card h3 {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0;
        }
        
        .stats-card p {
            margin: 0;
            opacity: 0.9;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .navbar-nav {
                text-align: center;
            }
            
            .page-header {
                padding: 1.5rem 0;
            }
            
            .table-responsive {
                font-size: 0.875rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="bi bi-briefcase-fill me-2 fs-4"></i>
                <span><?= SITE_TITLE ?></span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if ($is_logged_in): ?>
                        <?php if ($is_admin): ?>
                            <!-- Admin Menu -->
                            <li class="nav-item">
                                <a class="nav-link <?= (($_GET['page'] ?? 'home') === 'admin') ? 'active' : '' ?>" 
                                   href="index.php?page=admin">
                                    <i class="bi bi-people-fill me-1"></i>รายการผู้สมัคร
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= (($_GET['page'] ?? 'home') === 'jobs' && ($_GET['action'] ?? 'index') === 'list') ? 'active' : '' ?>" 
                                   href="index.php?page=jobs&action=list">
                                    <i class="bi bi-list-task me-1"></i>จัดการงาน
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= (($_GET['page'] ?? 'home') === 'admin' && ($_GET['action'] ?? 'index') === 'applications') ? 'active' : '' ?>" 
                                   href="index.php?page=admin&action=applications">
                                    <i class="bi bi-file-earmark-check me-1"></i>ใบสมัครงาน
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= (($_GET['page'] ?? 'home') === 'admin' && ($_GET['action'] ?? 'index') === 'dashboard') ? 'active' : '' ?>" 
                                   href="index.php?page=admin&action=dashboard">
                                    <i class="bi bi-graph-up me-1"></i>แดชบอร์ด
                                </a>
                            </li>
                        <?php else: ?>
                            <!-- User Menu -->
                            <li class="nav-item">
                                <a class="nav-link <?= (($_GET['page'] ?? 'home') === 'jobs') ? 'active' : '' ?>" 
                                   href="index.php?page=jobs">
                                    <i class="bi bi-search me-1"></i>ตำแหน่งงาน
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= (($_GET['page'] ?? 'home') === 'candidates') ? 'active' : '' ?>" 
                                   href="index.php?page=candidates">
                                    <i class="bi bi-person-circle me-1"></i>ข้อมูลส่วนตัว
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= (($_GET['page'] ?? 'home') === 'candidates' && ($_GET['action'] ?? 'index') === 'applications') ? 'active' : '' ?>" 
                                   href="index.php?page=candidates&action=applications">
                                    <i class="bi bi-clock-history me-1"></i>ประวัติการสมัคร
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- Guest Menu -->
                        <li class="nav-item">
                            <a class="nav-link <?= (($_GET['page'] ?? 'home') === 'jobs') ? 'active' : '' ?>" 
                               href="index.php?page=jobs">
                                <i class="bi bi-search me-1"></i>ตำแหน่งงาน
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (($_GET['page'] ?? 'home') === 'home' && ($_GET['action'] ?? 'index') === 'about') ? 'active' : '' ?>" 
                               href="index.php?page=home&action=about">
                                <i class="bi bi-info-circle me-1"></i>เกี่ยวกับ
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if ($is_logged_in): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-2 fs-5"></i>
                                <span class="d-none d-md-inline"><?= htmlspecialchars($current_user['name'] ?? 'ผู้ใช้') ?></span>
                                <?php if ($is_admin): ?>
                                    <span class="badge bg-danger ms-2">Admin</span>
                                <?php endif; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <?php if (!$is_admin): ?>
                                    <li><a class="dropdown-item" href="index.php?page=candidates"><i class="bi bi-person me-2"></i>ข้อมูลส่วนตัว</a></li>
                                    <li><a class="dropdown-item" href="index.php?page=candidates&action=edit"><i class="bi bi-pencil me-2"></i>แก้ไขข้อมูล</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="index.php?page=auth&action=logout"><i class="bi bi-box-arrow-right me-2"></i>ออกจากระบบ</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=auth&action=login">
                                <i class="bi bi-box-arrow-in-right me-1"></i>เข้าสู่ระบบ
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Flash Messages -->
    <?php if (isset($flash_message) && $flash_message): ?>
        <div class="container mt-3">
            <div class="alert alert-<?= $flash_message['type'] === 'error' ? 'danger' : $flash_message['type'] ?> alert-dismissible fade show" role="alert">
                <i class="bi bi-<?= $flash_message['type'] === 'success' ? 'check-circle' : ($flash_message['type'] === 'error' ? 'exclamation-triangle' : 'info-circle') ?> me-2"></i>
                <?= htmlspecialchars($flash_message['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Page Header with Breadcrumbs -->
    <?php if (isset($page_title) || isset($breadcrumbs)): ?>
        <div class="page-header">
            <div class="container">
                <?php if (isset($breadcrumbs) && !empty($breadcrumbs)): ?>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> หน้าแรก</a></li>
                            <?php foreach ($breadcrumbs as $index => $crumb): ?>
                                <?php if ($index === count($breadcrumbs) - 1): ?>
                                    <li class="breadcrumb-item active"><?= htmlspecialchars($crumb['title']) ?></li>
                                <?php else: ?>
                                    <li class="breadcrumb-item">
                                        <a href="<?= htmlspecialchars($crumb['url']) ?>"><?= htmlspecialchars($crumb['title']) ?></a>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                <?php endif; ?>
                
                <?php if (isset($page_title)): ?>
                    <h1 class="mb-0">
                        <i class="bi bi-<?= $page_icon ?? 'file-text' ?> me-3"></i>
                        <?= htmlspecialchars($page_title) ?>
                    </h1>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Main Content Container -->
    <div class="container">
        <div class="row">
            <div class="col-12">