<?php
require 'functions.php';
require 'db.php';

if (isset($_SESSION['user_id'])) redirect('dashboard.php');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Your session expired. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $stmt = $conn->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['name'];
            redirect('dashboard.php');
        } else {
            $error = 'Email or password is incorrect.';
        }
    }
}

pageHeader('Login');
?>
<div class="auth-card mx-auto">
    <div class="text-center mb-4"><div class="auth-icon">🔐</div><h2 class="fw-bold">Welcome back</h2><p class="text-muted">Log in to manage your food inventory.</p></div>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
        <button class="btn btn-success w-100">Login</button>
    </form>
    <p class="text-center mt-3 mb-0">New here? <a href="register.php">Create an account</a></p>
</div>
<?php pageFooter(); ?>
