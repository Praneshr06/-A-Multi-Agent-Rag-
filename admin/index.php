<?php 
require_once("../include/initialize.php");

if (!isset($_SESSION['USERID'])) {
    redirect(web_root . "admin/login.php");
} 

$content = 'home.php';
$view = isset($_GET['page']) && $_GET['page'] != '' ? $_GET['page'] : '';

switch ($view) {  
    case 'dashboard':
        $content = 'dashboard.php';
        break;
    default:
        $content = 'home.php';
        break;
}

require_once("navigation/navigations.php");
?>
