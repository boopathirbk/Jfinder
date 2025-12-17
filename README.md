# JFinder 🚀

**JFinder** is a self-hosted, privacy-focused Job Search Assistant and Application Tracker (ATS). It automates the process of finding job leads using AI and helps you track your applications on a simple Kanban board.

![Version](https://img.shields.io/badge/version-1.0.0-blue)
![License](https://img.shields.io/badge/license-MIT-green)
![PHP](https://img.shields.io/badge/php-8.0%2B-777bb4)

## ✨ Features

-   **Auto-Pilot Discovery**: Automatically finds relevant jobs from:
    -   **RSS Feeds** (WeWorkRemotely, RemoteOK, Remotive)
    -   **Web Search** (DuckDuckGo Lite Scraping)
-   **AI Powered**: Integrates with **Google Gemini (Free Tier)** to:
    -   Read job descriptions.
    -   Compare them against *your* specific resume.
    -   Score matches from **0-100%**.
-   **Application Tracker**: Built-in Kanban board to manage applications from "To Apply" to "Offer".
-   **Privacy First**:
    -   Self-hosted (your data stays on your server).
    -   Blocked from web crawlers (`robots.txt`, `noindex`).
    -   Secure Login with Rate Limiting.
-   **Performance**:
    -   SQLite Database (Zero config).
    -   Optimized for Shared Hosting (Low memory footprint).
    -   Mobile Responsive UI.

## 🛠️ Installation

### Requirements
-   PHP 8.0 or higher
-   PDO + SQLite Extension
-   cURL Extension
-   Apache Web Server (recommended)

### Setup

1.  **Deploy Files**: Upload the `jfinder` directory to your web server.
2.  **Permissions**: Ensure the `storage/` directory is writable by the web server.
    ```bash
    chmod -R 775 storage
    ```
3.  **Web Root**: Point your domain/subdomain to the `public/` folder.
    -   *Alternative*: If you cannot change the public root (Shared Hosting), simply upload all files to `public_html`. a `.htaccess` file in the root will automatically redirect traffic to the `public/` folder.
4.  **First Login**:
    -   Visit your site.
    -   You will be prompted to **Set a Password**. This password will restrict access to all future visits.

### Configuration

1.  Go to the **Profile** page.
2.  **Paste your Resume**: The AI needs this to score jobs.
3.  **Keywords**: Enter search terms (e.g., "PHP Developer, Remote").
4.  **Gemini API Key**: Get a free key from [Google AI Studio](https://aistudio.google.com/) and paste it in settings.

## 🤖 Automation (Cron Job)

To run the "Auto-Pilot" search automatically (e.g., every morning), add this to your server's Cron Jobs:

```bash
# Run every day at 9 AM
0 9 * * * /usr/bin/php /path/to/jfinder/cron.php
```

## 🔒 Security

-   **Storage**: Protected via `.htaccess` to prevent direct download of the database.
-   **Sessions**: Hardened cookies (HttpOnly, Strict) to prevent hijacking.
-   **CSRF**: Full protection on all forms.
-   **Rate Limiting**: Login locks out after 5 failures for 15 minutes.

## 📄 License

MIT License. Free to use and modify.
