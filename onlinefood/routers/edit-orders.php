<?php
include '../includes/connect.php';
require_admin();

$status = $_POST['status'] ?? '';
$id = (int)($_POST['id'] ?? 0);
if (in_array($status, ['Yet to be delivered', 'Delivered', 'Cancelled by Admin', 'Paused'], true)) {
	db("UPDATE orders SET status = ? WHERE id = ? AND NOT deleted", 'si', $status, $id);
}
go('../all-orders.php');
