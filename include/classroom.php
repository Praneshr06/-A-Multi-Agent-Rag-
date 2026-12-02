<?php
require_once(LIB_PATH . DS . 'database.php');

class Classroom {
	protected static $tblname = 'tblclassroom';

	public static function create($name, $description, $createdBy) {
		global $mydb;
		ensure_platform_tables();

		$name = $mydb->escape_value(trim($name));
		$description = $mydb->escape_value(trim($description));
		$createdBy = (int) $createdBy;
		$code = generate_unique_code();
		$token = generate_invite_token();

		$mydb->setQuery("INSERT INTO tblclassroom (ClassName, ClassCode, InviteToken, Description, CreatedBy)
			VALUES ('{$name}', '{$code}', '{$token}', '{$description}', '{$createdBy}')");
		if ($mydb->executeQuery()) {
			return $mydb->insert_id();
		}
		return false;
	}

	public static function single($classId) {
		global $mydb;
		$classId = (int) $classId;
		$mydb->setQuery("SELECT * FROM tblclassroom WHERE ClassID = '{$classId}' LIMIT 1");
		return $mydb->loadSingleResult();
	}

	public static function by_code($code) {
		global $mydb;
		$code = $mydb->escape_value(strtoupper(trim($code)));
		$mydb->setQuery("SELECT * FROM tblclassroom WHERE ClassCode = '{$code}' AND Status = 'Active' LIMIT 1");
		return $mydb->loadSingleResult();
	}

	public static function by_token($token) {
		global $mydb;
		$token = $mydb->escape_value(trim($token));
		$mydb->setQuery("SELECT * FROM tblclassroom WHERE InviteToken = '{$token}' AND Status = 'Active' LIMIT 1");
		return $mydb->loadSingleResult();
	}

	public static function list_all() {
		global $mydb;
		$mydb->setQuery("SELECT c.*, (SELECT COUNT(*) FROM tblclassroommember m WHERE m.ClassID = c.ClassID) AS MemberCount
			FROM tblclassroom c ORDER BY c.CreatedAt DESC");
		return $mydb->loadResultList();
	}

	public static function student_classes($studentId) {
		global $mydb;
		$studentId = (int) $studentId;
		$mydb->setQuery("SELECT c.* FROM tblclassroom c
			INNER JOIN tblclassroommember m ON c.ClassID = m.ClassID
			WHERE m.StudentID = '{$studentId}' AND c.Status = 'Active'
			ORDER BY c.ClassName ASC");
		return $mydb->loadResultList();
	}

	public static function is_member($classId, $studentId) {
		global $mydb;
		$classId = (int) $classId;
		$studentId = (int) $studentId;
		$mydb->setQuery("SELECT MemberID FROM tblclassroommember WHERE ClassID = '{$classId}' AND StudentID = '{$studentId}' LIMIT 1");
		return (bool) $mydb->loadSingleResult();
	}

	public static function join($classId, $studentId) {
		global $mydb;
		$classId = (int) $classId;
		$studentId = (int) $studentId;
		if (self::is_member($classId, $studentId)) {
			return true;
		}
		$mydb->setQuery("INSERT INTO tblclassroommember (ClassID, StudentID) VALUES ('{$classId}', '{$studentId}')");
		return $mydb->executeQuery();
	}

	public static function members($classId) {
		global $mydb;
		$classId = (int) $classId;
		$mydb->setQuery("SELECT s.*, m.JoinedAt FROM tblclassroommember m
			INNER JOIN tblstudent s ON m.StudentID = s.StudentID
			WHERE m.ClassID = '{$classId}' ORDER BY s.Fname, s.Lname");
		return $mydb->loadResultList();
	}

	public static function regenerate_code($classId) {
		global $mydb;
		$classId = (int) $classId;
		$code = generate_unique_code();
		$mydb->setQuery("UPDATE tblclassroom SET ClassCode = '{$code}' WHERE ClassID = '{$classId}'");
		$mydb->executeQuery();
		return $code;
	}

	public static function invite_link($class) {
		return web_root . 'index.php?q=classroom-join&token=' . urlencode($class->InviteToken);
	}

	public static function add_announcement($classId, $title, $content, $createdBy) {
		global $mydb;
		$classId = (int) $classId;
		$title = $mydb->escape_value(trim($title));
		$content = $mydb->escape_value(trim($content));
		$createdBy = (int) $createdBy;
		$mydb->setQuery("INSERT INTO tblannouncement (ClassID, Title, Content, CreatedBy)
			VALUES ('{$classId}', '{$title}', '{$content}', '{$createdBy}')");
		if ($mydb->executeQuery()) {
			create_notification(
				'announcement',
				'New Announcement',
				$title,
				'index.php?q=classroom&id=' . $classId . '&tab=announcements',
				'announcement',
				$mydb->insert_id(),
				null,
				$classId
			);
			return true;
		}
		return false;
	}

	public static function announcements($classId) {
		global $mydb;
		$classId = (int) $classId;
		$mydb->setQuery("SELECT * FROM tblannouncement WHERE ClassID = '{$classId}' ORDER BY CreatedAt DESC");
		return $mydb->loadResultList();
	}

	public static function add_classwork($data) {
		global $mydb;
		ensure_platform_tables();
		$classId = (int) $data['ClassID'];
		$title = $mydb->escape_value(trim($data['Title']));
		$description = $mydb->escape_value(trim($data['Description']));
		$workType = $mydb->escape_value($data['WorkType']);
		$dueDate = !empty($data['DueDate']) ? "'" . $mydb->escape_value($data['DueDate']) . "'" : 'NULL';
		$maxMarks = isset($data['MaxMarks']) ? (float) $data['MaxMarks'] : 100;
		$attachment = isset($data['AttachmentPath']) ? "'" . $mydb->escape_value($data['AttachmentPath']) . "'" : 'NULL';
		$createdBy = (int) $data['CreatedBy'];

		$mydb->setQuery("INSERT INTO tblclasswork (ClassID, Title, Description, WorkType, DueDate, MaxMarks, AttachmentPath, CreatedBy)
			VALUES ('{$classId}', '{$title}', '{$description}', '{$workType}', {$dueDate}, '{$maxMarks}', {$attachment}, '{$createdBy}')");
		if ($mydb->executeQuery()) {
			$workId = $mydb->insert_id();
			$typeLabel = ucfirst($workType);
			create_notification(
				'assignment',
				'New ' . $typeLabel,
				$title,
				'index.php?q=classroom&id=' . $classId . '&tab=classwork',
				'classwork',
				$workId,
				null,
				$classId
			);
			return $workId;
		}
		return false;
	}

	public static function classwork_list($classId) {
		global $mydb;
		$classId = (int) $classId;
		$mydb->setQuery("SELECT * FROM tblclasswork WHERE ClassID = '{$classId}' ORDER BY CreatedAt DESC");
		return $mydb->loadResultList();
	}

	public static function single_classwork($workId) {
		global $mydb;
		$workId = (int) $workId;
		$mydb->setQuery("SELECT * FROM tblclasswork WHERE ClassworkID = '{$workId}' LIMIT 1");
		return $mydb->loadSingleResult();
	}

	public static function submit_classwork($workId, $studentId, $content, $filePath = null) {
		global $mydb;
		$workId = (int) $workId;
		$studentId = (int) $studentId;
		$content = $mydb->escape_value(trim($content));
		$fileSql = $filePath ? "'" . $mydb->escape_value($filePath) . "'" : 'NULL';

		$mydb->setQuery("SELECT SubmissionID FROM tblclassworksubmission WHERE ClassworkID = '{$workId}' AND StudentID = '{$studentId}' LIMIT 1");
		if ($mydb->loadSingleResult()) {
			return false;
		}

		$mydb->setQuery("INSERT INTO tblclassworksubmission (ClassworkID, StudentID, Content, FilePath)
			VALUES ('{$workId}', '{$studentId}', '{$content}', {$fileSql})");
		return $mydb->executeQuery();
	}

	public static function submissions($workId) {
		global $mydb;
		$workId = (int) $workId;
		$mydb->setQuery("SELECT sub.*, s.Fname, s.Lname, s.RegisterNo, s.STUDUSERNAME
			FROM tblclassworksubmission sub
			INNER JOIN tblstudent s ON sub.StudentID = s.StudentID
			WHERE sub.ClassworkID = '{$workId}'
			ORDER BY sub.SubmittedAt DESC");
		return $mydb->loadResultList();
	}

	public static function grade_submission($submissionId, $marks, $feedback) {
		global $mydb;
		$submissionId = (int) $submissionId;
		$marks = (float) $marks;
		$feedback = $mydb->escape_value(trim($feedback));

		$mydb->setQuery("SELECT sub.*, cw.ClassID, cw.Title, cw.MaxMarks
			FROM tblclassworksubmission sub
			INNER JOIN tblclasswork cw ON sub.ClassworkID = cw.ClassworkID
			WHERE sub.SubmissionID = '{$submissionId}' LIMIT 1");
		$submission = $mydb->loadSingleResult();
		if (!$submission) {
			return false;
		}

		$mydb->setQuery("UPDATE tblclassworksubmission
			SET Marks = '{$marks}', Feedback = '{$feedback}', Status = 'graded', GradedAt = NOW()
			WHERE SubmissionID = '{$submissionId}'");
		if ($mydb->executeQuery()) {
			create_notification(
				'result',
				'Result Published',
				$submission->Title . ' — ' . $marks . '/' . $submission->MaxMarks,
				'index.php?q=classroom&id=' . $submission->ClassID . '&tab=results',
				'submission',
				$submissionId,
				(int) $submission->StudentID,
				(int) $submission->ClassID
			);
			return true;
		}
		return false;
	}

	public static function student_submission($workId, $studentId) {
		global $mydb;
		$workId = (int) $workId;
		$studentId = (int) $studentId;
		$mydb->setQuery("SELECT * FROM tblclassworksubmission
			WHERE ClassworkID = '{$workId}' AND StudentID = '{$studentId}' LIMIT 1");
		return $mydb->loadSingleResult();
	}

	public static function student_results($classId, $studentId) {
		global $mydb;
		$classId = (int) $classId;
		$studentId = (int) $studentId;
		$mydb->setQuery("SELECT cw.Title, cw.WorkType, cw.MaxMarks, sub.Marks, sub.Feedback, sub.Status, sub.GradedAt
			FROM tblclasswork cw
			LEFT JOIN tblclassworksubmission sub ON cw.ClassworkID = sub.ClassworkID AND sub.StudentID = '{$studentId}'
			WHERE cw.ClassID = '{$classId}' AND cw.WorkType IN ('assignment','quiz')
			ORDER BY cw.CreatedAt DESC");
		return $mydb->loadResultList();
	}

	public static function class_grades($classId) {
		global $mydb;
		$classId = (int) $classId;
		$mydb->setQuery("SELECT sub.*, cw.Title, cw.WorkType, cw.MaxMarks, s.Fname, s.Lname, s.RegisterNo
			FROM tblclassworksubmission sub
			INNER JOIN tblclasswork cw ON sub.ClassworkID = cw.ClassworkID
			INNER JOIN tblstudent s ON sub.StudentID = s.StudentID
			WHERE cw.ClassID = '{$classId}' AND cw.WorkType IN ('assignment','quiz')
			ORDER BY sub.SubmittedAt DESC");
		return $mydb->loadResultList();
	}

	public static function work_type_label($type) {
		$labels = array(
			'assignment' => 'Assignment',
			'quiz' => 'Quiz',
			'material' => 'Study Material'
		);
		return isset($labels[$type]) ? $labels[$type] : ucfirst($type);
	}

	public static function add_lesson($classId, $chapter, $title, $fileLocation, $category, $createdBy) {
		global $mydb;
		ensure_lesson_classroom_code();
		$classId = (int) $classId;
		$chapter = $mydb->escape_value(trim($chapter));
		$title = $mydb->escape_value(trim($title));
		$fileLocation = $mydb->escape_value(trim($fileLocation));
		$category = $mydb->escape_value(trim($category));
		$createdBy = (int) $createdBy;

		$mydb->setQuery("INSERT INTO tbllesson (LessonChapter, LessonTitle, FileLocation, Category, ClassID)
			VALUES ('{$chapter}', '{$title}', '{$fileLocation}', '{$category}', '{$classId}')");
		if ($mydb->executeQuery()) {
			$lessonId = $mydb->insert_id();
			create_notification(
				'lesson',
				'New Lesson Posted',
				$title,
				'index.php?q=classroom&id=' . $classId . '&tab=lessons',
				'lesson',
				$lessonId,
				null,
				$classId
			);
			return $lessonId;
		}
		return false;
	}

	public static function lessons($classId) {
		global $mydb;
		ensure_lesson_classroom_code();
		$classId = (int) $classId;
		$mydb->setQuery("SELECT * FROM tbllesson WHERE ClassID = '{$classId}' ORDER BY LessonID DESC");
		return $mydb->loadResultList();
	}

	public static function delete($classId) {
		global $mydb;
		$classId = (int) $classId;
		$mydb->setQuery("DELETE FROM tblclassworksubmission WHERE ClassworkID IN (SELECT ClassworkID FROM tblclasswork WHERE ClassID = '{$classId}')");
		$mydb->executeQuery();
		$mydb->setQuery("DELETE FROM tblclasswork WHERE ClassID = '{$classId}'");
		$mydb->executeQuery();
		$mydb->setQuery("DELETE FROM tblannouncement WHERE ClassID = '{$classId}'");
		$mydb->executeQuery();
		$mydb->setQuery("DELETE FROM tblclassroommember WHERE ClassID = '{$classId}'");
		$mydb->executeQuery();
		$mydb->setQuery("DELETE FROM tblclassroom WHERE ClassID = '{$classId}' LIMIT 1");
		return $mydb->executeQuery();
	}
}
