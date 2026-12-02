<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$quizId = isset($_GET['quiz_id']) ? (int) $_GET['quiz_id'] : 0;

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
?>

<div class="page-header">
  <h1><i class="fa fa-plus-circle"></i> Add Question</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="index.php">Quizzes</a></li>
    <li><a href="questions.php?id=<?php echo $quizId; ?>"><?php echo htmlspecialchars($quiz->Title); ?></a></li>
    <li class="active">Add Question</li>
  </ol>
</div>

<div class="content-card">
  <div class="quiz-info-bar" style="background: #f5f5f5; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
    <h3 style="margin: 0;"><i class="fa fa-clipboard"></i> <?php echo htmlspecialchars($quiz->Title); ?></h3>
  </div>

  <form class="form-horizontal" action="controller.php?action=add_question" method="POST">
    <input type="hidden" name="QuizID" value="<?php echo $quizId; ?>">
    
    <div class="form-group">
      <label class="col-md-3 control-label" for="QuestionType">Question Type:</label>
      <div class="col-md-9">
        <select class="form-control" id="QuestionType" name="QuestionType" onchange="toggleQuestionType()" required>
          <option value="mcq">Multiple Choice Question (MCQ)</option>
          <option value="coding">Coding Question</option>
          <option value="subjective">Subjective Question</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="QuestionText">Question:</label>
      <div class="col-md-9">
        <textarea class="form-control" id="QuestionText" name="QuestionText" rows="4" placeholder="Enter your question here..." required></textarea>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="Points">Points:</label>
      <div class="col-md-9">
        <input class="form-control" id="Points" name="Points" type="number" value="1" min="0.5" step="0.5" required>
      </div>
    </div>

    <!-- MCQ Options -->
    <div id="mcq-options">
      <div class="form-group">
        <label class="col-md-3 control-label">Options:</label>
        <div class="col-md-9">
          <div class="row">
            <div class="col-md-6">
              <input class="form-control" name="Option1" type="text" placeholder="Option A" required>
            </div>
            <div class="col-md-6">
              <input class="form-control" name="Option2" type="text" placeholder="Option B" required>
            </div>
          </div>
          <div class="row" style="margin-top: 10px;">
            <div class="col-md-6">
              <input class="form-control" name="Option3" type="text" placeholder="Option C" required>
            </div>
            <div class="col-md-6">
              <input class="form-control" name="Option4" type="text" placeholder="Option D" required>
            </div>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-3 control-label" for="CorrectAnswer">Correct Answer:</label>
        <div class="col-md-9">
          <select class="form-control" id="CorrectAnswer" name="CorrectAnswer" required>
            <option value="Option1">Option A</option>
            <option value="Option2">Option B</option>
            <option value="Option3">Option C</option>
            <option value="Option4">Option D</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Coding Options -->
    <div id="coding-options" style="display: none;">
      <div class="form-group">
        <label class="col-md-3 control-label" for="CodeTemplate">Code Template:</label>
        <div class="col-md-9">
          <textarea class="form-control" id="CodeTemplate" name="CodeTemplate" rows="8" placeholder="function solution() {
    // Write your code here
}"></textarea>
          <small class="text-muted">Provide a starting template for students</small>
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-3 control-label" for="TestCases">Test Cases:</label>
        <div class="col-md-9">
          <textarea class="form-control" id="TestCases" name="TestCases" rows="6" placeholder="Input: [1,2,3]
Output: 6

Input: [4,5,6]
Output: 15"></textarea>
          <small class="text-muted">Provide test cases for evaluation (format: Input: ... Output: ...)</small>
        </div>
      </div>
    </div>

    <!-- Subjective Options -->
    <div id="subjective-options" style="display: none;">
      <div class="form-group">
        <label class="col-md-3 control-label" for="ModelAnswer">Model Answer:</label>
        <div class="col-md-9">
          <textarea class="form-control" id="ModelAnswer" name="ModelAnswer" rows="6" placeholder="Provide a model answer for manual evaluation..."></textarea>
          <small class="text-muted">This will be used as reference for manual grading</small>
        </div>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="Explanation">Explanation (Optional):</label>
      <div class="col-md-9">
        <textarea class="form-control" id="Explanation" name="Explanation" rows="3" placeholder="Provide explanation or hints for students..."></textarea>
      </div>
    </div>

    <div class="form-group">
      <div class="col-md-9 col-md-offset-3">
        <button class="btn btn-primary" name="add_question" type="submit"><i class="fa fa-plus"></i> Add Question</button>
        <a href="questions.php?id=<?php echo $quizId; ?>" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Questions</a>
      </div>
    </div>
  </form>
</div>

<script>
function toggleQuestionType() {
  var questionType = document.getElementById('QuestionType').value;
  var mcqOptions = document.getElementById('mcq-options');
  var codingOptions = document.getElementById('coding-options');
  var subjectiveOptions = document.getElementById('subjective-options');

  mcqOptions.style.display = 'none';
  codingOptions.style.display = 'none';
  subjectiveOptions.style.display = 'none';

  if (questionType === 'mcq') {
    mcqOptions.style.display = 'block';
  } else if (questionType === 'coding') {
    codingOptions.style.display = 'block';
  } else if (questionType === 'subjective') {
    subjectiveOptions.style.display = 'block';
  }
}
</script>
