<?php
require_once("include/initialize.php");

if(!isset($_SESSION['StudentID'])){
	redirect("login.php");
}

require_once("include/platform.php");
ensure_platform_tables();

$studentId = (int) $_SESSION['StudentID'];
$quizId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($quizId <= 0) {
	redirect("index.php?q=hub-quiz");
}

global $mydb;
$mydb->setQuery("SELECT * FROM tblquiz WHERE QuizID = '{$quizId}' LIMIT 1");
$quiz = $mydb->loadSingleResult();

if (!$quiz || $quiz->Status !== 'published') {
	message("Quiz not found or not available.", "error");
	redirect("index.php?q=hub-quiz");
}

// Check if student has classroom access if quiz is linked to classroom
if ($quiz->ClassID && !Classroom::is_member($quiz->ClassID, $studentId)) {
	message("You don't have access to this quiz.", "error");
	redirect("index.php?q=hub-quiz");
}

// Check attempts
$mydb->setQuery("SELECT COUNT(*) as attempt_count FROM tblquizattempt WHERE QuizID = '{$quizId}' AND StudentID = '{$studentId}' AND Status = 'completed'");
$attemptResult = $mydb->loadSingleResult();
$attemptCount = $attemptResult ? $attemptResult->attempt_count : 0;

if ($attemptCount >= $quiz->AttemptsAllowed) {
	message("You have already used all allowed attempts for this quiz.", "error");
	redirect("index.php?q=hub-quiz");
}

// Get questions
$mydb->setQuery("SELECT * FROM tblquizquestion WHERE QuizID = '{$quizId}' ORDER BY OrderIndex ASC");
$questions = $mydb->loadResultList();

if ($quiz->RandomizeQuestions) {
	shuffle($questions);
}
?>

<style>
.quiz-container {
  max-width: 900px;
  margin: 0 auto;
}

.quiz-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 30px;
  border-radius: 8px 8px 0 0;
}

.quiz-timer {
  background: #f8f9fa;
  padding: 15px;
  border-bottom: 1px solid #ddd;
  text-align: center;
  font-size: 24px;
  font-weight: bold;
  color: #667eea;
}

.question-card {
  background: white;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 20px;
  margin-bottom: 20px;
}

.question-type-badge {
  display: inline-block;
  padding: 5px 10px;
  border-radius: 15px;
  font-size: 12px;
  font-weight: bold;
  margin-right: 10px;
}

.type-mcq { background: #d4edda; color: #155724; }
.type-coding { background: #cce5ff; color: #004085; }
.type-subjective { background: #fff3cd; color: #856404; }

.code-editor {
  background: #1e1e1e;
  color: #d4d4d4;
  padding: 15px;
  border-radius: 4px;
  font-family: 'Courier New', monospace;
  width: 100%;
  min-height: 200px;
  border: none;
  resize: vertical;
}

.option-label {
  display: flex;
  align-items: center;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
  margin-bottom: 8px;
  cursor: pointer;
  transition: background 0.2s;
}

.option-label:hover {
  background: #f8f9fa;
}

.option-label input {
  margin-right: 10px;
}
</style>

<div class="quiz-container">
  <div class="quiz-header">
    <h1 style="margin: 0 0 10px 0;"><i class="fa fa-clipboard"></i> <?php echo htmlspecialchars($quiz->Title); ?></h1>
    <p style="margin: 5px 0;"><?php echo htmlspecialchars($quiz->Description); ?></p>
    <div style="margin-top: 15px;">
      <span><i class="fa fa-clock-o"></i> <?php echo $quiz->Duration; ?> minutes</span>
      <span style="margin-left: 20px;"><i class="fa fa-star"></i> <?php echo $quiz->TotalMarks; ?> marks</span>
      <span style="margin-left: 20px;"><i class="fa fa-question-circle"></i> <?php echo count($questions); ?> questions</span>
    </div>
  </div>

  <div class="quiz-timer">
    <i class="fa fa-clock-o"></i> Time Remaining: <span id="timer"><?php echo $quiz->Duration * 60; ?></span> seconds
  </div>

  <form id="quizForm" action="process_quiz.php" method="POST" style="background: #f8f9fa; padding: 20px; border-radius: 0 0 8px 8px;">
    <input type="hidden" name="quiz_id" value="<?php echo $quizId; ?>">
    <input type="hidden" name="start_time" value="<?php echo time(); ?>">

    <?php foreach ($questions as $index => $question) : ?>
      <div class="question-card">
        <div style="margin-bottom: 15px;">
          <span class="question-type-badge type-<?php echo $question->QuestionType; ?>">
            <?php
            $typeLabel = 'MCQ';
            if ($question->QuestionType == 'coding') $typeLabel = 'Coding';
            elseif ($question->QuestionType == 'subjective') $typeLabel = 'Subjective';
            echo $typeLabel;
            ?>
          </span>
          <span class="label label-success"><?php echo $question->Points; ?> pts</span>
        </div>

        <h4 style="margin: 0 0 15px 0;">Q<?php echo $index + 1; ?>. <?php echo htmlspecialchars($question->QuestionText); ?></h4>

        <?php if ($question->QuestionType == 'mcq') : ?>
          <?php $options = json_decode($question->Options); ?>
          <?php foreach ($options as $optIndex => $option) : ?>
            <label class="option-label">
              <input type="radio" name="answer_<?php echo $question->QuestionID; ?>" value="<?php echo $optIndex; ?>" required>
              <?php echo htmlspecialchars($option); ?>
            </label>
          <?php endforeach; ?>

        <?php elseif ($question->QuestionType == 'coding') : ?>
          <textarea class="code-editor" name="answer_<?php echo $question->QuestionID; ?>" rows="10" placeholder="<?php echo htmlspecialchars($question->Options); ?>"></textarea>
          <div style="margin-top: 10px;">
            <small class="text-muted"><strong>Test Cases:</strong></small>
            <pre style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin-top: 5px;"><?php echo htmlspecialchars($question->CorrectAnswer); ?></pre>
          </div>

        <?php elseif ($question->QuestionType == 'subjective') : ?>
          <textarea class="form-control" name="answer_<?php echo $question->QuestionID; ?>" rows="8" placeholder="Write your answer here..."></textarea>
        <?php endif; ?>

        <?php if (!empty($question->Explanation)) : ?>
          <div style="margin-top: 15px; padding: 10px; background: #fff3cd; border-radius: 4px;">
            <small><strong><i class="fa fa-lightbulb-o"></i> Hint:</strong> <?php echo htmlspecialchars($question->Explanation); ?></small>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>

    <div style="text-align: center; margin-top: 20px;">
      <button type="submit" class="btn btn-primary btn-lg" onclick="return confirmSubmit()">
        <i class="fa fa-paper-plane"></i> Submit Quiz
      </button>
      <a href="index.php?q=hub-quiz" class="btn btn-default btn-lg">
        <i class="fa fa-arrow-left"></i> Cancel
      </a>
    </div>
  </form>
</div>

<script>
var timeRemaining = <?php echo $quiz->Duration * 60; ?>;
var timerInterval;

function startTimer() {
  timerInterval = setInterval(function() {
    timeRemaining--;
    document.getElementById('timer').textContent = timeRemaining;
    
    if (timeRemaining <= 0) {
      clearInterval(timerInterval);
      alert('Time is up! Your quiz will be submitted automatically.');
      document.getElementById('quizForm').submit();
    }
  }, 1000);
}

function confirmSubmit() {
  var answered = 0;
  var total = <?php echo count($questions); ?>;
  
  <?php foreach ($questions as $question) : ?>
    var answer_<?php echo $question->QuestionID; ?> = document.querySelector('input[name="answer_<?php echo $question->QuestionID; ?>"]:checked');
    if (!answer_<?php echo $question->QuestionID; ?>) {
      var textarea_<?php echo $question->QuestionID; ?> = document.querySelector('textarea[name="answer_<?php echo $question->QuestionID; ?>"]');
      if (textarea_<?php echo $question->QuestionID; ?> && textarea_<?php echo $question->QuestionID; ?>.value.trim() !== '') {
        answered++;
      }
    } else {
      answered++;
    }
  <?php endforeach; ?>
  
  return confirm('You have answered ' + answered + ' out of ' + total + ' questions. Are you sure you want to submit?');
}

// Start timer when page loads
window.onload = function() {
  startTimer();
};
</script>
