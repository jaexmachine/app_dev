<?php

require_once __DIR__ . '/../includes/layout.php';
require_login('admin', '..');

$rooms = sample_rooms();

render_app_header('Room Management', 'admin', 'rooms', '..');
?>
<div class="row">
    <div class="col-xl-8 mb-4">
        <div class="table-panel">
            <div class="section-title">
                <div>
                    <h2 class="h4">Rooms</h2>
                    <p>Create, update, and review room availability.</p>
                </div>
                <input class="form-control" style="max-width: 260px;" type="search" placeholder="Search rooms" data-table-filter="#roomsTable">
            </div>
            <div class="table-responsive">
                <table class="table" id="roomsTable">
                    <thead>
                        <tr>
                            <th>Room</th>
                            <th>Type</th>
                            <th>Capacity</th>
                            <th>Rate</th>
                            <th>Status</th>
                            <th>Draft actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rooms as $room): ?>
                            <tr>
                                <td><strong><?php echo e($room['number']); ?></strong></td>
                                <td><?php echo e($room['type']); ?></td>
                                <td><?php echo e($room['occupied']); ?>/<?php echo e($room['capacity']); ?></td>
                                <td><?php echo e(money($room['rate'])); ?></td>
                                <td><?php echo status_badge($room['status']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" type="button">Edit</button>
                                    <button class="btn btn-sm btn-outline-secondary" type="button">Archive</button>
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
                    <h2 class="h4">Add room</h2>
                    <p>Preview form for admin room CRUD.</p>
                </div>
            </div>
            <div class="form-group">
                <label for="roomNumber">Room number</label>
                <input class="form-control" id="roomNumber" required placeholder="Example: E-205">
            </div>
            <div class="form-group">
                <label for="roomType">Room type</label>
                <select class="custom-select" id="roomType" required>
                    <option value="">Choose type</option>
                    <option>Standard Shared</option>
                    <option>Premium Shared</option>
                    <option>Solo Room</option>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group col-6">
                    <label for="capacity">Capacity</label>
                    <input class="form-control" id="capacity" type="number" min="1" value="4" required>
                </div>
                <div class="form-group col-6">
                    <label for="rate">Monthly rate</label>
                    <input class="form-control" id="rate" type="number" min="0" value="4500" required>
                </div>
            </div>
            <div class="form-group">
                <label for="roomStatus">Status</label>
                <select class="custom-select" id="roomStatus">
                    <option>Available</option>
                    <option>Full</option>
                    <option>Unavailable</option>
                </select>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Save room draft</button>
            <div class="draft-message mt-3"></div>
        </form>
    </div>
</div>
<?php render_app_footer('..'); ?>

