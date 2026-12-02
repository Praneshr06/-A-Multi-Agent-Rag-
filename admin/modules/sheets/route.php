<?php
require_once("../../../include/initialize.php");
if (!isset($_SESSION['USERID'])) {
	redirect(web_root . "admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$view = (isset($_GET['view']) && $_GET['view'] != '') ? $_GET['view'] : '';

switch ($view) {
	case 'marks':
		$title = 'Student Marks';
		$content = 'student_marks.php';
		break;

	case 'attendance':
		$title = 'Attendance';
		$content = 'attendance.php';
		break;

	case 'internal':
		$title = 'Internal Marks';
		$content = 'internal_marks.php';
		break;

	case 'analytics':
		$title = 'Performance Analytics';
		$content = 'analytics.php';
		break;

	case 'add_mark':
		$title = 'Add Mark';
		$content = 'add_mark.php';
		break;

	case 'custom_sheets':
		$title = 'Custom Data Sheets';
		$content = 'custom_sheets.php';
		break;

	case 'add_sheet':
		$title = 'Create New Sheet';
		$content = 'add_sheet.php';
		break;

	case 'edit_sheet':
		$title = 'Edit Sheet';
		$content = 'edit_sheet.php';
		break;

	case 'view_sheet':
		$title = 'View Sheet Data';
		$content = 'view_sheet.php';
		break;

	default:
		$title = 'Sheets';
		$content = 'index.php';
		break;
}

require_once("../../navigation/navigations.php");
