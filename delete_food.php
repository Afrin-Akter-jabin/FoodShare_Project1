<?php
require 'functions.php';
requireLogin();
require 'db.php';

$id = (int)($_GET['id'] ?? 0);
$token = $_GET['token'] ?? '';
if (!$id || !verifyCsrf($token)) {
    flash('danger', 'Invalid delete request.');
    redirect('inventory.php');
}
$stmt = $conn->prepare('DELETE FROM food_items WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
flash('success', 'Food item deleted.');
redirect('inventory.php');
?>
