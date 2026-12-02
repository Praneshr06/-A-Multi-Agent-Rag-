<?php
require_once("../include/initialize.php");

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['StudentID'])) {
    echo json_encode(array('status' => 'error', 'message' => 'Not authenticated'));
    exit;
}

$studentId = (int)$_SESSION['StudentID'];
$lessonId = isset($_POST['lesson_id']) ? (int)$_POST['lesson_id'] : 0;
$score = isset($_POST['score']) ? (float)$_POST['score'] : null;

// Run the 6-agent live flow:
// Assessment -> Evaluator -> Profile Update -> Analyst -> Optimizer -> Feedback
$pipelineOutput = Agent::run_live_pipeline($studentId, $lessonId, $score, true);
$pipelineOutput['summary'] = Agent::get_student_agent_summary($studentId);

echo json_encode($pipelineOutput);
exit;
