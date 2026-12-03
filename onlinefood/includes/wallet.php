<?php
$user_id = (int)($_SESSION['user_id'] ?? 0);
$wallet_id = 0;
$balance = 0;
$res = db("SELECT id FROM wallet WHERE customer_id = ?", 'i', $user_id);
if ($res && $row1 = $res->fetch_assoc()) {
	$wallet_id = (int)$row1['id'];
	$res = db("SELECT balance FROM wallet_details WHERE wallet_id = ?", 'i', $wallet_id);
	if ($res && $row1 = $res->fetch_assoc()) {
		$balance = $row1['balance'];
	}
}
