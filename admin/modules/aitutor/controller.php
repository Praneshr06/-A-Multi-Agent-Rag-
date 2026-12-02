<?php
require_once("../../../include/initialize.php");
admin_confirm_logged_in();

$action = (isset($_GET['action']) && $_GET['action'] != '') ? $_GET['action'] : '';

switch ($action) {
    case 'add':
        doInsert();
        break;

    case 'edit':
        doEdit();
        break;

    case 'delete':
        doDelete();
        break;

    case 'seed_all':
        doSeedAll();
        break;

    case 'clear_all':
        doClearAll();
        break;

    default:
        redirect('index.php');
        break;
}

function doInsert() {
    global $mydb;
    if (isset($_POST['save'])) {
        $domain = trim($_POST['Domain']);
        $topic = trim($_POST['Topic']);
        $category = trim($_POST['Category']);
        $keywords = trim($_POST['Keywords']);
        $content = trim($_POST['Content']);
        $code = trim($_POST['CodeSnippet']);
        $practiceQ = trim($_POST['PracticeQuestion']);
        $difficulty = trim($_POST['Difficulty']);
        $createdBy = isset($_SESSION['NAME']) ? $_SESSION['NAME'] : 'Administrator';

        if (empty($domain) || empty($topic) || empty($content)) {
            message("Domain, Topic, and Content are required fields.", "error");
            redirect('index.php?view=add');
            return;
        }

        $domainEsc = $mydb->escape_value($domain);
        $topicEsc = $mydb->escape_value($topic);
        $categoryEsc = $mydb->escape_value($category ?: 'Core Curriculum');
        $keywordsEsc = $mydb->escape_value($keywords);
        $contentEsc = $mydb->escape_value($content);
        $codeEsc = $mydb->escape_value($code);
        $practiceQEsc = $mydb->escape_value($practiceQ);
        $difficultyEsc = $mydb->escape_value($difficulty ?: 'Intermediate');
        $createdByEsc = $mydb->escape_value($createdBy);

        $sql = "INSERT INTO `tblaitutor_knowledge` 
                (`Domain`, `Topic`, `Category`, `Keywords`, `Content`, `CodeSnippet`, `PracticeQuestion`, `Difficulty`, `CreatedBy`, `CreatedAt`)
                VALUES ('{$domainEsc}', '{$topicEsc}', '{$categoryEsc}', '{$keywordsEsc}', '{$contentEsc}', '{$codeEsc}', '{$practiceQEsc}', '{$difficultyEsc}', '{$createdByEsc}', NOW())";
        $mydb->setQuery($sql);
        $mydb->executeQuery();

        message("New Knowledge Base topic '{$topic}' trained and added successfully!", "success");
        redirect('index.php');
    }
}

function doEdit() {
    global $mydb;
    if (isset($_POST['save'])) {
        $id = (int)$_POST['KnowledgeID'];
        $domain = trim($_POST['Domain']);
        $topic = trim($_POST['Topic']);
        $category = trim($_POST['Category']);
        $keywords = trim($_POST['Keywords']);
        $content = trim($_POST['Content']);
        $code = trim($_POST['CodeSnippet']);
        $practiceQ = trim($_POST['PracticeQuestion']);
        $difficulty = trim($_POST['Difficulty']);

        if ($id <= 0 || empty($domain) || empty($topic) || empty($content)) {
            message("Invalid data or required fields missing.", "error");
            redirect('index.php');
            return;
        }

        $domainEsc = $mydb->escape_value($domain);
        $topicEsc = $mydb->escape_value($topic);
        $categoryEsc = $mydb->escape_value($category ?: 'Core Curriculum');
        $keywordsEsc = $mydb->escape_value($keywords);
        $contentEsc = $mydb->escape_value($content);
        $codeEsc = $mydb->escape_value($code);
        $practiceQEsc = $mydb->escape_value($practiceQ);
        $difficultyEsc = $mydb->escape_value($difficulty ?: 'Intermediate');

        $sql = "UPDATE `tblaitutor_knowledge` SET 
                `Domain` = '{$domainEsc}',
                `Topic` = '{$topicEsc}',
                `Category` = '{$categoryEsc}',
                `Keywords` = '{$keywordsEsc}',
                `Content` = '{$contentEsc}',
                `CodeSnippet` = '{$codeEsc}',
                `PracticeQuestion` = '{$practiceQEsc}',
                `Difficulty` = '{$difficultyEsc}',
                `UpdatedAt` = NOW()
                WHERE `KnowledgeID` = {$id}";
        $mydb->setQuery($sql);
        $mydb->executeQuery();

        message("Knowledge Base topic '{$topic}' updated successfully!", "success");
        redirect('index.php');
    }
}

function doDelete() {
    global $mydb;
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $mydb->setQuery("DELETE FROM `tblaitutor_knowledge` WHERE `KnowledgeID` = {$id}");
        $mydb->executeQuery();
        message("Knowledge Base topic deleted.", "info");
    }
    redirect('index.php');
}

function doSeedAll() {
    RagTutorEngine::ensure_tables();
    $count = RagTutorEngine::seed_training_pack(true);
    message("Successfully trained and seeded {$count} comprehensive multi-domain academic modules!", "success");
    redirect('index.php');
}

function doClearAll() {
    global $mydb;
    $mydb->setQuery("TRUNCATE TABLE `tblaitutor_knowledge`");
    $mydb->executeQuery();
    message("All knowledge base entries cleared.", "info");
    redirect('index.php');
}
