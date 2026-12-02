<?php

function ensure_platform_tables() {
	global $mydb;

	$queries = array(
		"CREATE TABLE IF NOT EXISTS `tblclassroom` (
		  `ClassID` int(11) NOT NULL AUTO_INCREMENT,
		  `ClassName` varchar(255) NOT NULL,
		  `ClassCode` varchar(10) NOT NULL,
		  `InviteToken` varchar(64) NOT NULL,
		  `Description` text,
		  `CreatedBy` int(11) NOT NULL DEFAULT 0,
		  `Status` varchar(20) NOT NULL DEFAULT 'Active',
		  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`ClassID`),
		  UNIQUE KEY `ClassCode` (`ClassCode`),
		  UNIQUE KEY `InviteToken` (`InviteToken`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblclassroommember` (
		  `MemberID` int(11) NOT NULL AUTO_INCREMENT,
		  `ClassID` int(11) NOT NULL,
		  `StudentID` int(11) NOT NULL,
		  `JoinedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`MemberID`),
		  UNIQUE KEY `class_student` (`ClassID`,`StudentID`),
		  KEY `StudentID` (`StudentID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblannouncement` (
		  `AnnouncementID` int(11) NOT NULL AUTO_INCREMENT,
		  `ClassID` int(11) NOT NULL,
		  `Title` varchar(255) NOT NULL,
		  `Content` text NOT NULL,
		  `CreatedBy` int(11) NOT NULL DEFAULT 0,
		  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`AnnouncementID`),
		  KEY `ClassID` (`ClassID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblclasswork` (
		  `ClassworkID` int(11) NOT NULL AUTO_INCREMENT,
		  `ClassID` int(11) NOT NULL,
		  `Title` varchar(255) NOT NULL,
		  `Description` text,
		  `WorkType` varchar(30) NOT NULL DEFAULT 'assignment',
		  `DueDate` datetime DEFAULT NULL,
		  `MaxMarks` decimal(6,2) NOT NULL DEFAULT 100.00,
		  `AttachmentPath` varchar(500) DEFAULT NULL,
		  `Status` varchar(20) NOT NULL DEFAULT 'Active',
		  `CreatedBy` int(11) NOT NULL DEFAULT 0,
		  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`ClassworkID`),
		  KEY `ClassID` (`ClassID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblclassworksubmission` (
		  `SubmissionID` int(11) NOT NULL AUTO_INCREMENT,
		  `ClassworkID` int(11) NOT NULL,
		  `StudentID` int(11) NOT NULL,
		  `Content` text,
		  `FilePath` varchar(500) DEFAULT NULL,
		  `Marks` decimal(6,2) DEFAULT NULL,
		  `Feedback` text,
		  `Status` varchar(20) NOT NULL DEFAULT 'submitted',
		  `SubmittedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  `GradedAt` datetime DEFAULT NULL,
		  PRIMARY KEY (`SubmissionID`),
		  UNIQUE KEY `work_student` (`ClassworkID`,`StudentID`),
		  KEY `StudentID` (`StudentID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblsheet` (
		  `SheetID` int(11) NOT NULL AUTO_INCREMENT,
		  `SheetTitle` varchar(255) NOT NULL,
		  `SheetType` varchar(30) NOT NULL DEFAULT 'attendance',
		  `SheetData` longtext,
		  `ClassID` int(11) DEFAULT NULL,
		  `IsShared` tinyint(1) NOT NULL DEFAULT 1,
		  `CreatedBy` int(11) NOT NULL DEFAULT 0,
		  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`SheetID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblnotification` (
		  `NotificationID` int(11) NOT NULL AUTO_INCREMENT,
		  `StudentID` int(11) DEFAULT NULL,
		  `ClassID` int(11) DEFAULT NULL,
		  `Type` varchar(50) NOT NULL,
		  `Title` varchar(255) NOT NULL,
		  `Message` text NOT NULL,
		  `Link` varchar(500) DEFAULT NULL,
		  `EntityType` varchar(50) DEFAULT NULL,
		  `EntityID` int(11) DEFAULT NULL,
		  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`NotificationID`),
		  KEY `StudentID` (`StudentID`),
		  KEY `ClassID` (`ClassID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblnotification_read` (
		  `ReadID` int(11) NOT NULL AUTO_INCREMENT,
		  `StudentID` int(11) NOT NULL,
		  `NotificationID` int(11) NOT NULL,
		  `ReadAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`ReadID`),
		  UNIQUE KEY `student_notification` (`StudentID`,`NotificationID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblattendance` (
		  `AttendanceID` int(11) NOT NULL AUTO_INCREMENT,
		  `ClassID` int(11) NOT NULL,
		  `StudentID` int(11) NOT NULL,
		  `AttendanceDate` date NOT NULL,
		  `Status` varchar(20) NOT NULL DEFAULT 'present',
		  `Notes` text,
		  `MarkedBy` int(11) NOT NULL DEFAULT 0,
		  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`AttendanceID`),
		  UNIQUE KEY `class_student_date` (`ClassID`,`StudentID`,`AttendanceDate`),
		  KEY `StudentID` (`StudentID`),
		  KEY `ClassID` (`ClassID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblailessonplan` (
		  `PlanID` int(11) NOT NULL AUTO_INCREMENT,
		  `ClassID` int(11) NOT NULL,
		  `Title` varchar(255) NOT NULL,
		  `Subject` varchar(100) NOT NULL,
		  `Topic` varchar(255) NOT NULL,
		  `Duration` int(11) NOT NULL DEFAULT 60,
		  `Objectives` text,
		  `Materials` text,
		  `Activities` text,
		  `Assessment` text,
		  `CreatedBy` int(11) NOT NULL DEFAULT 0,
		  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`PlanID`),
		  KEY `ClassID` (`ClassID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblaitutor` (
		  `ChatID` int(11) NOT NULL AUTO_INCREMENT,
		  `StudentID` int(11) NOT NULL,
		  `ClassID` int(11) DEFAULT NULL,
		  `Message` text NOT NULL,
		  `Response` text,
		  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`ChatID`),
		  KEY `StudentID` (`StudentID`),
		  KEY `ClassID` (`ClassID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblrecommendation` (
		  `RecommendationID` int(11) NOT NULL AUTO_INCREMENT,
		  `StudentID` int(11) NOT NULL,
		  `ClassID` int(11) DEFAULT NULL,
		  `Type` varchar(50) NOT NULL,
		  `Title` varchar(255) NOT NULL,
		  `Content` text NOT NULL,
		  `Priority` varchar(20) NOT NULL DEFAULT 'medium',
		  `IsCompleted` tinyint(1) NOT NULL DEFAULT 0,
		  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`RecommendationID`),
		  KEY `StudentID` (`StudentID`),
		  KEY `ClassID` (`ClassID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
	);

	foreach ($queries as $sql) {
		$mydb->setQuery($sql);
		$mydb->executeQuery();
	}

	ensure_calls_table();
	$callColumns = array(
		'title' => "ALTER TABLE `calls` ADD COLUMN `title` varchar(255) DEFAULT NULL AFTER `student_id`",
		'room_code' => "ALTER TABLE `calls` ADD COLUMN `room_code` varchar(20) DEFAULT NULL AFTER `title`",
		'scheduled_at' => "ALTER TABLE `calls` ADD COLUMN `scheduled_at` datetime DEFAULT NULL AFTER `room_code`",
		'meeting_type' => "ALTER TABLE `calls` ADD COLUMN `meeting_type` varchar(20) NOT NULL DEFAULT 'instant' AFTER `scheduled_at`",
		'class_id' => "ALTER TABLE `calls` ADD COLUMN `class_id` int(11) DEFAULT NULL AFTER `meeting_type`",
		'status' => "ALTER TABLE `calls` ADD COLUMN `status` varchar(20) NOT NULL DEFAULT 'scheduled' AFTER `class_id`"
	);
	foreach ($callColumns as $column => $sql) {
		$mydb->setQuery("SHOW COLUMNS FROM `calls` LIKE '{$column}'");
		if (!$mydb->loadSingleResult()) {
			$mydb->setQuery($sql);
			$mydb->executeQuery();
		}
	}

	// Add ClassID column to tbllesson if it doesn't exist
	$mydb->setQuery("SHOW COLUMNS FROM `tbllesson` LIKE 'ClassID'");
	if (!$mydb->loadSingleResult()) {
		$mydb->setQuery("ALTER TABLE `tbllesson` ADD COLUMN `ClassID` int(11) DEFAULT NULL AFTER `Category`");
		$mydb->executeQuery();
	}

	// Add ClassID column to tblattendance if it doesn't exist
	$mydb->setQuery("SHOW COLUMNS FROM `tblattendance` LIKE 'ClassID'");
	if (!$mydb->loadSingleResult()) {
		$mydb->setQuery("ALTER TABLE `tblattendance` ADD COLUMN `ClassID` int(11) NOT NULL DEFAULT 0 AFTER `StudentID`");
		$mydb->executeQuery();
	}

	// Add Notes column to tblattendance if it doesn't exist
	$mydb->setQuery("SHOW COLUMNS FROM `tblattendance` LIKE 'Notes'");
	if (!$mydb->loadSingleResult()) {
		$mydb->setQuery("ALTER TABLE `tblattendance` ADD COLUMN `Notes` text DEFAULT NULL AFTER `Status`");
		$mydb->executeQuery();
	}

	// Add MarkedBy column to tblattendance if it doesn't exist
	$mydb->setQuery("SHOW COLUMNS FROM `tblattendance` LIKE 'MarkedBy'");
	if (!$mydb->loadSingleResult()) {
		$mydb->setQuery("ALTER TABLE `tblattendance` ADD COLUMN `MarkedBy` int(11) DEFAULT NULL AFTER `Notes`");
		$mydb->executeQuery();
	}

	// Add Forms/Quiz module tables
	$quizTables = array(
		"CREATE TABLE IF NOT EXISTS `tblquiz` (
		  `QuizID` int(11) NOT NULL AUTO_INCREMENT,
		  `Title` varchar(255) NOT NULL,
		  `Description` text,
		  `ClassID` int(11) DEFAULT NULL,
		  `Duration` int(11) NOT NULL DEFAULT 30,
		  `TotalMarks` decimal(6,2) NOT NULL DEFAULT 100.00,
		  `PassingMarks` decimal(6,2) NOT NULL DEFAULT 40.00,
		  `AttemptsAllowed` int(11) NOT NULL DEFAULT 1,
		  `RandomizeQuestions` tinyint(1) NOT NULL DEFAULT 0,
		  `ShowResults` tinyint(1) NOT NULL DEFAULT 1,
		  `ShowCorrectAnswers` tinyint(1) NOT NULL DEFAULT 0,
		  `Status` varchar(20) NOT NULL DEFAULT 'draft',
		  `CreatedBy` int(11) NOT NULL DEFAULT 0,
		  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  `PublishedAt` datetime DEFAULT NULL,
		  PRIMARY KEY (`QuizID`),
		  KEY `ClassID` (`ClassID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblquizquestion` (
		  `QuestionID` int(11) NOT NULL AUTO_INCREMENT,
		  `QuizID` int(11) NOT NULL,
		  `QuestionType` varchar(20) NOT NULL DEFAULT 'mcq',
		  `QuestionText` text NOT NULL,
		  `Options` text,
		  `CorrectAnswer` text,
		  `Points` decimal(6,2) NOT NULL DEFAULT 1.00,
		  `Explanation` text,
		  `OrderIndex` int(11) NOT NULL DEFAULT 0,
		  PRIMARY KEY (`QuestionID`),
		  KEY `QuizID` (`QuizID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblquizattempt` (
		  `AttemptID` int(11) NOT NULL AUTO_INCREMENT,
		  `QuizID` int(11) NOT NULL,
		  `StudentID` int(11) NOT NULL,
		  `AttemptNumber` int(11) NOT NULL DEFAULT 1,
		  `StartedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  `CompletedAt` datetime DEFAULT NULL,
		  `TotalScore` decimal(6,2) DEFAULT NULL,
		  `Percentage` decimal(5,2) DEFAULT NULL,
		  `Status` varchar(20) NOT NULL DEFAULT 'in_progress',
		  `Answers` longtext,
		  PRIMARY KEY (`AttemptID`),
		  KEY `QuizID` (`QuizID`),
		  KEY `StudentID` (`StudentID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblquizresult` (
		  `ResultID` int(11) NOT NULL AUTO_INCREMENT,
		  `QuizID` int(11) NOT NULL,
		  `StudentID` int(11) NOT NULL,
		  `AttemptID` int(11) NOT NULL,
		  `Score` decimal(6,2) NOT NULL,
		  `TotalMarks` decimal(6,2) NOT NULL,
		  `Percentage` decimal(5,2) NOT NULL,
		  `Passed` tinyint(1) NOT NULL DEFAULT 0,
		  `TimeTaken` int(11) DEFAULT NULL,
		  `CompletedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`ResultID`),
		  KEY `QuizID` (`QuizID`),
		  KEY `StudentID` (`StudentID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
	);

	foreach ($quizTables as $sql) {
		$mydb->setQuery($sql);
		$mydb->executeQuery();
	}

	// Add Sheets module tables
	$sheetsTables = array(
		"CREATE TABLE IF NOT EXISTS `tblstudentmarks` (
		  `MarkID` int(11) NOT NULL AUTO_INCREMENT,
		  `StudentID` int(11) NOT NULL,
		  `ClassID` int(11) DEFAULT NULL,
		  `Subject` varchar(100) NOT NULL,
		  `ExamType` varchar(50) NOT NULL DEFAULT 'midterm',
		  `MarksObtained` decimal(6,2) NOT NULL DEFAULT 0,
		  `TotalMarks` decimal(6,2) NOT NULL DEFAULT 100,
		  `Percentage` decimal(5,2) DEFAULT NULL,
		  `Grade` varchar(2) DEFAULT NULL,
		  `Remarks` text,
		  `AcademicYear` varchar(20) NOT NULL,
		  `Term` varchar(20) NOT NULL DEFAULT '1',
		  `CreatedBy` int(11) NOT NULL DEFAULT 0,
		  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`MarkID`),
		  KEY `StudentID` (`StudentID`),
		  KEY `ClassID` (`ClassID`),
		  KEY `AcademicYear` (`AcademicYear`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblinternalmarks` (
		  `InternalID` int(11) NOT NULL AUTO_INCREMENT,
		  `StudentID` int(11) NOT NULL,
		  `ClassID` int(11) DEFAULT NULL,
		  `AssessmentType` varchar(50) NOT NULL,
		  `AssessmentName` varchar(255) NOT NULL,
		  `MarksObtained` decimal(6,2) NOT NULL DEFAULT 0,
		  `TotalMarks` decimal(6,2) NOT NULL DEFAULT 100,
		  `Weightage` decimal(5,2) NOT NULL DEFAULT 10,
		  `Date` date NOT NULL,
		  `Remarks` text,
		  `AcademicYear` varchar(20) NOT NULL,
		  `CreatedBy` int(11) NOT NULL DEFAULT 0,
		  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`InternalID`),
		  KEY `StudentID` (`StudentID`),
		  KEY `ClassID` (`ClassID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblattendance_summary` (
		  `SummaryID` int(11) NOT NULL AUTO_INCREMENT,
		  `StudentID` int(11) NOT NULL,
		  `ClassID` int(11) DEFAULT NULL,
		  `AcademicYear` varchar(20) NOT NULL,
		  `Term` varchar(20) NOT NULL DEFAULT '1',
		  `TotalDays` int(11) NOT NULL DEFAULT 0,
		  `PresentDays` int(11) NOT NULL DEFAULT 0,
		  `AbsentDays` int(11) NOT NULL DEFAULT 0,
		  `LateDays` int(11) NOT NULL DEFAULT 0,
		  `ExcusedDays` int(11) NOT NULL DEFAULT 0,
		  `AttendancePercentage` decimal(5,2) DEFAULT NULL,
		  `UpdatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
		  PRIMARY KEY (`SummaryID`),
		  UNIQUE KEY `student_year_term` (`StudentID`,`AcademicYear`,`Term`),
		  KEY `ClassID` (`ClassID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

		"CREATE TABLE IF NOT EXISTS `tblperformance_report` (
		  `ReportID` int(11) NOT NULL AUTO_INCREMENT,
		  `StudentID` int(11) NOT NULL,
		  `AcademicYear` varchar(20) NOT NULL,
		  `Term` varchar(20) NOT NULL DEFAULT '1',
		  `OverallPercentage` decimal(5,2) DEFAULT NULL,
		  `OverallGrade` varchar(2) DEFAULT NULL,
		  `ClassRank` int(11) DEFAULT NULL,
		  `TotalStudents` int(11) DEFAULT NULL,
		  `SubjectAverage` decimal(5,2) DEFAULT NULL,
		  `AttendanceRate` decimal(5,2) DEFAULT NULL,
		  `InternalMarksTotal` decimal(6,2) DEFAULT NULL,
		  `Remarks` text,
		  `GeneratedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`ReportID`),
		  UNIQUE KEY `student_year_term` (`StudentID`,`AcademicYear`,`Term`),
		  KEY `AcademicYear` (`AcademicYear`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
	);

	foreach ($sheetsTables as $sql) {
		$mydb->setQuery($sql);
		$mydb->executeQuery();
	}
}

function generate_unique_code($length = 6) {
	global $mydb;
	ensure_platform_tables();
	$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
	do {
		$code = '';
		for ($i = 0; $i < $length; $i++) {
			$code .= $chars[random_int(0, strlen($chars) - 1)];
		}
		$mydb->setQuery("SELECT ClassID FROM tblclassroom WHERE ClassCode = '{$code}' LIMIT 1");
		$exists = $mydb->loadSingleResult();
	} while ($exists);
	return $code;
}

function generate_invite_token() {
	return bin2hex(random_bytes(16));
}

function generate_meeting_code() {
	global $mydb;
	ensure_platform_tables();
	do {
		$code = strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
		$mydb->setQuery("SELECT id FROM calls WHERE room_code = '{$code}' LIMIT 1");
		$exists = $mydb->loadSingleResult();
	} while ($exists);
	return $code;
}

function create_notification($type, $title, $message, $link = '', $entityType = '', $entityId = 0, $studentId = null, $classId = null) {
	global $mydb;
	ensure_platform_tables();

	$type = $mydb->escape_value($type);
	$title = $mydb->escape_value($title);
	$message = $mydb->escape_value($message);
	$link = $mydb->escape_value($link);
	$entityType = $mydb->escape_value($entityType);
	$entityId = (int) $entityId;
	$classIdSql = ($classId !== null && (int) $classId > 0) ? "'" . (int) $classId . "'" : 'NULL';

	if ($studentId !== null && (int) $studentId > 0) {
		$studentSql = "'" . (int) $studentId . "'";
		$mydb->setQuery("INSERT INTO tblnotification (StudentID, ClassID, Type, Title, Message, Link, EntityType, EntityID)
			VALUES ({$studentSql}, {$classIdSql}, '{$type}', '{$title}', '{$message}', '{$link}', '{$entityType}', '{$entityId}')");
		$mydb->executeQuery();
		return;
	}

	if ($classId !== null && (int) $classId > 0) {
		$mydb->setQuery("SELECT StudentID FROM tblclassroommember WHERE ClassID = '" . (int) $classId . "'");
		$members = $mydb->loadResultList();
		foreach ($members as $member) {
			$sid = (int) $member->StudentID;
			$mydb->setQuery("INSERT INTO tblnotification (StudentID, ClassID, Type, Title, Message, Link, EntityType, EntityID)
				VALUES ('{$sid}', '" . (int) $classId . "', '{$type}', '{$title}', '{$message}', '{$link}', '{$entityType}', '{$entityId}')");
			$mydb->executeQuery();
		}
		return;
	}

	$mydb->setQuery("INSERT INTO tblnotification (StudentID, ClassID, Type, Title, Message, Link, EntityType, EntityID)
		VALUES (NULL, {$classIdSql}, '{$type}', '{$title}', '{$message}', '{$link}', '{$entityType}', '{$entityId}')");
	$mydb->executeQuery();
}

function mark_platform_notification_read($studentId, $notificationId) {
	global $mydb;
	$studentId = (int) $studentId;
	$notificationId = (int) $notificationId;
	if ($studentId <= 0 || $notificationId <= 0) {
		return false;
	}
	ensure_platform_tables();
	$mydb->setQuery("INSERT IGNORE INTO tblnotification_read (StudentID, NotificationID) VALUES ('{$studentId}', '{$notificationId}')");
	return $mydb->executeQuery();
}

function get_platform_notifications($studentId, $limit = 10) {
	global $mydb;
	$studentId = (int) $studentId;
	ensure_platform_tables();

	$mydb->setQuery("SELECT n.*, c.ClassCode, c.ClassName
		FROM tblnotification n
		LEFT JOIN tblclassroom c ON n.ClassID = c.ClassID
		WHERE (n.StudentID IS NULL OR n.StudentID = '{$studentId}')
		AND n.NotificationID NOT IN (
			SELECT nr.NotificationID FROM tblnotification_read nr WHERE nr.StudentID = '{$studentId}'
		)
		ORDER BY n.CreatedAt DESC
		LIMIT " . (int) $limit);
	return $mydb->loadResultList();
}

function upload_platform_file($fileKey, $subdir = 'uploads') {
	if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
		return null;
	}
	$dir = SITE_ROOT . DS . 'files' . DS . $subdir;
	if (!is_dir($dir)) {
		mkdir($dir, 0755, true);
	}
	$name = basename($_FILES[$fileKey]['name']);
	$safe = preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
	$target = $dir . DS . time() . '_' . $safe;
	if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $target)) {
		return 'files/' . $subdir . '/' . basename($target);
	}
	return null;
}

function form_field_types() {
	return array(
		'text' => 'Short Answer',
		'textarea' => 'Paragraph',
		'radio' => 'Multiple Choice',
		'checkbox' => 'Checkbox',
		'select' => 'Dropdown',
		'file' => 'File Upload',
		'number' => 'Number',
		'email' => 'Email',
		'date' => 'Date'
	);
}

ensure_platform_tables();
