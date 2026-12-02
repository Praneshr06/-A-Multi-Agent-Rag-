<?php
require_once("../../../include/initialize.php");

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['USERID'])) {
    echo json_encode(array('status' => 'error', 'message' => 'Not authenticated as admin'));
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : 'run';
$studentId = isset($_POST['student_id']) ? (int)$_POST['student_id'] : (isset($_GET['student_id']) ? (int)$_GET['student_id'] : 1);

if ($action === 'summary') {
    $summary = Agent::get_student_agent_summary($studentId);
    echo json_encode(array(
        'status' => 'success',
        'student_id' => $studentId,
        'summary' => $summary
    ));
    exit;
}

// Run the full 6-agent live flow for the selected student
$pipelineOutput = Agent::run_live_pipeline($studentId, 0, null, true);
$summary = Agent::get_student_agent_summary($studentId);

echo json_encode(array(
    'status' => 'success',
    'pipeline' => $pipelineOutput,
    'summary' => $summary
));
exit;
