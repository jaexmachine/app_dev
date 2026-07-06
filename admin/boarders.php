<?php

require_once __DIR__ . '/../includes/layout.php';
require_login('admin', '..');

$boarders = sample_boarders();
$rooms = sample_rooms();

render_app_header('Boarder Accounts', 'admin', 'boarders', '..');
?>
<div class="row">
    <div class="col-xl-8 mb-4">
        <div class="table-panel">
            <div class="section-title">
                <div>
                    <h2 class="h4">Registered boarders</h2>
                    <p>Only admins can create boarder accounts.</p>
                </div>
                <input class="form-control" style="max-width: 260px;" type="search" placeholder="Search boarders" data-table-filter="#boardersTable">
            </div>
            <div class="table-responsive">
                <table class="table" id="boardersTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Room</th>
                            <th>Move-in</th>
                            <th>Status</th>
                            <th>Draft actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($boarders as $boarder): ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($boarder['name']); ?></strong><br>
                                    <small class="text-muted"><?php echo e($boarder['email']); ?></small>
                                </td>
                                <td><?php echo e($boarder['phone']); ?></td>
                                <td><?php echo e($boarder['room']); ?></td>
                                <td><?php echo e($boarder['move_in']); ?></td>
                                <td><?php echo status_badge($boarder['status']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" type="button">Edit</button>
                                    <button class="btn btn-sm btn-outline-secondary" type="button">View</button>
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
                    <h2 class="h4">Create boarder</h2>
                    <p>Account and profile details in one admin form.</p>
                </div>
            </div>
            <div class="form-group">
                <label for="fullName">Full name</label>
                <input class="form-control" id="fullName" required>
            </div>
            <div class="form-group">
                <label for="email">Email address</label>
                <input class="form-control" id="email" type="email" required>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="phone">Phone</label>
                    <input class="form-control" id="phone" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="room">Assign room</label>
                    <select class="custom-select" id="room" required>
                        <option value="">Choose</option>
                        <?php foreach ($rooms as $room): ?>
                            <option><?php echo e($room['number']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="guardian">Emergency contact</label>
                <input class="form-control" id="guardian" required>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Create account draft</button>
            <div class="draft-message mt-3"></div>
        </form>
    </div>
</div>
<?php render_app_footer('..'); ?>

