<?php
/**
 * Navigation Component
 * Can be included in views that need custom navigation
 */

$currentPage = $_GET['page'] ?? 'home';
$currentAction = $_GET['action'] ?? 'index';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <!-- Page Actions -->
    <div class="btn-group" role="group">
        <?php if ($is_logged_in): ?>
            <?php if ($is_admin): ?>
                <!-- Admin Actions -->
                <a href="index.php?page=admin" class="btn <?= $currentPage === 'admin' ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <i class="bi bi-people me-1"></i>ผู้สมัคร
                </a>
                <a href="index.php?page=admin&action=applications" class="btn <?= ($currentPage === 'admin' && $currentAction === 'applications') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <i class="bi bi-file-earmark-check me-1"></i>ใบสมัคร
                </a>
                <a href="index.php?page=admin&action=dashboard" class="btn <?= ($currentPage === 'admin' && $currentAction === 'dashboard') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <i class="bi bi-graph-up me-1"></i>รายงาน
                </a>
            <?php else: ?>
                <!-- User Actions -->
                <a href="index.php?page=jobs" class="btn <?= $currentPage === 'jobs' ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <i class="bi bi-search me-1"></i>หางาน
                </a>
                <a href="index.php?page=candidates" class="btn <?= $currentPage === 'candidates' ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <i class="bi bi-person me-1"></i>โปรไฟล์
                </a>
                <a href="index.php?page=candidates&action=applications" class="btn <?= ($currentPage === 'candidates' && $currentAction === 'applications') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <i class="bi bi-clock-history me-1"></i>ประวัติ
                </a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <!-- Search and Filters (can be customized per page) -->
    <div class="d-flex align-items-center">
        <?php if (isset($show_search) && $show_search): ?>
            <form method="GET" class="d-flex me-3">
                <input type="hidden" name="page" value="<?= $currentPage ?>">
                <input type="hidden" name="action" value="<?= $currentAction ?>">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" 
                           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                           placeholder="ค้นหา...">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        <?php endif; ?>
        
        <?php if (isset($show_sort) && $show_sort): ?>
            <form method="GET" class="d-flex">
                <input type="hidden" name="page" value="<?= $currentPage ?>">
                <input type="hidden" name="action" value="<?= $currentAction ?>">
                <?php if (isset($_GET['search'])): ?>
                    <input type="hidden" name="search" value="<?= htmlspecialchars($_GET['search']) ?>">
                <?php endif; ?>
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <?php if (isset($sort_options)): ?>
                        <?php foreach ($sort_options as $value => $label): ?>
                            <option value="<?= $value ?>" <?= ($_GET['sort'] ?? '') === $value ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </form>
        <?php endif; ?>
    </div>
</div>