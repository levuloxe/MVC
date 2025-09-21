<?php
/**
 * Sidebar Component (Optional)
 * Used on certain pages like admin or user dashboard
 */

$current_page = $_GET['page'] ?? 'home';
$current_action = $_GET['action'] ?? 'index';
$is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
$user_id = $_SESSION['user_id'] ?? null;

// Only show sidebar on specific pages
$show_sidebar_pages = ['admin', 'candidates', 'dashboard'];
if (!in_array($current_page, $show_sidebar_pages)) {
    return;
}
?>

<div class="sidebar-container">
    <div class="sidebar bg-white border-end shadow-sm" id="sidebar">
        <!-- Sidebar Header -->
        <div class="sidebar-header p-3 border-bottom bg-primary text-white">
            <h6 class="mb-0">
                <?php if ($current_page === 'admin'): ?>
                    <i class="bi bi-gear me-2"></i>ระบบจัดการ
                <?php elseif ($current_page === 'candidates'): ?>// filepath: views/shared/sidebar.php
<?php
/**
 * Sidebar Component (Optional)
 * Used on certain pages like admin or user dashboard
 */

$current_page = $_GET['page'] ?? 'home';
$current_action = $_GET['action'] ?? 'index';
$is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
$user_id = $_SESSION['user_id'] ?? null;

// Only show sidebar on specific pages
$show_sidebar_pages = ['admin', 'candidates', 'dashboard'];
if (!in_array($current_page, $show_sidebar_pages)) {
    return;
}
?>

<div class="sidebar-container">
    <div class="sidebar bg-white border-end shadow-sm" id="sidebar">
        <!-- Sidebar Header -->
        <div class="sidebar-header p-3 border-bottom bg-primary text-white">
            <h6 class="mb-0">
                <?php if ($current_page === 'admin'): ?>
                    <i class="bi bi-gear me-2"></i>ระบบจัดการ
                <?php elseif ($current_page === 'candidates'): ?>