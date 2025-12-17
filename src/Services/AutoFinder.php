<?php

namespace App\Services;

use App\Core\Database;
use App\Services\JobSources\RSSSource;
use App\Services\JobSources\DuckDuckGoSource;

class AutoFinder {
    private $db;
    private $ai;
    private $sources = [];

    public function __construct() {
        $this->db = Database::getInstance();
        $this->ai = new AIService();
        
        // Register Sources
        $this->sources[] = new RSSSource();
        $this->sources[] = new DuckDuckGoSource();
    }

    public function run() {
        set_time_limit(300); // Allow 5 minutes for scraping/AI

        // 1. Get Settings
        $stmt = $this->db->query("SELECT * FROM settings");
        $results = $stmt->fetchAll();
        $settings = [];
        foreach($results as $row) $settings[$row['key']] = $row['value'];

        $keywords = $settings['search_keywords'] ?? 'PHP';
        $resume = $settings['resume_text'] ?? '';
        $apiKey = $settings['gemini_api_key'] ?? ''; // We need to add this field to settings UI!

        if ($apiKey) $this->ai->setApiKey($apiKey);

        $foundCount = 0;

        // 2. Iterate Sources
        foreach ($this->sources as $source) {
            try {
                $jobs = $source->fetchJobs($keywords);
            } catch (\Exception $e) {
                // Log error (conceptually) and continue to next source
                continue;
            }
            
            foreach ($jobs as $job) {
                // Check dupes
                $check = $this->db->query("SELECT id FROM jobs WHERE url = ?", [$job['url']]);
                if ($check->fetch()) continue; // Skip existing

                // 3. AI Scoring
                $score = 0;
                if ($apiKey && $resume) {
                    $score = $this->ai->rankJob($job, $resume);
                }

                // 4. Save High Matches (or all with low score if AI off)
                // If AI is ON, only save > 50? Or save all but sort by score?
                // Let's save all for now so user sees them.
                
                $this->db->query("INSERT INTO jobs (title, company, url, description, location, source, ai_score, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'new')", [
                    $job['title'],
                    $job['company'],
                    $job['url'],
                    substr($job['description'], 0, 1000), // Truncate desc for DB
                    $job['location'],
                    $job['source_name'],
                    $score
                ]);
                
                $foundCount++;
            }
        }
        
        return $foundCount;
    }
}
