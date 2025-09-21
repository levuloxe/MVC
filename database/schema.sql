-- Job Fair MVC Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS job_fair_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE job_fair_mvc;

-- Drop tables if exist (for fresh install)
DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS jobs;
DROP TABLE IF EXISTS candidates;
DROP TABLE IF EXISTS companies;

-- Companies table
CREATE TABLE companies (
    company_id VARCHAR(8) NOT NULL PRIMARY KEY COMMENT 'รหัสบริษัท 8 หลัก ไม่ขึ้นต้นด้วย 0',
    company_name VARCHAR(255) NOT NULL COMMENT 'ชื่อบริษัท',
    email VARCHAR(255) NOT NULL COMMENT 'อีเมลติดต่อ',
    location VARCHAR(500) NOT NULL COMMENT 'สถานที่ตั้งบริษัท',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Constraints
    CONSTRAINT chk_company_id_format CHECK (company_id REGEXP '^[1-9][0-9]{7}$'),
    CONSTRAINT chk_company_email_format CHECK (email LIKE '%@%.%')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Jobs table  
CREATE TABLE jobs (
    job_id VARCHAR(8) NOT NULL PRIMARY KEY COMMENT 'รหัสตำแหน่งงาน 8 หลัก ไม่ขึ้นต้นด้วย 0',
    job_title VARCHAR(255) NOT NULL COMMENT 'ชื่อตำแหน่งงาน',
    job_description TEXT NOT NULL COMMENT 'รายละเอียดงาน',
    company_id VARCHAR(8) NOT NULL COMMENT 'รหัสบริษัท',
    deadline DATE NOT NULL COMMENT 'วันสุดท้ายรับสมัคร',
    status ENUM('เปิด', 'ปิด') NOT NULL DEFAULT 'เปิด' COMMENT 'สถานะการรับสมัคร',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign Keys
    FOREIGN KEY (company_id) REFERENCES companies(company_id) ON DELETE CASCADE ON UPDATE CASCADE,
    
    -- Constraints
    CONSTRAINT chk_job_id_format CHECK (job_id REGEXP '^[1-9][0-9]{7}$'),
    CONSTRAINT chk_deadline_future CHECK (deadline >= CURDATE())
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Candidates table
CREATE TABLE candidates (
    candidate_id VARCHAR(8) NOT NULL PRIMARY KEY COMMENT 'รหัสผู้สมัคร 8 หลัก ไม่ขึ้นต้นด้วย 0',
    first_name VARCHAR(100) NOT NULL COMMENT 'ชื่อ',
    last_name VARCHAR(100) NOT NULL COMMENT 'นามสกุล',
    email VARCHAR(255) NOT NULL UNIQUE COMMENT 'อีเมล',
    password VARCHAR(255) NOT NULL COMMENT 'รหัสผ่าน',
    is_admin BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'สถานะแอดมิน',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Constraints
    CONSTRAINT chk_candidate_id_format CHECK (candidate_id REGEXP '^[1-9][0-9]{7}$'),
    CONSTRAINT chk_candidate_email_format CHECK (email LIKE '%@%.%'),
    CONSTRAINT chk_name_not_empty CHECK (TRIM(first_name) != '' AND TRIM(last_name) != '')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Applications table
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT 'รหัสใบสมัครงาน',
    job_id VARCHAR(8) NOT NULL COMMENT 'รหัสตำแหน่งงาน',
    candidate_id VARCHAR(8) NOT NULL COMMENT 'รหัสผู้สมัคร',
    application_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'วันที่สมัคร',
    status ENUM('รอพิจารณา', 'อนุมัติ', 'ไม่อนุมัติ') DEFAULT 'รอพิจารณา' COMMENT 'สถานะใบสมัคร',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign Keys
    FOREIGN KEY (job_id) REFERENCES jobs(job_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (candidate_id) REFERENCES candidates(candidate_id) ON DELETE CASCADE ON UPDATE CASCADE,
    
    -- Unique constraint - ผู้สมัครคนหนึ่งสมัครงานตำแหน่งเดียวกันได้แค่ครั้งเดียว
    UNIQUE KEY unique_application (job_id, candidate_id),
    
    -- Index for better performance
    INDEX idx_candidate_applications (candidate_id),
    INDEX idx_job_applications (job_id),
    INDEX idx_application_date (application_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create indexes for better performance
CREATE INDEX idx_companies_name ON companies(company_name);
CREATE INDEX idx_jobs_title ON jobs(job_title);
CREATE INDEX idx_jobs_deadline ON jobs(deadline);
CREATE INDEX idx_jobs_status ON jobs(status);
CREATE INDEX idx_candidates_name ON candidates(first_name, last_name);
CREATE INDEX idx_candidates_email ON candidates(email);

-- Show tables created
SHOW TABLES;

-- Display table structures
DESCRIBE companies;
DESCRIBE jobs;  
DESCRIBE candidates;
DESCRIBE applications;