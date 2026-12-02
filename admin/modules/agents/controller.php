<?php
require_once("../../../include/initialize.php");
if (!isset($_SESSION['USERID'])) {
    redirect(web_root . "admin/index.php");
}

$action = (isset($_GET['action']) && $_GET['action'] != '') ? $_GET['action'] : '';

switch ($action) {
    case 'edit_config':
        doEditConfig();
        break;
    case 'override':
        doOverride();
        break;
}

function doEditConfig() {
    if (!isset($_POST['save'])) {
        redirect("route.php");
    }

    $id = (int)$_POST['AgentID'];
    $agentName = $_POST['AgentName'];

    $agent = new Agent();
    $agent->AgentName = $agentName;
    $agent->AgentTitle = $_POST['AgentTitle'];
    $agent->SystemPrompt = $_POST['SystemPrompt'];
    $agent->Model = $_POST['Model'];
    $agent->Temperature = (float)$_POST['Temperature'];
    $agent->Status = $_POST['Status'];

    if ($agent->update($id)) {
        message("Agent configurations saved successfully!", "success");
    } else {
        message("Failed to update agent configurations.", "error");
    }

    redirect("route.php?view=" . $agentName);
}

function doOverride() {
    global $mydb;
    if (!isset($_POST['save_override'])) {
        redirect("route.php");
    }

    $logId = (int)$_POST['LogID'];
    $agentName = $_POST['AgentName'];
    $overrideVal = $mydb->escape_value($_POST['OverrideResponse']);
    $userId = (int)$_SESSION['USERID'];

    $mydb->setQuery("UPDATE tblagent_logs SET OverrideResponse = '{$overrideVal}', OverriddenBy = '{$userId}' WHERE LogID = {$logId}");
    if ($mydb->executeQuery()) {
        message("AI response successfully overridden by Admin.", "success");
    } else {
        message("Failed to override response.", "error");
    }

    redirect("route.php?view=" . $agentName);
}
?>
