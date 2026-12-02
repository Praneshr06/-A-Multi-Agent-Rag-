<?php
require_once("include/initialize.php");

if(!isset($_SESSION['StudentID'])){
	redirect("login.php");
}

require_once("include/platform.php");
ensure_platform_tables();

$studentId = (int) $_SESSION['StudentID'];
$quizId = isset($_GET['quiz_id']) ? (int) $_GET['quiz_id'] : 0;
$attemptId = isset($_GET['attempt_id']) ? (int) $_GET['attempt_id'] : 0;

if ($quizId <= 0 || $attemptId <= 0) {
	redirect("index.php?q=hub-quiz");
}

global $mydb;
$mydb->setQuery("SELECT * FROM tblquiz WHERE QuizID = '{$quizId}' LIMIT 1");
$quiz = $mydb->loadSingleResult();

$mydb->setQuery("SELECT * FROM tblquizresult WHERE QuizID = '{$quizId}' AND StudentID = '{$studentId}' AND AttemptID = '{$attemptId}' LIMIT 1");
$result = $mydb->loadSingleResult();

$mydb->setQuery("SELECT * FROM tblquizattempt WHERE AttemptID = '{$attemptId}' LIMIT 1");
$attempt = $mydb->loadSingleResult();

if (!$quiz || !$result || !$attempt) {
	message("Result not found.", "error");
	redirect("index.php?q=hub-quiz");
}

// Get questions and answers
$mydb->setQuery("SELECT * FROM tblquizquestion WHERE QuizID = '{$quizId}' ORDER BY OrderIndex ASC");
$questions = $mydb->loadResultList();

$studentAnswers = json_decode($attempt->Answers, true);
?>

<style>
.result-container {
  max-width: 900px;
  margin: 0 auto;
}

.result-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 30px;
  border-radius: 8px 8px 0 0;
  text-align: center;
}

.score-card {
  background: white;
  padding: 30px;
  text-align: center;
  border-bottom: 1px solid #ddd;
}

.score-big {
  font-size: 48px;
  font-weight: bold;
  color: #667eea;
}

.passed {
  color: #28a745;
}

.failed {
  color: #dc3545;
}

.question-review {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 0 0 8px 8px;
}

.review-item {
  background: white;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 20px;
  margin-bottom: 15px;
}

.correct-answer {
  background: #d4edda;
  border-left: 4px solid #28a745;
  padding: 10px;
  margin-top: 10px;
  border-radius: 4px;
}

.wrong-answer {
  background: #f8d7da;
  border-left: 4px solid #dc3545;
  padding: 10px;
  margin-top: 10px;
  border-radius: 4px;
}
</style>

<div class="result-container">
  <div class="result-header">
    <h1 style="margin: 0 0 10px 0;"><i class="fa fa-clipboard"></i> Quiz Results</h1>
    <p style="margin: 0;"><?php echo htmlspecialchars($quiz->Title); ?></p>
  </div>

  <div class="score-card">
    <div class="score-big"><?php echo $result->Score; ?> / <?php echo $result->TotalMarks; ?></div>
    <h2 style="margin: 10px 0;">
      <?php echo number_format($result->Percentage, 2); ?>%
      <span class="<?php echo $result->Passed ? 'passed' : 'failed'; ?>">
        <?php echo $result->Passed ? 'PASSED' : 'FAILED'; ?>
      </span>
    </h2>
    <p style="margin: 10px 0; color: #666;">
      <i class="fa fa-clock-o"></i> Time taken: <?php echo gmdate('H:i:s', $result->TimeTaken); ?>
    </p>
    <p style="margin: 5px 0; color: #666;">
      <i class="fa fa-calendar"></i> Completed: <?php echo date('M d, Y h:i A', strtotime($result->CompletedAt)); ?>
    </p>
  </div>

  <?php if ($quiz->ShowResults) : ?>
    <div class="question-review">
      <h3 style="margin: 0 0 20px 0;"><i class="fa fa-list"></i> Question Review</h3>
      
      <?php foreach ($questions as $index => $question) : ?>
        <div class="review-item">
          <h4 style="margin: 0 0 10px 0;">Q<?php echo $index + 1; ?>. <?php echo htmlspecialchars($question->QuestionText); ?></h4>
          
          <?php if ($question->QuestionType == 'mcq') : ?>
            <?php $options = json_decode($question->Options); ?>
            <?php $studentAnswer = isset($studentAnswers[$question->QuestionID]) ? (int)$studentAnswers[$question->QuestionID] : -1; ?>
            
            <div style="margin: 10px 0;">
              <?php foreach ($options as $optIndex => $option) : ?>
                <div style="padding: 8px; margin: 5px 0; border-radius: 4px; 
                  <?php 
                  $isCorrect = false;
                  if ($question->CorrectAnswer == 'Option1' && $optIndex == 0) $isCorrect = true;
                  elseif ($question->CorrectAnswer == 'Option2' && $optIndex == 1) $isCorrect = true;
                  elseif ($question->CorrectAnswer == 'Option3' && $optIndex == 2) $isCorrect = true;
                  elseif ($question->CorrectAnswer == 'Option4' && $optIndex == 3) $isCorrect = true;
                  
                  if ($isCorrect && $quiz->ShowCorrectAnswers) echo 'background: #d4edda;';
                  elseif ($studentAnswer == $optIndex && !$isCorrect) echo 'background: #f8d7da;';
                  ?>">
                  <?php echo htmlspecialchars($option); ?>
                  <?php if ($studentAnswer == $optIndex) echo '<i class="fa fa-check pull-right"></i>'; ?>
                  <?php if ($isCorrect && $quiz->ShowCorrectAnswers) echo '<i class="fa fa-star pull-right"></i>'; ?>
                </div>
              <?php endforeach; ?>
            </div>
          
          <?php elseif ($question->QuestionType == 'coding') : ?>
            <div style="margin: 10px 0;">
              <strong>Your Answer:</strong>
              <pre style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin-top: 5px;"><?php echo htmlspecialchars(isset($studentAnswers[$question->QuestionID]) ? $studentAnswers[$question->QuestionID] : 'Not answered'); ?></pre>
            </div>
          
          <?php elseif ($question->QuestionType == 'subjective') : ?>
            <div style="margin: 10px 0;">
              <strong>Your Answer:</strong>
              <p style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin-top: 5px;"><?php echo htmlspecialchars(isset($studentAnswers[$question->QuestionID]) ? $studentAnswers[$question->QuestionID] : 'Not answered'); ?></p>
            </div>
          <?php endif; ?>

          <?php if ($quiz->ShowCorrectAnswers && !empty($question->Explanation)) : ?>
            <div style="margin-top: 10px; padding: 10px; background: #fff3cd; border-radius: 4px;">
              <small><strong><i class="fa fa-lightbulb-o"></i> Explanation:</strong> <?php echo htmlspecialchars($question->Explanation); ?></small>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div style="text-align: center; padding: 20px;">
    <a href="index.php?q=hub-quiz" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back to Quizzes</a>
    <a href="index.php" class="btn btn-default"><i class="fa fa-home"></i> Home</a>
  </div>
</div>
