<?php
include '../includes/connect.php';
require_admin();

foreach ($_POST as $key => $value) {
	if (!preg_match('/^([0-9]+)_(name|price|hide)$/', (string)$key, $m)) continue;
	$id = (int)$m[1];
	if ($m[2] === 'name' && trim((string)$value) !== '') {
		db("UPDATE items SET name = ? WHERE id = ?", 'si', clean($value), $id);
	}
	if ($m[2] === 'price' && ctype_digit((string)$value)) {
		db("UPDATE items SET price = ? WHERE id = ?", 'ii', (int)$value, $id);
	}
	if ($m[2] === 'hide') {
		db("UPDATE items SET deleted = ? WHERE id = ?", 'ii', $value == 1 ? 0 : 1, $id);
	}
}
go('../admin-page.php');
