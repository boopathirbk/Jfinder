<?php

namespace App\Controllers;

class ProfileController extends Controller {
    
    public function index() {
        // Fetch current settings
        $stmt = $this->db->query("SELECT * FROM settings");
        $results = $stmt->fetchAll();
        $settings = [];
        foreach($results as $row) {
            $settings[$row['key']] = $row['value'];
        }
        
        // Defaults
        $defaults = [
            'full_name' => '',
            'job_title' => '',
            'skills' => '',
            'resume_text' => '',
            'search_keywords' => '',
            'gemini_api_key' => ''
        ];
        
        $data = array_merge($defaults, $settings);

        return $this->view('profile', ['data' => $data]);
    }

    public function update() {
        $this->verifyCsrf();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect('/profile');
        }

        // Save each field to settings table
        $fields = ['full_name', 'job_title', 'skills', 'resume_text', 'search_keywords', 'gemini_api_key'];
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                $value = trim($_POST[$field]);
                
                // Basic Validation / Truncation
                if ($field === 'resume_text') {
                    $value = substr($value, 0, 10000); // Max 10k chars for resume
                } else {
                    $value = substr($value, 0, 255); // Max 255 for others
                }

                // UPSERT for SQLite
                $this->db->query("INSERT OR REPLACE INTO settings (key, value) VALUES (?, ?)", [$field, $value]);
            }
        }

        // Redirect back with success message (todo: flash messages)
        return $this->redirect('/profile?saved=1');
    }
}
