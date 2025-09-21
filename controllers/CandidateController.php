<?php
/**
 * Candidate Controller
 * Handle candidate profile and application management
 */

require_once 'controllers/BaseController.php';
require_once 'models/Candidate.php';
require_once 'models/Application.php';

class CandidateController extends BaseController {
    private $candidateModel;
    private $applicationModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireLogin(); // All candidate actions require login
        
        $this->candidateModel = new Candidate();
        $this->applicationModel = new Application();
        
        // Admin users should not access candidate functions
        if (isAdmin()) {
            $this->redirect('index.php?page=admin', 'ผู้ดูแลระบบไม่สามารถใช้งานส่วนนี้ได้', 'warning');
            return;
        }
    }
    
    /**
     * Default action - redirect to detail
     */
    public function index() {
        $this->detail();
    }
    
    /**
     * Show candidate profile and applications (รายละเอียดผู้สมัคร - ตามโจทย์)
     */
    public function detail() {
        $candidateId = getCurrentUserId();
        
        // Get sort parameter for applications (ตามโจทย์ - เรียงลำดับได้)
        $appSort = $this->getQuery('sort', 'job_title');
        
        $candidate = $this->candidateModel->getByIdWithApplications($candidateId, $appSort);
        
        if (!$candidate) {
            $this->redirect('index.php?page=auth&action=logout', 'ไม่พบข้อมูลผู้ใช้', 'error');
            return;
        }
        
        $this->setTitle('ข้อมูลส่วนตัว: ' . $candidate['full_name']);
        $this->addBreadcrumb('ข้อมูลส่วนตัว');
        
        // Get application statistics
        $appStats = $this->candidateModel->getApplicationStats($candidateId);
        
        $this->render('candidates/detail', [
            'candidate' => $candidate,
            'app_stats' => $appStats,
            'current_app_sort' => $appSort,
            'is_admin_view' => false,
            'is_own_profile' => true
        ]);
    }
    
    /**
     * Show candidate applications history
     */
    public function applications() {
        $candidateId = getCurrentUserId();
        
        $this->setTitle('ประวัติการสมัครงาน');
        $this->addBreadcrumb('ข้อมูลส่วนตัว', 'index.php?page=candidates&action=detail');
        $this->addBreadcrumb('ประวัติการสมัครงาน');
        
        // Get sort parameter
        $sortBy = $this->getQuery('sort', 'application_date');
        $status = $this->getQuery('status', '');
        
        $applications = $this->applicationModel->getByCandidateId($candidateId);
        
        // Filter by status if specified
        if ($status) {
            $applications = array_filter($applications, function($app) use ($status) {
                return $app['status'] === $status;
            });
        }
        
        // Sort applications
        $this->sortApplications($applications, $sortBy);
        
        // Get statistics
        $stats = $this->candidateModel->getApplicationStats($candidateId);
        
        $this->render('candidates/applications', [
            'applications' => $applications,
            'statistics' => $stats,
            'current_sort' => $sortBy,
            'current_status' => $status
        ]);
    }
    
    /**
     * Edit candidate profile
     */
    public function edit() {
        $candidateId = getCurrentUserId();
        
        $this->setTitle('แก้ไขข้อมูลส่วนตัว');
        $this->addBreadcrumb('ข้อมูลส่วนตัว', 'index.php?page=candidates&action=detail');
        $this->addBreadcrumb('แก้ไขข้อมูล');
        
        $candidate = $this->candidateModel->getById($candidateId);
        
        if (!$candidate) {
            $this->redirect('index.php?page=candidates', 'ไม่พบข้อมูลผู้ใช้', 'error');
            return;
        }
        
        // Handle form submission
        if ($this->isPost()) {
            $this->processEditProfile($candidate);
            return;
        }
        
        $this->render('candidates/edit', [
            'candidate' => $candidate,
            'csrf_token' => generateCSRFToken()
        ]);
    }
    
    /**
     * Process profile edit
     */
    private function processEditProfile($currentData) {
        // Validate CSRF token
        if (!$this->validateCSRF()) {
            $this->redirect('index.php?page=candidates&action=edit', 'Invalid request', 'error');
            return;
        }
        
        $data = $this->getPost();
        
        // Validate input
        $errors = $this->validateProfileData($data, $currentData['candidate_id']);
        
        if (!empty($errors)) {
            $this->render('candidates/edit', [
                'candidate' => array_merge($currentData, $data),
                'errors' => $errors,
                'csrf_token' => generateCSRFToken()
            ]);
            return;
        }
        
        // Update candidate data
        $candidate = new Candidate();
        $candidate->candidate_id = getCurrentUserId();
        $candidate->first_name = $data['first_name'];
        $candidate->last_name = $data['last_name'];
        $candidate->email = $data['email'];
        
        // Update password only if provided
        if (!empty($data['password'])) {
            $candidate->password = hashPassword($data['password']);
        }
        
        if ($candidate->update()) {
            // Update session data
            $_SESSION['user_name'] = $data['first_name'] . ' ' . $data['last_name'];
            $_SESSION['user_email'] = $data['email'];
            
            logMessage("Profile updated: User " . getCurrentUserId());
            $this->redirect('index.php?page=candidates&action=detail', 'อัพเดทข้อมูลเรียบร้อยแล้ว', 'success');
        } else {
            $this->render('candidates/edit', [
                'candidate' => array_merge($currentData, $data),
                'error' => 'เกิดข้อผิดพลาดในการอัพเดทข้อมูล',
                'csrf_token' => generateCSRFToken()
            ]);
        }
    }
    
    /**
     * Validate profile data
     */
    private function validateProfileData($data, $candidateId) {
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
        } elseif ($this->candidateModel->emailExists($data['email'], $candidateId)) {
            $errors[] = 'อีเมลนี้ถูกใช้แล้ว';
        }
        
        // Password validation (only if provided)
        if (!empty($data['password'])) {
            if (strlen($data['password']) < PASSWORD_MIN_LENGTH) {
                $errors[] = 'รหัสผ่านต้องมีอย่างน้อย ' . PASSWORD_MIN_LENGTH . ' ตัวอักษร';
            }
            
            if ($data['password'] !== $data['confirm_password']) {
                $errors[] = 'รหัสผ่านไม่ตรงกัน';
            }
        }
        
        return $errors;
    }
    
    /**
     * Cancel application (withdraw)
     */
    public function withdraw() {
        $applicationId = $this->getQuery('id');
        
        if (!$applicationId) {
            $this->redirect('index.php?page=candidates&action=applications', 'ไม่พบใบสมัครที่ต้องการ', 'error');
            return;
        }
        
        // Verify ownership
        $application = $this->applicationModel->getById($applicationId);
        
        if (!$application || $application['candidate_id'] !== getCurrentUserId()) {
            $this->redirect('index.php?page=candidates&action=applications', 'คุณไม่มีสิทธิ์ดำเนินการนี้', 'error');
            return;
        }
        
        // Check if can withdraw (only pending applications)
        if ($application['status'] !== 'รอพิจารณา') {
            $this->redirect('index.php?page=candidates&action=applications', 'ไม่สามารถยกเลิกใบสมัครที่ถูกพิจารณาแล้ว', 'warning');
            return;
        }
        
        // Handle withdrawal confirmation
        if ($this->isPost() && $this->validateCSRF()) {
            if ($this->applicationModel->delete($applicationId)) {
                logMessage("Application withdrawn: ID {$applicationId} by user " . getCurrentUserId());
                $this->redirect('index.php?page=candidates&action=applications', 'ยกเลิกใบสมัครเรียบร้อยแล้ว', 'success');
            } else {
                $this->redirect('index.php?page=candidates&action=applications', 'เกิดข้อผิดพลาดในการยกเลิกใบสมัคร', 'error');
            }
            return;
        }
        
        // Show confirmation page
        $this->setTitle('ยืนยันการยกเลิกใบสมัคร');
        $this->addBreadcrumb('ประวัติการสมัครงาน', 'index.php?page=candidates&action=applications');
        $this->addBreadcrumb('ยกเลิกใบสมัคร');
        
        $this->render('candidates/withdraw', [
            'application' => $application,
            'csrf_token' => generateCSRFToken()
        ]);
    }
    
    /**
     * Sort applications array
     */
    private function sortApplications(&$applications, $sortBy) {
        switch ($sortBy) {
            case 'company_name':
                usort($applications, function($a, $b) {
                    return strcmp($a['company_name'], $b['company_name']);
                });
                break;
            case 'application_date':
                usort($applications, function($a, $b) {
                    return strtotime($b['application_date']) - strtotime($a['application_date']);
                });
                break;
            case 'status':
                usort($applications, function($a, $b) {
                    return strcmp($a['status'], $b['status']);
                });
                break;
            case 'job_title':
            default:
                usort($applications, function($a, $b) {
                    return strcmp($a['job_title'], $b['job_title']);
                });
                break;
        }
    }
    
    /**
     * AJAX: Get application details
     */
    public function ajax_application_detail() {
        $applicationId = $this->getQuery('id');
        
        if (!$applicationId) {
            $this->jsonResponse(['error' => 'Application ID required'], 400);
            return;
        }
        
        $application = $this->applicationModel->getById($applicationId);
        
        if (!$application || $application['candidate_id'] !== getCurrentUserId()) {
            $this->jsonResponse(['error' => 'Application not found'], 404);
            return;
        }
        
        $this->jsonResponse([
            'success' => true,
            'application' => $application
        ]);
    }
    
    /**
     * Dashboard for candidate
     */
    public function dashboard() {
        $this->detail(); // Redirect to profile detail
    }
}
?>