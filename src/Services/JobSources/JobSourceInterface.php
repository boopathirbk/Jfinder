<?php

namespace App\Services\JobSources;

interface JobSourceInterface {
    /**
     * Fetch jobs based on keywords.
     * @param string $keywords
     * @return array List of jobs ['title', 'company', 'url', 'description', 'location', 'source_name']
     */
    public function fetchJobs($keywords);
}
