<?php
require_once(LIB_PATH . DS . 'database.php');

function ensure_agent_tables() {
    global $mydb;

    $queries = array(
        "CREATE TABLE IF NOT EXISTS `tblagents` (
            `AgentID` int(11) NOT NULL AUTO_INCREMENT,
            `AgentName` varchar(50) NOT NULL,
            `AgentTitle` varchar(100) NOT NULL,
            `SystemPrompt` text NOT NULL,
            `Model` varchar(50) NOT NULL DEFAULT 'gpt-4o',
            `Temperature` float NOT NULL DEFAULT 0.7,
            `Status` varchar(20) NOT NULL DEFAULT 'Active',
            `LastUpdated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`AgentID`),
            UNIQUE KEY `AgentName` (`AgentName`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS `tblagent_logs` (
            `LogID` int(11) NOT NULL AUTO_INCREMENT,
            `AgentName` varchar(50) NOT NULL,
            `StudentID` int(11) NOT NULL DEFAULT 0,
            `ClassID` int(11) NOT NULL DEFAULT 0,
            `LessonID` int(11) NOT NULL DEFAULT 0,
            `Prompt` text NOT NULL,
            `Response` text NOT NULL,
            `ExecutionTime` float NOT NULL DEFAULT 0,
            `OverriddenBy` int(11) NOT NULL DEFAULT 0,
            `OverrideResponse` text DEFAULT NULL,
            `CreatedAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`LogID`),
            KEY `AgentName` (`AgentName`),
            KEY `StudentID` (`StudentID`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    foreach ($queries as $q) {
        $mydb->setQuery($q);
        $mydb->executeQuery();
    }

    // Default agents seed data
    $defaultAgents = array(
        array(
            'name' => 'profile',
            'title' => 'Student Profile Agent',
            'prompt' => 'You are the Student Profile Agent. Analyze grades, attendance, and demographics to provide structured strengths, weaknesses, and academic suggestions.'
        ),
        array(
            'name' => 'assessment',
            'title' => 'Assessment Agent',
            'prompt' => 'You are the Assessment Agent. Generate clean multiple-choice questions based on lesson chapters.'
        ),
        array(
            'name' => 'evaluator',
            'title' => 'Evaluator Agent',
            'prompt' => 'You are the Evaluator Agent. Critique submitted homework, calculate grades, and write actionable improvement feedback.'
        ),
        array(
            'name' => 'optimizer',
            'title' => 'Optimizer Agent',
            'prompt' => 'You are the Optimizer Agent. Analyze performance data and generate custom study schedules and sequential learning paths.'
        ),
        array(
            'name' => 'feedback',
            'title' => 'Feedback Agent',
            'prompt' => 'You are the Feedback Agent. Compile overall student feedback, highlighting subject-level progress and recommendations.'
        ),
        array(
            'name' => 'analyst',
            'title' => 'Analyst Agent',
            'prompt' => 'You are the Analyst Agent. Process aggregated student performance data and return high-level analytical trends.'
        )
    );

    foreach ($defaultAgents as $agent) {
        $mydb->setQuery("SELECT COUNT(*) as count FROM tblagents WHERE AgentName = '{$agent['name']}'");
        $res = $mydb->loadSingleResult();
        if ($res->count == 0) {
            $title = $mydb->escape_value($agent['title']);
            $prompt = $mydb->escape_value($agent['prompt']);
            $mydb->setQuery("INSERT INTO tblagents (AgentName, AgentTitle, SystemPrompt, Model, Temperature, Status) 
                VALUES ('{$agent['name']}', '{$title}', '{$prompt}', 'gpt-4o', 0.7, 'Active')");
            $mydb->executeQuery();
        }
    }
}
?>
