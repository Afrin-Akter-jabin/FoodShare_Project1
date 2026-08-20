<?php
require 'functions.php';
requireLogin();
require 'db.php';

$stmt = $conn->prepare("SELECT fr.*, f.food_name, sf.quantity, sf.unit, sf.pickup_note, u.name AS owner_name
    FROM food_requests fr
    JOIN shared_food sf ON fr.share_id = sf.id
    JOIN food_items f ON sf.food_id = f.id
    JOIN users u ON sf.user_id = u.id
    WHERE fr.requester_id = ? ORDER BY fr.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$requests = $stmt->fetchAll();

pageHeader('My Requests');
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><span class="eyebrow text-success">Community</span><h1 class="fw-bold">My Requests</h1></div><a href="community.php" class="btn btn-outline-success">Find More Food</a></div>
<div class="card clean-card"><div class="card-body p-0"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th class="ps-4">Food</th><th>From</th><th>Quantity</th><th>Pickup</th><th>Status</th><th>Date</th></tr></thead><tbody>
<?php if (!$requests): ?><tr><td colspan="6" class="text-center py-5">You have not requested any shared food yet.</td></tr><?php endif; ?>
<?php foreach ($requests as $request): ?><tr><td class="ps-4"><strong><?= e($request['food_name']) ?></strong></td><td><?= e($request['owner_name']) ?></td><td><?= e($request['quantity']) ?> <?= e($request['unit']) ?></td><td><?= e($request['pickup_note'] ?: 'Not specified') ?></td><td><span class="badge text-bg-secondary"><?= e(ucfirst($request['status'])) ?></span></td><td><?= e(date('d M Y', strtotime($request['created_at']))) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
<?php pageFooter(); ?>
