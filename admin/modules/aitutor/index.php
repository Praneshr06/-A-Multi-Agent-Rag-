<?php
require_once("../../../include/initialize.php");
if (!isset($_SESSION['USERID'])) {
    redirect(web_root . "admin/index.php");
}

RagTutorEngine::ensure_tables();

$view = (isset($_GET['view']) && $_GET['view'] != '') ? $_GET['view'] : '';
$title = "AI Tutor Training & Knowledge Base";

switch ($view) {
    case 'list':
        $content = 'list.php';
        break;

    case 'add':
        $content = 'add.php';
        break;

    case 'edit':
        $content = 'edit.php';
        break;

    case 'test_bench':
        $content = 'test_bench.php';
        break;

    case 'analytics':
        $content = 'analytics.php';
        break;

    default:
        $content = 'list.php';
        break;
}

require_once("../../navigation/navigations.php");
?>
