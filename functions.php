<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function redirect($page) {
    header('Location: ' . $page);
    exit;
}

function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

function flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function daysUntil($date) {
    $today = new DateTime('today');
    $expiry = new DateTime($date);
    return (int)$today->diff($expiry)->format('%r%a');
}

function expiryStatus($date) {
    $days = daysUntil($date);

    if ($days < 0) {
        return ['label' => 'Expired', 'class' => 'danger', 'days' => $days];
    }
    if ($days === 0) {
        return ['label' => 'Expires today', 'class' => 'danger', 'days' => $days];
    }
    if ($days <= 3) {
        return ['label' => 'Expiring soon', 'class' => 'warning', 'days' => $days];
    }
    return ['label' => 'Fresh', 'class' => 'success', 'days' => $days];
}

function pageHeader($title) {
    $userLoggedIn = isset($_SESSION['user_id']);
    $username = $_SESSION['username'] ?? '';
    $flash = getFlash();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($title) ?> - FoodShare</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
    <nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">🥕 FoodShare</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <?php if ($userLoggedIn): ?>
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="inventory.php">My Inventory</a></li>
                        <li class="nav-item"><a class="nav-link" href="community.php">Community Food</a></li>
                        <li class="nav-item"><a class="nav-link" href="my_requests.php">My Requests</a></li>
                        <li class="nav-item"><a class="nav-link" href="add_food.php">Add Food</a></li>
                        <li class="nav-item"><span class="nav-link user-name">Hi, <?= e($username) ?></span></li>
                        <li class="nav-item"><a class="btn btn-light btn-sm px-3" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="community.php">Community Food</a></li>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="btn btn-light btn-sm px-3" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    <?php
}

function pageFooter() {
    ?>
    </main>
    <footer class="site-footer mt-5">
        <div class="container text-center py-4">
            <p class="mb-1">🥕 <strong>FoodShare</strong> — keep good food useful, not wasted.</p>
            <small>Web Programming Lab Project · Built with PHP, MySQL, HTML, CSS, JavaScript & Bootstrap</small>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    </body>
    </html>
    <?php
}
?>
