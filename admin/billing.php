<?php

require_once __DIR__ . '/../includes/layout.php';
require_login('admin', '..');

$bills = sample_bills();
$boarders = sample_boarders();
$unpaidTotal = array_sum(array_map(function ($bill) {
    return $bill['status'] === 'Paid' ? 0 : $bill['rent'] + $bill['utilities'];
}, $bills));

render_app_header('Billing', 'admin', 'billing', '..');
?>
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="stat-card">
            <span>Outstanding balance</span>
            <strong><?php echo e(money($unpaidTotal)); ?></strong>
            <small>Preview total from sample records</small>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="stat-card">
            <span>Paid bills</span>
            <strong><?php echo e(count(array_filter($bills, function ($bill) { return $bill['status'] === 'Paid'; }))); ?></strong>
            <small>Marked paid this draft</small>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="stat-card">
            <span>Overdue bills</span>
            <strong><?php echo e(count(array_filter($bills, function ($bill) { return $bill['status'] === 'Overdue'; }))); ?></strong>
            <small>Needs admin follow-up</small>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-8 mb-4">
        <div class="table-panel">
            <div class="section-title">
                <div>
                    <h2 class="h4">Billing records</h2>
                    <p>Monthly rent and utilities monitoring.</p>
                </div>
                <input class="form-control" style="max-width: 260px;" type="search" placeholder="Search billing" data-table-filter="#billingTable">
            </div>
            <div class="table-responsive">
                <table class="table" id="billingTable">
                    <thead>
                        <tr>
                            <th>Bill ID</th>
                            <th>Boarder</th>
                            <th>Period</th>
                            <th>Total</th>
                            <th>Due</th>
                            <th>Status</th>
                            <th>Draft actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bills as $bill): ?>
                            <tr>
                                <td><strong><?php echo e($bill['id']); ?></strong></td>
                                <td><?php echo e($bill['boarder']); ?><br><small class="text-muted"><?php echo e($bill['room']); ?></small></td>
                                <td><?php echo e($bill['period']); ?></td>
                                <td><?php echo e(money($bill['rent'] + $bill['utilities'])); ?></td>
                                <td><?php echo e($bill['due_date']); ?></td>
                                <td><?php echo status_badge($bill['status']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" type="button">Mark paid</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4 mb-4">
        <form class="dormis-panel" data-draft-form>
            <div class="section-title">
                <div>
                    <h2 class="h4">Generate bill</h2>
                    <p>Admin billing draft before MySQL storage.</p>
                </div>
            </div>
            <div class="form-group">
                <label for="boarder">Boarder</label>
                <select class="custom-select" id="boarder" required>
                    <option value="">Choose boarder</option>
                    <?php foreach ($boarders as $boarder): ?>
                        <option><?php echo e($boarder['name']); ?> - <?php echo e($boarder['room']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="period">Billing period</label>
                <input class="form-control" id="period" value="August 2026" required>
            </div>
            <div class="form-row">
                <div class="form-group col-6">
                    <label for="rent">Rent</label>
                    <input class="form-control" id="rent" type="number" min="0" value="4500" required>
                </div>
                <div class="form-group col-6">
                    <label for="utilities">Utilities</label>
                    <input class="form-control" id="utilities" type="number" min="0" value="700" required>
                </div>
            </div>
            <div class="form-group">
                <label for="dueDate">Due date</label>
                <input class="form-control" id="dueDate" type="date" value="2026-08-15" required>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Save billing draft</button>
            <div class="draft-message mt-3"></div>
        </form>
    </div>
</div>
<?php render_app_footer('..'); ?>

