<?php
include '../includes/connect.php';
require_admin();

$username = clean($_POST['username'] ?? '');
$password = (string)($_POST['password'] ?? '');
$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$contact = preg_replace('/\D/', '', $_POST['contact'] ?? '');
$address = clean($_POST['address'] ?? '');
$role = in_array($_POST['role'] ?? '', ['Administrator', 'Customer'], true) ? $_POST['role'] : 'Customer';
$verified = ($_POST['verified'] ?? 0) == 1 ? 1 : 0;
$deleted = ($_POST['deleted'] ?? 0) == 1 ? 1 : 0;

if ($username === '' || $password === '' || $name === '' || $contact === '' || username_taken($username)) {
	go('../users.php');
}

if (db("INSERT INTO users (username, password, name, email, contact, address, role, verified, deleted) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
	'sssssssii', $username, password_hash($password, PASSWORD_DEFAULT), $name, $email, $contact, $address, $role, $verified, $deleted)) {
	create_wallet($con->insert_id);
}
go('../users.php');
