<?php

namespace App\Services\JobSources;

class RSSSource implements JobSourceInterface {
    
    // Pre-defined high quality feeds (User can add more conceptually)
    protected $feeds = [
        'https://weworkremotely.com/categories/remote-back-end-programming-jobs.rss',
        'https://weworkremotely.com/categories/remote-full-stack-programming-jobs.rss',
        'https://remoteok.com/remote-php-jobs.rss', 
        'https://remotive.com/remote-jobs/software-dev/feed'
    ];

    public function fetchJobs($keywords) {
        $jobs = [];
        
        foreach ($this->feeds as $feedUrl) {
            try {
                $xml = @simplexml_load_file($feedUrl);
                if (!$xml) continue;

                foreach ($xml->channel->item as $item) {
                    $title = (string) $item->title;
                    $desc = (string) $item->description;
                    
                    // Basic Keyword Filter (Pre-AI optimization)
                    // Only pass relevant jobs to AI to save tokens/time
                    if ($this->matchesKeywords($title . ' ' . $desc, $keywords)) {
                        $jobs[] = [
                            'title' => $title,
                            'company' => 'Unknown (RSS)', // RSS often hides company in title like "Company: Title"
                            'url' => (string) $item->link,
                            'description' => strip_tags($desc), // Clean HTML
                            'location' => 'Remote',
                            'source_name' => 'RSS Feed'
                        ];
                    }
                }
            } catch (\Exception $e) {
                // Log error
                continue;
            }
        }
        
        return $jobs;
    }

    private function matchesKeywords($text, $keywords) {
        if (empty($keywords)) return true;
        
        $keywordArray = explode(',', $keywords);
        foreach ($keywordArray as $word) {
            if (stripos($text, trim($word)) !== false) {
                return true;
            }
        }
        return false;
    }
}
