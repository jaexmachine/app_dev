<?php

require_once __DIR__ . '/../includes/layout.php';
require_login('boarder', '..');

$user = current_user();
$boarder = sample_current_boarder($user['boarder_id'] ?? 201);
$bills = array_values(array_filter(sample_bills(), function ($bill) use ($boarder) {
    return (int) $bill['boarder_id'] === (int) $boarder['id'];
}));
$requests = array_values(array_filter(sample_maintenance_requests(), function ($request) use ($boarder) {
    return (int) $request['boarder_id'] === (int) $boarder['id'];
}));
$currentBill = $bills[0] ?? null;

render_app_header('Boarder Dashboard', 'boarder', 'dashboard', '..');
?>
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="stat-card">
            <span>Assigned room</span>
            <strong><?php echo e($boarder['room']); ?></strong>
            <small>Move-in date: <?php echo e($boarder['move_in']); ?></small>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="stat-card">
            <span>Current bill</span>
            <strong><?php echo e($currentBill ? money($currentBill['rent'] + $currentBill['utilities']) : money(0)); ?></strong>
            <small><?php echo $currentBill ? status_badge($currentBill['status']) : 'No bill yet'; ?></small>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="stat-card">
            <span>Maintenance requests</span>
            <strong><?php echo e(count($requests)); ?></strong>
            <small>Your submitted reports</small>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="dormis-panel">
            <div class="section-title">
                <div>
                    <h2 class="h4">My room and billing</h2>
                    <p>A boarder-only view of personal dorm details.</p>
                </div>
            </div>
            <dl class="row mb-0">
                <dt class="col-sm-4">Name</dt>
                <dd class="col-sm-8"><?php echo e($boarder['name']); ?></dd>
                <dt class="col-sm-4">Room</dt>
                <dd class="col-sm-8"><?php echo e($boarder['room']); ?></dd>
                <dt class="col-sm-4">Contact</dt>
                <dd class="col-sm-8"><?php echo e($boarder['phone']); ?></dd>
                <dt class="col-sm-4">Emergency contact</dt>
                <dd class="col-sm-8"><?php echo e($boarder['guardian']); ?>, <?php echo e($boarder['emergency_phone']); ?></dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-5 mb-4">
        <div class="dormis-panel">
            <div class="section-title">
                <div>
                    <h2 class="h4">Recent maintenance</h2>
                    <p>Status updates from the dorm admin.</p>
                </div>
            </div>
            <ul class="soft-list">
                <?php foreach ($requests as $request): ?>
                    <li>
                        <div class="d-flex justify-content-between">
                            <strong><?php echo e($request['title']); ?></strong>
                            <?php echo status_badge($request['status']); ?>
                        </div>
                        <small class="text-muted"><?php echo e($request['category']); ?> submitted <?php echo e($request['date']); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php render_app_footer('..'); ?>

