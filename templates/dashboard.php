<?php ob_start(); ?>

<div class="header">
    <h1>Dashboard</h1>
    <a href="/jobs?force_run=1" class="btn btn-primary">Run Auto-Pilot Now</a>
</div>

<!-- Stats Grid -->
<div class="card-grid">
    <div class="card">
        <div class="stat-label">New Leads</div>
        <div class="stat-value" style="color: var(--primary);"><?= $stats['new_leads'] ?></div>
    </div>
    
    <div class="card">
        <div class="stat-label">Applications Sent</div>
        <div class="stat-value" style="color: var(--text-main);"><?= $stats['applied'] ?></div>
    </div>
    
    <div class="card">
        <div class="stat-label">Interviews</div>
        <div class="stat-value" style="color: var(--success);"><?= $stats['interviewing'] ?></div>
    </div>
</div>

<div class="card">
    <h2>Recent Activity</h2>
    <div style="margin-top: 1rem; color: var(--text-muted); padding: 2rem; text-align: center; border: 1px dashed var(--border); border-radius: var(--radius-md);">
        No recent activity. setup your profile to start finding jobs!
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php include __DIR__ . '/layout.php'; ?>
