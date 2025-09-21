<?php
/**
 * Base Controller
 * Parent class for all controllers with common functionality
 */

abstract class BaseController {
    protected $data = [];
    protected $viewPath = 'views/';
    
    public function __construct() {
        // Initialize common data
        $this->data['current_user'] = $this->getCurrentUser();
        $this->data['is_logged_in'] = isLoggedIn();
        $this->data['is_admin'] = isAdmin();
        $this->data['base_url'] = getBaseUrl();
        $this->data['site_title'] = SITE_TITLE;
        
        // Get flash message if exists
        $this->data['flash_message'] = getFlashMessage();
    }
    
    /**
     * Render view with layout
     * @param string $view View file path
     * @param array $data Additional data
     * @param string $layout Layout file (default: layout)
     */
    protected function render($view, $data = [], $layout = 'layout') {
        // Merge data
        $viewData = array_merge($this->data, $data);
        
        // Start output buffering
        ob_start();
        
        // Extract data for view
        extract($viewData);
        
        // Include view file
        $viewFile = $this->viewPath . $view . '.php';
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            throw new Exception("View file not found: $viewFile");
        }
        
        // Get view content
        $content = ob_get_clean();
        
        // Include layout if specified
        if ($layout) {
            $viewData['content'] = $content;
            extract($viewData);
            
            $layoutFile = $this->viewPath . 'layout/' . $layout . '.php';
            if (file_exists($layoutFile)) {
                include $layoutFile;
            } else {
                // Fallback: show content without layout
                echo $content;
            }
        } else {
            echo $content;
        }
    }
    
    /**
     * Render view without layout
     * @param string $view
     * @param array $data
     */
    protected function renderPartial($view, $data = []) {
        $this->render($view, $data, false);
    }
    
    /**
     * Redirect to URL
     * @param string $url
     * @param string $message
     * @param string $type
     */
    protected function redirect($url, $message = null, $type = 'info') {
        if ($message) {
            redirectWithMessage($url, $message, $type);
        } else {
            redirect($url);
        }
    }
    
    /**
     * Get current logged in user
     * @return array|null
     */
    protected function getCurrentUser() {
        if (!isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => getCurrentUserId(),
            'name' => getCurrentUserName(),
            'is_admin' => isAdmin()
        ];
    }
    
    /**
     * Require login
     */
    protected function requireLogin() {
        requireLogin();
    }
    
    /**
     * Require admin access
     */
    protected function requireAdmin() {
        requireAdmin();
    }
    
    /**
     * Validate CSRF token
     * @return bool
     */
    protected function validateCSRF() {
        $token = $_POST['csrf_token'] ?? '';
        return verifyCSRFToken($token);
    }
    
    /**
     * Handle 404 error
     */
    protected function notFound() {
        http_response_code(404);
        $this->render('errors/404', [
            'title' => 'ไม่พบหน้าที่ต้องการ',
            'message' => 'ขออภัย ไม่พบหน้าที่คุณต้องการ'
        ]);
        exit();
    }
    
    /**
     * Handle unauthorized access
     */
    protected function unauthorized() {
        http_response_code(403);
        $this->render('errors/403', [
            'title' => 'ไม่มีสิทธิ์เข้าถึง',
            'message' => 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้'
        ]);
        exit();
    }
    
    /**
     * JSON response
     * @param mixed $data
     * @param int $statusCode
     */
    protected function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit();
    }
    
    /**
     * Sanitize input array
     * @param array $data
     * @return array
     */
    protected function sanitizeInput($data) {
        $clean = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $clean[$key] = $this->sanitizeInput($value);
            } else {
                $clean[$key] = sanitize($value);
            }
        }
        return $clean;
    }
    
    /**
     * Check if request is POST
     * @return bool
     */
    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    /**
     * Check if request is GET
     * @return bool
     */
    protected function isGet() {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }
    
    /**
     * Get POST data
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    protected function getPost($key = null, $default = null) {
        if ($key === null) {
            return $this->sanitizeInput($_POST);
        }
        return sanitize($_POST[$key] ?? $default);
    }
    
    /**
     * Get GET data
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    protected function getQuery($key = null, $default = null) {
        if ($key === null) {
            return $this->sanitizeInput($_GET);
        }
        return sanitize($_GET[$key] ?? $default);
    }
    
    /**
     * Set page title
     * @param string $title
     */
    protected function setTitle($title) {
        $this->data['page_title'] = $title;
        $this->data['title'] = $title . ' - ' . SITE_TITLE;
    }
    
    /**
     * Add breadcrumb
     * @param string $title
     * @param string $url
     */
    protected function addBreadcrumb($title, $url = '') {
        if (!isset($this->data['breadcrumbs'])) {
            $this->data['breadcrumbs'] = [];
        }
        $this->data['breadcrumbs'][] = ['title' => $title, 'url' => $url];
    }
}
?>