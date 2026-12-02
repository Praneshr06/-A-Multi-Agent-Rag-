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

// Get questions
$mydb->setQuery("SELECT * FROM tblquizquestion WHERE QuizID = '{$quizId}' ORDER BY OrderIndex ASC");
$questions = $mydb->loadResultList();
?>

<div class="page-header">
  <h1><i class="fa fa-question-circle"></i> Manage Questions</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="index.php">Quizzes</a></li>
    <li><?php echo htmlspecialchars($quiz->Title); ?></li>
    <li class="active">Questions</li>
  </ol>
</div>

<div class="content-card" style="margin-bottom: 24px;">
  <div class="quiz-info-bar" style="background: #f5f5f5; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
    <h3 style="margin: 0 0 10px 0;"><i class="fa fa-clipboard"></i> <?php echo htmlspecialchars($quiz->Title); ?></h3>
    <p style="margin: 5px 0;"><strong>Duration:</strong> <?php echo $quiz->Duration; ?> minutes | <strong>Total Marks:</strong> <?php echo $quiz->TotalMarks; ?> | <strong>Questions:</strong> <?php echo count($questions); ?></p>
    <p style="margin: 0;"><strong>Status:</strong> 
      <?php if ($quiz->Status == 'published') : ?>
        <span class="label label-success">Published</span>
      <?php else : ?>
        <span class="label label-warning">Draft</span>
      <?php endif; ?>
    </p>
  </div>

  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3><i class="fa fa-list"></i> Questions</h3>
    <div>
      <a href="add_question.php?quiz_id=<?php echo $quizId; ?>" class="btn btn-primary"><i class="fa fa-plus-circle"></i> Add Question</a>
      <?php if ($quiz->Status == 'draft' && count($questions) > 0) : ?>
        <a href="controller.php?action=publish&id=<?php echo $quizId; ?>" class="btn btn-success" onclick="return confirm('Publish this quiz? Students will be able to take it.');"><i class="fa fa-upload"></i> Publish Quiz</a>
      <?php endif; ?>
      <a href="index.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Quizzes</a>
    </div>
  </div>

  <?php if (count($questions) > 0) : ?>
    <?php foreach ($questions as $index => $question) : ?>
      <div class="question-item" style="background: #f9f9f9; border-left: 4px solid #5bc0de; padding: 15px; margin-bottom: 15px; border-radius: 4px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
          <div style="flex: 1;">
            <h5 style="margin: 0 0 5px 0;">
              <span class="label label-default">Q<?php echo $index + 1; ?></span>
              <?php
              $typeLabel = 'MCQ';
              $typeIcon = 'fa-check-circle';
              if ($question->QuestionType == 'coding') {
                $typeLabel = 'Coding';
                $typeIcon = 'fa-code';
              } elseif ($question->QuestionType == 'subjective') {
                $typeLabel = 'Subjective';
                $typeIcon = 'fa-pencil';
              }
              ?>
              <span class="label label-info"><i class="fa <?php echo $typeIcon; ?>"></i> <?php echo $typeLabel; ?></span>
              <span class="label label-success"><?php echo $question->Points; ?> pts</span>
            </h5>
            <p style="margin: 5px 0;"><?php echo htmlspecialchars($question->QuestionText); ?></p>
            
            <?php if ($question->QuestionType == 'mcq' && !empty($question->Options)) : ?>
              <?php $options = json_decode($question->Options); ?>
              <ul style="margin: 10px 0; padding-left: 20px;">
                <?php foreach ($options as $option) : ?>
                  <li><?php echo htmlspecialchars($option); ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
            
            <?php if (!empty($question->Explanation)) : ?>
              <small style="color: #666;"><strong>Explanation:</strong> <?php echo htmlspecialchars($question->Explanation); ?></small>
            <?php endif; ?>
          </div>
          <div style="margin-left: 15px;">
            <a href="edit_question.php?id=<?php echo $question->QuestionID; ?>&quiz_id=<?php echo $quizId; ?>" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit</a>
            <a href="controller.php?action=delete_question&id=<?php echo $question->QuestionID; ?>&quiz_id=<?php echo $quizId; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete this question?');"><i class="fa fa-trash"></i> Delete</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else : ?>
    <div class="alert alert-info">
      <i class="fa fa-info-circle"></i> No questions added yet. <a href="add_question.php?quiz_id=<?php echo $quizId; ?>">Add your first question</a>.
    </div>
  <?php endif; ?>
</div>
