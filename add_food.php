<?php
require 'functions.php';
requireLogin();
require 'db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) $errors[] = 'Your session expired. Please try again.';

    $foodName = trim($_POST['food_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');
    $unit = trim($_POST['unit'] ?? '');
    $purchaseDate = $_POST['purchase_date'] ?? '';
    $expiryDate = $_POST['expiry_date'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    if ($foodName === '') $errors[] = 'Food name is required.';
    if ($category === '') $errors[] = 'Please select a category.';
    if (!is_numeric($quantity) || $quantity <= 0) $errors[] = 'Quantity must be greater than zero.';
    if ($unit === '') $errors[] = 'Please select a unit.';
    if ($purchaseDate === '' || $expiryDate === '') $errors[] = 'Purchase and expiry dates are required.';
    if ($purchaseDate && $expiryDate && $expiryDate < $purchaseDate) $errors[] = 'Expiry date cannot be before purchase date.';

    if (!$errors) {
        $stmt = $conn->prepare('INSERT INTO food_items (user_id, food_name, category, quantity, unit, purchase_date, expiry_date, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'], $foodName, $category, $quantity, $unit, $purchaseDate, $expiryDate, $notes]);
        flash('success', 'Food item added to your inventory.');
        redirect('inventory.php');
    }
}

pageHeader('Add Food');
?>
<div class="form-page"><div class="card clean-card"><div class="card-body p-4 p-md-5">
<h2 class="fw-bold mb-1">Add food to inventory</h2><p class="text-muted mb-4">Keep the details simple. You can edit them later.</p>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="POST">
<input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Food Name</label><input class="form-control" name="food_name" required value="<?= e($_POST['food_name'] ?? '') ?>" placeholder="e.g. Milk"></div>
<div class="col-md-6"><label class="form-label">Category</label><select class="form-select" name="category" required><option value="">Choose...</option><?php foreach (['Dairy','Fruits','Vegetables','Grains','Meat & Fish','Snacks','Beverages','Other'] as $cat): ?><option <?= (($_POST['category'] ?? '') === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Quantity</label><input class="form-control" type="number" step="0.01" min="0.01" name="quantity" required value="<?= e($_POST['quantity'] ?? '') ?>"></div>
<div class="col-md-4"><label class="form-label">Unit</label><select class="form-select" name="unit" required><option value="">Choose...</option><?php foreach (['kg','g','litre','ml','pack','piece','bottle','can'] as $unit): ?><option <?= (($_POST['unit'] ?? '') === $unit) ? 'selected' : '' ?>><?= e($unit) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Purchase Date</label><input class="form-control" type="date" name="purchase_date" required value="<?= e($_POST['purchase_date'] ?? date('Y-m-d')) ?>"></div>
<div class="col-md-6"><label class="form-label">Expiry Date</label><input class="form-control" type="date" name="expiry_date" required value="<?= e($_POST['expiry_date'] ?? '') ?>"></div>
<div class="col-12"><label class="form-label">Notes <span class="text-muted">(optional)</span></label><textarea class="form-control" name="notes" rows="3" placeholder="Anything useful to remember..."> <?= e($_POST['notes'] ?? '') ?></textarea></div>
</div><div class="mt-4 d-flex gap-2"><button class="btn btn-success">Save Food</button><a href="inventory.php" class="btn btn-outline-secondary">Cancel</a></div>
</form></div></div></div>
<?php pageFooter(); ?>
