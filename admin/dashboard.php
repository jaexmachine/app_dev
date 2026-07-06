<?php

require_once __DIR__ . '/../includes/layout.php';
require_login('admin', '..');

$rooms = sample_rooms();
$boarders = sample_boarders();
$bills = sample_bills();
$requests = sample_maintenance_requests();

$totalRooms = count($rooms);
$availableSlots = array_sum(array_map(function ($room) {
    return max(0, $room['capacity'] - $room['occupied']);
}, $rooms));
$unpaidBills = count(array_filter($bills, function ($bill) {
    return $bill['status'] !== 'Paid';
}));
$pendingRequests = count(array_filter($requests, function ($request) {
    return in_array($request['status'], ['Pending', 'In Progress'], true);
}));

render_app_header('Admin Dashboard', 'admin', 'dashboard', '..');
?>
<div class="row">
    <div class="col-sm-6 col-xl-3 mb-4">
        <div class="stat-card">
            <span>Total rooms</span>
            <strong><?php echo e($totalRooms); ?></strong>
            <small>Across all dorm sections</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-4">
        <div class="stat-card">
            <span>Available slots</span>
            <strong><?php echo e($availableSlots); ?></strong>
            <small>Ready for assignment</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-4">
        <div class="stat-card">
            <span>Active boarders</span>
            <strong><?php echo e(count($boarders)); ?></strong>
            <small>Currently registered</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-4">
        <div class="stat-card">
            <span>Needs attention</span>
            <strong><?php echo e($unpaidBills + $pendingRequests); ?></strong>
            <small><?php echo e($unpaidBills); ?> bills, <?php echo e($pendingRequests); ?> requests</small>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="table-panel">
            <div class="section-title">
                <div>
                    <h2 class="h4">Room occupancy</h2>
                    <p>Quick view of room capacity and availability.</p>
                </div>
                <a class="btn btn-primary" href="rooms.php">Manage rooms</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Room</th>
                            <th>Type</th>
                            <th>Occupancy</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rooms as $room): ?>
                            <tr>
                                <td><strong><?php echo e($room['number']); ?></strong></td>
                                <td><?php echo e($room['type']); ?></td>
                                <td>
                                    <div class="d-flex justify-content-between">
                                        <span><?php echo e($room['occupied']); ?>/<?php echo e($room['capacity']); ?></span>
                                        <small class="text-muted"><?php echo e(percent_value($room['occupied'], $room['capacity'])); ?>%</small>
                                    </div>
                                    <div class="progress mt-1" style="height: 8px;">
                                        <div class="progress-bar" style="width: <?php echo e(percent_value($room['occupied'], $room['capacity'])); ?>%"></div>
                                    </div>
                                </td>
                                <td><?php echo status_badge($room['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="dormis-panel">
            <div class="section-title">
                <div>
                    <h2 class="h4">Maintenance queue</h2>
                    <p>Recent boarder reports.</p>
                </div>
            </div>
            <ul class="soft-list">
                <?php foreach (array_slice($requests, 0, 3) as $request): ?>
                    <li>
                        <div class="d-flex justify-content-between">
                            <strong><?php echo e($request['title']); ?></strong>
                            <?php echo status_badge($request['status']); ?>
                        </div>
                        <small class="text-muted"><?php echo e($request['room']); ?> by <?php echo e($request['boarder']); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a class="btn btn-outline-primary btn-block mt-3" href="maintenance.php">View requests</a>
        </div>
    </div>
</div>
<?php render_app_footer('..'); ?>

