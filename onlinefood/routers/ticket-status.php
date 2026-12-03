<?php
include '../includes/connect.php';
if (!is_admin() && !is_customer()) go('../login.php');

$user_id = (int)$_SESSION['user_id'];
$status = $_POST['status'] ?? '';
$ticket_id = (int)($_POST['ticket_id'] ?? 0);

if (in_array($status, ['Open', 'Closed'], true)) {
	if (is_admin()) {
		db("UPDATE tickets SET status = ? WHERE id = ?", 'si', $status, $ticket_id);
	} else {
		db("UPDATE tickets SET status = ? WHERE id = ? AND poster_id = ?", 'sii', $status, $ticket_id, $user_id);
	}
}
go('../view-ticket.php?id=' . $ticket_id);
