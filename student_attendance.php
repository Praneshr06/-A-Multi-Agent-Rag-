<?php
require_once("include/initialize.php");

if(!isset($_SESSION['StudentID'])){
	redirect("login.php");
}

require_once("include/platform.php");
ensure_platform_tables();

$studentId = (int) $_SESSION['StudentID'];
$academicYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$term = isset($_GET['term']) ? $_GET['term'] : '1';

global $mydb;

// Get attendance summary
$mydb->setQuery("SELECT * FROM tblattendance_summary WHERE StudentID = '{$studentId}' AND AcademicYear = '{$academicYear}' AND Term = '{$term}' LIMIT 1");
$attendance = $mydb->loadSingleResult();

// Get detailed attendance records
$mydb->setQuery("SELECT a.*, c.ClassName 
	FROM tblattendance a 
	LEFT JOIN tblclassroom c ON a.ClassID = c.ClassID 
	WHERE a.StudentID = '{$studentId}' AND YEAR(a.AttendanceDate) = '{$academicYear}' 
	ORDER BY a.AttendanceDate DESC LIMIT 50");
$attendanceDetails = $mydb->loadResultList();
?>

<style>
.attendance-container {
  max-width: 1000px;
  margin: 0 auto;
}

.attendance-header {
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  color: white;
  padding: 30px;
  border-radius: 8px 8px 0 0;
  text-align: center;
}

.attendance-summary {
  background: white;
  padding: 30px;
  text-align: center;
  border-bottom: 1px solid #ddd;
}

.attendance-details {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 0 0 8px 8px;
}

.status-badge {
  display: inline-block;
  padding: 5px 10px;
  border-radius: 15px;
  font-size: 12px;
  font-weight: bold;
}

.status-present { background: #d4edda; color: #155724; }
.status-absent { background: #f8d7da; color: #721c24; }
.status-late { background: #fff3cd; color: #856404; }
.status-excused { background: #cce5ff; color: #004085; }
</style>

<div class="attendance-container">
  <div class="attendance-header">
    <h1 style="margin: 0;"><i class="fa fa-calendar-check-o"></i> My Attendance</h1>
    <p style="margin: 10px 0;">Academic Year: <?php echo $academicYear; ?> - Term <?php echo $term; ?></p>
  </div>

  <div class="attendance-summary">
    <?php if ($attendance) : ?>
      <h2 style="margin: 0 0 10px 0;">Attendance Rate</h2>
      <div style="font-size: 48px; font-weight: bold; color: #f5576c; margin: 20px 0;">
        <?php echo number_format($attendance->AttendancePercentage, 1); ?>%
      </div>
      <div class="row" style="margin-top: 20px;">
        <div class="col-md-3">
          <div style="background: #d4edda; padding: 15px; border-radius: 8px;">
            <h3 style="margin: 0; color: #155724;"><?php echo $attendance->PresentDays; ?></h3>
            <small>Present</small>
          </div>
        </div>
        <div class="col-md-3">
          <div style="background: #f8d7da; padding: 15px; border-radius: 8px;">
            <h3 style="margin: 0; color: #721c24;"><?php echo $attendance->AbsentDays; ?></h3>
            <small>Absent</small>
          </div>
        </div>
        <div class="col-md-3">
          <div style="background: #fff3cd; padding: 15px; border-radius: 8px;">
            <h3 style="margin: 0; color: #856404;"><?php echo $attendance->LateDays; ?></h3>
            <small>Late</small>
          </div>
        </div>
        <div class="col-md-3">
          <div style="background: #cce5ff; padding: 15px; border-radius: 8px;">
            <h3 style="margin: 0; color: #004085;"><?php echo $attendance->ExcusedDays; ?></h3>
            <small>Excused</small>
          </div>
        </div>
      </div>
      <p style="margin-top: 20px; color: #666;">
        Total Days: <?php echo $attendance->TotalDays; ?>
      </p>
    <?php else : ?>
      <div class="alert alert-info" style="margin-bottom: 0;">
        <i class="fa fa-info-circle"></i> No attendance records found for this academic year and term.
      </div>
    <?php endif; ?>
  </div>

  <div class="attendance-details">
    <h3 style="margin: 0 0 20px 0;"><i class="fa fa-list"></i> Recent Attendance Records</h3>
    
    <?php if (count($attendanceDetails) > 0) : ?>
      <table class="table table-striped table-bordered table-hover">
        <thead>
          <tr>
            <th>Date</th>
            <th>Classroom</th>
            <th>Status</th>
            <th>Notes</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($attendanceDetails as $record) : ?>
            <tr>
              <td><?php echo date('M d, Y', strtotime($record->AttendanceDate)); ?></td>
              <td><?php echo !empty($record->ClassName) ? htmlspecialchars($record->ClassName) : '—'; ?></td>
              <td>
                <span class="status-badge status-<?php echo $record->Status; ?>">
                  <?php echo ucfirst($record->Status); ?>
                </span>
              </td>
              <td><?php echo !empty($record->Notes) ? htmlspecialchars($record->Notes) : '—'; ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else : ?>
      <div class="alert alert-info">
        <i class="fa fa-info-circle"></i> No detailed attendance records found.
      </div>
    <?php endif; ?>

    <div style="margin-top: 20px;">
      <a href="index.php?q=hub-sheets" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Hub</a>
    </div>
  </div>
</div>
