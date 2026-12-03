<?php
include '../includes/connect.php';

$username = clean($_POST['username'] ?? '');
$password = (string)($_POST['password'] ?? '');

$user = null;
$res = db("SELECT id, name, role, password FROM users WHERE username = ? AND role IN ('Administrator', 'Customer') AND NOT deleted ORDER BY role = 'Administrator' DESC", 's', $username);
while ($res && $row = $res->fetch_assoc()) {
	if (password_matches($password, $row['password'])) {
		$user = $row;
		break;
	}
}

if (!$user) go('../login.php');

if (!password_get_info($user['password'])['algo'] || password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
	db("UPDATE users SET password = ? WHERE id = ?", 'si', password_hash($password, PASSWORD_DEFAULT), $user['id']);
}

session_regenerate_id(true);
$_SESSION = [];
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['name'] = $user['name'];

if ($user['role'] === 'Administrator') {
	$_SESSION['admin_sid'] = session_id();
	go('../admin-page.php');
}
$_SESSION['customer_sid'] = session_id();
go('../index.php');
