<?php
<?php
/**
 * Application Controller
 * Handle job application operations
 */

require_once 'models/Application.php';
require_once 'models/Job.php';
require_once 'models/User.php';

class ApplicationController {
    
    private $applicationModel;
    private $jobModel;
    
    public function __construct() {
        $this->applicationModel = new Application();
        $this->jobModel = new Job();
    }
    
    /**
     * Handle different actions
     * @param string $action
     * @return array
     */
    public function handleAction($action) {
        switch ($action) {
            case 'index':
            case 'list':
                return $this->index();
                
            case 'view':
                return $this->view();
                
            case 'create':
            case 'apply':
                return $this->create();
                
            case 'edit':
                return $this->edit();
                
            case 'delete':
                return $this->delete();
                
            case 'status':
                return $this->updateStatus();
                
            case 'withdraw':
                return $this->withdraw();
                
            default:
                return $this->index();
        }
    }
    
    /**
     * Show applications list (for candidates)
     */
    public function index() {
        try {
            // Require login
            if (!isLoggedIn()) {
                redirectWithMessage('index.php?page=auth&action=login', 'กรุณาเข้าสู่ระบบก่อน', 'warning');
                return;
            }
            
            $userId = getCurrentUserId();
            $page = (int)($_GET['page'] ?? 1);
            $status = sanitize($_GET['status'] ?? '');
            
            // Get user's applications
            $filters = [];
            if (!empty($status)) {
                $filters['status'] = $status;
            }
            
            $result = $this->applicationModel->getByUserId($userId, $page, APPLICATIONS_PER_PAGE, $filters);
            
            $data = [
                'applications' => $result['data'],
                'pagination' => $result['pagination'],
                'currentStatus' => $status,
                'statusOptions' => APPLICATION_STATUSES,
                'pageTitle' => 'ใบสมัครงานของฉัน'
            ];
            
            return [
                'view' => 'views/applications/index.php',
                'data' => $data
            ];
            
        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }
    
    /**
     * View specific application
     */
    public function view() {
        try {
            $applicationId = (int)($_GET['id'] ?? 0);
            if (!$applicationId) {
                throw new Exception('ไม่พบใบสมัครที่ระบุ');
            }
            
            $application = $this->applicationModel->getById($applicationId);
            if (!$application) {
                throw new Exception('ไม่พบใบสมัครที่ระบุ');
            }
            
            // Check permission
            $currentUser = getCurrentUser();
            if (!$currentUser) {
                redirectWithMessage('index.php?page=auth&action=login', 'กรุณาเข้าสู่ระบบก่อน', 'warning');
                return;
            }
            
            // Allow access for application owner or admin/employer
            $canAccess = ($application['candidate_id'] == $currentUser['id']) || 
                        isAdmin() || 
                        ($currentUser['role'] === 'employer');
            
            if (!$canAccess) {
                throw new Exception('คุณไม่มีสิทธิ์ดูใบสมัครนี้');
            }
            
            // Get job details
            $job = $this->jobModel->getById($application['job_id']);
            
            // Get application timeline/logs
            $timeline = $this->applicationModel->getTimeline($applicationId);
            
            $data = [
                'application' => $application,
                'job' => $job,
                'timeline' => $timeline,
                'pageTitle' => 'รายละเอียดใบสมัคร'
            ];
            
            return [
                'view' => 'views/applications/view.php',
                'data' => $data
            ];
            
        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }
    
    /**
     * Create new application (apply for job)
     */
    public function create() {
        try {
            // Require login
            if (!isLoggedIn()) {
                redirectWithMessage('index.php?page=auth&action=login', 'กรุณาเข้าสู่ระบบก่อน', 'warning');
                return;
            }
            
            $jobId = (int)($_GET['job_id'] ?? $_POST['job_id'] ?? 0);
            if (!$jobId) {
                throw new Exception('ไม่พบตำแหน่งงานที่ระบุ');
            }
            
            // Get job details
            $job = $this->jobModel->getById($jobId);
            if (!$job || $job['status'] !== 'active') {
                throw new Exception('ตำแหน่งงานนี้ไม่เปิดรับสมัครแล้ว');
            }
            
            $userId = getCurrentUserId();
            
            // Check if already applied
            if ($this->applicationModel->hasUserApplied($userId, $jobId)) {
                redirectWithMessage(
                    'index.php?page=jobs&action=view&id=' . $jobId,
                    'คุณได้สมัครงานนี้ไปแล้ว',
                    'warning'
                );
                return;
            }
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Process application submission
                
                // Validate CSRF token
                if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
                    throw new Exception('Invalid security token');
                }
                
                // Prepare application data
                $applicationData = [
                    'job_id' => $jobId,
                    'candidate_id' => $userId,
                    'cover_letter' => sanitize($_POST['cover_letter'] ?? ''),
                    'expected_salary' => (int)($_POST['expected_salary'] ?? 0),
                    'available_start_date' => sanitize($_POST['available_start_date'] ?? ''),
                    'status' => 'pending'
                ];
                
                // Handle resume upload
                if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
                    $uploadResult = uploadFile(
                        $_FILES['resume'],
                        RESUME_UPLOAD_PATH,
                        ALLOWED_RESUME_TYPES,
                        MAX_FILE_SIZE
                    );
                    
                    if ($uploadResult['success']) {
                        $applicationData['resume_file'] = $uploadResult['filename'];
                    } else {
                        throw new Exception('เกิดข้อผิดพลาดในการอัปโหลดไฟล์: ' . $uploadResult['message']);
                    }
                }
                
                // Validate required fields
                if (empty($applicationData['cover_letter'])) {
                    throw new Exception('กรุณากรอกจดหมายสมัครงาน');
                }
                
                // Create application
                $applicationId = $this->applicationModel->create($applicationData);
                
                if ($applicationId) {
                    // Log activity
                    $this->logActivity('application_created', "Applied for job: {$job['title']}", $userId);
                    
                    // Send notification (if enabled)
                    if (isFeatureEnabled('email_notifications')) {
                        $this->sendApplicationNotification($applicationId, 'submitted');
                    }
                    
                    redirectWithMessage(
                        'index.php?page=applications',
                        'สมัครงานเรียบร้อยแล้ว',
                        'success'
                    );
                    return;
                } else {
                    throw new Exception('เกิดข้อผิดพลาดในการสมัครงาน');
                }
            }
            
            // Show application form
            $data = [
                'job' => $job,
                'csrf_token' => generateCSRFToken(),
                'pageTitle' => 'สมัครงาน: ' . $job['title']
            ];
            
            return [
                'view' => 'views/applications/create.php',
                'data' => $data
            ];
            
        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }
    
    /**
     * Edit application (if allowed)
     */
    public function edit() {
        try {
            $applicationId = (int)($_GET['id'] ?? 0);
            if (!$applicationId) {
                throw new Exception('ไม่พบใบสมัครที่ระบุ');
            }
            
            $application = $this->applicationModel->getById($applicationId);
            if (!$application) {
                throw new Exception('ไม่พบใบสมัครที่ระบุ');
            }
            
            // Check permission
            $currentUser = getCurrentUser();
            if (!$currentUser || $application['candidate_id'] != $currentUser['id']) {
                throw new Exception('คุณไม่มีสิทธิ์แก้ไขใบสมัครนี้');
            }
            
            // Only allow editing pending applications
            if ($application['status'] !== 'pending') {
                throw new Exception('ไม่สามารถแก้ไขใบสมัครที่อยู่ในขั้นตอนการพิจารณาแล้ว');
            }
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Process update
                
                // Validate CSRF token
                if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
                    throw new Exception('Invalid security token');
                }
                
                $updateData = [
                    'cover_letter' => sanitize($_POST['cover_letter'] ?? ''),
                    'expected_salary' => (int)($_POST['expected_salary'] ?? 0),
                    'available_start_date' => sanitize($_POST['available_start_date'] ?? '')
                ];
                
                // Handle new resume upload
                if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
                    // Delete old resume if exists
                    if (!empty($application['resume_file'])) {
                        $oldFilePath = RESUME_UPLOAD_PATH . '/' . $application['resume_file'];
                        if (file_exists($oldFilePath)) {
                            unlink($oldFilePath);
                        }
                    }
                    
                    $uploadResult = uploadFile(
                        $_FILES['resume'],
                        RESUME_UPLOAD_PATH,
                        ALLOWED_RESUME_TYPES,
                        MAX_FILE_SIZE
                    );
                    
                    if ($uploadResult['success']) {
                        $updateData['resume_file'] = $uploadResult['filename'];
                    } else {
                        throw new Exception('เกิดข้อผิดพลาดในการอัปโหลดไฟล์: ' . $uploadResult['message']);
                    }
                }
                
                // Validate required fields
                if (empty($updateData['cover_letter'])) {
                    throw new Exception('กรุณากรอกจดหมายสมัครงาน');
                }
                
                // Update application
                $result = $this->applicationModel->update($applicationId, $updateData);
                
                if ($result) {
                    // Log activity
                    $this->logActivity('application_updated', "Updated application for job ID: {$application['job_id']}", $currentUser['id']);
                    
                    redirectWithMessage(
                        'index.php?page=applications&action=view&id=' . $applicationId,
                        'อัปเดตใบสมัครเรียบร้อยแล้ว',
                        'success'
                    );
                    return;
                } else {
                    throw new Exception('เกิดข้อผิดพลาดในการอัปเดต');
                }
            }
            
            // Get job details
            $job = $this->jobModel->getById($application['job_id']);
            
            $data = [
                'application' => $application,
                'job' => $job,
                'csrf_token' => generateCSRFToken(),
                'pageTitle' => 'แก้ไขใบสมัคร'
            ];
            
            return [
                'view' => 'views/applications/edit.php',
                'data' => $data
            ];
            
        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }
    
    /**
     * Delete/Withdraw application
     */
    public function delete() {
        try {
            $applicationId = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
            if (!$applicationId) {
                throw new Exception('ไม่พบใบสมัครที่ระบุ');
            }
            
            $application = $this->applicationModel->getById($applicationId);
            if (!$application) {
                throw new Exception('ไม่พบใบสมัครที่ระบุ');
            }
            
            // Check permission
            $currentUser = getCurrentUser();
            if (!$currentUser || ($application['candidate_id'] != $currentUser['id'] && !isAdmin())) {
                throw new Exception('คุณไม่มีสิทธิ์ลบใบสมัครนี้');
            }
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Validate CSRF token
                if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
                    throw new Exception('Invalid security token');
                }
                
                // Mark as withdrawn instead of hard delete
                $result = $this->applicationModel->updateStatus($applicationId, 'withdrawn');
                
                if ($result) {
                    // Delete resume file if exists
                    if (!empty($application['resume_file'])) {
                        $filePath = RESUME_UPLOAD_PATH . '/' . $application['resume_file'];
                        if (file_exists($filePath)) {
                            unlink($filePath);
                        }
                    }
                    
                    // Log activity
                    $this->logActivity('application_withdrawn', "Withdrew application for job ID: {$application['job_id']}", $currentUser['id']);
                    
                    redirectWithMessage(
                        'index.php?page=applications',
                        'ถอนใบสมัครเรียบร้อยแล้ว',
                        'success'
                    );
                    return;
                } else {
                    throw new Exception('เกิดข้อผิดพลาดในการถอนใบสมัคร');
                }
            }
            
            // Show confirmation page
            $job = $this->jobModel->getById($application['job_id']);
            
            $data = [
                'application' => $application,
                'job' => $job,
                'csrf_token' => generateCSRFToken(),
                'pageTitle' => 'ถอนใบสมัคร'
            ];
            
            return [
                'view' => 'views/applications/delete.php',
                'data' => $data
            ];
            
        } catch (Exception $e) {
            return $this->handleError($e);
        }
    }
    
    /**
     * Update application status (for admins/employers)
     */
    public function updateStatus() {
        try {
            // Only admins and employers can update status
            if (!isAdmin() && getCurrentUser()['role'] !== 'employer') {
                throw new Exception('คุณไม่มีสิทธิ์ดำเนินการนี้');
            }
            
            $applicationId = (int)($_POST['application_id'] ?? 0);
            $newStatus = sanitize($_POST['status'] ?? '');
            $notes = sanitize($_POST['notes'] ?? '');
            
            if (!$applicationId || !$newStatus) {
                throw new Exception('ข้อมูลไม่ครบถ้วน');
            }
            
            // Validate CSRF token
            if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
                throw new Exception('Invalid security token');
            }
            
            // Validate status
            if (!array_key_exists($newStatus, APPLICATION_STATUSES)) {
                throw new Exception('สถานะไม่ถูกต้อง');
            }
            
            $application = $this->applicationModel->getById($applicationId);
            if (!$application) {
                throw new Exception('ไม่พบใบสมัครที่ระบุ');
            }
            
            // Update status
            $result = $this->applicationModel->updateStatus($applicationId, $newStatus, $notes);
            
            if ($result) {
                // Log activity
                $this->logActivity('application_status_updated', "Changed application status to: {$newStatus}", getCurrentUserId());
                
                // Send notification to candidate
                if (isFeatureEnabled('email_notifications')) {
                    $this->sendApplicationNotification($applicationId, 'status_changed');
                }
                
                // Return JSON response for AJAX requests
                if (isAjaxRequest()) {
                    jsonResponse([
                        'success' => true,
                        'message' => 'อัปเดตสถานะเรียบร้อยแล้ว',
                        'new_status' => $newStatus,
                        'status_label' => getApplicationStatusLabel($newStatus)
                    ]);
                } else {
                    redirectWithMessage(
                        'index.php?page=admin&action=applications',
                        'อัปเดตสถานะเรียบร้อยแล้ว',
                        'success'
                    );
                    return;
                }
            } else {
                throw new Exception('เกิดข้อผิดพลาดในการอัปเดตสถานะ');
            }
            
        } catch (Exception $e) {
            if (isAjaxRequest()) {
                jsonResponse([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            } else {
                return $this->handleError($e);
            }
        }
    }
    
    /**
     * Withdraw application (user action)
     */
    public function withdraw() {
        try {
            $applicationId = (int)($_POST['application_id'] ?? 0);
            if (!$applicationId) {
                throw new Exception('ไม่พบใบสมัครที่ระบุ');
            }
            
            $application = $this->applicationModel->getById($applicationId);
            if (!$application) {
                throw new Exception('ไม่พบใบสมัครที่ระบุ');
            }
            
            // Check permission
            $currentUser = getCurrentUser();
            if (!$currentUser || $application['candidate_id'] != $currentUser['id']) {
                throw new Exception('คุณไม่มีสิทธิ์ถอนใบสมัครนี้');
            }
            
            // Can only withdraw pending or reviewing applications
            if (!in_array($application['status'], ['pending', 'reviewing'])) {
                throw new Exception('ไม่สามารถถอนใบสมัครในขั้นตอนนี้ได้');
            }
            
            // Validate CSRF token
            if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
                throw new Exception('Invalid security token');
            }
            
            // Update status to withdrawn
            $result = $this->applicationModel->updateStatus($applicationId, 'withdrawn');
            
            if ($result) {
                // Log activity
                $this->logActivity('application_withdrawn', "Withdrew application for job ID: {$application['job_id']}", $currentUser['id']);
                
                // Return JSON response for AJAX
                if (isAjaxRequest()) {
                    jsonResponse([
                        'success' => true,
                        'message' => 'ถอนใบสมัครเรียบร้อยแล้ว'
                    ]);
                } else {
                    redirectWithMessage(
                        'index.php?page=applications',
                        'ถอนใบสมัครเรียบร้อยแล้ว',
                        'success'
                    );
                    return;
                }
            } else {
                throw new Exception('เกิดข้อผิดพลาดในการถอนใบสมัคร');
            }
            
        } catch (Exception $e) {
            if (isAjaxRequest()) {
                jsonResponse([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            } else {
                return $this->handleError($e);
            }
        }
    }
    
    /**
     * Download application resume
     */
    public function downloadResume() {
        try {
            $applicationId = (int)($_GET['id'] ?? 0);
            if (!$applicationId) {
                throw new Exception('ไม่พบใบสมัครที่ระบุ');
            }
            
            $application = $this->applicationModel->getById($applicationId);
            if (!$application || empty($application['resume_file'])) {
                throw new Exception('ไม่พบไฟล์เรซูเม่');
            }
            
            // Check permission
            $currentUser = getCurrentUser();
            $canDownload = ($application['candidate_id'] == $currentUser['id']) || 
                          isAdmin() || 
                          ($currentUser['role'] === 'employer');
            
            if (!$canDownload) {
                throw new Exception('คุณไม่มีสิทธิ์ดาวน์โหลดไฟล์นี้');
            }
            
            $filePath = RESUME_UPLOAD_PATH . '/' . $application['resume_file'];
            if (!file_exists($filePath)) {
                throw new Exception('ไม่พบไฟล์');
            }
            
            // Set headers for download
            $fileName = 'resume_' . $application['candidate_id'] . '_' . $application['job_id'] . '.' . pathinfo($application['resume_file'], PATHINFO_EXTENSION);
            
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . $fileName . '"');
            header('Content-Length: ' . filesize($filePath));
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            
            readfile($filePath);
            exit;
            
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
            exit;
        }
    }
    
    /**
     * Get application statistics (for dashboard)
     */
    public function getStats() {
        try {
            $userId = getCurrentUserId();
            if (!$userId) {
                return [];
            }
            
            return [
                'total_applications' => $this->applicationModel->countByUserId($userId),
                'pending_applications' => $this->applicationModel->countByUserId($userId, 'pending'),
                'accepted_applications' => $this->applicationModel->countByUserId($userId, 'accepted'),
                'recent_applications' => $this->applicationModel->getRecentByUserId($userId, 5)
            ];
            
        } catch (Exception $e) {
            return [];
        }
    }
    
    // ===== HELPER METHODS =====
    
    /**
     * Handle errors
     */
    private function handleError($e) {
        if (DEBUG) {
            echo '<div class="alert alert-danger">';
            echo '<h4>Error in ApplicationController:</h4>';
            echo '<p>' . $e->getMessage() . '</p>';
            echo '<p><strong>File:</strong> ' . $e->getFile() . ' (Line: ' . $e->getLine() . ')</p>';
            echo '</div>';
        } else {
            redirectWithMessage('index.php?page=applications', 'เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง', 'error');
        }
        
        return [
            'view' => 'views/errors/500.php',
            'data' => ['error' => $e->getMessage()]
        ];
    }
    
    /**
     * Log activity
     */
    private function logActivity($action, $description, $userId = null) {
        // This would integrate with your logging system
        // For now, we'll just use error_log
        $userId = $userId ?: getCurrentUserId();
        $logMessage = "[ApplicationController] User {$userId}: {$action} - {$description}";
        error_log($logMessage);
    }
    
    /**
     * Send application notification
     */
    private function sendApplicationNotification($applicationId, $type) {
        // This would integrate with your notification system
        // For now, we'll just log it
        $application = $this->applicationModel->getById($applicationId);
        if ($application) {
            $logMessage = "Notification: {$type} for application ID {$applicationId}";
            error_log($logMessage);
        }
    }
    
    /**
     * Check if request is AJAX
     */
    private function isAjaxRequest() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }
}
?>