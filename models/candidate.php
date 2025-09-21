<?php
/**
 * Candidate Model
 * Handle candidate (user) data operations
 */

require_once 'config/database.php';

class Candidate {
    private $conn;
    private $table = 'candidates';
    
    // Candidate properties
    public $candidate_id;
    public $first_name;
    public $last_name;
    public $email;
    public $password;
    public $is_admin;
    public $created_at;
    public $updated_at;
    
    public function __construct() {
        $this->conn = getDatabase();
    }
    
    /**
     * Get all candidates with application count (sorted by name)
     * @param bool $includeAdmin Include admin users
     * @return array
     */
    public function getAll($includeAdmin = false) {
        $query = "SELECT c.*, 
                         CONCAT(c.first_name, ' ', c.last_name) as full_name,
                         COUNT(a.id) as total_applications,
                         COUNT(CASE WHEN a.status = 'รอพิจารณา' THEN 1 END) as pending_applications,
                         COUNT(CASE WHEN a.status = 'อนุมัติ' THEN 1 END) as approved_applications
                  FROM " . $this->table . " c
                  LEFT JOIN applications a ON c.candidate_id = a.candidate_id";
        
        if (!$includeAdmin) {
            $query .= " WHERE c.is_admin = FALSE";
        }
        
        $query .= " GROUP BY c.candidate_id
                   ORDER BY c.first_name ASC, c.last_name ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get candidate by ID with application details
     * @param string $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT c.*, CONCAT(c.first_name, ' ', c.last_name) as full_name
                  FROM " . $this->table . " c
                  WHERE c.candidate_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get candidate with their job applications (sorted by job title/company/date)
     * @param string $id
     * @param string $sortBy Sort by: job_title, company_name, application_date
     * @return array|false
     */
    public function getByIdWithApplications($id, $sortBy = 'job_title') {
        $allowedSorts = ['job_title', 'company_name', 'application_date'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'job_title';
        }
        
        // Get candidate info
        $candidate = $this->getById($id);
        if (!$candidate) {
            return false;
        }
        
        // Get applications with job and company details
        $query = "SELECT a.*, j.job_title, j.job_description, j.deadline, j.status as job_status,
                         c.company_name, c.location as company_location
                  FROM applications a
                  JOIN jobs j ON a.job_id = j.job_id
                  JOIN companies c ON j.company_id = c.company_id
                  WHERE a.candidate_id = ?
                  ORDER BY ";
        
        switch ($sortBy) {
            case 'company_name':
                $query .= "c.company_name ASC, j.job_title ASC";
                break;
            case 'application_date':
                $query .= "a.application_date DESC";
                break;
            default:
                $query .= "j.job_title ASC, c.company_name ASC";
                break;
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $candidate['applications'] = $applications;
        return $candidate;
    }
    
    /**
     * Get candidate by email (for login)
     * @param string $email
     * @return array|false
     */
    public function getByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Authenticate candidate login
     * @param string $email
     * @param string $password
     * @return array|false
     */
    public function authenticate($email, $password) {
        $candidate = $this->getByEmail($email);
        if ($candidate && verifyPassword($password, $candidate['password'])) {
            // Remove password from returned data
            unset($candidate['password']);
            return $candidate;
        }
        return false;
    }
    
    /**
     * Check if candidate has already applied for a job
     * @param string $candidateId
     * @param string $jobId
     * @return bool
     */
    public function hasAppliedForJob($candidateId, $jobId) {
        $query = "SELECT COUNT(*) FROM applications WHERE candidate_id = ? AND job_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$candidateId, $jobId]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Get candidate application statistics
     * @param string $id
     * @return array
     */
    public function getApplicationStats($id) {
        $query = "SELECT 
                    COUNT(*) as total_applications,
                    COUNT(CASE WHEN a.status = 'รอพิจารณา' THEN 1 END) as pending,
                    COUNT(CASE WHEN a.status = 'อนุมัติ' THEN 1 END) as approved,
                    COUNT(CASE WHEN a.status = 'ไม่อนุมัติ' THEN 1 END) as rejected,
                    MIN(a.application_date) as first_application,
                    MAX(a.application_date) as latest_application
                  FROM applications a
                  WHERE a.candidate_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Search candidates by name or email
     * @param string $searchTerm
     * @param bool $includeAdmin
     * @return array
     */
    public function search($searchTerm, $includeAdmin = false) {
        $query = "SELECT c.*, 
                         CONCAT(c.first_name, ' ', c.last_name) as full_name,
                         COUNT(a.id) as total_applications
                  FROM " . $this->table . " c
                  LEFT JOIN applications a ON c.candidate_id = a.candidate_id
                  WHERE (c.first_name LIKE ? OR c.last_name LIKE ? OR c.email LIKE ?)";
        
        if (!$includeAdmin) {
            $query .= " AND c.is_admin = FALSE";
        }
        
        $query .= " GROUP BY c.candidate_id
                   ORDER BY c.first_name ASC, c.last_name ASC";
        
        $stmt = $this->conn->prepare($query);
        $searchTerm = "%{$searchTerm}%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Create new candidate
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (candidate_id, first_name, last_name, email, password, is_admin) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $this->candidate_id,
            $this->first_name,
            $this->last_name,
            $this->email,
            $this->password,
            $this->is_admin ? 1 : 0
        ]);
    }
    
    /**
     * Update candidate
     * @return bool
     */
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET first_name = ?, last_name = ?, email = ?";
        $params = [$this->first_name, $this->last_name, $this->email];
        
        // Update password only if provided
        if (!empty($this->password)) {
            $query .= ", password = ?";
            $params[] = $this->password;
        }
        
        $query .= " WHERE candidate_id = ?";
        $params[] = $this->candidate_id;
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($params);
    }
    
    /**
     * Delete candidate
     * @param string $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE candidate_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
    
    /**
     * Check if candidate exists
     * @param string $id
     * @return bool
     */
    public function exists($id) {
        $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE candidate_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Check if email exists (for registration validation)
     * @param string $email
     * @param string $excludeId Exclude this ID from check (for updates)
     * @return bool
     */
    public function emailExists($email, $excludeId = null) {
        $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE email = ?";
        $params = [$email];
        
        if ($excludeId) {
            $query .= " AND candidate_id != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Generate next available candidate ID
     * @return string
     */
    public function generateNextId() {
        $query = "SELECT candidate_id FROM " . $this->table . " ORDER BY candidate_id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $lastId = $stmt->fetchColumn();
        if ($lastId) {
            $nextId = (int)$lastId + 1;
        } else {
            $nextId = 30000001; // First candidate ID
        }
        
        return str_pad($nextId, 8, '0', STR_PAD_LEFT);
    }
    
    /**
     * Get admin users
     * @return array
     */
    public function getAdmins() {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE is_admin = TRUE 
                  ORDER BY first_name ASC, last_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>