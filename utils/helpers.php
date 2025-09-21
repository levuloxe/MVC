<?php
<?php
/**
 * Helper Functions
 * Common utility functions used throughout the application
 */

// Prevent direct access
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(dirname(__FILE__)));
}

/**
 * Sanitize input data
 * @param string $data
 * @return string
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email address
 * @param string $email
 * @return bool
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Generate random string
 * @param int $length
 * @return string
 */
function generateRandomString($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Format date for display
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'd/m/Y') {
    if (empty($date)) return '-';
    return date($format, strtotime($date));
}

/**
 * Format datetime for display
 * @param string $datetime
 * @return string
 */
function formatDateTime($datetime) {
    if (empty($datetime)) return '-';
    return date('d/m/Y H:i', strtotime($datetime));
}

/**
 * Time ago function (เมื่อไหร่)
 * @param string $datetime
 * @return string
 */
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'เมื่อสักครู่';
    if ($time < 3600) return floor($time/60) . ' นาทีที่แล้ว';
    if ($time < 86400) return floor($time/3600) . ' ชั่วโมงที่แล้ว';
    if ($time < 2592000) return floor($time/86400) . ' วันที่แล้ว';
    if ($time < 31536000) return floor($time/2592000) . ' เดือนที่แล้ว';
    return floor($time/31536000) . ' ปีที่แล้ว';
}

/**
 * Format salary range
 * @param int $min
 * @param int $max
 * @return string
 */
function formatSalary($min, $max = null) {
    if (empty($min)) return 'ตามตกลง';
    
    $minFormatted = number_format($min);
    
    if (empty($max)) {
        return $minFormatted . '+';
    }
    
    if ($min == $max) {
        return $minFormatted;
    }
    
    return $minFormatted . ' - ' . number_format($max);
}

/**
 * Truncate text
 * @param string $text
 * @param int $length
 * @param string $suffix
 * @return string
 */
function truncateText($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . $suffix;
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user is admin
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

/**
 * Get current user ID
 * @return int|null
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user info
 * @return array|null
 */
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    return [
        'id' => $_SESSION['user_id'],
        'email' => $_SESSION['user_email'] ?? '',
        'name' => $_SESSION['user_name'] ?? '',
        'is_admin' => $_SESSION['is_admin'] ?? false
    ];
}

/**
 * Redirect to URL
 * @param string $url
 */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

/**
 * Flash message functions
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

function getFlashMessage($type = null) {
    if ($type) {
        $message = $_SESSION['flash'][$type] ?? null;
        unset($_SESSION['flash'][$type]);
        return $message;
    }
    
    $messages = $_SESSION['flash'] ?? [];
    $_SESSION['flash'] = [];
    return $messages;
}

function hasFlashMessage($type = null) {
    if ($type) {
        return isset($_SESSION['flash'][$type]);
    }
    return !empty($_SESSION['flash']);
}

/**
 * Set success message
 * @param string $message
 */
function setSuccessMessage($message) {
    setFlashMessage('success', $message);
}

/**
 * Set error message
 * @param string $message
 */
function setErrorMessage($message) {
    setFlashMessage('error', $message);
}

/**
 * Set info message
 * @param string $message
 */
function setInfoMessage($message) {
    setFlashMessage('info', $message);
}

/**
 * Set warning message
 * @param string $message
 */
function setWarningMessage($message) {
    setFlashMessage('warning', $message);
}

/**
 * Generate CSRF token
 * @return string
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token
 * @param string $token
 * @return bool
 */
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Upload file
 * @param array $file $_FILES array
 * @param string $destination
 * @param array $allowedTypes
 * @param int $maxSize
 * @return array
 */
function uploadFile($file, $destination, $allowedTypes = ['jpg', 'png', 'pdf'], $maxSize = 5242880) {
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'message' => 'ไม่พบไฟล์'];
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในการอัพโหลด'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'ขนาดไฟล์เกินกำหนด'];
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedTypes)) {
        return ['success' => false, 'message' => 'ประเภทไฟล์ไม่ถูกต้อง'];
    }
    
    $fileName = uniqid() . '_' . time() . '.' . $extension;
    $fullPath = $destination . '/' . $fileName;
    
    if (!is_dir($destination)) {
        mkdir($destination, 0755, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $fullPath)) {
        return [
            'success' => true, 
            'filename' => $fileName,
            'path' => $fullPath
        ];
    }
    
    return ['success' => false, 'message' => 'ไม่สามารถอัพโหลดไฟล์ได้'];
}

/**
 * Delete file
 * @param string $filePath
 * @return bool
 */
function deleteFile($filePath) {
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    return true;
}

/**
 * Get file size in human readable format
 * @param int $bytes
 * @return string
 */
function formatFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $factor = floor((strlen($bytes) - 1) / 3);
    return sprintf("%.2f", $bytes / pow(1024, $factor)) . ' ' . $units[$factor];
}

/**
 * Validate Thai ID card number
 * @param string $id
 * @return bool
 */
function isValidThaiID($id) {
    if (strlen($id) != 13) return false;
    if (!ctype_digit($id)) return false;
    
    $sum = 0;
    for ($i = 0; $i < 12; $i++) {
        $sum += (int)$id[$i] * (13 - $i);
    }
    
    $checkDigit = (11 - ($sum % 11)) % 10;
    return $checkDigit == (int)$id[12];
}

/**
 * Validate Thai phone number
 * @param string $phone
 * @return bool
 */
function isValidThaiPhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return preg_match('/^(06|08|09)[0-9]{8}$/', $phone) || 
           preg_match('/^0[2-7][0-9]{7,8}$/', $phone);
}

/**
 * Format Thai phone number
 * @param string $phone
 * @return string
 */
function formatThaiPhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    if (strlen($phone) == 10) {
        return substr($phone, 0, 3) . '-' . substr($phone, 3, 3) . '-' . substr($phone, 6);
    } else if (strlen($phone) == 9) {
        return substr($phone, 0, 2) . '-' . substr($phone, 2, 3) . '-' . substr($phone, 5);
    }
    
    return $phone;
}

/**
 * Generate pagination HTML
 * @param array $paginationData
 * @param string $baseUrl
 * @return string
 */
function generatePagination($paginationData, $baseUrl) {
    if ($paginationData['total_pages'] <= 1) return '';
    
    $currentPage = $paginationData['current_page'];
    $totalPages = $paginationData['total_pages'];
    $hasNext = $paginationData['has_next'];
    $hasPrev = $paginationData['has_prev'];
    
    $html = '<nav aria-label="Page navigation">';
    $html .= '<ul class="pagination justify-content-center">';
    
    // Previous button
    if ($hasPrev) {
        $html .= '<li class="page-item">';
        $html .= '<a class="page-link" href="' . $baseUrl . '&page=' . ($currentPage - 1) . '">';
        $html .= '<i class="fas fa-chevron-left"></i> ก่อนหน้า</a></li>';
    } else {
        $html .= '<li class="page-item disabled">';
        $html .= '<span class="page-link"><i class="fas fa-chevron-left"></i> ก่อนหน้า</span></li>';
    }
    
    // Page numbers
    $startPage = max(1, $currentPage - 2);
    $endPage = min($totalPages, $currentPage + 2);
    
    if ($startPage > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&page=1">1</a></li>';
        if ($startPage > 2) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    for ($i = $startPage; $i <= $endPage; $i++) {
        if ($i == $currentPage) {
            $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
        } else {
            $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&page=' . $i . '">' . $i . '</a></li>';
        }
    }
    
    if ($endPage < $totalPages) {
        if ($endPage < $totalPages - 1) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&page=' . $totalPages . '">' . $totalPages . '</a></li>';
    }
    
    // Next button
    if ($hasNext) {
        $html .= '<li class="page-item">';
        $html .= '<a class="page-link" href="' . $baseUrl . '&page=' . ($currentPage + 1) . '">';
        $html .= 'ถัดไป <i class="fas fa-chevron-right"></i></a></li>';
    } else {
        $html .= '<li class="page-item disabled">';
        $html .= '<span class="page-link">ถัดไป <i class="fas fa-chevron-right"></i></span></li>';
    }
    
    $html .= '</ul></nav>';
    
    return $html;
}

/**
 * Debug function
 * @param mixed $data
 * @param bool $die
 */
function dd($data, $die = true) {
    echo '<pre style="background: #f8f9fa; padding: 15px; border: 1px solid #dee2e6; margin: 10px;">';
    var_dump($data);
    echo '</pre>';
    if ($die) die();
}

/**
 * Get client IP address
 * @return string
 */
function getClientIP() {
    $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    
    foreach ($ipKeys as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, 
                    FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                    return $ip;
                }
            }
        }
    }
    
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Check if request is AJAX
 * @return bool
 */
function isAjaxRequest() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

/**
 * JSON response
 * @param array $data
 * @param int $statusCode
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Convert array to HTML attributes
 * @param array $attributes
 * @return string
 */
function arrayToAttributes($attributes) {
    $html = '';
    foreach ($attributes as $key => $value) {
        $html .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
    }
    return $html;
}

/**
 * Generate breadcrumb
 * @param array $items
 * @return string
 */
function generateBreadcrumb($items) {
    if (empty($items)) return '';
    
    $html = '<nav aria-label="breadcrumb">';
    $html .= '<ol class="breadcrumb">';
    
    $total = count($items);
    $current = 0;
    
    foreach ($items as $title => $url) {
        $current++;
        $isLast = ($current === $total);
        
        if ($isLast) {
            $html .= '<li class="breadcrumb-item active" aria-current="page">' . $title . '</li>';
        } else {
            $html .= '<li class="breadcrumb-item"><a href="' . $url . '">' . $title . '</a></li>';
        }
    }
    
    $html .= '</ol></nav>';
    return $html;
}

/**
 * Get Thai month name
 * @param int $month
 * @return string
 */
function getThaiMonth($month) {
    $months = [
        1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม',
        4 => 'เมษายน', 5 => 'พฤษภาคม', 6 => 'มิถุนายน',
        7 => 'กรกฎาคม', 8 => 'สิงหาคม', 9 => 'กันยายน',
        10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
    ];
    
    return $months[$month] ?? '';
}

/**
 * Convert to Thai date format
 * @param string $date
 * @return string
 */
function toThaiDate($date) {
    if (empty($date)) return '-';
    
    $timestamp = strtotime($date);
    $day = date('j', $timestamp);
    $month = getThaiMonth(date('n', $timestamp));
    $year = date('Y', $timestamp) + 543; // Convert to Buddhist year
    
    return "$day $month $year";
}

/**
 * Log activity
 * @param string $action
 * @param string $description
 * @param int $userId
 */
function logActivity($action, $description, $userId = null) {
    if (!$userId) {
        $userId = getCurrentUserId();
    }
    
    if (!$userId) return;
    
    try {
        $db = Database::getInstance();
        $sql = "INSERT INTO user_activity_logs (user_id, action, description, ip_address, user_agent, created_at) 
                VALUES (?, ?, ?, ?, ?, NOW())";
        
        $params = [
            $userId,
            $action,
            $description,
            getClientIP(),
            $_SERVER['HTTP_USER_AGENT'] ?? ''
        ];
        
        $db->execute($sql, $params);
    } catch (Exception $e) {
        error_log("Activity Log Error: " . $e->getMessage());
    }
}

/**
 * Require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        setErrorMessage('กรุณาเข้าสู่ระบบก่อน');
        redirect('index.php?page=auth&action=login');
    }
}

/**
 * Require admin
 */
function requireAdmin() {
    requireLogin();
    
    if (!isAdmin()) {
        setErrorMessage('คุณไม่มีสิทธิ์เข้าถึงหน้านี้');
        redirect('index.php');
    }
}
?><?php
<?php
/**
 * Helper Functions
 * Common utility functions used throughout the application
 */

// Prevent direct access
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(dirname(__FILE__)));
}

/**
 * Sanitize input data
 * @param string $data
 * @return string
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email address
 * @param string $email
 * @return bool
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Generate random string
 * @param int $length
 * @return string
 */
function generateRandomString($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Format date for display
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'd/m/Y') {
    if (empty($date)) return '-';
    return date($format, strtotime($date));
}

/**
 * Format datetime for display
 * @param string $datetime
 * @return string
 */
function formatDateTime($datetime) {
    if (empty($datetime)) return '-';
    return date('d/m/Y H:i', strtotime($datetime));
}

/**
 * Time ago function (เมื่อไหร่)
 * @param string $datetime
 * @return string
 */
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'เมื่อสักครู่';
    if ($time < 3600) return floor($time/60) . ' นาทีที่แล้ว';
    if ($time < 86400) return floor($time/3600) . ' ชั่วโมงที่แล้ว';
    if ($time < 2592000) return floor($time/86400) . ' วันที่แล้ว';
    if ($time < 31536000) return floor($time/2592000) . ' เดือนที่แล้ว';
    return floor($time/31536000) . ' ปีที่แล้ว';
}

/**
 * Format salary range
 * @param int $min
 * @param int $max
 * @return string
 */
function formatSalary($min, $max = null) {
    if (empty($min)) return 'ตามตกลง';
    
    $minFormatted = number_format($min);
    
    if (empty($max)) {
        return $minFormatted . '+';
    }
    
    if ($min == $max) {
        return $minFormatted;
    }
    
    return $minFormatted . ' - ' . number_format($max);
}

/**
 * Truncate text
 * @param string $text
 * @param int $length
 * @param string $suffix
 * @return string
 */
function truncateText($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . $suffix;
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user is admin
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

/**
 * Get current user ID
 * @return int|null
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user info
 * @return array|null
 */
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    return [
        'id' => $_SESSION['user_id'],
        'email' => $_SESSION['user_email'] ?? '',
        'name' => $_SESSION['user_name'] ?? '',
        'is_admin' => $_SESSION['is_admin'] ?? false
    ];
}

/**
 * Redirect to URL
 * @param string $url
 */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

/**
 * Flash message functions
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

function getFlashMessage($type = null) {
    if ($type) {
        $message = $_SESSION['flash'][$type] ?? null;
        unset($_SESSION['flash'][$type]);
        return $message;
    }
    
    $messages = $_SESSION['flash'] ?? [];
    $_SESSION['flash'] = [];
    return $messages;
}

function hasFlashMessage($type = null) {
    if ($type) {
        return isset($_SESSION['flash'][$type]);
    }
    return !empty($_SESSION['flash']);
}

/**
 * Set success message
 * @param string $message
 */
function setSuccessMessage($message) {
    setFlashMessage('success', $message);
}

/**
 * Set error message
 * @param string $message
 */
function setErrorMessage($message) {
    setFlashMessage('error', $message);
}

/**
 * Set info message
 * @param string $message
 */
function setInfoMessage($message) {
    setFlashMessage('info', $message);
}

/**
 * Set warning message
 * @param string $message
 */
function setWarningMessage($message) {
    setFlashMessage('warning', $message);
}

/**
 * Generate CSRF token
 * @return string
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token
 * @param string $token
 * @return bool
 */
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Upload file
 * @param array $file $_FILES array
 * @param string $destination
 * @param array $allowedTypes
 * @param int $maxSize
 * @return array
 */
function uploadFile($file, $destination, $allowedTypes = ['jpg', 'png', 'pdf'], $maxSize = 5242880) {
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'message' => 'ไม่พบไฟล์'];
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในการอัพโหลด'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'ขนาดไฟล์เกินกำหนด'];
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedTypes)) {
        return ['success' => false, 'message' => 'ประเภทไฟล์ไม่ถูกต้อง'];
    }
    
    $fileName = uniqid() . '_' . time() . '.' . $extension;
    $fullPath = $destination . '/' . $fileName;
    
    if (!is_dir($destination)) {
        mkdir($destination, 0755, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $fullPath)) {
        return [
            'success' => true, 
            'filename' => $fileName,
            'path' => $fullPath
        ];
    }
    
    return ['success' => false, 'message' => 'ไม่สามารถอัพโหลดไฟล์ได้'];
}

/**
 * Delete file
 * @param string $filePath
 * @return bool
 */
function deleteFile($filePath) {
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    return true;
}

/**
 * Get file size in human readable format
 * @param int $bytes
 * @return string
 */
function formatFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $factor = floor((strlen($bytes) - 1) / 3);
    return sprintf("%.2f", $bytes / pow(1024, $factor)) . ' ' . $units[$factor];
}

/**
 * Validate Thai ID card number
 * @param string $id
 * @return bool
 */
function isValidThaiID($id) {
    if (strlen($id) != 13) return false;
    if (!ctype_digit($id)) return false;
    
    $sum = 0;
    for ($i = 0; $i < 12; $i++) {
        $sum += (int)$id[$i] * (13 - $i);
    }
    
    $checkDigit = (11 - ($sum % 11)) % 10;
    return $checkDigit == (int)$id[12];
}

/**
 * Validate Thai phone number
 * @param string $phone
 * @return bool
 */
function isValidThaiPhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return preg_match('/^(06|08|09)[0-9]{8}$/', $phone) || 
           preg_match('/^0[2-7][0-9]{7,8}$/', $phone);
}

/**
 * Format Thai phone number
 * @param string $phone
 * @return string
 */
function formatThaiPhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    if (strlen($phone) == 10) {
        return substr($phone, 0, 3) . '-' . substr($phone, 3, 3) . '-' . substr($phone, 6);
    } else if (strlen($phone) == 9) {
        return substr($phone, 0, 2) . '-' . substr($phone, 2, 3) . '-' . substr($phone, 5);
    }
    
    return $phone;
}

/**
 * Generate pagination HTML
 * @param array $paginationData
 * @param string $baseUrl
 * @return string
 */
function generatePagination($paginationData, $baseUrl) {
    if ($paginationData['total_pages'] <= 1) return '';
    
    $currentPage = $paginationData['current_page'];
    $totalPages = $paginationData['total_pages'];
    $hasNext = $paginationData['has_next'];
    $hasPrev = $paginationData['has_prev'];
    
    $html = '<nav aria-label="Page navigation">';
    $html .= '<ul class="pagination justify-content-center">';
    
    // Previous button
    if ($hasPrev) {
        $html .= '<li class="page-item">';
        $html .= '<a class="page-link" href="' . $baseUrl . '&page=' . ($currentPage - 1) . '">';
        $html .= '<i class="fas fa-chevron-left"></i> ก่อนหน้า</a></li>';
    } else {
        $html .= '<li class="page-item disabled">';
        $html .= '<span class="page-link"><i class="fas fa-chevron-left"></i> ก่อนหน้า</span></li>';
    }
    
    // Page numbers
    $startPage = max(1, $currentPage - 2);
    $endPage = min($totalPages, $currentPage + 2);
    
    if ($startPage > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&page=1">1</a></li>';
        if ($startPage > 2) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    for ($i = $startPage; $i <= $endPage; $i++) {
        if ($i == $currentPage) {
            $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
        } else {
            $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&page=' . $i . '">' . $i . '</a></li>';
        }
    }
    
    if ($endPage < $totalPages) {
        if ($endPage < $totalPages - 1) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '&page=' . $totalPages . '">' . $totalPages . '</a></li>';
    }
    
    // Next button
    if ($hasNext) {
        $html .= '<li class="page-item">';
        $html .= '<a class="page-link" href="' . $baseUrl . '&page=' . ($currentPage + 1) . '">';
        $html .= 'ถัดไป <i class="fas fa-chevron-right"></i></a></li>';
    } else {
        $html .= '<li class="page-item disabled">';
        $html .= '<span class="page-link">ถัดไป <i class="fas fa-chevron-right"></i></span></li>';
    }
    
    $html .= '</ul></nav>';
    
    return $html;
}

/**
 * Debug function
 * @param mixed $data
 * @param bool $die
 */
function dd($data, $die = true) {
    echo '<pre style="background: #f8f9fa; padding: 15px; border: 1px solid #dee2e6; margin: 10px;">';
    var_dump($data);
    echo '</pre>';
    if ($die) die();
}

/**
 * Get client IP address
 * @return string
 */
function getClientIP() {
    $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    
    foreach ($ipKeys as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, 
                    FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                    return $ip;
                }
            }
        }
    }
    
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Check if request is AJAX
 * @return bool
 */
function isAjaxRequest() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

/**
 * JSON response
 * @param array $data
 * @param int $statusCode
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Convert array to HTML attributes
 * @param array $attributes
 * @return string
 */
function arrayToAttributes($attributes) {
    $html = '';
    foreach ($attributes as $key => $value) {
        $html .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
    }
    return $html;
}

/**
 * Generate breadcrumb
 * @param array $items
 * @return string
 */
function generateBreadcrumb($items) {
    if (empty($items)) return '';
    
    $html = '<nav aria-label="breadcrumb">';
    $html .= '<ol class="breadcrumb">';
    
    $total = count($items);
    $current = 0;
    
    foreach ($items as $title => $url) {
        $current++;
        $isLast = ($current === $total);
        
        if ($isLast) {
            $html .= '<li class="breadcrumb-item active" aria-current="page">' . $title . '</li>';
        } else {
            $html .= '<li class="breadcrumb-item"><a href="' . $url . '">' . $title . '</a></li>';
        }
    }
    
    $html .= '</ol></nav>';
    return $html;
}

/**
 * Get Thai month name
 * @param int $month
 * @return string
 */
function getThaiMonth($month) {
    $months = [
        1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม',
        4 => 'เมษายน', 5 => 'พฤษภาคม', 6 => 'มิถุนายน',
        7 => 'กรกฎาคม', 8 => 'สิงหาคม', 9 => 'กันยายน',
        10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
    ];
    
    return $months[$month] ?? '';
}

/**
 * Convert to Thai date format
 * @param string $date
 * @return string
 */
function toThaiDate($date) {
    if (empty($date)) return '-';
    
    $timestamp = strtotime($date);
    $day = date('j', $timestamp);
    $month = getThaiMonth(date('n', $timestamp));
    $year = date('Y', $timestamp) + 543; // Convert to Buddhist year
    
    return "$day $month $year";
}

/**
 * Log activity
 * @param string $action
 * @param string $description
 * @param int $userId
 */
function logActivity($action, $description, $userId = null) {
    if (!$userId) {
        $userId = getCurrentUserId();
    }
    
    if (!$userId) return;
    
    try {
        $db = Database::getInstance();
        $sql = "INSERT INTO user_activity_logs (user_id, action, description, ip_address, user_agent, created_at) 
                VALUES (?, ?, ?, ?, ?, NOW())";
        
        $params = [
            $userId,
            $action,
            $description,
            getClientIP(),
            $_SERVER['HTTP_USER_AGENT'] ?? ''
        ];
        
        $db->execute($sql, $params);
    } catch (Exception $e) {
        error_log("Activity Log Error: " . $e->getMessage());
    }
}

/**
 * Require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        setErrorMessage('กรุณาเข้าสู่ระบบก่อน');
        redirect('index.php?page=auth&action=login');
    }
}

/**
 * Require admin
 */
function requireAdmin() {
    requireLogin();
    
    if (!isAdmin()) {
        setErrorMessage('คุณไม่มีสิทธิ์เข้าถึงหน้านี้');
        redirect('index.php');
    }
}
?>