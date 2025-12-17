<?php

namespace App\Services\JobSources;

class DuckDuckGoSource implements JobSourceInterface {
    
    public function fetchJobs($keywords) {
        $jobs = [];
        // DuckDuckGo Lite is easier to scrape: https://lite.duckduckgo.com/lite/
        // We search for "keyword jobs" site:linkedin.com OR site:greenhouse.io etc? 
        // Or just general "software engineer jobs"
        
        $query = urlencode($keywords . " jobs");
        $url = "https://lite.duckduckgo.com/lite/?q={$query}";
        
        $html = $this->fetchHtml($url);
        if (!$html) return [];

        // Simple Regex Scraping (Dependencies like DOMDocument can be strict with malformed HTML)
        // DDG Lite structure: 
        // <tr><td valign="top">1.&nbsp;</td><td><a href="...">Title</a><br>Snippet...</td></tr>
        
        // Match links
        preg_match_all('/<a rel="nofollow" href="(.*?)">(.*?)<\/a>/', $html, $matches, PREG_SET_ORDER);
        
        foreach ($matches as $match) {
            $link = $match[1];
            $title = strip_tags($match[2]);
            
            // Validate URL
            if (!filter_var($link, FILTER_VALIDATE_URL)) continue;

            // Filter noise
            if (strpos($link, 'duckduckgo') !== false) continue;
            
            // Basic quality check on title
            if (strlen($title) < 10) continue;

            $jobs[] = [
                'title' => $title,
                'company' => 'Web Search', // Hard to extract reliably from generic search results
                'url' => $link,
                'description' => "Found via Web Search for '$keywords'. Click original link to view details.",
                'location' => 'Remote/Web',
                'source_name' => 'DuckDuckGo'
            ];
            
            // Limit to reasonable amount per run to avoid bans
            if (count($jobs) >= 5) break; 
        }
        
        return $jobs;
    }

    private function fetchHtml($url) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');
        // Random delay to be nice
        sleep(rand(1, 2)); 
        
        $output = curl_exec($ch);
        curl_close($ch);
        return $output;
    }
}
