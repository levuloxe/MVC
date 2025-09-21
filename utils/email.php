<?php
<?php
/**
 * Email Utility Class
 * Job Fair MVC System - Email sending and template management
 */

require_once __DIR__ . '/../config/email.php';

class EmailService {
    private $host;
    private $port;
    private $username;
    private $password;
    private $encryption;
    private $fromEmail;
    private $fromName;
    private $debug;
    
    /**
     * Constructor - Initialize email configuration
     */
    public function __construct() {
        // Load email configuration
        $this->host = defined('MAIL_HOST') ? MAIL_HOST : 'localhost';
        $this->port = defined('MAIL_PORT') ? MAIL_PORT : 587;
        $this->username = defined('MAIL_USERNAME') ? MAIL_USERNAME : '';
        $this->password = defined('MAIL_PASSWORD') ? MAIL_PASSWORD : '';
        $this->encryption = defined('MAIL_ENCRYPTION') ? MAIL_ENCRYPTION : 'tls';
        $this->fromEmail = defined('MAIL_FROM') ? MAIL_FROM : 'noreply@jobfair.local';
        $this->fromName = defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'Job Fair System';
        $this->debug = defined('MAIL_DEBUG') ? MAIL_DEBUG : false;
    }
    
    /**
     * Send email using PHP's mail() function (fallback)
     * @param string $to Recipient email
     * @param string $subject Email subject
     * @param string $body Email body (HTML)
     * @param array $headers Additional headers
     * @return bool Success status
     */
    public function sendMail($to, $subject, $body, $headers = []) {
        try {
            // Prepare headers
            $defaultHeaders = [
                'From' => "{$this->fromName} <{$this->fromEmail}>",
                'Reply-To' => $this->fromEmail,
                'Content-Type' => 'text/html; charset=UTF-8',
                'MIME-Version' => '1.0',
                'X-Mailer' => 'Job Fair MVC System'
            ];
            
            $allHeaders = array_merge($defaultHeaders, $headers);
            
            // Convert headers array to string
            $headerString = '';
            foreach ($allHeaders as $key => $value) {
                $headerString .= "{$key}: {$value}\r\n";
            }
            
            // Send email
            $result = mail($to, $subject, $body, trim($headerString));
            
            if ($this->debug) {
                error_log("Email sent to {$to}: " . ($result ? 'Success' : 'Failed'));
            }
            
            return $result;
            
        } catch (Exception $e) {
            error_log("Email send error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send email using SMTP (requires additional setup)
     * @param string $to Recipient email
     * @param string $subject Email subject
     * @param string $body Email body (HTML)
     * @return bool Success status
     */
    public function sendSMTP($to, $subject, $body) {
        // Basic SMTP implementation (would need PHPMailer or similar in production)
        try {
            // For now, fallback to mail()
            return $this->sendMail($to, $subject, $body);
        } catch (Exception $e) {
            error_log("SMTP send error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send welcome email to new user
     * @param array $user User data
     * @return bool Success status
     */
    public function sendWelcomeEmail($user) {
        $subject = 'ยินดีต้อนรับเข้าสู่ระบบหางาน Job Fair';
        $body = $this->getWelcomeTemplate($user);
        
        return $this->sendMail($user['email'], $subject, $body);
    }
    
    /**
     * Send password reset email
     * @param array $user User data
     * @param string $resetToken Reset token
     * @return bool Success status
     */
    public function sendPasswordResetEmail($user, $resetToken) {
        $subject = 'รีเซ็ตรหัสผ่าน - Job Fair System';
        $body = $this->getPasswordResetTemplate($user, $resetToken);
        
        return $this->sendMail($user['email'], $subject, $body);
    }
    
    /**
     * Send job application notification to employer
     * @param array $job Job data
     * @param array $applicant Applicant data
     * @param array $application Application data
     * @return bool Success status
     */
    public function sendJobApplicationNotification($job, $applicant, $application) {
        $employer = $this->getEmployerByJobId($job['id']);
        if (!$employer) return false;
        
        $subject = "มีใบสมัครงานใหม่: {$job['title']}";
        $body = $this->getJobApplicationTemplate($job, $applicant, $application);
        
        return $this->sendMail($employer['email'], $subject, $body);
    }
    
    /**
     * Send application status update to applicant
     * @param array $application Application data
     * @param string $newStatus New status
     * @return bool Success status
     */
    public function sendApplicationStatusUpdate($application, $newStatus) {
        $applicant = $this->getUserById($application['user_id']);
        $job = $this->getJobById($application['job_id']);
        
        if (!$applicant || !$job) return false;
        
        $statusText = $this->getStatusText($newStatus);
        $subject = "อัปเดตสถานะใบสมัครงาน: {$job['title']}";
        $body = $this->getApplicationStatusTemplate($application, $job, $statusText);
        
        return $this->sendMail($applicant['email'], $subject, $body);
    }
    
    /**
     * Send job expiration notification
     * @param array $job Job data
     * @return bool Success status
     */
    public function sendJobExpirationNotification($job) {
        $employer = $this->getEmployerByJobId($job['id']);
        if (!$employer) return false;
        
        $subject = "แจ้งเตือนงานใกล้หมดอายุ: {$job['title']}";
        $body = $this->getJobExpirationTemplate($job);
        
        return $this->sendMail($employer['email'], $subject, $body);
    }
    
    /**
     * Send bulk email to multiple recipients
     * @param array $recipients Array of email addresses
     * @param string $subject Email subject
     * @param string $body Email body
     * @return array Results array with success/failure counts
     */
    public function sendBulkEmail($recipients, $subject, $body) {
        $results = [
            'total' => count($recipients),
            'success' => 0,
            'failed' => 0,
            'errors' => []
        ];
        
        foreach ($recipients as $email) {
            if ($this->sendMail($email, $subject, $body)) {
                $results['success']++;
            } else {
                $results['failed']++;
                $results['errors'][] = $email;
            }
            
            // Add small delay to prevent spam detection
            usleep(100000); // 0.1 second
        }
        
        return $results;
    }
    
    /**
     * Validate email address
     * @param string $email Email to validate
     * @return bool Valid status
     */
    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Test email configuration
     * @return bool Success status
     */
    public function testEmailConfig() {
        $testEmail = $this->fromEmail;
        $subject = 'Test Email Configuration';
        $body = '<p>This is a test email to verify email configuration.</p>';
        
        return $this->sendMail($testEmail, $subject, $body);
    }
    
    // ===== EMAIL TEMPLATES =====
    
    /**
     * Get welcome email template
     * @param array $user User data
     * @return string HTML template
     */
    private function getWelcomeTemplate($user) {
        $loginUrl = $this->getBaseUrl() . '/index.php?page=auth&action=login';
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>ยินดีต้อนรับ</title>
            <style>
                body { font-family: 'Sarabun', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #667eea; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
                .footer { text-align: center; color: #666; margin-top: 20px; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🎉 ยินดีต้อนรับเข้าสู่ระบบ Job Fair</h1>
                </div>
                <div class='content'>
                    <h2>สวัสดี คุณ{$user['full_name']}!</h2>
                    <p>ขอบคุณที่ลงทะเบียนเข้าใช้งานระบบหางาน Job Fair ของเรา</p>
                    
                    <h3>ข้อมูลบัญชีของคุณ:</h3>
                    <ul>
                        <li><strong>อีเมล:</strong> {$user['email']}</li>
                        <li><strong>ชื่อ:</strong> {$user['full_name']}</li>
                        <li><strong>ประเภทผู้ใช้:</strong> " . ($user['role'] == 'employer' ? 'นายจ้าง' : 'ผู้หางาน') . "</li>
                        <li><strong>วันที่ลงทะเบียน:</strong> " . date('d/m/Y H:i', strtotime($user['created_at'])) . "</li>
                    </ul>
                    
                    <h3>เริ่มต้นใช้งาน:</h3>
                    <p>คุณสามารถเข้าสู่ระบบและเริ่มใช้งานได้ทันที</p>
                    <a href='{$loginUrl}' class='btn'>เข้าสู่ระบบ</a>
                    
                    <h3>คุณสมบัติที่น่าสนใจ:</h3>
                    <ul>
                        <li>🔍 ค้นหางานที่ตรงใจ</li>
                        <li>📄 สมัครงานออนไลน์</li>
                        <li>📊 ติดตามสถานะใบสมัคร</li>
                        <li>💼 จัดการโปรไฟล์</li>
                    </ul>
                    
                    <p>หากมีคำถามหรือต้องการความช่วยเหลือ กรุณาติดต่อทีมงานของเรา</p>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " Job Fair MVC System. สงวนลิขสิทธิ์.</p>
                    <p>อีเมลนี้ส่งโดยอัตโนมัติ กรุณาอย่าตอบกลับ</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Get password reset email template
     * @param array $user User data
     * @param string $resetToken Reset token
     * @return string HTML template
     */
    private function getPasswordResetTemplate($user, $resetToken) {
        $resetUrl = $this->getBaseUrl() . "/index.php?page=auth&action=reset&token={$resetToken}";
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>รีเซ็ตรหัสผ่าน</title>
            <style>
                body { font-family: 'Sarabun', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #dc3545; color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #dc3545; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
                .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 15px 0; }
                .footer { text-align: center; color: #666; margin-top: 20px; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🔒 รีเซ็ตรหัสผ่าน</h1>
                </div>
                <div class='content'>
                    <h2>สวัสดี คุณ{$user['full_name']}</h2>
                    <p>คุณได้ขอรีเซ็ตรหัสผ่านสำหรับบัญชี: <strong>{$user['email']}</strong></p>
                    
                    <p>คลิกปุ่มด้านล่างเพื่อสร้างรหัสผ่านใหม่:</p>
                    <a href='{$resetUrl}' class='btn'>รีเซ็ตรหัสผ่าน</a>
                    
                    <div class='warning'>
                        <strong>⚠️ ข้อมูลสำคัญ:</strong>
                        <ul>
                            <li>ลิงก์นี้จะหมดอายุภายใน 1 ชั่วโมง</li>
                            <li>ใช้ได้เพียงครั้งเดียวเท่านั้น</li>
                            <li>หากคุณไม่ได้ขอรีเซ็ตรหัสผ่าน กรุณาเพิกเฉยอีเมลนี้</li>
                        </ul>
                    </div>
                    
                    <p><small>หากปุ่มด้านบนไม่ทำงาน ให้คัดลอกลิงก์นี้ไปวางในเบราว์เซอร์:</small></p>
                    <p><small><a href='{$resetUrl}'>{$resetUrl}</a></small></p>
                    
                    <p>หากมีคำถาม กรุณาติดต่อทีมงานของเรา</p>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " Job Fair MVC System. สงวนลิขสิทธิ์.</p>
                    <p>อีเมลนี้ส่งโดยอัตโนมัติ กรุณาอย่าตอบกลับ</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Get job application notification template
     * @param array $job Job data
     * @param array $applicant Applicant data
     * @param array $application Application data
     * @return string HTML template
     */
    private function getJobApplicationTemplate($job, $applicant, $application) {
        $applicationUrl = $this->getBaseUrl() . "/index.php?page=applications&action=view&id={$application['id']}";
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>มีใบสมัครงานใหม่</title>
            <style>
                body { font-family: 'Sarabun', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #28a745; color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #28a745; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
                .applicant-info { background: white; padding: 20px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #28a745; }
                .footer { text-align: center; color: #666; margin-top: 20px; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>📋 มีใบสมัครงานใหม่!</h1>
                </div>
                <div class='content'>
                    <h2>ตำแหน่ง: {$job['title']}</h2>
                    
                    <div class='applicant-info'>
                        <h3>ข้อมูลผู้สมัคร:</h3>
                        <ul>
                            <li><strong>ชื่อ:</strong> {$applicant['full_name']}</li>
                            <li><strong>อีเมล:</strong> {$applicant['email']}</li>
                            <li><strong>เบอร์โทร:</strong> {$applicant['phone']}</li>
                            <li><strong>วันที่สมัคร:</strong> " . date('d/m/Y H:i', strtotime($application['created_at'])) . "</li>
                        </ul>
                    </div>
                    
                    <h3>รายละเอียดงาน:</h3>
                    <ul>
                        <li><strong>ตำแหน่ง:</strong> {$job['title']}</li>
                        <li><strong>หมวดหมู่:</strong> {$job['category']}</li>
                        <li><strong>ที่ตั้ง:</strong> {$job['location']}</li>
                        <li><strong>เงินเดือน:</strong> " . $this->formatSalary($job['salary_min'], $job['salary_max']) . "</li>
                    </ul>
                    
                    <p>คุณสามารถดูรายละเอียดใบสมัครและจัดการได้ที่:</p>
                    <a href='{$applicationUrl}' class='btn'>ดูใบสมัครงาน</a>
                    
                    <p><strong>หมายเหตุ:</strong> กรุณาพิจารณาใบสมัครและตอบกลับผู้สมัครภายในระยะเวลาที่เหมาะสม</p>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " Job Fair MVC System. สงวนลิขสิทธิ์.</p>
                    <p>อีเมลนี้ส่งโดยอัตโนมัติ กรุณาอย่าตอบกลับ</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Get application status update template
     * @param array $application Application data
     * @param array $job Job data
     * @param string $statusText Status text in Thai
     * @return string HTML template
     */
    private function getApplicationStatusTemplate($application, $job, $statusText) {
        $statusColor = $this->getStatusColor($application['status']);
        $applicationUrl = $this->getBaseUrl() . "/index.php?page=applications&action=view&id={$application['id']}";
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>อัปเดตสถานะใบสมัครงาน</title>
            <style>
                body { font-family: 'Sarabun', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: {$statusColor}; color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: {$statusColor}; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
                .status-badge { background: {$statusColor}; color: white; padding: 8px 15px; border-radius: 20px; display: inline-block; margin: 10px 0; }
                .job-info { background: white; padding: 20px; border-radius: 5px; margin: 15px 0; }
                .footer { text-align: center; color: #666; margin-top: 20px; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>📄 อัปเดตสถานะใบสมัครงาน</h1>
                </div>
                <div class='content'>
                    <h2>สถานะใหม่: <span class='status-badge'>{$statusText}</span></h2>
                    
                    <div class='job-info'>
                        <h3>รายละเอียดงาน:</h3>
                        <ul>
                            <li><strong>ตำแหน่ง:</strong> {$job['title']}</li>
                            <li><strong>บริษัท:</strong> {$job['company_name']}</li>
                            <li><strong>ที่ตั้ง:</strong> {$job['location']}</li>
                            <li><strong>วันที่สมัคร:</strong> " . date('d/m/Y', strtotime($application['created_at'])) . "</li>
                            <li><strong>วันที่อัปเดต:</strong> " . date('d/m/Y H:i') . "</li>
                        </ul>
                    </div>
                    
                    " . $this->getStatusMessage($application['status']) . "
                    
                    <p>คุณสามารถติดตามสถานะใบสมัครได้ที่:</p>
                    <a href='{$applicationUrl}' class='btn'>ดูรายละเอียดใบสมัคร</a>
                    
                    <p>ขอบคุณสำหรับความสนใจ และขอให้โชคดี!</p>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " Job Fair MVC System. สงวนลิขสิทธิ์.</p>
                    <p>อีเมลนี้ส่งโดยอัตโนมัติ กรุณาอย่าตอบกลับ</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Get job expiration notification template
     * @param array $job Job data
     * @return string HTML template
     */
    private function getJobExpirationTemplate($job) {
        $renewUrl = $this->getBaseUrl() . "/index.php?page=jobs&action=renew&id={$job['id']}";
        $daysLeft = ceil((strtotime($job['expires_at']) - time()) / 86400);
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>แจ้งเตือนงานใกล้หมดอายุ</title>
            <style>
                body { font-family: 'Sarabun', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #ffc107; color: #212529; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #ffc107; color: #212529; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
                .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 15px 0; }
                .job-info { background: white; padding: 20px; border-radius: 5px; margin: 15px 0; }
                .footer { text-align: center; color: #666; margin-top: 20px; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>⏰ แจ้งเตือนงานใกล้หมดอายุ</h1>
                </div>
                <div class='content'>
                    <div class='warning'>
                        <h3>⚠️ งานของคุณกำลังจะหมดอายุ!</h3>
                        <p>เหลือเวลาอีก <strong>{$daysLeft} วัน</strong> ก่อนที่งานจะหมดอายุ</p>
                    </div>
                    
                    <div class='job-info'>
                        <h3>รายละเอียดงาน:</h3>
                        <ul>
                            <li><strong>ตำแหน่ง:</strong> {$job['title']}</li>
                            <li><strong>หมวดหมู่:</strong> {$job['category']}</li>
                            <li><strong>ที่ตั้ง:</strong> {$job['location']}</li>
                            <li><strong>วันที่ลงประกาศ:</strong> " . date('d/m/Y', strtotime($job['created_at'])) . "</li>
                            <li><strong>วันที่หมดอายุ:</strong> " . date('d/m/Y', strtotime($job['expires_at'])) . "</li>
                        </ul>
                    </div>
                    
                    <h3>ทำอะไรได้บ้าง?</h3>
                    <ul>
                        <li>📅 ต่ออายุงานเพื่อให้แสดงต่อไป</li>
                        <li>✏️ แก้ไขรายละเอียดงาน</li>
                        <li>📊 ดูรายงานใบสมัครที่ได้รับ</li>
                        <li>🚫 ปิดรับสมัครงาน</li>
                    </ul>
                    
                    <a href='{$renewUrl}' class='btn'>ต่ออายุงาน</a>
                    
                    <p><strong>หมายเหตุ:</strong> หากไม่ต่ออายุ งานจะถูกซ่อนจากการแสดงผลอัตโนมัติ</p>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " Job Fair MVC System. สงวนลิขสิทธิ์.</p>
                    <p>อีเมลนี้ส่งโดยอัตโนมัติ กรุณาอย่าตอบกลับ</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    // ===== HELPER FUNCTIONS =====
    
    /**
     * Get status text in Thai
     * @param string $status Status code
     * @return string Thai text
     */
    private function getStatusText($status) {
        $statusMap = [
            'pending' => 'รอการพิจารณา',
            'reviewing' => 'กำลังพิจารณา',
            'accepted' => 'ได้รับการตอบรับ',
            'rejected' => 'ไม่ได้รับการตอบรับ',
            'withdrawn' => 'ถอนใบสมัคร'
        ];
        
        return $statusMap[$status] ?? $status;
    }
    
    /**
     * Get status color
     * @param string $status Status code
     * @return string Color code
     */
    private function getStatusColor($status) {
        $colorMap = [
            'pending' => '#ffc107',
            'reviewing' => '#17a2b8',
            'accepted' => '#28a745',
            'rejected' => '#dc3545',
            'withdrawn' => '#6c757d'
        ];
        
        return $colorMap[$status] ?? '#6c757d';
    }
    
    /**
     * Get status-specific message
     * @param string $status Status code
     * @return string HTML message
     */
    private function getStatusMessage($status) {
        switch ($status) {
            case 'accepted':
                return "<p><strong>🎉 ยินดีด้วย!</strong> ใบสมัครของคุณได้รับการตอบรับแล้ว บริษัทจะติดต่อคุณเร็วๆ นี้</p>";
            case 'rejected':
                return "<p><strong>😔 เสียใจด้วย</strong> ใบสมัครของคุณไม่ได้รับการตอบรับในครั้งนี้ อย่าท้อใจนะครับ ลองสมัครตำแหน่งอื่นดู</p>";
            case 'reviewing':
                return "<p><strong>👀 กำลังพิจารณา</strong> บริษัทกำลังทบทวนใบสมัครของคุณ กรุณารอข่าวสารต่อไป</p>";
            case 'withdrawn':
                return "<p><strong>↩️ ถอนใบสมัคร</strong> คุณได้ถอนใบสมัครงานนี้เรียบร้อยแล้ว</p>";
            default:
                return "<p><strong>📄 รอการพิจารณา</strong> ใบสมัครของคุณอยู่ในระหว่างการพิจารณา</p>";
        }
    }
    
    /**
     * Format salary display
     * @param int $min Minimum salary
     * @param int $max Maximum salary
     * @return string Formatted salary
     */
    private function formatSalary($min, $max) {
        if (!$min) return 'ตามตกลง';
        
        $formatNumber = function($num) {
            return number_format($num, 0, '.', ',');
        };
        
        if (!$max || $min == $max) {
            return $formatNumber($min) . ' บาท';
        }
        
        return $formatNumber($min) . ' - ' . $formatNumber($max) . ' บาท';
    }
    
    /**
     * Get base URL for links
     * @return string Base URL
     */
    private function getBaseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $path = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/');
        
        return "{$protocol}://{$host}{$path}";
    }
    
    /**
     * Get user by ID
     * @param int $userId User ID
     * @return array|null User data
     */
    private function getUserById($userId) {
        try {
            require_once __DIR__ . '/../database/connection.php';
            return dbFetchOne("SELECT * FROM users WHERE id = ?", [$userId]);
        } catch (Exception $e) {
            error_log("Get user error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get job by ID
     * @param int $jobId Job ID
     * @return array|null Job data
     */
    private function getJobById($jobId) {
        try {
            require_once __DIR__ . '/../database/connection.php';
            return dbFetchOne("SELECT * FROM jobs WHERE id = ?", [$jobId]);
        } catch (Exception $e) {
            error_log("Get job error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get employer by job ID
     * @param int $jobId Job ID
     * @return array|null Employer data
     */
    private function getEmployerByJobId($jobId) {
        try {
            require_once __DIR__ . '/../database/connection.php';
            return dbFetchOne("
                SELECT u.* 
                FROM users u 
                JOIN jobs j ON u.id = j.user_id 
                WHERE j.id = ?
            ", [$jobId]);
        } catch (Exception $e) {
            error_log("Get employer error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Log email activity
     * @param string $to Recipient
     * @param string $subject Subject
     * @param bool $success Send status
     * @param string $error Error message
     */
    private function logEmailActivity($to, $subject, $success, $error = '') {
        try {
            require_once __DIR__ . '/../database/connection.php';
            dbInsert("
                INSERT INTO email_logs (recipient, subject, status, error_message, created_at) 
                VALUES (?, ?, ?, ?, NOW())
            ", [$to, $subject, $success ? 'sent' : 'failed', $error]);
        } catch (Exception $e) {
            error_log("Email log error: " . $e->getMessage());
        }
    }
}

// ===== GLOBAL HELPER FUNCTIONS =====

/**
 * Get email service instance
 * @return EmailService
 */
function getEmailService() {
    static $instance = null;
    if ($instance === null) {
        $instance = new EmailService();
    }
    return $instance;
}

/**
 * Send simple email (shortcut)
 * @param string $to Recipient
 * @param string $subject Subject
 * @param string $body HTML body
 * @return bool Success status
 */
function sendEmail($to, $subject, $body) {
    return getEmailService()->sendMail($to, $subject, $body);
}

/**
 * Send welcome email (shortcut)
 * @param array $user User data
 * @return bool Success status
 */
function sendWelcomeEmail($user) {
    return getEmailService()->sendWelcomeEmail($user);
}

/**
 * Send password reset email (shortcut)
 * @param array $user User data
 * @param string $resetToken Reset token
 * @return bool Success status
 */
function sendPasswordResetEmail($user, $resetToken) {
    return getEmailService()->sendPasswordResetEmail($user, $resetToken);
}

/**
 * Validate email format (shortcut)
 * @param string $email Email to validate
 * @return bool Valid status
 */
function isValidEmail($email) {
    return getEmailService()->validateEmail($email);
}

/**
 * Test email configuration
 * @return bool Success status
 */
function testEmailConfig() {
    return getEmailService()->testEmailConfig();
}
?>