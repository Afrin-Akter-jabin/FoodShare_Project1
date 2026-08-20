<?php
require 'functions.php';
require 'db.php';

if (isset($_SESSION['user_id'])) redirect('dashboard.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Your session expired. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($name === '' || strlen($name) < 2) $errors[] = 'Please enter your name.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
        if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
        if ($password !== $confirm) $errors[] = 'Passwords do not match.';

        if (!$errors) {
            $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors[] = 'An account with this email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
                $stmt->execute([$name, $email, $hash]);
                flash('success', 'Account created successfully. You can now log in.');
                redirect('login.php');
            }
        }
    }
}

pageHeader('Register');
?>
<div class="auth-card mx-auto">
    <div class="text-center mb-4"><div class="auth-icon">🌱</div><h2 class="fw-bold">Create your account</h2><p class="text-muted">Start keeping your food organized.</p></div>
    <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="POST" onsubmit="return validateRegisterForm()">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="name" id="name" class="form-control" required value="<?= e($_POST['name'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" id="password" class="form-control" required minlength="6"></div>
        <div class="mb-3"><label class="form-label">Retype Password</label><input type="password" name="confirm_password" id="confirm_password" class="form-control" required><small id="passwordMessage"></small></div>
        <button class="btn btn-success w-100">Register</button>
    </form>
    <p class="text-center mt-3 mb-0">Already have an account? <a href="login.php">Login here</a></p>
</div>
<?php pageFooter(); ?>
