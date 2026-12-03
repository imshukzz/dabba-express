<?php
include '../includes/connect.php';
require_customer();
include '../includes/wallet.php';

$id = (int)($_POST['id'] ?? 0);
$res = db("SELECT total, payment_type, status FROM orders WHERE id = ? AND customer_id = ? AND NOT deleted", 'ii', $id, $user_id);
$order = $res ? $res->fetch_assoc() : null;

if ($order && $order['status'] !== 'Delivered' && strpos($order['status'], 'Cancelled') !== 0) {
	$con->begin_transaction();
	db("UPDATE orders SET status = 'Cancelled by Customer', deleted = 1 WHERE id = ?", 'i', $id);
	if ($order['payment_type'] === 'Wallet') {
		db("UPDATE wallet_details SET balance = balance + ? WHERE wallet_id = ?", 'ii', (int)$order['total'], $wallet_id);
	}
	$con->commit();
}
go('../orders.php');
