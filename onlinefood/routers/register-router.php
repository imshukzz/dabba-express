<?php
include '../includes/connect.php';
$name = clean($_POST['name'] ?? '');
$username = clean($_POST['username'] ?? '');
$password = (string)($_POST['password'] ?? '');
$phone = preg_replace('/\D/', '', $_POST['phone'] ?? '');

if ($name === '' || $username === '' || $password === '' || $phone === '' || username_taken($username)) {
	go('../register.php');
}

if (db("INSERT INTO users (name, username, password, contact) VALUES (?, ?, ?, ?)", 'ssss', $name, $username, password_hash($password, PASSWORD_DEFAULT), $phone)) {
	create_wallet($con->insert_id);
}
go('../login.php');
