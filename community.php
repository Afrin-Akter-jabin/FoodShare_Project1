<?php
require 'functions.php';
require 'db.php';

$filter = trim($_GET['category'] ?? '');
$sql = "SELECT sf.*, f.food_name, f.category, f.unit, f.expiry_date, u.name AS owner_name
        FROM shared_food sf
        JOIN food_items f ON sf.food_id = f.id
        JOIN users u ON sf.user_id = u.id
        WHERE sf.status = 'available' AND f.expiry_date >= CURDATE()";
$params = [];
if ($filter !== '') { $sql .= ' AND f.category = ?'; $params[] = $filter; }
$sql .= ' ORDER BY f.expiry_date ASC, sf.created_at DESC';
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$shares = $stmt->fetchAll();

pageHeader('Community Food');
?>
<div class="text-center mb-5"><span class="eyebrow text-success">Food that can still help someone</span><h1 class="fw-bold">Community Food</h1><p class="text-muted mx-auto" style="max-width:650px">People can list extra food here instead of letting it sit unused. If you see something useful, you can send a simple request.</p></div>
<form class="filter-box mb-4" method="GET"><div class="row g-2"><div class="col-md-10"><select class="form-select" name="category"><option value="">All categories</option><?php foreach (['Dairy','Fruits','Vegetables','Grains','Meat & Fish','Snacks','Beverages','Other'] as $cat): ?><option <?= $filter === $cat ? 'selected' : '' ?>><?= e($cat) ?></option><?php endforeach; ?></select></div><div class="col-md-2"><button class="btn btn-dark w-100">Filter</button></div></div></form>
<div class="row g-4">
<?php if (!$shares): ?><div class="col-12"><div class="empty-state card clean-card"><div>🤝</div><h4>No shared food is available right now</h4><p>Check again later or share something from your own inventory.</p></div></div><?php endif; ?>
<?php foreach ($shares as $share): $status = expiryStatus($share['expiry_date']); ?>
<div class="col-md-6 col-lg-4"><div class="share-card h-100"><div class="share-top"><span class="badge text-bg-success"><?= e($share['category']) ?></span><span class="badge text-bg-<?= e($status['class']) ?>"><?= e($status['label']) ?></span></div><h3 class="mt-3"><?= e($share['food_name']) ?></h3><p class="share-quantity"><?= e($share['quantity']) ?> <?= e($share['unit']) ?> available</p><p><?= e($share['description'] ?: 'No extra description was provided.') ?></p><hr><small class="text-muted">Shared by <?= e($share['owner_name']) ?> · Expires <?= e(date('d M Y', strtotime($share['expiry_date']))) ?></small><?php if ($share['pickup_note']): ?><p class="mt-2 mb-3"><strong>Pickup:</strong> <?= e($share['pickup_note']) ?></p><?php endif; ?>
<?php if (isset($_SESSION['user_id']) && (int)$share['user_id'] !== (int)$_SESSION['user_id']): ?><a href="request_food.php?id=<?= (int)$share['id'] ?>&token=<?= e(csrfToken()) ?>" class="btn btn-success w-100 mt-2" onclick="return confirm('Send a request for this food?')">Request Food</a><?php elseif (!isset($_SESSION['user_id'])): ?><a href="login.php" class="btn btn-outline-success w-100 mt-2">Login to Request</a><?php else: ?><span class="badge bg-light text-dark w-100 py-2">Your listing</span><?php endif; ?>
</div></div>
<?php endforeach; ?>
</div>
<?php pageFooter(); ?>
