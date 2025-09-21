<?php
<?php
/**
 * Security Utility Functions
 * Job Fair MVC System - Security and validation functions
 */

// ===== CSRF PROTECTION =====

/**
 * Generate CSRF token
 * @return string CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token
 * @param string $token Token to validate
 * @return bool Valid status
 */
function validateCSRFToken($token) {
    if (!isset($_SESSION['csrf_token']) || !$token) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get CSRF token HTML input
 * @return string HTML input field
 */
function getCSRFTokenInput() {
    $token = generateCSRFToken();
    return "<input type='hidden' name='csrf_token' value='{$token}' />";
}

/**
 * Get CSRF token meta tag
 * @return string HTML meta tag
 */
function getCSRFTokenMeta() {
    $token = generateCSRFToken();
    return "<meta name='csrf-token' content='{$token}' />";
}

/**
 * Refresh CSRF token (for AJAX requests)
 * @return string New token
 */
function refreshCSRFToken() {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

// ===== PASSWORD SECURITY =====

/**
 * Hash password securely
 * @param string $password Plain password
 * @return string Hashed password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 * @param string $password Plain password
 * @param string $hash Hashed password
 * @return bool Match status
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Validate password strength
 * @param string $password Password to validate
 * @return array Validation result with errors
 */
function validatePasswordStrength($password) {
    $errors = [];
    
    // Length check
    if (strlen($password) < 8) {
        $errors[] = 'รหัสผ่านต้องมีความยาวอย่างน้อย 8 ตัวอักษร';
    }
    
    // Contains uppercase
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'รหัสผ่านต้องมีตัวอักษรพิมพ์ใหญ่อย่างน้อย 1 ตัว';
    }
    
    // Contains lowercase
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'รหัสผ่านต้องมีตัวอักษรพิมพ์เล็กอย่างน้อย 1 ตัว';
    }
    
    // Contains number
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'รหัสผ่านต้องมีตัวเลขอย่างน้อย 1 ตัว';
    }
    
    // Contains special character
    if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
        $errors[] = 'รหัสผ่านต้องมีอักขระพิเศษอย่างน้อย 1 ตัว (!@#$%^&*)';
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors,
        'strength' => calculatePasswordStrength($password)
    ];
}

/**
 * Calculate password strength score
 * @param string $password Password to evaluate
 * @return array Strength details
 */
function calculatePasswordStrength($password) {
    $score = 0;
    $feedback = [];
    
    // Length scoring
    $length = strlen($password);
    if ($length >= 8) $score += 25;
    if ($length >= 12) $score += 25;
    if ($length >= 16) $score += 10;
    
    // Character variety scoring
    if (preg_match('/[a-z]/', $password)) $score += 10;
    if (preg_match('/[A-Z]/', $password)) $score += 10;
    if (preg_match('/[0-9]/', $password)) $score += 10;
    if (preg_match('/[^a-zA-Z0-9]/', $password)) $score += 10;
    
    // Determine strength level
    if ($score >= 80) {
        $level = 'very_strong';
        $label = 'แกร่งมาก';
        $color = '#28a745';
    } elseif ($score >= 60) {
        $level = 'strong';
        $label = 'แกร่ง';
        $color = '#17a2b8';
    } elseif ($score >= 40) {
        $level = 'medium';
        $label = 'ปานกลาง';
        $color = '#ffc107';
    } elseif ($score >= 20) {
        $level = 'weak';
        $label = 'อ่อน';
        $color = '#fd7e14';
    } else {
        $level = 'very_weak';
        $label = 'อ่อนมาก';
        $color = '#dc3545';
    }
    
    return [
        'score' => $score,
        'level' => $level,
        'label' => $label,
        'color' => $color,
        'percentage' => min(100, $score)
    ];
}

/**
 * Generate secure random password
 * @param int $length Password length
 * @param bool $includeSymbols Include symbols
 * @return string Generated password
 */
function generateSecurePassword($length = 12, $includeSymbols = true) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    if ($includeSymbols) {
        $chars .= '!@#$%^&*()_+-=[]{}|;:,.<>?';
    }
    
    $password = '';
    $charsLength = strlen($chars);
    
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, $charsLength - 1)];
    }
    
    return $password;
}

// ===== INPUT SANITIZATION =====

/**
 * Sanitize input data
 * @param mixed $data Input data
 * @param string $type Data type (string, email, int, float, html)
 * @return mixed Sanitized data
 */
function sanitizeInput($data, $type = 'string') {
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $data[$key] = sanitizeInput($value, $type);
        }
        return $data;
    }
    
    // Trim whitespace
    $data = trim($data);
    
    switch ($type) {
        case 'email':
            return filter_var($data, FILTER_SANITIZE_EMAIL);
            
        case 'int':
            return (int) filter_var($data, FILTER_SANITIZE_NUMBER_INT);
            
        case 'float':
            return (float) filter_var($data, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            
        case 'url':
            return filter_var($data, FILTER_SANITIZE_URL);
            
        case 'html':
            // Allow basic HTML tags
            return strip_tags($data, '<p><br><strong><em><u><a><ul><ol><li>');
            
        case 'filename':
            // Remove dangerous characters from filename
            return preg_replace('/[^a-zA-Z0-9._-]/', '', $data);
            
        case 'phone':
            // Keep only numbers, spaces, hyphens, parentheses, plus
            return preg_replace('/[^0-9\s\-\(\)\+]/', '', $data);
            
        case 'string':
        default:
            // Basic XSS protection
            return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Validate input data
 * @param mixed $data Input data
 * @param string $type Validation type
 * @param array $options Additional options
 * @return array Validation result
 */
function validateInput($data, $type, $options = []) {
    $errors = [];
    
    // Required check
    if (isset($options['required']) && $options['required'] && empty($data)) {
        $errors[] = 'ข้อมูลนี้จำเป็นต้องกรอก';
        return ['valid' => false, 'errors' => $errors];
    }
    
    // Skip validation if empty and not required
    if (empty($data) && (!isset($options['required']) || !$options['required'])) {
        return ['valid' => true, 'errors' => []];
    }
    
    switch ($type) {
        case 'email':
            if (!filter_var($data, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'รูปแบบอีเมลไม่ถูกต้อง';
            }
            break;
            
        case 'phone':
            if (!preg_match('/^[\+]?[0-9\s\-\(\)]{8,15}$/', $data)) {
                $errors[] = 'รูปแบบเบอร์โทรศัพท์ไม่ถูกต้อง';
            }
            break;
            
        case 'url':
            if (!filter_var($data, FILTER_VALIDATE_URL)) {
                $errors[] = 'รูปแบบ URL ไม่ถูกต้อง';
            }
            break;
            
        case 'date':
            $date = DateTime::createFromFormat('Y-m-d', $data);
            if (!$date || $date->format('Y-m-d') !== $data) {
                $errors[] = 'รูปแบบวันที่ไม่ถูกต้อง';
            }
            break;
            
        case 'numeric':
            if (!is_numeric($data)) {
                $errors[] = 'ข้อมูลต้องเป็นตัวเลข';
            }
            break;
            
        case 'int':
            if (!filter_var($data, FILTER_VALIDATE_INT)) {
                $errors[] = 'ข้อมูลต้องเป็นจำนวนเต็ม';
            }
            break;
            
        case 'string':
            // Length validation
            if (isset($options['min_length']) && strlen($data) < $options['min_length']) {
                $errors[] = "ข้อมูลต้องมีความยาวอย่างน้อย {$options['min_length']} ตัวอักษร";
            }
            if (isset($options['max_length']) && strlen($data) > $options['max_length']) {
                $errors[] = "ข้อมูลต้องมีความยาวไม่เกิน {$options['max_length']} ตัวอักษร";
            }
            break;
    }
    
    // Range validation for numbers
    if (in_array($type, ['int', 'numeric']) && is_numeric($data)) {
        if (isset($options['min']) && $data < $options['min']) {
            $errors[] = "ค่าต้องไม่น้อยกว่า {$options['min']}";
        }
        if (isset($options['max']) && $data > $options['max']) {
            $errors[] = "ค่าต้องไม่มากกว่า {$options['max']}";
        }
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors
    ];
}

// ===== XSS PROTECTION =====

/**
 * Escape output for HTML display
 * @param string $data Data to escape
 * @return string Escaped data
 */
function escapeHtml($data) {
    if (is_array($data)) {
        return array_map('escapeHtml', $data);
    }
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Escape output for HTML attributes
 * @param string $data Data to escape
 * @return string Escaped data
 */
function escapeAttr($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Escape output for JavaScript
 * @param string $data Data to escape
 * @return string Escaped data
 */
function escapeJs($data) {
    return json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

/**
 * Clean HTML content (allow safe tags only)
 * @param string $html HTML content
 * @return string Cleaned HTML
 */
function cleanHtml($html) {
    // Allowed tags for job descriptions, etc.
    $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><a><h1><h2><h3><h4><h5><h6>';
    return strip_tags($html, $allowedTags);
}

// ===== FILE UPLOAD SECURITY =====

/**
 * Validate uploaded file
 * @param array $file $_FILES array element
 * @param array $options Validation options
 * @return array Validation result
 */
function validateUploadedFile($file, $options = []) {
    $errors = [];
    
    // Check if file was uploaded
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'ไฟล์ไม่ถูกอัพโหลดหรือเกิดข้อผิดพลาด';
        return ['valid' => false, 'errors' => $errors];
    }
    
    // File size validation
    $maxSize = $options['max_size'] ?? (5 * 1024 * 1024); // 5MB default
    if ($file['size'] > $maxSize) {
        $errors[] = 'ขนาดไฟล์เกินกำหนด (สูงสุด ' . formatFileSize($maxSize) . ')';
    }
    
    // File type validation
    if (isset($options['allowed_types'])) {
        $allowedTypes = $options['allowed_types'];
        $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($fileType, $allowedTypes)) {
            $errors[] = 'ประเภทไฟล์ไม่ถูกต้อง (อนุญาต: ' . implode(', ', $allowedTypes) . ')';
        }
    }
    
    // MIME type validation
    if (isset($options['allowed_mimes'])) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $options['allowed_mimes'])) {
            $errors[] = 'ประเภทไฟล์ไม่ถูกต้อง';
        }
    }
    
    // Image validation
    if (isset($options['is_image']) && $options['is_image']) {
        $imageInfo = getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            $errors[] = 'ไฟล์ไม่ใช่รูปภาพที่ถูกต้อง';
        } else {
            // Image dimensions
            if (isset($options['max_width']) && $imageInfo[0] > $options['max_width']) {
                $errors[] = "ความกว้างของรูปภาพต้องไม่เกิน {$options['max_width']} พิกเซล";
            }
            if (isset($options['max_height']) && $imageInfo[1] > $options['max_height']) {
                $errors[] = "ความสูงของรูปภาพต้องไม่เกิน {$options['max_height']} พิกเซล";
            }
        }
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors
    ];
}

/**
 * Generate secure filename
 * @param string $originalName Original filename
 * @return string Secure filename
 */
function generateSecureFilename($originalName) {
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $filename = pathinfo($originalName, PATHINFO_FILENAME);
    
    // Sanitize filename
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
    $filename = preg_replace('/_+/', '_', $filename); // Remove multiple underscores
    $filename = trim($filename, '_');
    
    // Add timestamp and random string
    $timestamp = date('Ymd_His');
    $random = bin2hex(random_bytes(4));
    
    return "{$filename}_{$timestamp}_{$random}.{$extension}";
}

// ===== SESSION SECURITY =====

/**
 * Start secure session
 */
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        // Set secure session parameters
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
        ini_set('session.use_strict_mode', 1);
        
        session_start();
        
        // Regenerate session ID periodically
        if (!isset($_SESSION['last_regeneration'])) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        } elseif (time() - $_SESSION['last_regeneration'] > 1800) { // 30 minutes
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }
}

/**
 * Check if user is logged in
 * @return bool Login status
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check user role
 * @param string $role Required role
 * @return bool Role match status
 */
function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

/**
 * Check user permission
 * @param string $permission Required permission
 * @return bool Permission status
 */
function hasPermission($permission) {
    if (!isLoggedIn()) return false;
    
    // Admin has all permissions
    if (hasRole('admin')) return true;
    
    // Define role permissions
    $permissions = [
        'employer' => ['create_job', 'edit_job', 'delete_job', 'view_applications'],
        'user' => ['apply_job', 'view_jobs', 'edit_profile']
    ];
    
    $userRole = $_SESSION['user_role'] ?? 'user';
    return in_array($permission, $permissions[$userRole] ?? []);
}

/**
 * Logout user securely
 */
function logoutUser() {
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION = [];
        session_destroy();
        
        // Delete session cookie
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
    }
}

// ===== RATE LIMITING =====

/**
 * Check rate limit
 * @param string $key Rate limit key (e.g., IP, user_id)
 * @param int $limit Request limit
 * @param int $timeWindow Time window in seconds
 * @return bool Within limit status
 */
function checkRateLimit($key, $limit = 60, $timeWindow = 3600) {
    if (!isset($_SESSION['rate_limits'])) {
        $_SESSION['rate_limits'] = [];
    }
    
    $now = time();
    $rateLimitKey = "rate_limit_{$key}";
    
    // Clean old entries
    if (isset($_SESSION['rate_limits'][$rateLimitKey])) {
        $_SESSION['rate_limits'][$rateLimitKey] = array_filter(
            $_SESSION['rate_limits'][$rateLimitKey],
            function($timestamp) use ($now, $timeWindow) {
                return ($now - $timestamp) < $timeWindow;
            }
        );
    } else {
        $_SESSION['rate_limits'][$rateLimitKey] = [];
    }
    
    // Check if within limit
    if (count($_SESSION['rate_limits'][$rateLimitKey]) >= $limit) {
        return false;
    }
    
    // Add current request
    $_SESSION['rate_limits'][$rateLimitKey][] = $now;
    
    return true;
}

/**
 * Get remaining requests for rate limit
 * @param string $key Rate limit key
 * @param int $limit Request limit
 * @return int Remaining requests
 */
function getRemainingRequests($key, $limit = 60) {
    if (!isset($_SESSION['rate_limits'])) {
        return $limit;
    }
    
    $rateLimitKey = "rate_limit_{$key}";
    $currentRequests = count($_SESSION['rate_limits'][$rateLimitKey] ?? []);
    
    return max(0, $limit - $currentRequests);
}

// ===== IP AND USER AGENT VALIDATION =====

/**
 * Get client IP address
 * @return string Client IP
 */
function getClientIP() {
    $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
    
    foreach ($ipKeys as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            $ip = $_SERVER[$key];
            if (strpos($ip, ',') !== false) {
                $ip = explode(',', $ip)[0];
            }
            $ip = trim($ip);
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $ip;
            }
        }
    }
    
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Validate IP address
 * @param string $ip IP address
 * @return bool Valid status
 */
function isValidIP($ip) {
    return filter_var($ip, FILTER_VALIDATE_IP) !== false;
}

/**
 * Check if IP is blocked
 * @param string $ip IP address
 * @return bool Blocked status
 */
function isIPBlocked($ip) {
    // This could be extended to check against a database of blocked IPs
    $blockedIPs = [
        // Add known bad IPs here
    ];
    
    return in_array($ip, $blockedIPs);
}

// ===== UTILITY FUNCTIONS =====

/**
 * Format file size
 * @param int $bytes File size in bytes
 * @return string Formatted size
 */
function formatFileSize($bytes) {
    if ($bytes == 0) return '0 Bytes';
    
    $k = 1024;
    $sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
    $i = floor(log($bytes) / log($k));
    
    return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}

/**
 * Generate secure token
 * @param int $length Token length
 * @return string Secure token
 */
function generateSecureToken($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Generate UUID v4
 * @return string UUID
 */
function generateUUID() {
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // Version 4
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // Variant bits
    
    return sprintf('%08s-%04s-%04s-%04s-%12s',
        bin2hex(substr($data, 0, 4)),
        bin2hex(substr($data, 4, 2)),
        bin2hex(substr($data, 6, 2)),
        bin2hex(substr($data, 8, 2)),
        bin2hex(substr($data, 10, 6))
    );
}

/**
 * Log security event
 * @param string $event Event type
 * @param string $description Event description
 * @param string $level Severity level
 */
function logSecurityEvent($event, $description, $level = 'info') {
    $logEntry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'event' => $event,
        'description' => $description,
        'level' => $level,
        'ip' => getClientIP(),
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
        'user_id' => $_SESSION['user_id'] ?? null
    ];
    
    $logFile = __DIR__ . '/../logs/security.log';
    $logDir = dirname($logFile);
    
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    file_put_contents($logFile, json_encode($logEntry) . "\n", FILE_APPEND | LOCK_EX);
}

/**
 * Check if request is AJAX
 * @return bool AJAX status
 */
function isAjaxRequest() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Redirect securely
 * @param string $url Redirect URL
 * @param int $code HTTP status code
 */
function secureRedirect($url, $code = 302) {
    // Validate URL to prevent open redirect
    if (!filter_var($url, FILTER_VALIDATE_URL) && !preg_match('/^\/[^\/]/', $url)) {
        $url = '/';
    }
    
    header("Location: $url", true, $code);
    exit();
}

/**
 * Clean and validate redirect URL
 * @param string $url URL to validate
 * @param string $default Default URL if invalid
 * @return string Safe URL
 */
function validateRedirectURL($url, $default = '/') {
    // Allow only relative URLs starting with /
    if (preg_match('/^\/[^\/]/', $url)) {
        return $url;
    }
    
    return $default;
}
?>