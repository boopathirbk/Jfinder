<?php

namespace App\Services;

class AIService {
    private $apiKey;
    private $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent';

    public function __construct() {
        // Load API key from env or settings DB
        // For now, we'll try to get it from settings DB dynamically in the code calling this
        // or just use a placeholder constant
    }

    public function setApiKey($key) {
        $this->apiKey = $key;
    }

    public function rankJob($jobData, $resumeText) {
        if (empty($this->apiKey)) return 0; // No API key, neutral score? Or 0.

        $prompt = "You are a Recruiter AI.
        RESUME:
        $resumeText
        
        JOB DESCRIPTION:
        Title: {$jobData['title']}
        Description: {$jobData['description']}
        
        TASK:
        Rate the match compatibility between 0 and 100.
        Output ONLY the number. No text.";

        $response = $this->callGemini($prompt);
        
        // Extract number
        if(preg_match('/\d+/', $response, $matches)) {
            return (int)$matches[0];
        }
        
        return 0; // Fail safe
    }

    private function callGemini($text) {
        $data = [
            'contents' => [
                ['parts' => [['text' => $text]]]
            ]
        ];

        $ch = curl_init($this->apiUrl . '?key=' . $this->apiKey);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return "Error: $httpCode";
        }

        $json = json_decode($result, true);
        if (!$json || !isset($json['candidates'][0]['content']['parts'][0]['text'])) {
            return ''; // JSON Error or unexpected structure
        }
        
        return $json['candidates'][0]['content']['parts'][0]['text'];
    }
}
