<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$type = isset($_GET['type']) ? $_GET['type'] : '';
$academicYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$term = isset($_GET['term']) ? $_GET['term'] : '1';

global $mydb;

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $type . '_report_' . $academicYear . '.csv"');

$output = fopen('php://output', 'w');

switch ($type) {
	case 'marks':
		fputcsv($output, ['Student ID', 'Name', 'Username', 'Classroom', 'Subject', 'Exam Type', 'Marks Obtained', 'Total Marks', 'Percentage', 'Grade', 'Academic Year', 'Term']);
		$mydb->setQuery("SELECT m.*, s.Fname, s.Lname, s.STUDUSERNAME, c.ClassName 
			FROM tblstudentmarks m 
			INNER JOIN tblstudent s ON m.StudentID = s.StudentID 
			LEFT JOIN tblclassroom c ON m.ClassID = c.ClassID 
			WHERE m.AcademicYear = '{$academicYear}' AND m.Term = '{$term}' 
			ORDER BY c.ClassName, s.Lname, s.Fname");
		$marks = $mydb->loadResultList();
		foreach ($marks as $mark) {
			fputcsv($output, [
				$mark->StudentID,
				$mark->Fname . ' ' . $mark->Lname,
				$mark->STUDUSERNAME,
				$mark->ClassName,
				$mark->Subject,
				$mark->ExamType,
				$mark->MarksObtained,
				$mark->TotalMarks,
				$mark->Percentage,
				$mark->Grade,
				$mark->AcademicYear,
				$mark->Term
			]);
		}
		break;

	case 'attendance':
		fputcsv($output, ['Student ID', 'Name', 'Username', 'Classroom', 'Total Days', 'Present', 'Absent', 'Late', 'Excused', 'Attendance %', 'Academic Year', 'Term']);
		$mydb->setQuery("SELECT a.*, s.Fname, s.Lname, s.STUDUSERNAME, c.ClassName 
			FROM tblattendance_summary a 
			INNER JOIN tblstudent s ON a.StudentID = s.StudentID 
			LEFT JOIN tblclassroom c ON a.ClassID = c.ClassID 
			WHERE a.AcademicYear = '{$academicYear}' AND a.Term = '{$term}' 
			ORDER BY c.ClassName, a.AttendancePercentage DESC");
		$attendance = $mydb->loadResultList();
		foreach ($attendance as $att) {
			fputcsv($output, [
				$att->StudentID,
				$att->Fname . ' ' . $att->Lname,
				$att->STUDUSERNAME,
				$att->ClassName,
				$att->TotalDays,
				$att->PresentDays,
				$att->AbsentDays,
				$att->LateDays,
				$att->ExcusedDays,
				$att->AttendancePercentage,
				$att->AcademicYear,
				$att->Term
			]);
		}
		break;

	case 'internal':
		fputcsv($output, ['Student ID', 'Name', 'Username', 'Classroom', 'Assessment Name', 'Type', 'Marks Obtained', 'Total Marks', 'Weightage', 'Date', 'Remarks', 'Academic Year']);
		$mydb->setQuery("SELECT i.*, s.Fname, s.Lname, s.STUDUSERNAME, c.ClassName 
			FROM tblinternalmarks i 
			INNER JOIN tblstudent s ON i.StudentID = s.StudentID 
			LEFT JOIN tblclassroom c ON i.ClassID = c.ClassID 
			WHERE i.AcademicYear = '{$academicYear}' 
			ORDER BY i.Date DESC, c.ClassName, s.Lname");
		$internal = $mydb->loadResultList();
		foreach ($internal as $mark) {
			fputcsv($output, [
				$mark->StudentID,
				$mark->Fname . ' ' . $mark->Lname,
				$mark->STUDUSERNAME,
				$mark->ClassName,
				$mark->AssessmentName,
				$mark->AssessmentType,
				$mark->MarksObtained,
				$mark->TotalMarks,
				$mark->Weightage,
				$mark->Date,
				$mark->Remarks,
				$mark->AcademicYear
			]);
		}
		break;

	case 'performance':
		fputcsv($output, ['Student ID', 'Name', 'Overall %', 'Grade', 'Class Rank', 'Total Students', 'Subject Average', 'Attendance Rate', 'Internal Marks Total', 'Remarks', 'Generated At']);
		$mydb->setQuery("SELECT pr.*, s.Fname, s.Lname 
			FROM tblperformance_report pr
			INNER JOIN tblstudent s ON pr.StudentID = s.StudentID
			WHERE pr.AcademicYear = '{$academicYear}' AND pr.Term = '{$term}'
			ORDER BY pr.OverallPercentage DESC");
		$performance = $mydb->loadResultList();
		foreach ($performance as $report) {
			fputcsv($output, [
				$report->StudentID,
				$report->Fname . ' ' . $report->Lname,
				$report->OverallPercentage,
				$report->OverallGrade,
				$report->ClassRank,
				$report->TotalStudents,
				$report->SubjectAverage,
				$report->AttendanceRate,
				$report->InternalMarksTotal,
				$report->Remarks,
				$report->GeneratedAt
			]);
		}
		break;

	default:
		fputcsv($output, ['Error', 'Invalid export type']);
}

fclose($output);
exit;
?>
