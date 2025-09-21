<?php
/**
 * Company Model
 * Handle company data operations
 */

require_once 'config/database.php';

class Company {
    private $conn;
    private $table = 'companies';
    
    // Company properties
    public $company_id;
    public $company_name;
    public $email;
    public $location;
    public $created_at;
    public $updated_at;
    
    public function __construct() {
        $this->conn = getDatabase();
    }
    
    /**
     * Get all companies
     * @return array
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY company_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get company by ID
     * @param string $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE company_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get company with job count
     * @return array
     */
    public function getAllWithJobCount() {
        $query = "SELECT c.*, 
                         COUNT(j.job_id) as total_jobs,
                         COUNT(CASE WHEN j.status = 'เปิด' THEN 1 END) as open_jobs
                  FROM " . $this->table . " c
                  LEFT JOIN jobs j ON c.company_id = j.company_id
                  GROUP BY c.company_id, c.company_name, c.email, c.location
                  ORDER BY c.company_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Search companies by name
     * @param string $searchTerm
     * @return array
     */
    public function search($searchTerm) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE company_name LIKE ? OR location LIKE ?
                  ORDER BY company_name ASC";
        $stmt = $this->conn->prepare($query);
        $searchTerm = "%{$searchTerm}%";
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Create new company
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (company_id, company_name, email, location) 
                  VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $this->company_id,
            $this->company_name,
            $this->email,
            $this->location
        ]);
    }
    
    /**
     * Update company
     * @return bool
     */
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET company_name = ?, email = ?, location = ?
                  WHERE company_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $this->company_name,
            $this->email,
            $this->location,
            $this->company_id
        ]);
    }
    
    /**
     * Delete company
     * @param string $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE company_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
    
    /**
     * Check if company exists
     * @param string $id
     * @return bool
     */
    public function exists($id) {
        $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE company_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Validate company ID format
     * @param string $id
     * @return bool
     */
    public function validateId($id) {
        return validateID($id);
    }
    
    /**
     * Generate next available company ID
     * @return string
     */
    public function generateNextId() {
        $query = "SELECT company_id FROM " . $this->table . " ORDER BY company_id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $lastId = $stmt->fetchColumn();
        if ($lastId) {
            $nextId = (int)$lastId + 1;
        } else {
            $nextId = 10000001; // First company ID
        }
        
        return str_pad($nextId, 8, '0', STR_PAD_LEFT);
    }
}
?>