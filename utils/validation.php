<?php
<?php
/**
 * Validation Utility Functions
 * Job Fair MVC System - Form and data validation functions
 */

/**
 * Validation class for form and data validation
 */
class Validator {
    private $data = [];
    private $errors = [];
    private $rules = [];
    
    /**
     * Constructor
     * @param array $data Data to validate
     */
    public function __construct($data = []) {
        $this->data = $data;
    }
    
    /**
     * Set data to validate
     * @param array $data Data array
     * @return self
     */
    public function setData($data) {
        $this->data = $data;
        return $this;
    }
    
    /**
     * Add validation rule
     * @param string $field Field name
     * @param string $rules Validation rules (separated by |)
     * @param string $label Field label for error messages
     * @return self
     */
    public function rule($field, $rules, $label = null) {
        $this->rules[$field] = [
            'rules' => explode('|', $rules),
            'label' => $label ?: $field
        ];
        return $this;
    }
    
    /**
     * Validate all fields
     * @return bool Validation result
     */
    public function validate() {
        $this->errors = [];
        
        foreach ($this->rules as $field => $config) {
            $value = $this->data[$field] ?? '';
            $rules = $config['rules'];
            $label = $config['label'];
            
            foreach ($rules as $rule) {
                if (!$this->validateSingleRule($field, $value, $rule, $label)) {
                    break; // Stop on first error for this field
                }
            }
        }
        
        return empty($this->errors);
    }
    
    /**
     * Validate single rule
     * @param string $field Field name
     * @param mixed $value Field value
     * @param string $rule Validation rule
     * @param string $label Field label
     * @return bool Validation result
     */
    private function validateSingleRule($field, $value, $rule, $label) {
        // Parse rule and parameters
        $ruleParts = explode(':', $rule);
        $ruleName = $ruleParts[0];
        $ruleParams = isset($ruleParts[1]) ? explode(',', $ruleParts[1]) : [];
        
        switch ($ruleName) {
            case 'required':
                if (empty($value) && $value !== '0') {
                    $this->addError($field, "{$label} จำเป็นต้องกรอก");
                    return false;
                }
                break;
                
            case 'email':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "{$label} รูปแบบอีเมลไม่ถูกต้อง");
                    return false;
                }
                break;
                
            case 'min':
                $min = (int) $ruleParams[0];
                if (!empty($value) && strlen($value) < $min) {
                    $this->addError($field, "{$label} ต้องมีความยาวอย่างน้อย {$min} ตัวอักษร");
                    return false;
                }
                break;
                
            case 'max':
                $max = (int) $ruleParams[0];
                if (!empty($value) && strlen($value) > $max) {
                    $this->addError($field, "{$label} ต้องมีความยาวไม่เกิน {$max} ตัวอักษร");
                    return false;
                }
                break;
                
            case 'numeric':
                if (!empty($value) && !is_numeric($value)) {
                    $this->addError($field, "{$label} ต้องเป็นตัวเลข");
                    return false;
                }
                break;
                
            case 'integer':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_INT)) {
                    $this->addError($field, "{$label} ต้องเป็นจำนวนเต็ม");
                    return false;
                }
                break;
                
            case 'phone':
                if (!empty($value) && !$this->validatePhone($value)) {
                    $this->addError($field, "{$label} รูปแบบเบอร์โทรไม่ถูกต้อง");
                    return false;
                }
                break;
                
            case 'url':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_URL)) {
                    $this->addError($field, "{$label} รูปแบบ URL ไม่ถูกต้อง");
                    return false;
                }
                break;
                
            case 'date':
                if (!empty($value) && !$this->validateDate($value)) {
                    $this->addError($field, "{$label} รูปแบบวันที่ไม่ถูกต้อง");
                    return false;
                }
                break;
                
            case 'match':
                $matchField = $ruleParams[0];
                $matchValue = $this->data[$matchField] ?? '';
                if ($value !== $matchValue) {
                    $this->addError($field, "{$label} ไม่ตรงกัน");
                    return false;
                }
                break;
                
            case 'unique':
                $table = $ruleParams[0];
                $column = $ruleParams[1] ?? $field;
                $excludeId = $ruleParams[2] ?? null;
                if (!empty($value) && !$this->validateUnique($value, $table, $column, $excludeId)) {
                    $this->addError($field, "{$label} มีอยู่ในระบบแล้ว");
                    return false;
                }
                break;
                
            case 'exists':
                $table = $ruleParams[0];
                $column = $ruleParams[1] ?? $field;
                if (!empty($value) && !$this->validateExists($value, $table, $column)) {
                    $this->addError($field, "{$label} ไม่พบในระบบ");
                    return false;
                }
                break;
                
            case 'in':
                $allowedValues = $ruleParams;
                if (!empty($value) && !in_array($value, $allowedValues)) {
                    $this->addError($field, "{$label} ต้องเป็นค่าที่อนุญาต: " . implode(', ', $allowedValues));
                    return false;
                }
                break;
                
            case 'alpha':
                if (!empty($value) && !preg_match('/^[a-zA-Zก-๙\s]+$/u', $value)) {
                    $this->addError($field, "{$label} ต้องเป็นตัวอักษรเท่านั้น");
                    return false;
                }
                break;
                
            case 'alphanumeric':
                if (!empty($value) && !preg_match('/^[a-zA-Z0-9ก-๙\s]+$/u', $value)) {
                    $this->addError($field, "{$label} ต้องเป็นตัวอักษรและตัวเลขเท่านั้น");
                    return false;
                }
                break;
                
            case 'password':
                if (!empty($value)) {
                    $result = $this->validatePasswordStrength($value);
                    if (!$result['valid']) {
                        foreach ($result['errors'] as $error) {
                            $this->addError($field, $error);
                        }
                        return false;
                    }
                }
                break;
                
            case 'file':
                if (isset($_FILES[$field]) && $_FILES[$field]['error'] !== UPLOAD_ERR_NO_FILE) {
                    $options = [];
                    if (isset($ruleParams[0])) $options['max_size'] = (int) $ruleParams[0] * 1024 * 1024; // MB to bytes
                    if (isset($ruleParams[1])) $options['allowed_types'] = explode(',', $ruleParams[1]);
                    
                    $result = $this->validateFile($_FILES[$field], $options);
                    if (!$result['valid']) {
                        foreach ($result['errors'] as $error) {
                            $this->addError($field, $error);
                        }
                        return false;
                    }
                }
                break;
        }
        
        return true;
    }
    
    /**
     * Add error message
     * @param string $field Field name
     * @param string $message Error message
     */
    private function addError($field, $message) {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        $this->errors[$field][] = $message;
    }
    
    /**
     * Get all errors
     * @return array Errors array
     */
    public function getErrors() {
        return $this->errors;
    }
    
    /**
     * Get errors for specific field
     * @param string $field Field name
     * @return array Field errors
     */
    public function getFieldErrors($field) {
        return $this->errors[$field] ?? [];
    }
    
    /**
     * Get first error for field
     * @param string $field Field name
     * @return string|null First error message
     */
    public function getFirstError($field) {
        $errors = $this->getFieldErrors($field);
        return !empty($errors) ? $errors[0] : null;
    }
    
    /**
     * Check if field has errors
     * @param string $field Field name
     * @return bool Has errors status
     */
    public function hasError($field) {
        return !empty($this->errors[$field]);
    }
    
    /**
     * Get all error messages as flat array
     * @return array All error messages
     */
    public function getAllErrors() {
        $allErrors = [];
        foreach ($this->errors as $fieldErrors) {
            $allErrors = array_merge($allErrors, $fieldErrors);
        }
        return $allErrors;
    }
    
    // ===== CUSTOM VALIDATION METHODS =====
    
    /**
     * Validate phone number
     * @param string $phone Phone number
     * @return bool Valid status
     */
    private function validatePhone($phone) {
        // Thai phone number patterns
        $patterns = [
            '/^0[689]\d{8}$/',      // Mobile: 06x, 08x, 09x
            '/^0[2-7]\d{7}$/',      // Landline: 02x-07x
            '/^\+66[689]\d{8}$/',   // International mobile
            '/^\+66[2-7]\d{8}$/'    // International landline
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $phone)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Validate date format
     * @param string $date Date string
     * @param string $format Date format
     * @return bool Valid status
     */
    private function validateDate($date, $format = 'Y-m-d') {
        $dateTime = DateTime::createFromFormat($format, $date);
        return $dateTime && $dateTime->format($format) === $date;
    }
    
    /**
     * Validate unique value in database
     * @param mixed $value Value to check
     * @param string $table Table name
     * @param string $column Column name
     * @param int|null $excludeId ID to exclude (for updates)
     * @return bool Unique status
     */
    private function validateUnique($value, $table, $column, $excludeId = null) {
        try {
            require_once __DIR__ . '/../database/connection.php';
            
            $sql = "SELECT COUNT(*) FROM {$table} WHERE {$column} = ?";
            $params = [$value];
            
            if ($excludeId) {
                $sql .= " AND id != ?";
                $params[] = $excludeId;
            }
            
            $count = dbFetchOne($sql, $params);
            return $count['COUNT(*)'] == 0;
            
        } catch (Exception $e) {
            error_log("Unique validation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Validate if value exists in database
     * @param mixed $value Value to check
     * @param string $table Table name
     * @param string $column Column name
     * @return bool Exists status
     */
    private function validateExists($value, $table, $column) {
        try {
            require_once __DIR__ . '/../database/connection.php';
            
            $sql = "SELECT COUNT(*) FROM {$table} WHERE {$column} = ?";
            $count = dbFetchOne($sql, [$value]);
            return $count['COUNT(*)'] > 0;
            
        } catch (Exception $e) {
            error_log("Exists validation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Validate password strength
     * @param string $password Password to validate
     * @return array Validation result
     */
    private function validatePasswordStrength($password) {
        $errors = [];
        
        // Length check
        if (strlen($password) < 8) {
            $errors[] = 'รหัสผ่านต้องมีความยาวอย่างน้อย 8 ตัวอักษร';
        }
        
        // Contains uppercase
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'รหัสผ่านต้องมีตัวอักษรพิมพ์ใหญ่อย่างน้อย 1 ตัว';
        }
        
        // Contains lowercase
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'รหัสผ่านต้องมีตัวอักษรพิมพ์เล็กอย่างน้อย 1 ตัว';
        }
        
        // Contains number
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'รหัสผ่านต้องมีตัวเลขอย่างน้อย 1 ตัว';
        }
        
        // Contains special character
        if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
            $errors[] = 'รหัสผ่านต้องมีอักขระพิเศษอย่างน้อย 1 ตัว (!@#$%^&*)';
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * Validate uploaded file
     * @param array $file $_FILES array element
     * @param array $options Validation options
     * @return array Validation result
     */
    private function validateFile($file, $options = []) {
        $errors = [];
        
        // Check if file was uploaded
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'ไฟล์ไม่ถูกอัพโหลดหรือเกิดข้อผิดพลาด';
            return ['valid' => false, 'errors' => $errors];
        }
        
        // File size validation
        if (isset($options['max_size']) && $file['size'] > $options['max_size']) {
            $maxSizeMB = round($options['max_size'] / (1024 * 1024), 2);
            $errors[] = "ขนาดไฟล์เกินกำหนด (สูงสุด {$maxSizeMB} MB)";
        }
        
        // File type validation
        if (isset($options['allowed_types'])) {
            $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($fileType, $options['allowed_types'])) {
                $errors[] = 'ประเภทไฟล์ไม่ถูกต้อง (อนุญาต: ' . implode(', ', $options['allowed_types']) . ')';
            }
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
}

// ===== GLOBAL VALIDATION FUNCTIONS =====

/**
 * Quick validation function
 * @param array $data Data to validate
 * @param array $rules Validation rules
 * @return array Validation result
 */
function validate($data, $rules) {
    $validator = new Validator($data);
    
    foreach ($rules as $field => $rule) {
        if (is_array($rule)) {
            $validator->rule($field, $rule['rules'], $rule['label'] ?? null);
        } else {
            $validator->rule($field, $rule);
        }
    }
    
    return [
        'valid' => $validator->validate(),
        'errors' => $validator->getErrors()
    ];
}

/**
 * Validate single field
 * @param mixed $value Value to validate
 * @param string $rules Validation rules
 * @param string $label Field label
 * @return array Validation result
 */
function validateField($value, $rules, $label = 'Field') {
    $validator = new Validator(['field' => $value]);
    $validator->rule('field', $rules, $label);
    
    return [
        'valid' => $validator->validate(),
        'errors' => $validator->getFieldErrors('field')
    ];
}

/**
 * Validate user registration data
 * @param array $data User data
 * @return array Validation result
 */
function validateUserRegistration($data) {
    $validator = new Validator($data);
    
    $validator
        ->rule('email', 'required|email|unique:users,email', 'อีเมล')
        ->rule('password', 'required|password', 'รหัสผ่าน')
        ->rule('confirm_password', 'required|match:password', 'ยืนยันรหัสผ่าน')
        ->rule('full_name', 'required|min:2|max:100|alpha', 'ชื่อ-นามสกุล')
        ->rule('phone', 'phone', 'เบอร์โทรศัพท์')
        ->rule('role', 'required|in:user,employer', 'ประเภทผู้ใช้');
    
    return [
        'valid' => $validator->validate(),
        'errors' => $validator->getErrors()
    ];
}

/**
 * Validate user login data
 * @param array $data Login data
 * @return array Validation result
 */
function validateUserLogin($data) {
    $validator = new Validator($data);
    
    $validator
        ->rule('email', 'required|email', 'อีเมล')
        ->rule('password', 'required', 'รหัสผ่าน');
    
    return [
        'valid' => $validator->validate(),
        'errors' => $validator->getErrors()
    ];
}

/**
 * Validate job posting data
 * @param array $data Job data
 * @return array Validation result
 */
function validateJobData($data) {
    $validator = new Validator($data);
    
    $validator
        ->rule('title', 'required|min:5|max:200', 'ชื่อตำแหน่งงาน')
        ->rule('company_name', 'required|min:2|max:100', 'ชื่อบริษัท')
        ->rule('description', 'required|min:50', 'รายละเอียดงาน')
        ->rule('requirements', 'required|min:20', 'คุณสมบัติผู้สมัคร')
        ->rule('location', 'required|max:100', 'สถานที่ทำงาน')
        ->rule('category', 'required|max:50', 'หมวดหมู่งาน')
        ->rule('work_type', 'required|in:full-time,part-time,contract,internship', 'ประเภทงาน')
        ->rule('salary_min', 'numeric|min:0', 'เงินเดือนขั้นต่ำ')
        ->rule('salary_max', 'numeric|min:0', 'เงินเดือนสูงสุด')
        ->rule('expires_at', 'required|date', 'วันหมดเขตสมัคร');
    
    return [
        'valid' => $validator->validate(),
        'errors' => $validator->getErrors()
    ];
}

/**
 * Validate job application data
 * @param array $data Application data
 * @return array Validation result
 */
function validateJobApplication($data) {
    $validator = new Validator($data);
    
    $validator
        ->rule('job_id', 'required|integer|exists:jobs,id', 'ตำแหน่งงาน')
        ->rule('cover_letter', 'min:50|max:2000', 'จดหมายสมัครงาน')
        ->rule('resume', 'file:5,pdf,doc,docx', 'เรซูเม่');
    
    return [
        'valid' => $validator->validate(),
        'errors' => $validator->getErrors()
    ];
}

/**
 * Validate profile update data
 * @param array $data Profile data
 * @param int $userId Current user ID
 * @return array Validation result
 */
function validateProfileUpdate($data, $userId) {
    $validator = new Validator($data);
    
    $validator
        ->rule('email', "required|email|unique:users,email,{$userId}", 'อีเมล')
        ->rule('full_name', 'required|min:2|max:100|alpha', 'ชื่อ-นามสกุล')
        ->rule('phone', 'phone', 'เบอร์โทรศัพท์')
        ->rule('address', 'max:500', 'ที่อยู่')
        ->rule('website', 'url', 'เว็บไซต์')
        ->rule('linkedin', 'url', 'LinkedIn')
        ->rule('profile_image', 'file:2,jpg,jpeg,png', 'รูปโปรไฟล์');
    
    // Password validation (only if provided)
    if (!empty($data['new_password'])) {
        $validator
            ->rule('current_password', 'required', 'รหัสผ่านปัจจุบัน')
            ->rule('new_password', 'required|password', 'รหัสผ่านใหม่')
            ->rule('confirm_password', 'required|match:new_password', 'ยืนยันรหัสผ่านใหม่');
    }
    
    return [
        'valid' => $validator->validate(),
        'errors' => $validator->getErrors()
    ];
}

/**
 * Validate search parameters
 * @param array $data Search data
 * @return array Validation result
 */
function validateSearchParams($data) {
    $validator = new Validator($data);
    
    $validator
        ->rule('keyword', 'max:100', 'คำค้นหา')
        ->rule('category', 'max:50', 'หมวดหมู่')
        ->rule('location', 'max:100', 'สถานที่')
        ->rule('work_type', 'in:full-time,part-time,contract,internship', 'ประเภทงาน')
        ->rule('salary_min', 'numeric|min:0', 'เงินเดือนขั้นต่ำ')
        ->rule('salary_max', 'numeric|min:0', 'เงินเดือนสูงสุด')
        ->rule('page', 'integer|min:1', 'หน้า')
        ->rule('limit', 'integer|min:1|max:100', 'จำนวนต่อหน้า');
    
    return [
        'valid' => $validator->validate(),
        'errors' => $validator->getErrors()
    ];
}

/**
 * Validate contact form data
 * @param array $data Contact data
 * @return array Validation result
 */
function validateContactForm($data) {
    $validator = new Validator($data);
    
    $validator
        ->rule('name', 'required|min:2|max:100|alpha', 'ชื่อ')
        ->rule('email', 'required|email', 'อีเมล')
        ->rule('subject', 'required|min:5|max:200', 'หัวเรื่อง')
        ->rule('message', 'required|min:20|max:2000', 'ข้อความ')
        ->rule('phone', 'phone', 'เบอร์โทรศัพท์');
    
    return [
        'valid' => $validator->validate(),
        'errors' => $validator->getErrors()
    ];
}

/**
 * Validate email format
 * @param string $email Email address
 * @return bool Valid status
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate Thai phone number
 * @param string $phone Phone number
 * @return bool Valid status
 */
function isValidThaiPhone($phone) {
    $patterns = [
        '/^0[689]\d{8}$/',      // Mobile
        '/^0[2-7]\d{7}$/',      // Landline
        '/^\+66[689]\d{8}$/',   // International mobile
        '/^\+66[2-7]\d{8}$/'    // International landline
    ];
    
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $phone)) {
            return true;
        }
    }
    
    return false;
}

/**
 * Validate Thai ID number
 * @param string $idNumber Thai ID number
 * @return bool Valid status
 */
function isValidThaiID($idNumber) {
    // Remove spaces and dashes
    $idNumber = preg_replace('/[\s\-]/', '', $idNumber);
    
    // Must be exactly 13 digits
    if (!preg_match('/^\d{13}$/', $idNumber)) {
        return false;
    }
    
    // Calculate checksum
    $sum = 0;
    for ($i = 0; $i < 12; $i++) {
        $sum += (int) $idNumber[$i] * (13 - $i);
    }
    
    $checkDigit = (11 - ($sum % 11)) % 10;
    
    return $checkDigit == (int) $idNumber[12];
}

/**
 * Validate URL format
 * @param string $url URL to validate
 * @return bool Valid status
 */
function isValidURL($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Validate date format
 * @param string $date Date string
 * @param string $format Expected format
 * @return bool Valid status
 */
function isValidDate($date, $format = 'Y-m-d') {
    $dateTime = DateTime::createFromFormat($format, $date);
    return $dateTime && $dateTime->format($format) === $date;
}

/**
 * Validate age range
 * @param string $birthDate Birth date (Y-m-d)
 * @param int $minAge Minimum age
 * @param int $maxAge Maximum age
 * @return bool Valid status
 */
function isValidAge($birthDate, $minAge = 18, $maxAge = 65) {
    if (!isValidDate($birthDate)) {
        return false;
    }
    
    $birth = new DateTime($birthDate);
    $today = new DateTime();
    $age = $today->diff($birth)->y;
    
    return $age >= $minAge && $age <= $maxAge;
}

/**
 * Validate Thai text (allows Thai characters, English, numbers, spaces, basic punctuation)
 * @param string $text Text to validate
 * @return bool Valid status
 */
function isValidThaiText($text) {
    return preg_match('/^[a-zA-Z0-9ก-๙\s\.,\-\(\)\[\]]+$/u', $text);
}

/**
 * Validate username format
 * @param string $username Username
 * @return bool Valid status
 */
function isValidUsername($username) {
    // 3-20 characters, alphanumeric, underscore, hyphen
    return preg_match('/^[a-zA-Z0-9_-]{3,20}$/', $username);
}

/**
 * Validate file size
 * @param int $fileSize File size in bytes
 * @param int $maxSize Maximum size in bytes
 * @return bool Valid status
 */
function isValidFileSize($fileSize, $maxSize) {
    return $fileSize <= $maxSize;
}

/**
 * Validate file extension
 * @param string $filename Filename
 * @param array $allowedExtensions Allowed extensions
 * @return bool Valid status
 */
function isValidFileExtension($filename, $allowedExtensions) {
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($extension, array_map('strtolower', $allowedExtensions));
}

/**
 * Get validation error HTML
 * @param array $errors Validation errors
 * @param string $field Field name
 * @return string HTML error display
 */
function getValidationErrorHtml($errors, $field) {
    if (empty($errors[$field])) {
        return '';
    }
    
    $html = '<div class="invalid-feedback d-block">';
    foreach ($errors[$field] as $error) {
        $html .= '<div>' . htmlspecialchars($error) . '</div>';
    }
    $html .= '</div>';
    
    return $html;
}

/**
 * Get validation error class for input field
 * @param array $errors Validation errors
 * @param string $field Field name
 * @return string CSS class
 */
function getValidationClass($errors, $field) {
    return !empty($errors[$field]) ? 'is-invalid' : '';
}

/**
 * Sanitize and validate input array
 * @param array $data Input data
 * @param array $rules Validation rules
 * @return array Processed data with validation results
 */
function processInput($data, $rules) {
    $processed = [
        'data' => [],
        'valid' => true,
        'errors' => []
    ];
    
    foreach ($rules as $field => $rule) {
        $value = $data[$field] ?? '';
        
        // Sanitize based on rule type
        if (strpos($rule, 'email') !== false) {
            $value = filter_var($value, FILTER_SANITIZE_EMAIL);
        } elseif (strpos($rule, 'numeric') !== false || strpos($rule, 'integer') !== false) {
            $value = filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        } elseif (strpos($rule, 'url') !== false) {
            $value = filter_var($value, FILTER_SANITIZE_URL);
        } else {
            $value = htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
        }
        
        $processed['data'][$field] = $value;
    }
    
    // Validate
    $validation = validate($processed['data'], $rules);
    $processed['valid'] = $validation['valid'];
    $processed['errors'] = $validation['errors'];
    
    return $processed;
}
?>