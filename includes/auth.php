<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../data/sample.php';

if (session_status() === PHP_SESSION_NONE) {
    $sessionPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'sessions';
    if (!is_dir($sessionPath)) {
        mkdir($sessionPath, 0775, true);
    }

    $resolvedSessionPath = realpath($sessionPath);
    if ($resolvedSessionPath !== false) {
        session_save_path($resolvedSessionPath);
    }

    session_start();
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in()
{
    return current_user() !== null;
}

function attempt_login($email, $password)
{
    $email = strtolower(trim((string) $email));

    foreach (sample_users() as $user) {
        if (strtolower($user['email']) === $email && password_verify((string) $password, $user['password_hash'])) {
            unset($user['password_hash']);
            session_regenerate_id(true);
            $_SESSION['user'] = $user;

            return true;
        }
    }

    return false;
}

function logout_user()
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}

function require_login($role = null, $basePath = '.')
{
    if (!is_logged_in()) {
        header('Location: ' . asset_path($basePath, 'login.php'));
        exit;
    }

    if ($role !== null && current_user()['role'] !== $role) {
        $target = current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'boarder/dashboard.php';
        header('Location: ' . asset_path($basePath, $target));
        exit;
    }
}
