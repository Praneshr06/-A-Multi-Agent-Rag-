<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

$callId = isset($_GET['call_id']) ? (int) $_GET['call_id'] : 0;
$classId = isset($_GET['class_id']) ? (int) $_GET['class_id'] : 0;

if ($callId > 0 && $classId > 0) {
	global $mydb;
	$mydb->setQuery("DELETE FROM calls WHERE id = '{$callId}' AND class_id = '{$classId}' LIMIT 1");
	if ($mydb->executeQuery()) {
		message("Meeting call has been removed!", "success");
	} else {
		message("Error removing meeting call.", "error");
	}
	redirect("lessons.php?id=" . $classId);
} else {
	redirect("route.php");
}
?>
