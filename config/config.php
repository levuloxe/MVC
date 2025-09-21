<?php
/**
 * Application Configuration Settings
 * Job Fair MVC System
 */

// Prevent direct access
if (!defined('ROOT_PATH')) {
    die('Direct access not allowed.');
}

// Application Settings
define('APP_NAME', 'Job Fair MVC System');
define('APP_VERSION', '1.0.0');
define('APP_URL', getBaseUrl());

// Database Settings (can override database.php settings)
define('DB_HOST', 'localhost');
define('DB_NAME', 'job_fair_mvc');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Security Settings
define('PASSWORD_MIN_LENGTH', 6);
define('SESSION_LIFETIME', 7200); // 2 hours in seconds
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_ATTEMPT_TIMEOUT', 900); // 15 minutes

// Pagination Settings
define('RECORDS_PER_PAGE', 10);
define('MAX_RECORDS_PER_PAGE', 100);

// File Upload Settings (for future use)
define('UPLOAD_MAX_SIZE', 2048); // 2MB in KB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']);

// Email Settings (for future use)
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('FROM_EMAIL', 'noreply@jobfair.com');
define('FROM_NAME', 'Job Fair System');

// Timezone Settings
define('DEFAULT_TIMEZONE', 'Asia/Bangkok');
date_default_timezone_set(DEFAULT_TIMEZONE);

// Error Reporting
if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Session Configuration
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
ini_set('session.use_strict_mode', 1);

// Application Routes/Pages Configuration
$appRoutes = [
    'home' => [
        'title' => 'หน้าแรก',
        'controller' => 'HomeController',
        'public' => true
    ],
    'auth' => [
        'title' => 'ระบบล็อกอิน',
        'controller' => 'AuthController', 
        'public' => true
    ],
    'jobs' => [
        'title' => 'ตำแหน่งงาน',
        'controller' => 'JobController',
        'public' => true
    ],
    'candidates' => [
        'title' => 'ผู้สมัคร',
        'controller' => 'CandidateController',
        'require_login' => true
    ],
    'admin' => [
        'title' => 'ระบบจัดการ',
        'controller' => 'AdminController',
        'require_admin' => true
    ]
];

// Status Options
$jobStatus = ['เปิด', 'ปิด'];
$applicationStatus = ['รอพิจารณา', 'อนุมัติ', 'ไม่อนุมัติ'];

// Helper function to get app config
function getAppConfig($key = null) {
    global $appRoutes;
    
    $config = [
        'name' => APP_NAME,
        'version' => APP_VERSION,
        'url' => APP_URL,
        'routes' => $appRoutes,
        'timezone' => DEFAULT_TIMEZONE,
        'debug' => DEBUG
    ];
    
    if ($key) {
        return $config[$key] ?? null;
    }
    
    return $config;
}

// Helper function to get route config
function getRouteConfig($route) {
    global $appRoutes;
    return $appRoutes[$route] ?? null;
}

// Initialize application
function initializeApp() {
    // Set timezone
    date_default_timezone_set(DEFAULT_TIMEZONE);
    
    // Start session if not started
    startSession();
    
    // Set session timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        session_unset();
        session_destroy();
        startSession();
    }
    $_SESSION['last_activity'] = time();
    
    // Log application start (in debug mode)
    if (DEBUG) {
        logMessage("Application initialized - " . date('Y-m-d H:i:s'));
    }
}

// Call initialization
initializeApp();

// Application constants for views
define('SITE_TITLE', APP_NAME);
define('CURRENT_YEAR', date('Y'));
define('THAI_MONTHS', [
    1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
    5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
    9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
]);

// Debug information (only in debug mode)
if (DEBUG && isset($_GET['debug']) && $_GET['debug'] === 'config') {
    echo '<h3>🔧 Application Configuration</h3>';
    echo '<pre>';
    print_r(getAppConfig());
    echo '</pre>';
    exit();
}
?><?php
/**
 * Application Configuration Settings
 * Job Fair MVC System
 */

// Prevent direct access
if (!defined('ROOT_PATH')) {
    die('Direct access not allowed.');
}

// Application Settings
define('APP_NAME', 'Job Fair MVC System');
define('APP_VERSION', '1.0.0');
define('APP_URL', getBaseUrl());

// Database Settings (can override database.php settings)
define('DB_HOST', 'localhost');
define('DB_NAME', 'job_fair_mvc');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Security Settings
define('PASSWORD_MIN_LENGTH', 6);
define('SESSION_LIFETIME', 7200); // 2 hours in seconds
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_ATTEMPT_TIMEOUT', 900); // 15 minutes

// Pagination Settings
define('RECORDS_PER_PAGE', 10);
define('MAX_RECORDS_PER_PAGE', 100);

// File Upload Settings (for future use)
define('UPLOAD_MAX_SIZE', 2048); // 2MB in KB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']);

// Email Settings (for future use)
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('FROM_EMAIL', 'noreply@jobfair.com');
define('FROM_NAME', 'Job Fair System');

// Timezone Settings
define('DEFAULT_TIMEZONE', 'Asia/Bangkok');
date_default_timezone_set(DEFAULT_TIMEZONE);

// Error Reporting
if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Session Configuration
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
ini_set('session.use_strict_mode', 1);

// Application Routes/Pages Configuration
$appRoutes = [
    'home' => [
        'title' => 'หน้าแรก',
        'controller' => 'HomeController',
        'public' => true
    ],
    'auth' => [
        'title' => 'ระบบล็อกอิน',
        'controller' => 'AuthController', 
        'public' => true
    ],
    'jobs' => [
        'title' => 'ตำแหน่งงาน',
        'controller' => 'JobController',
        'public' => true
    ],
    'candidates' => [
        'title' => 'ผู้สมัคร',
        'controller' => 'CandidateController',
        'require_login' => true
    ],
    'admin' => [
        'title' => 'ระบบจัดการ',
        'controller' => 'AdminController',
        'require_admin' => true
    ]
];

// Status Options
$jobStatus = ['เปิด', 'ปิด'];
$applicationStatus = ['รอพิจารณา', 'อนุมัติ', 'ไม่อนุมัติ'];

// Helper function to get app config
function getAppConfig($key = null) {
    global $appRoutes;
    
    $config = [
        'name' => APP_NAME,
        'version' => APP_VERSION,
        'url' => APP_URL,
        'routes' => $appRoutes,
        'timezone' => DEFAULT_TIMEZONE,
        'debug' => DEBUG
    ];
    
    if ($key) {
        return $config[$key] ?? null;
    }
    
    return $config;
}

// Helper function to get route config
function getRouteConfig($route) {
    global $appRoutes;
    return $appRoutes[$route] ?? null;
}

// Initialize application
function initializeApp() {
    // Set timezone
    date_default_timezone_set(DEFAULT_TIMEZONE);
    
    // Start session if not started
    startSession();
    
    // Set session timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        session_unset();
        session_destroy();
        startSession();
    }
    $_SESSION['last_activity'] = time();
    
    // Log application start (in debug mode)
    if (DEBUG) {
        logMessage("Application initialized - " . date('Y-m-d H:i:s'));
    }
}

// Call initialization
initializeApp();

// Application constants for views
define('SITE_TITLE', APP_NAME);
define('CURRENT_YEAR', date('Y'));
define('THAI_MONTHS', [
    1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
    5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
    9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
]);

// Debug information (only in debug mode)
if (DEBUG && isset($_GET['debug']) && $_GET['debug'] === 'config') {
    echo '<h3>🔧 Application Configuration</h3>';
    echo '<pre>';
    print_r(getAppConfig());
    echo '</pre>';
    exit();
}
?>