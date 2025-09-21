<?php
/**
 * Job Fair MVC System - Main Entry Point
 * All requests go through this file
 */

// Start session and error reporting
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define constants
define('ROOT_PATH', __DIR__);
define('DEBUG', true); // Set to false in production

// Include required files
require_once 'config/database.php';
require_once 'helpers/functions.php';

// Test database connection on first load
if (!testDatabaseConnection()) {
    die('❌ Database connection failed. Please check your database configuration.');
}

// Get request parameters
$page = sanitize($_GET['page'] ?? 'home');
$action = sanitize($_GET['action'] ?? 'index');

// Route to appropriate controller
try {
    switch ($page) {
        case 'auth':
            require_once 'controllers/AuthController.php';
            $controller = new AuthController();
            break;
            
        case 'jobs':
            require_once 'controllers/JobController.php';
            $controller = new JobController();
            break;
            
        case 'admin':
            requireAdmin(); // Must be admin to access
            require_once 'controllers/AdminController.php';
            $controller = new AdminController();
            break;
            
        case 'candidates':
            requireLogin(); // Must be logged in
            require_once 'controllers/CandidateController.php';
            $controller = new CandidateController();
            break;
            
        case 'home':
        default:
            require_once 'controllers/HomeController.php';
            $controller = new HomeController();
            $page = 'home';
            break;
    }
    
    // Call the action method
    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        // Action not found, redirect to index
        $controller->index();
    }
    
} catch (Exception $e) {
    // Handle errors gracefully
    if (DEBUG) {
        echo '<div style="background: #ffebee; color: #c62828; padding: 15px; margin: 10px; border-radius: 5px;">';
        echo '<h3>🚨 Application Error</h3>';
        echo '<p><strong>Message:</strong> ' . $e->getMessage() . '</p>';
        echo '<p><strong>File:</strong> ' . $e->getFile() . ' (Line: ' . $e->getLine() . ')</p>';
        echo '<p><strong>Page:</strong> ' . $page . '</p>';
        echo '<p><strong>Action:</strong> ' . $action . '</p>';
        echo '</div>';
        
        // Show trace in debug mode
        echo '<details style="margin: 10px; padding: 10px; background: #f5f5f5;">';
        echo '<summary>🔍 Stack Trace</summary>';
        echo '<pre>' . $e->getTraceAsString() . '</pre>';
        echo '</details>';
    } else {
        // Production error handling
        redirectWithMessage('index.php', 'เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง', 'error');
    }
}
?>