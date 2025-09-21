<?php
/**
 * Router Class for handling URL routing
 * Alternative routing system (not used in current simple implementation)
 */

class Router {
    private $routes = [];
    private $currentRoute = null;
    
    /**
     * Add GET route
     */
    public function get($pattern, $callback) {
        $this->addRoute('GET', $pattern, $callback);
        return $this;
    }
    
    /**
     * Add POST route
     */
    public function post($pattern, $callback) {
        $this->addRoute('POST', $pattern, $callback);
        return $this;
    }
    
    /**
     * Add route with method
     */
    private function addRoute($method, $pattern, $callback) {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'callback' => $callback
        ];
    }
    
    /**
     * Run the router
     */
    public function run() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod) {
                if ($this->matchRoute($route['pattern'], $requestUri)) {
                    $this->currentRoute = $route;
                    return $this->executeCallback($route['callback']);
                }
            }
        }
        
        // No route found - 404
        http_response_code(404);
        echo "404 - Page Not Found";
    }
    
    /**
     * Match route pattern with current URI
     */
    private function matchRoute($pattern, $uri) {
        // Simple pattern matching (can be enhanced)
        $pattern = str_replace('/', '\/', $pattern);
        $pattern = preg_replace('/\{[^}]+\}/', '([^\/]+)', $pattern);
        $pattern = '/^' . $pattern . '$/';
        
        return preg_match($pattern, $uri);
    }
    
    /**
     * Execute route callback
     */
    private function executeCallback($callback) {
        if (is_callable($callback)) {
            return call_user_func($callback);
        }
        
        if (is_string($callback)) {
            // Handle Controller@method format
            if (strpos($callback, '@') !== false) {
                list($controller, $method) = explode('@', $callback);
                $controllerClass = $controller . 'Controller';
                
                if (class_exists($controllerClass)) {
                    $instance = new $controllerClass();
                    if (method_exists($instance, $method)) {
                        return $instance->$method();
                    }
                }
            }
        }
        
        throw new Exception("Invalid route callback: " . print_r($callback, true));
    }
    
    /**
     * Generate URL for named route
     */
    public function url($name, $params = []) {
        // Implementation for named routes (future enhancement)
        return '#';
    }
}

// Example usage (not used in current simple implementation):
/*
$router = new Router();

$router->get('/', 'Home@index');
$router->get('/jobs', 'Job@index');
$router->get('/jobs/{id}', 'Job@detail');
$router->post('/jobs/{id}/apply', 'Job@apply');
$router->get('/admin/candidates', 'Admin@candidates');

// Run the router
$router->run();
*/
?>