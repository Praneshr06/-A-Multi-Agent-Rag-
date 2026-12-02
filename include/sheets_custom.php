<?php
require_once(LIB_PATH . DS . 'database.php');

function ensure_custom_sheet_tables() {
    global $mydb;

    $queries = array(
        "CREATE TABLE IF NOT EXISTS `tbl_custom_sheets` (
            `SheetID` int(11) NOT NULL AUTO_INCREMENT,
            `SheetTitle` varchar(255) NOT NULL,
            `SheetDescription` text,
            `ClassID` int(11) NOT NULL DEFAULT 0,
            `AcademicYear` varchar(20) NOT NULL DEFAULT '2026',
            `Term` varchar(20) NOT NULL DEFAULT '1',
            `AllowEdit` tinyint(1) NOT NULL DEFAULT 1,
            `Status` varchar(20) NOT NULL DEFAULT 'Active',
            `CreatedBy` int(11) NOT NULL DEFAULT 0,
            `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`SheetID`),
            KEY `ClassID` (`ClassID`),
            KEY `Status` (`Status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS `tbl_custom_sheet_columns` (
            `ColumnID` int(11) NOT NULL AUTO_INCREMENT,
            `SheetID` int(11) NOT NULL,
            `ColumnName` varchar(255) NOT NULL,
            `ColumnType` varchar(50) NOT NULL DEFAULT 'text',
            `ColumnOptions` text DEFAULT NULL,
            `IsRequired` tinyint(1) NOT NULL DEFAULT 0,
            `SortOrder` int(11) NOT NULL DEFAULT 0,
            PRIMARY KEY (`ColumnID`),
            KEY `SheetID` (`SheetID`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS `tbl_custom_sheet_rows` (
            `RowID` int(11) NOT NULL AUTO_INCREMENT,
            `SheetID` int(11) NOT NULL,
            `StudentID` int(11) NOT NULL DEFAULT 0,
            `RowData` longtext NOT NULL,
            `SubmittedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `UpdatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`RowID`),
            UNIQUE KEY `sheet_student` (`SheetID`, `StudentID`),
            KEY `SheetID` (`SheetID`),
            KEY `StudentID` (`StudentID`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    foreach ($queries as $sql) {
        $mydb->setQuery($sql);
        $mydb->executeQuery();
    }
}

class CustomSheet {
    public static function get_all($classId = null) {
        global $mydb;
        $sql = "SELECT s.*, 
                IFNULL(c.ClassName, 'All Classrooms') AS ClassName,
                (SELECT COUNT(*) FROM tbl_custom_sheet_rows r WHERE r.SheetID = s.SheetID) AS ResponseCount,
                (SELECT COUNT(*) FROM tbl_custom_sheet_columns col WHERE col.SheetID = s.SheetID) AS ColumnCount
                FROM tbl_custom_sheets s
                LEFT JOIN tblclassroom c ON s.ClassID = c.ClassID";
        
        if ($classId !== null && $classId > 0) {
            $sql .= " WHERE s.ClassID = 0 OR s.ClassID = " . (int)$classId;
        }
        $sql .= " ORDER BY s.SheetID DESC";
        $mydb->setQuery($sql);
        return $mydb->loadResultList();
    }

    public static function get_for_student($studentId) {
        return self::get_assigned_for_student($studentId);
    }

    public static function get_assigned_for_student($studentId) {
        global $mydb;
        $studentId = (int)$studentId;
        
        $mydb->setQuery("SELECT ClassID FROM tblclassroommember WHERE StudentID = '{$studentId}'");
        $memberRows = $mydb->loadResultList();
        $classIds = array(0);
        if ($memberRows) {
            foreach ($memberRows as $row) {
                $classIds[] = (int)$row->ClassID;
            }
        }
        $classIdList = implode(',', $classIds);

        $sql = "SELECT s.*, 
                IFNULL(c.ClassName, 'General / All Classrooms') AS ClassName,
                (SELECT COUNT(*) FROM tbl_custom_sheet_columns col WHERE col.SheetID = s.SheetID) AS ColumnCount,
                (SELECT COUNT(*) FROM tbl_custom_sheet_rows r WHERE r.SheetID = s.SheetID) AS TotalSubmissions,
                (SELECT COUNT(*) FROM tbl_custom_sheet_rows r2 WHERE r2.SheetID = s.SheetID AND r2.StudentID = '{$studentId}') AS IsFilled,
                (SELECT r3.UpdatedAt FROM tbl_custom_sheet_rows r3 WHERE r3.SheetID = s.SheetID AND r3.StudentID = '{$studentId}' LIMIT 1) AS FilledAt
                FROM tbl_custom_sheets s
                LEFT JOIN tblclassroom c ON s.ClassID = c.ClassID
                WHERE s.Status = 'Active' AND s.CreatedBy >= 0 AND (s.ClassID IN ({$classIdList}))
                ORDER BY s.SheetID DESC";
        $mydb->setQuery($sql);
        return $mydb->loadResultList();
    }

    public static function get_peer_for_student($studentId) {
        global $mydb;
        $studentId = (int)$studentId;
        
        $mydb->setQuery("SELECT ClassID FROM tblclassroommember WHERE StudentID = '{$studentId}'");
        $memberRows = $mydb->loadResultList();
        $classIds = array(0);
        if ($memberRows) {
            foreach ($memberRows as $row) {
                $classIds[] = (int)$row->ClassID;
            }
        }
        $classIdList = implode(',', $classIds);

        $sql = "SELECT s.*, 
                IFNULL(c.ClassName, 'General / All Classrooms') AS ClassName,
                (SELECT COUNT(*) FROM tbl_custom_sheet_columns col WHERE col.SheetID = s.SheetID) AS ColumnCount,
                (SELECT COUNT(*) FROM tbl_custom_sheet_rows r WHERE r.SheetID = s.SheetID) AS TotalSubmissions,
                (SELECT COUNT(*) FROM tbl_custom_sheet_rows r2 WHERE r2.SheetID = s.SheetID AND r2.StudentID = '{$studentId}') AS IsFilled,
                (SELECT r3.UpdatedAt FROM tbl_custom_sheet_rows r3 WHERE r3.SheetID = s.SheetID AND r3.StudentID = '{$studentId}' LIMIT 1) AS FilledAt
                FROM tbl_custom_sheets s
                LEFT JOIN tblclassroom c ON s.ClassID = c.ClassID
                WHERE s.Status = 'Active' AND s.CreatedBy < 0 AND s.CreatedBy != -{$studentId} AND (s.ClassID IN ({$classIdList}))
                ORDER BY s.SheetID DESC";
        $mydb->setQuery($sql);
        return $mydb->loadResultList();
    }

    public static function get_my_for_student($studentId) {
        global $mydb;
        $studentId = (int)$studentId;

        $sql = "SELECT s.*, 
                IFNULL(c.ClassName, 'General / All Classrooms') AS ClassName,
                (SELECT COUNT(*) FROM tbl_custom_sheet_columns col WHERE col.SheetID = s.SheetID) AS ColumnCount,
                (SELECT COUNT(*) FROM tbl_custom_sheet_rows r WHERE r.SheetID = s.SheetID) AS TotalSubmissions,
                (SELECT COUNT(*) FROM tbl_custom_sheet_rows r2 WHERE r2.SheetID = s.SheetID AND r2.StudentID = '{$studentId}') AS IsFilled,
                (SELECT r3.UpdatedAt FROM tbl_custom_sheet_rows r3 WHERE r3.SheetID = s.SheetID AND r3.StudentID = '{$studentId}' LIMIT 1) AS FilledAt
                FROM tbl_custom_sheets s
                LEFT JOIN tblclassroom c ON s.ClassID = c.ClassID
                WHERE s.CreatedBy = -{$studentId}
                ORDER BY s.SheetID DESC";
        $mydb->setQuery($sql);
        return $mydb->loadResultList();
    }

    public static function find($sheetId) {
        global $mydb;
        $sheetId = (int)$sheetId;
        $mydb->setQuery("SELECT s.*, IFNULL(c.ClassName, 'All Classrooms') AS ClassName 
                         FROM tbl_custom_sheets s 
                         LEFT JOIN tblclassroom c ON s.ClassID = c.ClassID 
                         WHERE s.SheetID = '{$sheetId}' LIMIT 1");
        return $mydb->loadSingleResult();
    }

    public static function get_columns($sheetId) {
        global $mydb;
        $sheetId = (int)$sheetId;
        $mydb->setQuery("SELECT * FROM tbl_custom_sheet_columns WHERE SheetID = '{$sheetId}' ORDER BY SortOrder ASC, ColumnID ASC");
        return $mydb->loadResultList();
    }

    public static function get_rows($sheetId) {
        global $mydb;
        $sheetId = (int)$sheetId;
        $sql = "SELECT r.*, 
                s.Fname, s.Lname, s.RegisterNo, s.Department, s.YearLevel, s.STUDUSERNAME
                FROM tbl_custom_sheet_rows r
                LEFT JOIN tblstudent s ON r.StudentID = s.StudentID
                WHERE r.SheetID = '{$sheetId}'
                ORDER BY r.RowID ASC";
        $mydb->setQuery($sql);
        return $mydb->loadResultList();
    }

    public static function get_student_row($sheetId, $studentId) {
        global $mydb;
        $sheetId = (int)$sheetId;
        $studentId = (int)$studentId;
        $mydb->setQuery("SELECT * FROM tbl_custom_sheet_rows WHERE SheetID = '{$sheetId}' AND StudentID = '{$studentId}' LIMIT 1");
        return $mydb->loadSingleResult();
    }

    public static function save_row($sheetId, $studentId, $data) {
        global $mydb;
        $sheetId = (int)$sheetId;
        $studentId = (int)$studentId;
        $jsonData = $mydb->escape_value(json_encode($data, JSON_UNESCAPED_UNICODE));

        // Check if exists
        $existing = self::get_student_row($sheetId, $studentId);
        if ($existing) {
            $mydb->setQuery("UPDATE tbl_custom_sheet_rows 
                             SET RowData = '{$jsonData}', UpdatedAt = NOW() 
                             WHERE SheetID = '{$sheetId}' AND StudentID = '{$studentId}'");
            return $mydb->executeQuery();
        } else {
            $mydb->setQuery("INSERT INTO tbl_custom_sheet_rows (SheetID, StudentID, RowData, SubmittedAt, UpdatedAt) 
                             VALUES ('{$sheetId}', '{$studentId}', '{$jsonData}', NOW(), NOW())");
            return $mydb->executeQuery();
        }
    }

    public static function delete_row($rowId) {
        global $mydb;
        $rowId = (int)$rowId;
        $mydb->setQuery("DELETE FROM tbl_custom_sheet_rows WHERE RowID = '{$rowId}'");
        return $mydb->executeQuery();
    }

    public static function delete_sheet($sheetId) {
        global $mydb;
        $sheetId = (int)$sheetId;
        $mydb->setQuery("DELETE FROM tbl_custom_sheet_rows WHERE SheetID = '{$sheetId}'");
        $mydb->executeQuery();
        $mydb->setQuery("DELETE FROM tbl_custom_sheet_columns WHERE SheetID = '{$sheetId}'");
        $mydb->executeQuery();
        $mydb->setQuery("DELETE FROM tbl_custom_sheets WHERE SheetID = '{$sheetId}'");
        return $mydb->executeQuery();
    }
}
?>
