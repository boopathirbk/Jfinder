<?php

namespace App\Controllers;

class DashboardController extends Controller {
    public function index() {
        // Fetch stats
        $stats = [
            'new_leads' => $this->db->query("SELECT COUNT(*) as count FROM jobs WHERE status = 'new'")->fetch()['count'],
            'applied' => $this->db->query("SELECT COUNT(*) as count FROM applications WHERE status = 'applied'")->fetch()['count'],
            'interviewing' => $this->db->query("SELECT COUNT(*) as count FROM applications WHERE status = 'interviewing'")->fetch()['count'],
        ];

        return $this->view('dashboard', ['stats' => $stats]);
    }
}
