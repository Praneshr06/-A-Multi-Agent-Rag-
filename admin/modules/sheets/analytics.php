<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

if (!isset($content)) {
	$queryString = http_build_query($_GET);
	redirect("route.php?view=analytics" . ($queryString ? "&" . $queryString : ""));
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$academicYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$term = isset($_GET['term']) ? $_GET['term'] : '1';

global $mydb;

// Get overall statistics
$mydb->setQuery("SELECT 
	COUNT(DISTINCT StudentID) as total_students,
	AVG(Percentage) as avg_marks,
	MAX(Percentage) as max_marks,
	MIN(Percentage) as min_marks
	FROM tblstudentmarks WHERE AcademicYear = '{$academicYear}' AND Term = '{$term}'");
$marksStats = $mydb->loadSingleResult();

$mydb->setQuery("SELECT 
	COUNT(DISTINCT StudentID) as total_students,
	AVG(AttendancePercentage) as avg_attendance,
	MAX(AttendancePercentage) as max_attendance,
	MIN(AttendancePercentage) as min_attendance
	FROM tblattendance_summary WHERE AcademicYear = '{$academicYear}' AND Term = '{$term}'");
$attendanceStats = $mydb->loadSingleResult();

// Get grade distribution
$mydb->setQuery("SELECT Grade, COUNT(*) as count 
	FROM tblstudentmarks WHERE AcademicYear = '{$academicYear}' AND Term = '{$term}' 
	GROUP BY Grade ORDER BY Grade");
$gradeDistribution = $mydb->loadResultList();

// Get top performers
$mydb->setQuery("SELECT s.StudentID, s.Fname, s.Lname, AVG(m.Percentage) as avg_percentage
	FROM tblstudentmarks m
	INNER JOIN tblstudent s ON m.StudentID = s.StudentID
	WHERE m.AcademicYear = '{$academicYear}' AND m.Term = '{$term}'
	GROUP BY s.StudentID
	ORDER BY avg_percentage DESC
	LIMIT 10");
$topPerformers = $mydb->loadResultList();

// Get subject-wise averages
$mydb->setQuery("SELECT Subject, AVG(Percentage) as avg_percentage, COUNT(*) as student_count
	FROM tblstudentmarks WHERE AcademicYear = '{$academicYear}' AND Term = '{$term}'
	GROUP BY Subject
	ORDER BY avg_percentage DESC");
$subjectAverages = $mydb->loadResultList();

// Get performance reports
$mydb->setQuery("SELECT pr.*, s.Fname, s.Lname 
	FROM tblperformance_report pr
	INNER JOIN tblstudent s ON pr.StudentID = s.StudentID
	WHERE pr.AcademicYear = '{$academicYear}' AND pr.Term = '{$term}'
	ORDER BY pr.OverallPercentage DESC");
$performanceReports = $mydb->loadResultList();
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
  <div>
    <h1><i class="fa fa-bar-chart"></i> Performance Analytics</h1>
    <ol class="breadcrumb" style="margin-bottom: 0;">
      <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
      <li><a href="route.php">Sheets</a></li>
      <li class="active">Analytics</li>
    </ol>
  </div>
  <div>
    <a href="route.php" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Sheets</a>
  </div>
</div>

<div class="content-card" style="margin-bottom: 24px;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3><i class="fa fa-line-chart"></i> Academic Year: <?php echo $academicYear; ?> - Term <?php echo $term; ?></h3>
    <div>
      <a href="controller.php?action=generate_report&year=<?php echo $academicYear; ?>&term=<?php echo $term; ?>" class="btn btn-success">
        <i class="fa fa-refresh"></i> Generate Reports
      </a>
      <a href="route.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>
    </div>
  </div>

  <!-- Statistics Cards -->
  <div class="row" style="margin-bottom: 30px;">
    <div class="col-md-3">
      <div class="content-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 25px; border-radius: 8px; text-align: center;">
        <h4 style="margin: 0;">Total Students</h4>
        <h2 style="margin: 15px 0;"><?php echo $marksStats ? $marksStats->total_students : 0; ?></h2>
        <small>Active in <?php echo $academicYear; ?></small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="content-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 25px; border-radius: 8px; text-align: center;">
        <h4 style="margin: 0;">Average Marks</h4>
        <h2 style="margin: 15px 0;"><?php echo $marksStats ? number_format($marksStats->avg_marks, 1) : 0; ?>%</h2>
        <small>Overall performance</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="content-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 25px; border-radius: 8px; text-align: center;">
        <h4 style="margin: 0;">Avg Attendance</h4>
        <h2 style="margin: 15px 0;"><?php echo $attendanceStats ? number_format($attendanceStats->avg_attendance, 1) : 0; ?>%</h2>
        <small>Attendance rate</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="content-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; padding: 25px; border-radius: 8px; text-align: center;">
        <h4 style="margin: 0;">Highest Score</h4>
        <h2 style="margin: 15px 0;"><?php echo $marksStats ? number_format($marksStats->max_marks, 1) : 0; ?>%</h2>
        <small>Top performer</small>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Top Performers -->
    <div class="col-md-6">
      <div class="content-card" style="margin-bottom: 20px;">
        <h4 style="margin: 0 0 15px 0;"><i class="fa fa-trophy"></i> Top 10 Performers</h4>
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>Rank</th>
              <th>Student</th>
              <th>Average %</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($topPerformers as $index => $student) : ?>
              <tr>
                <td>
                  <?php if ($index == 0) : ?>
                    <i class="fa fa-trophy" style="color: gold;"></i>
                  <?php elseif ($index == 1) : ?>
                    <i class="fa fa-trophy" style="color: silver;"></i>
                  <?php elseif ($index == 2) : ?>
                    <i class="fa fa-trophy" style="color: #cd7f32;"></i>
                  <?php else : ?>
                    <?php echo $index + 1; ?>
                  <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($student->Fname . ' ' . $student->Lname); ?></td>
                <td><strong><?php echo number_format($student->avg_percentage, 1); ?>%</strong></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Subject Performance -->
    <div class="col-md-6">
      <div class="content-card" style="margin-bottom: 20px;">
        <h4 style="margin: 0 0 15px 0;"><i class="fa fa-book"></i> Subject-wise Performance</h4>
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>Subject</th>
              <th>Average %</th>
              <th>Students</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($subjectAverages as $subject) : ?>
              <tr>
                <td><?php echo htmlspecialchars($subject->Subject); ?></td>
                <td>
                  <div class="progress" style="margin-bottom: 0;">
                    <div class="progress-bar <?php echo $subject->avg_percentage >= 75 ? 'progress-bar-success' : ($subject->avg_percentage >= 50 ? 'progress-bar-warning' : 'progress-bar-danger'); ?>" 
                         style="width: <?php echo $subject->avg_percentage; ?>%">
                      <?php echo number_format($subject->avg_percentage, 1); ?>%
                    </div>
                  </div>
                </td>
                <td><?php echo $subject->student_count; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Performance Reports -->
  <div class="content-card">
    <h4 style="margin: 0 0 15px 0;"><i class="fa fa-file-text"></i> Performance Reports</h4>
    <div class="table-responsive">
      <table class="table table-striped table-bordered table-hover">
        <thead>
          <tr>
            <th>Student</th>
            <th>Overall %</th>
            <th>Grade</th>
            <th>Class Rank</th>
            <th>Attendance</th>
            <th>Internal Marks</th>
            <th>Remarks</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($performanceReports as $report) : ?>
            <tr>
              <td><?php echo htmlspecialchars($report->Fname . ' ' . $report->Lname); ?></td>
              <td>
                <div class="progress" style="margin-bottom: 0;">
                  <div class="progress-bar <?php echo $report->OverallPercentage >= 75 ? 'progress-bar-success' : ($report->OverallPercentage >= 50 ? 'progress-bar-warning' : 'progress-bar-danger'); ?>" 
                       style="width: <?php echo $report->OverallPercentage; ?>%">
                    <?php echo number_format($report->OverallPercentage, 1); ?>%
                  </div>
                </div>
              </td>
              <td>
                <span class="label label-<?php echo in_array($report->OverallGrade, ['A+', 'A', 'A-']) ? 'success' : (in_array($report->OverallGrade, ['F', 'D']) ? 'danger' : 'warning'); ?>">
                  <?php echo $report->OverallGrade; ?>
                </span>
              </td>
              <td><?php echo $report->ClassRank; ?> / <?php echo $report->TotalStudents; ?></td>
              <td><?php echo number_format($report->AttendanceRate, 1); ?>%</td>
              <td><?php echo number_format($report->InternalMarksTotal, 1); ?></td>
              <td><?php echo htmlspecialchars($report->Remarks); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if (count($performanceReports) == 0) : ?>
      <div class="alert alert-info">
        <i class="fa fa-info-circle"></i> No performance reports generated yet. Click "Generate Reports" to create student performance reports.
      </div>
    <?php endif; ?>
  </div>
</div>
