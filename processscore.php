<?php
require_once("include/initialize.php");  
$score = 0;
$studentid = $_SESSION['StudentID'];
$lessonid = $_POST['LessonID'];

$sql = "Update tblscore Set Submitted = 1 WHERE LessonID='{$lessonid}' and StudentID='{$studentid}'";
$mydb->setQuery($sql);
$mydb->executeQuery();

$sql = "SELECT SUM(Score) as 'SCORE' FROM tblscore  WHERE LessonID='{$lessonid}' and StudentID='{$studentid}'";
$mydb->setQuery($sql);
$res = $mydb->loadSingleResult();
$score  = $res->SCORE;




message("Exercises already submitted.","sucess");

// Execute the 6 AI Agents Live Flow Pipeline on test completion
if (class_exists('Agent')) {
    try {
        Agent::run_live_pipeline($studentid, $lessonid, $score);
    } catch (Exception $e) {
        // Continue gracefully if pipeline logging encounters any edge case
    }
}

redirect("index.php?q=quizresult&id={$lessonid}&score={$score}");
?>