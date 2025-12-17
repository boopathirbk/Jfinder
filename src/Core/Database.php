<?php

namespace App\Core;

use PDO;
use PDOException;

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $dbPath = __DIR__ . '/../../storage/database.sqlite';
        $dbDir = dirname($dbPath);
        
        if (!is_dir($dbDir)) {
            if (!mkdir($dbDir, 0777, true)) {
                die("Storage directory missing and cannot be created: $dbDir");
            }
        }
        
        try {
            // Check if DB exists, if not, we might need to migrate (simple check later)
            $this->pdo = new PDO("sqlite:" . $dbPath);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            // Create Tables if not exist (quick migration for now)
            $this->initializeTables();
            
        } catch (PDOException $e) {
            die("Database Connection Error: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    private function initializeTables() {
        // Jobs Table
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS jobs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            company TEXT,
            location TEXT,
            url TEXT UNIQUE,
            description TEXT,
            source TEXT,
            ai_score INTEGER DEFAULT 0,
            status TEXT DEFAULT 'new', -- new, saved, rejected
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Performance Indices
        $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_jobs_status_score ON jobs(status, ai_score)");
        $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_jobs_url ON jobs(url)");

        // Applications Table
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS applications (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            job_id INTEGER,
            company_name TEXT,
            role_title TEXT,
            status TEXT DEFAULT 'todo', -- todo, applied, interviewing, offer, rejected
            notes TEXT,
            applied_date DATETIME,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY(job_id) REFERENCES jobs(id)
        )");

        // Profile/Settings Table (Key-Value)
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS settings (
            key TEXT PRIMARY KEY,
            value TEXT
        )");
    }
    
    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
