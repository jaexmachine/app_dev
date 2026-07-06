<?php

require_once __DIR__ . '/../includes/layout.php';
require_login('boarder', '..');

$user = current_user();
$boarder = sample_current_boarder($user['boarder_id'] ?? 201);
$bills = array_values(array_filter(sample_bills(), function ($bill) use ($boarder) {
    return (int) $bill['boarder_id'] === (int) $boarder['id'];
}));

render_app_header('My Bills', 'boarder', 'bills', '..');
?>
<div class="table-panel">
    <div class="section-title">
        <div>
            <h2 class="h4">Billing history</h2>
            <p>Boarders can view rent, utilities, due dates, and payment status.</p>
        </div>
        <input class="form-control" style="max-width: 260px;" type="search" placeholder="Search bills" data-table-filter="#myBillsTable">
    </div>
    <div class="table-responsive">
        <table class="table" id="myBillsTable">
            <thead>
                <tr>
                    <th>Bill ID</th>
                    <th>Period</th>
                    <th>Rent</th>
                    <th>Utilities</th>
                    <th>Total</th>
                    <th>Due date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bills as $bill): ?>
                    <tr>
                        <td><strong><?php echo e($bill['id']); ?></strong></td>
                        <td><?php echo e($bill['period']); ?></td>
                        <td><?php echo e(money($bill['rent'])); ?></td>
                        <td><?php echo e(money($bill['utilities'])); ?></td>
                        <td><?php echo e(money($bill['rent'] + $bill['utilities'])); ?></td>
                        <td><?php echo e($bill['due_date']); ?></td>
                        <td><?php echo status_badge($bill['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="empty-note mt-3">
        Payment buttons are intentionally not active yet. The next backend phase will connect bill records to MySQL.
    </div>
</div>
<?php render_app_footer('..'); ?>

