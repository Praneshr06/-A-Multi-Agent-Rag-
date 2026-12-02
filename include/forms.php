<?php
require_once(LIB_PATH . DS . 'database.php');

function ensure_form_tables() {
    global $mydb;

    $queries = array(
        "CREATE TABLE IF NOT EXISTS `tblform` (
            `FormID` int(11) NOT NULL AUTO_INCREMENT,
            `FormTitle` varchar(255) NOT NULL,
            `FormDescription` text,
            `FormCategory` varchar(50) NOT NULL DEFAULT 'assignment',
            `Status` varchar(20) NOT NULL DEFAULT 'Active',
            `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `CreatedBy` int(11) NOT NULL DEFAULT 0,
            PRIMARY KEY (`FormID`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS `tblformfield` (
            `FieldID` int(11) NOT NULL AUTO_INCREMENT,
            `FormID` int(11) NOT NULL,
            `FieldLabel` varchar(255) NOT NULL,
            `FieldType` varchar(50) NOT NULL DEFAULT 'text',
            `FieldOptions` text,
            `IsRequired` tinyint(1) NOT NULL DEFAULT 0,
            `SortOrder` int(11) NOT NULL DEFAULT 0,
            PRIMARY KEY (`FieldID`),
            KEY `FormID` (`FormID`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS `tblformsubmission` (
            `SubmissionID` int(11) NOT NULL AUTO_INCREMENT,
            `FormID` int(11) NOT NULL,
            `StudentID` int(11) NOT NULL,
            `SubmittedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`SubmissionID`),
            UNIQUE KEY `form_student` (`FormID`,`StudentID`),
            KEY `StudentID` (`StudentID`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS `tblformanswer` (
            `AnswerID` int(11) NOT NULL AUTO_INCREMENT,
            `SubmissionID` int(11) NOT NULL,
            `FieldID` int(11) NOT NULL,
            `AnswerValue` text,
            PRIMARY KEY (`AnswerID`),
            KEY `SubmissionID` (`SubmissionID`),
            KEY `FieldID` (`FieldID`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    foreach ($queries as $sql) {
        $mydb->setQuery($sql);
        $mydb->executeQuery();
    }

    $mydb->setQuery("SHOW COLUMNS FROM `tblform` LIKE 'FormCategory'");
    if (!$mydb->loadSingleResult()) {
        $mydb->setQuery("ALTER TABLE `tblform` ADD COLUMN `FormCategory` varchar(50) NOT NULL DEFAULT 'assignment' AFTER `FormDescription`");
        $mydb->executeQuery();
    }
}

class Form {
    protected static $tblname = 'tblform';

    function dbfields() {
        global $mydb;
        return $mydb->getFieldsOnOneTable(self::$tblname);
    }

    function single_form($id = '') {
        global $mydb;
        $mydb->setQuery("SELECT * FROM " . self::$tblname . " WHERE FormID='{$id}' LIMIT 1");
        return $mydb->loadSingleResult();
    }

    function has_attribute($attribute) {
        return array_key_exists($attribute, $this->attributes());
    }

    protected function attributes() {
        global $mydb;
        $attributes = array();
        foreach ($this->dbfields() as $field) {
            if (property_exists($this, $field)) {
                $attributes[$field] = $this->$field;
            }
        }
        return $attributes;
    }

    protected function sanitized_attributes() {
        global $mydb;
        $clean_attributes = array();
        foreach ($this->attributes() as $key => $value) {
            $clean_attributes[$key] = $mydb->escape_value($value);
        }
        return $clean_attributes;
    }

    public function create() {
        global $mydb;
        $attributes = $this->sanitized_attributes();
        $sql = "INSERT INTO " . self::$tblname . " (";
        $sql .= join(', ', array_keys($attributes));
        $sql .= ") VALUES ('";
        $sql .= join("', '", array_values($attributes));
        $sql .= "')";
        $mydb->setQuery($sql);
        if ($mydb->executeQuery()) {
            $this->FormID = $mydb->insert_id();
            return true;
        }
        return false;
    }

    public function update($id = 0) {
        global $mydb;
        $attributes = $this->sanitized_attributes();
        $attribute_pairs = array();
        foreach ($attributes as $key => $value) {
            $attribute_pairs[] = "{$key}='{$value}'";
        }
        $sql = "UPDATE " . self::$tblname . " SET ";
        $sql .= join(', ', $attribute_pairs);
        $sql .= " WHERE FormID=" . $id;
        $mydb->setQuery($sql);
        return $mydb->executeQuery();
    }

    public function delete($id = 0) {
        global $mydb;
        $id = (int) $id;

        $mydb->setQuery("DELETE a FROM tblformanswer a
            INNER JOIN tblformsubmission s ON a.SubmissionID = s.SubmissionID
            WHERE s.FormID={$id}");
        $mydb->executeQuery();

        $mydb->setQuery("DELETE FROM tblformsubmission WHERE FormID={$id}");
        $mydb->executeQuery();

        $mydb->setQuery("DELETE FROM tblformfield WHERE FormID={$id}");
        $mydb->executeQuery();

        $mydb->setQuery("DELETE FROM " . self::$tblname . " WHERE FormID={$id} LIMIT 1");
        return $mydb->executeQuery();
    }

    public static function get_fields($formId) {
        global $mydb;
        $formId = (int) $formId;
        $mydb->setQuery("SELECT * FROM tblformfield WHERE FormID={$formId} ORDER BY SortOrder ASC, FieldID ASC");
        return $mydb->loadResultList();
    }

    public static function save_fields($formId, $labels, $types, $required, $options = array()) {
        global $mydb;
        $formId = (int) $formId;

        $mydb->setQuery("DELETE FROM tblformfield WHERE FormID={$formId}");
        $mydb->executeQuery();

        if (!is_array($labels)) {
            return;
        }

        foreach ($labels as $index => $label) {
            $label = trim($label);
            if ($label === '') {
                continue;
            }

            $type = isset($types[$index]) ? $types[$index] : 'text';
            $isRequired = !empty($required[$index]) ? 1 : 0;
            $fieldOptions = isset($options[$index]) ? trim($options[$index]) : '';
            $sortOrder = (int) $index;

            $label = $mydb->escape_value($label);
            $type = $mydb->escape_value($type);
            $fieldOptions = $mydb->escape_value($fieldOptions);

            $sql = "INSERT INTO tblformfield (FormID, FieldLabel, FieldType, FieldOptions, IsRequired, SortOrder)
                VALUES ('{$formId}', '{$label}', '{$type}', '{$fieldOptions}', '{$isRequired}', '{$sortOrder}')";
            $mydb->setQuery($sql);
            $mydb->executeQuery();
        }
    }

    public static function student_has_submitted($formId, $studentId) {
        global $mydb;
        $formId = (int) $formId;
        $studentId = (int) $studentId;
        $mydb->setQuery("SELECT SubmissionID FROM tblformsubmission WHERE FormID={$formId} AND StudentID={$studentId} LIMIT 1");
        return $mydb->loadSingleResult();
    }

    public static function get_submissions($formId) {
        global $mydb;
        $formId = (int) $formId;
        $mydb->setQuery("SELECT s.*, st.Fname, st.Lname, st.STUDUSERNAME
            FROM tblformsubmission s
            INNER JOIN tblstudent st ON s.StudentID = st.StudentID
            WHERE s.FormID={$formId}
            ORDER BY s.SubmittedAt DESC");
        return $mydb->loadResultList();
    }

    public static function get_submission_answers($submissionId) {
        global $mydb;
        $submissionId = (int) $submissionId;
        $mydb->setQuery("SELECT a.*, f.FieldLabel, f.FieldType
            FROM tblformanswer a
            INNER JOIN tblformfield f ON a.FieldID = f.FieldID
            WHERE a.SubmissionID={$submissionId}
            ORDER BY f.SortOrder ASC, f.FieldID ASC");
        return $mydb->loadResultList();
    }

    public static function save_submission($formId, $studentId, $answers) {
        global $mydb;
        $formId = (int) $formId;
        $studentId = (int) $studentId;

        if (self::student_has_submitted($formId, $studentId)) {
            return false;
        }

        $mydb->setQuery("INSERT INTO tblformsubmission (FormID, StudentID) VALUES ('{$formId}', '{$studentId}')");
        if (!$mydb->executeQuery()) {
            return false;
        }

        $submissionId = $mydb->insert_id();

        foreach ($answers as $fieldId => $value) {
            $fieldId = (int) $fieldId;
            $value = $mydb->escape_value($value);
            $sql = "INSERT INTO tblformanswer (SubmissionID, FieldID, AnswerValue)
                VALUES ('{$submissionId}', '{$fieldId}', '{$value}')";
            $mydb->setQuery($sql);
            $mydb->executeQuery();
        }

        return true;
    }

    public static function export_submissions_csv($formId) {
        global $mydb;
        $formId = (int)$formId;
        $formObj = new Form();
        $form = $formObj->single_form($formId);
        if (!$form) {
            return false;
        }

        $fields = self::get_fields($formId);
        $submissions = self::get_submissions($formId);

        $filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $form->FormTitle) . '_form_sheet_' . date('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        // UTF-8 BOM for Microsoft Excel compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Header Row
        $headerRow = array('#', 'Student Name', 'Register No', 'Department', 'Year Level', 'Username', 'Submitted At');
        foreach ($fields as $field) {
            $headerRow[] = $field->FieldLabel;
        }
        fputcsv($output, $headerRow);

        // Data Rows
        foreach ($submissions as $index => $sub) {
            // Get student extra details
            $mydb->setQuery("SELECT RegisterNo, Department, YearLevel FROM tblstudent WHERE StudentID='{$sub->StudentID}' LIMIT 1");
            $stInfo = $mydb->loadSingleResult();

            $answers = self::get_submission_answers($sub->SubmissionID);
            $answerMap = array();
            if ($answers) {
                foreach ($answers as $ans) {
                    $answerMap[$ans->FieldID] = $ans->AnswerValue;
                }
            }

            $row = array(
                $index + 1,
                trim($sub->Fname . ' ' . $sub->Lname),
                ($stInfo && $stInfo->RegisterNo) ? $stInfo->RegisterNo : '-',
                ($stInfo && $stInfo->Department) ? $stInfo->Department : '-',
                ($stInfo && $stInfo->YearLevel) ? $stInfo->YearLevel : '-',
                $sub->STUDUSERNAME,
                date('Y-m-d H:i', strtotime($sub->SubmittedAt))
            );

            foreach ($fields as $field) {
                $row[] = isset($answerMap[$field->FieldID]) ? $answerMap[$field->FieldID] : '';
            }

            fputcsv($output, $row);
        }

        fclose($output);
        exit;
    }

    public static function convert_to_custom_sheet($formId, $classId = 0) {
        global $mydb;
        $formId = (int)$formId;
        $formObj = new Form();
        $form = $formObj->single_form($formId);
        if (!$form) {
            return 0;
        }

        ensure_custom_sheet_tables();

        $titleEsc = $mydb->escape_value($form->FormTitle . ' (Sheet)');
        $descEsc = $mydb->escape_value($form->FormDescription);
        $classId = (int)$classId;

        // 1. Create Custom Sheet
        $sql = "INSERT INTO tbl_custom_sheets (SheetTitle, SheetDescription, ClassID, AcademicYear, Term, AllowEdit, Status, CreatedBy, CreatedAt)
                VALUES ('{$titleEsc}', '{$descEsc}', '{$classId}', '" . date('Y') . "', '1', 1, 'Active', 1, NOW())";
        $mydb->setQuery($sql);
        $mydb->executeQuery();
        $sheetId = $mydb->insert_id();

        // 2. Clone Fields to Columns
        $fields = self::get_fields($formId);
        $fieldColMap = array();
        foreach ($fields as $idx => $field) {
            $colName = $mydb->escape_value($field->FieldLabel);
            $colType = $mydb->escape_value($field->FieldType);
            $colOptions = $mydb->escape_value($field->FieldOptions);
            $isReq = (int)$field->IsRequired;

            $sqlCol = "INSERT INTO tbl_custom_sheet_columns (SheetID, ColumnName, ColumnType, ColumnOptions, IsRequired, SortOrder)
                       VALUES ('{$sheetId}', '{$colName}', '{$colType}', '{$colOptions}', '{$isReq}', '{$idx}')";
            $mydb->setQuery($sqlCol);
            $mydb->executeQuery();
            $colId = $mydb->insert_id();
            $fieldColMap[$field->FieldID] = $colId;
        }

        // 3. Clone Submissions to Rows
        $submissions = self::get_submissions($formId);
        if ($submissions) {
            foreach ($submissions as $sub) {
                $answers = self::get_submission_answers($sub->SubmissionID);
                $rowData = array();
                if ($answers) {
                    foreach ($answers as $ans) {
                        if (isset($fieldColMap[$ans->FieldID])) {
                            $rowData[$fieldColMap[$ans->FieldID]] = $ans->AnswerValue;
                        }
                    }
                }
                CustomSheet::save_row($sheetId, $sub->StudentID, $rowData);
            }
        }

        return $sheetId;
    }
}

ensure_form_tables();
