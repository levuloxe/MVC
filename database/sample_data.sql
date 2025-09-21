-- Job Fair MVC Sample Data
-- Insert sample data for testing

USE job_fair_mvc;

-- Clear existing data (if any)
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE applications;
TRUNCATE TABLE jobs;
TRUNCATE TABLE candidates;
TRUNCATE TABLE companies;
SET FOREIGN_KEY_CHECKS = 1;

-- Insert sample companies (≥2 บริษัทตามโจทย์)
INSERT INTO companies (company_id, company_name, email, location) VALUES
('10000001', 'Tech Solutions Co., Ltd.', 'hr@techsolutions.com', 'อาคารสาทรซิตี้ทาวเวอร์ ชั้น 25 ถนนสาทรใต้ กรุงเทพฯ 10120'),
('10000002', 'Digital Innovation Inc.', 'careers@digitalinnovation.com', '399 หมู่ 1 ถนนช้างคลาน ตำบลช้างคลาน อำเภอเมือง เชียงใหม่ 50100'),
('10000003', 'Smart Systems Ltd.', 'jobs@smartsystems.com', '88/99 หมู่ 2 ตำบลราไวย์ อำเภอเมือง ภูเก็ต 83130'),
('12345678', 'Future Technology Corp.', 'recruit@futuretech.co.th', '456 ถนนสุขุมวิท แขวงคลองเตย กรุงเทพฯ 10110'),
('98765432', 'Innovative Solutions Group', 'hr@innovativesolutions.com', '789 ถนนพระราม 4 แขวงสุริยวงศ์ กรุงเทพฯ 10500');

-- Insert sample jobs (≥10 ตำแหน่งตามโจทย์)
INSERT INTO jobs (job_id, job_title, job_description, company_id, deadline, status) VALUES
-- Tech Solutions Co., Ltd.
('20000001', 'Senior Software Developer', 'พัฒนาเว็บแอปพลิเคชันด้วย PHP, Laravel, JavaScript และ MySQL สำหรับระบบองค์กร มีประสบการณ์อย่างน้อย 3 ปี', '10000001', '2025-12-31', 'เปิด'),
('20000002', 'Data Analyst', 'วิเคราะห์ข้อมูลทางธุรกิจ สร้างรายงานและ Dashboard ด้วย SQL, Python, Power BI', '10000001', '2025-11-30', 'เปิด'),
('20000003', 'UI/UX Designer', 'ออกแบบ User Interface และ User Experience สำหรับเว็บไซต์และแอปพลิเคชัน ใช้ Figma, Adobe XD', '10000001', '2025-10-15', 'เปิด'),
('20000004', 'Quality Assurance Engineer', 'ทดสอบซอฟต์แวร์ เขียน Test Case และ Automated Testing ด้วย Selenium', '10000001', '2025-09-30', 'ปิด'),

-- Digital Innovation Inc.
('20000005', 'Project Manager', 'บริหารโครงการพัฒนาซอฟต์แวร์ ประสานงานทีม วางแผนและติดตามผล มีประสบการณ์ Agile/Scrum', '10000002', '2025-12-15', 'เปิด'),
('20000006', 'DevOps Engineer', 'จัดการ CI/CD Pipeline, Docker, Kubernetes, AWS/Azure Cloud Infrastructure', '10000002', '2025-11-20', 'เปิด'),
('20000007', 'Mobile App Developer', 'พัฒนาแอปพลิเคชันมือถือ iOS และ Android ด้วย Swift, Kotlin หรือ React Native', '10000002', '2025-10-30', 'เปิด'),
('20000008', 'Cybersecurity Specialist', 'รักษาความปลอดภัยระบบสารสนเทศ ตรวจสอบช่องโหว่ และป้องกันการโจมตี', '10000002', '2025-11-15', 'เปิด'),

-- Smart Systems Ltd.  
('20000009', 'System Administrator', 'ดูแลระบบเซิร์ฟเวอร์ Linux/Windows, Network Infrastructure, Backup & Recovery', '10000003', '2025-12-20', 'เปิด'),
('20000010', 'Database Administrator', 'ออกแบบและดูแลฐานข้อมูล MySQL, PostgreSQL, Oracle ให้มีประสิทธิภาพสูงสุด', '10000003', '2025-11-25', 'เปิด'),
('20000011', 'Network Engineer', 'ออกแบบและติดตั้งระบบเครือข่าย LAN/WAN, Firewall, Router, Switch', '10000003', '2025-12-10', 'เปิด'),
('20000012', 'Business Analyst', 'วิเคราะห์ความต้องการทางธุรกิจ เขียน Requirement และประสานงานระหว่างผู้ใช้กับทีมพัฒนา', '10000003', '2025-12-05', 'เปิด'),

-- Future Technology Corp.
('20000013', 'Full Stack Developer', 'พัฒนาเว็บแอปพลิเคชันครบวงจร Frontend (React, Vue.js) และ Backend (Node.js, Python)', '12345678', '2025-12-25', 'เปิด'),
('20000014', 'AI/ML Engineer', 'พัฒนาระบบ Machine Learning และ Artificial Intelligence ด้วย Python, TensorFlow, PyTorch', '12345678', '2025-11-18', 'เปิด');

-- Insert sample candidates (≥10 คน + 1 admin ตามโจทย์)
INSERT INTO candidates (candidate_id, first_name, last_name, email, password, is_admin) VALUES
-- Admin user
('30000001', 'ผู้ดูแล', 'ระบบ', 'admin@jobfair.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', TRUE),

-- Regular candidates
('30000002', 'สมชาย', 'ใจดี', 'somchai.jaidee@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE),
('30000003', 'สมหญิง', 'รักงาน', 'somying.rakngaan@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE),
('30000004', 'วิชัย', 'เก่งจริง', 'wichai.kengjing@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE),
('30000005', 'นิดา', 'ทำดี', 'nida.tamdee@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE),
('30000006', 'ประเทือง', 'ขยัน', 'prateung.kayan@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE),
('30000007', 'มาลี', 'สวยงาม', 'malee.suayngam@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE),
('30000008', 'สุรชัย', 'มั่นคง', 'surachai.mankong@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE),
('30000009', 'วิภา', 'เฉียบแหลม', 'wipa.chiablaem@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE),
('30000010', 'ธนา', 'รวยเงิน', 'thana.ruayngern@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE),
('30000011', 'กิตติ', 'มีชื่อ', 'kitti.meechue@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE),
('30000012', 'อนุชา', 'น้องใหม่', 'anucha.nongmai@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE),
('30000013', 'ปริยา', 'ฉลาด', 'pariya.chalad@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE),
('30000014', 'รัชต์', 'เด็กดี', 'rat.dekdee@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', FALSE);

-- Insert sample applications (ข้อมูลการสมัครงาน)
INSERT INTO applications (job_id, candidate_id, application_date, status) VALUES
-- Software Developer position
('20000001', '30000002', '2025-09-15 10:30:00', 'รอพิจารณา'),
('20000001', '30000003', '2025-09-16 14:20:00', 'รอพิจารณา'),
('20000001', '30000004', '2025-09-17 09:15:00', 'อนุมัติ'),

-- Data Analyst position  
('20000002', '30000002', '2025-09-18 11:45:00', 'รอพิจารณา'),
('20000002', '30000005', '2025-09-19 16:30:00', 'รอพิจารณา'),

-- UI/UX Designer position
('20000003', '30000006', '2025-09-20 08:20:00', 'รอพิจารณา'),
('20000003', '30000007', '2025-09-20 13:10:00', 'อนุมัติ'),

-- Project Manager position
('20000005', '30000008', '2025-09-21 10:00:00', 'รอพิจารณา'),
('20000005', '30000009', '2025-09-21 15:45:00', 'รอพิจารณา'),

-- DevOps Engineer position
('20000006', '30000010', '2025-09-22 09:30:00', 'รอพิจารณา'),
('20000006', '30000011', '2025-09-22 14:15:00', 'รอพิจารณา'),

-- Mobile App Developer position  
('20000007', '30000012', '2025-09-23 11:20:00', 'รอพิจารณา'),
('20000007', '30000013', '2025-09-23 16:00:00', 'อนุมัติ'),

-- System Administrator position
('20000009', '30000014', '2025-09-24 10:45:00', 'รอพิจารณา'),

-- Multiple applications from same candidates
('20000010', '30000002', '2025-09-25 12:30:00', 'รอพิจารณา'), -- somchai สมัคร DBA ด้วย
('20000011', '30000004', '2025-09-25 14:20:00', 'รอพิจารณา'), -- wichai สมัคร Network Engineer ด้วย
('20000012', '30000006', '2025-09-26 09:15:00', 'รอพิจารณา'); -- prateung สมัคร Business Analyst ด้วย

-- Display summary of inserted data
SELECT 'Companies' as TableName, COUNT(*) as RecordCount FROM companies
UNION ALL
SELECT 'Jobs', COUNT(*) FROM jobs  
UNION ALL
SELECT 'Candidates', COUNT(*) FROM candidates
UNION ALL
SELECT 'Applications', COUNT(*) FROM applications;

-- Show jobs with application counts
SELECT 
    j.job_id,
    j.job_title,
    c.company_name,
    j.deadline,
    j.status,
    COUNT(a.id) as application_count
FROM jobs j
LEFT JOIN companies c ON j.company_id = c.company_id
LEFT JOIN applications a ON j.job_id = a.job_id
GROUP BY j.job_id, j.job_title, c.company_name, j.deadline, j.status
ORDER BY c.company_name, j.job_title;

-- Show candidates with their application counts  
SELECT 
    cand.candidate_id,
    CONCAT(cand.first_name, ' ', cand.last_name) as full_name,
    cand.email,
    cand.is_admin,
    COUNT(app.id) as applications_count
FROM candidates cand
LEFT JOIN applications app ON cand.candidate_id = app.candidate_id
GROUP BY cand.candidate_id, cand.first_name, cand.last_name, cand.email, cand.is_admin
ORDER BY cand.first_name, cand.last_name;