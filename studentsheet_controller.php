<?php
require_once("include/initialize.php");

if (!isset($_SESSION['StudentID'])) {
    redirect("index.php");
}

$studentId = (int)$_SESSION['StudentID'];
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

    case 'export_csv':
        doExportCSV();
        break;

    default:
        redirect("index.php?q=hub-sheets&tab=my");
        break;
}

function doInsert() {
    global $mydb;
    $studentId = (int)$_SESSION['StudentID'];

    if (!can_student_create_sheet($studentId)) {
        message("Access Denied: You do not have permission from the Administrator to create custom sheets.", "error");
        redirect("index.php?q=hub-sheets&tab=my");
        return;
    }

    if (isset($_POST['save_sheet'])) {
        $title = trim($_POST['SheetTitle']);
        $description = trim($_POST['SheetDescription']);
        $classId = (int)$_POST['ClassID'];
        $academicYear = trim($_POST['AcademicYear']) ?: date('Y');
        $term = trim($_POST['Term']) ?: '1';
        $allowEdit = isset($_POST['AllowEdit']) ? 1 : 0;
        $status = trim($_POST['Status']) ?: 'Active';
        $createdBy = -$studentId; // Student creator marker

        if (empty($title)) {
            message("Sheet Title is required!", "error");
            redirect("index.php?q=studentsheet-add");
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

        // Notify Classroom Peers
        if ($status === 'Active' && $classId > 0) {
            $mydb->setQuery("SELECT StudentID FROM tblclassroommember WHERE ClassID = '{$classId}' AND StudentID != '{$studentId}'");
            $peers = $mydb->loadResultList();
            if ($peers) {
                foreach ($peers as $p) {
                    create_notification('sheet', 'Peer Sheet: ' . $title, "Your classmate published a new data sheet '{$title}'. Please fill your entry.", "index.php?q=sheet-fill&id={$sheetId}", 'Sheet', $sheetId, $p->StudentID, $classId);
                }
            }
        }

        message("Your sheet '{$title}' was created successfully! Classmates can now fill it.", "success");
        redirect("index.php?q=hub-sheets&tab=my");
    }
}

function doEdit() {
    global $mydb;
    $studentId = (int)$_SESSION['StudentID'];

    if (isset($_POST['update_sheet'])) {
        $sheetId = (int)$_POST['SheetID'];
        $title = trim($_POST['SheetTitle']);
        $description = trim($_POST['SheetDescription']);
        $classId = (int)$_POST['ClassID'];
        $academicYear = trim($_POST['AcademicYear']) ?: date('Y');
        $term = trim($_POST['Term']) ?: '1';
        $allowEdit = isset($_POST['AllowEdit']) ? 1 : 0;
        $status = trim($_POST['Status']) ?: 'Active';

        $sheet = CustomSheet::find($sheetId);
        if (!$sheet || (int)$sheet->CreatedBy !== -$studentId) {
            message("Permission denied or sheet not found.", "error");
            redirect("index.php?q=hub-sheets&tab=my");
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
                WHERE SheetID = '{$sheetId}' AND CreatedBy = -{$studentId}";
        $mydb->setQuery($sql);
        $mydb->executeQuery();

        // Update columns: delete and reinsert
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

        message("Sheet updated successfully!", "success");
        redirect("index.php?q=hub-sheets&tab=my");
    }
}

function doDelete() {
    $studentId = (int)$_SESSION['StudentID'];
    $sheetId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $sheet = CustomSheet::find($sheetId);
    if (!$sheet || (int)$sheet->CreatedBy !== -$studentId) {
        message("Permission denied or sheet not found.", "error");
        redirect("index.php?q=hub-sheets&tab=my");
        return;
    }

    CustomSheet::delete_sheet($sheetId);
    message("Your sheet and all responses were deleted.", "info");
    redirect("index.php?q=hub-sheets&tab=my");
}

function doExportCSV() {
    $studentId = (int)$_SESSION['StudentID'];
    $sheetId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $sheet = CustomSheet::find($sheetId);
    if (!$sheet) {
        redirect("index.php?q=hub-sheets");
    }

    $columns = CustomSheet::get_columns($sheetId);
    $rows = CustomSheet::get_rows($sheetId);

    $filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $sheet->SheetTitle) . '_export_' . date('Y-m-d') . '.csv';

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    $headerRow = array('#', 'Student Name', 'Register No', 'Department', 'Year Level', 'Submitted At');
    foreach ($columns as $col) {
        $headerRow[] = $col->ColumnName;
    }
    fputcsv($output, $headerRow);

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
