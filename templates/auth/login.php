<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | JFinder</title>
    <link rel="stylesheet" href="/assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { justify-content: center; align-items: center; }
        .auth-card { width: 100%; max-width: 400px; }
    </style>
</head>
<body>

    <div class="card auth-card">
        <div style="text-align:center; margin-bottom:2rem;">
            <h1 style="color:var(--primary);">JFinder</h1>
            <p style="color:var(--text-muted);">Secure Job Intelligence</p>
        </div>

        <?php if(strpos($_SERVER['REQUEST_URI'], 'setup') !== false): ?>
            <div style="background:rgba(59, 130, 246, 0.1); padding:1rem; margin-bottom:1rem; border-radius:var(--radius-sm); font-size:0.9rem;">
                <strong>Welcome!</strong> Please create a password to secure your personal data.
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['error'])): ?>
            <div style="color:var(--danger); margin-bottom:1rem; text-align:center;">Invalid Password</div>
        <?php endif; ?>

        <form action="/auth/authenticate" method="POST">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
            <label>Password</label>
            <input type="password" name="password" required autofocus>
            <button class="btn btn-primary" style="width:100%; margin-top:1.5rem;">
                <?= strpos($_SERVER['REQUEST_URI'], 'setup') !== false ? 'Set Password & Login' : 'Login' ?>
            </button>
        </form>
    </div>

</body>
</html>
