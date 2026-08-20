<?php
require 'functions.php';
requireLogin();
require 'db.php';

$id = (int)($_GET['id'] ?? 0);
$token = $_GET['token'] ?? '';
if (!$id || !verifyCsrf($token)) { flash('danger', 'Invalid request.'); redirect('community.php'); }

$stmt = $conn->prepare("SELECT sf.*, f.food_name FROM shared_food sf JOIN food_items f ON sf.food_id=f.id WHERE sf.id=? AND sf.status='available'");
$stmt->execute([$id]);
$share = $stmt->fetch();
if (!$share) { flash('danger', 'This shared food is no longer available.'); redirect('community.php'); }
if ((int)$share['user_id'] === (int)$_SESSION['user_id']) { flash('warning', 'You cannot request your own listing.'); redirect('community.php'); }

$stmt = $conn->prepare('SELECT id FROM food_requests WHERE share_id=? AND requester_id=? AND status="pending"');
$stmt->execute([$id, $_SESSION['user_id']]);
if ($stmt->fetch()) { flash('warning', 'You already requested this food.'); redirect('community.php'); }

$stmt = $conn->prepare('INSERT INTO food_requests (share_id, requester_id) VALUES (?, ?)');
$stmt->execute([$id, $_SESSION['user_id']]);
flash('success', 'Request sent for ' . $share['food_name'] . '.');
redirect('my_requests.php');
?>
