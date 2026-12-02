<?php
//define the core paths
//Define them as absolute peths to make sure that require_once works as expected

//DIRECTORY_SEPARATOR is a PHP Pre-defined constants:
//(\ for windows, / for Unix)
defined('DS') ? null : define('DS', DIRECTORY_SEPARATOR);

$defaultSiteRoot = !empty($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'].DS.'online-personal-learning-platforms-main'.DS.'online-personal-learning-platforms-main' : dirname(dirname(__FILE__));
defined('SITE_ROOT') ? null : define ('SITE_ROOT', $defaultSiteRoot);

defined('LIB_PATH') ? null : define ('LIB_PATH',SITE_ROOT.DS.'include');

//load the database configuration first.
require_once(LIB_PATH.DS."config.php");
require_once(LIB_PATH.DS."function.php");
require_once(LIB_PATH.DS."session.php");
require_once(LIB_PATH.DS."accounts.php"); 
require_once(LIB_PATH.DS."lessons.php");
require_once(LIB_PATH.DS."exercises.php"); 
require_once(LIB_PATH.DS."autonumbers.php"); 
require_once(LIB_PATH.DS."students.php"); 
//load the database connection
require_once(LIB_PATH.DS."database.php");
require_once(LIB_PATH.DS."forms.php");
require_once(LIB_PATH.DS."platform.php");
require_once(LIB_PATH.DS."classroom.php");
require_once(LIB_PATH.DS."database_agents.php");
require_once(LIB_PATH.DS."agents.php");
require_once(LIB_PATH.DS."sheets_custom.php");
require_once(LIB_PATH.DS."rag_tutor.php");
require_once(LIB_PATH.DS."knowledge_graph.php");

ensure_agent_tables();
ensure_custom_sheet_tables();
ensure_student_profile_columns();
RagTutorEngine::ensure_tables();
KnowledgeGraphEngine::ensure_tables();
?>

