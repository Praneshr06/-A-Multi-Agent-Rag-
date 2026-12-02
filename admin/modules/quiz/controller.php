<?php
require_once ("../../../include/initialize.php");
if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$action = (isset($_GET['action']) && $_GET['action'] != '') ? $_GET['action'] : '';

switch ($action) {
	case 'create' :
	doInsert();
	break;
	
	case 'edit' :
	doEdit();
	break;
	
	case 'delete' :
	doDelete();
	break;

	case 'publish' :
	doPublish();
	break;

	case 'add_question' :
	doAddQuestion();
	break;

	case 'delete_question' :
	doDeleteQuestion();
	break;
}

function doInsert(){ 
	if(isset($_POST['save'])){ 
		global $mydb;
		
		$title = $mydb->escape_value(trim($_POST['Title']));
		$description = $mydb->escape_value(trim($_POST['Description']));
		$classId = !empty($_POST['ClassID']) ? (int) $_POST['ClassID'] : 'NULL';
		$duration = (int) $_POST['Duration'];
		$totalMarks = (float) $_POST['TotalMarks'];
		$passingMarks = (float) $_POST['PassingMarks'];
		$attemptsAllowed = (int) $_POST['AttemptsAllowed'];
		$randomizeQuestions = isset($_POST['RandomizeQuestions']) ? 1 : 0;
		$showResults = isset($_POST['ShowResults']) ? 1 : 0;
		$showCorrectAnswers = isset($_POST['ShowCorrectAnswers']) ? 1 : 0;
		$createdBy = $_SESSION['USERID'];

		$mydb->setQuery("INSERT INTO tblquiz (Title, Description, ClassID, Duration, TotalMarks, PassingMarks, AttemptsAllowed, RandomizeQuestions, ShowResults, ShowCorrectAnswers, CreatedBy) 
			VALUES ('{$title}', '{$description}', {$classId}, '{$duration}', '{$totalMarks}', '{$passingMarks}', '{$attemptsAllowed}', '{$randomizeQuestions}', '{$showResults}', '{$showCorrectAnswers}', '{$createdBy}')");
		
		if ($mydb->executeQuery()) {
			$quizId = $mydb->insert_id();
			message("Quiz has been created successfully. Now add questions.", "success");
			redirect("questions.php?id=" . $quizId);
		} else {
			message("Failed to create quiz.", "error");
			redirect("create.php");
		}
	}  
}

function doEdit(){ 
	if(isset($_POST['save'])){  
		global $mydb;
		$id = (int) $_POST['QuizID'];
		$title = $mydb->escape_value(trim($_POST['Title']));
		$description = $mydb->escape_value(trim($_POST['Description']));
		$classId = !empty($_POST['ClassID']) ? (int) $_POST['ClassID'] : 'NULL';
		$duration = (int) $_POST['Duration'];
		$totalMarks = (float) $_POST['TotalMarks'];
		$passingMarks = (float) $_POST['PassingMarks'];
		$attemptsAllowed = (int) $_POST['AttemptsAllowed'];
		$randomizeQuestions = isset($_POST['RandomizeQuestions']) ? 1 : 0;
		$showResults = isset($_POST['ShowResults']) ? 1 : 0;
		$showCorrectAnswers = isset($_POST['ShowCorrectAnswers']) ? 1 : 0;

		$mydb->setQuery("UPDATE tblquiz SET Title = '{$title}', Description = '{$description}', ClassID = {$classId}, Duration = '{$duration}', TotalMarks = '{$totalMarks}', PassingMarks = '{$passingMarks}', AttemptsAllowed = '{$attemptsAllowed}', RandomizeQuestions = '{$randomizeQuestions}', ShowResults = '{$showResults}', ShowCorrectAnswers = '{$showCorrectAnswers}' WHERE QuizID = '{$id}'");
		
		if ($mydb->executeQuery()) {
			message("Quiz has been updated successfully.", "success");
			redirect("index.php");
		} else {
			message("Failed to update quiz.", "error");
			redirect("edit.php?id=" . $id);
		}
	}
}

function doDelete(){
	$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
	
	if ($id > 0) {
		global $mydb;
		$mydb->setQuery("DELETE FROM tblquizresult WHERE QuizID = '{$id}'");
		$mydb->executeQuery();
		$mydb->setQuery("DELETE FROM tblquizattempt WHERE QuizID = '{$id}'");
		$mydb->executeQuery();
		$mydb->setQuery("DELETE FROM tblquizquestion WHERE QuizID = '{$id}'");
		$mydb->executeQuery();
		$mydb->setQuery("DELETE FROM tblquiz WHERE QuizID = '{$id}' LIMIT 1");
		$mydb->executeQuery();
		message("Quiz has been removed!","info");
		redirect('index.php');
	} else {
		message("Invalid quiz ID.","error");
		redirect('index.php');
	}
}

function doPublish(){
	$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
	
	if ($id > 0) {
		global $mydb;
		$mydb->setQuery("UPDATE tblquiz SET Status = 'published', PublishedAt = NOW() WHERE QuizID = '{$id}'");
		if ($mydb->executeQuery()) {
		/message("Quiz has been published successfully!","success");
			redirect('index.php');
		} else {
			message("Failed to publish quiz.","error");
			redirect('index.php');
		}
	} else {
		message("Invalid quiz ID.","error");
		redirect('index.php');
	}
}

function doAddQuestion(){
	if(isset($_POST['add_question'])){
		global $mydb;
		
		$quizId = (int) $_POST['QuizID'];
		$questionType = $mydb->escape_value($_POST['QuestionType']);
		$questionText = $mydb->escape_value(trim($_POST['QuestionText']));
		$points = (float) $_POST['Points'];
		$explanation = $mydb->escape_value(trim($_POST['Explanation']));
		
		// Handle options based on question type
		$options = null;
		$correctAnswer = null;
		
		if ($questionType == 'mcq') {
			$optionArray = array();
			for ($i = 1; $i <= 4; $i++) {
				if (!empty($_POST['Option' . $i])) {
					$optionArray[] = $mydb->escape_value(trim($_POST['Option' . $i]));
				}
			}
			$options = json_encode($optionArray);
			$correctAnswer = $mydb->escape_value($_POST['CorrectAnswer']);
		} elseif ($questionType == 'coding') {
			$options = $mydb->escape_value(trim($_POST['CodeTemplate']));
			$correctAnswer = $mydb->escape_value(trim($_POST['TestCases']));
		} elseif ($questionType == 'subjective') {
			$correctAnswer = $mydb->escape_value(trim($_POST['ModelAnswer']));
		}
		
		// Get order index
		$mydb->setQuery("SELECT MAX(OrderIndex) as max_order FROM tblquizquestion WHERE QuizID = '{$quizId}'");
		$result = $mydb->loadSingleResult();
		$orderIndex = $result ? ($result->max_order + 1) : 0;
		
		$optionsSql = $options ? "'{$options}'" : 'NULL';
		$correctAnswerSql = $correctAnswer ? "'{$correctAnswer}'" : 'NULL';
		$explanationSql = $explanation ? "'{$explanation}'" : 'NULL';
		
		$mydb->setQuery("INSERT INTO tblquizquestion (QuizID, QuestionType, QuestionText, Options, CorrectAnswer, Points, Explanation, OrderIndex) 
			VALUES ('{$quizId}', '{$questionType}', '{$questionText}', {$optionsSql}, {$correctAnswerSql}, '{$points}', {$explanationSql}, '{$orderIndex}')");
		
		if ($mydb->executeQuery()) {
			message("Question has been added successfully.", "success");
			redirect("questions.php?id=" . $quizId);
		} else {
			message("Failed to add question.", "error");
			redirect("questions.php?id=" . $quizId);
		}
	}
}

function doDeleteQuestion(){
	$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
	$quizId = isset($_GET['quiz_id']) ? (int) $_GET['quiz_id'] : 0;
	
	if ($id > 0 && $quizId > 0) {
		global $mydb;
		$mydb->setQuery("DELETE FROM tblquizquestion WHERE QuestionID = '{$id}' LIMIT 1");
		if ($mydb->executeQuery()) {
			message("Question has been removed!","success");
			redirect('questions.php?id=' . $quizId);
		} else {
			message("Failed to remove question.","error");
			redirect('questions.php?id=' . $quizId);
		}
	} else {
		message("Invalid question ID.","error");
		redirect('index.php');
	}
}
?>
