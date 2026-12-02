<?php
require_once("include/initialize.php");

if (!isset($_SESSION['StudentID'])) {
	redirect('login.php');
}

$action = isset($_GET['action']) ? $_GET['action'] : '';
$studentId = (int) $_SESSION['StudentID'];

switch ($action) {
	case 'join_code':
		if (!isset($_POST['class_code'])) {
			message("Please enter a classroom code.", "error");
			redirect("index.php?q=hub-classroom");
		}
		$class = Classroom::by_code($_POST['class_code']);
		if (!$class) {
			message("Invalid classroom code. Please check and try again.", "error");
			redirect("index.php?q=hub-classroom");
		}
		Classroom::join($class->ClassID, $studentId);
		message("You joined " . $class->ClassName . " successfully!", "success");
		redirect("index.php?q=classroom&id=" . (int) $class->ClassID);
		break;

	case 'join_code_direct':
		$code = isset($_GET['code']) ? trim($_GET['code']) : '';
		$notifId = isset($_GET['notif_id']) ? (int)$_GET['notif_id'] : 0;
		if ($code === '') {
			message("Invalid join code.", "error");
			redirect("index.php?q=hub-classroom");
		}
		$class = Classroom::by_code($code);
		if (!$class) {
			message("Classroom not found.", "error");
			redirect("index.php?q=hub-classroom");
		}
		// Join classroom
		Classroom::join($class->ClassID, $studentId);
		// Mark invitation notification as read
		if ($notifId > 0) {
			mark_notification_read($studentId, $notifId);
		}
		message("You joined " . $class->ClassName . " successfully!", "success");
		redirect("index.php?q=classroom&id=" . (int) $class->ClassID);
		break;

	case 'submit':
		$workId = isset($_POST['work_id']) ? (int) $_POST['work_id'] : 0;
		$classId = isset($_POST['class_id']) ? (int) $_POST['class_id'] : 0;
		$content = isset($_POST['content']) ? $_POST['content'] : '';

		if ($workId <= 0 || $classId <= 0) {
			message("Invalid submission request.", "error");
			redirect("index.php?q=hub-classroom");
		}

		if (!Classroom::is_member($classId, $studentId)) {
			message("You are not a member of this classroom.", "error");
			redirect("index.php?q=hub-classroom");
		}

		$work = Classroom::single_classwork($workId);
		if (!$work || (int) $work->ClassID !== $classId) {
			message("Classwork not found.", "error");
			redirect("index.php?q=classroom&id=" . $classId . "&tab=classwork");
		}

		if ($work->WorkType === 'material') {
			message("Study materials cannot be submitted.", "error");
			redirect("index.php?q=classroom&id=" . $classId . "&tab=classwork");
		}

		if (Classroom::student_submission($workId, $studentId)) {
			message("You have already submitted this work.", "info");
			redirect("index.php?q=classroom&id=" . $classId . "&tab=classwork");
		}

		$filePath = upload_platform_file('submission_file', 'classroom');
		if (!$content && !$filePath) {
			message("Please provide a written response or upload a file.", "error");
			redirect("index.php?q=classroom&id=" . $classId . "&tab=classwork");
		}

		if (Classroom::submit_classwork($workId, $studentId, $content, $filePath)) {
			message("Your work was submitted successfully!", "success");
		} else {
			message("Could not submit your work. Please try again.", "error");
		}
		redirect("index.php?q=classroom&id=" . $classId . "&tab=classwork");
		break;

	case 'ai_tutor':
		header('Content-Type: application/json');
		$message = isset($_POST['message']) ? trim($_POST['message']) : '';
		$classId = isset($_POST['class_id']) ? (int) $_POST['class_id'] : 0;
		
		if (empty($message)) {
			echo json_encode(['success' => false, 'message' => 'Message required']);
			exit;
		}
		
		// Run through Educational RAG Pipeline
		$result = RagTutorEngine::process_query($studentId, $message, $classId);
		echo json_encode($result);
		exit;

	case 'mark_recommendation':
		header('Content-Type: application/json');
		$recId = isset($_POST['recommendation_id']) ? (int) $_POST['recommendation_id'] : 0;
		
		if ($recId <= 0) {
			echo json_encode(['success' => false, 'message' => 'Invalid recommendation ID']);
			exit;
		}
		
		global $mydb;
		$mydb->setQuery("UPDATE tblrecommendation SET IsCompleted = 1 WHERE RecommendationID = '{$recId}'");
		if ($mydb->executeQuery()) {
			echo json_encode(['success' => true]);
		} else {
			echo json_encode(['success' => false]);
		}
		exit;

	default:
		redirect("index.php?q=hub-classroom");
}

?>
