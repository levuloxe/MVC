<?php
/**
 * Helper Functions for Job Fair MVC System
 * Common utility functions used throughout the application
 */

/**
 * Start session if not already started
 */
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Sanitize input data
 * @param string $data
 * @return string
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email format
 * @param string $email
 * @return bool
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate ID format (8 digits, not starting with 0)
 * @param string $id
 * @return bool
 */
function validateID($id) {
    return preg_match('/^[1-9][0-9]{7}$/', $id);
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    startSession();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user is admin
 * @return bool
 */
function isAdmin() {
    startSession();
    return isLoggedIn() && isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

/**
 * Get current logged in user ID
 * @return string|null
 */
function getCurrentUserId() {
    startSession();
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current logged in user name
 * @return string|null
 */
function getCurrentUserName() {
    startSession();
    return $_SESSION['user_name'] ?? null;
}

/**
 * Redirect to specific page
 * @param string $url
 */
function redirect($url) {
    if (!headers_sent()) {
        header("Location: $url");
        exit();
    } else {
        echo "<script>window.location.href='$url';</script>";
        exit();
    }
}

/**
 * Redirect with message
 * @param string $url
 * @param string $message
 * @param string $type (success, error, warning, info)
 */
function redirectWithMessage($url, $message, $type = 'info') {
    startSession();
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    redirect($url);
}

/**
 * Get and clear flash message
 * @return array|null
 */
function getFlashMessage() {
    startSession();
    if (isset($_SESSION['flash_message'])) {
        $message = [
            'message' => $_SESSION['flash_message'],
            'type' => $_SESSION['flash_type'] ?? 'info'
        ];
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        return $message;
    }
    return null;
}

/**
 * Format date for display
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'd/m/Y') {
    if (empty($date)) return '';
    try {
        $dateTime = new DateTime($date);
        return $dateTime->format($format);
    } catch (Exception $e) {
        return $date;
    }
}

/**
 * Format datetime for display
 * @param string $datetime
 * @param string $format
 * @return string
 */
function formatDateTime($datetime, $format = 'd/m/Y H:i') {
    if (empty($datetime)) return '';
    try {
        $dateTime = new DateTime($datetime);
        return $dateTime->format($format);
    } catch (Exception $e) {
        return $datetime;
    }
}

/**
 * Check if date is in the past
 * @param string $date
 * @return bool
 */
function isDatePassed($date) {
    try {
        $checkDate = new DateTime($date);
        $today = new DateTime();
        return $checkDate < $today;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Generate secure password hash
 * @param string $password
 * @return string
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password against hash
 * @param string $password
 * @param string $hash
 * @return bool
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate CSRF token
 * @return string
 */
function generateCSRFToken() {
    startSession();
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token
 * @return bool
 */
function verifyCSRFToken($token) {
    startSession();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Require login (redirect if not logged in)
 * @param string $redirect_url
 */
function requireLogin($redirect_url = 'index.php?page=auth&action=login') {
    if (!isLoggedIn()) {
        redirectWithMessage($redirect_url, 'กรุณาเข้าสู่ระบบก่อน', 'warning');
    }
}

/**
 * Require admin (redirect if not admin)
 * @param string $redirect_url
 */
function requireAdmin($redirect_url = 'index.php') {
    requireLogin();
    if (!isAdmin()) {
        redirectWithMessage($redirect_url, 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้', 'error');
    }
}

/**
 * Get base URL of the application
 * @return string
 */
function getBaseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $path = dirname($_SERVER['SCRIPT_NAME']);
    return $protocol . $host . $path;
}

/**
 * Include view file with data
 * @param string $viewFile
 * @param array $data
 */
function includeView($viewFile, $data = []) {
    // Extract data array to variables
    extract($data);
    
    // Include the view file
    $fullPath = __DIR__ . '/../views/' . $viewFile;
    if (file_exists($fullPath)) {
        include $fullPath;
    } else {
        echo "View file not found: $viewFile";
    }
}

/**
 * Debug function - only show in development
 * @param mixed $data
 * @param bool $die
 */
function debug($data, $die = false) {
    if (defined('DEBUG') && DEBUG === true) {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
        if ($die) die();
    }
}

/**
 * Log message to file
 * @param string $message
 * @param string $level
 */
function logMessage($message, $level = 'INFO') {
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] [$level] $message" . PHP_EOL;
    error_log($logMessage, 3, __DIR__ . '/../logs/app.log');
}
?>