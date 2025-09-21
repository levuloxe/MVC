<?php
<?php
/**
 * Application Constants
 * Job Fair MVC System - All constants in one place
 */

// Prevent direct access
if (!defined('ROOT_PATH')) {
    die('Direct access not permitted');
}

// =========================
// APPLICATION CONSTANTS
// =========================

define('APP_NAME', 'Job Fair MVC');
define('APP_VERSION', '1.0.0');
define('APP_DESCRIPTION', 'ระบบจัดการงาน Job Fair แบบ MVC');
define('APP_AUTHOR', 'Job Fair Team');
define('APP_URL', 'http://localhost/MVC');

// Environment
define('APP_ENV', 'development'); // development, production, testing
define('APP_DEBUG', true);
define('APP_TIMEZONE', 'Asia/Bangkok');

// =========================
// PATHS & DIRECTORIES
// =========================

define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('MODELS_PATH', ROOT_PATH . '/models');
define('CONTROLLERS_PATH', ROOT_PATH . '/controllers');

// Upload sub-directories
define('RESUME_UPLOAD_PATH', UPLOAD_PATH . '/resumes');
define('LOGO_UPLOAD_PATH', UPLOAD_PATH . '/logos');
define('PROFILE_UPLOAD_PATH', UPLOAD_PATH . '/profiles');
define('DOCUMENT_UPLOAD_PATH', UPLOAD_PATH . '/documents');

// =========================
// SECURITY SETTINGS
// =========================

define('SESSION_LIFETIME', 7200); // 2 hours in seconds
define('PASSWORD_MIN_LENGTH', 6);
define('PASSWORD_MAX_LENGTH', 50);
define('LOGIN_MAX_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 300); // 5 minutes

// CSRF Protection
define('CSRF_TOKEN_NAME', 'csrf_token');
define('CSRF_TOKEN_LIFETIME', 3600); // 1 hour

// File Upload Security
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('MAX_FILES_PER_UPLOAD', 5);

define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);
define('ALLOWED_DOCUMENT_TYPES', ['pdf', 'doc', 'docx', 'txt']);
define('ALLOWED_RESUME_TYPES', ['pdf', 'doc', 'docx']);

// =========================
// DATABASE SETTINGS
// =========================

define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATION', 'utf8mb4_unicode_ci');
define('DB_PREFIX', ''); // Table prefix if needed

// Connection settings
define('DB_TIMEOUT', 30);
define('DB_PERSISTENT', false);

// =========================
// PAGINATION SETTINGS
// =========================

define('DEFAULT_PAGE_SIZE', 10);
define('MAX_PAGE_SIZE', 100);

// Specific page sizes
define('JOBS_PER_PAGE', 12);
define('APPLICATIONS_PER_PAGE', 15);
define('USERS_PER_PAGE', 20);
define('COMPANIES_PER_PAGE', 15);

// =========================
// EMAIL SETTINGS
// =========================

define('EMAIL_FROM', 'noreply@jobfair.com');
define('EMAIL_FROM_NAME', APP_NAME);
define('EMAIL_ENABLED', false); // Set to true when email is configured

// SMTP Settings (when needed)
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_SECURE', 'tls'); // tls, ssl, or false

// =========================
// JOB RELATED CONSTANTS
// =========================

// Job Categories
define('JOB_CATEGORIES', [
    'IT' => 'เทคโนโลยีสารสนเทศ',
    'Engineering' => 'วิศวกรรม',
    'Marketing' => 'การตลาด',
    'Sales' => 'ขาย',
    'Finance' => 'การเงิน',
    'HR' => 'ทรัพยากรบุคคล',
    'Operations' => 'ปฏิบัติการ',
    'Customer Service' => 'บริการลูกค้า',
    'Design' => 'ออกแบบ',
    'Management' => 'บริหารจัดการ',
    'Healthcare' => 'สาธารณสุข',
    'Education' => 'การศึกษา',
    'Legal' => 'กฎหมาย',
    'Media' => 'สื่อและสิ่งพิมพ์',
    'Retail' => 'ค้าปลีก',
    'Manufacturing' => 'การผลิต',
    'Logistics' => 'โลจิสติกส์',
    'Tourism' => 'การท่องเที่ยว',
    'Food Service' => 'บริการอาหาร',
    'Other' => 'อื่นๆ'
]);

// Work Types
define('WORK_TYPES', [
    'full_time' => 'เต็มเวลา',
    'part_time' => 'ไม่เต็มเวลา',
    'contract' => 'สัญญาจ้าง',
    'freelance' => 'อิสระ',
    'internship' => 'ฝึกงาน',
    'temporary' => 'ชั่วคราว',
    'remote' => 'ทำงานจากไกล',
    'hybrid' => 'ผสมผสาน'
]);

// Experience Levels
define('EXPERIENCE_LEVELS', [
    'entry' => 'เริ่มต้น (0-1 ปี)',
    'junior' => 'น้อง (1-3 ปี)',
    'mid' => 'กลาง (3-5 ปี)',
    'senior' => 'อาวุโส (5-8 ปี)',
    'lead' => 'หัวหน้าทีม (8+ ปี)',
    'manager' => 'ผู้จัดการ',
    'director' => 'ผู้อำนวยการ',
    'executive' => 'ผู้บริหาร'
]);

// Education Levels
define('EDUCATION_LEVELS', [
    'high_school' => 'มัธยมศึกษา',
    'diploma' => 'ปวช./ปวส.',
    'bachelor' => 'ปริญญาตรี',
    'master' => 'ปริญญาโท',
    'phd' => 'ปริญญาเอก',
    'other' => 'อื่นๆ'
]);

// =========================
// STATUS CONSTANTS
// =========================

// Application Status
define('APPLICATION_STATUSES', [
    'pending' => 'รอพิจารณา',
    'reviewing' => 'กำลังพิจารณา',
    'shortlisted' => 'ผ่านการคัดเลือก',
    'interviewed' => 'ผ่านการสัมภาษณ์',
    'offered' => 'ได้รับข้อเสนอ',
    'accepted' => 'ได้รับการคัดเลือก',
    'rejected' => 'ไม่ผ่านการคัดเลือก',
    'withdrawn' => 'ถอนการสมัคร',
    'cancelled' => 'ยกเลิก'
]);

// Job Status
define('JOB_STATUSES', [
    'active' => 'เปิดรับสมัคร',
    'closed' => 'ปิดรับสมัคร',
    'filled' => 'ครบแล้ว',
    'cancelled' => 'ยกเลิก',
    'draft' => 'ร่าง'
]);

// User Roles
define('USER_ROLES', [
    'candidate' => 'ผู้สมัครงาน',
    'employer' => 'นายจ้าง',
    'admin' => 'ผู้ดูแลระบบ',
    'moderator' => 'ผู้ควบคุม'
]);

// User Status
define('USER_STATUSES', [
    'active' => 'ใช้งาน',
    'inactive' => 'ไม่ใช้งาน',
    'suspended' => 'ระงับ',
    'banned' => 'ถูกแบน'
]);

// =========================
// THAI PROVINCES
// =========================

define('THAI_PROVINCES', [
    'กรุงเทพมหานคร',
    'สมุทรปราการ',
    'นนทบุรี',
    'ปทุมธานี',
    'พระนครศรีอยุธยา',
    'อ่างทอง',
    'ลพบุรี',
    'สิงห์บุรี',
    'ชัยนาท',
    'สระบุรี',
    'ชลบุรี',
    'ระยอง',
    'จันทบุรี',
    'ตราด',
    'ฉะเชิงเทรา',
    'ปราจีนบุรี',
    'นครนายก',
    'สระแก้ว',
    'นครราชสีมา',
    'บุรีรัมย์',
    'สุรินทร์',
    'ศรีสะเกษ',
    'อุบลราชธานี',
    'ยโสธร',
    'ชัยภูมิ',
    'อำนาจเจริญ',
    'หนองบัวลำภู',
    'ขอนแก่น',
    'อุดรธานี',
    'เลย',
    'หนองคาย',
    'มหาสารคาม',
    'ร้อยเอ็ด',
    'กาฬสินธุ์',
    'สกลนคร',
    'นครพนม',
    'มุกดาหาร',
    'เชียงใหม่',
    'ลำพูน',
    'ลำปาง',
    'อุตรดิตถ์',
    'แพร่',
    'น่าน',
    'พะเยา',
    'เชียงราย',
    'แม่ฮ่องสอน',
    'นครสวรรค์',
    'อุทัยธานี',
    'กำแพงเพชร',
    'ตาก',
    'สุโขทัย',
    'พิษณุโลก',
    'พิจิตร',
    'เพชรบูรณ์',
    'ราชบุรี',
    'กาญจนบุรี',
    'สุพรรณบุรี',
    'นครปฐม',
    'สมุทรสาคร',
    'สมุทรสงคราม',
    'เพชรบุรี',
    'ประจวบคีรีขันธ์',
    'นครศรีธรรมราช',
    'กระบี่',
    'พังงา',
    'ภูเก็ต',
    'สุราษฎร์ธานี',
    'ระนอง',
    'ชุมพร',
    'สงขลา',
    'สตูล',
    'ตรัง',
    'พัทลุง',
    'ปัตตานี',
    'ยะลา',
    'นราธิวาส',
    'บึงกาฬ'
]);

// =========================
// SALARY RANGES
// =========================

define('SALARY_RANGES', [
    '0-15000' => 'ต่ำกว่า 15,000 บาท',
    '15000-25000' => '15,000 - 25,000 บาท',
    '25000-35000' => '25,000 - 35,000 บาท',
    '35000-50000' => '35,000 - 50,000 บาท',
    '50000-75000' => '50,000 - 75,000 บาท',
    '75000-100000' => '75,000 - 100,000 บาท',
    '100000-150000' => '100,000 - 150,000 บาท',
    '150000+' => 'มากกว่า 150,000 บาท',
    'negotiable' => 'ตามตกลง'
]);

// =========================
// DATE & TIME FORMATS
// =========================

define('DATE_FORMAT', 'd/m/Y');
define('DATETIME_FORMAT', 'd/m/Y H:i');
define('TIME_FORMAT', 'H:i');
define('MYSQL_DATE_FORMAT', 'Y-m-d');
define('MYSQL_DATETIME_FORMAT', 'Y-m-d H:i:s');

// =========================
// ERROR CODES
// =========================

define('ERROR_CODES', [
    'INVALID_LOGIN' => 1001,
    'ACCESS_DENIED' => 1002,
    'USER_NOT_FOUND' => 1003,
    'INVALID_TOKEN' => 1004,
    'SESSION_EXPIRED' => 1005,
    'FILE_UPLOAD_ERROR' => 2001,
    'FILE_SIZE_ERROR' => 2002,
    'FILE_TYPE_ERROR' => 2003,
    'DATABASE_ERROR' => 3001,
    'CONNECTION_ERROR' => 3002,
    'VALIDATION_ERROR' => 4001,
    'REQUIRED_FIELD' => 4002,
    'INVALID_FORMAT' => 4003
]);

// =========================
// NOTIFICATION TYPES
// =========================

define('NOTIFICATION_TYPES', [
    'application_received' => 'ได้รับใบสมัคร',
    'application_status_changed' => 'สถานะใบสมัครเปลี่ยนแปลง',
    'job_posted' => 'ประกาศงานใหม่',
    'job_expired' => 'งานหมดอายุ',
    'interview_scheduled' => 'นัดสัมภาษณ์',
    'system_maintenance' => 'บำรุงรักษาระบบ'
]);

// =========================
// CACHE SETTINGS
// =========================

define('CACHE_ENABLED', false);
define('CACHE_LIFETIME', 3600); // 1 hour
define('CACHE_PATH', ROOT_PATH . '/cache');

// Cache keys
define('CACHE_KEYS', [
    'jobs_list' => 'jobs_list_',
    'job_categories' => 'job_categories',
    'companies_list' => 'companies_list',
    'user_stats' => 'user_stats',
    'system_stats' => 'system_stats'
]);

// =========================
// API SETTINGS
// =========================

define('API_ENABLED', false);
define('API_VERSION', 'v1');
define('API_RATE_LIMIT', 100); // requests per hour
define('API_TOKEN_LIFETIME', 86400); // 24 hours

// =========================
// LOGGING SETTINGS
// =========================

define('LOG_ENABLED', APP_DEBUG);
define('LOG_PATH', ROOT_PATH . '/logs');
define('LOG_MAX_FILES', 30); // Keep logs for 30 days
define('LOG_MAX_SIZE', 10485760); // 10MB per log file

define('LOG_LEVELS', [
    'DEBUG' => 0,
    'INFO' => 1,
    'WARNING' => 2,
    'ERROR' => 3,
    'CRITICAL' => 4
]);

// =========================
// SOCIAL MEDIA SETTINGS
// =========================

define('SOCIAL_LOGIN_ENABLED', false);

// Social media URLs (for sharing)
define('SOCIAL_URLS', [
    'facebook' => 'https://facebook.com/jobfairmvc',
    'twitter' => 'https://twitter.com/jobfairmvc',
    'linkedin' => 'https://linkedin.com/company/jobfairmvc',
    'instagram' => 'https://instagram.com/jobfairmvc'
]);

// =========================
// FEATURE FLAGS
// =========================

define('FEATURES', [
    'user_registration' => true,
    'email_verification' => false,
    'social_login' => false,
    'file_upload' => true,
    'resume_upload' => true,
    'job_alerts' => false,
    'advanced_search' => true,
    'job_recommendations' => false,
    'company_profiles' => true,
    'rating_system' => false,
    'messaging_system' => false,
    'video_interviews' => false,
    'api_access' => false,
    'mobile_app' => false
]);

// =========================
// VALIDATION RULES
// =========================

define('VALIDATION_RULES', [
    'email' => '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
    'phone' => '/^[0-9\-\+\(\)\s]{8,15}$/',
    'thai_phone' => '/^(0[6-9][0-9]{8}|0[2-7][0-9]{7,8})$/',
    'password' => '/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*#?&]{6,}$/',
    'thai_id' => '/^[0-9]{13}$/',
    'url' => '/^https?:\/\/[^\s]+$/',
    'zip_code' => '/^[0-9]{5}$/'
]);

// =========================
// SYSTEM MESSAGES
// =========================

define('MESSAGES', [
    'success' => [
        'login' => 'เข้าสู่ระบบสำเร็จ',
        'logout' => 'ออกจากระบบสำเร็จ',
        'register' => 'สมัครสมาชิกสำเร็จ',
        'update' => 'อัปเดตข้อมูลสำเร็จ',
        'delete' => 'ลบข้อมูลสำเร็จ',
        'upload' => 'อัปโหลดไฟล์สำเร็จ',
        'apply' => 'สมัครงานสำเร็จ',
        'save' => 'บันทึกข้อมูลสำเร็จ'
    ],
    'error' => [
        'login_failed' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง',
        'access_denied' => 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้',
        'user_not_found' => 'ไม่พบผู้ใช้งานนี้',
        'invalid_data' => 'ข้อมูลไม่ถูกต้อง',
        'file_upload' => 'เกิดข้อผิดพลาดในการอัปโหลดไฟล์',
        'database_error' => 'เกิดข้อผิดพลาดในฐานข้อมูล',
        'session_expired' => 'เซสชันหมดอายุ กรุณาเข้าสู่ระบบใหม่',
        'already_applied' => 'คุณได้สมัครงานนี้ไปแล้ว'
    ],
    'warning' => [
        'require_login' => 'กรุณาเข้าสู่ระบบก่อน',
        'incomplete_profile' => 'กรุณากรอกข้อมูลโปรไฟล์ให้ครบถ้วน',
        'job_expired' => 'ตำแหน่งงานนี้หมดอายุแล้ว'
    ]
]);

// =========================
// DEFAULT VALUES
// =========================

define('DEFAULTS', [
    'pagination_size' => DEFAULT_PAGE_SIZE,
    'job_expiry_days' => 30,
    'resume_max_size' => MAX_FILE_SIZE,
    'session_timeout' => SESSION_LIFETIME,
    'search_results_limit' => 50
]);

// =========================
// Create necessary directories
// =========================

$directories = [
    UPLOAD_PATH,
    RESUME_UPLOAD_PATH,
    LOGO_UPLOAD_PATH,
    PROFILE_UPLOAD_PATH,
    DOCUMENT_UPLOAD_PATH
];

if (CACHE_ENABLED) {
    $directories[] = CACHE_PATH;
}

if (LOG_ENABLED) {
    $directories[] = LOG_PATH;
}

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        
        // Add .htaccess for sensitive directories
        if (in_array($dir, [RESUME_UPLOAD_PATH, DOCUMENT_UPLOAD_PATH])) {
            file_put_contents($dir . '/.htaccess', "Order Deny,Allow\nDeny from all\n");
        }
    }
}

// =========================
// HELPER FUNCTIONS FOR CONSTANTS
// =========================

/**
 * Get job categories as options
 * @return array
 */
function getJobCategoryOptions() {
    return JOB_CATEGORIES;
}

/**
 * Get work types as options
 * @return array
 */
function getWorkTypeOptions() {
    return WORK_TYPES;
}

/**
 * Get provinces as options
 * @return array
 */
function getProvinceOptions() {
    $options = [];
    foreach (THAI_PROVINCES as $province) {
        $options[$province] = $province;
    }
    return $options;
}

/**
 * Check if feature is enabled
 * @param string $feature
 * @return bool
 */
function isFeatureEnabled($feature) {
    return FEATURES[$feature] ?? false;
}

/**
 * Get application status label
 * @param string $status
 * @return string
 */
function getApplicationStatusLabel($status) {
    return APPLICATION_STATUSES[$status] ?? $status;
}

/**
 * Get job status label
 * @param string $status
 * @return string
 */
function getJobStatusLabel($status) {
    return JOB_STATUSES[$status] ?? $status;
}

/**
 * Get user role label
 * @param string $role
 * @return string
 */
function getUserRoleLabel($role) {
    return USER_ROLES[$role] ?? $role;
}
?>