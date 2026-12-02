<?php
require_once("include/initialize.php");
if (!isset($_SESSION['StudentID'])) {
    redirect("index.php");
}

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
    case 'export_sheet':
        doExportSheet();
        break;
}

function doExportSheet() {
    $studentId = (int)$_SESSION['StudentID'];
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        redirect("index.php?q=studentforms");
    }

    $formObj = new Form();
    $existing = $formObj->single_form($id);

    if (!$existing || (int)$existing->CreatedBy !== -$studentId) {
        message("Permission denied or form not found.", "error");
        redirect("index.php?q=studentforms");
    }

    Form::export_submissions_csv($id);
    exit;
}

function doInsert() {
    global $mydb;
    if (!isset($_POST['save'])) {
        redirect("index.php?q=studentforms");
    }

    $studentId = (int)$_SESSION['StudentID'];

    if (!can_student_create_form($studentId)) {
        message("Access Denied: You do not have permission from the Administrator to create forms.", "error");
        redirect("index.php?q=studentforms");
        return;
    }

    $form = new Form();
    $form->FormTitle = $_POST['FormTitle'];
    $form->FormDescription = $_POST['FormDescription'];
    $form->FormCategory = isset($_POST['FormCategory']) ? $_POST['FormCategory'] : 'feedback';
    $form->Status = $_POST['Status'];
    $form->CreatedBy = -$studentId; // negative represents student created form

    if (!$form->create()) {
        message("Unable to create form.", "error");
        redirect("index.php?q=studentform-add");
    }

    $required = isset($_POST['FieldRequired']) ? $_POST['FieldRequired'] : array();
    $labels = isset($_POST['FieldLabel']) ? $_POST['FieldLabel'] : array();
    $types = isset($_POST['FieldType']) ? $_POST['FieldType'] : array();
    $options = isset($_POST['FieldOptions']) ? $_POST['FieldOptions'] : array();
    $requiredFlags = array();

    foreach ($labels as $index => $label) {
        $requiredFlags[$index] = isset($required[$index]) ? 1 : 0;
    }

    Form::save_fields($form->FormID, $labels, $types, $requiredFlags, $options);

    message("Your form has been created successfully! Peers can now fill it.", "success");
    redirect("index.php?q=studentforms");
}

function doEdit() {
    global $mydb;
    if (!isset($_POST['save'])) {
        redirect("index.php?q=studentforms");
    }

    $studentId = (int)$_SESSION['StudentID'];
    $id = (int) $_POST['FormID'];

    $formObj = new Form();
    $existing = $formObj->single_form($id);

    if (!$existing || (int)$existing->CreatedBy !== -$studentId) {
        message("Permission denied or form not found.", "error");
        redirect("index.php?q=studentforms");
    }

    $formObj->FormTitle = $_POST['FormTitle'];
    $formObj->FormDescription = $_POST['FormDescription'];
    $formObj->FormCategory = isset($_POST['FormCategory']) ? $_POST['FormCategory'] : 'feedback';
    $formObj->Status = $_POST['Status'];
    $formObj->update($id);

    $required = isset($_POST['FieldRequired']) ? $_POST['FieldRequired'] : array();
    $labels = isset($_POST['FieldLabel']) ? $_POST['FieldLabel'] : array();
    $types = isset($_POST['FieldType']) ? $_POST['FieldType'] : array();
    $options = isset($_POST['FieldOptions']) ? $_POST['FieldOptions'] : array();
    $requiredFlags = array();

    foreach ($labels as $index => $label) {
        $requiredFlags[$index] = isset($required[$index]) ? 1 : 0;
    }

    Form::save_fields($id, $labels, $types, $requiredFlags, $options);

    message("Form updated successfully!", "success");
    redirect("index.php?q=studentforms");
}

function doDelete() {
    $studentId = (int)$_SESSION['StudentID'];
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    $formObj = new Form();
    $existing = $formObj->single_form($id);

    if (!$existing || (int)$existing->CreatedBy !== -$studentId) {
        message("Permission denied or form not found.", "error");
        redirect("index.php?q=studentforms");
    }

    $formObj->delete($id);
    message("Form deleted successfully.", "info");
    redirect("index.php?q=studentforms");
}
