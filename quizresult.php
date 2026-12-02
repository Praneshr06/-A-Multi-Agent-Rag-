<?php 
$studentid = $_SESSION['StudentID'];
	if (isset($_GET['score'])) {
		echo '<div class="score-banner"><h1>Your Score: ' . htmlspecialchars($_GET['score']) . '</h1></div>';
	}

@$id = $_GET['id'];
if($id==''){
redirect("index.php");
}
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
  <div>
    <h1>Quiz Results</h1>
    <ol class="breadcrumb" style="margin-bottom: 0;">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php?q=exercises">Exercises</a></li>
      <li class="active">Results</li>
    </ol>
  </div>
  <div>
    <a href="index.php?q=exercises" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Exercises</a>
    <a href="index.php?q=agents" class="btn btn-primary btn-sm" style="border-radius: 6px; font-weight: 600; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none; margin-left: 6px;"><i class="fa fa-magic"></i> View AI Agent Insights</a>
  </div>
</div>

<div class="alert alert-info" style="background: linear-gradient(135deg, #eff6ff, #e0e7ff); border: 1px solid #bfdbfe; color: #1e3a8a; border-radius: 10px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
  <div>
    <h4 style="margin: 0 0 4px 0; font-weight: 700; color: #1e40af; font-size: 15px;"><i class="fa fa-robot"></i> 6 AI Agents Live Flow Triggered</h4>
    <p style="margin: 0; font-size: 13px; color: #3b82f6;">Your test has been automatically analyzed: <strong>Assessment &rarr; Evaluator &rarr; Profile Update &rarr; Analyst &rarr; Optimizer &rarr; Feedback</strong>.</p>
  </div>
  <a href="index.php?q=agents" class="btn btn-sm btn-primary" style="background: #4f46e5; border-color: #4338ca; border-radius: 6px; font-weight: 600;"><i class="fa fa-tachometer"></i> Open AI Dashboard</a>
</div>

<div class="content-card">
  <h3><i class="fa fa-check-circle"></i> Review Your Answers</h3>

  <div class="quiz-container">
  <?php  
  $sql = "SELECT * FROM tblexercise WHERE LessonID = '{$id}'";
  $mydb->setQuery($sql);
  $cur = $mydb->loadResultList();

  foreach ($cur as $res) {
  	$sql = "SELECT * FROM tblscore s, tblexercise e WHERE s.ExerciseID=e.ExerciseID AND e.ExerciseID='{$res->ExerciseID}' and StudentID='{$studentid}'";
  	$mydb->setQuery($sql);
  	$ans = $mydb->loadSingleResult();
  ?> 
  <div class="quiz-question" style="position: relative; padding-right: 120px;">
    <div class="question-text" style="font-weight: 600; color: #1e293b;">
      <?php echo htmlspecialchars($res->Question); ?>
      <?php if (isset($ans)) : ?>
        <?php if ($ans->Score == 1) : ?>
          <span class="label label-success" style="margin-left: 10px; padding: 3px 8px; border-radius: 4px; font-size: 11px;"><i class="fa fa-check"></i> Correct</span>
        <?php else : ?>
          <span class="label label-danger" style="margin-left: 10px; padding: 3px 8px; border-radius: 4px; font-size: 11px;"><i class="fa fa-times"></i> Incorrect</span>
        <?php endif; ?>
      <?php endif; ?>
    </div>
    <div class="quiz-options">
      <label class="quiz-option">
        <input class="radios" type="radio" disabled
            <?php echo (isset($ans) && $ans->Answer == $res->ChoiceA) ? 'checked' : ''; ?>>
        A. <?php echo $res->ChoiceA; ?>
      </label>
      <label class="quiz-option">
        <input class="radios" type="radio" disabled
            <?php echo (isset($ans) && $ans->Answer == $res->ChoiceB) ? 'checked' : ''; ?>>
        B. <?php echo $res->ChoiceB; ?>
      </label>
      <label class="quiz-option">
        <input class="radios" type="radio" disabled
            <?php echo (isset($ans) && $ans->Answer == $res->ChoiceC) ? 'checked' : ''; ?>>
        C. <?php echo $res->ChoiceC; ?>
      </label>
      <label class="quiz-option">
        <input class="radios" type="radio" disabled
            <?php echo (isset($ans) && $ans->Answer == $res->ChoiceD) ? 'checked' : ''; ?>>
        D. <?php echo $res->ChoiceD; ?>
      </label>
    </div>
  </div>
  <?php } ?>
  </div>
</div>
