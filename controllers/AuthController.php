<?php
/**
 * Authentication Controller
 * Handle login, logout, and authentication
 */

require_once 'controllers/BaseController.php';
require_once 'models/Candidate.php';

class AuthController extends BaseController {
    private $candidateModel;
    
    public function __construct() {
        parent::__construct();
        $this->candidateModel = new Candidate();
    }
    
    /**
     * Default action - redirect to login
     */
    public function index() {
        $this->login();
    }
    
    /**
     * Show login form
     */
    public function login() {
        // Redirect if already logged in
        if (isLoggedIn()) {
            if (isAdmin()) {
                $this->redirect('index.php?page=admin');
            } else {
                $this->redirect('index.php?page=jobs');
            }
            return;
        }
        
        $this->setTitle('เข้าสู่ระบบ');
        
        // Handle login form submission
        if ($this->isPost()) {
            $this->processLogin();
            return;
        }
        
        // Show login form
        $this->render('auth/login', [
            'csrf_token' => generateCSRFToken()
        ]);
    }
    
    /**
     * Process login form
     */
    private function processLogin() {
        // Validate CSRF token
        if (!$this->validateCSRF()) {
            $this->redirect('index.php?page=auth&action=login', 'Invalid request', 'error');
            return;
        }
        
        $email = $this->getPost('email');
        $password = $this->getPost('password');
        $remember = $this->getPost('remember');
        
        // Validate input
        if (empty($email) || empty($password)) {
            $this->render('auth/login', [
                'error' => 'กรุณากรอกอีเมลและรหัสผ่าน',
                'email' => $email,
                'csrf_token' => generateCSRFToken()
            ]);
            return;
        }
        
        if (!validateEmail($email)) {
            $this->render('auth/login', [
                'error' => 'รูปแบบอีเมลไม่ถูกต้อง',
                'email' => $email,
                'csrf_token' => generateCSRFToken()
            ]);
            return;
        }
        
        // Authenticate user
        $user = $this->candidateModel->authenticate($email, $password);
        
        if ($user) {
            // Set session data
            startSession();
            $_SESSION['user_id'] = $user['candidate_id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['is_admin'] = (bool)$user['is_admin'];
            $_SESSION['login_time'] = time();
            
            // Set remember me cookie (optional)
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                // In production, store this token in database
                setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/');
            }
            
            // Log successful login
            logMessage("User logged in: {$user['email']} (ID: {$user['candidate_id']})");
            
            // Redirect based on user role
            if ($user['is_admin']) {
                $this->redirect('index.php?page=admin', 'เข้าสู่ระบบสำเร็จ', 'success');
            } else {
                $this->redirect('index.php?page=jobs', 'เข้าสู่ระบบสำเร็จ', 'success');
            }
            
        } else {
            // Login failed
            logMessage("Failed login attempt: {$email}");
            
            $this->render('auth/login', [
                'error' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง',
                'email' => $email,
                'csrf_token' => generateCSRFToken()
            ]);
        }
    }
    
    /**
     * Logout user
     */
    public function logout() {
        startSession();
        
        // Log logout
        if (isLoggedIn()) {
            logMessage("User logged out: " . getCurrentUserId());
        }
        
        // Clear session
        session_unset();
        session_destroy();
        
        // Clear remember me cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }
        
        // Redirect to home
        $this->redirect('index.php', 'ออกจากระบบแล้ว', 'info');
    }
    
    /**
     * Show registration form (if needed)
     */
    public function register() {
        // Redirect if already logged in
        if (isLoggedIn()) {
            $this->redirect('index.php');
            return;
        }
        
        $this->setTitle('สมัครสมาชิก');
        
        // Handle registration form submission
        if ($this->isPost()) {
            $this->processRegistration();
            return;
        }
        
        // Show registration form (if view exists)
        if (file_exists($this->viewPath . 'auth/register.php')) {
            $this->render('auth/register', [
                'csrf_token' => generateCSRFToken()
            ]);
        } else {
            $this->redirect('index.php?page=auth&action=login', 'ระบบไม่เปิดให้สมัครสมาชิก', 'info');
        }
    }
    
    /**
     * Process registration (if enabled)
     */
    private function processRegistration() {
        // Validate CSRF token
        if (!$this->validateCSRF()) {
            $this->redirect('index.php?page=auth&action=register', 'Invalid request', 'error');
            return;
        }
        
        $data = $this->getPost();
        
        // Validate input
        $errors = $this->validateRegistrationData($data);
        
        if (!empty($errors)) {
            $this->render('auth/register', [
                'errors' => $errors,
                'data' => $data,
                'csrf_token' => generateCSRFToken()
            ]);
            return;
        }
        
        // Create new candidate
        $candidate = new Candidate();
        $candidate->candidate_id = $candidate->generateNextId();
        $candidate->first_name = $data['first_name'];
        $candidate->last_name = $data['last_name'];
        $candidate->email = $data['email'];
        $candidate->password = hashPassword($data['password']);
        $candidate->is_admin = false;
        
        if ($candidate->create()) {
            logMessage("New user registered: {$data['email']} (ID: {$candidate->candidate_id})");
            $this->redirect('index.php?page=auth&action=login', 'สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ', 'success');
        } else {
            $this->render('auth/register', [
                'error' => 'เกิดข้อผิดพลาดในการสมัครสมาชิก',
                'data' => $data,
                'csrf_token' => generateCSRFToken()
            ]);
        }
    }
    
    /**
     * Validate registration data
     * @param array $data
     * @return array
     */
    private function validateRegistrationData($data) {
        $errors = [];
        
        if (empty($data['first_name'])) {
            $errors[] = 'กรุณากรอกชื่อ';
        }
        
        if (empty($data['last_name'])) {
            $errors[] = 'กรุณากรอกนามสกุล';
        }
        
        if (empty($data['email'])) {
            $errors[] = 'กรุณากรอกอีเมล';
        } elseif (!validateEmail($data['email'])) {
            $errors[] = 'รูปแบบอีเมลไม่ถูกต้อง';
        } elseif ($this->candidateModel->emailExists($data['email'])) {
            $errors[] = 'อีเมลนี้ถูกใช้แล้ว';
        }
        
        if (empty($data['password'])) {
            $errors[] = 'กรุณากรอกรหัสผ่าน';
        } elseif (strlen($data['password']) < PASSWORD_MIN_LENGTH) {
            $errors[] = 'รหัสผ่านต้องมีอย่างน้อย ' . PASSWORD_MIN_LENGTH . ' ตัวอักษร';
        }
        
        if ($data['password'] !== $data['confirm_password']) {
            $errors[] = 'รหัสผ่านไม่ตรงกัน';
        }
        
        return $errors;
    }
    
    /**
     * Check authentication status (AJAX)
     */
    public function status() {
        $this->jsonResponse([
            'logged_in' => isLoggedIn(),
            'is_admin' => isAdmin(),
            'user' => $this->getCurrentUser()
        ]);
    }
}
?>