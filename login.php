<?php

require_once __DIR__ . '/includes/auth.php';

$error = '';

if (is_logged_in()) {
    $target = current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'boarder/dashboard.php';
    header('Location: ' . $target);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Enter both email and password.';
    } elseif (attempt_login($email, $password)) {
        $target = current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'boarder/dashboard.php';
        header('Location: ' . $target);
        exit;
    } else {
        $error = 'The login details do not match the draft accounts.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Dormis</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="login-page">
    <main class="container">
        <div class="login-card">
            <div class="row no-gutters">
                <section class="col-lg-6 login-brand d-flex align-items-center">
                    <div class="login-copy">
                        <img src="assets/img/dormis-brand.png" alt="Dormis">
                        <h1 class="h2 font-weight-bold mt-4">Easing dorm life for admins and boarders.</h1>
                        <p class="text-muted mb-0">This first draft lets you test the look, navigation, and role-based flow before connecting MySQL.</p>
                    </div>
                </section>
                <section class="col-lg-6 p-5 login-form-wrap">
                    <p class="eyebrow">School project preview</p>
                    <h2 class="font-weight-bold mb-4">Sign in to Dormis</h2>

                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
                    <?php endif; ?>

                    <form method="post" novalidate>
                        <div class="form-group">
                            <label for="email">Email address</label>
                            <input class="form-control" type="email" id="email" name="email" required autocomplete="email">
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input class="form-control" type="password" id="password" name="password" required autocomplete="current-password">
                        </div>
                        <button class="btn btn-primary btn-block btn-lg" type="submit">Log in</button>
                    </form>

                    <div class="credential-box mt-4">
                        <strong>Draft accounts</strong>
                        <div class="row mt-3">
                            <div class="col-md-6 mb-2">
                                <button type="button" class="btn btn-outline-primary btn-block" data-fill-login data-email="admin@dormis.test" data-password="admin123">Use admin</button>
                                <small class="text-muted d-block mt-2">admin@dormis.test<br>admin123</small>
                            </div>
                            <div class="col-md-6 mb-2">
                                <button type="button" class="btn btn-outline-primary btn-block" data-fill-login data-email="boarder@dormis.test" data-password="boarder123">Use boarder</button>
                                <small class="text-muted d-block mt-2">boarder@dormis.test<br>boarder123</small>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
    <script src="assets/js/app.js"></script>
</body>
</html>

