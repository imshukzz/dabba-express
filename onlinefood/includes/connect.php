<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);

include __DIR__ . '/session.php';

if (file_exists(__DIR__ . '/config.php')) {
	require __DIR__ . '/config.php';
}
$servername  = getenv('DB_HOST') ?: ($DB_HOST ?? 'localhost');
$server_user = getenv('DB_USER') ?: ($DB_USER ?? 'root');
$server_pass = getenv('DB_PASS') ?: ($DB_PASS ?? '');
$dbname      = getenv('DB_NAME') ?: ($DB_NAME ?? 'food');
$dbport      = (int)(getenv('DB_PORT') ?: ($DB_PORT ?? 3306));

$name = $_SESSION['name'] ?? '';
$role = $_SESSION['role'] ?? '';

mysqli_report(MYSQLI_REPORT_OFF);
$con = new mysqli($servername, $server_user, $server_pass, $dbname, $dbport);
if ($con->connect_error) {
	http_response_code(500);
	exit('Database connection failed. Check includes/config.php.');
}
$con->set_charset('utf8mb4');

function db($sql, $types = '', ...$params) {
	global $con;
	$stmt = $con->prepare($sql);
	if (!$stmt) return false;
	if ($types !== '') $stmt->bind_param($types, ...$params);
	if (!$stmt->execute()) return false;
	$result = $stmt->get_result();
	return $result === false ? true : $result;
}

function clean($value) {
	return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

function is_admin() {
	return isset($_SESSION['admin_sid']) && $_SESSION['admin_sid'] === session_id();
}

function is_customer() {
	return isset($_SESSION['customer_sid']) && $_SESSION['customer_sid'] === session_id();
}

function go($location) {
	header('location: ' . $location);
	exit;
}

function require_admin() {
	if (!is_admin()) go('../login.php');
}

function require_customer() {
	if (!is_customer()) go('../login.php');
}

function password_matches($input, $stored) {
	if (password_get_info($stored)['algo']) {
		return password_verify($input, $stored);
	}
	return $stored !== '' && (hash_equals($stored, $input) || hash_equals($stored, htmlspecialchars($input)));
}

function username_taken($username, $except_id = 0) {
	$res = db("SELECT id FROM users WHERE username = ? AND id <> ?", 'si', $username, $except_id);
	return $res && $res->num_rows > 0;
}

function create_wallet($user_id) {
	if (db("INSERT INTO wallet (customer_id) VALUES (?)", 'i', $user_id)) {
		global $con;
		$wallet_id = $con->insert_id;
		$cc_number = (string)random_int(1, 9);
		for ($i = 0; $i < 15; $i++) $cc_number .= random_int(0, 9);
		$cvv_number = random_int(100, 999);
		db("INSERT INTO wallet_details (wallet_id, number, cvv) VALUES (?, ?, ?)", 'isi', $wallet_id, $cc_number, $cvv_number);
	}
}
