<?php

require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    $target = current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'boarder/dashboard.php';
    header('Location: ' . $target);
    exit;
}

header('Location: login.php');
exit;

