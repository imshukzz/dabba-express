<?php
include '../includes/connect.php';
require_admin();

$name = clean($_POST['name'] ?? '');
$price = $_POST['price'] ?? '';
if ($name !== '' && ctype_digit((string)$price)) {
	db("INSERT INTO items (name, price) VALUES (?, ?)", 'si', $name, (int)$price);
}
go('../admin-page.php');
