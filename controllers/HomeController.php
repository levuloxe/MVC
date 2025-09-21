<?php
/**
 * Home Controller
 * Handle home page and default actions
 */

require_once 'controllers/BaseController.php';
require_once 'models/Job.php';
require_once 'models/Application.php';

class HomeController extends BaseController {
    private $jobModel;
    private $applicationModel;
    
    public function __construct() {
        parent::__construct();
        $this->jobModel = new Job();
        $this->applicationModel = new Application();
    }
    
    /**
     * Home page - redirect based on user role
     */
    public function index() {
        // If logged in, redirect to appropriate dashboard
        if (isLoggedIn()) {
            if (isAdmin()) {
                // Admin goes to admin dashboard (candidates list)
                $this->redirect('index.php?page=admin');
            } else {
                // Regular users go to jobs listing
                $this->redirect('index.php?page=jobs');
            }
            return;
        }
        
        // For non-logged in users, show welcome page
        $this->welcome();
    }
    
    /**
     * Welcome page for non-logged in users
     */
    public function welcome() {
        $this->setTitle('ยินดีต้อนรับสู่ระบบสมัครงาน Job Fair');
        
        // Get some statistics for homepage
        $stats = $this->getHomePageStats();
        
        // Get recent/featured jobs (open jobs only)
        $featuredJobs = $this->jobModel->getOpenJobs('deadline');
        $featuredJobs = array_slice($featuredJobs, 0, 6); // Show top 6 jobs
        
        $this->render('home/index', [
            'stats' => $stats,
            'featured_jobs' => $featuredJobs,
            'show_auth_buttons' => true
        ]);
    }
    
    /**
     * About page
     */
    public function about() {
        $this->setTitle('เกี่ยวกับระบบ');
        $this->addBreadcrumb('หน้าแรก', 'index.php');
        $this->addBreadcrumb('เกี่ยวกับระบบ');
        
        $this->render('home/about', [
            'app_info' => [
                'name' => APP_NAME,
                'version' => APP_VERSION,
                'description' => 'ระบบรับสมัครงานสำหรับงาน Job Fair ของภาควิชาวิทยาการคอมพิวเตอร์'
            ]
        ]);
    }
    
    /**
     * Contact page
     */
    public function contact() {
        $this->setTitle('ติดต่อเรา');
        $this->addBreadcrumb('หน้าแรก', 'index.php');
        $this->addBreadcrumb('ติดต่อเรา');
        
        // Handle contact form submission
        if ($this->isPost()) {
            $this->processContactForm();
            return;
        }
        
        $this->render('home/contact', [
            'csrf_token' => generateCSRFToken()
        ]);
    }
    
    /**
     * Process contact form
     */
    private function processContactForm() {
        if (!$this->validateCSRF()) {
            $this->redirect('index.php?page=home&action=contact', 'Invalid request', 'error');
            return;
        }
        
        $data = $this->getPost();
        
        // Validate contact form data
        $errors = [];
        
        if (empty($data['name'])) {
            $errors[] = 'กรุณากรอกชื่อ';
        }
        
        if (empty($data['email'])) {
            $errors[] = 'กรุณากรอกอีเมล';
        } elseif (!validateEmail($data['email'])) {
            $errors[] = 'รูปแบบอีเมลไม่ถูกต้อง';
        }
        
        if (empty($data['subject'])) {
            $errors[] = 'กรุณากรอกหัวข้อ';
        }
        
        if (empty($data['message'])) {
            $errors[] = 'กรุณากรอกข้อความ';
        }
        
        if (!empty($errors)) {
            $this->render('home/contact', [
                'errors' => $errors,
                'data' => $data,
                'csrf_token' => generateCSRFToken()
            ]);
            return;
        }
        
        // In a real application, you would send email here
        // For now, just log the message
        logMessage("Contact form submitted: {$data['email']} - {$data['subject']}");
        
        $this->redirect('index.php?page=home&action=contact', 'ส่งข้อความเรียบร้อยแล้ว เราจะติดต่อกลับไปเร็วๆ นี้', 'success');
    }
    
    /**
     * FAQ page
     */
    public function faq() {
        $this->setTitle('คำถามที่พบบ่อย');
        $this->addBreadcrumb('หน้าแรก', 'index.php');
        $this->addBreadcrumb('คำถามที่พบบ่อย');
        
        $faqs = [
            [
                'question' => 'วิธีการสมัครงานในระบบ',
                'answer' => 'เข้าสู่ระบบ -> เลือกตำแหน่งงานที่ต้องการ -> กดปุ่มสมัคร'
            ],
            [
                'question' => 'สามารถสมัครงานกี่ตำแหน่งได้',
                'answer' => 'สามารถสมัครได้หลายตำแหน่ง แต่ละตำแหน่งสมัครได้เพียงครั้งเดียว'
            ],
            [
                'question' => 'วิธีตรวจสอบสถานะการสมัครงาน',
                'answer' => 'เข้าสู่ระบบแล้วดูในส่วน "ประวัติการสมัคร"'
            ],
            [
                'question' => 'หากลืมรหัสผ่านต้องทำอย่างไร',
                'answer' => 'ติดต่อผู้ดูแลระบบผ่านหน้าติดต่อเรา'
            ],
            [
                'question' => 'กำหนดเวลาในการสมัครงาน',
                'answer' => 'สามารถสมัครได้จนกว่าจะถึงวันที่ปิดรับสมัครของแต่ละตำแหน่ง'
            ]
        ];
        
        $this->render('home/faq', [
            'faqs' => $faqs
        ]);
    }
    
    /**
     * Dashboard for logged in users (redirect to appropriate page)
     */
    public function dashboard() {
        $this->requireLogin();
        
        if (isAdmin()) {
            $this->redirect('index.php?page=admin');
        } else {
            $this->redirect('index.php?page=jobs');
        }
    }
    
    /**
     * System status page (for debugging)
     */
    public function status() {
        if (!DEBUG) {
            $this->notFound();
            return;
        }
        
        $this->setTitle('System Status');
        
        $status = [
            'database' => testDatabaseConnection(),
            'session' => session_status() === PHP_SESSION_ACTIVE,
            'php_version' => PHP_VERSION,
            'memory_usage' => memory_get_usage(true),
            'server_time' => date('Y-m-d H:i:s'),
            'timezone' => date_default_timezone_get()
        ];
        
        $this->render('home/status', [
            'status' => $status,
            'config' => getAppConfig()
        ]);
    }
    
    /**
     * Get statistics for homepage
     * @return array
     */
    private function getHomePageStats() {
        try {
            $db = getDatabase();
            
            // Get job statistics
            $jobStats = $db->query("SELECT 
                COUNT(*) as total_jobs,
                COUNT(CASE WHEN status = 'เปิด' AND deadline >= CURDATE() THEN 1 END) as open_jobs
                FROM jobs")->fetch(PDO::FETCH_ASSOC);
            
            // Get company count
            $companyCount = $db->query("SELECT COUNT(DISTINCT company_id) as count FROM companies")->fetchColumn();
            
            // Get application statistics
            $appStats = $db->query("SELECT 
                COUNT(*) as total_applications,
                COUNT(DISTINCT candidate_id) as unique_candidates
                FROM applications")->fetch(PDO::FETCH_ASSOC);
            
            return [
                'total_jobs' => $jobStats['total_jobs'],
                'open_jobs' => $jobStats['open_jobs'],
                'companies' => $companyCount,
                'total_applications' => $appStats['total_applications'],
                'candidates' => $appStats['unique_candidates']
            ];
            
        } catch (Exception $e) {
            logMessage("Error getting homepage stats: " . $e->getMessage());
            return [
                'total_jobs' => 0,
                'open_jobs' => 0,
                'companies' => 0,
                'total_applications' => 0,
                'candidates' => 0
            ];
        }
    }
    
    /**
     * Privacy policy page
     */
    public function privacy() {
        $this->setTitle('นโยบายความเป็นส่วนตัว');
        $this->addBreadcrumb('หน้าแรก', 'index.php');
        $this->addBreadcrumb('นโยบายความเป็นส่วนตัว');
        
        $this->render('home/privacy');
    }
    
    /**
     * Terms of service page
     */
    public function terms() {
        $this->setTitle('ข้อกำหนดการใช้งาน');
        $this->addBreadcrumb('หน้าแรก', 'index.php');
        $this->addBreadcrumb('ข้อกำหนดการใช้งาน');
        
        $this->render('home/terms');
    }
    
    /**
     * API endpoint for statistics (AJAX)
     */
    public function api_stats() {
        $stats = $this->getHomePageStats();
        $this->jsonResponse($stats);
    }
}
?><?php
/**
 * Home Controller
 * Handle home page and default actions
 */

require_once 'controllers/BaseController.php';
require_once 'models/Job.php';
require_once 'models/Application.php';

class HomeController extends BaseController {
    private $jobModel;
    private $applicationModel;
    
    public function __construct() {
        parent::__construct();
        $this->jobModel = new Job();
        $this->applicationModel = new Application();
    }
    
    /**
     * Home page - redirect based on user role
     */
    public function index() {
        // If logged in, redirect to appropriate dashboard
        if (isLoggedIn()) {
            if (isAdmin()) {
                // Admin goes to admin dashboard (candidates list)
                $this->redirect('index.php?page=admin');
            } else {
                // Regular users go to jobs listing
                $this->redirect('index.php?page=jobs');
            }
            return;
        }
        
        // For non-logged in users, show welcome page
        $this->welcome();
    }
    
    /**
     * Welcome page for non-logged in users
     */
    public function welcome() {
        $this->setTitle('ยินดีต้อนรับสู่ระบบสมัครงาน Job Fair');
        
        // Get some statistics for homepage
        $stats = $this->getHomePageStats();
        
        // Get recent/featured jobs (open jobs only)
        $featuredJobs = $this->jobModel->getOpenJobs('deadline');
        $featuredJobs = array_slice($featuredJobs, 0, 6); // Show top 6 jobs
        
        $this->render('home/index', [
            'stats' => $stats,
            'featured_jobs' => $featuredJobs,
            'show_auth_buttons' => true
        ]);
    }
    
    /**
     * About page
     */
    public function about() {
        $this->setTitle('เกี่ยวกับระบบ');
        $this->addBreadcrumb('หน้าแรก', 'index.php');
        $this->addBreadcrumb('เกี่ยวกับระบบ');
        
        $this->render('home/about', [
            'app_info' => [
                'name' => APP_NAME,
                'version' => APP_VERSION,
                'description' => 'ระบบรับสมัครงานสำหรับงาน Job Fair ของภาควิชาวิทยาการคอมพิวเตอร์'
            ]
        ]);
    }
    
    /**
     * Contact page
     */
    public function contact() {
        $this->setTitle('ติดต่อเรา');
        $this->addBreadcrumb('หน้าแรก', 'index.php');
        $this->addBreadcrumb('ติดต่อเรา');
        
        // Handle contact form submission
        if ($this->isPost()) {
            $this->processContactForm();
            return;
        }
        
        $this->render('home/contact', [
            'csrf_token' => generateCSRFToken()
        ]);
    }
    
    /**
     * Process contact form
     */
    private function processContactForm() {
        if (!$this->validateCSRF()) {
            $this->redirect('index.php?page=home&action=contact', 'Invalid request', 'error');
            return;
        }
        
        $data = $this->getPost();
        
        // Validate contact form data
        $errors = [];
        
        if (empty($data['name'])) {
            $errors[] = 'กรุณากรอกชื่อ';
        }
        
        if (empty($data['email'])) {
            $errors[] = 'กรุณากรอกอีเมล';
        } elseif (!validateEmail($data['email'])) {
            $errors[] = 'รูปแบบอีเมลไม่ถูกต้อง';
        }
        
        if (empty($data['subject'])) {
            $errors[] = 'กรุณากรอกหัวข้อ';
        }
        
        if (empty($data['message'])) {
            $errors[] = 'กรุณากรอกข้อความ';
        }
        
        if (!empty($errors)) {
            $this->render('home/contact', [
                'errors' => $errors,
                'data' => $data,
                'csrf_token' => generateCSRFToken()
            ]);
            return;
        }
        
        // In a real application, you would send email here
        // For now, just log the message
        logMessage("Contact form submitted: {$data['email']} - {$data['subject']}");
        
        $this->redirect('index.php?page=home&action=contact', 'ส่งข้อความเรียบร้อยแล้ว เราจะติดต่อกลับไปเร็วๆ นี้', 'success');
    }
    
    /**
     * FAQ page
     */
    public function faq() {
        $this->setTitle('คำถามที่พบบ่อย');
        $this->addBreadcrumb('หน้าแรก', 'index.php');
        $this->addBreadcrumb('คำถามที่พบบ่อย');
        
        $faqs = [
            [
                'question' => 'วิธีการสมัครงานในระบบ',
                'answer' => 'เข้าสู่ระบบ -> เลือกตำแหน่งงานที่ต้องการ -> กดปุ่มสมัคร'
            ],
            [
                'question' => 'สามารถสมัครงานกี่ตำแหน่งได้',
                'answer' => 'สามารถสมัครได้หลายตำแหน่ง แต่ละตำแหน่งสมัครได้เพียงครั้งเดียว'
            ],
            [
                'question' => 'วิธีตรวจสอบสถานะการสมัครงาน',
                'answer' => 'เข้าสู่ระบบแล้วดูในส่วน "ประวัติการสมัคร"'
            ],
            [
                'question' => 'หากลืมรหัสผ่านต้องทำอย่างไร',
                'answer' => 'ติดต่อผู้ดูแลระบบผ่านหน้าติดต่อเรา'
            ],
            [
                'question' => 'กำหนดเวลาในการสมัครงาน',
                'answer' => 'สามารถสมัครได้จนกว่าจะถึงวันที่ปิดรับสมัครของแต่ละตำแหน่ง'
            ]
        ];
        
        $this->render('home/faq', [
            'faqs' => $faqs
        ]);
    }
    
    /**
     * Dashboard for logged in users (redirect to appropriate page)
     */
    public function dashboard() {
        $this->requireLogin();
        
        if (isAdmin()) {
            $this->redirect('index.php?page=admin');
        } else {
            $this->redirect('index.php?page=jobs');
        }
    }
    
    /**
     * System status page (for debugging)
     */
    public function status() {
        if (!DEBUG) {
            $this->notFound();
            return;
        }
        
        $this->setTitle('System Status');
        
        $status = [
            'database' => testDatabaseConnection(),
            'session' => session_status() === PHP_SESSION_ACTIVE,
            'php_version' => PHP_VERSION,
            'memory_usage' => memory_get_usage(true),
            'server_time' => date('Y-m-d H:i:s'),
            'timezone' => date_default_timezone_get()
        ];
        
        $this->render('home/status', [
            'status' => $status,
            'config' => getAppConfig()
        ]);
    }
    
    /**
     * Get statistics for homepage
     * @return array
     */
    private function getHomePageStats() {
        try {
            $db = getDatabase();
            
            // Get job statistics
            $jobStats = $db->query("SELECT 
                COUNT(*) as total_jobs,
                COUNT(CASE WHEN status = 'เปิด' AND deadline >= CURDATE() THEN 1 END) as open_jobs
                FROM jobs")->fetch(PDO::FETCH_ASSOC);
            
            // Get company count
            $companyCount = $db->query("SELECT COUNT(DISTINCT company_id) as count FROM companies")->fetchColumn();
            
            // Get application statistics
            $appStats = $db->query("SELECT 
                COUNT(*) as total_applications,
                COUNT(DISTINCT candidate_id) as unique_candidates
                FROM applications")->fetch(PDO::FETCH_ASSOC);
            
            return [
                'total_jobs' => $jobStats['total_jobs'],
                'open_jobs' => $jobStats['open_jobs'],
                'companies' => $companyCount,
                'total_applications' => $appStats['total_applications'],
                'candidates' => $appStats['unique_candidates']
            ];
            
        } catch (Exception $e) {
            logMessage("Error getting homepage stats: " . $e->getMessage());
            return [
                'total_jobs' => 0,
                'open_jobs' => 0,
                'companies' => 0,
                'total_applications' => 0,
                'candidates' => 0
            ];
        }
    }
    
    /**
     * Privacy policy page
     */
    public function privacy() {
        $this->setTitle('นโยบายความเป็นส่วนตัว');
        $this->addBreadcrumb('หน้าแรก', 'index.php');
        $this->addBreadcrumb('นโยบายความเป็นส่วนตัว');
        
        $this->render('home/privacy');
    }
    
    /**
     * Terms of service page
     */
    public function terms() {
        $this->setTitle('ข้อกำหนดการใช้งาน');
        $this->addBreadcrumb('หน้าแรก', 'index.php');
        $this->addBreadcrumb('ข้อกำหนดการใช้งาน');
        
        $this->render('home/terms');
    }
    
    /**
     * API endpoint for statistics (AJAX)
     */
    public function api_stats() {
        $stats = $this->getHomePageStats();
        $this->jsonResponse($stats);
    }
}
?>