<?php
require_once ("../../../include/initialize.php");
if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$action = (isset($_GET['action']) && $_GET['action'] != '') ? $_GET['action'] : '';

switch ($action) {
	case 'delete_mark' :
	doDeleteMark();
	break;

	case 'delete_internal' :
	doDeleteInternal();
	break;

	case 'generate_report' :
	doGenerateReport();
	break;
}

function doDeleteMark(){
	$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
	
	if ($id > 0) {
		global $mydb;
		$mydb->setQuery("DELETE FROM tblstudentmarks WHERE MarkID = '{$id}' LIMIT 1");
		if ($mydb->executeQuery()) {
			message("Mark has been removed!","success");
			redirect('route.php?view=marks');
		} else {
			message("Failed to remove mark.","error");
			redirect('route.php?view=marks');
		}
	} else {
		message("Invalid mark ID.","error");
		redirect('route.php?view=marks');
	}
}

function doDeleteInternal(){
	$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
	
	if ($id > 0) {
		global $mydb;
		$mydb->setQuery("DELETE FROM tblinternalmarks WHERE InternalID = '{$id}' LIMIT 1");
		if ($mydb->executeQuery()) {
			message("Internal mark has been removed!","success");
			redirect('route.php?view=internal');
		} else {
			message("Failed to remove internal mark.","error");
			redirect('route.php?view=internal');
		}
	} else {
		message("Invalid internal mark ID.","error");
		redirect('route.php?view=internal');
	}
}

function doGenerateReport(){
	$year = isset($_GET['year']) ? $_GET['year'] : date('Y');
	$term = isset($_GET['term']) ? $_GET['term'] : '1';
	
	global $mydb;
	
	// 1. Sync Classroom Marks to tblstudentmarks
	$mydb->setQuery("SELECT s.StudentID, cw.ClassID, c.ClassName, SUM(sub.Marks) as total_obtained, SUM(cw.MaxMarks) as total_max
		FROM tblstudent s
		INNER JOIN tblclassworksubmission sub ON s.StudentID = sub.StudentID
		INNER JOIN tblclasswork cw ON sub.ClassworkID = cw.ClassworkID
		INNER JOIN tblclassroom c ON cw.ClassID = c.ClassID
		WHERE sub.Status = 'graded'
		GROUP BY s.StudentID, cw.ClassID");
	$classroomGrades = $mydb->loadResultList();
	
	foreach ($classroomGrades as $gradeData) {
		$studentId = $gradeData->StudentID;
		$subject = $mydb->escape_value($gradeData->ClassName);
		$classId = (int) $gradeData->ClassID;
		$marksObtained = (float) $gradeData->total_obtained;
		$totalMarks = (float) $gradeData->total_max;
		$pct = ($totalMarks > 0) ? ($marksObtained / $totalMarks) * 100 : 0;
		$gradeLetter = calculate_grade($pct);
		
		$mydb->setQuery("SELECT MarkID FROM tblstudentmarks 
			WHERE StudentID = '{$studentId}' AND ClassID = '{$classId}' AND AcademicYear = '{$year}' AND Term = '{$term}' LIMIT 1");
		$existing = $mydb->loadSingleResult();
		
		if ($existing) {
			$mydb->setQuery("UPDATE tblstudentmarks SET 
				Subject = '{$subject}',
				MarksObtained = '{$marksObtained}',
				TotalMarks = '{$totalMarks}',
				Percentage = '{$pct}',
				Grade = '{$gradeLetter}',
				CreatedBy = '{$_SESSION['USERID']}'
				WHERE MarkID = '{$existing->MarkID}'");
		} else {
			$mydb->setQuery("INSERT INTO tblstudentmarks (StudentID, ClassID, Subject, ExamType, MarksObtained, TotalMarks, Percentage, Grade, AcademicYear, Term, CreatedBy) 
				VALUES ('{$studentId}', '{$classId}', '{$subject}', 'Classwork', '{$marksObtained}', '{$totalMarks}', '{$pct}', '{$gradeLetter}', '{$year}', '{$term}', '{$_SESSION['USERID']}')");
		}
		$mydb->executeQuery();
	}
	
	// 2. Sync Classroom Attendance to tblattendance_summary
	$mydb->setQuery("SELECT StudentID, ClassID FROM tblclassroommember");
	$enrollments = $mydb->loadResultList();
	
	foreach ($enrollments as $enrollment) {
		$studentId = $enrollment->StudentID;
		$classId = (int) $enrollment->ClassID;
		
		$mydb->setQuery("SELECT 
			COUNT(*) as total_days,
			SUM(CASE WHEN Status = 'present' THEN 1 ELSE 0 END) as present_days,
			SUM(CASE WHEN Status = 'absent' THEN 1 ELSE 0 END) as absent_days,
			SUM(CASE WHEN Status = 'late' THEN 1 ELSE 0 END) as late_days,
			SUM(CASE WHEN Status = 'excused' THEN 1 ELSE 0 END) as excused_days
			FROM tblattendance 
			WHERE StudentID = '{$studentId}' AND ClassID = '{$classId}'");
		$counts = $mydb->loadSingleResult();
		
		if ($counts && $counts->total_days > 0) {
			$totalDays = (int) $counts->total_days;
			$presentDays = (int) $counts->present_days;
			$absentDays = (int) $counts->absent_days;
			$lateDays = (int) $counts->late_days;
			$excusedDays = (int) $counts->excused_days;
			$attendancePercentage = (($presentDays + $lateDays * 0.5) / $totalDays) * 100;
			
			$mydb->setQuery("INSERT INTO tblattendance_summary (StudentID, ClassID, AcademicYear, Term, TotalDays, PresentDays, AbsentDays, LateDays, ExcusedDays, AttendancePercentage) 
				VALUES ('{$studentId}', '{$classId}', '{$year}', '{$term}', '{$totalDays}', '{$presentDays}', '{$absentDays}', '{$lateDays}', '{$excusedDays}', '{$attendancePercentage}')
				ON DUPLICATE KEY UPDATE 
					TotalDays = '{$totalDays}',
					PresentDays = '{$presentDays}',
					AbsentDays = '{$absentDays}',
					LateDays = '{$lateDays}',
					ExcusedDays = '{$excusedDays}',
					AttendancePercentage = '{$attendancePercentage}'");
			$mydb->executeQuery();
		}
	}
	
	// 3. Sync Classroom Exercise Scores to tblstudentmarks
	$mydb->setQuery("SELECT s.StudentID, l.ClassID, c.ClassName, SUM(sc.Score) as total_obtained, COUNT(DISTINCT sc.ExerciseID) as total_questions
		FROM tblstudent s
		INNER JOIN tblscore sc ON s.StudentID = sc.StudentID
		INNER JOIN tbllesson l ON sc.LessonID = l.LessonID
		INNER JOIN tblclassroom c ON l.ClassID = c.ClassID
		WHERE sc.Submitted = 1
		GROUP BY s.StudentID, l.ClassID");
	$classroomExerciseScores = $mydb->loadResultList();
	
	foreach ($classroomExerciseScores as $scoreData) {
		$studentId = $scoreData->StudentID;
		$classId = (int) $scoreData->ClassID;
		$subject = $mydb->escape_value($scoreData->ClassName) . " (Exercise)";
		$marksObtained = (float) $scoreData->total_obtained;
		$totalMarks = (float) $scoreData->total_questions;
		$pct = ($totalMarks > 0) ? ($marksObtained / $totalMarks) * 100 : 0;
		$gradeLetter = calculate_grade($pct);
		
		$mydb->setQuery("SELECT MarkID FROM tblstudentmarks 
			WHERE StudentID = '{$studentId}' AND ClassID = '{$classId}' AND Subject = '{$subject}' AND AcademicYear = '{$year}' AND Term = '{$term}' LIMIT 1");
		$existing = $mydb->loadSingleResult();
		
		if ($existing) {
			$mydb->setQuery("UPDATE tblstudentmarks SET 
				MarksObtained = '{$marksObtained}',
				TotalMarks = '{$totalMarks}',
				Percentage = '{$pct}',
				Grade = '{$gradeLetter}',
				CreatedBy = '{$_SESSION['USERID']}'
				WHERE MarkID = '{$existing->MarkID}'");
		} else {
			$mydb->setQuery("INSERT INTO tblstudentmarks (StudentID, ClassID, Subject, ExamType, MarksObtained, TotalMarks, Percentage, Grade, AcademicYear, Term, CreatedBy) 
				VALUES ('{$studentId}', '{$classId}', '{$subject}', 'Exercise', '{$marksObtained}', '{$totalMarks}', '{$pct}', '{$gradeLetter}', '{$year}', '{$term}', '{$_SESSION['USERID']}')");
		}
		$mydb->executeQuery();
	}

	// Get all students
	$mydb->setQuery("SELECT StudentID FROM tblstudent");
	$students = $mydb->loadResultList();
	
	foreach ($students as $student) {
		$studentId = $student->StudentID;
		
		// Calculate overall percentage
		$mydb->setQuery("SELECT AVG(Percentage) as avg_pct FROM tblstudentmarks WHERE StudentID = '{$studentId}' AND AcademicYear = '{$year}' AND Term = '{$term}'");
		$marksResult = $mydb->loadSingleResult();
		$overallPercentage = $marksResult ? $marksResult->avg_pct : 0;
		
		// Calculate grade
		$overallGrade = calculate_grade($overallPercentage);
		
		// Get attendance rate
		$mydb->setQuery("SELECT AttendancePercentage FROM tblattendance_summary WHERE StudentID = '{$studentId}' AND AcademicYear = '{$year}' AND Term = '{$term}' LIMIT 1");
		$attendanceResult = $mydb->loadSingleResult();
		$attendanceRate = $attendanceResult ? $attendanceResult->AttendancePercentage : 0;
		
		// Get internal marks total
		$mydb->setQuery("SELECT SUM(MarksObtained) as total_internal FROM tblinternalmarks WHERE StudentID = '{$studentId}' AND AcademicYear = '{$year}'");
		$internalResult = $mydb->loadSingleResult();
		$internalMarksTotal = $internalResult ? $internalResult->total_internal : 0;
		
		// Calculate class rank
		$mydb->setQuery("SELECT AVG(Percentage) as student_avg FROM tblstudentmarks WHERE StudentID = '{$studentId}' AND AcademicYear = '{$year}' AND Term = '{$term}'");
		$studentAvg = $mydb->loadSingleResult();
		$studentAvgValue = ($studentAvg && $studentAvg->student_avg !== null) ? (float)$studentAvg->student_avg : 0.0;
		
		$mydb->setQuery("SELECT COUNT(*) + 1 as rank FROM (
			SELECT StudentID, AVG(Percentage) as avg_pct 
			FROM tblstudentmarks 
			WHERE AcademicYear = '{$year}' AND Term = '{$term}' 
			GROUP BY StudentID 
			HAVING AVG(Percentage) > {$studentAvgValue}
		) as ranks");
		$rankResult = $mydb->loadSingleResult();
		$classRank = $rankResult ? $rankResult->rank : 1;
		
		$mydb->setQuery("SELECT COUNT(DISTINCT StudentID) as total FROM tblstudentmarks WHERE AcademicYear = '{$year}' AND Term = '{$term}'");
		$totalResult = $mydb->loadSingleResult();
		$totalStudents = $totalResult ? $totalResult->total : 0;
		
		// Generate remarks
		$remarks = '';
		if ($overallPercentage >= 90) $remarks = 'Excellent performance!';
		elseif ($overallPercentage >= 75) $remarks = 'Very good performance.';
		elseif ($overallPercentage >= 60) $remarks = 'Good performance, keep improving.';
		elseif ($overallPercentage >= 40) $remarks = 'Needs improvement.';
		else $remarks = 'Significant improvement needed.';
		
		// Insert or update report
		$mydb->setQuery("INSERT INTO tblperformance_report (StudentID, AcademicYear, Term, OverallPercentage, OverallGrade, ClassRank, TotalStudents, SubjectAverage, AttendanceRate, InternalMarksTotal, Remarks) 
			VALUES ('{$studentId}', '{$year}', '{$term}', '{$overallPercentage}', '{$overallGrade}', '{$classRank}', '{$totalStudents}', '{$overallPercentage}', '{$attendanceRate}', '{$internalMarksTotal}', '{$remarks}')
			ON DUPLICATE KEY UPDATE 
				OverallPercentage = '{$overallPercentage}',
				OverallGrade = '{$overallGrade}',
				ClassRank = '{$classRank}',
				TotalStudents = '{$totalStudents}',
				SubjectAverage = '{$overallPercentage}',
				AttendanceRate = '{$attendanceRate}',
				InternalMarksTotal = '{$internalMarksTotal}',
				Remarks = '{$remarks}',
				GeneratedAt = NOW()");
		$mydb->executeQuery();
	}
	
	message("Performance reports generated successfully!", "success");
	redirect('route.php?view=analytics&year=' . $year . '&term=' . $term);
}

function calculate_grade($percentage) {
	if ($percentage >= 90) return 'A+';
	if ($percentage >= 85) return 'A';
	if ($percentage >= 80) return 'A-';
	if ($percentage >= 75) return 'B+';
	if ($percentage >= 70) return 'B';
	if ($percentage >= 65) return 'B-';
	if ($percentage >= 60) return 'C+';
	if ($percentage >= 55) return 'C';
	if ($percentage >= 50) return 'C-';
	if ($percentage >= 40) return 'D';
	return 'F';
}
?>
