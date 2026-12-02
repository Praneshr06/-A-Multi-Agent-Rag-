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

    case 'save_row':
        doSaveRow();
        break;

    case 'ajax_save_row':
        doAjaxSaveRow();
        break;

    case 'delete_row':
        doDeleteRow();
        break;

    case 'export_csv':
        doExportCSV();
        break;

    default:
        redirect("route.php?view=custom_sheets");
        break;
}

function doAjaxSaveRow() {
    header('Content-Type: application/json; charset=utf-8');
    $sheetId = isset($_POST['sheet_id']) ? (int)$_POST['sheet_id'] : 0;
    $studentId = isset($_POST['student_id']) ? (int)$_POST['student_id'] : 0;
    $rowData = isset($_POST['row_data']) ? $_POST['row_data'] : array();

    if ($sheetId <= 0 || $studentId <= 0) {
        echo json_encode(array('status' => 'error', 'message' => 'Invalid sheet or student ID'));
        exit;
    }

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
        echo json_encode(array('status' => 'success', 'message' => 'Row saved successfully', 'saved_at' => date('Y-m-d H:i:s')));
    } else {
        echo json_encode(array('status' => 'error', 'message' => 'Failed to save row'));
    }
    exit;
}

function doInsert() {
    global $mydb;

    if (isset($_POST['save_sheet'])) {
        $title = trim($_POST['SheetTitle']);
        $description = trim($_POST['SheetDescription']);
        $classId = (int)$_POST['ClassID'];
        $academicYear = trim($_POST['AcademicYear']);
        $term = trim($_POST['Term']);
        $allowEdit = isset($_POST['AllowEdit']) ? 1 : 0;
        $status = trim($_POST['Status']);
        $createdBy = (int)$_SESSION['USERID'];

        if (empty($title)) {
            message("Sheet Title is required!", "error");
            redirect("route.php?view=add_sheet");
            return;
        }

        $titleEsc = $mydb->escape_value($title);
        $descEsc = $mydb->escape_value($description);
        $yearEsc = $mydb->escape_value($academicYear);
        $termEsc = $mydb->escape_value($term);
        $statusEsc = $mydb->escape_value($status);

        $sql = "INSERT INTO tbl_custom_sheets (SheetTitle, SheetDescription, ClassID, AcademicYear, Term, AllowEdit, Status, CreatedBy, CreatedAt)
                VALUES ('{$titleEsc}', '{$descEsc}', '{$classId}', '{$yearEsc}', '{$termEsc}', '{$allowEdit}', '{$statusEsc}', '{$createdBy}', NOW())";
        $mydb->setQuery($sql);
        $mydb->executeQuery();
        $sheetId = $mydb->insert_id();

        // Insert Columns
        if (isset($_POST['column_name']) && is_array($_POST['column_name'])) {
            $colNames = $_POST['column_name'];
            $colTypes = isset($_POST['column_type']) ? $_POST['column_type'] : array();
            $colOpts = isset($_POST['column_options']) ? $_POST['column_options'] : array();
            $colReqs = isset($_POST['column_required']) ? $_POST['column_required'] : array();

            for ($i = 0; $i < count($colNames); $i++) {
                $cName = trim($colNames[$i]);
                if (empty($cName)) continue;

                $cType = isset($colTypes[$i]) ? trim($colTypes[$i]) : 'text';
                $cOpt = isset($colOpts[$i]) ? trim($colOpts[$i]) : '';
                $cReq = (isset($colReqs[$i]) && $colReqs[$i] == '1') ? 1 : 0;

                $cNameEsc = $mydb->escape_value($cName);
                $cTypeEsc = $mydb->escape_value($cType);
                $cOptEsc = $mydb->escape_value($cOpt);

                $sqlCol = "INSERT INTO tbl_custom_sheet_columns (SheetID, ColumnName, ColumnType, ColumnOptions, IsRequired, SortOrder)
                           VALUES ('{$sheetId}', '{$cNameEsc}', '{$cTypeEsc}', '{$cOptEsc}', '{$cReq}', '{$i}')";
                $mydb->setQuery($sqlCol);
                $mydb->executeQuery();
            }
        }

        // Notify Students in Classroom if Active
        if ($status === 'Active') {
            if ($classId > 0) {
                $mydb->setQuery("SELECT StudentID FROM tblclassroommember WHERE ClassID = '{$classId}'");
                $students = $mydb->loadResultList();
                if ($students) {
                    foreach ($students as $st) {
                        create_notification('sheet', 'New Sheet Created: ' . $title, "A new sheet '{$title}' has been published for your class. Please fill your response.", "index.php?q=sheet-fill&id={$sheetId}", 'Sheet', $sheetId, $st->StudentID, $classId);
                    }
                }
            } else {
                // All students
                $mydb->setQuery("SELECT StudentID FROM tblstudent");
                $students = $mydb->loadResultList();
                if ($students) {
                    foreach ($students as $st) {
                        create_notification('sheet', 'New Sheet Created: ' . $title, "A new sheet '{$title}' has been published. Please fill your response.", "index.php?q=sheet-fill&id={$sheetId}", 'Sheet', $sheetId, $st->StudentID, 0);
                    }
                }
            }
        }

        message("Sheet '{$title}' created successfully!", "success");
        redirect("route.php?view=custom_sheets");
    }
}

function doEdit() {
    global $mydb;

    if (isset($_POST['update_sheet'])) {
        $sheetId = (int)$_POST['SheetID'];
        $title = trim($_POST['SheetTitle']);
        $description = trim($_POST['SheetDescription']);
        $classId = (int)$_POST['ClassID'];
        $academicYear = trim($_POST['AcademicYear']);
        $term = trim($_POST['Term']);
        $allowEdit = isset($_POST['AllowEdit']) ? 1 : 0;
        $status = trim($_POST['Status']);

        if (empty($title) || $sheetId <= 0) {
            message("Sheet Title and valid ID are required!", "error");
            redirect("route.php?view=edit_sheet&id={$sheetId}");
            return;
        }

        $titleEsc = $mydb->escape_value($title);
        $descEsc = $mydb->escape_value($description);
        $yearEsc = $mydb->escape_value($academicYear);
        $termEsc = $mydb->escape_value($term);
        $statusEsc = $mydb->escape_value($status);

        $sql = "UPDATE tbl_custom_sheets 
                SET SheetTitle = '{$titleEsc}', 
                    SheetDescription = '{$descEsc}', 
                    ClassID = '{$classId}', 
                    AcademicYear = '{$yearEsc}', 
                    Term = '{$termEsc}', 
                    AllowEdit = '{$allowEdit}', 
                    Status = '{$statusEsc}' 
                WHERE SheetID = '{$sheetId}'";
        $mydb->setQuery($sql);
        $mydb->executeQuery();

        // Update columns: delete existing and reinsert
        $mydb->setQuery("DELETE FROM tbl_custom_sheet_columns WHERE SheetID = '{$sheetId}'");
        $mydb->executeQuery();

        if (isset($_POST['column_name']) && is_array($_POST['column_name'])) {
            $colNames = $_POST['column_name'];
            $colTypes = isset($_POST['column_type']) ? $_POST['column_type'] : array();
            $colOpts = isset($_POST['column_options']) ? $_POST['column_options'] : array();
            $colReqs = isset($_POST['column_required']) ? $_POST['column_required'] : array();

            for ($i = 0; $i < count($colNames); $i++) {
                $cName = trim($colNames[$i]);
                if (empty($cName)) continue;

                $cType = isset($colTypes[$i]) ? trim($colTypes[$i]) : 'text';
                $cOpt = isset($colOpts[$i]) ? trim($colOpts[$i]) : '';
                $cReq = (isset($colReqs[$i]) && $colReqs[$i] == '1') ? 1 : 0;

                $cNameEsc = $mydb->escape_value($cName);
                $cTypeEsc = $mydb->escape_value($cType);
                $cOptEsc = $mydb->escape_value($cOpt);

                $sqlCol = "INSERT INTO tbl_custom_sheet_columns (SheetID, ColumnName, ColumnType, ColumnOptions, IsRequired, SortOrder)
                           VALUES ('{$sheetId}', '{$cNameEsc}', '{$cTypeEsc}', '{$cOptEsc}', '{$cReq}', '{$i}')";
                $mydb->setQuery($sqlCol);
                $mydb->executeQuery();
            }
        }

        message("Sheet '{$title}' updated successfully!", "success");
        redirect("route.php?view=custom_sheets");
    }
}

function doDelete() {
    $sheetId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($sheetId > 0) {
        CustomSheet::delete_sheet($sheetId);
        message("Sheet deleted successfully!", "success");
    }
    redirect("route.php?view=custom_sheets");
}

function doSaveRow() {
    global $mydb;

    if (isset($_POST['save_admin_row'])) {
        $sheetId = (int)$_POST['SheetID'];
        $studentId = (int)$_POST['StudentID'];
        $data = isset($_POST['col_data']) ? $_POST['col_data'] : array();

        if ($sheetId > 0 && $studentId > 0) {
            CustomSheet::save_row($sheetId, $studentId, $data);
            message("Row saved successfully!", "success");
        } else {
            message("Please select a valid student!", "error");
        }
        redirect("route.php?view=view_sheet&id={$sheetId}");
    }
}

function doDeleteRow() {
    $rowId = isset($_GET['row_id']) ? (int)$_GET['row_id'] : 0;
    $sheetId = isset($_GET['sheet_id']) ? (int)$_GET['sheet_id'] : 0;

    if ($rowId > 0) {
        CustomSheet::delete_row($rowId);
        message("Row deleted successfully!", "success");
    }
    redirect("route.php?view=view_sheet&id={$sheetId}");
}

function doExportCSV() {
    $sheetId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($sheetId <= 0) {
        redirect("route.php?view=custom_sheets");
    }

    $sheet = CustomSheet::find($sheetId);
    if (!$sheet) {
        redirect("route.php?view=custom_sheets");
    }

    $columns = CustomSheet::get_columns($sheetId);
    $rows = CustomSheet::get_rows($sheetId);

    $filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $sheet->SheetTitle) . '_export_' . date('Y-m-d') . '.csv';

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'w');
    // UTF-8 BOM for Excel compatibility
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    // Headers
    $headerRow = array('#', 'Student Name', 'Register No', 'Department', 'Year Level', 'Submitted At');
    foreach ($columns as $col) {
        $headerRow[] = $col->ColumnName;
    }
    fputcsv($output, $headerRow);

    // Rows
    foreach ($rows as $index => $row) {
        $rowData = json_decode($row->RowData, true);
        if (!is_array($rowData)) $rowData = array();

        $studentName = trim($row->Fname . ' ' . $row->Lname);
        if (empty($studentName)) $studentName = 'Student #' . $row->StudentID;

        $csvLine = array(
            $index + 1,
            $studentName,
            $row->RegisterNo ?: '-',
            $row->Department ?: '-',
            $row->YearLevel ?: '-',
            date('Y-m-d H:i', strtotime($row->UpdatedAt ?: $row->SubmittedAt))
        );

        foreach ($columns as $col) {
            $val = isset($rowData[$col->ColumnID]) ? $rowData[$col->ColumnID] : (isset($rowData['col_' . $col->ColumnID]) ? $rowData['col_' . $col->ColumnID] : '');
            $csvLine[] = $val;
        }

        fputcsv($output, $csvLine);
    }

    fclose($output);
    exit;
}
?>
