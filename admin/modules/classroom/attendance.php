<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

ensure_platform_tables();

$classId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

if (!isset($content)) {
	redirect("route.php?view=attendance&id=" . $classId . "&date=" . urlencode($date));
}

if ($classId <= 0) {
	redirect(web_root . "admin/modules/classroom/route.php");
}

$class = Classroom::single($classId);
if (!$class) {
	message("Classroom not found.", "error");
	redirect(web_root . "admin/modules/classroom/route.php");
}

$members = Classroom::members($classId);

// If no members, try to auto-enroll students for testing
if (count($members) == 0) {
	global $mydb;
	// Get all students
	$mydb->setQuery("SELECT StudentID FROM tblstudent");
	$allStudents = $mydb->loadResultList();
	
	// Enroll all students in this classroom
	foreach ($allStudents as $student) {
		Classroom::join($classId, $student->StudentID);
	}
	
	// Reload members
	$members = Classroom::members($classId);
}

// Handle attendance submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_attendance'])) {
	global $mydb;
	$attendanceDate = $mydb->escape_value($_POST['attendance_date']);
	
	foreach ($members as $member) {
		$status = isset($_POST['status_' . $member->StudentID]) ? $mydb->escape_value($_POST['status_' . $member->StudentID]) : 'present';
		$notes = isset($_POST['notes_' . $member->StudentID]) ? $mydb->escape_value($_POST['notes_' . $member->StudentID]) : '';
		
		// Check if attendance already exists
		$mydb->setQuery("SELECT AttendanceID FROM tblattendance WHERE ClassID = '{$classId}' AND StudentID = '{$member->StudentID}' AND AttendanceDate = '{$attendanceDate}' LIMIT 1");
		$existing = $mydb->loadSingleResult();
		
		if ($existing) {
			// Update existing record
			$mydb->setQuery("UPDATE tblattendance SET Status = '{$status}', Notes = '{$notes}', MarkedBy = '{$_SESSION['USERID']}' WHERE AttendanceID = '{$existing->AttendanceID}'");
			$mydb->executeQuery();
		} else {
			// Insert new record
			$mydb->setQuery("INSERT INTO tblattendance (ClassID, StudentID, AttendanceDate, Status, Notes, MarkedBy) VALUES ('{$classId}', '{$member->StudentID}', '{$attendanceDate}', '{$status}', '{$notes}', '{$_SESSION['USERID']}')");
			$mydb->executeQuery();
		}
	}
	
	message("Attendance saved successfully!", "success");
	redirect("route.php?view=attendance&id=" . $classId . "&date=" . $attendanceDate);
}

// Get existing attendance for the selected date
$attendance = array();
global $mydb;
$mydb->setQuery("SELECT * FROM tblattendance WHERE ClassID = '{$classId}' AND AttendanceDate = '{$date}'");
$attendanceRecords = $mydb->loadResultList();
foreach ($attendanceRecords as $record) {
	$attendance[$record->StudentID] = $record;
}

// Calculate attendance statistics for the selected date
$mydb->setQuery("SELECT Status, COUNT(*) as count FROM tblattendance WHERE ClassID = '{$classId}' AND AttendanceDate = '{$date}' GROUP BY Status");
$stats = $mydb->loadResultList();
$statArray = array();
foreach ($stats as $stat) {
	$statArray[$stat->Status] = $stat->count;
}
?>

<style>
  .attendance-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 25px 30px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
  }
  
  .attendance-header h1 {
    margin: 0 0 10px 0;
    font-size: 28px;
    font-weight: 700;
  }
  
  .attendance-header .breadcrumb {
    background: rgba(255, 255, 255, 0.1);
    margin: 0;
    padding: 8px 15px;
    border-radius: 6px;
  }
  
  .attendance-header .breadcrumb li a {
    color: rgba(255, 255, 255, 0.9);
  }
  
  .attendance-header .breadcrumb li.active {
    color: white;
  }
  
  .classroom-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
  }
  
  .classroom-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
  }
  
  .classroom-details h3 {
    margin: 0 0 8px 0;
    font-size: 22px;
    color: #2c3e50;
    font-weight: 700;
  }
  
  .classroom-details p {
    margin: 0;
    color: #6c757d;
    font-size: 14px;
  }
  
  .classroom-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: white;
  }
  
  .date-selector {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
  }
  
  .date-selector .form-group {
    margin: 0;
    display: flex;
    align-items: center;
    gap: 15px;
  }
  
  .date-selector label {
    margin: 0;
    font-weight: 600;
    color: #495057;
    min-width: 100px;
  }
  
  .date-selector input[type="date"] {
    padding: 10px 15px;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s;
  }
  
  .date-selector input[type="date"]:focus {
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  }
  
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 25px;
  }
  
  .stat-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
    transition: transform 0.3s, box-shadow 0.3s;
  }
  
  .stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
  }
  
  .stat-card.present {
    border-top: 4px solid #28a745;
  }
  
  .stat-card.absent {
    border-top: 4px solid #ffc107;
  }
  
  .stat-card.late {
    border-top: 4px solid #17a2b8;
  }
  
  .stat-card.excused {
    border-top: 4px solid #dc3545;
  }
  
  .stat-card .stat-number {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 5px;
  }
  
  .stat-card.present .stat-number {
    color: #28a745;
  }
  
  .stat-card.absent .stat-number {
    color: #ffc107;
  }
  
  .stat-card.late .stat-number {
    color: #17a2b8;
  }
  
  .stat-card.excused .stat-number {
    color: #dc3545;
  }
  
  .stat-card .stat-label {
    font-size: 13px;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  
  .attendance-table {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
  }
  
  .attendance-table .table {
    margin: 0;
  }
  
  .attendance-table thead th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 15px;
    border: none;
  }
  
  .attendance-table tbody tr {
    transition: background-color 0.3s;
  }
  
  .attendance-table tbody tr:hover {
    background-color: #f8f9fa;
  }
  
  .attendance-table tbody td {
    padding: 15px;
    vertical-align: middle;
    border-bottom: 1px solid #e9ecef;
  }
  
  .attendance-table tbody tr:last-child td {
    border-bottom: none;
  }
  
  .student-name {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 4px;
  }
  
  .student-username {
    font-size: 12px;
    color: #6c757d;
  }
  
  .status-select {
    padding: 8px 12px;
    border: 2px solid #dee2e6;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.3s;
    background: white;
  }
  
  .status-select:focus {
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  }
  
  .notes-input {
    padding: 8px 12px;
    border: 2px solid #dee2e6;
    border-radius: 6px;
    font-size: 13px;
    transition: all 0.3s;
  }
  
  .notes-input:focus {
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  }
  
  .action-buttons {
    display: flex;
    gap: 15px;
    margin-top: 25px;
  }
  
  .btn-save {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
    padding: 12px 30px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s;
  }
  
  .btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
  }
  
  .btn-back {
    background: #6c757d;
    border: none;
    padding: 12px 25px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s;
  }
  
  .btn-back:hover {
    background: #5a6268;
  }
  
  .empty-state {
    text-align: center;
    padding: 60px 20px;
  }
  
  .empty-state i {
    font-size: 48px;
    color: #6c757d;
    margin-bottom: 20px;
  }
  
  .empty-state h4 {
    color: #2c3e50;
    margin-bottom: 10px;
  }
  
  .empty-state p {
    color: #6c757d;
    margin: 0;
  }
</style>

<div class="attendance-header">
  <h1><i class="fa fa-calendar-check-o" style="margin-right: 15px;"></i> Track Attendance</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="route.php">Classrooms</a></li>
    <li><a href="route.php?view=lessons&id=<?php echo $classId; ?>"><?php echo htmlspecialchars($class->ClassName); ?></a></li>
    <li class="active">Attendance</li>
  </ol>
</div>

<div class="classroom-card">
  <div class="classroom-info">
    <div class="classroom-details">
      <h3><?php echo htmlspecialchars($class->ClassName); ?></h3>
      <p><strong>Class Code:</strong> <?php echo htmlspecialchars($class->ClassCode); ?> | <strong>Members:</strong> <?php echo count($members); ?></p>
    </div>
    <div class="classroom-icon">
      <i class="fa fa-graduation-cap"></i>
    </div>
  </div>

  <form method="GET" action="" class="date-selector">
    <input type="hidden" name="view" value="attendance">
    <input type="hidden" name="id" value="<?php echo $classId; ?>">
    <div class="form-group">
      <label for="attendance_date"><i class="fa fa-calendar" style="margin-right: 8px;"></i> Select Date:</label>
      <input type="date" id="attendance_date" name="date" value="<?php echo htmlspecialchars($date); ?>" required>
      <button type="submit" class="btn btn-primary" style="padding: 10px 20px; border-radius: 8px; font-weight: 600;">
        <i class="fa fa-search" style="margin-right: 8px;"></i> Load Attendance
      </button>
    </div>
  </form>

  <div class="stats-grid">
    <div class="stat-card present">
      <div class="stat-number"><?php echo isset($statArray['present']) ? $statArray['present'] : 0; ?></div>
      <div class="stat-label">Present</div>
    </div>
    <div class="stat-card absent">
      <div class="stat-number"><?php echo isset($statArray['absent']) ? $statArray['absent'] : 0; ?></div>
      <div class="stat-label">Absent</div>
    </div>
    <div class="stat-card late">
      <div class="stat-number"><?php echo isset($statArray['late']) ? $statArray['late'] : 0; ?></div>
      <div class="stat-label">Late</div>
    </div>
    <div class="stat-card excused">
      <div class="stat-number"><?php echo isset($statArray['excused']) ? $statArray['excused'] : 0; ?></div>
      <div class="stat-label">Excused</div>
    </div>
  </div>

  <form method="POST" action="">
    <input type="hidden" name="attendance_date" value="<?php echo htmlspecialchars($date); ?>">
    <input type="hidden" name="save_attendance" value="1">
    
    <div class="attendance-table">
      <table class="table">
        <thead>
          <tr>
            <th width="5%">#</th>
            <th width="25%">Student Name</th>
            <th width="15%">Register No</th>
            <th width="15%">Status</th>
            <th width="30%">Notes</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($members) > 0) : ?>
            <?php foreach ($members as $index => $member) : ?>
              <?php 
                $existingAttendance = isset($attendance[$member->StudentID]) ? $attendance[$member->StudentID] : null;
                $currentStatus = $existingAttendance ? $existingAttendance->Status : 'present';
                $currentNotes = $existingAttendance ? $existingAttendance->Notes : '';
              ?>
              <tr>
                <td align="center" style="font-weight: 600; color: #6c757d;"><?php echo $index + 1; ?></td>
                <td>
                  <div class="student-name"><?php echo htmlspecialchars($member->Fname . ' ' . $member->Lname); ?></div>
                  <div class="student-username">@<?php echo htmlspecialchars($member->STUDUSERNAME); ?></div>
                </td>
                <td style="color: #495057;"><?php echo htmlspecialchars(!empty($member->RegisterNo) ? $member->RegisterNo : '—'); ?></td>
                <td>
                  <select name="status_<?php echo $member->StudentID; ?>" class="status-select" onchange="updateRowColor(this)">
                    <option value="present" <?php echo $currentStatus == 'present' ? 'selected' : ''; ?>>Present</option>
                    <option value="absent" <?php echo $currentStatus == 'absent' ? 'selected' : ''; ?>>Absent</option>
                    <option value="late" <?php echo $currentStatus == 'late' ? 'selected' : ''; ?>>Late</option>
                    <option value="excused" <?php echo $currentStatus == 'excused' ? 'selected' : ''; ?>>Excused</option>
                  </select>
                </td>
                <td>
                  <input type="text" name="notes_<?php echo $member->StudentID; ?>" class="notes-input" placeholder="Optional notes..." value="<?php echo htmlspecialchars($currentNotes); ?>">
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else : ?>
            <tr>
              <td colspan="5">
                <div class="empty-state">
                  <i class="fa fa-users"></i>
                  <h4>No Students Enrolled</h4>
                  <p>Students need to join this classroom before attendance can be taken.</p>
                </div>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="action-buttons">
      <?php if (count($members) > 0) : ?>
        <button type="submit" class="btn btn-save"><i class="fa fa-save" style="margin-right: 8px;"></i> Save Attendance</button>
      <?php endif; ?>
      <a href="route.php?view=lessons&id=<?php echo $classId; ?>" class="btn btn-back"><i class="fa fa-arrow-left" style="margin-right: 8px;"></i> Back to Classroom</a>
    </div>
  </form>
</div>

<script>
function updateRowColor(select) {
  var row = select.closest('tr');
  var status = select.value;
  
  row.style.backgroundColor = '';
  if (status === 'absent') {
    row.style.backgroundColor = '#fee2e2';
  } else if (status === 'late') {
    row.style.backgroundColor = '#fef3c7';
  } else if (status === 'excused') {
    row.style.backgroundColor = '#e0f2fe';
  }
}

// Initialize row colors on page load
document.addEventListener('DOMContentLoaded', function() {
  var selects = document.querySelectorAll('select[name^="status_"]');
  selects.forEach(function(select) {
    updateRowColor(select);
  });
});
</script>
