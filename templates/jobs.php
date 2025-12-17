<?php ob_start(); ?>

<div class="header">
    <h1>Job Leads</h1>
    <div>
        <a href="/jobs?force_run=1" class="btn btn-primary">Refresh / Search Now</a>
    </div>
</div>

<?php if(isset($msg) && $msg): ?>
    <div style="background: rgba(59, 130, 246, 0.1); color: var(--primary); padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 2rem;">
        <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<?php if(empty($jobs)): ?>
    <div class="card" style="text-align:center; padding: 4rem;">
        <h3>No leads found yet.</h3>
        <p style="color:var(--text-muted);">Configure your keywords in Profile and hit "Refresh".</p>
    </div>
<?php else: ?>
    <div class="card-grid" style="grid-template-columns: 1fr;">
        <?php foreach($jobs as $job): ?>
            <div class="card" style="display:flex; gap:1.5rem; border-left: 4px solid var(--primary);">
                <div style="min-width: 60px; text-align:center;">
                    <div style="font-size:1.5rem; font-weight:700; color:var(<?= $job['ai_score'] > 75 ? '--success' : ($job['ai_score'] > 50 ? '--primary' : '--text-muted') ?>);">
                        <?= $job['ai_score'] ?>%
                    </div>
                    <div style="font-size:0.7rem; text-transform:uppercase; color:var(--text-muted);">Match</div>
                </div>
                
                <div style="flex:1;">
                    <h3 style="margin-bottom:0.25rem;"><?= htmlspecialchars($job['title']) ?></h3>
                    <div style="color:var(--text-muted); font-size:0.9rem; margin-bottom:0.5rem;">
                        <?= htmlspecialchars($job['company']) ?> • <?= htmlspecialchars($job['location']) ?> • <?= htmlspecialchars($job['source']) ?>
                    </div>
                    <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.4;">
                        <?= htmlspecialchars(substr($job['description'], 0, 200)) ?>...
                    </p>
                    
                    <div style="margin-top:1rem; display:flex; gap:0.5rem;">
                        <a href="<?= htmlspecialchars($job['url']) ?>" target="_blank" class="btn" style="background:var(--bg-app); border:1px solid var(--border);">
                            View Original
                        </a>
                        <form action="/applications/store" method="POST" style="display:inline;">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                            <button type="submit" class="btn btn-primary">Save to Tracker</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php $content = ob_get_clean(); ?>
<?php include __DIR__ . '/layout.php'; ?>
