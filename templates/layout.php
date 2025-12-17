<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JFinder | Job Auto-Pilot</title>
    <!-- Privacy & Anti-Crawler Tags -->
    <meta name="robots" content="noindex, nofollow, noimageai, noai">
    <meta name="googlebot" content="noindex, nofollow">
    <link rel="icon" href="https://fav.farm/🚀" />
    <link rel="stylesheet" href="/assets/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <aside class="sidebar">
        <div class="brand">
            JFinder <span style="font-size:0.8em; opacity:0.7;">AI</span>
        </div>
        
        <nav>
            <a href="/" class="nav-link <?= $_SERVER['REQUEST_URI'] === '/' ? 'active' : '' ?>">
                Dashboard
            </a>
            <a href="/jobs" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/jobs') === 0 ? 'active' : '' ?>">
                Find Jobs
            </a>
            <a href="/applications" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/applications') === 0 ? 'active' : '' ?>">
                My Applications
            </a>
            <a href="/profile" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/profile') === 0 ? 'active' : '' ?>">
                Profile & Resume
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <?php if(isset($content)) echo $content; ?>
    </main>

    <script src="/assets/app.js"></script>
</body>
</html>
