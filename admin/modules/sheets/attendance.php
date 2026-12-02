<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

if (!isset($content)) {
	$queryString = http_build_query($_GET);
	redirect("route.php?view=attendance" . ($queryString ? "&" . $queryString : ""));
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$academicYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$term = isset($_GET['term']) ? $_GET['term'] : '1';
$classId = isset($_GET['class_id']) ? (int) $_GET['class_id'] : 0;

global $mydb;
$classrooms = Classroom::list_all();

// Build query
$whereClauses = ["a.AcademicYear = '{$academicYear}'", "a.Term = '{$term}'"];
if ($classId > 0) $whereClauses[] = "a.ClassID = '{$classId}'";

$where = implode(' AND ', $whereClauses);
$mydb->setQuery("SELECT a.*, s.Fname, s.Lname, s.STUDUSERNAME, c.ClassName 
	FROM tblattendance_summary a 
	INNER JOIN tblstudent s ON a.StudentID = s.StudentID 
	LEFT JOIN tblclassroom c ON a.ClassID = c.ClassID 
	WHERE {$where} 
	ORDER BY c.ClassName, a.AttendancePercentage DESC");
$attendance = $mydb->loadResultList();
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
  <div>
    <h1><i class="fa fa-calendar-check-o"></i> Attendance Summary</h1>
    <ol class="breadcrumb" style="margin-bottom: 0;">
      <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
      <li><a href="route.php">Sheets</a></li>
      <li class="active">Attendance</li>
    </ol>
  </div>
  <div>
    <a href="route.php" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Sheets</a>
  </div>
</div>

<div class="content-card" style="margin-bottom: 24px;">
  <form method="GET" action="" style="margin-bottom: 20px;">
    <input type="hidden" name="view" value="attendance">
    <div class="row">
      <div class="col-md-4">
        <select name="class_id" class="form-control">
          <option value="">All Classrooms</option>
          <?php foreach ($classrooms as $class) : ?>
            <option value="<?php echo $class->ClassID; ?>" <?php echo $classId == $class->ClassID ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($class->ClassName); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <input type="text" name="year" class="form-control" value="<?php echo $academicYear; ?>" placeholder="Year">
      </div>
      <div class="col-md-3">
        <select name="term" class="form-control">
          <option value="1" <?php echo $term == '1' ? 'selected' : ''; ?>>Term 1</option>
          <option value="2" <?php echo $term == '2' ? 'selected' : ''; ?>>Term 2</option>
          <option value="3" <?php echo $term == '3' ? 'selected' : ''; ?>>Term 3</option>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-filter"></i> Filter</button>
      </div>
    </div>
  </form>

  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3><i class="fa fa-list"></i> Attendance Records</h3>
    <a href="route.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-bordered table-hover">
      <thead>
        <tr>
          <th>Student</th>
          <th>Classroom</th>
          <th>Total Days</th>
          <th>Present</th>
          <th>Absent</th>
          <th>Late</th>
          <th>Excused</th>
          <th>Attendance %</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($attendance as $att) : ?>
          <tr>
            <td><?php echo htmlspecialchars($att->Fname . ' ' . $att->Lname); ?></td>
            <td><?php echo !empty($att->ClassName) ? htmlspecialchars($att->ClassName) : '—'; ?></td>
            <td><?php echo $att->TotalDays; ?></td>
            <td><?php echo $att->PresentDays; ?></td>
            <td><?php echo $att->AbsentDays; ?></td>
            <td><?php echo $att->LateDays; ?></td>
            <td><?php echo $att->ExcusedDays; ?></td>
            <td>
              <div class="progress" style="margin-bottom: 0; height: 20px;">
                <div class="progress-bar <?php echo $att->AttendancePercentage >= 75 ? 'progress-bar-success' : ($att->AttendancePercentage >= 50 ? 'progress-bar-warning' : 'progress-bar-danger'); ?>" 
                     style="width: <?php echo $att->AttendancePercentage; ?>%">
                  <?php echo number_format($att->AttendancePercentage, 1); ?>%
                </div>
              </div>
            </td>
            <td>
              <?php if ($att->AttendancePercentage >= 75) : ?>
                <span class="label label-success">Good</span>
              <?php elseif ($att->AttendancePercentage >= 50) : ?>
                <span class="label label-warning">Warning</span>
              <?php else : ?>
                <span class="label label-danger">Critical</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if (count($attendance) == 0) : ?>
    <div class="alert alert-info">
      <i class="fa fa-info-circle"></i> No attendance records found for the selected criteria.
    </div>
  <?php endif; ?>
</div>
