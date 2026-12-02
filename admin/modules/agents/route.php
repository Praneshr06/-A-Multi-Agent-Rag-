<?php
require_once("../../../include/initialize.php");
if (!isset($_SESSION['USERID'])) {
    redirect(web_root . "admin/index.php");
}

$view = (isset($_GET['view']) && $_GET['view'] != '') ? $_GET['view'] : '';

switch ($view) {
    case 'profile':
        $title = 'Student Profile Agent';
        $content = 'student_profile_agent.php';
        break;
    case 'assessment':
        $title = 'Assessment Agent';
        $content = 'assessment_agent.php';
        break;
    case 'evaluator':
        $title = 'Evaluator Agent';
        $content = 'evaluator_agent.php';
        break;
    case 'optimizer':
        $title = 'Optimizer Agent';
        $content = 'optimizer_agent.php';
        break;
    case 'feedback':
        $title = 'Feedback Agent';
        $content = 'feedback_agent.php';
        break;
    case 'analyst':
        $title = 'Analyst Agent';
        $content = 'analyst_agent.php';
        break;
    default:
        $title = 'AI Agents Dashboard';
        $content = 'index.php';
        break;
}

require_once("../../navigation/navigations.php");
?>
