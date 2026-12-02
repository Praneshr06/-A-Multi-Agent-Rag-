<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

global $mydb;

$academicYear = date('Y');
$term = '1';

// Delete sample data
$deletedMarks = 0;
$deletedAttendance = 0;
$deletedInternal = 0;
$deletedReports = 0;

// Delete marks
$mydb->setQuery("DELETE FROM tblstudentmarks WHERE AcademicYear = '{$academicYear}' AND Term = '{$term}'");
$mydb->executeQuery();
$deletedMarks = $mydb->affected_rows();

// Delete attendance
$mydb->setQuery("DELETE FROM tblattendance_summary WHERE AcademicYear = '{$academicYear}' AND Term = '{$term}'");
$mydb->executeQuery();
$deletedAttendance = $mydb->affected_rows();

// Delete internal marks
$mydb->setQuery("DELETE FROM tblinternalmarks WHERE AcademicYear = '{$academicYear}'");
$mydb->executeQuery();
$deletedInternal = $mydb->affected_rows();

// Delete performance reports
$mydb->setQuery("DELETE FROM tblperformance_report WHERE AcademicYear = '{$academicYear}' AND Term = '{$term}'");
$mydb->executeQuery();
$deletedReports = $mydb->affected_rows();

message("Sample data cleared successfully! Deleted: {$deletedMarks} marks, {$deletedAttendance} attendance records, {$deletedInternal} internal marks, {$deletedReports} reports.", "success");
redirect("index.php");
?>
