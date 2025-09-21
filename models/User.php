<?php
/**
 * User Model - จัดการข้อมูลผู้ใช้งาน
 * Handle user data operations and business logic
 */

class User {
    private $db;
    private $table = 'users';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get user by ID
     */
    public function findById($id) {
        $sql = "SELECT u.*, 
                       COUNT(DISTINCT a.id) as total_applications,
                       MAX(a.applied_at) as last_application_date
                FROM {$this->table} u
                LEFT JOIN applications a ON u.id = a.user_id
                WHERE u.id = ?
                GROUP BY u.id";
        
        return $this->db->queryOne($sql, [$id]);
    }
    
    /**
     * Get user by email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = ? AND is_active = 1";
        return $this->db->queryOne($sql, [$email]);
    }
    
    /**
     * Create new user
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (
                    first_name, last_name, email, phone, address, 
                    password, is_active, email_verified, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, 1, 0, NOW())";
        
        $params = [
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'] ?? '',
            $data['address'] ?? '',
            password_hash($data['password'], PASSWORD_DEFAULT)
        ];
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Update user profile
     */
    public function update($id, $data) {
        $allowedFields = ['first_name', 'last_name', 'phone', 'address', 'birth_date', 'gender'];
        $updateFields = [];
        $params = [];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateFields[] = "{$field} = ?";
                $params[] = $data[$field];
            }
        }
        
        if (empty($updateFields)) {
            return false;
        }
        
        $updateFields[] = "updated_at = NOW()";
        $params[] = $id;
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $updateFields) . " WHERE id = ?";
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Update user password
     */
    public function updatePassword($id, $newPassword) {
        $sql = "UPDATE {$this->table} SET password = ?, updated_at = NOW() WHERE id = ?";
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->db->execute($sql, [$hashedPassword, $id]);
    }
    
    /**
     * Verify user password
     */
    public function verifyPassword($id, $password) {
        $user = $this->findById($id);
        if (!$user) return false;
        
        return password_verify($password, $user['password']);
    }
    
    /**
     * Get all users with pagination
     */
    public function getAll($page = 1, $perPage = 10, $filters = []) {
        $conditions = [];
        $params = [];
        
        // Apply filters
        if (!empty($filters['search'])) {
            $conditions[] = "(first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
            $search = '%' . $filters['search'] . '%';
            $params[] = $search;
            $params[] = $search;
            $params[] = $search;
        }
        
        if (isset($filters['is_active'])) {
            $conditions[] = "is_active = ?";
            $params[] = $filters['is_active'];
        }
        
        if (!empty($filters['date_from'])) {
            $conditions[] = "created_at >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $conditions[] = "created_at <= ?";
            $params[] = $filters['date_to'] . ' 23:59:59';
        }
        
        $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        
        $sql = "SELECT u.*, 
                       COUNT(DISTINCT a.id) as total_applications,
                       MAX(a.applied_at) as last_application_date
                FROM {$this->table} u
                LEFT JOIN applications a ON u.id = a.user_id
                {$whereClause}
                GROUP BY u.id
                ORDER BY u.created_at DESC";
        
        return $this->db->paginate($sql, $params, $page, $perPage);
    }
    
    /**
     * Get user statistics
     */
    public function getStats() {
        $stats = [];
        
        // Total users
        $result = $this->db->queryOne("SELECT COUNT(*) as total FROM {$this->table}");
        $stats['total_users'] = $result['total'];
        
        // Active users
        $result = $this->db->queryOne("SELECT COUNT(*) as total FROM {$this->table} WHERE is_active = 1");
        $stats['active_users'] = $result['total'];
        
        // New users this month
        $result = $this->db->queryOne(
            "SELECT COUNT(*) as total FROM {$this->table} 
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)"
        );
        $stats['new_users_month'] = $result['total'];
        
        // Users with applications
        $result = $this->db->queryOne(
            "SELECT COUNT(DISTINCT u.id) as total 
             FROM {$this->table} u 
             INNER JOIN applications a ON u.id = a.user_id"
        );
        $stats['users_with_applications'] = $result['total'];
        
        return $stats;
    }
    
    /**
     * Activate/Deactivate user
     */
    public function toggleStatus($id, $status) {
        $sql = "UPDATE {$this->table} SET is_active = ?, updated_at = NOW() WHERE id = ?";
        return $this->db->execute($sql, [$status, $id]);
    }
    
    /**
     * Delete user (soft delete)
     */
    public function delete($id) {
        $sql = "UPDATE {$this->table} SET is_active = 0, deleted_at = NOW() WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    /**
     * Get user applications
     */
    public function getApplications($userId, $page = 1, $perPage = 10) {
        $sql = "SELECT a.*, j.title, j.company_name, j.location, j.salary_min, j.salary_max
                FROM applications a
                INNER JOIN jobs j ON a.job_id = j.id
                WHERE a.user_id = ?
                ORDER BY a.applied_at DESC";
        
        return $this->db->paginate($sql, [$userId], $page, $perPage);
    }
    
    /**
     * Get user's recent activity
     */
    public function getRecentActivity($userId, $limit = 10) {
        $sql = "SELECT action, description, created_at
                FROM user_activity_logs
                WHERE user_id = ?
                ORDER BY created_at DESC
                LIMIT ?";
        
        return $this->db->query($sql, [$userId, $limit]);
    }
    
    /**
     * Update user's last login
     */
    public function updateLastLogin($id) {
        $sql = "UPDATE {$this->table} SET last_login = NOW() WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    /**
     * Check if email exists
     */
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT id FROM {$this->table} WHERE email = ?";
        $params = [$email];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $result = $this->db->queryOne($sql, $params);
        return !empty($result);
    }
    
    /**
     * Get users by role
     */
    public function getByRole($role = 'user', $limit = null) {
        $sql = "SELECT * FROM {$this->table} WHERE is_admin = ? AND is_active = 1 ORDER BY created_at DESC";
        $params = [$role === 'admin' ? 1 : 0];
        
        if ($limit) {
            $sql .= " LIMIT ?";
            $params[] = $limit;
        }
        
        return $this->db->query($sql, $params);
    }
    
    /**
     * Search users
     */
    public function search($query, $limit = 20) {
        $searchTerm = '%' . $query . '%';
        
        $sql = "SELECT id, first_name, last_name, email, created_at
                FROM {$this->table}
                WHERE (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)
                  AND is_active = 1
                ORDER BY 
                  CASE 
                    WHEN first_name LIKE ? THEN 1
                    WHEN last_name LIKE ? THEN 2
                    WHEN email LIKE ? THEN 3
                    ELSE 4
                  END,
                  first_name ASC
                LIMIT ?";
        
        $params = [
            $searchTerm, $searchTerm, $searchTerm,  // WHERE conditions
            $searchTerm, $searchTerm, $searchTerm,  // ORDER BY conditions
            $limit
        ];
        
        return $this->db->query($sql, $params);
    }
    
    /**
     * Get user profile completion percentage
     */
    public function getProfileCompletion($userId) {
        $user = $this->findById($userId);
        if (!$user) return 0;
        
        $fields = [
            'first_name', 'last_name', 'email', 'phone', 
            'address', 'birth_date', 'gender'
        ];
        
        $completed = 0;
        $total = count($fields);
        
        foreach ($fields as $field) {
            if (!empty($user[$field])) {
                $completed++;
            }
        }
        
        return round(($completed / $total) * 100);
    }
    
    /**
     * Get user's job preferences
     */
    public function getJobPreferences($userId) {
        $sql = "SELECT * FROM user_job_preferences WHERE user_id = ?";
        return $this->db->queryOne($sql, [$userId]);
    }
    
    /**
     * Update user's job preferences
     */
    public function updateJobPreferences($userId, $preferences) {
        // Check if preferences exist
        $existing = $this->getJobPreferences($userId);
        
        if ($existing) {
            // Update existing preferences
            $sql = "UPDATE user_job_preferences 
                    SET preferred_categories = ?, preferred_locations = ?, 
                        salary_expectation = ?, work_type = ?, updated_at = NOW()
                    WHERE user_id = ?";
            $params = [
                json_encode($preferences['categories'] ?? []),
                json_encode($preferences['locations'] ?? []),
                $preferences['salary'] ?? null,
                $preferences['work_type'] ?? 'full_time',
                $userId
            ];
        } else {
            // Insert new preferences
            $sql = "INSERT INTO user_job_preferences 
                    (user_id, preferred_categories, preferred_locations, 
                     salary_expectation, work_type, created_at)
                    VALUES (?, ?, ?, ?, ?, NOW())";
            $params = [
                $userId,
                json_encode($preferences['categories'] ?? []),
                json_encode($preferences['locations'] ?? []),
                $preferences['salary'] ?? null,
                $preferences['work_type'] ?? 'full_time'
            ];
        }
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Get recommended jobs for user
     */
    public function getRecommendedJobs($userId, $limit = 10) {
        $preferences = $this->getJobPreferences($userId);
        
        if (!$preferences) {
            // Return latest jobs if no preferences
            $sql = "SELECT * FROM jobs WHERE is_active = 1 ORDER BY created_at DESC LIMIT ?";
            return $this->db->query($sql, [$limit]);
        }
        
        $categories = json_decode($preferences['preferred_categories'] ?? '[]', true);
        $locations = json_decode($preferences['preferred_locations'] ?? '[]', true);
        
        $conditions = ['j.is_active = 1'];
        $params = [];
        
        if (!empty($categories)) {
            $placeholders = str_repeat('?,', count($categories) - 1) . '?';
            $conditions[] = "j.category IN ($placeholders)";
            $params = array_merge($params, $categories);
        }
        
        if (!empty($locations)) {
            $locationConditions = [];
            foreach ($locations as $location) {
                $locationConditions[] = "j.location LIKE ?";
                $params[] = '%' . $location . '%';
            }
            $conditions[] = '(' . implode(' OR ', $locationConditions) . ')';
        }
        
        if (!empty($preferences['salary_expectation'])) {
            $conditions[] = "(j.salary_max IS NULL OR j.salary_max >= ?)";
            $params[] = $preferences['salary_expectation'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        $sql = "SELECT j.*, 
                       CASE WHEN j.category IN ('" . implode("','", $categories) . "') THEN 1 ELSE 0 END as category_match
                FROM jobs j
                WHERE {$whereClause}
                ORDER BY category_match DESC, j.created_at DESC
                LIMIT ?";
        
        $params[] = $limit;
        
        return $this->db->query($sql, $params);
    }
    
    /**
     * Validate user data
     */
    public function validate($data, $isUpdate = false) {
        $errors = [];
        
        // Required fields for new users
        if (!$isUpdate) {
            $required = ['first_name', 'last_name', 'email', 'password'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    $errors[] = "กรุณากรอก" . $this->getFieldLabel($field);
                }
            }
        }
        
        // Validate email format
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "รูปแบบอีเมลไม่ถูกต้อง";
        }
        
        // Validate phone format
        if (!empty($data['phone']) && !preg_match('/^[0-9\-\+\(\)\s]+$/', $data['phone'])) {
            $errors[] = "รูปแบบหมายเลขโทรศัพท์ไม่ถูกต้อง";
        }
        
        // Validate password strength
        if (!empty($data['password'])) {
            if (strlen($data['password']) < 6) {
                $errors[] = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
            }
            
            if (!preg_match('/[A-Za-z]/', $data['password']) || !preg_match('/[0-9]/', $data['password'])) {
                $errors[] = "รหัสผ่านต้องมีทั้งตัวอักษรและตัวเลข";
            }
        }
        
        // Validate birth date
        if (!empty($data['birth_date'])) {
            $birthDate = DateTime::createFromFormat('Y-m-d', $data['birth_date']);
            if (!$birthDate) {
                $errors[] = "รูปแบบวันเกิดไม่ถูกต้อง";
            } elseif ($birthDate > new DateTime()) {
                $errors[] = "วันเกิดไม่สามารถเป็นอนาคตได้";
            }
        }
        
        return $errors;
    }
    
    /**
     * Get field labels for validation messages
     */
    private function getFieldLabel($field) {
        $labels = [
            'first_name' => 'ชื่อ',
            'last_name' => 'นามสกุล',
            'email' => 'อีเมล',
            'password' => 'รหัสผ่าน',
            'phone' => 'หมายเลขโทรศัพท์',
            'address' => 'ที่อยู่'
        ];
        
        return $labels[$field] ?? $field;
    }
}
?><?php
/**
 * User Model - จัดการข้อมูลผู้ใช้งาน
 * Handle user data operations and business logic
 */

class User {
    private $db;
    private $table = 'users';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get user by ID
     */
    public function findById($id) {
        $sql = "SELECT u.*, 
                       COUNT(DISTINCT a.id) as total_applications,
                       MAX(a.applied_at) as last_application_date
                FROM {$this->table} u
                LEFT JOIN applications a ON u.id = a.user_id
                WHERE u.id = ?
                GROUP BY u.id";
        
        return $this->db->queryOne($sql, [$id]);
    }
    
    /**
     * Get user by email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = ? AND is_active = 1";
        return $this->db->queryOne($sql, [$email]);
    }
    
    /**
     * Create new user
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (
                    first_name, last_name, email, phone, address, 
                    password, is_active, email_verified, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, 1, 0, NOW())";
        
        $params = [
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'] ?? '',
            $data['address'] ?? '',
            password_hash($data['password'], PASSWORD_DEFAULT)
        ];
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Update user profile
     */
    public function update($id, $data) {
        $allowedFields = ['first_name', 'last_name', 'phone', 'address', 'birth_date', 'gender'];
        $updateFields = [];
        $params = [];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateFields[] = "{$field} = ?";
                $params[] = $data[$field];
            }
        }
        
        if (empty($updateFields)) {
            return false;
        }
        
        $updateFields[] = "updated_at = NOW()";
        $params[] = $id;
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $updateFields) . " WHERE id = ?";
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Update user password
     */
    public function updatePassword($id, $newPassword) {
        $sql = "UPDATE {$this->table} SET password = ?, updated_at = NOW() WHERE id = ?";
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->db->execute($sql, [$hashedPassword, $id]);
    }
    
    /**
     * Verify user password
     */
    public function verifyPassword($id, $password) {
        $user = $this->findById($id);
        if (!$user) return false;
        
        return password_verify($password, $user['password']);
    }
    
    /**
     * Get all users with pagination
     */
    public function getAll($page = 1, $perPage = 10, $filters = []) {
        $conditions = [];
        $params = [];
        
        // Apply filters
        if (!empty($filters['search'])) {
            $conditions[] = "(first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
            $search = '%' . $filters['search'] . '%';
            $params[] = $search;
            $params[] = $search;
            $params[] = $search;
        }
        
        if (isset($filters['is_active'])) {
            $conditions[] = "is_active = ?";
            $params[] = $filters['is_active'];
        }
        
        if (!empty($filters['date_from'])) {
            $conditions[] = "created_at >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $conditions[] = "created_at <= ?";
            $params[] = $filters['date_to'] . ' 23:59:59';
        }
        
        $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        
        $sql = "SELECT u.*, 
                       COUNT(DISTINCT a.id) as total_applications,
                       MAX(a.applied_at) as last_application_date
                FROM {$this->table} u
                LEFT JOIN applications a ON u.id = a.user_id
                {$whereClause}
                GROUP BY u.id
                ORDER BY u.created_at DESC";
        
        return $this->db->paginate($sql, $params, $page, $perPage);
    }
    
    /**
     * Get user statistics
     */
    public function getStats() {
        $stats = [];
        
        // Total users
        $result = $this->db->queryOne("SELECT COUNT(*) as total FROM {$this->table}");
        $stats['total_users'] = $result['total'];
        
        // Active users
        $result = $this->db->queryOne("SELECT COUNT(*) as total FROM {$this->table} WHERE is_active = 1");
        $stats['active_users'] = $result['total'];
        
        // New users this month
        $result = $this->db->queryOne(
            "SELECT COUNT(*) as total FROM {$this->table} 
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)"
        );
        $stats['new_users_month'] = $result['total'];
        
        // Users with applications
        $result = $this->db->queryOne(
            "SELECT COUNT(DISTINCT u.id) as total 
             FROM {$this->table} u 
             INNER JOIN applications a ON u.id = a.user_id"
        );
        $stats['users_with_applications'] = $result['total'];
        
        return $stats;
    }
    
    /**
     * Activate/Deactivate user
     */
    public function toggleStatus($id, $status) {
        $sql = "UPDATE {$this->table} SET is_active = ?, updated_at = NOW() WHERE id = ?";
        return $this->db->execute($sql, [$status, $id]);
    }
    
    /**
     * Delete user (soft delete)
     */
    public function delete($id) {
        $sql = "UPDATE {$this->table} SET is_active = 0, deleted_at = NOW() WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    /**
     * Get user applications
     */
    public function getApplications($userId, $page = 1, $perPage = 10) {
        $sql = "SELECT a.*, j.title, j.company_name, j.location, j.salary_min, j.salary_max
                FROM applications a
                INNER JOIN jobs j ON a.job_id = j.id
                WHERE a.user_id = ?
                ORDER BY a.applied_at DESC";
        
        return $this->db->paginate($sql, [$userId], $page, $perPage);
    }
    
    /**
     * Get user's recent activity
     */
    public function getRecentActivity($userId, $limit = 10) {
        $sql = "SELECT action, description, created_at
                FROM user_activity_logs
                WHERE user_id = ?
                ORDER BY created_at DESC
                LIMIT ?";
        
        return $this->db->query($sql, [$userId, $limit]);
    }
    
    /**
     * Update user's last login
     */
    public function updateLastLogin($id) {
        $sql = "UPDATE {$this->table} SET last_login = NOW() WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    /**
     * Check if email exists
     */
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT id FROM {$this->table} WHERE email = ?";
        $params = [$email];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $result = $this->db->queryOne($sql, $params);
        return !empty($result);
    }
    
    /**
     * Get users by role
     */
    public function getByRole($role = 'user', $limit = null) {
        $sql = "SELECT * FROM {$this->table} WHERE is_admin = ? AND is_active = 1 ORDER BY created_at DESC";
        $params = [$role === 'admin' ? 1 : 0];
        
        if ($limit) {
            $sql .= " LIMIT ?";
            $params[] = $limit;
        }
        
        return $this->db->query($sql, $params);
    }
    
    /**
     * Search users
     */
    public function search($query, $limit = 20) {
        $searchTerm = '%' . $query . '%';
        
        $sql = "SELECT id, first_name, last_name, email, created_at
                FROM {$this->table}
                WHERE (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)
                  AND is_active = 1
                ORDER BY 
                  CASE 
                    WHEN first_name LIKE ? THEN 1
                    WHEN last_name LIKE ? THEN 2
                    WHEN email LIKE ? THEN 3
                    ELSE 4
                  END,
                  first_name ASC
                LIMIT ?";
        
        $params = [
            $searchTerm, $searchTerm, $searchTerm,  // WHERE conditions
            $searchTerm, $searchTerm, $searchTerm,  // ORDER BY conditions
            $limit
        ];
        
        return $this->db->query($sql, $params);
    }
    
    /**
     * Get user profile completion percentage
     */
    public function getProfileCompletion($userId) {
        $user = $this->findById($userId);
        if (!$user) return 0;
        
        $fields = [
            'first_name', 'last_name', 'email', 'phone', 
            'address', 'birth_date', 'gender'
        ];
        
        $completed = 0;
        $total = count($fields);
        
        foreach ($fields as $field) {
            if (!empty($user[$field])) {
                $completed++;
            }
        }
        
        return round(($completed / $total) * 100);
    }
    
    /**
     * Get user's job preferences
     */
    public function getJobPreferences($userId) {
        $sql = "SELECT * FROM user_job_preferences WHERE user_id = ?";
        return $this->db->queryOne($sql, [$userId]);
    }
    
    /**
     * Update user's job preferences
     */
    public function updateJobPreferences($userId, $preferences) {
        // Check if preferences exist
        $existing = $this->getJobPreferences($userId);
        
        if ($existing) {
            // Update existing preferences
            $sql = "UPDATE user_job_preferences 
                    SET preferred_categories = ?, preferred_locations = ?, 
                        salary_expectation = ?, work_type = ?, updated_at = NOW()
                    WHERE user_id = ?";
            $params = [
                json_encode($preferences['categories'] ?? []),
                json_encode($preferences['locations'] ?? []),
                $preferences['salary'] ?? null,
                $preferences['work_type'] ?? 'full_time',
                $userId
            ];
        } else {
            // Insert new preferences
            $sql = "INSERT INTO user_job_preferences 
                    (user_id, preferred_categories, preferred_locations, 
                     salary_expectation, work_type, created_at)
                    VALUES (?, ?, ?, ?, ?, NOW())";
            $params = [
                $userId,
                json_encode($preferences['categories'] ?? []),
                json_encode($preferences['locations'] ?? []),
                $preferences['salary'] ?? null,
                $preferences['work_type'] ?? 'full_time'
            ];
        }
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Get recommended jobs for user
     */
    public function getRecommendedJobs($userId, $limit = 10) {
        $preferences = $this->getJobPreferences($userId);
        
        if (!$preferences) {
            // Return latest jobs if no preferences
            $sql = "SELECT * FROM jobs WHERE is_active = 1 ORDER BY created_at DESC LIMIT ?";
            return $this->db->query($sql, [$limit]);
        }
        
        $categories = json_decode($preferences['preferred_categories'] ?? '[]', true);
        $locations = json_decode($preferences['preferred_locations'] ?? '[]', true);
        
        $conditions = ['j.is_active = 1'];
        $params = [];
        
        if (!empty($categories)) {
            $placeholders = str_repeat('?,', count($categories) - 1) . '?';
            $conditions[] = "j.category IN ($placeholders)";
            $params = array_merge($params, $categories);
        }
        
        if (!empty($locations)) {
            $locationConditions = [];
            foreach ($locations as $location) {
                $locationConditions[] = "j.location LIKE ?";
                $params[] = '%' . $location . '%';
            }
            $conditions[] = '(' . implode(' OR ', $locationConditions) . ')';
        }
        
        if (!empty($preferences['salary_expectation'])) {
            $conditions[] = "(j.salary_max IS NULL OR j.salary_max >= ?)";
            $params[] = $preferences['salary_expectation'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        $sql = "SELECT j.*, 
                       CASE WHEN j.category IN ('" . implode("','", $categories) . "') THEN 1 ELSE 0 END as category_match
                FROM jobs j
                WHERE {$whereClause}
                ORDER BY category_match DESC, j.created_at DESC
                LIMIT ?";
        
        $params[] = $limit;
        
        return $this->db->query($sql, $params);
    }
    
    /**
     * Validate user data
     */
    public function validate($data, $isUpdate = false) {
        $errors = [];
        
        // Required fields for new users
        if (!$isUpdate) {
            $required = ['first_name', 'last_name', 'email', 'password'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    $errors[] = "กรุณากรอก" . $this->getFieldLabel($field);
                }
            }
        }
        
        // Validate email format
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "รูปแบบอีเมลไม่ถูกต้อง";
        }
        
        // Validate phone format
        if (!empty($data['phone']) && !preg_match('/^[0-9\-\+\(\)\s]+$/', $data['phone'])) {
            $errors[] = "รูปแบบหมายเลขโทรศัพท์ไม่ถูกต้อง";
        }
        
        // Validate password strength
        if (!empty($data['password'])) {
            if (strlen($data['password']) < 6) {
                $errors[] = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
            }
            
            if (!preg_match('/[A-Za-z]/', $data['password']) || !preg_match('/[0-9]/', $data['password'])) {
                $errors[] = "รหัสผ่านต้องมีทั้งตัวอักษรและตัวเลข";
            }
        }
        
        // Validate birth date
        if (!empty($data['birth_date'])) {
            $birthDate = DateTime::createFromFormat('Y-m-d', $data['birth_date']);
            if (!$birthDate) {
                $errors[] = "รูปแบบวันเกิดไม่ถูกต้อง";
            } elseif ($birthDate > new DateTime()) {
                $errors[] = "วันเกิดไม่สามารถเป็นอนาคตได้";
            }
        }
        
        return $errors;
    }
    
    /**
     * Get field labels for validation messages
     */
    private function getFieldLabel($field) {
        $labels = [
            'first_name' => 'ชื่อ',
            'last_name' => 'นามสกุล',
            'email' => 'อีเมล',
            'password' => 'รหัสผ่าน',
            'phone' => 'หมายเลขโทรศัพท์',
            'address' => 'ที่อยู่'
        ];
        
        return $labels[$field] ?? $field;
    }
}
?>