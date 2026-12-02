<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$classId = (int) $_POST['class_id'];
	$title = trim($_POST['title']);
	$meetingLink = trim($_POST['meeting_link']);
	$meetingTime = !empty($_POST['meeting_time']) ? $_POST['meeting_time'] : null;
	
	if (empty($title)) {
		$title = 'Live Subject Class';
	}
	
	global $mydb;
	ensure_calls_table();
	
	$userId = (int) $_SESSION['USERID'];
	$link = $mydb->escape_value($meetingLink);
	$titleEsc = $mydb->escape_value($title);
	
	if (!empty($meetingTime)) {
		$timeEsc = $mydb->escape_value($meetingTime);
		$sql = "INSERT INTO calls (user_id, student_id, description, title, class_id, scheduled_at, meeting_type) 
				VALUES ('{$userId}', NULL, '{$link}', '{$titleEsc}', '{$classId}', '{$timeEsc}', 'scheduled')";
	} else {
		$sql = "INSERT INTO calls (user_id, student_id, description, title, class_id, meeting_type) 
				VALUES ('{$userId}', NULL, '{$link}', '{$titleEsc}', '{$classId}', 'instant')";
	}
	
	$mydb->setQuery($sql);
	$result = $mydb->executeQuery();
	
	if ($result) {
		message("Classroom call created successfully!", "success");
		redirect("lessons.php?id=" . $classId);
	} else {
		message("Error creating classroom call.", "error");
		redirect("lessons.php?id=" . $classId);
	}
} else {
	message("Invalid request.", "error");
	redirect("route.php");
}
?>
