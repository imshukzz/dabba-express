<?php
include '../includes/connect.php';
require_customer();
$user_id = (int)$_SESSION['user_id'];

$name = clean($_POST['name'] ?? '');
$username = clean($_POST['username'] ?? '');
$password = (string)($_POST['password'] ?? '');
$phone = preg_replace('/\D/', '', $_POST['phone'] ?? '');
$email = clean($_POST['email'] ?? '');
$address = clean($_POST['address'] ?? '');

if ($name === '' || $username === '' || $phone === '' || username_taken($username, $user_id)) {
	go('../details.php');
}

if (db("UPDATE users SET name = ?, username = ?, contact = ?, email = ?, address = ? WHERE id = ?", 'sssssi', $name, $username, $phone, $email, $address, $user_id)) {
	$_SESSION['name'] = $name;
}
if ($password !== '') {
	db("UPDATE users SET password = ? WHERE id = ?", 'si', password_hash($password, PASSWORD_DEFAULT), $user_id);
}
go('../details.php');
