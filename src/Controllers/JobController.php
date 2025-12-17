<?php

namespace App\Controllers;

use App\Services\AutoFinder;

class JobController extends Controller {
    
    public function index() {
        // Trigger generic run if requested
        $msg = null;
        if (isset($_GET['force_run'])) {
            $finder = new AutoFinder();
            $count = $finder->run();
            $msg = "Auto-Pilot finished. Found $count new leads.";
        }

        // Fetch "New" jobs
        // Sort by AI Score DESC, then Date DESC
        // Fetch "New" jobs
        // Sort by AI Score DESC, then Date DESC (Limit 50 to prevent memory overflow)
        $jobs = $this->db->query("SELECT * FROM jobs WHERE status = 'new' ORDER BY ai_score DESC, created_at DESC LIMIT 50")->fetchAll();
        
        return $this->view('jobs', ['jobs' => $jobs, 'msg' => $msg]);
    }
}
