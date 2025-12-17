<?php ob_start(); ?>

<div class="header">
    <h1>Application Tracker</h1>
</div>

<div class="kanban-board">
    
    <?php 
    $columns = [
        'todo' => ['label' => 'To Apply', 'color' => '--text-main'],
        'applied' => ['label' => 'Applied', 'color' => '--primary'],
        'interviewing' => ['label' => 'Interviewing', 'color' => '--success'],
        'offer' => ['label' => 'Offer', 'color' => '#8b5cf6'], // Purple
        'rejected' => ['label' => 'Rejected', 'color' => '--danger']
    ];
    ?>

    <?php foreach ($columns as $status => $meta): ?>
    <div class="kanban-column">
        <div class="kanban-header" style="border-top-color: var(<?= $meta['color'] ?>);">
            <?= $meta['label'] ?> 
            <span class="count"><?= count($board[$status]) ?></span>
        </div>
        
        <div class="kanban-items">
            <?php foreach ($board[$status] as $app): ?>
            <div class="kanban-card" draggable="true" ondragstart="drag(event)" id="app-<?= $app['id'] ?>" data-id="<?= $app['id'] ?>">
                <div style="font-weight:600; margin-bottom:0.25rem;"><?= htmlspecialchars($app['role_title']) ?></div>
                <div style="font-size:0.85rem; color:var(--text-muted); margin-bottom:0.5rem;"><?= htmlspecialchars($app['company_name']) ?></div>
                
                <form action="/applications/status" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                    <select name="status" onchange="this.form.submit()" style="font-size:0.8rem; padding:0.25rem; width:100%; margin-top:0.5rem;">
                        <?php foreach($columns as $s => $m): ?>
                            <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= $m['label'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>

</div>

<style>
.kanban-board {
    display: flex;
    gap: 1rem;
    overflow-x: auto;
    padding-bottom: 2rem;
    align-items: flex-start;
}
.kanban-column {
    min-width: 260px;
    flex: 1;
    background: var(--bg-card);
    border-radius: var(--radius-md);
    border: 1px solid var(--border);
    display: flex;
    flex-direction: column;
}
.kanban-header {
    padding: 1rem;
    font-weight: 600;
    border-top: 3px solid transparent; /* Colored via inline style */
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
}
.kanban-items {
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    min-height: 200px;
}
.kanban-card {
    background: var(--bg-app);
    padding: 1rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--border);
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}
.count { background:rgba(255,255,255,0.1); padding:0 0.5rem; border-radius:1rem; font-size:0.8rem; }
</style>

<?php $content = ob_get_clean(); ?>
<?php include __DIR__ . '/layout.php'; ?>
