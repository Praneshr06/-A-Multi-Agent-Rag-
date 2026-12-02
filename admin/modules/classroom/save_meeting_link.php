<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$lessonId = (int) $_POST['lesson_id'];
	$meetingLink = trim($_POST['meeting_link']);
	$meetingTime = !empty($_POST['meeting_time']) ? $_POST['meeting_time'] : null;
	
	global $mydb;
	
	// Update the lesson with meeting link
	$sql = "UPDATE tbllesson SET MeetingLink = '" . $mydb->escape_value($meetingLink) . "'";
	
	if (!empty($meetingTime)) {
		$sql .= ", MeetingTime = '" . $mydb->escape_value($meetingTime) . "'";
	}
	
	$sql .= " WHERE LessonID = " . $lessonId;
	
	$mydb->setQuery($sql);
	$result = $mydb->executeQuery();
	
	if ($result) {
		message("Video call link saved successfully!", "success");
		redirect("lessons.php?id=" . $_GET['id']);
	} else {
		message("Error saving video call link.", "error");
		redirect("lessons.php?id=" . $_GET['id']);
	}
} else {
	message("Invalid request.", "error");
	redirect("lessons.php?id=" . $_GET['id']);
}
?>
