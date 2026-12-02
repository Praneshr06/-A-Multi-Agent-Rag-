<?php
require_once("include/initialize.php");

header('Content-Type: application/json');

if (!isset($_SESSION['StudentID'])) {
	echo json_encode(array('success' => false, 'message' => 'Not logged in'));
	exit;
}

$callId = isset($_POST['call_id']) ? (int) $_POST['call_id'] : 0;

if ($callId <= 0) {
	echo json_encode(array('success' => false, 'message' => 'Invalid notification'));
	exit;
}

$ok = mark_notification_read((int) $_SESSION['StudentID'], $callId);
echo json_encode(array('success' => (bool) $ok));
