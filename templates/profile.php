<?php ob_start(); ?>

<div class="header">
    <h1>Your Profile</h1>
    <button type="submit" form="profile-form" class="btn btn-primary">Save Changes</button>
</div>

<?php if(isset($_GET['saved'])): ?>
    <div style="background: rgba(16, 185, 129, 0.1); color: var(--success); padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 2rem;">
        Profile updated successfully! AI Agent will use this to find better jobs.
    </div>
<?php endif; ?>

<form id="profile-form" action="/profile/update" method="POST" class="card-grid" style="grid-template-columns: 1fr 1fr;">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    
    <!-- Basic Info -->
    <div class="card">
        <h3>Identity</h3>
        <label style="display:block; margin-top:1rem; color:var(--text-muted);">Full Name</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($data['full_name']) ?>" placeholder="e.g. Boopathi R">

        <label style="display:block; margin-top:1rem; color:var(--text-muted);">Target Job Title</label>
        <input type="text" name="job_title" value="<?= htmlspecialchars($data['job_title']) ?>" placeholder="e.g. Senior PHP Developer">
    </div>

    <!-- Algorithm Settings -->
    <div class="card">
        <h3>Search Config</h3>
        <label style="display:block; margin-top:1rem; color:var(--text-muted);">Search Keywords (Comma separated)</label>
        <input type="text" name="search_keywords" value="<?= htmlspecialchars($data['search_keywords']) ?>" placeholder="PHP, Laravel, Remote, Backend">
        
        <label style="display:block; margin-top:1rem; color:var(--text-muted);">Gemini API Key (Free)</label>
        <input type="password" name="gemini_api_key" value="<?= htmlspecialchars($data['gemini_api_key'] ?? '') ?>" placeholder="AIzaSy...">
        <p style="font-size:0.8rem; color:var(--text-muted); margin-top:0.5rem;"><a href="https://aistudio.google.com/app/apikey" target="_blank" style="color:var(--primary);">Get Free Key Here</a>. Needed for AI scoring.</p>
    </div>

    <!-- Resume Context -->
    <div class="card" style="grid-column: 1 / -1;">
        <h3>Resume Context (For AI Scoring)</h3>
        <label style="display:block; margin-top:1rem; color:var(--text-muted);">Paste your Resume Text / Skills / Bio here</label>
        <textarea name="resume_text" rows="15" style="font-family:monospace; line-height:1.5;"><?= htmlspecialchars($data['resume_text']) ?></textarea>
        <p style="font-size:0.8rem; color:var(--text-muted); margin-top:0.5rem;">The AI will read this to rank jobs from 0-100%.</p>
    </div>

</form>

<?php $content = ob_get_clean(); ?>
<?php include __DIR__ . '/layout.php'; ?>
