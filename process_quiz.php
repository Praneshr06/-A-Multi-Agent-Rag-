<?php
require_once("include/initialize.php");

if(!isset($_SESSION['StudentID'])){
	redirect("login.php");
}

require_once("include/platform.php");
ensure_platform_tables();

$studentId = (int) $_SESSION['StudentID'];
$quizId = isset($_POST['quiz_id']) ? (int) $_POST['quiz_id'] : 0;
$startTime = isset($_POST['start_time']) ? (int) $_POST['start_time'] : 0;

if ($quizId <= 0) {
	message("Invalid quiz.", "error");
	redirect("index.php?q=hub-quiz");
}

global $mydb;
$mydb->setQuery("SELECT * FROM tblquiz WHERE QuizID = '{$quizId}' LIMIT 1");
$quiz = $mydb->loadSingleResult();

if (!$quiz) {
	message("Quiz not found.", "error");
	redirect("index.php?q=hub-quiz");
}

// Get questions
$mydb->setQuery("SELECT * FROM tblquizquestion WHERE QuizID = '{$quizId}' ORDER BY OrderIndex ASC");
$questions = $mydb->loadResultList();

// Calculate score
$totalScore = 0;
$earnedScore = 0;
$answers = array();

foreach ($questions as $question) {
  $answerKey = 'answer_' . $question->QuestionID;
  $studentAnswer = isset($_POST[$answerKey]) ? $_POST[$answerKey] : '';
  $answers[$question->QuestionID] = $studentAnswer;
  
  $totalScore += $question->Points;
  
  // Auto-evaluate MCQs
  if ($question->QuestionType == 'mcq') {
    $options = json_decode($question->Options);
    $correctIndex = 0;
    
    // Map correct answer text to index
    if ($question->CorrectAnswer == 'Option1') $correctIndex = 0;
    elseif ($question->CorrectAnswer == 'Option2') $correctIndex = 1;
    elseif ($question->CorrectAnswer == 'Option3') $correctIndex = 2;
    elseif ($question->CorrectAnswer == 'Option4') $correctIndex = 3;
    
    if ((int)$studentAnswer === $correctIndex) {
      $earnedScore += $question->Points;
    }
  }
}

$percentage = ($totalScore > 0) ? ($earnedScore / $totalScore) * 100 : 0;
$passed = ($percentage >= $quiz->PassingMarks) ? 1 : 0;
$timeTaken = time() - $startTime;

// Create attempt record
$mydb->setQuery("INSERT INTO tblquizattempt (QuizID, StudentID, AttemptNumber, StartedAt, CompletedAt, TotalScore, Percentage, Status, Answers) 
  VALUES ('{$quizId}', '{$studentId}', 1, FROM_UNIXTIME('{$startTime}'), NOW(), '{$earnedScore}', '{$percentage}', 'completed', '" . $mydb->escape_value(json_encode($answers)) . "')");

if ($mydb->executeQuery()) {
  $attemptId = $mydb->insert_id();
  
  // Create result record
  $mydb->setQuery("INSERT INTO tblquizresult (QuizID, StudentID, AttemptID, Score, TotalMarks, Percentage, Passed, TimeTaken, CompletedAt) 
    VALUES ('{$quizId}', '{$studentId}', '{$attemptId}', '{$earnedScore}', '{$totalScore}', '{$percentage}', '{$passed}', '{$timeTaken}', NOW())");
  $mydb->executeQuery();
  
  message("Quiz submitted successfully!", "success");
  redirect("quiz_result.php?quiz_id=" . $quizId . "&attempt_id=" . $attemptId);
} else {
  message("Error submitting quiz.", "error");
  redirect("index.php?q=hub-quiz");
}
?>
