<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$quizId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($quizId <= 0) {
	redirect(web_root . "admin/modules/quiz/index.php");
}

global $mydb;
$mydb->setQuery("SELECT * FROM tblquiz WHERE QuizID = '{$quizId}' LIMIT 1");
$quiz = $mydb->loadSingleResult();

if (!$quiz) {
	message("Quiz not found.", "error");
	redirect("index.php");
}

// Get results
$mydb->setQuery("SELECT r.*, s.Fname, s.Lname, s.STUDUSERNAME 
	FROM tblquizresult r 
	INNER JOIN tblstudent s ON r.StudentID = s.StudentID 
	WHERE r.QuizID = '{$quizId}' 
	ORDER BY r.CompletedAt DESC");
$results = $mydb->loadResultList();

// Calculate statistics
$mydb->setQuery("SELECT 
	AVG(Percentage) as avg_score,
	MAX(Percentage) as max_score,
	MIN(Percentage) as min_score,
	COUNT(*) as total_attempts,
	SUM(Passed) as passed_count
	FROM tblquizresult WHERE QuizID = '{$quizId}'");
$stats = $mydb->loadSingleResult();
?>

<div class="page-header">
  <h1><i class="fa fa-bar-chart"></i> Quiz Results</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="index.php">Quizzes</a></li>
    <li><?php echo htmlspecialchars($quiz->Title); ?></li>
    <li class="active">Results</li>
  </ol>
</div>

<div class="content-card" style="margin-bottom: 24px;">
  <div class="quiz-info-bar" style="background: #f5f5f5; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
    <h3 style="margin: 0 0 10px 0;"><i class="fa fa-clipboard"></i> <?php echo htmlspecialchars($quiz->Title); ?></h3>
    <p style="margin: 5px 0;"><strong>Total Marks:</strong> <?php echo $quiz->TotalMarks; ?> | <strong>Passing Marks:</strong> <?php echo $quiz->PassingMarks; ?></p>
  </div>

  <div class="row" style="margin-bottom: 20px;">
    <div class="col-md-3">
      <div class="content-card" style="background: #d4edda; text-align: center; padding: 20px; border-radius: 4px;">
        <h4 style="margin: 0;">Average Score</h4>
        <h2 style="margin: 10px 0;"><?php echo $stats ? number_format($stats->avg_score, 2) : '0'; ?>%</h2>
      </div>
    </div>
    <div class="col-md-3">
      <div class="content-card" style="background: #cce5ff; text-align: center; padding: 20px; border-radius: 4px;">
        <h4 style="margin: 0;">Highest Score</h4>
        <h2 style="margin: 10px 0;"><?php echo $stats ? number_format($stats->max_score, 2) : '0'; ?>%</h2>
      </div>
    </div>
    <div class="col-md-3">
      <div class="content-card" style="background: #fff3cd; text-align: center; padding: 20px; border-radius: 4px;">
        <h4 style="margin: 0;">Pass Rate</h4>
        <h2 style="margin: 10px 0;">
          <?php 
          $passRate = $stats && $stats->total_attempts > 0 ? ($stats->passed_count / $stats->total_attempts) * 100 : 0;
          echo number_format($passRate, 1); 
          ?>%
        </h2>
      </div>
    </div>
    <div class="col-md-3">
      <div class="content-card" style="background: #f8d7da; text-align: center; padding: 20px; border-radius: 4px;">
        <h4 style="margin: 0;">Total Attempts</h4>
        <h2 style="margin: 10px 0;"><?php echo $stats ? $stats->total_attempts : 0; ?></h2>
      </div>
    </div>
  </div>

  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3><i class="fa fa-users"></i> Student Results</h3>
    <a href="index.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Quizzes</a>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-bordered table-hover">
      <thead>
        <tr>
          <th>Student</th>
          <th>Score</th>
          <th>Percentage</th>
          <th>Status</th>
          <th>Time Taken</th>
          <th>Completed At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($results as $result) : ?>
          <tr>
            <td>
              <strong><?php echo htmlspecialchars($result->Fname . ' ' . $result->Lname); ?></strong>
              <br><small class="text-muted"><?php echo htmlspecialchars($result->STUDUSERNAME); ?></small>
            </td>
            <td><?php echo $result->Score; ?> / <?php echo $result->TotalMarks; ?></td>
            <td>
              <div class="progress" style="margin-bottom: 5px;">
                <div class="progress-bar <?php echo $result->Passed ? 'progress-bar-success' : 'progress-bar-danger'; ?>" 
                     style="width: <?php echo $result->Percentage; ?>%">
                  <?php echo number_format($result->Percentage, 1); ?>%
                </div>
              </div>
            </td>
            <td>
              <?php if ($result->Passed) : ?>
                <span class="label label-success">Passed</span>
              <?php else : ?>
                <span class="label label-danger">Failed</span>
              <?php endif; ?>
            </td>
            <td><?php echo gmdate('H:i:s', $result->TimeTaken); ?></td>
            <td><?php echo date('M d, Y h:i A', strtotime($result->CompletedAt)); ?></td>
            <td>
              <a href="#" class="btn btn-info btn-xs" onclick="viewDetails(<?php echo $result->ResultID; ?>)">
                <i class="fa fa-eye"></i> View Details
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if (count($results) == 0) : ?>
    <div class="alert alert-info">
      <i class="fa fa-info-circle"></i> No results yet. Students need to complete the quiz to see results here.
    </div>
  <?php endif; ?>
</div>

<script>
function viewDetails(resultId) {
  alert('Detailed view functionality - In production, this would show the student\'s answers and question-by-question breakdown.');
}
</script>
