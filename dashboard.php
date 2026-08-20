<?php
require 'functions.php';
requireLogin();
require 'db.php';

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare('SELECT COUNT(*) FROM food_items WHERE user_id = ?');
$stmt->execute([$userId]);
$total = (int)$stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM food_items WHERE user_id = ? AND expiry_date < CURDATE()");
$stmt->execute([$userId]);
$expired = (int)$stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM food_items WHERE user_id = ? AND expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY)");
$stmt->execute([$userId]);
$soon = (int)$stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM shared_food sf WHERE sf.user_id = ? AND sf.status = 'available'");
$stmt->execute([$userId]);
$shared = (int)$stmt->fetchColumn();

$stmt = $conn->prepare('SELECT * FROM food_items WHERE user_id = ? ORDER BY expiry_date ASC LIMIT 5');
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

pageHeader('Dashboard');
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4"><div><span class="eyebrow text-success">Your space</span><h1 class="fw-bold mb-1">Food Dashboard</h1><p class="text-muted mb-0">A quick look at what needs your attention.</p></div><a href="add_food.php" class="btn btn-success">+ Add Food</a></div>
<div class="row g-4 mb-5">
    <div class="col-md-6 col-lg-3"><div class="stat-card"><span class="stat-icon">📦</span><small>Total Items</small><strong><?= $total ?></strong></div></div>
    <div class="col-md-6 col-lg-3"><div class="stat-card warning-stat"><span class="stat-icon">⏰</span><small>Expiring Soon</small><strong><?= $soon ?></strong></div></div>
    <div class="col-md-6 col-lg-3"><div class="stat-card danger-stat"><span class="stat-icon">⚠️</span><small>Expired</small><strong><?= $expired ?></strong></div></div>
    <div class="col-md-6 col-lg-3"><div class="stat-card success-stat"><span class="stat-icon">🤝</span><small>Shared by You</small><strong><?= $shared ?></strong></div></div>
</div>
<div class="card clean-card">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3"><h3 class="fw-bold mb-0">Expiry Watch</h3><a href="inventory.php" class="btn btn-outline-success btn-sm">View all inventory</a></div>
        <?php if (!$items): ?><div class="empty-state"><div>🥕</div><h5>No food added yet</h5><p>Add your first food item to start tracking it.</p><a href="add_food.php" class="btn btn-success">Add Food</a></div>
        <?php else: ?>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Food</th><th>Category</th><th>Quantity</th><th>Expiry</th><th>Status</th></tr></thead><tbody>
        <?php foreach ($items as $item): $status = expiryStatus($item['expiry_date']); ?>
            <tr><td><strong><?= e($item['food_name']) ?></strong></td><td><?= e($item['category']) ?></td><td><?= e($item['quantity']) ?> <?= e($item['unit']) ?></td><td><?= e(date('d M Y', strtotime($item['expiry_date']))) ?></td><td><span class="badge text-bg-<?= e($status['class']) ?>"><?= e($status['label']) ?></span></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <?php endif; ?>
    </div>
</div>
<?php pageFooter(); ?>
