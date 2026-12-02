<?php
require_once("include/initialize.php");

if (!isset($_SESSION['StudentID'])) {
    redirect("login.php");
}

$studentId = (int) $_SESSION['StudentID'];
$classId = isset($_GET['class_id']) ? (int) $_GET['class_id'] : 0;

// Handle AJAX Chat Request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'clear_history') {
        global $mydb;
        $classFilter = $classId > 0 ? "AND ClassID = '{$classId}'" : "";
        $mydb->setQuery("DELETE FROM `tblaitutor` WHERE `StudentID` = {$studentId} {$classFilter}");
        $mydb->executeQuery();
        echo json_encode(array('success' => true));
        exit;
    }

    if (isset($_POST['send_message'])) {
        $message = isset($_POST['message']) ? trim($_POST['message']) : '';
        $postClassId = isset($_POST['class_id']) ? (int)$_POST['class_id'] : $classId;

        $result = RagTutorEngine::process_query($studentId, $message, $postClassId);
        echo json_encode($result);
        exit;
    }
}

// Fetch Student Profile
global $mydb;
$mydb->setQuery("SELECT * FROM `tblstudent` WHERE `StudentID` = {$studentId} LIMIT 1");
$student = $mydb->loadSingleResult();

// Fetch Enrolled Classrooms
$studentClasses = Classroom::student_classes($studentId);

// Fetch Chat History
$classFilter = $classId > 0 ? "AND ClassID = '{$classId}'" : "";
$mydb->setQuery("SELECT * FROM `tblaitutor` WHERE `StudentID` = '{$studentId}' {$classFilter} ORDER BY CreatedAt ASC LIMIT 100");
$chatHistory = $mydb->loadResultList() ?: array();

// Ensure all RAG AI Tutor tables and columns are initialized
RagTutorEngine::ensure_tables();

$mydb->setQuery("SELECT COUNT(*) AS c FROM `tbllesson`");
$totalLessons = (int)$mydb->loadSingleResult()->c;

$mydb->setQuery("SELECT COUNT(*) AS c FROM `tblclasswork`");
$totalClassworks = (int)$mydb->loadSingleResult()->c;

$mydb->setQuery("SELECT COUNT(*) AS c FROM `tblaitutor_knowledge`");
$totalKnowledge = (int)$mydb->loadSingleResult()->c;

// Fetch All Active Trained Topics from Database for Directory Explorer
$allTrainedTopics = array();
$mydb->setQuery("SHOW COLUMNS FROM `tblaitutor_knowledge` LIKE 'IsActive'");
$hasIsActive = $mydb->loadSingleResult();

if ($hasIsActive) {
    $mydb->setQuery("SELECT * FROM `tblaitutor_knowledge` WHERE `IsActive` = 1 ORDER BY `Category` ASC, `Topic` ASC");
    $allTrainedTopics = $mydb->loadResultList() ?: array();
} else {
    $mydb->setQuery("SELECT * FROM `tblaitutor_knowledge` ORDER BY `Category` ASC, `Topic` ASC");
    $allTrainedTopics = $mydb->loadResultList() ?: array();
}

// Extract unique categories and counts
$directoryCategories = array();
foreach ($allTrainedTopics as $top) {
    $cat = !empty($top->Category) ? $top->Category : 'General';
    if (!isset($directoryCategories[$cat])) {
        $directoryCategories[$cat] = 0;
    }
    $directoryCategories[$cat]++;
}
ksort($directoryCategories);
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
  <div>
    <h1><i class="fa fa-robot" style="color: #6366f1;"></i> RAG AI Smart Tutor</h1>
    <ol class="breadcrumb">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php?q=agents">AI Hub</a></li>
      <li class="active">AI Tutor</li>
    </ol>
  </div>
  <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
    <button type="button" class="btn btn-default" data-toggle="modal" data-target="#allTopicsModal" style="font-weight: 700; border-radius: 8px; border: 1px solid #c7d2fe; color: #4338ca; background: #eef2ff;">
      <i class="fa fa-book"></i> 📚 All Topics Directory (<?php echo count($allTrainedTopics); ?>)
    </button>
    <a href="index.php?q=knowledge-graph" class="btn btn-default" style="font-weight: 700; border-radius: 8px; border: 1px solid #c7d2fe; color: #4338ca; background: #eef2ff;">
      <i class="fa fa-sitemap"></i> 🌐 Knowledge Graph
    </a>
    <a href="index.php?q=hub-classroom" class="btn btn-default" style="font-weight: 600; border-radius: 8px;">
      <i class="fa fa-graduation-cap"></i> Classrooms
    </a>
    <a href="index.php?q=agents" class="btn btn-primary" style="font-weight: 600; border-radius: 8px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none;">
      <i class="fa fa-th-large"></i> AI Hub
    </a>
  </div>
</div>

<div class="row">
  <!-- Left Sidebar: RAG Knowledge Base Scope & Settings -->
  <div class="col-md-4">
    <!-- Active Course Context Card -->
    <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.04); margin-bottom: 20px;">
      <h4 style="margin: 0 0 12px 0; font-weight: 700; color: #1e293b; font-size: 15px;">
        <i class="fa fa-filter" style="color: #6366f1;"></i> Classroom Scope
      </h4>
      <p style="font-size: 12px; color: #64748b; margin-bottom: 12px;">
        Choose a classroom to ground the RAG engine in that course's exact lessons and classwork:
      </p>
      <select id="classScopeSelect" class="form-control" onchange="switchClassScope()" style="border-radius: 8px; font-weight: 600; margin-bottom: 15px;">
        <option value="0" <?php echo ($classId === 0) ? 'selected' : ''; ?>>🌐 All Enrolled Courses &amp; General Syllabus</option>
        <?php foreach ($studentClasses as $c) : ?>
          <option value="<?php echo (int)$c->ClassID; ?>" <?php echo ($classId === (int)$c->ClassID) ? 'selected' : ''; ?>>
            🎓 <?php echo htmlspecialchars($c->ClassName); ?>
          </option>
        <?php endforeach; ?>
      </select>

      <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; font-size: 12px; color: #475569;">
        <div style="font-weight: 700; color: #1e293b; margin-bottom: 6px;"><i class="fa fa-database"></i> Indexed Knowledge Base:</div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
          <span>📚 Course Lessons:</span>
          <strong><?php echo $totalLessons; ?> documents</strong>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
          <span>📝 Classwork &amp; Tasks:</span>
          <strong><?php echo $totalClassworks; ?> items</strong>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
          <span>🧠 Trained Domain Modules:</span>
          <strong class="text-primary"><?php echo $totalKnowledge; ?> active topics</strong>
        </div>
        <div style="display: flex; justify-content: space-between;">
          <span>⚡ RAG Pipeline:</span>
          <span class="label label-success" style="font-size: 10px;">Multi-Source Active</span>
        </div>
      </div>
    </div>

    <!-- Suggested Topics Card with Category Tabs -->
    <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.04); margin-bottom: 20px;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
        <h4 style="margin: 0; font-weight: 700; color: #1e293b; font-size: 15px;">
          <i class="fa fa-lightbulb-o" style="color: #f59e0b;"></i> Topic Explorer
        </h4>
        <button type="button" class="btn btn-xs btn-primary" data-toggle="modal" data-target="#allTopicsModal" style="border-radius: 6px; font-weight: 700; font-size: 11px;">
          <i class="fa fa-th-list"></i> View All (<?php echo count($allTrainedTopics); ?>)
        </button>
      </div>

      <!-- Quick Modal Open Banner Button -->
      <button type="button" class="btn btn-info btn-block" data-toggle="modal" data-target="#allTopicsModal" style="border-radius: 8px; font-weight: 700; padding: 9px 14px; margin-bottom: 14px; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); border: none; box-shadow: 0 3px 6px rgba(79, 70, 229, 0.25); color: white; font-size: 12.5px;">
        <i class="fa fa-search"></i> 📚 Browse &amp; Search All Topics Directory
      </button>

      <!-- Category Filter Pills -->
      <div style="display: flex; gap: 4px; flex-wrap: wrap; margin-bottom: 12px;">
        <button type="button" onclick="showPromptCategory('all')" class="btn btn-xs btn-primary prompt-cat-btn" id="pcat_all" style="border-radius: 12px; font-size: 10.5px; font-weight: 600;">All</button>
        <button type="button" onclick="showPromptCategory('ai')" class="btn btn-xs btn-default prompt-cat-btn" id="pcat_ai" style="border-radius: 12px; font-size: 10.5px; font-weight: 600;">🧠 AI &amp; ML</button>
        <button type="button" onclick="showPromptCategory('web')" class="btn btn-xs btn-default prompt-cat-btn" id="pcat_web" style="border-radius: 12px; font-size: 10.5px; font-weight: 600;">🌐 Web/Sec</button>
        <button type="button" onclick="showPromptCategory('db')" class="btn btn-xs btn-default prompt-cat-btn" id="pcat_db" style="border-radius: 12px; font-size: 10.5px; font-weight: 600;">🗄️ SQL</button>
        <button type="button" onclick="showPromptCategory('algo')" class="btn btn-xs btn-default prompt-cat-btn" id="pcat_algo" style="border-radius: 12px; font-size: 10.5px; font-weight: 600;">⚡ Algo/OS</button>
        <button type="button" onclick="showPromptCategory('stem')" class="btn btn-xs btn-default prompt-cat-btn" id="pcat_stem" style="border-radius: 12px; font-size: 10.5px; font-weight: 600;">📐 STEM</button>
        <button type="button" onclick="showPromptCategory('study')" class="btn btn-xs btn-default prompt-cat-btn" id="pcat_study" style="border-radius: 12px; font-size: 10.5px; font-weight: 600;">🎯 Study</button>
      </div>

      <div id="promptsContainer" style="display: flex; flex-direction: column; gap: 7px; max-height: 280px; overflow-y: auto;">
        <!-- AI / ML Prompts -->
        <button type="button" class="btn btn-default btn-sm pchip pchip-ai" onclick="sendQuickPrompt('How does Backpropagation work in Neural Networks and what are ReLU activation functions?')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          🧠 <strong>Neural Networks:</strong> Backprop &amp; ReLU
        </button>
        <button type="button" class="btn btn-default btn-sm pchip pchip-ai" onclick="sendQuickPrompt('Explain Retrieval-Augmented Generation (RAG) and how Embeddings work')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          🤖 <strong>GenAI &amp; RAG:</strong> Vector Embeddings
        </button>

        <!-- Web & Security Prompts -->
        <button type="button" class="btn btn-default btn-sm pchip pchip-web" onclick="sendQuickPrompt('Explain REST API HTTP methods and status codes like 200, 401, 403, 500')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          🌐 <strong>REST APIs:</strong> HTTP Methods &amp; Status Codes
        </button>
        <button type="button" class="btn btn-default btn-sm pchip pchip-web" onclick="sendQuickPrompt('How to prevent SQL Injection using Prepared Statements and XSS with sanitization?')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          🛡️ <strong>Security:</strong> SQL Injection &amp; XSS Defense
        </button>

        <!-- Database Prompts -->
        <button type="button" class="btn btn-default btn-sm pchip pchip-db" onclick="sendQuickPrompt('Explain 1NF, 2NF, 3NF and BCNF Database Normalization with examples')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          🗄️ <strong>DBMS:</strong> 1NF, 2NF, 3NF Normalization
        </button>
        <button type="button" class="btn btn-default btn-sm pchip pchip-db" onclick="sendQuickPrompt('What are ACID properties and how do B-Tree indexes speed up queries?')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          ⚡ <strong>SQL ACID:</strong> Transactions &amp; B-Trees
        </button>

        <!-- Algo & OS Prompts -->
        <button type="button" class="btn btn-default btn-sm pchip pchip-algo" onclick="sendQuickPrompt('What are the 4 Coffman conditions for Deadlocks and how does Banker\'s Algorithm work?')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          ⚙️ <strong>OS:</strong> Deadlocks &amp; Coffman Conditions
        </button>
        <button type="button" class="btn btn-default btn-sm pchip pchip-algo" onclick="sendQuickPrompt('Explain Time Complexity and Big-O notation of Binary Search vs Merge Sort')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          ⚡ <strong>Algorithms:</strong> Big-O Time Complexity
        </button>
        <button type="button" class="btn btn-default btn-sm pchip pchip-algo" onclick="sendQuickPrompt('How to solve the 0/1 Knapsack problem using Dynamic Programming?')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          🧩 <strong>DP:</strong> 0/1 Knapsack Tabulation
        </button>
        <button type="button" class="btn btn-default btn-sm pchip pchip-algo" onclick="sendQuickPrompt('Explain the SOLID design principles in Object-Oriented Software Design')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          📐 <strong>Software Eng:</strong> SOLID Principles
        </button>

        <!-- STEM Prompts -->
        <button type="button" class="btn btn-default btn-sm pchip pchip-stem" onclick="sendQuickPrompt('Explain Ohm\'s Law, Kirchhoff\'s Laws (KVL/KCL), and resistors in parallel')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          ⚡ <strong>Physics:</strong> Ohm's Law &amp; KVL/KCL Circuits
        </button>
        <button type="button" class="btn btn-default btn-sm pchip pchip-stem" onclick="sendQuickPrompt('Explain Linear Algebra Matrix Multiplication and Determinants')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          📐 <strong>Math:</strong> Matrix Determinants &amp; Vectors
        </button>
        <button type="button" class="btn btn-default btn-sm pchip pchip-stem" onclick="sendQuickPrompt('Summarize the main themes and rhetorical devices in Homer\'s Iliad and Odyssey')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          📖 <strong>Literature:</strong> Homeric Epics Analysis
        </button>

        <!-- Study Prompts -->
        <button type="button" class="btn btn-default btn-sm pchip pchip-study" onclick="sendQuickPrompt('How to use Active Recall, Spaced Repetition, and the Feynman Technique for exam preparation?')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          🎯 <strong>Study Skills:</strong> Active Recall &amp; Feynman
        </button>
        <button type="button" class="btn btn-default btn-sm pchip pchip-study" onclick="sendQuickPrompt('What assignments or homework deadlines are coming up?')" style="text-align: left; border-radius: 8px; font-size: 12px; white-space: normal;">
          📅 <strong>Deadlines:</strong> Upcoming Classwork
        </button>
      </div>
    </div>
  </div>

  <!-- Right Side: Interactive RAG Chat Window -->
  <div class="col-md-8">
    <div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; display: flex; flex-direction: column; height: 680px;">
      <!-- Chat Header -->
      <div style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); color: white; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 12px;">
          <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fa fa-robot"></i>
          </div>
          <div>
            <h3 style="margin: 0; font-size: 16px; font-weight: 800; color: white;">RAG AI Course Tutor</h3>
            <div style="font-size: 11.5px; opacity: 0.85;">Retrieval-Augmented Pedagogical Engine</div>
          </div>
        </div>
        <div>
          <button type="button" onclick="clearTutorChat()" class="btn btn-xs btn-default" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25); color: white; font-weight: 600; border-radius: 6px;" title="Clear chat history">
            <i class="fa fa-trash"></i> Clear Chat
          </button>
        </div>
      </div>

      <!-- Messages Stream -->
      <div id="ragChatStream" style="flex: 1; overflow-y: auto; padding: 20px; background: #f8fafc;">
        <?php if (count($chatHistory) > 0) : ?>
          <?php foreach ($chatHistory as $ch) : ?>
            <!-- User Message -->
            <div style="display: flex; justify-content: flex-end; margin-bottom: 16px;">
              <div style="background: #4f46e5; color: white; padding: 12px 18px; border-radius: 16px 16px 2px 16px; max-width: 78%; font-size: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); word-break: break-word;">
                <?php echo htmlspecialchars($ch->Message); ?>
                <div style="font-size: 10.5px; opacity: 0.75; text-align: right; margin-top: 4px;">
                  <?php echo date('h:i A', strtotime($ch->CreatedAt)); ?>
                </div>
              </div>
            </div>

            <!-- AI Response -->
            <div style="display: flex; justify-content: flex-start; margin-bottom: 20px;">
              <div style="background: white; border: 1px solid #e2e8f0; color: #1e293b; padding: 18px 20px; border-radius: 16px 16px 16px 2px; max-width: 92%; font-size: 13.5px; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
                  <span style="font-weight: 700; color: #4f46e5; font-size: 12px; display: flex; align-items: center; gap: 6px;">
                    <i class="fa fa-robot"></i> RAG AI Tutor
                  </span>
                  <span style="font-size: 11px; color: #94a3b8;">
                    <?php echo date('M d, h:i A', strtotime($ch->CreatedAt)); ?>
                  </span>
                </div>
                <?php echo $ch->Response; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else : ?>
          <div id="ragEmptyState" style="text-align: center; padding: 60px 20px; color: #94a3b8;">
            <div style="width: 70px; height: 70px; border-radius: 50%; background: #e0e7ff; color: #4338ca; display: inline-flex; align-items: center; justify-content: center; font-size: 32px; margin-bottom: 16px;">
              <i class="fa fa-graduation-cap"></i>
            </div>
            <h3 style="color: #1e293b; font-weight: 800; font-size: 18px; margin: 0 0 8px 0;">Welcome to RAG AI Smart Tutor!</h3>
            <p style="max-width: 480px; margin: 0 auto 20px; font-size: 13.5px; line-height: 1.6;">
              I retrieve relevant lessons, sample questions, and domain knowledge from your coursework to provide accurate, step-by-step tutoring.
            </p>
            <div style="display: inline-flex; gap: 8px; flex-wrap: wrap; justify-content: center;">
              <span class="label label-info" style="font-size: 11px; padding: 4px 10px; border-radius: 6px;"><i class="fa fa-search"></i> Context Retrieval</span>
              <span class="label label-primary" style="font-size: 11px; padding: 4px 10px; border-radius: 6px;"><i class="fa fa-book"></i> Syllabus Grounding</span>
              <span class="label label-success" style="font-size: 11px; padding: 4px 10px; border-radius: 6px;"><i class="fa fa-code"></i> Code &amp; Concept Explanations</span>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Input Bar -->
      <div style="padding: 16px 20px; background: white; border-top: 1px solid #e2e8f0;">
        <form onsubmit="submitRagMessage(event)" id="ragTutorForm">
          <div style="display: flex; gap: 10px; align-items: center;">
            <input type="text" id="ragQueryInput" class="form-control" placeholder="Ask a concept, homework problem, or lesson question..." required autocomplete="off" style="border-radius: 24px; padding: 12px 18px; font-size: 14px; border: 1px solid #cbd5e1;">
            <button type="submit" id="ragSubmitBtn" class="btn btn-primary" style="font-weight: 700; border-radius: 24px; padding: 12px 24px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none; white-space: nowrap;">
              <i class="fa fa-paper-plane"></i> Send Query
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ALL TOPICS KNOWLEDGE DIRECTORY MODAL -->
<div class="modal fade" id="allTopicsModal" tabindex="-1" role="dialog" aria-labelledby="allTopicsModalLabel">
  <div class="modal-dialog modal-lg" role="document" style="width: 92%; max-width: 1120px; margin: 30px auto;">
    <div class="modal-content" style="border-radius: 14px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);">
      <!-- Modal Header -->
      <div class="modal-header" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 60%, #4338ca 100%); color: white; padding: 18px 24px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; opacity: 0.85; font-size: 24px; text-shadow: none;">&times;</button>
        <div style="display: flex; align-items: center; gap: 12px;">
          <div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fa fa-book"></i>
          </div>
          <div>
            <h4 class="modal-title" id="allTopicsModalLabel" style="font-weight: 800; font-size: 18px; margin: 0; color: white;">
              Academic &amp; Engineering Knowledge Directory
            </h4>
            <div style="font-size: 12px; opacity: 0.85; margin-top: 2px;">
              <?php echo count($allTrainedTopics); ?> Verified Modules across <?php echo count($directoryCategories); ?> Disciplines • 1-Click Tutor Prompts
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Body -->
      <div class="modal-body" style="background: #f8fafc; padding: 22px; max-height: calc(85vh - 140px); overflow-y: auto;">
        <!-- Search and Filter Bar -->
        <div style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 16px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
          <div class="row">
            <div class="col-md-8" style="margin-bottom: 10px;">
              <div class="input-group">
                <span class="input-group-addon" style="background: #f8fafc; border-right: none; border-radius: 20px 0 0 20px; border-color: #cbd5e1;">
                  <i class="fa fa-search text-primary"></i>
                </span>
                <input type="text" id="dirSearchInput" class="form-control" onkeyup="filterDirectoryCards()" placeholder="Search by topic title, keyword, formula, algorithm, or concept (e.g., Newton, B-Tree, RAG, TCP, Knapsack)..." style="border-left: none; border-radius: 0 20px 20px 0; border-color: #cbd5e1; font-size: 13.5px; height: 42px;">
              </div>
            </div>
            <div class="col-md-4" style="margin-bottom: 10px; text-align: right; display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
              <span style="font-size: 13px; color: #64748b; font-weight: 600;">Showing:</span>
              <span id="dirCountBadge" class="label label-primary" style="font-size: 12px; padding: 6px 12px; border-radius: 12px;">
                <?php echo count($allTrainedTopics); ?> Topics
              </span>
            </div>
          </div>

          <!-- Category Filter Pills in Modal -->
          <div style="display: flex; gap: 6px; flex-wrap: wrap; margin-top: 8px;" id="dirCategoryFilterGroup">
            <button type="button" onclick="setDirCategory('all', this)" class="btn btn-xs btn-primary dir-cat-btn" style="border-radius: 12px; font-weight: 700; padding: 4px 10px;">
              🌟 All (<?php echo count($allTrainedTopics); ?>)
            </button>
            <?php foreach ($directoryCategories as $catName => $count): ?>
              <button type="button" onclick="setDirCategory('<?php echo htmlspecialchars($catName, ENT_QUOTES); ?>', this)" class="btn btn-xs btn-default dir-cat-btn" style="border-radius: 12px; font-weight: 600; padding: 4px 10px;">
                <?php echo htmlspecialchars($catName); ?> (<?php echo $count; ?>)
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Topics Grid -->
        <div class="row" id="directoryCardsGrid">
          <?php foreach ($allTrainedTopics as $topic): ?>
            <?php
              $category = !empty($topic->Category) ? $topic->Category : 'General';
              $difficulty = !empty($topic->Difficulty) ? $topic->Difficulty : 'Beginner';
              $diffClass = ($difficulty === 'Beginner') ? 'label-success' : (($difficulty === 'Intermediate') ? 'label-info' : 'label-warning');
              $keywords = !empty($topic->Keywords) ? $topic->Keywords : '';
              $hasCode = !empty($topic->CodeSnippet);
              $summary = !empty($topic->Content) ? strip_tags($topic->Content) : '';
              if (strlen($summary) > 160) {
                  $summary = substr($summary, 0, 160) . '...';
              }
              $safeTopic = htmlspecialchars($topic->Topic, ENT_QUOTES);
              $safeDomain = htmlspecialchars($topic->Domain, ENT_QUOTES);
            ?>
            <div class="col-md-6 dir-topic-col" 
                 data-category="<?php echo htmlspecialchars($category, ENT_QUOTES); ?>"
                 data-topic="<?php echo strtolower(htmlspecialchars($topic->Topic, ENT_QUOTES)); ?>"
                 data-domain="<?php echo strtolower(htmlspecialchars($topic->Domain, ENT_QUOTES)); ?>"
                 data-keywords="<?php echo strtolower(htmlspecialchars($keywords, ENT_QUOTES)); ?>"
                 data-content="<?php echo strtolower(htmlspecialchars($summary, ENT_QUOTES)); ?>"
                 style="margin-bottom: 16px;">
              <div class="topic-dir-card" style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; height: 100%; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 1px 3px rgba(0,0,0,0.03); transition: transform 0.15s ease, box-shadow 0.15s ease;">
                <div>
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px;">
                    <span class="label label-primary" style="font-size: 10.5px; border-radius: 6px; font-weight: 600;">
                      <?php echo htmlspecialchars($category); ?>
                    </span>
                    <div style="display: flex; gap: 4px;">
                      <?php if ($hasCode): ?>
                        <span class="label label-default" style="font-size: 10px; border-radius: 4px; background: #f1f5f9; color: #475569;" title="Contains Code or Formula">
                          <i class="fa fa-code"></i> Code
                        </span>
                      <?php endif; ?>
                      <span class="label <?php echo $diffClass; ?>" style="font-size: 10px; border-radius: 4px;">
                        <?php echo htmlspecialchars($difficulty); ?>
                      </span>
                    </div>
                  </div>

                  <h5 style="font-weight: 800; color: #1e293b; font-size: 14.5px; margin: 0 0 4px 0; line-height: 1.35;">
                    <?php echo htmlspecialchars($topic->Topic); ?>
                  </h5>
                  <div style="font-size: 11.5px; color: #64748b; margin-bottom: 10px; font-weight: 500;">
                    <i class="fa fa-folder-open-o"></i> <?php echo htmlspecialchars($topic->Domain); ?>
                  </div>

                  <p style="font-size: 12.5px; color: #475569; line-height: 1.5; margin-bottom: 12px;">
                    <?php echo htmlspecialchars($summary); ?>
                  </p>

                  <?php if (!empty($topic->PracticeQuestion)): ?>
                    <div style="background: #f8fafc; border-left: 3px solid #6366f1; padding: 6px 10px; border-radius: 0 6px 6px 0; font-size: 11.5px; color: #475569; margin-bottom: 12px;">
                      <strong style="color: #4338ca;"><i class="fa fa-question-circle"></i> Quiz Check:</strong> 
                      <?php echo htmlspecialchars($topic->PracticeQuestion); ?>
                    </div>
                  <?php endif; ?>
                </div>

                <div style="display: flex; gap: 8px; justify-content: flex-end; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 12px; margin-top: 6px;">
                  <button type="button" class="btn btn-default btn-xs" onclick="copyTopicPrompt('<?php echo $safeTopic; ?>')" style="border-radius: 6px; font-size: 11px; color: #475569;">
                    <i class="fa fa-copy"></i> Copy Prompt
                  </button>
                  <button type="button" class="btn btn-primary btn-xs" onclick="launchTopicPrompt('<?php echo $safeTopic; ?>')" style="border-radius: 6px; font-weight: 700; font-size: 11.5px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none; padding: 5px 12px;">
                    <i class="fa fa-bolt"></i> Ask AI Tutor
                  </button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div id="dirEmptyState" style="display: none; text-align: center; padding: 40px 20px; color: #94a3b8;">
          <i class="fa fa-search" style="font-size: 36px; margin-bottom: 12px; color: #cbd5e1;"></i>
          <h4 style="font-weight: 700; color: #475569;">No topics matched your search query</h4>
          <p style="font-size: 13px;">Try searching for a different keyword, concept, or select 'All Categories'.</p>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer" style="background: white; border-top: 1px solid #e2e8f0; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center;">
        <span style="font-size: 12px; color: #64748b;">
          💡 Click <strong>Ask AI Tutor</strong> on any topic to generate instant step-by-step answers grounded in the syllabus!
        </span>
        <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 6px; font-weight: 600;">
          Close
        </button>
      </div>
    </div>
  </div>
</div>

<script>
let currentDirCat = 'all';

function setDirCategory(cat, btn) {
  currentDirCat = cat;
  $('.dir-cat-btn').removeClass('btn-primary').addClass('btn-default');
  $(btn).removeClass('btn-default').addClass('btn-primary');
  filterDirectoryCards();
}

function filterDirectoryCards() {
  const query = (document.getElementById('dirSearchInput').value || '').trim().toLowerCase();
  const cols = document.querySelectorAll('.dir-topic-col');
  let visibleCount = 0;

  cols.forEach(col => {
    const cat = col.getAttribute('data-category');
    const topic = col.getAttribute('data-topic');
    const domain = col.getAttribute('data-domain');
    const keywords = col.getAttribute('data-keywords');
    const content = col.getAttribute('data-content');

    const matchesCat = (currentDirCat === 'all' || cat === currentDirCat);
    const matchesQuery = !query || 
      topic.includes(query) || 
      domain.includes(query) || 
      keywords.includes(query) || 
      content.includes(query);

    if (matchesCat && matchesQuery) {
      col.style.display = '';
      visibleCount++;
    } else {
      col.style.display = 'none';
    }
  });

  const badge = document.getElementById('dirCountBadge');
  if (badge) badge.innerText = visibleCount + ' Topics';

  const empty = document.getElementById('dirEmptyState');
  if (empty) {
    empty.style.display = (visibleCount === 0) ? 'block' : 'none';
  }
}

function launchTopicPrompt(topicTitle) {
  $('#allTopicsModal').modal('hide');
  const prompt = `Explain "${topicTitle}" in detail with core theoretical principles, intuitive examples, mathematical formulas or code implementation, and a self-test practice question.`;
  const input = document.getElementById('ragQueryInput');
  if (input) {
    input.value = prompt;
    input.focus();
    submitRagMessage(new Event('submit'));
  }
}

function copyTopicPrompt(topicTitle) {
  const prompt = `Explain "${topicTitle}" in detail with core principles and examples.`;
  if (navigator.clipboard) {
    navigator.clipboard.writeText(prompt).then(() => {
      alert('Copied topic query prompt to clipboard!');
    });
  } else {
    window.prompt('Copy query prompt:', prompt);
  }
}

function switchClassScope() {
  const selectedClass = document.getElementById('classScopeSelect').value;
  window.location.href = 'index.php?q=ai_tutor&class_id=' + selectedClass;
}

function showPromptCategory(cat) {
  $('.prompt-cat-btn').removeClass('btn-primary').addClass('btn-default');
  $('#pcat_' + cat).removeClass('btn-default').addClass('btn-primary');

  if (cat === 'all') {
    $('.pchip').show();
  } else {
    $('.pchip').hide();
    $('.pchip-' + cat).show();
  }
}

function sendQuickPrompt(promptText) {
  const input = document.getElementById('ragQueryInput');
  if (input) {
    input.value = promptText;
    input.focus();
    submitRagMessage(new Event('submit'));
  }
}

function clearTutorChat() {
  if (!confirm('Are you sure you want to clear your AI Tutor conversation history?')) return;

  const currentClassId = document.getElementById('classScopeSelect').value;
  const formData = new FormData();
  formData.append('action', 'clear_history');
  formData.append('class_id', currentClassId);

  fetch('ai_tutor.php?class_id=' + currentClassId, {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      window.location.reload();
    }
  })
  .catch(err => console.error(err));
}

function submitRagMessage(e) {
  if (e && e.preventDefault) e.preventDefault();

  const input = document.getElementById('ragQueryInput');
  const chatStream = document.getElementById('ragChatStream');
  const submitBtn = document.getElementById('ragSubmitBtn');
  const emptyState = document.getElementById('ragEmptyState');
  const currentClassId = document.getElementById('classScopeSelect').value;
  const message = input.value.trim();

  if (!message) return;
  if (emptyState) emptyState.remove();

  // Render User Message
  const now = new Date();
  const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
  
  const userNode = document.createElement('div');
  userNode.style.cssText = 'display: flex; justify-content: flex-end; margin-bottom: 16px;';
  userNode.innerHTML = `
    <div style="background: #4f46e5; color: white; padding: 12px 18px; border-radius: 16px 16px 2px 16px; max-width: 78%; font-size: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); word-break: break-word;">
      ${$('<div>').text(message).html()}
      <div style="font-size: 10.5px; opacity: 0.75; text-align: right; margin-top: 4px;">${timeStr}</div>
    </div>
  `;
  chatStream.appendChild(userNode);
  input.value = '';
  chatStream.scrollTop = chatStream.scrollHeight;

  // Render Loading Indicator
  const loadId = 'rag_loading_' + Date.now();
  const loadNode = document.createElement('div');
  loadNode.id = loadId;
  loadNode.style.cssText = 'display: flex; justify-content: flex-start; margin-bottom: 16px;';
  loadNode.innerHTML = `
    <div style="background: white; border: 1px solid #e2e8f0; color: #475569; padding: 14px 18px; border-radius: 16px 16px 16px 2px; font-size: 13px; display: inline-flex; align-items: center; gap: 10px;">
      <i class="fa fa-spinner fa-spin" style="color: #4f46e5; font-size: 16px;"></i>
      <span>Retrieving knowledge chunks from course syllabus &amp; generating pedagogical answer...</span>
    </div>
  `;
  chatStream.appendChild(loadNode);
  chatStream.scrollTop = chatStream.scrollHeight;

  if (submitBtn) submitBtn.disabled = true;

  // Send AJAX request
  const formData = new FormData();
  formData.append('send_message', '1');
  formData.append('message', message);
  formData.append('class_id', currentClassId);

  fetch('ai_tutor.php?class_id=' + currentClassId, {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    const loader = document.getElementById(loadId);
    if (loader) loader.remove();
    if (submitBtn) submitBtn.disabled = false;

    if (data.success) {
      const aiNode = document.createElement('div');
      aiNode.style.cssText = 'display: flex; justify-content: flex-start; margin-bottom: 20px;';
      aiNode.innerHTML = `
        <div style="background: white; border: 1px solid #e2e8f0; color: #1e293b; padding: 18px 20px; border-radius: 16px 16px 16px 2px; max-width: 92%; font-size: 13.5px; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
            <span style="font-weight: 700; color: #4f46e5; font-size: 12px; display: flex; align-items: center; gap: 6px;">
              <i class="fa fa-robot"></i> RAG AI Tutor
            </span>
            <span style="font-size: 11px; color: #94a3b8;">Just now</span>
          </div>
          ${data.response}
        </div>
      `;
      chatStream.appendChild(aiNode);
      chatStream.scrollTop = chatStream.scrollHeight;
    } else {
      const errNode = document.createElement('div');
      errNode.style.cssText = 'display: flex; justify-content: flex-start; margin-bottom: 16px;';
      errNode.innerHTML = `
        <div style="background: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c; padding: 12px 16px; border-radius: 12px; font-size: 13px;">
          <i class="fa fa-exclamation-triangle"></i> ${data.message || 'Unable to process question. Please try again.'}
        </div>
      `;
      chatStream.appendChild(errNode);
      chatStream.scrollTop = chatStream.scrollHeight;
    }
  })
  .catch(err => {
    const loader = document.getElementById(loadId);
    if (loader) loader.remove();
    if (submitBtn) submitBtn.disabled = false;
    console.error('Error:', err);
  });
}

// Auto scroll on load & check URL prompt
document.addEventListener('DOMContentLoaded', function() {
  const stream = document.getElementById('ragChatStream');
  if (stream) stream.scrollTop = stream.scrollHeight;

  const urlParams = new URLSearchParams(window.location.search);
  const promptParam = urlParams.get('prompt') || urlParams.get('topic');
  if (promptParam) {
    const input = document.getElementById('ragQueryInput');
    if (input) {
      input.value = promptParam;
      submitRagMessage();
    }
  }
});
</script>

