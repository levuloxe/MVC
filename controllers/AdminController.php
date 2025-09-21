<?php
/**
 * Admin Controller
 * Handle admin dashboard and candidate management
 */

require_once 'controllers/BaseController.php';
require_once 'models/Candidate.php';
require_once 'models/Application.php';
require_once 'models/Job.php';
require_once 'models/Company.php';

class AdminController extends BaseController {
    private $candidateModel;
    private $applicationModel;
    private $jobModel;
    private $companyModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireAdmin(); // All admin actions require admin access
        
        $this->candidateModel = new Candidate();
        $this->applicationModel = new Application();
        $this->jobModel = new Job();
        $this->companyModel = new Company();
    }
    
    /**
     * Admin dashboard - redirect to candidates list (ตามโจทย์)
     */
    public function index() {
        $this->candidates();
    }
    
    /**
     * Show candidates list with sorting (หน้ารายการผู้สมัคร - ตามโจทย์)
     * Default sort by name as required
     */
    public function candidates() {
        $this->setTitle('รายการผู้สมัคร');
        $this->addBreadcrumb('ผู้ดูแลระบบ');
        $this->addBreadcrumb('รายการผู้สมัคร');
        
        // Get sort parameter (ตามโจทย์ - เรียงตามชื่อเป็นหลัก)
        $sortBy = $this->getQuery('sort', 'name');
        $search = $this->getQuery('search', '');
        
        // Get candidates with application statistics
        if ($search) {
            $candidates = $this->candidateModel->search($search, false); // Exclude admin
        } else {
            $candidates = $this->candidateModel->getAll(false); // Exclude admin
        }
        
        // Sort candidates as per requirement
        $this->sortCandidates($candidates, $sortBy);
        
        // Get overall statistics
        $stats = $this->getCandidateStatistics();
        
        $this->render('admin/candidates', [
            'candidates' => $candidates,
            'current_sort' => $sortBy,
            'search_term' => $search,
            'statistics' => $stats
        ]);
    }
    
    /**
     * Show candidate detail with applications (รายละเอียดผู้สมัคร - ตามโจทย์)
     */
    public function candidate_detail() {
        $candidateId = $this->getQuery('id');
        
        if (!$candidateId) {
            $this->redirect('index.php?page=admin&action=candidates', 'ไม่พบผู้สมัครที่ต้องการ', 'error');
            return;
        }
        
        // Get sort parameter for applications (ตามโจทย์)
        $appSort = $this->getQuery('app_sort', 'job_title');
        
        $candidate = $this->candidateModel->getByIdWithApplications($candidateId, $appSort);
        
        if (!$candidate) {
            $this->redirect('index.php?page=admin&action=candidates', 'ไม่พบผู้สมัครที่ต้องการ', 'error');
            return;
        }
        
        $this->setTitle('รายละเอียดผู้สมัคร: ' . $candidate['full_name']);
        $this->addBreadcrumb('ผู้ดูแลระบบ', 'index.php?page=admin');
        $this->addBreadcrumb('รายการผู้สมัคร', 'index.php?page=admin&action=candidates');
        $this->addBreadcrumb($candidate['full_name']);
        
        // Get application statistics for this candidate
        $appStats = $this->candidateModel->getApplicationStats($candidateId);
        
        $this->render('candidates/detail', [
            'candidate' => $candidate,
            'app_stats' => $appStats,
            'current_app_sort' => $appSort,
            'is_admin_view' => true
        ]);
    }
    
    /**
     * Dashboard with statistics
     */
    public function dashboard() {
        $this->setTitle('แดชบอร์ด - ผู้ดูแลระบบ');
        
        // Get comprehensive statistics
        $stats = [
            'candidates' => $this->getCandidateStatistics(),
            'jobs' => $this->getJobStatistics(),
            'applications' => $this->getApplicationStatistics(),
            'companies' => $this->getCompanyStatistics()
        ];
        
        // Get recent activities
        $recentApplications = $this->applicationModel->getRecent(10);
        
        $this->render('admin/dashboard', [
            'statistics' => $stats,
            'recent_applications' => $recentApplications
        ]);
    }
    
    /**
     * Manage job applications
     */
    public function applications() {
        $this->setTitle('จัดการใบสมัครงาน');
        $this->addBreadcrumb('ผู้ดูแลระบบ', 'index.php?page=admin');
        $this->addBreadcrumb('จัดการใบสมัครงาน');
        
        $status = $this->getQuery('status', '');
        $applications = $this->applicationModel->getAll($status);
        
        // Handle status update
        if ($this->isPost()) {
            $this->updateApplicationStatus();
            return;
        }
        
        $this->render('admin/applications', [
            'applications' => $applications,
            'current_status' => $status
        ]);
    }
    
    /**
     * Update application status
     */
    private function updateApplicationStatus() {
        if (!$this->validateCSRF()) {
            $this->redirect('index.php?page=admin&action=applications', 'Invalid request', 'error');
            return;
        }
        
        $applicationId = $this->getPost('application_id');
        $newStatus = $this->getPost('status');
        
        if (!$applicationId || !$newStatus) {
            $this->redirect('index.php?page=admin&action=applications', 'ข้อมูลไม่ครบถ้วน', 'error');
            return;
        }
        
        $application = new Application();
        $application->id = $applicationId;
        $application->status = $newStatus;
        
        if ($application->updateStatus()) {
            logMessage("Application status updated: ID {$applicationId} to {$newStatus} by admin " . getCurrentUserId());
            $this->redirect('index.php?page=admin&action=applications', 'อัพเดทสถานะเรียบร้อยแล้ว', 'success');
        } else {
            $this->redirect('index.php?page=admin&action=applications', 'เกิดข้อผิดพลาดในการอัพเดทสถานะ', 'error');
        }
    }
    
    /**
     * Reports page
     */
    public function reports() {
        $this->setTitle('รายงาน');
        $this->addBreadcrumb('ผู้ดูแลระบบ', 'index.php?page=admin');
        $this->addBreadcrumb('รายงาน');
        
        $reportType = $this->getQuery('type', 'summary');
        
        $reportData = [];
        switch ($reportType) {
            case 'jobs':
                $reportData = $this->getJobReport();
                break;
            case 'applications':
                $reportData = $this->getApplicationReport();
                break;
            case 'candidates':
                $reportData = $this->getCandidateReport();
                break;
            default:
                $reportData = $this->getSummaryReport();
        }
        
        $this->render('admin/reports', [
            'report_type' => $reportType,
            'report_data' => $reportData
        ]);
    }
    
    /**
     * Export data
     */
    public function export() {
        $type = $this->getQuery('type', 'candidates');
        $format = $this->getQuery('format', 'csv');
        
        switch ($type) {
            case 'candidates':
                $this->exportCandidates($format);
                break;
            case 'applications':
                $this->exportApplications($format);
                break;
            case 'jobs':
                $this->exportJobs($format);
                break;
            default:
                $this->redirect('index.php?page=admin', 'รูปแบบการส่งออกไม่ถูกต้อง', 'error');
        }
    }
    
    /**
     * Export candidates to CSV
     */
    private function exportCandidates($format) {
        if ($format !== 'csv') {
            $this->redirect('index.php?page=admin', 'รูปแบบไฟล์ไม่รองรับ', 'error');
            return;
        }
        
        $candidates = $this->candidateModel->getAll(false);
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=candidates_export_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM for UTF-8
        
        // Header
        fputcsv($output, [
            'รหัสผู้สมัคร', 'ชื่อ', 'นามสกุล', 'อีเมล', 
            'จำนวนใบสมัครทั้งหมด', 'รอพิจารณา', 'อนุมัติ', 'ไม่อนุมัติ',
            'วันที่สมัครสมาชิก'
        ]);
        
        // Data
        foreach ($candidates as $candidate) {
            fputcsv($output, [
                $candidate['candidate_id'],
                $candidate['first_name'],
                $candidate['last_name'],
                $candidate['email'],
                $candidate['total_applications'],
                $candidate['pending_applications'],
                $candidate['approved_applications'],
                $candidate['total_applications'] - $candidate['pending_applications'] - $candidate['approved_applications'],
                formatDate($candidate['created_at'])
            ]);
        }
        
        fclose($output);
        exit();
    }
    
    /**
     * Sort candidates array based on criteria (ตามโจทย์)
     */
    private function sortCandidates(&$candidates, $sortBy) {
        switch ($sortBy) {
            case 'applications':
                // Sort by number of applications (descending)
                usort($candidates, function($a, $b) {
                    return $b['total_applications'] - $a['total_applications'];
                });
                break;
            case 'date':
                // Sort by registration date (newest first)
                usort($candidates, function($a, $b) {
                    return strtotime($b['created_at']) - strtotime($a['created_at']);
                });
                break;
            case 'name':
            default:
                // Sort by name (default - ตามโจทย์)
                usort($candidates, function($a, $b) {
                    return strcmp($a['first_name'] . ' ' . $a['last_name'], 
                                $b['first_name'] . ' ' . $b['last_name']);
                });
                break;
        }
    }
    
    /**
     * Get candidate statistics
     */
    private function getCandidateStatistics() {
        try {
            $db = getDatabase();
            
            $stats = $db->query("SELECT 
                COUNT(*) as total_candidates,
                COUNT(CASE WHEN is_admin = 0 THEN 1 END) as regular_candidates,
                COUNT(CASE WHEN is_admin = 1 THEN 1 END) as admin_users
                FROM candidates")->fetch(PDO::FETCH_ASSOC);
            
            return $stats;
        } catch (Exception $e) {
            logMessage("Error getting candidate statistics: " . $e->getMessage());
            return ['total_candidates' => 0, 'regular_candidates' => 0, 'admin_users' => 0];
        }
    }
    
    /**
     * Get job statistics
     */
    private function getJobStatistics() {
        try {
            $db = getDatabase();
            
            $stats = $db->query("SELECT 
                COUNT(*) as total_jobs,
                COUNT(CASE WHEN status = 'เปิด' AND deadline >= CURDATE() THEN 1 END) as open_jobs,
                COUNT(CASE WHEN status = 'ปิด' OR deadline < CURDATE() THEN 1 END) as closed_jobs
                FROM jobs")->fetch(PDO::FETCH_ASSOC);
            
            return $stats;
        } catch (Exception $e) {
            logMessage("Error getting job statistics: " . $e->getMessage());
            return ['total_jobs' => 0, 'open_jobs' => 0, 'closed_jobs' => 0];
        }
    }
    
    /**
     * Get application statistics
     */
    private function getApplicationStatistics() {
        return $this->applicationModel->getStatistics();
    }
    
    /**
     * Get company statistics
     */
    private function getCompanyStatistics() {
        try {
            $db = getDatabase();
            
            $stats = $db->query("SELECT 
                COUNT(*) as total_companies,
                COUNT(CASE WHEN EXISTS(SELECT 1 FROM jobs WHERE jobs.company_id = companies.company_id) THEN 1 END) as companies_with_jobs
                FROM companies")->fetch(PDO::FETCH_ASSOC);
            
            return $stats;
        } catch (Exception $e) {
            logMessage("Error getting company statistics: " . $e->getMessage());
            return ['total_companies' => 0, 'companies_with_jobs' => 0];
        }
    }
    
    /**
     * Get summary report
     */
    private function getSummaryReport() {
        return [
            'candidates' => $this->getCandidateStatistics(),
            'jobs' => $this->getJobStatistics(),
            'applications' => $this->getApplicationStatistics(),
            'companies' => $this->getCompanyStatistics()
        ];
    }
    
    /**
     * AJAX: Get candidate applications
     */
    public function ajax_candidate_applications() {
        $candidateId = $this->getQuery('candidate_id');
        
        if (!$candidateId) {
            $this->jsonResponse(['error' => 'Candidate ID required'], 400);
            return;
        }
        
        $applications = $this->applicationModel->getByCandidateId($candidateId);
        
        $this->jsonResponse([
            'success' => true,
            'applications' => $applications,
            'count' => count($applications)
        ]);
    }
    
    /**
     * AJAX: Search candidates
     */
    public function ajax_search_candidates() {
        $searchTerm = $this->getQuery('q', '');
        $sortBy = $this->getQuery('sort', 'name');
        
        if (empty($searchTerm)) {
            $candidates = $this->candidateModel->getAll(false);
        } else {
            $candidates = $this->candidateModel->search($searchTerm, false);
        }
        
        $this->sortCandidates($candidates, $sortBy);
        
        $this->jsonResponse([
            'success' => true,
            'candidates' => $candidates,
            'count' => count($candidates)
        ]);
    }
}
?>