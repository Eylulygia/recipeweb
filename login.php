<?php
require __DIR__ . '/auth.php';

$pageTitle = 'Login';
$breadcrumbs = [
    ['label' => 'Home', 'url' => '/index.php'],
    ['label' => 'Login'],
];

$error = '';
$redirect = $_GET['redirect'] ?? '/index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $redirect = $_POST['redirect'] ?? '/index.php';

    if ($email === '' || $password === '') {
        $error = 'Please enter email and password.';
    } elseif (login_user($email, $password)) {
        header('Location: ' . $redirect);
        exit;
    } else {
        $error = 'Invalid credentials.';
    }
}

include __DIR__ . '/header.php';
?>

<section class="panel auth-panel">
    <h1>Login</h1>
    <p class="muted">Only allowed users can access the recipes app.</p>

    <?php if ($error): ?>
        <div class="errors"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" placeholder="you@example.com" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>

        <div class="card-actions" style="margin-top:12px;">
            <a class="button" href="/index.php">Back</a>
            <button class="button primary" type="submit">Login</button>
        </div>
    </form>

    <div class="muted" style="margin-top:10px;">
        Sample user: admin@example.com / admin123
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
