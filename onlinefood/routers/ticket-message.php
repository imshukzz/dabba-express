<?php
include '../includes/connect.php';
if (!is_admin() && !is_customer()) go('../login.php');

$user_id = (int)$_SESSION['user_id'];
$message = clean($_POST['message'] ?? '');
$ticket_id = (int)($_POST['ticket_id'] ?? 0);

if (is_admin()) {
	$res = db("SELECT id FROM tickets WHERE id = ?", 'i', $ticket_id);
} else {
	$res = db("SELECT id FROM tickets WHERE id = ? AND poster_id = ? AND NOT deleted", 'ii', $ticket_id, $user_id);
}
if (!$res || $res->num_rows === 0) go('../index.php');

db("UPDATE tickets SET status = ? WHERE id = ?", 'si', is_admin() ? 'Answered' : 'Open', $ticket_id);
if ($message !== '') {
	db("INSERT INTO ticket_details (ticket_id, user_id, description) VALUES (?, ?, ?)", 'iis', $ticket_id, $user_id, $message);
}
go('../view-ticket.php?id=' . $ticket_id);
