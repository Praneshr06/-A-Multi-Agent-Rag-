<?php
	function strip_zeros_from_date($marked_string="") {
		//first remove the marked zeros
		$no_zeros = str_replace('*0','',$marked_string);
		$cleaned_string = str_replace('*0','',$no_zeros);
		return $cleaned_string;
	}
	function redirect_to($location = NULL) {
		if($location != NULL){
			header("Location: {$location}");
			exit;
		}
	}
	function redirect($location=Null){
		if($location!=Null){
			echo "<script>
					window.location='{$location}'
				</script>";	
		}else{
			echo 'error location';
		}
		 
	}
	function output_message($message="") {
	
		if(!empty($message)){
		return "<p class=\"message\">{$message}</p>";
		}else{
			return "";
		}
	}
	function date_toText($datetime=""){
		$nicetime = strtotime($datetime);
		return strftime("%B %d, %Y at %I:%M %p", $nicetime);	
					
	}
	spl_autoload_register(function ($class_name) {
		$class_name = strtolower($class_name);
		$path = LIB_PATH . DS . "{$class_name}.php";
		if (file_exists($path)) {
			require_once($path);
		} else {
			die("The file {$class_name}.php could not be found.");
		}
	});

	function currentpage_public(){
		$this_page = $_SERVER['SCRIPT_NAME']; // will return /path/to/file.php
	    $bits = explode('/',$this_page);
	    $this_page = $bits[count($bits)-1]; // will return file.php, with parameters if case, like file.php?id=2
	    $this_script = $bits[0]; // will return file.php, no parameters*/
		 return $bits[2];
	  
	}

	function currentpage_admin(){
		$this_page = $_SERVER['SCRIPT_NAME']; // will return /path/to/file.php
	    $bits = explode('/',$this_page);
	    $this_page = $bits[count($bits)-1]; // will return file.php, with parameters if case, like file.php?id=2
	    $this_script = $bits[0]; // will return file.php, no parameters*/
		 return $bits[4];
	  
	}
  // echo "string " .currentpage_admin()."<br/>";

	function curPageName() {
 return substr($_SERVER['REQUEST_URI'], 21, strrpos($_SERVER['REQUEST_URI'], '/')-24);
}

  // echo "The current page name is ".curPageName();
	 
		function dateFormat($date="",$format=""){
		return date_format(date_create($date),$format);
	}

	function ensure_calls_table() {
		global $mydb;
		$mydb->setQuery("CREATE TABLE IF NOT EXISTS `calls` (
		  `id` int(11) NOT NULL AUTO_INCREMENT,
		  `user_id` int(11) NOT NULL,
		  `student_id` int(11) DEFAULT NULL,
		  `description` text NOT NULL,
		  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`id`),
		  KEY `student_id` (`student_id`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
		$mydb->executeQuery();

		$mydb->setQuery("SHOW COLUMNS FROM `calls` LIKE 'student_id'");
		if (!$mydb->loadSingleResult()) {
			$mydb->setQuery("ALTER TABLE `calls` ADD COLUMN `student_id` int(11) DEFAULT NULL AFTER `user_id`");
			$mydb->executeQuery();
		}
	}

	function get_student_calls($studentId, $limit = 0) {
		global $mydb;
		ensure_calls_table();
		$studentId = (int) $studentId;
		$sql = "SELECT c.description, c.created_at, c.student_id
			FROM calls c
			WHERE c.student_id IS NULL OR c.student_id = '{$studentId}'
			ORDER BY c.created_at DESC";
		if ($limit > 0) {
			$sql .= " LIMIT " . (int) $limit;
		}
		$mydb->setQuery($sql);
		return $mydb->loadResultList();
	}

	function ensure_sheet_tables() {
		global $mydb;
		$mydb->setQuery("CREATE TABLE IF NOT EXISTS `tblattendance` (
		  `AttendanceID` int(11) NOT NULL AUTO_INCREMENT,
		  `StudentID` int(11) NOT NULL,
		  `AttendanceDate` date NOT NULL,
		  `Status` varchar(20) NOT NULL DEFAULT 'Present',
		  `Remarks` varchar(255) DEFAULT NULL,
		  PRIMARY KEY (`AttendanceID`),
		  KEY `StudentID` (`StudentID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
		$mydb->executeQuery();

		$mydb->setQuery("CREATE TABLE IF NOT EXISTS `tbltimetable` (
		  `TimetableID` int(11) NOT NULL AUTO_INCREMENT,
		  `DayOfWeek` varchar(20) NOT NULL,
		  `StartTime` time NOT NULL,
		  `EndTime` time NOT NULL,
		  `Subject` varchar(255) NOT NULL,
		  `Room` varchar(100) DEFAULT NULL,
		  PRIMARY KEY (`TimetableID`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
		$mydb->executeQuery();
	}

	function ensure_student_profile_columns() {
		global $mydb;
		$columns = array(
			'RegisterNo' => "ALTER TABLE `tblstudent` ADD COLUMN `RegisterNo` varchar(30) DEFAULT NULL AFTER `Lname`",
			'Department' => "ALTER TABLE `tblstudent` ADD COLUMN `Department` varchar(100) DEFAULT NULL AFTER `RegisterNo`",
			'YearLevel' => "ALTER TABLE `tblstudent` ADD COLUMN `YearLevel` varchar(50) DEFAULT NULL AFTER `Department`",
			'CanCreateForm' => "ALTER TABLE `tblstudent` ADD COLUMN `CanCreateForm` tinyint(1) NOT NULL DEFAULT 0 AFTER `STUDPASS`",
			'CanCreateSheet' => "ALTER TABLE `tblstudent` ADD COLUMN `CanCreateSheet` tinyint(1) NOT NULL DEFAULT 0 AFTER `CanCreateForm`"
		);

		foreach ($columns as $column => $sql) {
			$mydb->setQuery("SHOW COLUMNS FROM `tblstudent` LIKE '{$column}'");
			if (!$mydb->loadSingleResult()) {
				$mydb->setQuery($sql);
				$mydb->executeQuery();
			}
		}
	}

	function can_student_create_form($studentId) {
		global $mydb;
		$studentId = (int)$studentId;
		if ($studentId <= 0) return false;
		ensure_student_profile_columns();
		$mydb->setQuery("SELECT CanCreateForm FROM `tblstudent` WHERE `StudentID` = {$studentId} LIMIT 1");
		$row = $mydb->loadSingleResult();
		return ($row && (int)$row->CanCreateForm === 1);
	}

	function can_student_create_sheet($studentId) {
		global $mydb;
		$studentId = (int)$studentId;
		if ($studentId <= 0) return false;
		ensure_student_profile_columns();
		$mydb->setQuery("SELECT CanCreateSheet FROM `tblstudent` WHERE `StudentID` = {$studentId} LIMIT 1");
		$row = $mydb->loadSingleResult();
		return ($row && (int)$row->CanCreateSheet === 1);
	}

	function ensure_lesson_classroom_code() {
		global $mydb;
		$mydb->setQuery("SHOW COLUMNS FROM `tbllesson` LIKE 'ClassroomCode'");
		if (!$mydb->loadSingleResult()) {
			$mydb->setQuery("ALTER TABLE `tbllesson` ADD COLUMN `ClassroomCode` varchar(10) DEFAULT NULL AFTER `Category`");
			$mydb->executeQuery();
		}
		$mydb->setQuery("SHOW COLUMNS FROM `tbllesson` LIKE 'ClassID'");
		if (!$mydb->loadSingleResult()) {
			$mydb->setQuery("ALTER TABLE `tbllesson` ADD COLUMN `ClassID` int(11) DEFAULT NULL AFTER `ClassroomCode`");
			$mydb->executeQuery();
		}
	}

	function generate_lesson_classroom_code() {
		global $mydb;
		ensure_lesson_classroom_code();
		$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
		do {
			$code = '';
			for ($i = 0; $i < 6; $i++) {
				$code .= $chars[random_int(0, strlen($chars) - 1)];
			}
			$mydb->setQuery("SELECT LessonID FROM tbllesson WHERE ClassroomCode = '{$code}' LIMIT 1");
			$exists = $mydb->loadSingleResult();
		} while ($exists);
		return $code;
	}

	function get_logged_in_student() {
		global $mydb;
		if (!isset($_SESSION['StudentID'])) {
			return null;
		}
		ensure_student_profile_columns();
		$id = (int) $_SESSION['StudentID'];
		$mydb->setQuery("SELECT * FROM tblstudent WHERE StudentID = '{$id}' LIMIT 1");
		return $mydb->loadSingleResult();
	}

	function get_student_display_profile() {
		$student = get_logged_in_student();
		$firstName = isset($_SESSION['Fname']) ? $_SESSION['Fname'] : 'Student';
		$fullName = $student ? trim($student->Fname . ' ' . $student->Lname) : $firstName;
		$registerNo = ($student && !empty($student->RegisterNo)) ? $student->RegisterNo : '—';
		$department = ($student && !empty($student->Department)) ? $student->Department : '—';
		$yearLevel = ($student && !empty($student->YearLevel)) ? $student->YearLevel : '—';

		return (object) array(
			'firstName' => $firstName,
			'fullName' => $fullName,
			'registerNo' => $registerNo,
			'department' => $department,
			'yearLevel' => $yearLevel
		);
	}

	function ensure_notification_reads_table() {
		global $mydb;
		$mydb->setQuery("CREATE TABLE IF NOT EXISTS `notification_reads` (
		  `id` int(11) NOT NULL AUTO_INCREMENT,
		  `student_id` int(11) NOT NULL,
		  `call_id` int(11) NOT NULL,
		  `read_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		  PRIMARY KEY (`id`),
		  UNIQUE KEY `student_call` (`student_id`, `call_id`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
		$mydb->executeQuery();
	}

	function mark_notification_read($studentId, $callId) {
		global $mydb;
		$studentId = (int) $studentId;
		$callId = (int) $callId;
		if ($studentId <= 0 || $callId <= 0) {
			return false;
		}
		if ($callId >= 1000000) {
			return mark_platform_notification_read($studentId, $callId - 1000000);
		}
		ensure_notification_reads_table();
		$mydb->setQuery("INSERT IGNORE INTO notification_reads (student_id, call_id) VALUES ('{$studentId}', '{$callId}')");
		return $mydb->executeQuery();
	}

	function get_student_notifications($studentId, $limit = 5) {
		global $mydb;
		$studentId = (int) $studentId;
		$items = array();

		ensure_platform_tables();
		$platformItems = get_platform_notifications($studentId, $limit);
		foreach ($platformItems as $notif) {
			$msg = $notif->Title . ': ' . $notif->Message;
			if (!empty($notif->ClassCode)) {
				$msg .= ' (' . $notif->ClassCode . ')';
			}
			$items[] = (object) array(
				'id' => 1000000 + (int) $notif->NotificationID,
				'type' => $notif->Type,
				'message' => $msg,
				'link' => $notif->Link ? $notif->Link : '#',
				'created_at' => $notif->CreatedAt,
				'class_code' => isset($notif->ClassCode) ? $notif->ClassCode : '',
				'class_id' => isset($notif->ClassID) ? (int)$notif->ClassID : 0
			);
		}

		if (count($items) >= $limit) {
			return array_slice($items, 0, $limit);
		}

		ensure_calls_table();
		ensure_notification_reads_table();
		$remaining = $limit - count($items);
		$mydb->setQuery("SELECT c.id, c.description, c.created_at, c.student_id, c.title, cl.ClassCode
			FROM calls c
			LEFT JOIN tblclassroom cl ON c.class_id = cl.ClassID
			WHERE (c.student_id IS NULL OR c.student_id = '{$studentId}')
			AND c.id NOT IN (
				SELECT nr.call_id FROM notification_reads nr WHERE nr.student_id = '{$studentId}'
			)
			ORDER BY c.created_at DESC
			LIMIT " . (int) $remaining);
		$calls = $mydb->loadResultList();
		foreach ($calls as $call) {
			$msg = !empty($call->title) ? $call->title : ($call->student_id ? 'New private meeting link for you' : 'New class meeting available');
			if (!empty($call->ClassCode)) {
				$msg .= ' (' . $call->ClassCode . ')';
			}
			$items[] = (object) array(
				'id' => $call->id,
				'type' => $call->student_id ? 'meeting' : 'meeting',
				'message' => $msg,
				'link' => $call->description,
				'created_at' => $call->created_at
			);
		}

		return $items;
	}
		
?>