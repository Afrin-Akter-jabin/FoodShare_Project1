<?php
require 'functions.php';
requireLogin();
require 'db.php';

$errors = [];
$foodId = (int)($_GET['food_id'] ?? $_POST['food_id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM food_items WHERE id = ? AND user_id = ?');
$stmt->execute([$foodId, $_SESSION['user_id']]);
$food = $stmt->fetch();
if (!$food) { flash('danger', 'Food item not found.'); redirect('inventory.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) $errors[] = 'Your session expired. Please try again.';
    $quantity = (float)($_POST['quantity'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $pickupNote = trim($_POST['pickup_note'] ?? '');
    if ($quantity <= 0) $errors[] = 'Quantity must be greater than zero.';
    if ($quantity > (float)$food['quantity']) $errors[] = 'You cannot share more than you currently have.';
    if (daysUntil($food['expiry_date']) < 0) $errors[] = 'Expired food cannot be listed for sharing.';

    if (!$errors) {
        $stmt = $conn->prepare('INSERT INTO shared_food (food_id, user_id, quantity, description, pickup_note) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$foodId, $_SESSION['user_id'], $quantity, $description, $pickupNote]);
        flash('success', 'Your surplus food is now listed in the community.');
        redirect('community.php');
    }
}

pageHeader('Share Food');
?>
<div class="form-page"><div class="card clean-card"><div class="card-body p-4 p-md-5"><span class="eyebrow text-success">Give it another home</span><h2 class="fw-bold mt-2">Share <?= e($food['food_name']) ?></h2><p class="text-muted">Available quantity: <?= e($food['quantity']) ?> <?= e($food['unit']) ?> · Expiry: <?= e(date('d M Y', strtotime($food['expiry_date']))) ?></p>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="POST"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="food_id" value="<?= $foodId ?>">
<div class="mb-3"><label class="form-label">Quantity to Share</label><input type="number" step="0.01" min="0.01" max="<?= e($food['quantity']) ?>" name="quantity" class="form-control" required value="<?= e($_POST['quantity'] ?? $food['quantity']) ?>"></div>
<div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3" placeholder="Example: Bought too much and would rather share it than let it go unused."><?= e($_POST['description'] ?? '') ?></textarea></div>
<div class="mb-3"><label class="form-label">Pickup Note</label><input class="form-control" name="pickup_note" value="<?= e($_POST['pickup_note'] ?? '') ?>" placeholder="Example: Pickup after 6 PM"></div>
<div class="d-flex gap-2"><button class="btn btn-success">List for Sharing</button><a href="inventory.php" class="btn btn-outline-secondary">Cancel</a></div>
</form></div></div></div>
<?php pageFooter(); ?>
