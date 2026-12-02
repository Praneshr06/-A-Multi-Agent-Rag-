<?php
require_once("../../../include/initialize.php");
if (!isset($_SESSION['USERID'])) {
    redirect(web_root . "admin/index.php");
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
    case 'convert_to_sheet':
        doConvertToSheet();
        break;
}

function doExportSheet() {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        redirect("index.php");
    }
    Form::export_submissions_csv($id);
    exit;
}

function doConvertToSheet() {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        redirect("index.php");
    }
    $newSheetId = Form::convert_to_custom_sheet($id);
    if ($newSheetId > 0) {
        message("Form successfully converted to interactive Custom Sheet!", "success");
        redirect(web_root . "admin/modules/sheets/route.php?view=view_sheet&id=" . $newSheetId);
    } else {
        message("Unable to convert form to sheet.", "error");
        redirect("index.php?view=submissions&id=" . $id);
    }
}

function doInsert() {
    if (!isset($_POST['save'])) {
        redirect("index.php");
    }

    $form = new Form();
    $form->FormTitle = $_POST['FormTitle'];
    $form->FormDescription = $_POST['FormDescription'];
    $form->FormCategory = isset($_POST['FormCategory']) ? $_POST['FormCategory'] : 'assignment';
    $form->Status = $_POST['Status'];
    $form->CreatedBy = isset($_SESSION['USERID']) ? $_SESSION['USERID'] : 0;

    if (!$form->create()) {
        message("Unable to create form.", "error");
        redirect("index.php?view=add");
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

    message("Form created successfully! Students can now fill it.", "success");
    redirect("index.php");
}

function doEdit() {
    if (!isset($_POST['save'])) {
        redirect("index.php");
    }

    $id = (int) $_POST['FormID'];
    $form = new Form();
    $form->FormTitle = $_POST['FormTitle'];
    $form->FormDescription = $_POST['FormDescription'];
    $form->FormCategory = isset($_POST['FormCategory']) ? $_POST['FormCategory'] : 'assignment';
    $form->Status = $_POST['Status'];
    $form->update($id);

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
    redirect("index.php");
}

function doDelete() {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $form = new Form();
    $form->delete($id);
    message("Form deleted successfully.", "info");
    redirect("index.php");
}
