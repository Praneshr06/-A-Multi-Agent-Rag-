<?php
require_once("../../../include/initialize.php");
if (!isset($_SESSION['USERID'])) {
	redirect(web_root . "admin/index.php");
}

$view = (isset($_GET['view']) && $_GET['view'] != '') ? $_GET['view'] : '';

switch ($view) {
	case 'add':
		$title = 'Add Classroom';
		$content = 'add.php';
		break;

	case 'edit':
		$title = 'Edit Classroom';
		$content = 'edit.php';
		break;

	case 'lessons':
		$title = 'Manage Lessons';
		$content = 'lessons.php';
		break;

	case 'materials':
		$title = 'Manage Materials';
		$content = 'materials.php';
		break;

	case 'attendance':
		$title = 'Track Attendance';
		$content = 'attendance.php';
		break;

	case 'ai_planner':
		$title = 'AI Lesson Planner';
		$content = 'ai_lesson_planner.php';
		break;

	case 'exercises':
		$title = 'Classroom Exercises';
		$content = 'exercises.php';
		break;

	case 'add_exercise':
		$title = 'Add Classroom Question';
		$content = 'add_exercise.php';
		break;

	case 'edit_exercise':
		$title = 'Edit Classroom Question';
		$content = 'edit_exercise.php';
		break;

	case 'add_lesson':
		$title = 'Add Lesson';
		$content = 'add_lesson.php';
		break;

	default:
		$title = 'Classrooms';
		$content = 'index.php';
		break;
}

require_once("../../navigation/navigations.php");
?>
