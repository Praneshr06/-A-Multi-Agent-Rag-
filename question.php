<?php
$studentid = $_SESSION['StudentID'];
$score = 0;
$id = $_GET['id'];
if($id==''){
redirect("index.php");
}
 	
	$sql = "SELECT SUM(Score) as 'SCORE' FROM tblscore  WHERE LessonID='{$id}' and StudentID='{$studentid}' AND Submitted=1";
	$mydb->setQuery($sql);
	$row = $mydb->executeQuery(); 
    $ans = $mydb->loadSingleResult();
    $score  = $ans->SCORE;

  	if ($score !== null) {
  		redirect("index.php?q=quizresult&id={$id}&score={$score}");
  	}
 ?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
  <div>
    <h1>Quiz</h1>
    <ol class="breadcrumb" style="margin-bottom: 0;">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php?q=exercises">Exercises</a></li>
      <li class="active">Quiz</li>
    </ol>
  </div>
  <div>
    <a href="index.php?q=exercises" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Exercises</a>
  </div>
</div>

<div class="content-card">
  <h3><i class="fa fa-question-circle"></i> Choose the correct answer for each question</h3>

  <div class="quiz-container">
  <?php   
    $sql = "SELECT * FROM tblexercise WHERE LessonID = '{$id}'";
    $mydb->setQuery($sql);
    $cur = $mydb->loadResultList();

    foreach ($cur as $res) {
  ?> 
  <div class="quiz-question">
    <div class="question-text"><?php echo $res->Question; ?></div>
    <div class="quiz-options">
      <label class="quiz-option">
        <input class="radios" type="radio" data-id="<?php echo $res->ExerciseID;?>" name="choices_<?php echo $res->ExerciseID; ?>" value="<?php echo $res->ChoiceA; ?>">
        A. <?php echo $res->ChoiceA; ?>
      </label>
      <label class="quiz-option">
        <input class="radios" type="radio" data-id="<?php echo $res->ExerciseID;?>" name="choices_<?php echo $res->ExerciseID; ?>" value="<?php echo $res->ChoiceB; ?>">
        B. <?php echo $res->ChoiceB; ?>
      </label>
      <label class="quiz-option">
        <input class="radios" type="radio" data-id="<?php echo $res->ExerciseID;?>" name="choices_<?php echo $res->ExerciseID; ?>" value="<?php echo $res->ChoiceC; ?>">
        C. <?php echo $res->ChoiceC; ?>
      </label>
      <label class="quiz-option">
        <input class="radios" type="radio" data-id="<?php echo $res->ExerciseID;?>" name="choices_<?php echo $res->ExerciseID; ?>" value="<?php echo $res->ChoiceD; ?>">
        D. <?php echo $res->ChoiceD; ?>
      </label>
    </div>
  </div>
  <?php } ?>
  </div>

  <form action="processscore.php" method="POST" class="quiz-submit">
    <input type="hidden" name="LessonID" value="<?php echo $id ?>">
    <button class="btn btn-md btn-primary" type="submit" name="btnSubmit">Submit Answers <i class="fa fa-arrow-right"></i></button>
  </form>
</div>
