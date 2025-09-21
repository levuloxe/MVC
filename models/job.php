<?php
/**
 * Job Model  
 * Handle job position data operations
 */

require_once 'config/database.php';

class Job {
    private $conn;
    private $table = 'jobs';
    
    // Job properties
    public $job_id;
    public $job_title;
    public $job_description;
    public $company_id;
    public $deadline;
    public $status;
    public $created_at;
    public $updated_at;
    
    public function __construct() {
        $this->conn = getDatabase();
    }
    
    /**
     * Get all jobs with company information
     * @param string $status Filter by status (optional)
     * @return array
     */
    public function getAll($status = null) {
        $query = "SELECT j.*, c.company_name, c.location as company_location
                  FROM " . $this->table . " j
                  JOIN companies c ON j.company_id = c.company_id";
        
        if ($status) {
            $query .= " WHERE j.status = ?";
        }
        
        $query .= " ORDER BY j.job_title ASC, c.company_name ASC";
        
        $stmt = $this->conn->prepare($query);
        if ($status) {
            $stmt->execute([$status]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get only open jobs (for public viewing)
     * @param string $sortBy Sort by field (job_title, company_name, deadline)
     * @return array
     */
    public function getOpenJobs($sortBy = 'job_title') {
        $allowedSorts = ['job_title', 'company_name', 'deadline'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'job_title';
        }
        
        $query = "SELECT j.*, c.company_name, c.location as company_location,
                         COUNT(a.id) as application_count
                  FROM " . $this->table . " j
                  JOIN companies c ON j.company_id = c.company_id
                  LEFT JOIN applications a ON j.job_id = a.job_id
                  WHERE j.status = 'เปิด' AND j.deadline >= CURDATE()
                  GROUP BY j.job_id
                  ORDER BY ";
        
        switch ($sortBy) {
            case 'company_name':
                $query .= "c.company_name ASC, j.job_title ASC";
                break;
            case 'deadline':
                $query .= "j.deadline ASC, j.job_title ASC";
                break;
            default:
                $query .= "j.job_title ASC, c.company_name ASC";
                break;
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get job by ID with company info
     * @param string $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT j.*, c.company_name, c.email as company_email, c.location as company_location
                  FROM " . $this->table . " j
                  JOIN companies c ON j.company_id = c.company_id
                  WHERE j.job_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get jobs by company ID
     * @param string $companyId
     * @return array
     */
    public function getByCompanyId($companyId) {
        $query = "SELECT j.*, c.company_name
                  FROM " . $this->table . " j
                  JOIN companies c ON j.company_id = c.company_id
                  WHERE j.company_id = ?
                  ORDER BY j.job_title ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$companyId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get application count for a job
     * @param string $jobId
     * @return int
     */
    public function getApplicationCount($jobId) {
        $query = "SELECT COUNT(*) FROM applications WHERE job_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$jobId]);
        return (int)$stmt->fetchColumn();
    }
    
    /**
     * Get jobs with application statistics
     * @return array
     */
    public function getAllWithStats() {
        $query = "SELECT j.*, c.company_name,
                         COUNT(a.id) as total_applications,
                         COUNT(CASE WHEN a.status = 'รอพิจารณา' THEN 1 END) as pending_applications,
                         COUNT(CASE WHEN a.status = 'อนุมัติ' THEN 1 END) as approved_applications
                  FROM " . $this->table . " j
                  JOIN companies c ON j.company_id = c.company_id
                  LEFT JOIN applications a ON j.job_id = a.job_id
                  GROUP BY j.job_id
                  ORDER BY j.job_title ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Search jobs by title or description
     * @param string $searchTerm
     * @param string $status
     * @return array
     */
    public function search($searchTerm, $status = null) {
        $query = "SELECT j.*, c.company_name, c.location as company_location
                  FROM " . $this->table . " j
                  JOIN companies c ON j.company_id = c.company_id
                  WHERE (j.job_title LIKE ? OR j.job_description LIKE ? OR c.company_name LIKE ?)";
        
        if ($status) {
            $query .= " AND j.status = ?";
        }
        
        $query .= " ORDER BY j.job_title ASC";
        
        $stmt = $this->conn->prepare($query);
        $searchTerm = "%{$searchTerm}%";
        
        if ($status) {
            $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $status]);
        } else {
            $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Check if job is open and not expired
     * @param string $jobId
     * @return bool
     */
    public function isAvailableForApplication($jobId) {
        $query = "SELECT COUNT(*) FROM " . $this->table . " 
                  WHERE job_id = ? AND status = 'เปิด' AND deadline >= CURDATE()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$jobId]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Create new job
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (job_id, job_title, job_description, company_id, deadline, status) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $this->job_id,
            $this->job_title,
            $this->job_description,
            $this->company_id,
            $this->deadline,
            $this->status
        ]);
    }
    
    /**
     * Update job
     * @return bool
     */
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET job_title = ?, job_description = ?, company_id = ?, deadline = ?, status = ?
                  WHERE job_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $this->job_title,
            $this->job_description,
            $this->company_id,
            $this->deadline,
            $this->status,
            $this->job_id
        ]);
    }
    
    /**
     * Delete job
     * @param string $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE job_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
    
    /**
     * Check if job exists
     * @param string $id
     * @return bool
     */
    public function exists($id) {
        $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE job_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Generate next available job ID
     * @return string
     */
    public function generateNextId() {
        $query = "SELECT job_id FROM " . $this->table . " ORDER BY job_id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $lastId = $stmt->fetchColumn();
        if ($lastId) {
            $nextId = (int)$lastId + 1;
        } else {
            $nextId = 20000001; // First job ID
        }
        
        return str_pad($nextId, 8, '0', STR_PAD_LEFT);
    }
}
?>