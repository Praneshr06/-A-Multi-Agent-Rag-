<?php
require_once("include/initialize.php");

if (!isset($_SESSION['StudentID'])) {
    redirect("login.php");
}

$studentId = (int)$_SESSION['StudentID'];

// Handle AJAX requests
if (isset($_REQUEST['ajax_action'])) {
    header('Content-Type: application/json');
    $action = $_REQUEST['ajax_action'];

    if ($action === 'get_graph_data') {
        $filters = array(
            'domain' => isset($_GET['domain']) ? trim($_GET['domain']) : 'all',
            'difficulty' => isset($_GET['difficulty']) ? trim($_GET['difficulty']) : 'all',
            'status' => isset($_GET['status']) ? trim($_GET['status']) : 'all',
            'search' => isset($_GET['search']) ? trim($_GET['search']) : ''
        );
        $data = KnowledgeGraphEngine::get_graph_data($studentId, $filters);
        echo json_encode($data);
        exit;
    }

    if ($action === 'update_mastery') {
        $kid = isset($_POST['knowledge_id']) ? (int)$_POST['knowledge_id'] : 0;
        $scoreDelta = isset($_POST['score_delta']) ? (int)$_POST['score_delta'] : 15;
        $status = isset($_POST['status']) && !empty($_POST['status']) ? trim($_POST['status']) : null;
        $result = KnowledgeGraphEngine::update_mastery($studentId, $kid, $scoreDelta, $status);
        echo json_encode($result);
        exit;
    }

    if ($action === 'get_learning_path') {
        $targetId = isset($_GET['target_id']) ? (int)$_GET['target_id'] : 0;
        $path = KnowledgeGraphEngine::get_learning_path($studentId, $targetId);
        echo json_encode($path);
        exit;
    }

    echo json_encode(array('error' => 'Invalid action'));
    exit;
}

// Initial server-side load
$initialData = KnowledgeGraphEngine::get_graph_data($studentId);
$stats = $initialData['stats'];
$domains = $initialData['domains'];
$recommendedNext = $initialData['recommended_next'];
?>

<!-- Load Vis.js Network via high-speed CDNs with fallback -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/vis-network/9.1.9/standalone/umd/vis-network.min.js"></script>
<script>
  if (typeof vis === 'undefined') {
    document.write('<script src="https://cdn.jsdelivr.net/npm/vis-network@9.1.9/standalone/umd/vis-network.min.js"><\/script>');
  }
</script>

<style>
/* Knowledge Graph Dedicated Styles */
.kg-container {
  display: flex;
  flex-direction: column;
  gap: 20px;
  margin-bottom: 40px;
}

.kg-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 16px;
  background: #ffffff;
  padding: 20px 24px;
  border-radius: 16px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
}

.kg-header-title h1 {
  margin: 0 0 6px 0;
  font-size: 24px;
  font-weight: 800;
  color: #0f172a;
  display: flex;
  align-items: center;
  gap: 12px;
}

.kg-header-title p {
  margin: 0;
  color: #64748b;
  font-size: 13.5px;
}

.kg-header-actions {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.kg-btn-gradient {
  background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
  color: #ffffff !important;
  border: none;
  font-weight: 700;
  padding: 8px 18px;
  border-radius: 10px;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.2s ease;
  box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
  text-decoration: none !important;
}

.kg-btn-gradient:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(79, 70, 229, 0.35);
}

.kg-btn-outline {
  background: #ffffff;
  color: #334155 !important;
  border: 1px solid #cbd5e1;
  font-weight: 600;
  padding: 8px 16px;
  border-radius: 10px;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.2s ease;
  text-decoration: none !important;
}

.kg-btn-outline:hover {
  background: #f8fafc;
  border-color: #94a3b8;
  color: #0f172a !important;
}

/* Stat Metrics Grid */
.kg-stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 16px;
}

.kg-stat-card {
  background: #ffffff;
  padding: 18px 20px;
  border-radius: 14px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
  display: flex;
  align-items: center;
  gap: 16px;
  transition: transform 0.2s ease;
}

.kg-stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
}

.kg-stat-icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
}

.kg-stat-info h4 {
  margin: 0 0 2px 0;
  font-size: 22px;
  font-weight: 800;
  color: #0f172a;
}

.kg-stat-info p {
  margin: 0;
  font-size: 12px;
  font-weight: 600;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* Filter Toolbar */
.kg-toolbar {
  background: #ffffff;
  padding: 16px 20px;
  border-radius: 14px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  align-items: center;
  justify-content: space-between;
}

.kg-toolbar-left {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
  flex: 1 1 auto;
}

.kg-toolbar-right {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}

.kg-search-wrap {
  position: relative;
  min-width: 240px;
}

.kg-search-wrap i {
  position: absolute;
  left: 12px;
  top: 50%;
  transform: translateY(-50%);
  color: #94a3b8;
}

.kg-search-input {
  width: 100%;
  padding: 8px 12px 8px 36px;
  border-radius: 8px;
  border: 1px solid #cbd5e1;
  font-size: 13px;
  outline: none;
  transition: border-color 0.2s;
}

.kg-search-input:focus {
  border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
}

.kg-select {
  padding: 8px 12px;
  border-radius: 8px;
  border: 1px solid #cbd5e1;
  font-size: 13px;
  color: #334155;
  background: #ffffff;
  outline: none;
  font-weight: 500;
}

.kg-pill-group {
  display: inline-flex;
  background: #f1f5f9;
  padding: 3px;
  border-radius: 8px;
  gap: 2px;
}

.kg-pill-btn {
  padding: 5px 12px;
  font-size: 12px;
  font-weight: 600;
  border: none;
  background: transparent;
  color: #64748b;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.kg-pill-btn.active, .kg-pill-btn:hover {
  background: #ffffff;
  color: #4f46e5;
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

/* Main Graph Canvas Area */
.kg-canvas-wrapper {
  position: relative;
  background: #0f172a;
  border-radius: 16px;
  border: 1px solid #334155;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
  overflow: hidden;
  height: 680px;
}

#kg-network-container {
  width: 100%;
  height: 100%;
  background: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%);
  outline: none;
}

/* Floating Controls Over Graph */
.kg-floating-controls {
  position: absolute;
  top: 16px;
  right: 16px;
  display: flex;
  flex-direction: column;
  gap: 8px;
  z-index: 10;
}

.kg-float-btn {
  width: 38px;
  height: 38px;
  border-radius: 10px;
  background: rgba(30, 41, 59, 0.85);
  color: #f8fafc;
  border: 1px solid rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(8px);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  font-size: 14px;
  transition: all 0.2s ease;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
}

.kg-float-btn:hover {
  background: #4f46e5;
  color: white;
  transform: scale(1.06);
}

.kg-float-btn.active {
  background: #10b981;
  color: white;
}

/* Floating Legend on Bottom Left */
.kg-legend {
  position: absolute;
  bottom: 16px;
  left: 16px;
  background: rgba(15, 23, 42, 0.88);
  border: 1px solid rgba(255, 255, 255, 0.12);
  backdrop-filter: blur(10px);
  padding: 12px 16px;
  border-radius: 12px;
  z-index: 10;
  display: flex;
  flex-wrap: wrap;
  gap: 14px;
  align-items: center;
  font-size: 11.5px;
  color: #e2e8f0;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35);
}

.kg-legend-item {
  display: flex;
  align-items: center;
  gap: 6px;
  font-weight: 500;
}

.kg-legend-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  display: inline-block;
}

/* Side Drawer (Concept Inspector) */
.kg-drawer {
  position: fixed;
  top: 0;
  right: -520px;
  width: 500px;
  max-width: 90vw;
  height: 100vh;
  background: #ffffff;
  box-shadow: -10px 0 30px rgba(15, 23, 42, 0.25);
  z-index: 99999;
  transition: right 0.35s cubic-bezier(0.16, 1, 0.3, 1);
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.kg-drawer.open {
  right: 0;
}

.kg-drawer-header {
  padding: 20px 24px;
  background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
  color: white;
  position: relative;
}

.kg-drawer-close {
  position: absolute;
  top: 20px;
  right: 20px;
  background: rgba(255, 255, 255, 0.15);
  border: none;
  color: white;
  width: 32px;
  height: 32px;
  border-radius: 8px;
  font-size: 14px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.2s;
}

.kg-drawer-close:hover {
  background: rgba(255, 255, 255, 0.3);
}

.kg-drawer-badges {
  display: flex;
  gap: 8px;
  margin-bottom: 8px;
  align-items: center;
}

.kg-badge {
  padding: 3px 10px;
  border-radius: 6px;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.kg-badge-domain {
  background: rgba(255, 255, 255, 0.2);
  color: #e0e7ff;
}

.kg-badge-diff {
  background: #10b981;
  color: #ffffff;
}

.kg-badge-diff.Intermediate {
  background: #f59e0b;
}

.kg-badge-diff.Advanced {
  background: #ef4444;
}

.kg-drawer-title {
  margin: 0;
  font-size: 20px;
  font-weight: 800;
  line-height: 1.35;
  color: #ffffff;
}

.kg-drawer-body {
  padding: 24px;
  overflow-y: auto;
  flex: 1 1 auto;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

/* Mastery Progress Meter in Drawer */
.kg-mastery-meter {
  background: #f8fafc;
  padding: 16px;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
}

.kg-mastery-meter-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 8px;
  font-size: 13px;
  font-weight: 700;
  color: #334155;
}

.kg-progress-track {
  height: 10px;
  background: #e2e8f0;
  border-radius: 5px;
  overflow: hidden;
  margin-bottom: 12px;
}

.kg-progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #3b82f6, #10b981);
  border-radius: 5px;
  transition: width 0.4s ease;
}

.kg-mastery-actions {
  display: flex;
  gap: 8px;
}

.kg-drawer-section {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.kg-drawer-section-title {
  font-size: 12.5px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  color: #64748b;
  display: flex;
  align-items: center;
  gap: 6px;
}

.kg-drawer-text {
  font-size: 13.5px;
  line-height: 1.6;
  color: #334155;
  background: #f8fafc;
  padding: 14px;
  border-radius: 10px;
  border: 1px solid #e2e8f0;
  white-space: pre-line;
}

.kg-code-block {
  background: #0f172a;
  color: #f8fafc;
  padding: 14px;
  border-radius: 10px;
  font-family: 'Consolas', 'Monaco', monospace;
  font-size: 12px;
  line-height: 1.5;
  overflow-x: auto;
  position: relative;
  border: 1px solid #1e293b;
}

.kg-copy-code-btn {
  position: absolute;
  top: 8px;
  right: 8px;
  background: rgba(255,255,255,0.15);
  color: white;
  border: none;
  border-radius: 6px;
  padding: 3px 8px;
  font-size: 10px;
  font-weight: 600;
  cursor: pointer;
}

.kg-copy-code-btn:hover {
  background: #4f46e5;
}

.kg-badge-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  background: #eef2ff;
  color: #4338ca;
  border: 1px solid #c7d2fe;
  border-radius: 8px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  margin-right: 6px;
  margin-bottom: 6px;
}

.kg-badge-link:hover {
  background: #4f46e5;
  color: #ffffff;
  border-color: #4f46e5;
}

.kg-drawer-footer {
  padding: 16px 24px;
  background: #f8fafc;
  border-top: 1px solid #e2e8f0;
  display: flex;
  gap: 10px;
}

/* Modal Overlay for Learning Roadmap */
.kg-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(15, 23, 42, 0.6);
  backdrop-filter: blur(4px);
  z-index: 99998;
  display: none;
}

.kg-backdrop.active {
  display: block;
}

/* Learning Roadmap Timeline */
.kg-timeline {
  display: flex;
  flex-direction: column;
  gap: 16px;
  margin-top: 16px;
}

.kg-timeline-item {
  display: flex;
  gap: 16px;
  position: relative;
}

.kg-timeline-item::before {
  content: '';
  position: absolute;
  top: 36px;
  left: 17px;
  bottom: -20px;
  width: 2px;
  background: #cbd5e1;
}

.kg-timeline-item:last-child::before {
  display: none;
}

.kg-timeline-num {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: #4f46e5;
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 14px;
  flex-shrink: 0;
  z-index: 1;
}

.kg-timeline-num.mastered {
  background: #10b981;
}

.kg-timeline-content {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 14px 18px;
  flex: 1 1 auto;
}

/* Custom Sleek Dark Tooltip for Vis.js in Knowledge Graph */
div.vis-tooltip {
  position: absolute !important;
  visibility: hidden;
  padding: 0 !important;
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
  background: transparent !important;
  border: none !important;
  border-radius: 12px !important;
  box-shadow: none !important;
  pointer-events: none !important;
  z-index: 99999 !important;
  white-space: normal !important;
  max-width: 320px !important;
  min-width: 220px !important;
  line-height: 1.4 !important;
  transition: opacity 0.15s ease !important;
}

.kg-tooltip-card {
  background: rgba(15, 23, 42, 0.96) !important;
  backdrop-filter: blur(12px) !important;
  -webkit-backdrop-filter: blur(12px) !important;
  border: 1px solid rgba(255, 255, 255, 0.18) !important;
  border-radius: 12px !important;
  padding: 12px 14px !important;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.6), 0 0 15px rgba(99, 102, 241, 0.25) !important;
  color: #ffffff !important;
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
}

.kg-tt-top {
  margin-bottom: 8px !important;
}

.kg-tt-title {
  font-weight: 700 !important;
  font-size: 13px !important;
  color: #ffffff !important;
  line-height: 1.35 !important;
  margin-bottom: 4px !important;
}

.kg-tt-meta {
  display: flex !important;
  align-items: center !important;
  gap: 6px !important;
  font-size: 11px !important;
  color: #94a3b8 !important;
  font-weight: 500 !important;
}

.kg-tt-sep {
  color: #64748b !important;
}

.kg-tt-diff {
  padding: 1px 6px !important;
  border-radius: 4px !important;
  font-size: 10px !important;
  font-weight: 700 !important;
  text-transform: uppercase !important;
}

.kg-tt-diff.beginner {
  background: rgba(16, 185, 129, 0.18) !important;
  color: #34d399 !important;
  border: 1px solid rgba(16, 185, 129, 0.3) !important;
}

.kg-tt-diff.intermediate {
  background: rgba(56, 189, 248, 0.18) !important;
  color: #38bdf8 !important;
  border: 1px solid rgba(56, 189, 248, 0.3) !important;
}

.kg-tt-diff.advanced {
  background: rgba(236, 72, 153, 0.18) !important;
  color: #f472b6 !important;
  border: 1px solid rgba(236, 72, 153, 0.3) !important;
}

.kg-tt-bottom {
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
  padding-top: 8px !important;
  font-size: 11.5px !important;
  gap: 12px !important;
}

.kg-tt-score {
  color: #cbd5e1 !important;
}

.kg-tt-score strong {
  color: #38bdf8 !important;
  font-weight: 800 !important;
}

.kg-tt-status {
  font-weight: 700 !important;
  display: flex !important;
  align-items: center !important;
  gap: 4px !important;
  font-size: 11px !important;
}
</style>

<div class="kg-container">

  <!-- Header -->
  <div class="kg-header">
    <div class="kg-header-title">
      <h1><i class="fa fa-sitemap" style="color: #6366f1;"></i> Academic Knowledge Graph</h1>
      <p>Interactive concept ontology, prerequisite dependency networks, and personalized mastery tracking.</p>
    </div>
    <div class="kg-header-actions">
      <button type="button" class="kg-btn-outline" onclick="openRoadmapModal()">
        <i class="fa fa-compass" style="color: #6366f1;"></i> 🧭 Learning Path
      </button>
      <a href="index.php?q=ai-tutor" class="kg-btn-gradient">
        <i class="fa fa-robot"></i> Ask RAG AI Tutor
      </a>
    </div>
  </div>

  <!-- Stats Grid -->
  <div class="kg-stats-grid">
    <div class="kg-stat-card">
      <div class="kg-stat-icon" style="background: #eef2ff; color: #4f46e5;">
        <i class="fa fa-cubes"></i>
      </div>
      <div class="kg-stat-info">
        <h4 id="statTotalConcepts"><?php echo $stats['total_concepts']; ?></h4>
        <p>Total Concepts</p>
      </div>
    </div>

    <div class="kg-stat-card">
      <div class="kg-stat-icon" style="background: #ecfdf5; color: #10b981;">
        <i class="fa fa-trophy"></i>
      </div>
      <div class="kg-stat-info">
        <h4 id="statMastered"><?php echo $stats['mastered']; ?></h4>
        <p>Mastered Skills</p>
      </div>
    </div>

    <div class="kg-stat-card">
      <div class="kg-stat-icon" style="background: #f0f9ff; color: #0284c7;">
        <i class="fa fa-bolt"></i>
      </div>
      <div class="kg-stat-info">
        <h4 id="statInProgress"><?php echo $stats['in_progress']; ?></h4>
        <p>In Progress</p>
      </div>
    </div>

    <div class="kg-stat-card">
      <div class="kg-stat-icon" style="background: #faf5ff; color: #9333ea;">
        <i class="fa fa-line-chart"></i>
      </div>
      <div class="kg-stat-info">
        <h4 id="statOverallMastery"><?php echo $stats['overall_mastery']; ?>%</h4>
        <p>Overall Mastery</p>
      </div>
    </div>
  </div>

  <!-- Interactive Filter Toolbar -->
  <div class="kg-toolbar">
    <div class="kg-toolbar-left">
      <!-- Search Input -->
      <div class="kg-search-wrap">
        <i class="fa fa-search"></i>
        <input type="text" id="kgSearchInput" class="kg-search-input" placeholder="Search concepts, keywords..." oninput="handleSearch(this.value)">
      </div>

      <!-- Domain Filter Dropdown -->
      <select id="domainSelect" class="kg-select" onchange="applyFilters()">
        <option value="all">📚 All Domains (<?php echo count($domains); ?>)</option>
        <?php foreach ($domains as $dom): ?>
          <option value="<?php echo htmlspecialchars($dom['name']); ?>">
            <?php echo htmlspecialchars($dom['name']); ?> (<?php echo $dom['total']; ?>)
          </option>
        <?php endforeach; ?>
      </select>

      <!-- Difficulty Pills -->
      <div class="kg-pill-group" id="difficultyPillGroup">
        <button type="button" class="kg-pill-btn active" data-diff="all" onclick="setDifficultyFilter('all', this)">All Levels</button>
        <button type="button" class="kg-pill-btn" data-diff="Beginner" onclick="setDifficultyFilter('Beginner', this)">Beginner</button>
        <button type="button" class="kg-pill-btn" data-diff="Intermediate" onclick="setDifficultyFilter('Intermediate', this)">Intermediate</button>
        <button type="button" class="kg-pill-btn" data-diff="Advanced" onclick="setDifficultyFilter('Advanced', this)">Advanced</button>
      </div>

      <!-- Status Pills -->
      <div class="kg-pill-group" id="statusPillGroup">
        <button type="button" class="kg-pill-btn active" data-status="all" onclick="setStatusFilter('all', this)">All Status</button>
        <button type="button" class="kg-pill-btn" data-status="mastered" onclick="setStatusFilter('mastered', this)">🌟 Mastered</button>
        <button type="button" class="kg-pill-btn" data-status="in_progress" onclick="setStatusFilter('in_progress', this)">⚡ Active</button>
      </div>
    </div>

    <!-- Layout & Physics Switcher -->
    <div class="kg-toolbar-right">
      <div class="kg-pill-group">
        <button type="button" class="kg-pill-btn active" id="btnLayoutNetwork" onclick="switchLayout('network')">🕸️ Network</button>
        <button type="button" class="kg-pill-btn" id="btnLayoutHierarchical" onclick="switchLayout('hierarchical')">🌳 Prerequisite Tree</button>
      </div>
    </div>
  </div>

  <!-- Graph Canvas Wrapper -->
  <div class="kg-canvas-wrapper">
    <div id="kg-network-container"></div>

    <!-- Floating Graph Actions -->
    <div class="kg-floating-controls">
      <button type="button" class="kg-float-btn" title="Reset Camera / Fit View" onclick="fitGraphView()">
        <i class="fa fa-arrows-alt"></i>
      </button>
      <button type="button" class="kg-float-btn" title="Zoom In" onclick="zoomGraph(1.3)">
        <i class="fa fa-search-plus"></i>
      </button>
      <button type="button" class="kg-float-btn" title="Zoom Out" onclick="zoomGraph(0.7)">
        <i class="fa fa-search-minus"></i>
      </button>
      <button type="button" class="kg-float-btn active" id="btnTogglePhysics" title="Toggle Physics Float/Freeze" onclick="togglePhysics()">
        <i class="fa fa-snowflake-o"></i>
      </button>
    </div>

    <!-- Legend -->
    <div class="kg-legend">
      <div class="kg-legend-item">
        <span class="kg-legend-dot" style="background: #10b981; box-shadow: 0 0 6px #10b981;"></span> Mastered (80%+)
      </div>
      <div class="kg-legend-item">
        <span class="kg-legend-dot" style="background: #38bdf8;"></span> In Progress (45-79%)
      </div>
      <div class="kg-legend-item">
        <span class="kg-legend-dot" style="background: #f59e0b;"></span> Needs Review
      </div>
      <div class="kg-legend-item">
        <span style="display:inline-block; width:16px; height:2px; background:#6366f1;"></span> Prerequisite Edge
      </div>
      <div class="kg-legend-item">
        <span style="display:inline-block; width:16px; height:2px; border-top:2px dashed #10b981;"></span> Cross-Domain Link
      </div>
    </div>
  </div>

  <!-- Recommended Next Concepts Section -->
  <?php if (!empty($recommendedNext)): ?>
  <div style="background: #ffffff; padding: 20px 24px; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 2px 6px rgba(15,23,42,0.04);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
      <h3 style="margin: 0; font-size: 16px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px;">
        <i class="fa fa-lightbulb-o" style="color: #f59e0b; font-size: 18px;"></i> Recommended Next Concepts to Unlock
      </h3>
      <span style="font-size: 12px; color: #64748b; font-weight: 600;">Based on your current prerequisites</span>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px;">
      <?php foreach ($recommendedNext as $rec): ?>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; display: flex; flex-direction: column; justify-content: space-between; gap: 10px; cursor: pointer; transition: all 0.2s ease;" onclick="focusNode(<?php echo (int)$rec['id']; ?>)">
          <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
              <span style="font-size: 11px; font-weight: 700; color: #6366f1; background: #eef2ff; padding: 2px 8px; border-radius: 4px;"><?php echo htmlspecialchars($rec['domain']); ?></span>
              <span style="font-size: 11px; font-weight: 600; color: #64748b;"><?php echo htmlspecialchars($rec['difficulty']); ?></span>
            </div>
            <strong style="color: #1e293b; font-size: 13px; line-height: 1.4; display: block;"><?php echo htmlspecialchars($rec['topic']); ?></strong>
          </div>
          <div style="display: flex; justify-content: space-between; align-items: center;">
            <span style="font-size: 11px; color: #10b981; font-weight: 600;"><i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($rec['reason']); ?></span>
            <button type="button" class="btn btn-default btn-xs" style="font-weight: 700; border-radius: 6px;">Inspect &rarr;</button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

</div>

<!-- Concept Slide-Out Drawer -->
<div class="kg-backdrop" id="kgBackdrop" onclick="closeConceptDrawer(); closeRoadmapModal();"></div>

<aside class="kg-drawer" id="conceptDrawer">
  <div class="kg-drawer-header">
    <button type="button" class="kg-drawer-close" onclick="closeConceptDrawer()" aria-label="Close">
      <i class="fa fa-times"></i>
    </button>
    <div class="kg-drawer-badges">
      <span class="kg-badge kg-badge-domain" id="drawerDomain">Domain</span>
      <span class="kg-badge kg-badge-diff" id="drawerDifficulty">Difficulty</span>
    </div>
    <h3 class="kg-drawer-title" id="drawerTitle">Concept Title</h3>
  </div>

  <div class="kg-drawer-body">
    <!-- Student Mastery Gauge -->
    <div class="kg-mastery-meter">
      <div class="kg-mastery-meter-header">
        <span>Concept Mastery Status</span>
        <span id="drawerMasteryScore" style="color: #4f46e5; font-size: 15px;">0%</span>
      </div>
      <div class="kg-progress-track">
        <div class="kg-progress-fill" id="drawerProgressFill" style="width: 0%;"></div>
      </div>
      <div class="kg-mastery-actions">
        <button type="button" class="btn btn-default btn-sm" style="flex: 1; font-weight: 600; border-radius: 8px;" onclick="boostCurrentMastery(15)">
          <i class="fa fa-plus-circle" style="color: #10b981;"></i> +15% Study Credit
        </button>
        <button type="button" class="btn btn-default btn-sm" style="flex: 1; font-weight: 600; border-radius: 8px;" onclick="boostCurrentMastery(100, 'mastered')">
          <i class="fa fa-check" style="color: #6366f1;"></i> Mark as Mastered
        </button>
      </div>
    </div>

    <!-- Summary -->
    <div class="kg-drawer-section">
      <span class="kg-drawer-section-title"><i class="fa fa-book"></i> Overview &amp; Key Concepts</span>
      <div class="kg-drawer-text" id="drawerSummary">Summary text...</div>
    </div>

    <!-- Code Snippet -->
    <div class="kg-drawer-section" id="drawerCodeSection" style="display: none;">
      <span class="kg-drawer-section-title"><i class="fa fa-code"></i> Code Example</span>
      <div class="kg-code-block">
        <button type="button" class="kg-copy-code-btn" onclick="copyCodeSnippet()">Copy</button>
        <pre id="drawerCode" style="margin: 0; background: transparent; border: none; color: inherit; padding: 0;"></pre>
      </div>
    </div>

    <!-- Prerequisites -->
    <div class="kg-drawer-section">
      <span class="kg-drawer-section-title"><i class="fa fa-arrow-circle-right"></i> Prerequisites</span>
      <div id="drawerPrereqsList">
        <em style="font-size: 12px; color: #94a3b8;">None (Foundational Concept)</em>
      </div>
    </div>

    <!-- Unlocks Next -->
    <div class="kg-drawer-section">
      <span class="kg-drawer-section-title"><i class="fa fa-unlock-alt"></i> What Unlocks Next</span>
      <div id="drawerUnlocksList">
        <em style="font-size: 12px; color: #94a3b8;">Advanced Specialization</em>
      </div>
    </div>

    <!-- Practice Challenge -->
    <div class="kg-drawer-section" id="drawerPracticeSection" style="display: none;">
      <span class="kg-drawer-section-title"><i class="fa fa-question-circle"></i> Quick Practice Challenge</span>
      <div style="background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 10px; padding: 14px; font-size: 13px; color: #581c87;">
        <p id="drawerPracticeQ" style="margin: 0 0 10px 0; font-weight: 600;"></p>
        <button type="button" class="btn btn-default btn-xs" id="btnRevealPractice" onclick="togglePracticeHint()" style="border-radius: 6px; font-weight: 700; color: #7c3aed;">
          💡 Try Challenge / Verify (+10% Mastery)
        </button>
        <div id="drawerPracticeHint" style="display: none; margin-top: 10px; padding: 8px 12px; background: white; border-radius: 6px; border: 1px solid #d8b4fe; font-size: 12px; color: #4b5563;">
          🎉 Challenge verified! Keep practicing with our RAG AI Smart Tutor to test variations.
        </div>
      </div>
    </div>
  </div>

  <div class="kg-drawer-footer">
    <a href="#" id="drawerAiTutorLink" class="kg-btn-gradient" style="flex: 1; justify-content: center;">
      <i class="fa fa-robot"></i> Ask AI Tutor
    </a>
    <button type="button" class="kg-btn-outline" onclick="openRoadmapForCurrent()">
      <i class="fa fa-compass"></i> Roadmap
    </button>
  </div>
</aside>

<!-- Learning Path Roadmap Modal -->
<div class="modal fade" id="roadmapModal" tabindex="-1" role="dialog" aria-labelledby="roadmapModalLabel" style="z-index: 999999;">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none; box-shadow: 0 20px 40px rgba(0,0,0,0.25);">
      <div class="modal-header" style="background: linear-gradient(135deg, #1e1b4b, #312e81); color: white; padding: 18px 24px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; opacity: 0.8;"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="roadmapModalLabel" style="font-weight: 800; display: flex; align-items: center; gap: 8px;">
          <i class="fa fa-compass" style="color: #818cf8;"></i> Prerequisite Learning Roadmap
        </h4>
      </div>
      <div class="modal-body" style="padding: 24px;">
        <div style="margin-bottom: 18px;">
          <label style="font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px; display: block;">Select Target Skill / Concept to Master:</label>
          <select id="roadmapTargetSelect" class="form-control" style="border-radius: 8px; font-size: 13px; height: 42px;" onchange="loadRoadmapForTarget(this.value)">
            <!-- Options populated dynamically -->
          </select>
        </div>
        
        <div id="roadmapLoading" style="text-align: center; padding: 30px; display: none;">
          <i class="fa fa-spinner fa-spin" style="font-size: 28px; color: #6366f1;"></i>
          <p style="margin-top: 10px; color: #64748b; font-size: 13px;">Computing optimal learning sequence...</p>
        </div>

        <div id="roadmapStepsContainer" class="kg-timeline">
          <!-- Populated dynamically -->
        </div>
      </div>
      <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 24px;">
        <button type="button" class="btn btn-default" data-dismiss="modal" style="font-weight: 600; border-radius: 8px;">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
// Knowledge Graph State Management
var network = null;
var allNodes = [];
var allEdges = [];
var nodesDataSet = null;
var edgesDataSet = null;
var currentSelectedNode = null;
var currentLayout = 'network';
var physicsEnabled = true;
var currentFilters = {
  domain: 'all',
  difficulty: 'all',
  status: 'all',
  search: ''
};

// Initial Data from Server
var initialGraphData = <?php echo json_encode($initialData); ?>;

// Escape HTML helper
function escapeHtml(str) {
  if (!str) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

// Build a modern, styled DOM element tooltip for a node
function createNodeTooltipElement(node) {
  var wrap = document.createElement('div');
  wrap.className = 'kg-tooltip-card';

  var statusColor = (node.status === 'mastered') ? '#22c55e' : ((node.status === 'in_progress') ? '#38bdf8' : '#f59e0b');
  var statusBadge = node.status_badge || (node.status === 'mastered' ? 'Mastered' : (node.status === 'in_progress' ? 'In Progress' : 'Needs Review'));
  var score = (typeof node.mastery_score !== 'undefined') ? node.mastery_score : 0;
  var topic = node.full_topic || node.label || 'Concept';
  var domain = node.domain || 'General';
  var diff = node.difficulty || 'Core';

  wrap.innerHTML = 
    '<div class="kg-tt-top">' +
      '<div class="kg-tt-title">' + escapeHtml(topic) + '</div>' +
      '<div class="kg-tt-meta">' +
        '<span class="kg-tt-domain"><i class="fa fa-folder-open-o"></i> ' + escapeHtml(domain) + '</span>' +
        '<span class="kg-tt-sep">&bull;</span>' +
        '<span class="kg-tt-diff ' + escapeHtml(diff.toLowerCase()) + '">' + escapeHtml(diff) + '</span>' +
      '</div>' +
    '</div>' +
    '<div class="kg-tt-bottom">' +
      '<div class="kg-tt-score">Mastery: <strong>' + score + '%</strong></div>' +
      '<div class="kg-tt-status" style="color: ' + statusColor + ';">' + escapeHtml(statusBadge) + '</div>' +
    '</div>';

  return wrap;
}

function prepareNodes(nodes) {
  if (!nodes || !nodes.length) return [];
  for (var i = 0; i < nodes.length; i++) {
    nodes[i].title = createNodeTooltipElement(nodes[i]);
  }
  return nodes;
}

document.addEventListener('DOMContentLoaded', function() {
  initKnowledgeGraph(initialGraphData);
  populateRoadmapSelect(initialGraphData.nodes);
});

function initKnowledgeGraph(data) {
  var container = document.getElementById('kg-network-container');
  allNodes = prepareNodes(data.nodes || []);
  allEdges = data.edges || [];

  if (typeof vis === 'undefined') {
    renderCanvasFallback(container, allNodes, allEdges);
    return;
  }

  nodesDataSet = new vis.DataSet(allNodes);
  edgesDataSet = new vis.DataSet(allEdges);

  var networkData = {
    nodes: nodesDataSet,
    edges: edgesDataSet
  };

  var options = {
    interaction: {
      hover: true,
      tooltipDelay: 150,
      zoomView: true,
      dragView: true,
      navigationButtons: false,
      keyboard: true
    },
    physics: {
      enabled: true,
      barnesHut: {
        gravitationalConstant: -18000,
        centralGravity: 0.35,
        springLength: 130,
        springConstant: 0.04,
        damping: 0.12,
        avoidOverlap: 0.3
      },
      stabilization: {
        enabled: true,
        iterations: 150,
        updateInterval: 25
      }
    },
    nodes: {
      margin: 10,
      font: {
        face: 'Plus Jakarta Sans, sans-serif'
      }
    },
    edges: {
      smooth: {
        type: 'cubicBezier',
        roundness: 0.25
      }
    }
  };

  network = new vis.Network(container, networkData, options);

  // Network Events
  network.on('click', function(params) {
    if (params.nodes.length > 0) {
      var nodeId = params.nodes[0];
      var node = getNodeById(nodeId);
      if (node) {
        openConceptDrawer(node);
      }
    }
  });

  network.on('hoverNode', function() {
    container.style.cursor = 'pointer';
  });

  network.on('blurNode', function() {
    container.style.cursor = 'default';
  });

  // Fit view once stabilized
  network.once('stabilizationIterationsDone', function() {
    network.fit({ animation: { duration: 600, easingFunction: 'easeInOutQuad' } });
  });
}

function getNodeById(id) {
  for (var i = 0; i < allNodes.length; i++) {
    if (allNodes[i].id == id) return allNodes[i];
  }
  return null;
}

// Layout Switcher
function switchLayout(mode) {
  currentLayout = mode;
  document.getElementById('btnLayoutNetwork').classList.toggle('active', mode === 'network');
  document.getElementById('btnLayoutHierarchical').classList.toggle('active', mode === 'hierarchical');

  if (!network) return;

  if (mode === 'hierarchical') {
    network.setOptions({
      layout: {
        hierarchical: {
          direction: 'UD',
          sortMethod: 'directed',
          nodeSpacing: 180,
          levelSeparation: 150
        }
      },
      physics: { enabled: false }
    });
  } else {
    network.setOptions({
      layout: { hierarchical: false },
      physics: {
        enabled: physicsEnabled,
        barnesHut: {
          gravitationalConstant: -18000,
          centralGravity: 0.35,
          springLength: 130
        }
      }
    });
  }
  setTimeout(function() { fitGraphView(); }, 300);
}

function togglePhysics() {
  physicsEnabled = !physicsEnabled;
  var btn = document.getElementById('btnTogglePhysics');
  btn.classList.toggle('active', physicsEnabled);
  if (network && currentLayout === 'network') {
    network.setOptions({ physics: { enabled: physicsEnabled } });
  }
}

function fitGraphView() {
  if (network) {
    network.fit({ animation: { duration: 600, easingFunction: 'easeInOutQuad' } });
  }
}

function zoomGraph(factor) {
  if (!network) return;
  var scale = network.getScale() * factor;
  network.moveTo({ scale: scale, animation: { duration: 300 } });
}

function focusNode(nodeId) {
  if (!network) return;
  network.focus(nodeId, {
    scale: 1.4,
    animation: { duration: 700, easingFunction: 'easeInOutQuad' }
  });
  network.selectNodes([nodeId]);
  var node = getNodeById(nodeId);
  if (node) {
    openConceptDrawer(node);
  }
}

// Search and Filters
function handleSearch(query) {
  currentFilters.search = query.trim();
  applyFiltersDebounced();
}

function setDifficultyFilter(diff, btn) {
  currentFilters.difficulty = diff;
  var btns = document.querySelectorAll('#difficultyPillGroup .kg-pill-btn');
  btns.forEach(function(b) { b.classList.remove('active'); });
  btn.classList.add('active');
  applyFilters();
}

function setStatusFilter(status, btn) {
  currentFilters.status = status;
  var btns = document.querySelectorAll('#statusPillGroup .kg-pill-btn');
  btns.forEach(function(b) { b.classList.remove('active'); });
  btn.classList.add('active');
  applyFilters();
}

var searchDebounceTimer = null;
function applyFiltersDebounced() {
  clearTimeout(searchDebounceTimer);
  searchDebounceTimer = setTimeout(applyFilters, 250);
}

function applyFilters() {
  currentFilters.domain = document.getElementById('domainSelect').value;

  var params = new URLSearchParams({
    ajax_action: 'get_graph_data',
    domain: currentFilters.domain,
    difficulty: currentFilters.difficulty,
    status: currentFilters.status,
    search: currentFilters.search
  });

  fetch('knowledge_graph.php?' + params.toString())
    .then(function(res) { return res.json(); })
    .then(function(data) {
      allNodes = prepareNodes(data.nodes || []);
      allEdges = data.edges || [];

      // Update stat cards
      if (data.stats) {
        document.getElementById('statTotalConcepts').textContent = data.stats.total_concepts;
        document.getElementById('statMastered').textContent = data.stats.mastered;
        document.getElementById('statInProgress').textContent = data.stats.in_progress;
        document.getElementById('statOverallMastery').textContent = data.stats.overall_mastery + '%';
      }

      if (network && nodesDataSet && edgesDataSet) {
        nodesDataSet.clear();
        nodesDataSet.add(allNodes);
        edgesDataSet.clear();
        edgesDataSet.add(allEdges);
        fitGraphView();
      }
    })
    .catch(function(err) {
      console.error('Filter request error:', err);
    });
}

// Slide-Out Concept Inspector Drawer
function openConceptDrawer(node) {
  currentSelectedNode = node;

  document.getElementById('drawerTitle').textContent = node.full_topic;
  document.getElementById('drawerDomain').textContent = node.domain;
  
  var diffBadge = document.getElementById('drawerDifficulty');
  diffBadge.textContent = node.difficulty;
  diffBadge.className = 'kg-badge kg-badge-diff ' + node.difficulty;

  // Mastery Meter
  var score = node.mastery_score || 0;
  document.getElementById('drawerMasteryScore').textContent = score + '% (' + node.status_badge + ')';
  document.getElementById('drawerProgressFill').style.width = score + '%';

  // Summary
  document.getElementById('drawerSummary').textContent = node.full_content || node.content_summary;

  // Code Snippet
  var codeSec = document.getElementById('drawerCodeSection');
  if (node.code_snippet && node.code_snippet.trim() !== '') {
    document.getElementById('drawerCode').textContent = node.code_snippet;
    codeSec.style.display = 'block';
  } else {
    codeSec.style.display = 'none';
  }

  // Prerequisites
  var prereqContainer = document.getElementById('drawerPrereqsList');
  prereqContainer.innerHTML = '';
  if (node.prerequisites && node.prerequisites.length > 0) {
    node.prerequisites.forEach(function(pid) {
      var pNode = getNodeById(pid);
      if (pNode) {
        var pill = document.createElement('span');
        pill.className = 'kg-badge-link';
        pill.innerHTML = '<i class="fa fa-link"></i> ' + pNode.label;
        pill.onclick = function() { focusNode(pid); };
        prereqContainer.appendChild(pill);
      }
    });
  } else {
    prereqContainer.innerHTML = '<em style="font-size: 12px; color: #94a3b8;">None (Foundational Concept)</em>';
  }

  // Unlocks Next
  var unlocksContainer = document.getElementById('drawerUnlocksList');
  unlocksContainer.innerHTML = '';
  if (node.unlocks && node.unlocks.length > 0) {
    node.unlocks.forEach(function(uid) {
      var uNode = getNodeById(uid);
      if (uNode) {
        var pill = document.createElement('span');
        pill.className = 'kg-badge-link';
        pill.innerHTML = '<i class="fa fa-unlock"></i> ' + uNode.label;
        pill.onclick = function() { focusNode(uid); };
        unlocksContainer.appendChild(pill);
      }
    });
  } else {
    unlocksContainer.innerHTML = '<em style="font-size: 12px; color: #94a3b8;">Advanced Capstone Topic</em>';
  }

  // Practice Challenge
  var practiceSec = document.getElementById('drawerPracticeSection');
  if (node.practice_question && node.practice_question.trim() !== '') {
    document.getElementById('drawerPracticeQ').textContent = node.practice_question;
    document.getElementById('drawerPracticeHint').style.display = 'none';
    practiceSec.style.display = 'block';
  } else {
    practiceSec.style.display = 'none';
  }

  // AI Tutor Direct Link
  var tutorBtn = document.getElementById('drawerAiTutorLink');
  tutorBtn.href = 'index.php?q=ai-tutor&prompt=' + encodeURIComponent('Explain ' + node.full_topic + ' with core intuition, real-world examples, and code breakdown.');

  // Open Drawer
  document.getElementById('conceptDrawer').classList.add('open');
  document.getElementById('kgBackdrop').classList.add('active');
}

function closeConceptDrawer() {
  document.getElementById('conceptDrawer').classList.remove('open');
  document.getElementById('kgBackdrop').classList.remove('active');
}

function togglePracticeHint() {
  var hint = document.getElementById('drawerPracticeHint');
  var isHidden = (hint.style.display === 'none' || hint.style.display === '');
  hint.style.display = isHidden ? 'block' : 'none';
  if (isHidden) {
    boostCurrentMastery(10);
  }
}

function copyCodeSnippet() {
  var code = document.getElementById('drawerCode').textContent;
  navigator.clipboard.writeText(code).then(function() {
    alert('Code snippet copied to clipboard!');
  });
}

function boostCurrentMastery(delta, explicitStatus) {
  if (!currentSelectedNode) return;
  var kid = currentSelectedNode.id;

  var formData = new FormData();
  formData.append('ajax_action', 'update_mastery');
  formData.append('knowledge_id', kid);
  formData.append('score_delta', delta);
  if (explicitStatus) {
    formData.append('status', explicitStatus);
  }

  fetch('knowledge_graph.php', {
    method: 'POST',
    body: formData
  })
  .then(function(res) { return res.json(); })
  .then(function(res) {
    if (res.success) {
      currentSelectedNode.mastery_score = res.new_score;
      currentSelectedNode.status = res.new_status;
      
      var badge = (res.new_score >= 80) ? '🌟 Mastered' : ((res.new_score >= 45) ? '⚡ In Progress' : '⚠️ Needs Review');
      currentSelectedNode.status_badge = badge;

      document.getElementById('drawerMasteryScore').textContent = res.new_score + '% (' + badge + ')';
      document.getElementById('drawerProgressFill').style.width = res.new_score + '%';

      // Update Node in Network
      if (nodesDataSet) {
        var nodeData = nodesDataSet.get(kid);
        if (nodeData) {
          nodeData.borderWidth = (res.new_score >= 80) ? 4 : 2;
          nodeData.color.border = (res.new_score >= 80) ? '#10b981' : ((res.new_score >= 45) ? '#38bdf8' : '#f59e0b');
          nodeData.mastery_score = res.new_score;
          nodeData.status = res.new_status;
          nodeData.status_badge = badge;
          nodeData.title = createNodeTooltipElement(nodeData);
          nodesDataSet.update(nodeData);
        }
      }
    }
  });
}

// Learning Path Roadmap Modal
function populateRoadmapSelect(nodes) {
  var select = document.getElementById('roadmapTargetSelect');
  select.innerHTML = '';
  nodes.forEach(function(n) {
    var opt = document.createElement('option');
    opt.value = n.id;
    opt.textContent = '[' + n.difficulty + '] ' + n.full_topic;
    select.appendChild(opt);
  });
}

function openRoadmapModal() {
  $('#roadmapModal').modal('show');
  var select = document.getElementById('roadmapTargetSelect');
  if (select.value) {
    loadRoadmapForTarget(select.value);
  }
}

function openRoadmapForCurrent() {
  if (currentSelectedNode) {
    document.getElementById('roadmapTargetSelect').value = currentSelectedNode.id;
    openRoadmapModal();
    loadRoadmapForTarget(currentSelectedNode.id);
  } else {
    openRoadmapModal();
  }
}

function closeRoadmapModal() {
  $('#roadmapModal').modal('hide');
}

function loadRoadmapForTarget(targetId) {
  var loading = document.getElementById('roadmapLoading');
  var container = document.getElementById('roadmapStepsContainer');
  loading.style.display = 'block';
  container.innerHTML = '';

  fetch('knowledge_graph.php?ajax_action=get_learning_path&target_id=' + targetId)
    .then(function(res) { return res.json(); })
    .then(function(data) {
      loading.style.display = 'none';
      var steps = data.steps || [];

      if (steps.length === 0) {
        container.innerHTML = '<p class="text-muted">No prerequisite steps found.</p>';
        return;
      }

      steps.forEach(function(st, idx) {
        var isMastered = st.score >= 80;
        var item = document.createElement('div');
        item.className = 'kg-timeline-item';
        item.innerHTML = 
          '<div class="kg-timeline-num ' + (isMastered ? 'mastered' : '') + '">' + (idx + 1) + '</div>' +
          '<div class="kg-timeline-content">' +
            '<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">' +
              '<strong style="font-size:13.5px; color:#1e293b;">' + st.topic + (st.is_target ? ' 🎯 (Target)' : '') + '</strong>' +
              '<span class="kg-badge kg-badge-diff ' + st.difficulty + '">' + st.difficulty + '</span>' +
            '</div>' +
            '<div style="font-size:12px; color:#64748b; display:flex; justify-content:space-between; align-items:center; margin-top:6px;">' +
              '<span>Domain: ' + st.domain + '</span>' +
              '<span style="font-weight:700; color:' + (isMastered ? '#10b981' : '#4f46e5') + ';">Mastery: ' + st.score + '%</span>' +
            '</div>' +
          '</div>';
        
        item.onclick = function() {
          $('#roadmapModal').modal('hide');
          focusNode(st.id);
        };
        container.appendChild(item);
      });
    })
    .catch(function(err) {
      loading.style.display = 'none';
      container.innerHTML = '<p class="text-danger">Failed to load learning roadmap.</p>';
    });
}

// Resilient HTML5 Canvas Fallback in case external Vis.js CDN is unavailable
function renderCanvasFallback(container, nodes, edges) {
  var canvas = document.createElement('canvas');
  canvas.width = container.clientWidth || 900;
  canvas.height = container.clientHeight || 650;
  container.appendChild(canvas);
  var ctx = canvas.getContext('2d');

  ctx.fillStyle = '#0f172a';
  ctx.fillRect(0, 0, canvas.width, canvas.height);

  ctx.fillStyle = '#ffffff';
  ctx.font = '16px Plus Jakarta Sans, sans-serif';
  ctx.textAlign = 'center';
  ctx.fillText('Academic Knowledge Graph', canvas.width / 2, 40);

  // Distribute nodes circular
  var centerX = canvas.width / 2;
  var centerY = canvas.height / 2 + 10;
  var radius = Math.min(centerX, centerY) - 80;

  var coords = {};
  for (var i = 0; i < nodes.length; i++) {
    var angle = (i / nodes.length) * 2 * Math.PI;
    var x = centerX + radius * Math.cos(angle);
    var y = centerY + radius * Math.sin(angle);
    coords[nodes[i].id] = { x: x, y: y };
  }

  // Draw Edges
  ctx.strokeStyle = '#475569';
  ctx.lineWidth = 1;
  edges.forEach(function(e) {
    if (coords[e.from] && coords[e.to]) {
      ctx.beginPath();
      ctx.moveTo(coords[e.from].x, coords[e.from].y);
      ctx.lineTo(coords[e.to].x, coords[e.to].y);
      ctx.stroke();
    }
  });

  // Draw Nodes
  nodes.forEach(function(n) {
    var c = coords[n.id];
    if (c) {
      ctx.beginPath();
      ctx.arc(c.x, c.y, 14, 0, 2 * Math.PI);
      ctx.fillStyle = (n.mastery_score >= 80) ? '#10b981' : ((n.mastery_score >= 45) ? '#38bdf8' : '#f59e0b');
      ctx.fill();
      ctx.strokeStyle = '#ffffff';
      ctx.lineWidth = 2;
      ctx.stroke();

      ctx.fillStyle = '#cbd5e1';
      ctx.font = '10px Plus Jakarta Sans, sans-serif';
      ctx.fillText(n.label.substring(0, 14), c.x, c.y + 24);
    }
  });
}
</script>
