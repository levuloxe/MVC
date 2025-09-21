<?php
<?php
/**
 * Application Configuration
 * Main application settings and constants
 */

// Define APP_ROOT if not already defined
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(dirname(__FILE__)));
}

// =========================
// APPLICATION SETTINGS
// =========================

define('APP_NAME', 'JobPortal');
define('APP_VERSION', '1.0.0');
define('APP_DESCRIPTION', 'ระบบจัดการหางานออนไลน์');
define('APP_URL', 'http://localhost/MVC');
define('APP_ENV', 'development'); // development, production
define('APP_DEBUG', true);
define('APP_TIMEZONE', 'Asia/Bangkok');

date_default_timezone_set(APP_TIMEZONE);

// =========================
// DATABASE SETTINGS
// =========================

define('DB_HOST', 'localhost');
define('DB_NAME', 'job_portal');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_CHARSET', 'utf8mb4');

// =========================
// SECURITY SETTINGS
// =========================

define('SESSION_LIFETIME', 7200); // 2 hours
define('PASSWORD_MIN_LENGTH', 6);
define('MAX_FILE_SIZE', 5242880); // 5MB

// =========================
// PATHS
// =========================

define('UPLOAD_PATH', APP_ROOT . '/uploads');
define('RESUME_UPLOAD_PATH', UPLOAD_PATH . '/resumes');
define('COMPANY_LOGO_PATH', UPLOAD_PATH . '/logos');
define('PROFILE_PHOTO_PATH', UPLOAD_PATH . '/profiles');

// Create directories if they don't exist
$dirs = [UPLOAD_PATH, RESUME_UPLOAD_PATH, COMPANY_LOGO_PATH, PROFILE_PHOTO_PATH];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// =========================
// FEATURES
// =========================

define('FEATURES', [
    'user_registration' => true,
    'email_notifications' => false,
    'file_uploads' => true,
    'admin_dashboard' => true
]);

// =========================
// PAGINATION
// =========================

define('DEFAULT_PAGE_SIZE', 10);
define('JOBS_PER_PAGE', 12);
define('APPLICATIONS_PER_PAGE', 15);

// =========================
// JOB CATEGORIES
// =========================

define('JOB_CATEGORIES', [
    'IT' => 'เทคโนโลยีสารสนเทศ',
    'Marketing' => 'การตลาด',
    'Sales' => 'ขาย',
    'HR' => 'ทรัพยากรบุคคล',
    'Finance' => 'การเงิน',
    'Engineering' => 'วิศวกรรม',
    'Design' => 'ออกแบบ',
    'Other' => 'อื่นๆ'
]);

define('WORK_TYPES', [
    'full_time' => 'เต็มเวลา',
    'part_time' => 'ไม่เต็มเวลา',
    'contract' => 'สัญญาจ้าง',
    'freelance' => 'อิสระ',
    'internship' => 'ฝึกงาน'
]);

// =========================
// STATUS
// =========================

define('APPLICATION_STATUSES', [
    'pending' => 'รอพิจารณา',
    'reviewing' => 'กำลังพิจารณา',
    'accepted' => 'ได้รับการคัดเลือก',
    'rejected' => 'ไม่ผ่านการคัดเลือก'
]);

// =========================
// ERROR HANDLING
// =========================

if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// =========================
// HELPER FUNCTIONS
// =========================

function isFeatureEnabled($feature) {
    return FEATURES[$feature] ?? false;
}

function getAppConfig($key = null) {
    $config = [
        'name' => APP_NAME,
        'version' => APP_VERSION,
        'url' => APP_URL,
        'env' => APP_ENV,
        'debug' => APP_DEBUG
    ];
    
    return $key ? ($config[$key] ?? null) : $config;
}
?>