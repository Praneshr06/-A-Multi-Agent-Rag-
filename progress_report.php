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

// Get performance report
$mydb->setQuery("SELECT pr.*, s.Fname, s.Lname, s.STUDUSERNAME 
	FROM tblperformance_report pr
	INNER JOIN tblstudent s ON pr.StudentID = s.StudentID
	WHERE pr.StudentID = '{$studentId}' AND pr.AcademicYear = '{$academicYear}' AND pr.Term = '{$term}' LIMIT 1");
$report = $mydb->loadSingleResult();

// Get subject-wise marks
$mydb->setQuery("SELECT * FROM tblstudentmarks WHERE StudentID = '{$studentId}' AND AcademicYear = '{$academicYear}' AND Term = '{$term}' ORDER BY Subject");
$marks = $mydb->loadResultList();

// Get internal marks
$mydb->setQuery("SELECT * FROM tblinternalmarks WHERE StudentID = '{$studentId}' AND AcademicYear = '{$academicYear}' ORDER BY Date DESC");
$internalMarks = $mydb->loadResultList();
?>

<style>
.report-container {
  max-width: 1000px;
  margin: 0 auto;
}

.report-header {
  background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
  color: white;
  padding: 30px;
  border-radius: 8px 8px 0 0;
  text-align: center;
}

.report-content {
  background: white;
  padding: 30px;
}

.report-section {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 8px;
  margin-bottom: 20px;
}

.grade-display {
  font-size: 72px;
  font-weight: bold;
  color: #43e97b;
  margin: 20px 0;
}

.rank-badge {
  background: #667eea;
  color: white;
  padding: 15px 30px;
  border-radius: 50px;
  font-size: 24px;
  font-weight: bold;
}
</style>

<div class="report-container">
  <div class="report-header">
    <h1 style="margin: 0;"><i class="fa fa-file-text"></i> Progress Report</h1>
    <p style="margin: 10px 0;">Academic Year: <?php echo $academicYear; ?> - Term <?php echo $term; ?></p>
  </div>

  <?php if ($report) : ?>
    <div class="report-content">
      <div class="report-section" style="text-align: center;">
        <h2 style="margin: 0 0 10px 0;">Overall Performance</h2>
        <div class="grade-display"><?php echo $report->OverallGrade; ?></div>
        <p style="margin: 0; color: #666;">
          <?php echo number_format($report->OverallPercentage, 1); ?>% Overall Score
        </p>
        <div style="margin-top: 20px;">
          <span class="rank-badge">
            Rank: <?php echo $report->ClassRank; ?> / <?php echo $report->TotalStudents; ?>
          </span>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="report-section">
            <h4 style="margin: 0 0 15px 0;"><i class="fa fa-graduation-cap"></i> Academic Performance</h4>
            <table class="table table-striped">
              <tr>
                <td><strong>Overall Percentage:</strong></td>
                <td><?php echo number_format($report->OverallPercentage, 1); ?>%</td>
              </tr>
              <tr>
                <td><strong>Subject Average:</strong></td>
                <td><?php echo number_format($report->SubjectAverage, 1); ?>%</td>
              </tr>
              <tr>
                <td><strong>Internal Marks Total:</strong></td>
                <td><?php echo number_format($report->InternalMarksTotal, 1); ?></td>
              </tr>
            </table>
          </div>
        </div>
        <div class="col-md-6">
          <div class="report-section">
            <h4 style="margin: 0 0 15px 0;"><i class="fa fa-calendar-check-o"></i> Attendance</h4>
            <table class="table table-striped">
              <tr>
                <td><strong>Attendance Rate:</strong></td>
                <td><?php echo number_format($report->AttendanceRate, 1); ?>%</td>
              </tr>
              <tr>
                <td><strong>Status:</strong></td>
                <td>
                  <?php if ($report->AttendanceRate >= 75) : ?>
                    <span class="label label-success">Good</span>
                  <?php elseif ($report->AttendanceRate >= 50) : ?>
                    <span class="label label-warning">Warning</span>
                  <?php else : ?>
                    <span class="label label-danger">Critical</span>
                  <?php endif; ?>
                </td>
              </tr>
            </table>
          </div>
        </div>
      </div>

      <div class="report-section">
        <h4 style="margin: 0 0 15px 0;"><i class="fa fa-comment"></i> Remarks</h4>
        <p style="margin: 0; font-size: 18px; color: #666;">
          <?php echo htmlspecialchars($report->Remarks); ?>
        </p>
      </div>

      <div class="report-section">
        <h4 style="margin: 0 0 15px 0;"><i class="fa fa-book"></i> Subject-wise Performance</h4>
        <?php if (count($marks) > 0) : ?>
          <table class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>Subject</th>
                <th>Exam Type</th>
                <th>Marks</th>
                <th>Percentage</th>
                <th>Grade</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($marks as $mark) : ?>
                <tr>
                  <td><?php echo htmlspecialchars($mark->Subject); ?></td>
                  <td><?php echo ucfirst($mark->ExamType); ?></td>
                  <td><?php echo $mark->MarksObtained; ?> / <?php echo $mark->TotalMarks; ?></td>
                  <td><?php echo number_format($mark->Percentage, 1); ?>%</td>
                  <td>
                    <span class="label label-<?php echo in_array($mark->Grade, ['A+', 'A', 'A-']) ? 'success' : (in_array($mark->Grade, ['F', 'D']) ? 'danger' : 'warning'); ?>">
                      <?php echo $mark->Grade; ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else : ?>
          <p class="text-muted">No marks recorded for this term.</p>
        <?php endif; ?>
      </div>

      <?php if (count($internalMarks) > 0) : ?>
        <div class="report-section">
          <h4 style="margin: 0 0 15px 0;"><i class="fa fa-tasks"></i> Internal Assessments</h4>
          <table class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>Assessment</th>
                <th>Type</th>
                <th>Marks</th>
                <th>Weightage</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($internalMarks as $mark) : ?>
                <tr>
                  <td><?php echo htmlspecialchars($mark->AssessmentName); ?></td>
                  <td><?php echo ucfirst($mark->AssessmentType); ?></td>
                  <td><?php echo $mark->MarksObtained; ?> / <?php echo $mark->TotalMarks; ?></td>
                  <td><?php echo $mark->Weightage; ?>%</td>
                  <td><?php echo date('M d, Y', strtotime($mark->Date)); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>

      <div style="text-align: center; margin-top: 30px;">
        <a href="index.php?q=hub-sheets" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Hub</a>
        <button onclick="window.print()" class="btn btn-primary"><i class="fa fa-print"></i> Print Report</button>
      </div>
    </div>
  <?php else : ?>
    <div class="report-content">
      <div class="alert alert-info" style="text-align: center; padding: 50px;">
        <i class="fa fa-info-circle" style="font-size: 48px; margin-bottom: 20px;"></i>
        <h3>No Progress Report Generated</h3>
        <p>Progress reports are generated by administrators. Please check back later.</p>
        <a href="index.php?q=hub-sheets" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Hub</a>
      </div>
    </div>
  <?php endif; ?>
</div>
