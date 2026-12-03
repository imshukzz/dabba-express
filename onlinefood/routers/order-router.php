<?php
include '../includes/connect.php';
require_customer();
include '../includes/wallet.php';

$address = clean($_POST['address'] ?? '');
$description = clean($_POST['description'] ?? '');
$payment_type = $_POST['payment_type'] ?? '';

if (!in_array($payment_type, ['Wallet', 'Cash On Delivery'], true)) go('../index.php');
if ($payment_type === 'Wallet' && empty($_SESSION['wallet_verified'])) go('../index.php');

$lines = [];
$total = 0;
foreach ($_POST as $key => $value) {
	if (!ctype_digit((string)$key) || !ctype_digit((string)$value) || (int)$value < 1 || (int)$value > 100) continue;
	$res = db("SELECT price FROM items WHERE id = ? AND NOT deleted", 'i', (int)$key);
	if ($res && $row = $res->fetch_assoc()) {
		$price = (int)$value * (int)$row['price'];
		$lines[] = [(int)$key, (int)$value, $price];
		$total += $price;
	}
}
if (!$lines) go('../index.php');

$con->begin_transaction();
if ($payment_type === 'Wallet') {
	db("UPDATE wallet_details SET balance = balance - ? WHERE wallet_id = ? AND balance >= ?", 'iii', $total, $wallet_id, $total);
	if ($con->affected_rows !== 1) {
		$con->rollback();
		go('../index.php');
	}
}
if (db("INSERT INTO orders (customer_id, payment_type, address, total, description) VALUES (?, ?, ?, ?, ?)", 'issis', $user_id, $payment_type, $address, $total, $description)) {
	$order_id = $con->insert_id;
	foreach ($lines as [$item_id, $quantity, $price]) {
		db("INSERT INTO order_details (order_id, item_id, quantity, price) VALUES (?, ?, ?, ?)", 'iiii', $order_id, $item_id, $quantity, $price);
	}
	$con->commit();
} else {
	$con->rollback();
}
unset($_SESSION['wallet_verified']);
go('../orders.php');
