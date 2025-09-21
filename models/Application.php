<?php
/**
 * Application Model
 * Handle job application data operations
 */

require_once 'config/database.php';

class Application {
    private $conn;
    private $table = 'applications';
    
    // Application properties
    public $id;
    public $job_id;
    public $candidate_id;
    public $application_date;
    public $status;
    public $created_at;
    public $updated_at;
    
    public function __construct() {
        $this->conn = getDatabase();
    }
    
    /**
     * Get all applications with job and candidate details
     * @param string $status Filter by status
     * @return array
     */
    public function getAll($status = null) {
        $query = "SELECT a.*, 
                         j.job_title, j.deadline, j.status as job_status,
                         c.company_name, c.location as company_location,
                         cand.first_name, cand.last_name, cand.email,
                         CONCAT(cand.first_name, ' ', cand.last_name) as candidate_name
                  FROM " . $this->table . " a
                  JOIN jobs j ON a.job_id = j.job_id
                  JOIN companies c ON j.company_id = c.company_id
                  JOIN candidates cand ON a.candidate_id = cand.candidate_id";
        
        if ($status) {
            $query .= " WHERE a.status = ?";
        }
        
        $query .= " ORDER BY a.application_date DESC";
        
        $stmt = $this->conn->prepare($query);
        if ($status) {
            $stmt->execute([$status]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get applications by job ID
     * @param string $jobId
     * @return array
     */
    public function getByJobId($jobId) {
        $query = "SELECT a.*, 
                         cand.first_name, cand.last_name, cand.email,
                         CONCAT(cand.first_name, ' ', cand.last_name) as candidate_name
                  FROM " . $this->table . " a
                  JOIN candidates cand ON a.candidate_id = cand.candidate_id
                  WHERE a.job_id = ?
                  ORDER BY a.application_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$jobId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get applications by candidate ID
     * @param string $candidateId
     * @return array
     */
    public function getByCandidateId($candidateId) {
        $query = "SELECT a.*, 
                         j.job_title, j.job_description, j.deadline, j.status as job_status,
                         c.company_name, c.location as company_location
                  FROM " . $this->table . " a
                  JOIN jobs j ON a.job_id = j.job_id
                  JOIN companies c ON j.company_id = c.company_id
                  WHERE a.candidate_id = ?
                  ORDER BY a.application_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$candidateId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get application by ID with full details
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT a.*, 
                         j.job_title, j.job_description, j.deadline, j.status as job_status,
                         c.company_name, c.email as company_email, c.location as company_location,
                         cand.first_name, cand.last_name, cand.email,
                         CONCAT(cand.first_name, ' ', cand.last_name) as candidate_name
                  FROM " . $this->table . " a
                  JOIN jobs j ON a.job_id = j.job_id
                  JOIN companies c ON j.company_id = c.company_id
                  JOIN candidates cand ON a.candidate_id = cand.candidate_id
                  WHERE a.id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Create new application (Apply for job)
     * @return bool|string Returns true on success, error message on failure
     */
    public function apply() {
        try {
            // Check if already applied
            if ($this->hasAlreadyApplied($this->candidate_id, $this->job_id)) {
                return 'คุณได้สมัครตำแหน่งงานนี้แล้ว';
            }
            
            // Check if job is still open and not expired
            if (!$this->isJobAvailable($this->job_id)) {
                return 'ตำแหน่งงานนี้ปิดรับสมัครแล้วหรือหมดเขตแล้ว';
            }
            
            // Check if application date is not after deadline
            $job = $this->getJobById($this->job_id);
            if ($job && isDatePassed($job['deadline'])) {
                return 'ไม่สามารถสมัครได้ เนื่องจากเกินกำหนดเวลาสมัคร';
            }
            
            $query = "INSERT INTO " . $this->table . " 
                      (job_id, candidate_id, application_date, status) 
                      VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            
            $result = $stmt->execute([
                $this->job_id,
                $this->candidate_id,
                $this->application_date ?: date('Y-m-d H:i:s'),
                $this->status ?: 'รอพิจารณา'
            ]);
            
            return $result ? true : 'เกิดข้อผิดพลาดในการสมัครงาน';
            
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') { // Duplicate entry
                return 'คุณได้สมัครตำแหน่งงานนี้แล้ว';
            }
            return 'เกิดข้อผิดพลาดในการสมัครงาน: ' . $e->getMessage();
        }
    }
    
    /**
     * Update application status
     * @return bool
     */
    public function updateStatus() {
        $query = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$this->status, $this->id]);
    }
    
    /**
     * Delete application
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
    
    /**
     * Check if candidate has already applied for job
     * @param string $candidateId
     * @param string $jobId
     * @return bool
     */
    public function hasAlreadyApplied($candidateId, $jobId) {
        $query = "SELECT COUNT(*) FROM " . $this->table . " 
                  WHERE candidate_id = ? AND job_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$candidateId, $jobId]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Check if job is still available for application
     * @param string $jobId
     * @return bool
     */
    private function isJobAvailable($jobId) {
        $query = "SELECT COUNT(*) FROM jobs 
                  WHERE job_id = ? AND status = 'เปิด' AND deadline >= CURDATE()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$jobId]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Get job details by ID
     * @param string $jobId
     * @return array|false
     */
    private function getJobById($jobId) {
        $query = "SELECT * FROM jobs WHERE job_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$jobId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get application statistics
     * @return array
     */
    public function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_applications,
                    COUNT(CASE WHEN status = 'รอพิจารณา' THEN 1 END) as pending,
                    COUNT(CASE WHEN status = 'อนุมัติ' THEN 1 END) as approved,
                    COUNT(CASE WHEN status = 'ไม่อนุมัติ' THEN 1 END) as rejected,
                    COUNT(DISTINCT candidate_id) as unique_candidates,
                    COUNT(DISTINCT job_id) as jobs_with_applications
                  FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get recent applications
     * @param int $limit
     * @return array
     */
    public function getRecent($limit = 10) {
        $query = "SELECT a.*, 
                         j.job_title,
                         c.company_name,
                         CONCAT(cand.first_name, ' ', cand.last_name) as candidate_name
                  FROM " . $this->table . " a
                  JOIN jobs j ON a.job_id = j.job_id
                  JOIN companies c ON j.company_id = c.company_id
                  JOIN candidates cand ON a.candidate_id = cand.candidate_id
                  ORDER BY a.application_date DESC
                  LIMIT ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>