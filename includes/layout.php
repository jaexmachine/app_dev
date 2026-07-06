<?php

require_once __DIR__ . '/auth.php';

function render_nav_link($href, $label, $activeKey, $currentKey, $basePath)
{
    $active = $activeKey === $currentKey ? ' active' : '';

    echo '<a class="app-nav-link' . $active . '" href="' . e(asset_path($basePath, $href)) . '">' . e($label) . '</a>';
}

function render_app_header($title, $area, $activeKey, $basePath = '..')
{
    $user = current_user();
    $nav = $area === 'admin'
        ? [
            ['admin/dashboard.php', 'Dashboard', 'dashboard'],
            ['admin/rooms.php', 'Rooms', 'rooms'],
            ['admin/boarders.php', 'Boarders', 'boarders'],
            ['admin/billing.php', 'Billing', 'billing'],
            ['admin/maintenance.php', 'Maintenance', 'maintenance'],
        ]
        : [
            ['boarder/dashboard.php', 'Dashboard', 'dashboard'],
            ['boarder/profile.php', 'Profile', 'profile'],
            ['boarder/bills.php', 'Bills', 'bills'],
            ['boarder/maintenance.php', 'Maintenance', 'maintenance'],
        ];
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title); ?> | Dormis</title>
    <link rel="stylesheet" href="<?php echo e(asset_path($basePath, 'assets/vendor/bootstrap/bootstrap.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset_path($basePath, 'assets/css/styles.css')); ?>">
</head>
<body class="app-body">
    <div class="mobile-scrim" data-sidebar-close></div>
    <div class="app-shell">
        <aside class="app-sidebar" id="appSidebar">
            <div class="sidebar-brand">
                <img src="<?php echo e(asset_path($basePath, 'assets/img/dormis-brand.png')); ?>" alt="Dormis">
            </div>
            <div class="sidebar-label"><?php echo e($area === 'admin' ? 'Admin Workspace' : 'Boarder Portal'); ?></div>
            <nav class="app-nav">
                <?php foreach ($nav as $item) {
                    render_nav_link($item[0], $item[1], $item[2], $activeKey, $basePath);
                } ?>
            </nav>
            <div class="sidebar-footer">
                <div class="user-mini">
                    <div class="avatar"><?php echo e(dormis_initials($user['name'] ?? 'Dormis')); ?></div>
                    <div>
                        <strong><?php echo e($user['name'] ?? 'Dormis User'); ?></strong>
                        <span><?php echo e(ucfirst($user['role'] ?? 'guest')); ?></span>
                    </div>
                </div>
                <a class="btn btn-outline-primary btn-block btn-sm mt-3" href="<?php echo e(asset_path($basePath, 'logout.php')); ?>">Log out</a>
            </div>
        </aside>

        <main class="app-main">
            <header class="topbar">
                <button type="button" class="sidebar-toggle" data-sidebar-toggle aria-label="Open navigation">
                    <span></span><span></span><span></span>
                </button>
                <div>
                    <p class="eyebrow mb-1"><?php echo e($area === 'admin' ? 'Dormitory operations' : 'My dorm space'); ?></p>
                    <h1><?php echo e($title); ?></h1>
                </div>
                <div class="topbar-pill d-none d-md-flex">Initial UI draft</div>
            </header>
            <section class="content-wrap">
    <?php
}

function render_app_footer($basePath = '..')
{
    ?>
            </section>
        </main>
    </div>
    <script src="<?php echo e(asset_path($basePath, 'assets/js/app.js')); ?>"></script>
</body>
</html>
    <?php
}

