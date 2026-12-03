<?php
include '../includes/connect.php';
require_customer();

$subject = clean($_POST['subject'] ?? '');
$description = clean($_POST['description'] ?? '');
$type = $_POST['type'] ?? '';
$user_id = (int)$_SESSION['user_id'];

if (in_array($type, ['Support', 'Payment', 'Complaint', 'Others'], true) && $subject !== '') {
	if (db("INSERT INTO tickets (poster_id, subject, description, type) VALUES (?, ?, ?, ?)", 'isss', $user_id, $subject, $description, $type)) {
		$ticket_id = $con->insert_id;
		db("INSERT INTO ticket_details (ticket_id, user_id, description) VALUES (?, ?, ?)", 'iis', $ticket_id, $user_id, $description);
	}
}
go('../tickets.php');
