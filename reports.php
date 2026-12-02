<?php
ensure_sheet_tables();
$studentId = (int) $_SESSION['StudentID'];

$mydb->setQuery("SELECT COUNT(*) AS total FROM tblattendance WHERE StudentID = '{$studentId}'");
$attTotal = (int) $mydb->loadSingleResult()->total;

$mydb->setQuery("SELECT COUNT(*) AS total FROM tblattendance WHERE StudentID = '{$studentId}' AND Status = 'Present'");
$attPresent = (int) $mydb->loadSingleResult()->total;

$mydb->setQuery("SELECT SUM(Score) AS earned, SUM(NoItems) AS possible FROM tblscore WHERE StudentID = '{$studentId}'");
$scoreRow = $mydb->loadSingleResult();
$earned = (int) $scoreRow->earned;
$possible = (int) $scoreRow->possible;
$avgPct = $possible > 0 ? round(($earned / $possible) * 100) : 0;
$attPct = $attTotal > 0 ? round(($attPresent / $attTotal) * 100) : 0;

$mydb->setQuery("SELECT COUNT(DISTINCT FormID) AS total FROM tblformsubmission WHERE StudentID = '{$studentId}'");
$formsDone = (int) $mydb->loadSingleResult()->total;
?>
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
  <div>
    <h1><i class="fa fa-file-text-o"></i> Reports</h1>
    <p class="text-muted" style="margin-bottom: 0;">Summary of your academic progress.</p>
  </div>
  <div>
    <a href="index.php?q=hub-sheets" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Sheets</a>
  </div>
</div>

<div class="card-grid">
  <div class="info-card">
    <div class="card-icon blue"><i class="fa fa-bar-chart"></i></div>
    <h4>Average Score</h4>
    <p style="font-size: 1.75rem; font-weight: 700;"><?php echo $avgPct; ?>%</p>
    <small class="text-muted"><?php echo $earned; ?> / <?php echo $possible; ?> points</small>
  </div>
  <div class="info-card">
    <div class="card-icon green"><i class="fa fa-check-square-o"></i></div>
    <h4>Attendance Rate</h4>
    <p style="font-size: 1.75rem; font-weight: 700;"><?php echo $attPct; ?>%</p>
    <small class="text-muted"><?php echo $attPresent; ?> / <?php echo $attTotal; ?> days present</small>
  </div>
  <div class="info-card">
    <div class="card-icon purple"><i class="fa fa-wpforms"></i></div>
    <h4>Forms Submitted</h4>
    <p style="font-size: 1.75rem; font-weight: 700;"><?php echo $formsDone; ?></p>
    <small class="text-muted"><a href="index.php?q=forms-assignment">View forms</a></small>
  </div>
</div>

<div class="content-card" style="margin-top: 24px;">
  <h3><i class="fa fa-list"></i> Quick Report Links</h3>
  <div class="card-grid">
    <a href="index.php?q=marks" class="info-card" style="text-decoration: none; color: inherit;">
      <div class="card-icon orange"><i class="fa fa-table"></i></div>
      <h4>Marks Sheet</h4>
      <p>View detailed quiz marks</p>
    </a>
    <a href="index.php?q=attendance" class="info-card" style="text-decoration: none; color: inherit;">
      <div class="card-icon cyan"><i class="fa fa-check-square-o"></i></div>
      <h4>Attendance Sheet</h4>
      <p>View daily attendance</p>
    </a>
    <a href="index.php?q=results" class="info-card" style="text-decoration: none; color: inherit;">
      <div class="card-icon green"><i class="fa fa-bar-chart"></i></div>
      <h4>Quiz Results</h4>
      <p>Review lesson results</p>
    </a>
  </div>
</div>
