<?php

require_once __DIR__ . '/../includes/layout.php';
require_login('boarder', '..');

$user = current_user();
$boarder = sample_current_boarder($user['boarder_id'] ?? 201);

render_app_header('My Profile', 'boarder', 'profile', '..');
?>
<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="dormis-panel">
            <div class="d-flex align-items-center mb-4">
                <div class="avatar mr-3"><?php echo e(dormis_initials($boarder['name'])); ?></div>
                <div>
                    <h2 class="h4 mb-1"><?php echo e($boarder['name']); ?></h2>
                    <p class="text-muted mb-0"><?php echo e($boarder['email']); ?></p>
                </div>
            </div>
            <dl class="row mb-0">
                <dt class="col-sm-5">Boarder ID</dt>
                <dd class="col-sm-7"><?php echo e($boarder['id']); ?></dd>
                <dt class="col-sm-5">Room</dt>
                <dd class="col-sm-7"><?php echo e($boarder['room']); ?></dd>
                <dt class="col-sm-5">Phone</dt>
                <dd class="col-sm-7"><?php echo e($boarder['phone']); ?></dd>
                <dt class="col-sm-5">Status</dt>
                <dd class="col-sm-7"><?php echo status_badge($boarder['status']); ?></dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-7 mb-4">
        <form class="dormis-panel" data-draft-form>
            <div class="section-title">
                <div>
                    <h2 class="h4">Update contact details</h2>
                    <p>Boarders can update personal and emergency information.</p>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="phone">Phone number</label>
                    <input class="form-control" id="phone" value="<?php echo e($boarder['phone']); ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="email">Email address</label>
                    <input class="form-control" id="email" type="email" value="<?php echo e($boarder['email']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="guardian">Emergency contact</label>
                    <input class="form-control" id="guardian" value="<?php echo e($boarder['guardian']); ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="emergencyPhone">Emergency phone</label>
                    <input class="form-control" id="emergencyPhone" value="<?php echo e($boarder['emergency_phone']); ?>" required>
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Save profile draft</button>
            <div class="draft-message mt-3"></div>
        </form>
    </div>
</div>
<?php render_app_footer('..'); ?>

