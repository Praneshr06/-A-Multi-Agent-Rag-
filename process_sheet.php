<?php
require_once("include/initialize.php");

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['StudentID'])) {
    echo json_encode(array('status' => 'error', 'message' => 'User not authenticated'));
    exit;
}

$studentId = (int)$_SESSION['StudentID'];
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'save_row';

if ($action === 'save_row') {
    $sheetId = isset($_POST['sheet_id']) ? (int)$_POST['sheet_id'] : 0;
    $rowData = isset($_POST['row_data']) ? $_POST['row_data'] : array();

    if ($sheetId <= 0) {
        echo json_encode(array('status' => 'error', 'message' => 'Invalid sheet ID'));
        exit;
    }

    $sheet = CustomSheet::find($sheetId);
    if (!$sheet || $sheet->Status !== 'Active') {
        echo json_encode(array('status' => 'error', 'message' => 'Sheet is not active or not found'));
        exit;
    }

    // Check classroom membership if targeted
    if ($sheet->ClassID > 0) {
        global $mydb;
        $mydb->setQuery("SELECT MemberID FROM tblclassroommember WHERE ClassID = '{$sheet->ClassID}' AND StudentID = '{$studentId}' LIMIT 1");
        if (!$mydb->loadSingleResult()) {
            echo json_encode(array('status' => 'error', 'message' => 'You do not have access to this classroom sheet'));
            exit;
        }
    }

    // Check edit permission
    $existing = CustomSheet::get_student_row($sheetId, $studentId);
    if ($existing && !$sheet->AllowEdit) {
        echo json_encode(array('status' => 'error', 'message' => 'Edits are locked for this sheet'));
        exit;
    }

    // Clean data keys and validate
    $cleanData = array();
    if (is_array($rowData)) {
        foreach ($rowData as $k => $v) {
            $colId = (int)str_replace('col_', '', $k);
            if ($colId > 0) {
                $cleanData[$colId] = is_string($v) ? trim($v) : $v;
            }
        }
    }

    $res = CustomSheet::save_row($sheetId, $studentId, $cleanData);
    if ($res) {
        echo json_encode(array(
            'status' => 'success',
            'message' => 'All changes saved successfully',
            'saved_at' => date('Y-m-d H:i:s')
        ));
    } else {
        echo json_encode(array('status' => 'error', 'message' => 'Failed to save sheet entry'));
    }
    exit;
}

echo json_encode(array('status' => 'error', 'message' => 'Invalid action'));
exit;
