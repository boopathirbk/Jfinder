<?php

namespace App\Controllers;

class ApplicationController extends Controller {
    
    public function index() {
        // Fetch all applications
        $apps = $this->db->query("SELECT * FROM applications ORDER BY updated_at DESC")->fetchAll();
        
        // Group by status
        $board = [
            'todo' => [],
            'applied' => [],
            'interviewing' => [],
            'offer' => [],
            'rejected' => []
        ];
        
        foreach ($apps as $app) {
            $board[$app['status']][] = $app;
        }

        return $this->view('applications', ['board' => $board]);
    }

    // Save a Job from "Leads" to "Applications"
    public function store() {
        $this->verifyCsrf();
        
        if (!isset($_POST['job_id'])) return $this->redirect('/jobs');
        
        $jobId = $_POST['job_id'];
        
        // Fetch job details
        $job = $this->db->query("SELECT * FROM jobs WHERE id = ?", [$jobId])->fetch();
        if (!$job) return $this->redirect('/jobs');
        
        // Check if already applied/added
        $exists = $this->db->query("SELECT id FROM applications WHERE job_id = ?", [$jobId])->fetch();
        if ($exists) return $this->redirect('/jobs?error=already_added');

        // Create Application
        $this->db->query("INSERT INTO applications (job_id, company_name, role_title, status, applied_date) VALUES (?, ?, ?, 'todo', CURRENT_DATE)", [
            $job['id'],
            $job['company'],
            $job['title']
        ]);
        
        // Update Job Status to 'saved'
        $this->db->query("UPDATE jobs SET status = 'saved' WHERE id = ?", [$jobId]);
        
        return $this->redirect('/applications');
    }

    // Update Status (AJAX or Form)
    public function updateStatus() {
        $this->verifyCsrf();

        if (!isset($_POST['app_id']) || !isset($_POST['status'])) {
            return $this->json(['error' => 'Missing fields']);
        }
        
        $this->db->query("UPDATE applications SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?", [
            $_POST['status'],
            $_POST['app_id']
        ]);
        
        // If regular form post
        if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            return $this->redirect('/applications');
        }
        
        return $this->json(['success' => true]);
    }
}
