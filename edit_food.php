<?php
require 'functions.php';
requireLogin();
require 'db.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM food_items WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
$item = $stmt->fetch();
if (!$item) { flash('danger', 'Food item not found.'); redirect('inventory.php'); }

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
    if (!is_numeric($quantity) || $quantity <= 0) $errors[] = 'Quantity must be greater than zero.';
    if ($expiryDate < $purchaseDate) $errors[] = 'Expiry date cannot be before purchase date.';

    if (!$errors) {
        $stmt = $conn->prepare('UPDATE food_items SET food_name=?, category=?, quantity=?, unit=?, purchase_date=?, expiry_date=?, notes=? WHERE id=? AND user_id=?');
        $stmt->execute([$foodName, $category, $quantity, $unit, $purchaseDate, $expiryDate, $notes, $id, $_SESSION['user_id']]);
        flash('success', 'Food item updated successfully.');
        redirect('inventory.php');
    }
    $item = array_merge($item, compact('foodName','category','quantity','unit','purchaseDate','expiryDate','notes'));
}

pageHeader('Edit Food');
?>
<div class="form-page"><div class="card clean-card"><div class="card-body p-4 p-md-5"><h2 class="fw-bold mb-4">Edit food item</h2>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="POST"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= $id ?>">
<div class="row g-3"><div class="col-md-6"><label class="form-label">Food Name</label><input class="form-control" name="food_name" required value="<?= e($item['foodName'] ?? $item['food_name']) ?>"></div>
<div class="col-md-6"><label class="form-label">Category</label><select class="form-select" name="category" required><?php foreach (['Dairy','Fruits','Vegetables','Grains','Meat & Fish','Snacks','Beverages','Other'] as $cat): ?><option <?= (($item['category'] ?? '') === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Quantity</label><input class="form-control" type="number" step="0.01" min="0.01" name="quantity" required value="<?= e($item['quantity'] ?? '') ?>"></div>
<div class="col-md-4"><label class="form-label">Unit</label><select class="form-select" name="unit" required><?php foreach (['kg','g','litre','ml','pack','piece','bottle','can'] as $unit): ?><option <?= (($item['unit'] ?? '') === $unit) ? 'selected' : '' ?>><?= e($unit) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Purchase Date</label><input class="form-control" type="date" name="purchase_date" required value="<?= e($item['purchaseDate'] ?? $item['purchase_date']) ?>"></div>
<div class="col-md-6"><label class="form-label">Expiry Date</label><input class="form-control" type="date" name="expiry_date" required value="<?= e($item['expiryDate'] ?? $item['expiry_date']) ?>"></div>
<div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="3"><?= e($item['notes'] ?? '') ?></textarea></div></div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update Food</button><a href="inventory.php" class="btn btn-outline-secondary">Cancel</a></div></form></div></div></div>
<?php pageFooter(); ?>
