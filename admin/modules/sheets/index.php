<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

if (!isset($content)) {
	redirect("route.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$academicYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$term = isset($_GET['term']) ? $_GET['term'] : '1';

global $mydb;
$mydb->setQuery("SELECT DISTINCT AcademicYear FROM tblstudentmarks ORDER BY AcademicYear DESC");
$years = $mydb->loadResultList();
?>

<div class="page-header">
  <h1><i class="fa fa-table"></i> Sheets Module</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li class="active">Sheets</li>
  </ol>
</div>

<!-- Custom Data Sheets Feature Banner -->
<div class="content-card" style="margin-bottom: 24px; background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%); color: white; border-radius: 12px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);">
  <div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
    <div class="col-md-8">
      <span class="badge" style="background: rgba(255, 255, 255, 0.2); font-size: 12px; padding: 5px 12px; margin-bottom: 8px;">
        <i class="fa fa-sparkles"></i> Interactive Dynamic Sheets
      </span>
      <h2 style="margin: 8px 0 10px; color: white; font-weight: 800; font-size: 24px;">Custom Data Sheets Manager</h2>
      <p style="margin: 0; opacity: 0.9; font-size: 14px; line-height: 1.6; max-width: 600px;">
        Create customized spreadsheets with dynamic columns (e.g. project registrations, internship info, elective topic selections) for students to fill online.
      </p>
    </div>
    <div class="col-md-4" style="text-align: right; margin-top: 15px;">
      <a href="route.php?view=add_sheet" class="btn btn-success btn-lg" style="font-weight: 700; border-radius: 8px; margin-bottom: 8px; background: #10b981; border: none; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);">
        <i class="fa fa-plus-circle"></i> Create New Sheet
      </a>
      <a href="route.php?view=custom_sheets" class="btn btn-default btn-lg" style="font-weight: 700; border-radius: 8px; margin-bottom: 8px; background: rgba(255, 255, 255, 0.15); color: white; border: 1px solid rgba(255, 255, 255, 0.3);">
        <i class="fa fa-th-list"></i> View All Sheets
      </a>
    </div>
  </div>
</div>

<div class="content-card" style="margin-bottom: 24px;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3><i class="fa fa-folder-open"></i> Academic Management</h3>
    <div>
      <select id="academicYear" class="form-control" style="display: inline-block; width: auto;" onchange="changeYear()">
        <?php foreach ($years as $year) : ?>
          <option value="<?php echo $year->AcademicYear; ?>" <?php echo $year->AcademicYear == $academicYear ? 'selected' : ''; ?>>
            <?php echo $year->AcademicYear; ?>
          </option>
        <?php endforeach; ?>
        <option value="<?php echo date('Y'); ?>" <?php echo date('Y') == $academicYear ? 'selected' : ''; ?>><?php echo date('Y'); ?></option>
      </select>
      <select id="term" class="form-control" style="display: inline-block; width: auto;" onchange="changeTerm()">
        <option value="1" <?php echo $term == '1' ? 'selected' : ''; ?>>Term 1</option>
        <option value="2" <?php echo $term == '2' ? 'selected' : ''; ?>>Term 2</option>
        <option value="3" <?php echo $term == '3' ? 'selected' : ''; ?>>Term 3</option>
      </select>
    </div>
  </div>

  <div class="row">
    <div class="col-md-3">
      <div class="content-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 25px; border-radius: 8px; text-align: center; cursor: pointer;" onclick="window.location.href='route.php?view=marks&year=<?php echo $academicYear; ?>&term=<?php echo $term; ?>'">
        <i class="fa fa-graduation-cap" style="font-size: 48px; margin-bottom: 15px;"></i>
        <h4 style="margin: 0;">Student Marks</h4>
        <p style="margin: 5px 0; opacity: 0.9;">Manage exam marks</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="content-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 25px; border-radius: 8px; text-align: center; cursor: pointer;" onclick="window.location.href='route.php?view=attendance&year=<?php echo $academicYear; ?>&term=<?php echo $term; ?>'">
        <i class="fa fa-calendar-check-o" style="font-size: 48px; margin-bottom: 15px;"></i>
        <h4 style="margin: 0;">Attendance</h4>
        <p style="margin: 5px 0; opacity: 0.9;">Track attendance</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="content-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 25px; border-radius: 8px; text-align: center; cursor: pointer;" onclick="window.location.href='route.php?view=internal&year=<?php echo $academicYear; ?>&term=<?php echo $term; ?>'">
        <i class="fa fa-tasks" style="font-size: 48px; margin-bottom: 15px;"></i>
        <h4 style="margin: 0;">Internal Marks</h4>
        <p style="margin: 5px 0; opacity: 0.9;">Internal assessments</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="content-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; padding: 25px; border-radius: 8px; text-align: center; cursor: pointer;" onclick="window.location.href='route.php?view=analytics&year=<?php echo $academicYear; ?>&term=<?php echo $term; ?>'">
        <i class="fa fa-bar-chart" style="font-size: 48px; margin-bottom: 15px;"></i>
        <h4 style="margin: 0;">Analytics</h4>
        <p style="margin: 5px 0; opacity: 0.9;">Performance insights</p>
      </div>
    </div>
  </div>

  <div class="row" style="margin-top: 20px;">
    <div class="col-md-6">
      <div class="content-card" style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
        <h4 style="margin: 0 0 15px 0;"><i class="fa fa-download"></i> Export Reports</h4>
        <div class="row">
          <div class="col-md-6">
            <a href="export.php?type=marks&year=<?php echo $academicYear; ?>&term=<?php echo $term; ?>" class="btn btn-primary btn-block">
              <i class="fa fa-file-excel-o"></i> Export Marks
            </a>
          </div>
          <div class="col-md-6">
            <a href="export.php?type=attendance&year=<?php echo $academicYear; ?>&term=<?php echo $term; ?>" class="btn btn-success btn-block">
              <i class="fa fa-file-excel-o"></i> Export Attendance
            </a>
          </div>
        </div>
        <div class="row" style="margin-top: 10px;">
          <div class="col-md-6">
            <a href="export.php?type=internal&year=<?php echo $academicYear; ?>&term=<?php echo $term; ?>" class="btn btn-info btn-block">
              <i class="fa fa-file-excel-o"></i> Export Internal
            </a>
          </div>
          <div class="col-md-6">
            <a href="export.php?type=performance&year=<?php echo $academicYear; ?>&term=<?php echo $term; ?>" class="btn btn-warning btn-block">
              <i class="fa fa-file-excel-o"></i> Export Performance
            </a>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="content-card" style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
        <h4 style="margin: 0 0 15px 0;"><i class="fa fa-database"></i> Sample Data</h4>
        <p style="margin: 0 0 10px;">Upload sample data for testing the Sheets module.</p>
        <div class="row">
          <div class="col-md-6">
            <a href="sample_data.php" class="btn btn-success btn-block" onclick="return confirm('This will upload sample student data, marks, attendance, and internal marks. Continue?');">
              <i class="fa fa-upload"></i> Upload Sample Data
            </a>
          </div>
          <div class="col-md-6">
            <a href="clear_sample.php" class="btn btn-danger btn-block" onclick="return confirm('This will delete all sample data for the current academic year. Continue?');">
              <i class="fa fa-trash"></i> Clear Sample Data
            </a>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="content-card" style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
        <h4 style="margin: 0 0 15px 0;"><i class="fa fa-info-circle"></i> Quick Stats</h4>
        <?php
        $mydb->setQuery("SELECT COUNT(DISTINCT StudentID) as total_students FROM tblstudentmarks WHERE AcademicYear = '{$academicYear}' AND Term = '{$term}'");
        $studentStats = $mydb->loadSingleResult();
        $mydb->setQuery("SELECT AVG(Percentage) as avg_marks FROM tblstudentmarks WHERE AcademicYear = '{$academicYear}' AND Term = '{$term}'");
        $marksStats = $mydb->loadSingleResult();
        $mydb->setQuery("SELECT AVG(AttendancePercentage) as avg_attendance FROM tblattendance_summary WHERE AcademicYear = '{$academicYear}' AND Term = '{$term}'");
        $attendanceStats = $mydb->loadSingleResult();
        ?>
        <div class="row">
          <div class="col-md-4 text-center">
            <h3 style="margin: 0; color: #667eea;"><?php echo $studentStats ? $studentStats->total_students : 0; ?></h3>
            <small>Students</small>
          </div>
          <div class="col-md-4 text-center">
            <h3 style="margin: 0; color: #28a745;"><?php echo $marksStats ? number_format($marksStats->avg_marks, 1) : 0; ?>%</h3>
            <small>Avg Marks</small>
          </div>
          <div class="col-md-4 text-center">
            <h3 style="margin: 0; color: #f5576c;"><?php echo $attendanceStats ? number_format($attendanceStats->avg_attendance, 1) : 0; ?>%</h3>
            <small>Avg Attendance</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function changeYear() {
  var year = document.getElementById('academicYear').value;
  var term = document.getElementById('term').value;
  window.location.href = 'index.php?year=' + year + '&term=' + term;
}

function changeTerm() {
  var year = document.getElementById('academicYear').value;
  var term = document.getElementById('term').value;
  window.location.href = 'index.php?year=' + year + '&term=' + term;
}
</script>
