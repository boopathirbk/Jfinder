<?php

namespace App\Core;

class Router {
    protected $routes = [];

    public function get($uri, $action) {
        $this->addRoute('GET', $uri, $action);
    }

    public function post($uri, $action) {
        $this->addRoute('POST', $uri, $action);
    }

    protected function addRoute($method, $uri, $action) {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'action' => $action
        ];
    }

    public function dispatch($uri, $method) {
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['uri'] === $uri) {
                return $this->executeAction($route['action']);
            }
        }
        
        // Simple 404
        http_response_code(404);
        echo "404 Not Found";
    }

    protected function executeAction($action) {
        list($controller, $method) = explode('@', $action);
        $controllerClass = "App\\Controllers\\{$controller}";
        
        if (!class_exists($controllerClass)) {
            die("Controller not found: $controllerClass");
        }

        $instance = new $controllerClass();
        if (!method_exists($instance, $method)) {
            die("Method not found: $method");
        }

        echo $instance->$method();
    }
}
