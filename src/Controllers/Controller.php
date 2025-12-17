<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Database;

class Controller {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();

        // Auth Check
        // Allow login routes to bypass
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        
        // Setup whitelist exactly
        $whitelist = ['/login', '/auth/authenticate', '/auth/setup'];
        $isWhitelisted = false;
        foreach($whitelist as $path) {
            if ($uri === $path) $isWhitelisted = true;
        }

        if (!$isWhitelisted && php_sapi_name() !== 'cli') {
            if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
                header('Location: /login');
                exit;
            }
        }
        
        // Ensure CSRF token exists
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    protected function verifyCsrf() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!hash_equals($_SESSION['csrf_token'], $token)) {
                die("CSRF Token Check Failed. Please refresh and try again.");
            }
        }
    }
    
    protected function csrfInput() {
        return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
    }

    protected function view($view, $data = []) {
        // Add global data here if needed (e.g. user session)
        return View::render($view, $data);
    }
    
    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    protected function redirect($url) {
        header("Location: $url");
        exit;
    }
}
