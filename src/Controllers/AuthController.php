<?php

namespace App\Controllers;

class AuthController extends Controller {
    
    public function login() {
        // Check if already logged in
        if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
            return $this->redirect('/');
        }
        
        // Check if password exists in DB (Setup mode?)
        $stmt = $this->db->query("SELECT value FROM settings WHERE key = 'app_password'");
        $pass = $stmt->fetch();
        
        // If no password set, show Setup
        if (!$pass) {
            return $this->view('auth/setup');
        }
        
        return $this->view('auth/login');
    }

    public function authenticate() {
        $this->verifyCsrf();
        
        // Rate Limiting (Simple Session based)
        if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
        if (!isset($_SESSION['last_attempt_time'])) $_SESSION['last_attempt_time'] = time();

        // Reset if 15 mins passed
        if (time() - $_SESSION['last_attempt_time'] > 900) {
            $_SESSION['login_attempts'] = 0;
            $_SESSION['last_attempt_time'] = time();
        }

        if ($_SESSION['login_attempts'] >= 5) {
            die("Too many login attempts. Please wait 15 minutes.");
        }
        
        $password = $_POST['password'] ?? '';
        
        // Check if setting up
        $stmt = $this->db->query("SELECT value FROM settings WHERE key = 'app_password'");
        $storedHash = $stmt->fetch();
        
        if (!$storedHash) {
            // Setup Mode: Save Password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $this->db->query("INSERT INTO settings (key, value) VALUES ('app_password', ?)", [$hash]);
            $_SESSION['user_logged_in'] = true;
            return $this->redirect('/');
        }
        
        // Verify Password
        if (password_verify($password, $storedHash['value'])) {
            $_SESSION['user_logged_in'] = true;
            return $this->redirect('/');
        }
        
        $_SESSION['login_attempts']++;
        $_SESSION['last_attempt_time'] = time();
        
        return $this->redirect('/login?error=invalid');
    }
    
    public function logout() {
        session_destroy();
        return $this->redirect('/login');
    }
}
