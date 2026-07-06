<?php

require_once __DIR__ . '/../includes/layout.php';
require_login('admin', '..');

$requests = sample_maintenance_requests();

render_app_header('Maintenance Requests', 'admin', 'maintenance', '..');
?>
<div class="row">
    <div class="col-xl-8 mb-4">
        <div class="table-panel">
            <div class="section-title">
                <div>
                    <h2 class="h4">Request queue</h2>
                    <p>Review, prioritize, and update maintenance status.</p>
                </div>
                <input class="form-control" style="max-width: 260px;" type="search" placeholder="Search requests" data-table-filter="#maintenanceTable">
            </div>
            <div class="table-responsive">
                <table class="table" id="maintenanceTable">
                    <thead>
                        <tr>
                            <th>Request</th>
                            <th>Boarder</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Draft actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($request['title']); ?></strong><br>
                                    <small class="text-muted"><?php echo e($request['id']); ?> on <?php echo e($request['date']); ?></small>
                                </td>
                                <td><?php echo e($request['boarder']); ?><br><small class="text-muted"><?php echo e($request['room']); ?></small></td>
                                <td><?php echo e($request['category']); ?></td>
                                <td><?php echo status_badge($request['priority']); ?></td>
                                <td><?php echo status_badge($request['status']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" type="button">Update</button>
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
                    <h2 class="h4">Update status</h2>
                    <p>Admin response draft for maintenance tracking.</p>
                </div>
            </div>
            <div class="form-group">
                <label for="requestId">Request</label>
                <select class="custom-select" id="requestId" required>
                    <?php foreach ($requests as $request): ?>
                        <option><?php echo e($request['id']); ?> - <?php echo e($request['title']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="status">New status</label>
                <select class="custom-select" id="status" required>
                    <option>Pending</option>
                    <option>In Progress</option>
                    <option>Resolved</option>
                </select>
            </div>
            <div class="form-group">
                <label for="adminNote">Admin note</label>
                <textarea class="form-control" id="adminNote" rows="4" placeholder="Add repair notes for the boarder"></textarea>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Update request draft</button>
            <div class="draft-message mt-3"></div>
        </form>
    </div>
</div>
<?php render_app_footer('..'); ?>

