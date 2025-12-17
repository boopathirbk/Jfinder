# Changelog

All notable changes to this project will be documented in this file.

## [1.0.0] - 2025-12-17

### Added
-   **Core System**: Lightweight MVC framework with Router, Controller, and View engine.
-   **Database**: SQLite integration with automatic table creation (`jobs`, `applications`, `settings`).
-   **Authentication**:
    -   Secure password setup on first run.
    -   Session-based login with bcrypt hashing.
    -   Rate limiting (5 attempts / 15 mins).
-   **Job Discovery (Auto-Pilot)**:
    -   `RSSSource`: Fetches jobs from WeWorkRemotely, RemoteOK, Remotive.
    -   `DuckDuckGoSource`: Scrapes job listings from web search.
    -   `AIService`: Uses Gemini Flash API to rank jobs (0-100%) against user resume.
-   **Application Tracker**:
    -   Kanban board UI ("To Apply", "Applied", "Interviewing", "Offer", "Rejected").
    -   Drag-and-drop status updates.
-   **Profile Module**:
    -   Resume text storage.
    -   Search keyword configuration.
    -   Gemini API Key management.
-   **Security**:
    -   CSRF protection on all forms.
    -   XSS protection via `htmlspecialchars`.
    -   `robots.txt` and `meta` tags to block AI/Crawlers.
    -   `.htaccess` protection for `storage/` directory.
-   **UI/UX**:
    -   Dark mode glassmorphism design.
    -   Mobile responsive sidebar.
    -   Dynamic "Job Match" score cards.

### Security Hardening
-   Fixed Auth Bypass vulnerability in Router.
-   Added strict session cookie parameters (HttpOnly, Strict, Secure).
-   Added URL validation to web scraper.

### Performance
-   Added Database Indices on `status`, `ai_score`, and `url`.
-   Implemented pagination limit (50 items) for New Leads view.
-   Implemented timeout (300s) for Auto-Pilot background worker.
