<?php
require_once("../../../include/initialize.php");

$action = (isset($_GET['action']) && $_GET['action'] != '') ? $_GET['action'] : '';

switch ($action) {
	case 'add':
		doInsert();
		break;

	case 'edit':
		doEdit();
		break;

	case 'delete':
		doDelete();
		break;

	case 'toggle_permission':
		doTogglePermission();
		break;

	case 'grant_all_form':
		doGlobalPermission('form', 1);
		break;

	case 'revoke_all_form':
		doGlobalPermission('form', 0);
		break;

	case 'grant_all_sheet':
		doGlobalPermission('sheet', 1);
		break;

	case 'revoke_all_sheet':
		doGlobalPermission('sheet', 0);
		break;

	case 'bulk_permissions':
		doBulkPermissions();
		break;
}

function map_student_from_post($existing = null) {
	$student = new Student();
	$student->Fname = $_POST['FNAME'];
	$student->Lname = $_POST['LNAME'];
	$student->RegisterNo = $_POST['REGISTERNO'];
	$student->Department = $_POST['DEPARTMENT'];
	$student->YearLevel = $_POST['YEARLEVEL'];
	$student->Address = $_POST['ADDRESS'];
	$student->MobileNo = $_POST['PHONE'];
	$student->STUDUSERNAME = $_POST['USERNAME'];
	$student->CanCreateForm = isset($_POST['CanCreateForm']) ? 1 : 0;
	$student->CanCreateSheet = isset($_POST['CanCreateSheet']) ? 1 : 0;

	if (!empty($_POST['PASS'])) {
		$student->STUDPASS = $_POST['PASS'];
	} elseif ($existing) {
		$student->STUDPASS = $existing->STUDPASS;
	} else {
		$student->STUDPASS = $_POST['PASS'];
	}

	return $student;
}

function doInsert() {
	if (!isset($_POST['studsave'])) {
		redirect('index.php');
	}

	ensure_student_profile_columns();

	if (
		$_POST['FNAME'] === '' || $_POST['LNAME'] === '' || $_POST['REGISTERNO'] === '' ||
		$_POST['DEPARTMENT'] === '' || $_POST['YEARLEVEL'] === '' || $_POST['ADDRESS'] === '' ||
		$_POST['PHONE'] === '' || $_POST['USERNAME'] === '' || $_POST['PASS'] === ''
	) {
		message("All fields are required!", "error");
		redirect('index.php?view=add');
	}

	$student = map_student_from_post();
	$student->create();

	message("New student [" . $_POST['LNAME'] . "] created successfully!", "success");
	redirect("index.php");
}

function doEdit() {
	if (!isset($_POST['save'])) {
		redirect('index.php');
	}

	ensure_student_profile_columns();

	$studentId = isset($_POST['StudentID']) ? (int) $_POST['StudentID'] : 0;
	if ($studentId <= 0) {
		message("Invalid student.", "error");
		redirect('index.php');
	}

	$existing = (new Student())->single_students($studentId);
	if (!$existing) {
		message("Student not found.", "error");
		redirect('index.php');
	}

	$student = map_student_from_post($existing);
	$student->update($studentId);

	message("[" . $_POST['LNAME'] . "] has been updated!", "success");
	redirect("index.php?view=view&id=" . $studentId);
}

function doDelete() {
	if (!isset($_POST['selector']) || $_POST['selector'] === '') {
		message("Select the records first before you delete!", "error");
		redirect('index.php');
	}

	$ids = $_POST['selector'];
	$key = count($ids);

	for ($i = 0; $i < $key; $i++) {
		$student = new Student();
		$student->delete($ids[$i]);
	}

	message("Student record(s) deleted!", "info");
	redirect('index.php');
}

function doTogglePermission() {
	global $mydb;
	ensure_student_profile_columns();

	$studentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
	$type = isset($_GET['type']) ? $_GET['type'] : '';
	$returnView = isset($_GET['return']) ? $_GET['return'] : 'list';

	if ($studentId <= 0 || !in_array($type, array('form', 'sheet'))) {
		message("Invalid request.", "error");
		redirect('index.php');
	}

	$student = (new Student())->single_students($studentId);
	if (!$student) {
		message("Student not found.", "error");
		redirect('index.php');
	}

	$studentName = htmlspecialchars($student->Fname . ' ' . $student->Lname);

	if ($type === 'form') {
		$newVal = ((int)$student->CanCreateForm === 1) ? 0 : 1;
		$mydb->setQuery("UPDATE `tblstudent` SET `CanCreateForm` = {$newVal} WHERE `StudentID` = {$studentId}");
		$mydb->executeQuery();
		$statusText = $newVal ? "granted" : "revoked";
		message("Form creation permission {$statusText} for {$studentName}.", "success");
	} elseif ($type === 'sheet') {
		$newVal = ((int)$student->CanCreateSheet === 1) ? 0 : 1;
		$mydb->setQuery("UPDATE `tblstudent` SET `CanCreateSheet` = {$newVal} WHERE `StudentID` = {$studentId}");
		$mydb->executeQuery();
		$statusText = $newVal ? "granted" : "revoked";
		message("Sheet creation permission {$statusText} for {$studentName}.", "success");
	}

	if ($returnView === 'view') {
		redirect("index.php?view=view&id=" . $studentId);
	} elseif ($returnView === 'permissions') {
		redirect("index.php?view=permissions");
	} else {
		redirect("index.php");
	}
}

function doGlobalPermission($type, $value) {
	global $mydb;
	ensure_student_profile_columns();

	$col = ($type === 'sheet') ? 'CanCreateSheet' : 'CanCreateForm';
	$val = $value ? 1 : 0;
	$label = ($type === 'sheet') ? 'Sheet Creation' : 'Form Creation';
	$actionText = $value ? 'granted to ALL students' : 'revoked from ALL students';

	$mydb->setQuery("UPDATE `tblstudent` SET `{$col}` = {$val}");
	$mydb->executeQuery();

	message("{$label} permission successfully {$actionText}.", "success");
	redirect("index.php?view=permissions");
}

function doBulkPermissions() {
	global $mydb;
	ensure_student_profile_columns();

	if (!isset($_POST['selector']) || empty($_POST['selector'])) {
		message("Please select at least one student.", "error");
		redirect("index.php?view=permissions");
		return;
	}

	$bulkAction = isset($_POST['bulk_action']) ? $_POST['bulk_action'] : '';
	$ids = array_map('intval', $_POST['selector']);
	$idList = implode(',', $ids);

	if (empty($idList)) {
		message("Invalid selection.", "error");
		redirect("index.php?view=permissions");
		return;
	}

	switch ($bulkAction) {
		case 'grant_both':
			$mydb->setQuery("UPDATE `tblstudent` SET `CanCreateForm` = 1, `CanCreateSheet` = 1 WHERE `StudentID` IN ({$idList})");
			$mydb->executeQuery();
			message("Form and Sheet creation permissions granted to " . count($ids) . " student(s).", "success");
			break;

		case 'revoke_both':
			$mydb->setQuery("UPDATE `tblstudent` SET `CanCreateForm` = 0, `CanCreateSheet` = 0 WHERE `StudentID` IN ({$idList})");
			$mydb->executeQuery();
			message("Form and Sheet creation permissions revoked from " . count($ids) . " student(s).", "success");
			break;

		case 'grant_form':
			$mydb->setQuery("UPDATE `tblstudent` SET `CanCreateForm` = 1 WHERE `StudentID` IN ({$idList})");
			$mydb->executeQuery();
			message("Form creation permission granted to " . count($ids) . " student(s).", "success");
			break;

		case 'revoke_form':
			$mydb->setQuery("UPDATE `tblstudent` SET `CanCreateForm` = 0 WHERE `StudentID` IN ({$idList})");
			$mydb->executeQuery();
			message("Form creation permission revoked from " . count($ids) . " student(s).", "success");
			break;

		case 'grant_sheet':
			$mydb->setQuery("UPDATE `tblstudent` SET `CanCreateSheet` = 1 WHERE `StudentID` IN ({$idList})");
			$mydb->executeQuery();
			message("Sheet creation permission granted to " . count($ids) . " student(s).", "success");
			break;

		case 'revoke_sheet':
			$mydb->setQuery("UPDATE `tblstudent` SET `CanCreateSheet` = 0 WHERE `StudentID` IN ({$idList})");
			$mydb->executeQuery();
			message("Sheet creation permission revoked from " . count($ids) . " student(s).", "success");
			break;

		default:
			message("Please select an action to apply.", "error");
			break;
	}

	redirect("index.php?view=permissions");
}

?>
