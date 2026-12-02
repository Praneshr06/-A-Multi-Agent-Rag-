<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

global $mydb;

// Sample students data
$sampleStudents = array(
	array('Fname' => 'John', 'Lname' => 'Smith', 'STUDUSERNAME' => 'john.smith', 'STUDEMAIL' => 'john@example.com', 'STUDENTPASS' => 'password123'),
	array('Fname' => 'Emma', 'Lname' => 'Johnson', 'STUDUSERNAME' => 'emma.johnson', 'STUDEMAIL' => 'emma@example.com', 'STUDENTPASS' => 'password123'),
	array('Fname' => 'Michael', 'Lname' => 'Williams', 'STUDUSERNAME' => 'michael.williams', 'STUDEMAIL' => 'michael@example.com', 'STUDENTPASS' => 'password123'),
	array('Fname' => 'Sarah', 'Lname' => 'Brown', 'STUDUSERNAME' => 'sarah.brown', 'STUDEMAIL' => 'sarah@example.com', 'STUDENTPASS' => 'password123'),
	array('Fname' => 'David', 'Lname' => 'Davis', 'STUDUSERNAME' => 'david.davis', 'STUDEMAIL' => 'david@example.com', 'STUDENTPASS' => 'password123'),
	array('Fname' => 'Jennifer', 'Lname' => 'Miller', 'STUDUSERNAME' => 'jennifer.miller', 'STUDEMAIL' => 'jennifer@example.com', 'STUDENTPASS' => 'password123'),
	array('Fname' => 'Robert', 'Lname' => 'Wilson', 'STUDUSERNAME' => 'robert.wilson', 'STUDEMAIL' => 'robert@example.com', 'STUDENTPASS' => 'password123'),
	array('Fname' => 'Lisa', 'Lname' => 'Taylor', 'STUDUSERNAME' => 'lisa.taylor', 'STUDEMAIL' => 'lisa@example.com', 'STUDENTPASS' => 'password123'),
	array('Fname' => 'James', 'Lname' => 'Anderson', 'STUDUSERNAME' => 'james.anderson', 'STUDEMAIL' => 'james@example.com', 'STUDENTPASS' => 'password123'),
	array('Fname' => 'Emily', 'Lname' => 'Thomas', 'STUDUSERNAME' => 'emily.thomas', 'STUDEMAIL' => 'emily@example.com', 'STUDENTPASS' => 'password123'),
);

// Sample subjects and marks
$subjects = array('Mathematics', 'Physics', 'Chemistry', 'Biology', 'English', 'Computer Science', 'History', 'Geography');
$examTypes = array('midterm', 'final', 'quiz', 'assignment', 'practical');

// Sample internal assessment types
$internalTypes = array('lab', 'assignment', 'project', 'seminar', 'quiz');

$academicYear = date('Y');
$term = '1';

$createdStudents = 0;
$createdMarks = 0;
$createdAttendance = 0;
$createdInternal = 0;

foreach ($sampleStudents as $studentData) {
	// Check if student exists
	$mydb->setQuery("SELECT StudentID FROM tblstudent WHERE STUDUSERNAME = '{$studentData['STUDUSERNAME']}' LIMIT 1");
	$existing = $mydb->loadSingleResult();
	
	if (!$existing) {
		// Insert student
		$hashedPass = sha1($studentData['STUDENTPASS']);
		$mydb->setQuery("INSERT INTO tblstudent (Fname, Lname, STUDUSERNAME, STUDPASS) 
			VALUES ('{$studentData['Fname']}', '{$studentData['Lname']}', '{$studentData['STUDUSERNAME']}', '{$hashedPass}')");
		$mydb->executeQuery();
		$studentId = $mydb->insert_id();
		$createdStudents++;
	} else {
		$studentId = $existing->StudentID;
	}
	
	// Add marks for each subject
	foreach ($subjects as $subject) {
		foreach ($examTypes as $examType) {
			$totalMarks = 100;
			$marksObtained = rand(40, 100);
			$percentage = ($marksObtained / $totalMarks) * 100;
			$grade = calculate_grade($percentage);
			
			// Check if mark already exists
			$mydb->setQuery("SELECT MarkID FROM tblstudentmarks 
				WHERE StudentID = '{$studentId}' AND Subject = '{$subject}' AND ExamType = '{$examType}' 
				AND AcademicYear = '{$academicYear}' AND Term = '{$term}' LIMIT 1");
			$existingMark = $mydb->loadSingleResult();
			
			if (!$existingMark) {
				$mydb->setQuery("INSERT INTO tblstudentmarks (StudentID, Subject, ExamType, MarksObtained, TotalMarks, Percentage, Grade, AcademicYear, Term, CreatedBy) 
					VALUES ('{$studentId}', '{$subject}', '{$examType}', '{$marksObtained}', '{$totalMarks}', '{$percentage}', '{$grade}', '{$academicYear}', '{$term}', '{$_SESSION['USERID']}')");
				$mydb->executeQuery();
				$createdMarks++;
			}
		}
	}
	
	// Add attendance summary
	$totalDays = rand(80, 100);
	$presentDays = rand(60, $totalDays);
	$absentDays = rand(0, $totalDays - $presentDays);
	$lateDays = rand(0, 10);
	$excusedDays = $totalDays - $presentDays - $absentDays - $lateDays;
	$attendancePercentage = ($presentDays / $totalDays) * 100;
	
	$mydb->setQuery("INSERT INTO tblattendance_summary (StudentID, AcademicYear, Term, TotalDays, PresentDays, AbsentDays, LateDays, ExcusedDays, AttendancePercentage) 
		VALUES ('{$studentId}', '{$academicYear}', '{$term}', '{$totalDays}', '{$presentDays}', '{$absentDays}', '{$lateDays}', '{$excusedDays}', '{$attendancePercentage}')
		ON DUPLICATE KEY UPDATE 
			TotalDays = '{$totalDays}',
			PresentDays = '{$presentDays}',
			AbsentDays = '{$absentDays}',
			LateDays = '{$lateDays}',
			ExcusedDays = '{$excusedDays}',
			AttendancePercentage = '{$attendancePercentage}'");
	$mydb->executeQuery();
	$createdAttendance++;
	
	// Add internal marks
	foreach ($internalTypes as $type) {
		$assessmentNames = array(
			'lab' => array('Lab Test 1', 'Lab Test 2', 'Lab Experiment'),
			'assignment' => array('Assignment 1', 'Assignment 2', 'Weekly Task'),
			'project' => array('Mini Project', 'Term Project', 'Group Project'),
			'seminar' => array('Seminar 1', 'Seminar 2', 'Presentation'),
			'quiz' => array('Quiz 1', 'Quiz 2', 'Pop Quiz')
		);
		
		foreach ($assessmentNames[$type] as $assessmentName) {
			$totalMarks = 100;
			$marksObtained = rand(50, 100);
			$weightage = rand(5, 15);
			$date = date('Y-m-d', strtotime('-' . rand(1, 90) . ' days'));
			
			$mydb->setQuery("INSERT INTO tblinternalmarks (StudentID, AssessmentType, AssessmentName, MarksObtained, TotalMarks, Weightage, Date, AcademicYear, CreatedBy) 
				VALUES ('{$studentId}', '{$type}', '{$assessmentName}', '{$marksObtained}', '{$totalMarks}', '{$weightage}', '{$date}', '{$academicYear}', '{$_SESSION['USERID']}')");
			$mydb->executeQuery();
			$createdInternal++;
		}
	}
}

// Generate performance reports
$mydb->setQuery("SELECT StudentID FROM tblstudent");
$students = $mydb->loadResultList();

foreach ($students as $student) {
	$studentId = $student->StudentID;
	
	// Calculate overall percentage
	$mydb->setQuery("SELECT AVG(Percentage) as avg_pct FROM tblstudentmarks WHERE StudentID = '{$studentId}' AND AcademicYear = '{$academicYear}' AND Term = '{$term}'");
	$marksResult = $mydb->loadSingleResult();
	$overallPercentage = $marksResult ? $marksResult->avg_pct : 0;
	
	// Calculate grade
	$overallGrade = calculate_grade($overallPercentage);
	
	// Get attendance rate
	$mydb->setQuery("SELECT AttendancePercentage FROM tblattendance_summary WHERE StudentID = '{$studentId}' AND AcademicYear = '{$academicYear}' AND Term = '{$term}' LIMIT 1");
	$attendanceResult = $mydb->loadSingleResult();
	$attendanceRate = $attendanceResult ? $attendanceResult->AttendancePercentage : 0;
	
	// Get internal marks total
	$mydb->setQuery("SELECT SUM(MarksObtained) as total_internal FROM tblinternalmarks WHERE StudentID = '{$studentId}' AND AcademicYear = '{$academicYear}'");
	$internalResult = $mydb->loadSingleResult();
	$internalMarksTotal = $internalResult ? $internalResult->total_internal : 0;
	
	// Calculate class rank
	$mydb->setQuery("SELECT AVG(Percentage) as student_avg FROM tblstudentmarks WHERE StudentID = '{$studentId}' AND AcademicYear = '{$academicYear}' AND Term = '{$term}'");
	$studentAvg = $mydb->loadSingleResult();
	$studentAvgValue = ($studentAvg && $studentAvg->student_avg !== null) ? (float)$studentAvg->student_avg : 0.0;
	
	$mydb->setQuery("SELECT COUNT(*) + 1 as rank FROM (
		SELECT StudentID, AVG(Percentage) as avg_pct 
		FROM tblstudentmarks 
		WHERE AcademicYear = '{$academicYear}' AND Term = '{$term}' 
		GROUP BY StudentID 
		HAVING AVG(Percentage) > {$studentAvgValue}
	) as ranks");
	$rankResult = $mydb->loadSingleResult();
	$classRank = $rankResult ? $rankResult->rank : 1;
	
	$mydb->setQuery("SELECT COUNT(DISTINCT StudentID) as total FROM tblstudentmarks WHERE AcademicYear = '{$academicYear}' AND Term = '{$term}'");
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
		VALUES ('{$studentId}', '{$academicYear}', '{$term}', '{$overallPercentage}', '{$overallGrade}', '{$classRank}', '{$totalStudents}', '{$overallPercentage}', '{$attendanceRate}', '{$internalMarksTotal}', '{$remarks}')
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

message("Sample data uploaded successfully! Created: {$createdStudents} students, {$createdMarks} mark records, {$createdAttendance} attendance records, {$createdInternal} internal marks.", "success");
redirect("index.php");
?>
