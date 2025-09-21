<?php
/**
 * Job Controller
 * Handle job-related actions and job applications
 */

require_once 'controllers/BaseController.php';
require_once 'models/Job.php';
require_once 'models/Application.php';
require_once 'models/Company.php';

class JobController extends BaseController {
    private $jobModel;
    private $applicationModel;
    private $companyModel;
    
    public function __construct() {
        parent::__construct();
        $this->jobModel = new Job();
        $this->applicationModel = new Application();
        $this->companyModel = new Company();
    }
    
    /**
     * List all open jobs (หน้าตำแหน่งงานที่เปิด - ตามโจทย์)
     * This is the main page for regular users
     */
    public function index() {
        $this->setTitle('ตำแหน่งงานที่เปิดรับสมัคร');
        
        // Get sort parameter
        $sortBy = $this->getQuery('sort', 'job_title');
        $search = $this->getQuery('search', '');
        
        // Get open jobs (sorted by job_title/company_name/deadline as per requirement)
        if ($search) {
            $jobs = $this->jobModel->search($search, 'เปิด');
        } else {
            $jobs = $this->jobModel->getOpenJobs($sortBy);
        }
        
        // Add application count for admin view
        foreach ($jobs as &$job) {
            $job['can_apply'] = true; // Default for non-logged in users
            
            if (isLoggedIn() && !isAdmin()) {
                // Check if current user already applied
                $job['already_applied'] = $this->applicationModel->hasAlreadyApplied(
                    getCurrentUserId(), 
                    $job['job_id']
                );
                $job['can_apply'] = !$job['already_applied'] && !isDatePassed($job['deadline']);
            }
        }
        
        $this->render('jobs/index', [
            'jobs' => $jobs,
            'current_sort' => $sortBy,
            'search_term' => $search,
            'is_admin_view' => isAdmin()
        ]);
    }
    
    /**
     * Show job detail
     */
    public function detail() {
        $jobId = $this->getQuery('id');
        
        if (!$jobId) {
            $this->redirect('index.php?page=jobs', 'ไม่พบตำแหน่งงานที่ต้องการ', 'error');
            return;
        }
        
        $job = $this->jobModel->getById($jobId);
        
        if (!$job) {
            $this->redirect('index.php?page=jobs', 'ไม่พบตำแหน่งงานที่ต้องการ', 'error');
            return;
        }
        
        $this->setTitle($job['job_title'] . ' - ' . $job['company_name']);
        $this->addBreadcrumb('ตำแหน่งงาน', 'index.php?page=jobs');
        $this->addBreadcrumb($job['job_title']);
        
        // Get application info for logged in users
        $userApplication = null;
        if (isLoggedIn() && !isAdmin()) {
            $userApplication = $this->applicationModel->hasAlreadyApplied(
                getCurrentUserId(), 
                $jobId
            );
        }
        
        // Get application count for admin
        $applicationCount = 0;
        if (isAdmin()) {
            $applicationCount = $this->jobModel->getApplicationCount($jobId);
        }
        
        $this->render('jobs/detail', [
            'job' => $job,
            'user_application' => $userApplication,
            'application_count' => $applicationCount,
            'can_apply' => isLoggedIn() && !isAdmin() && !$userApplication && 
                          $job['status'] === 'เปิด' && !isDatePassed($job['deadline'])
        ]);
    }
    
    /**
     * Show job application form (หน้าสมัครงาน - ตามโจทย์)
     */
    public function apply() {
        $this->requireLogin();
        
        // Admin cannot apply for jobs
        if (isAdmin()) {
            $this->redirect('index.php?page=jobs', 'ผู้ดูแลระบบไม่สามารถสมัครงานได้', 'warning');
            return;
        }
        
        $jobId = $this->getQuery('job_id');
        
        if (!$jobId) {
            $this->redirect('index.php?page=jobs', 'ไม่พบตำแหน่งงานที่ต้องการ', 'error');
            return;
        }
        
        $job = $this->jobModel->getById($jobId);
        
        if (!$job) {
            $this->redirect('index.php?page=jobs', 'ไม่พบตำแหน่งงานที่ต้องการ', 'error');
            return;
        }
        
        // Check if job is available for application
        if (!$this->jobModel->isAvailableForApplication($jobId)) {
            $this->redirect('index.php?page=jobs', 'ตำแหน่งงานนี้ปิดรับสมัครแล้วหรือหมดเขตแล้ว', 'warning');
            return;
        }
        
        // Check if already applied
        if ($this->applicationModel->hasAlreadyApplied(getCurrentUserId(), $jobId)) {
            $this->redirect('index.php?page=jobs', 'คุณได้สมัครตำแหน่งงานนี้แล้ว', 'info');
            return;
        }
        
        $this->setTitle('สมัครงาน: ' . $job['job_title']);
        $this->addBreadcrumb('ตำแหน่งงาน', 'index.php?page=jobs');
        $this->addBreadcrumb($job['job_title'], 'index.php?page=jobs&action=detail&id=' . $jobId);
        $this->addBreadcrumb('สมัครงาน');
        
        // Handle application submission
        if ($this->isPost()) {
            $this->processApplication($jobId, $job);
            return;
        }
        
        $this->render('jobs/apply', [
            'job' => $job,
            'current_user' => $this->getCurrentUser(),
            'csrf_token' => generateCSRFToken()
        ]);
    }
    
    /**
     * Process job application (ตามโจทย์ - ดึงเวลาจากเครื่อง, กลับไปหน้าตำแหน่งงาน)
     */
    private function processApplication($jobId, $job) {
        // Validate CSRF token
        if (!$this->validateCSRF()) {
            $this->redirect('index.php?page=jobs&action=apply&job_id=' . $jobId, 'Invalid request', 'error');
            return;
        }
        
        // Create application
        $application = new Application();
        $application->job_id = $jobId;
        $application->candidate_id = getCurrentUserId();
        $application->application_date = date('Y-m-d H:i:s'); // ดึงเวลาจากเครื่อง ตามโจทย์
        $application->status = 'รอพิจารณา';
        
        $result = $application->apply();
        
        if ($result === true) {
            // Application successful
            logMessage("Application submitted: User " . getCurrentUserId() . " applied for job " . $jobId);
            
            // กลับไปหน้าตำแหน่งงาน ตามโจทย์
            $this->redirect('index.php?page=jobs', 
                'สมัครงานเรียบร้อยแล้ว ตำแหน่ง: ' . $job['job_title'], 
                'success'
            );
        } else {
            // Application failed
            $this->render('jobs/apply', [
                'job' => $job,
                'current_user' => $this->getCurrentUser(),
                'error' => $result,
                'csrf_token' => generateCSRFToken()
            ]);
        }
    }
    
    /**
     * List all jobs (for admin)
     */
    public function list() {
        $this->requireAdmin();
        
        $this->setTitle('จัดการตำแหน่งงาน');
        $this->addBreadcrumb('ผู้ดูแล', 'index.php?page=admin');
        $this->addBreadcrumb('จัดการตำแหน่งงาน');
        
        $jobs = $this->jobModel->getAllWithStats();
        
        $this->render('admin/jobs', [
            'jobs' => $jobs
        ]);
    }
    
    /**
     * Search jobs (AJAX)
     */
    public function search() {
        $searchTerm = $this->getQuery('q', '');
        $status = $this->getQuery('status', 'เปิด');
        
        if (empty($searchTerm)) {
            $jobs = $this->jobModel->getAll($status);
        } else {
            $jobs = $this->jobModel->search($searchTerm, $status);
        }
        
        $this->jsonResponse([
            'success' => true,
            'jobs' => $jobs,
            'count' => count($jobs)
        ]);
    }
    
    /**
     * Get job applications (for admin)
     */
    public function applications() {
        $this->requireAdmin();
        
        $jobId = $this->getQuery('job_id');
        
        if (!$jobId) {
            $this->jsonResponse(['error' => 'Job ID required'], 400);
            return;
        }
        
        $applications = $this->applicationModel->getByJobId($jobId);
        $job = $this->jobModel->getById($jobId);
        
        $this->jsonResponse([
            'success' => true,
            'job' => $job,
            'applications' => $applications,
            'count' => count($applications)
        ]);
    }
    
    /**
     * Export job data (CSV)
     */
    public function export() {
        $this->requireAdmin();
        
        $jobs = $this->jobModel->getAllWithStats();
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=jobs_export_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
        
        // Header row
        fputcsv($output, [
            'รหัสงาน', 'ตำแหน่งงาน', 'บริษัท', 'วันหมดเขต', 
            'สถานะ', 'จำนวนผู้สมัครทั้งหมด', 'รอพิจารณา', 'อนุมัติ'
        ]);
        
        // Data rows
        foreach ($jobs as $job) {
            fputcsv($output, [
                $job['job_id'],
                $job['job_title'],
                $job['company_name'],
                formatDate($job['deadline']),
                $job['status'],
                $job['total_applications'],
                $job['pending_applications'],
                $job['approved_applications']
            ]);
        }
        
        fclose($output);
        exit();
    }
}
?>