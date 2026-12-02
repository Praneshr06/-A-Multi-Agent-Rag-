<?php
require_once("../../../include/initialize.php");
if (!isset($_SESSION['USERID'])) {
	redirect(web_root . "admin/index.php");
}

$view = (isset($_GET['view']) && $_GET['view'] != '') ? $_GET['view'] : '';

switch ($view) {
	case 'list':
		$title = 'Lessons';
		$content = 'list.php';
		break;

	case 'add':
		$title = 'Add Lesson';
		$content = 'add.php';
		break;

	case 'edit':
		$title = 'Edit Lesson';
		$content = 'edit.php';
		break;

	case 'playvideo':
		$title = 'Play Video';
		$content = 'playvideo.php';
		break;

	case 'viewpdf':
		$title = 'View File';
		$content = 'viewpdf.php';
		break;

	case 'uploadfile':
		$title = 'Upload File';
		$content = 'uploadfiles.php';
		break;

	case 'createcall':
		$title = 'Create Live Call';
		$content = 'createcall.php';
		break;

	default:
		$title = 'Lessons';
		$content = 'list.php';
		break;
}

require_once("../../navigation/navigations.php");
?>
