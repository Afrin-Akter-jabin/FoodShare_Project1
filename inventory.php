<?php
require 'functions.php';
requireLogin();
require 'db.php';

$userId = $_SESSION['user_id'];
$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? 'all';

$sql = 'SELECT * FROM food_items WHERE user_id = ?';
$params = [$userId];
if ($search !== '') {
    $sql .= ' AND (food_name LIKE ? OR category LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if ($statusFilter === 'expired') $sql .= ' AND expiry_date < CURDATE()';
if ($statusFilter === 'soon') $sql .= ' AND expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY)';
if ($statusFilter === 'fresh') $sql .= ' AND expiry_date > DATE_ADD(CURDATE(), INTERVAL 3 DAY)';
$sql .= ' ORDER BY expiry_date ASC, food_name ASC';

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

pageHeader('My Inventory');
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4"><div><span class="eyebrow text-success">Your food list</span><h1 class="fw-bold mb-1">My Inventory</h1><p class="text-muted mb-0">Search and update your food whenever you need.</p></div><a href="add_food.php" class="btn btn-success">+ Add Food</a></div>
<form class="filter-box mb-4" method="GET"><div class="row g-2 align-items-end"><div class="col-md-6"><label class="form-label">Search</label><input class="form-control" name="search" value="<?= e($search) ?>" placeholder="Search food or category"></div><div class="col-md-4"><label class="form-label">Expiry Status</label><select class="form-select" name="status"><option value="all" <?= $statusFilter==='all'?'selected':'' ?>>All items</option><option value="fresh" <?= $statusFilter==='fresh'?'selected':'' ?>>Fresh</option><option value="soon" <?= $statusFilter==='soon'?'selected':'' ?>>Expiring soon</option><option value="expired" <?= $statusFilter==='expired'?'selected':'' ?>>Expired</option></select></div><div class="col-md-2"><button class="btn btn-dark w-100">Filter</button></div></div></form>
<div class="card clean-card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th class="ps-4">Food</th><th>Category</th><th>Quantity</th><th>Purchased</th><th>Expiry</th><th>Status</th><th class="pe-4">Actions</th></tr></thead><tbody>
<?php if (!$items): ?><tr><td colspan="7" class="text-center py-5"><div class="empty-state"><div>🔎</div><h5>No matching food found</h5><p class="mb-0">Try another search or add a new item.</p></div></td></tr><?php endif; ?>
<?php foreach ($items as $item): $status = expiryStatus($item['expiry_date']); ?>
<tr><td class="ps-4"><strong><?= e($item['food_name']) ?></strong><?php if ($item['notes']): ?><br><small class="text-muted"><?= e($item['notes']) ?></small><?php endif; ?></td><td><?= e($item['category']) ?></td><td><?= e($item['quantity']) ?> <?= e($item['unit']) ?></td><td><?= e(date('d M Y', strtotime($item['purchase_date']))) ?></td><td><?= e(date('d M Y', strtotime($item['expiry_date']))) ?></td><td><span class="badge text-bg-<?= e($status['class']) ?>"><?= e($status['label']) ?></span></td><td class="pe-4"><a href="edit_food.php?id=<?= (int)$item['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a> <?php if ($status['days'] >= 0): ?><a href="share_food.php?food_id=<?= (int)$item['id'] ?>" class="btn btn-sm btn-outline-success">Share</a> <?php endif; ?><a href="delete_food.php?id=<?= (int)$item['id'] ?>&token=<?= e(csrfToken()) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this food item?')">Delete</a></td></tr>
<?php endforeach; ?>
</tbody></table></div></div></div>
<?php pageFooter(); ?>
