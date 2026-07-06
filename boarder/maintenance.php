<?php

require_once __DIR__ . '/../includes/layout.php';
require_login('boarder', '..');

$user = current_user();
$boarder = sample_current_boarder($user['boarder_id'] ?? 201);
$requests = array_values(array_filter(sample_maintenance_requests(), function ($request) use ($boarder) {
    return (int) $request['boarder_id'] === (int) $boarder['id'];
}));

render_app_header('Maintenance', 'boarder', 'maintenance', '..');
?>
<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="table-panel">
            <div class="section-title">
                <div>
                    <h2 class="h4">My requests</h2>
                    <p>Track submitted maintenance issues.</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Request</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                            <tr>
                                <td><strong><?php echo e($request['title']); ?></strong><br><small class="text-muted"><?php echo e($request['id']); ?></small></td>
                                <td><?php echo e($request['category']); ?></td>
                                <td><?php echo e($request['date']); ?></td>
                                <td><?php echo status_badge($request['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5 mb-4">
        <form class="dormis-panel" data-draft-form>
            <div class="section-title">
                <div>
                    <h2 class="h4">Submit request</h2>
                    <p>Report facility issues to the dorm admin.</p>
                </div>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <select class="custom-select" id="category" required>
                    <option value="">Choose category</option>
                    <option>Plumbing</option>
                    <option>Electrical</option>
                    <option>Furniture</option>
                    <option>Internet</option>
                    <option>Cleaning</option>
                </select>
            </div>
            <div class="form-group">
                <label for="title">Short title</label>
                <input class="form-control" id="title" required placeholder="Example: AC is not cooling">
            </div>
            <div class="form-group">
                <label for="details">Details</label>
                <textarea class="form-control" id="details" rows="5" required placeholder="Describe the issue clearly"></textarea>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Submit request draft</button>
            <div class="draft-message mt-3"></div>
        </form>
    </div>
</div>
<?php render_app_footer('..'); ?>

