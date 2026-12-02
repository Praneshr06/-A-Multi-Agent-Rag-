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

// Get student marks
$mydb->setQuery("SELECT * FROM tblstudentmarks WHERE StudentID = '{$studentId}' AND AcademicYear = '{$academicYear}' AND Term = '{$term}' ORDER BY Subject");
$marks = $mydb->loadResultList();

// Calculate overall statistics
$totalMarksObtained = 0;
$totalMarks = 0;
foreach ($marks as $mark) {
	$totalMarksObtained += $mark->MarksObtained;
	$totalMarks += $mark->TotalMarks;
}
$overallPercentage = ($totalMarks > 0) ? ($totalMarksObtained / $totalMarks) * 100 : 0;
?>

<style>
.marks-container {
  max-width: 1000px;
  margin: 0 auto;
}

.marks-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 30px;
  border-radius: 8px 8px 0 0;
  text-align: center;
}

.marks-summary {
  background: white;
  padding: 30px;
  text-align: center;
  border-bottom: 1px solid #ddd;
}

.marks-table {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 0 0 8px 8px;
}

.grade-badge {
  display: inline-block;
  padding: 5px 15px;
  border-radius: 15px;
  font-weight: bold;
}

.grade-a { background: #d4edda; color: #155724; }
.grade-b { background: #cce5ff; color: #004085; }
.grade-c { background: #fff3cd; color: #856404; }
.grade-d { background: #f8d7da; color: #721c24; }
.grade-f { background: #dc3545; color: white; }
</style>

<div class="marks-container">
  <div class="marks-header">
    <h1 style="margin: 0;"><i class="fa fa-graduation-cap"></i> My Marks</h1>
    <p style="margin: 10px 0;">Academic Year: <?php echo $academicYear; ?> - Term <?php echo $term; ?></p>
  </div>

  <div class="marks-summary">
    <h2 style="margin: 0 0 10px 0;">Overall Performance</h2>
    <div style="font-size: 48px; font-weight: bold; color: #667eea; margin: 20px 0;">
      <?php echo number_format($overallPercentage, 1); ?>%
    </div>
    <p style="margin: 0; color: #666;">
      Total: <?php echo $totalMarksObtained; ?> / <?php echo $totalMarks; ?> marks
    </p>
  </div>

  <div class="marks-table">
    <h3 style="margin: 0 0 20px 0;"><i class="fa fa-list"></i> Subject-wise Marks</h3>
    
    <?php if (count($marks) > 0) : ?>
      <table class="table table-striped table-bordered table-hover">
        <thead>
          <tr>
            <th>Subject</th>
            <th>Exam Type</th>
            <th>Marks Obtained</th>
            <th>Total Marks</th>
            <th>Percentage</th>
            <th>Grade</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($marks as $mark) : ?>
            <tr>
              <td><strong><?php echo htmlspecialchars($mark->Subject); ?></strong></td>
              <td><?php echo ucfirst($mark->ExamType); ?></td>
              <td><?php echo $mark->MarksObtained; ?></td>
              <td><?php echo $mark->TotalMarks; ?></td>
              <td><?php echo number_format($mark->Percentage, 1); ?>%</td>
              <td>
                <span class="grade-badge <?php 
                  echo in_array($mark->Grade, ['A+', 'A', 'A-']) ? 'grade-a' : 
                       (in_array($mark->Grade, ['B+', 'B', 'B-']) ? 'grade-b' : 
                       (in_array($mark->Grade, ['C+', 'C', 'C-']) ? 'grade-c' : 
                       ($mark->Grade == 'D' ? 'grade-d' : 'grade-f')));
                ?>">
                  <?php echo $mark->Grade; ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else : ?>
      <div class="alert alert-info">
        <i class="fa fa-info-circle"></i> No marks recorded for this academic year and term.
      </div>
    <?php endif; ?>

    <div style="margin-top: 20px;">
      <a href="index.php?q=hub-sheets" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Hub</a>
    </div>
  </div>
</div>
