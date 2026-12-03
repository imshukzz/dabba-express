<?php
include '../includes/connect.php';
require_admin();

foreach ($_POST as $key => $value) {
	if (!preg_match('/^([0-9]+)_(role|verified|deleted|balance)$/', (string)$key, $m)) continue;
	$id = (int)$m[1];
	switch ($m[2]) {
		case 'role':
			if (in_array($value, ['Administrator', 'Customer'], true)) {
				db("UPDATE users SET role = ? WHERE id = ?", 'si', $value, $id);
			}
			break;
		case 'verified':
			db("UPDATE users SET verified = ? WHERE id = ?", 'ii', $value == 1 ? 1 : 0, $id);
			break;
		case 'deleted':
			db("UPDATE users SET deleted = ? WHERE id = ?", 'ii', $value == 1 ? 1 : 0, $id);
			break;
		case 'balance':
			if (is_numeric($value) && $value >= 0) {
				db("UPDATE wallet_details wd JOIN wallet w ON w.id = wd.wallet_id SET wd.balance = ? WHERE w.customer_id = ?", 'ii', (int)$value, $id);
			}
			break;
	}
}
go('../users.php');
