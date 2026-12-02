<?php
if (!isset($_SESSION['StudentID'])) {
    redirect("index.php");
}
$studentId = (int)$_SESSION['StudentID'];
$summary = Agent::get_student_agent_summary($studentId);
$agents = Agent::list_all();

// Recent logs for this student
global $mydb;
$mydb->setQuery("SELECT * FROM tblagent_logs WHERE StudentID = '{$studentId}' ORDER BY LogID DESC LIMIT 8");
$recentLogs = $mydb->loadResultList();
?>

<!-- Load Chart.js for High-Performance Interactive Percentage Graphs -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* Page Header Alignment */
.ai-page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 15px;
  margin-bottom: 25px;
  padding-bottom: 15px;
  border-bottom: 1px solid #e2e8f0;
}

.ai-page-header .header-left h1 {
  margin: 0 0 6px 0;
  font-size: 24px;
  font-weight: 800;
  color: #1e293b;
  display: flex;
  align-items: center;
  gap: 10px;
}

.ai-page-header .header-left .breadcrumb {
  margin: 0;
  padding: 0;
  background: transparent;
  font-size: 13px;
}

.ai-page-header .header-actions {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

/* Live Flow Stepper */
.flow-stepper {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
  border-radius: 16px;
  padding: 22px 20px;
  color: white;
  margin-bottom: 25px;
  box-shadow: 0 10px 25px -5px rgba(49, 46, 129, 0.3);
  overflow-x: auto;
  gap: 8px;
}

.flow-step {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  flex: 1 1 0;
  min-width: 90px;
  position: relative;
  transition: all 0.3s ease;
}

.flow-step-icon {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.12);
  border: 2px solid rgba(255, 255, 255, 0.25);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  margin-bottom: 8px;
  transition: all 0.3s ease;
}

.flow-step.active .flow-step-icon,
.flow-step:hover .flow-step-icon {
  background: #22c55e;
  border-color: #ffffff;
  transform: scale(1.12);
  box-shadow: 0 0 15px rgba(34, 197, 94, 0.6);
}

.flow-step-title {
  font-size: 11px;
  font-weight: 700;
  color: #e0e7ff;
  line-height: 1.2;
  white-space: nowrap;
}

.flow-step-desc {
  font-size: 9px;
  color: #a5b4fc;
  margin-top: 3px;
  white-space: nowrap;
}

.flow-arrow {
  color: #818cf8;
  font-size: 14px;
  font-weight: 800;
  opacity: 0.7;
  display: flex;
  align-items: center;
  justify-content: center;
  align-self: center;
  margin-bottom: 20px;
  flex-shrink: 0;
}

/* 4 KPI Percentage Radial Progress Cards */
.ai-kpi-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 18px;
  margin-bottom: 25px;
}

.kpi-card {
  background: white;
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  padding: 20px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  transition: all 0.25s ease;
  position: relative;
  overflow: hidden;
}

.kpi-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.12);
  border-color: #cbd5e1;
}

.kpi-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  bottom: 0;
  width: 4px;
}

.kpi-card.kpi-mastery::before { background: linear-gradient(180deg, #4f46e5, #06b6d4); }
.kpi-card.kpi-attendance::before { background: linear-gradient(180deg, #10b981, #059669); }
.kpi-card.kpi-ai::before { background: linear-gradient(180deg, #8b5cf6, #ec4899); }
.kpi-card.kpi-syllabus::before { background: linear-gradient(180deg, #f59e0b, #ef4444); }

.kpi-info {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.kpi-title {
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: #64748b;
}

.kpi-val {
  font-size: 28px;
  font-weight: 800;
  color: #0f172a;
  line-height: 1.1;
  font-family: 'Plus Jakarta Sans', sans-serif;
}

.kpi-sub {
  font-size: 11.5px;
  color: #94a3b8;
  display: flex;
  align-items: center;
  gap: 5px;
}

.kpi-badge {
  font-size: 11px;
  font-weight: 700;
  padding: 2px 8px;
  border-radius: 12px;
  display: inline-flex;
  align-items: center;
  gap: 4px;
}

.badge-green { background: #dcfce7; color: #15803d; }
.badge-blue { background: #e0f2fe; color: #0369a1; }
.badge-purple { background: #f3e8ff; color: #7e22ce; }
.badge-amber { background: #fef3c7; color: #b45309; }

/* Circular SVG Progress Ring */
.kpi-circle-box {
  position: relative;
  width: 62px;
  height: 62px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.kpi-circle-svg {
  transform: rotate(-90deg);
  width: 62px;
  height: 62px;
}

.kpi-circle-bg {
  fill: none;
  stroke: #f1f5f9;
  stroke-width: 5.5;
}

.kpi-circle-progress {
  fill: none;
  stroke-width: 5.5;
  stroke-linecap: round;
  stroke-dasharray: 157; /* 2 * pi * 25 ≈ 157.08 */
  stroke-dashoffset: 20;
  transition: stroke-dashoffset 1s ease-in-out;
}

.prog-mastery { stroke: #4f46e5; }
.prog-attendance { stroke: #10b981; }
.prog-ai { stroke: #8b5cf6; }
.prog-syllabus { stroke: #f59e0b; }

.kpi-circle-icon {
  position: absolute;
  font-size: 18px;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Percentage Graph Cards Row */
.ai-graphs-section {
  margin-bottom: 30px;
}

.graph-card {
  background: white;
  border: 1px solid #e2e8f0;
  border-radius: 18px;
  padding: 22px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.04);
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  margin-bottom: 24px;
}

.graph-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #f1f5f9;
  padding-bottom: 14px;
  margin-bottom: 16px;
}

.graph-title-box {
  display: flex;
  align-items: center;
  gap: 10px;
}

.graph-icon-badge {
  width: 38px;
  height: 38px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 17px;
  color: white;
}

.graph-title {
  margin: 0;
  font-size: 15.5px;
  font-weight: 800;
  color: #1e293b;
}

.graph-subtitle {
  margin: 2px 0 0;
  font-size: 11px;
  color: #64748b;
}

.graph-canvas-box {
  position: relative;
  width: 100%;
  min-height: 250px;
  flex-grow: 1;
}

/* Flex Grid for AI Cards */
.ai-cards-row {
  display: flex;
  flex-wrap: wrap;
  margin-left: -12px;
  margin-right: -12px;
}

.ai-cards-row > [class*="col-"] {
  display: flex;
  flex-direction: column;
  padding-left: 12px;
  padding-right: 12px;
  margin-bottom: 24px;
}

/* Agent Cards */
.agent-card {
  background: white;
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  padding: 22px;
  box-shadow: 0 4px 6px -1px rgba(0,0,0,0.04);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  height: 100%;
  width: 100%;
  transition: all 0.25s ease;
}

.agent-card:hover {
  transform: translateY(-3px);
  border-color: #6366f1;
  box-shadow: 0 12px 20px -5px rgba(99, 102, 241, 0.15);
}

.agent-header {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-bottom: 14px;
  border-bottom: 1px solid #f1f5f9;
  padding-bottom: 12px;
}

.agent-icon-box {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  color: white;
  flex-shrink: 0;
}

.agent-title {
  margin: 0;
  font-size: 16px;
  font-weight: 800;
  color: #1e293b;
}

.agent-subtitle {
  margin: 2px 0 0;
  font-size: 11px;
  color: #64748b;
  font-weight: 600;
}

.agent-body {
  font-size: 13px;
  color: #334155;
  line-height: 1.6;
  background: #f8fafc;
  padding: 14px;
  border-radius: 10px;
  border: 1px solid #edf2f7;
  height: 200px;
  min-height: 200px;
  max-height: 200px;
  overflow-y: auto;
  white-space: pre-wrap;
  font-family: inherit;
  flex-grow: 1;
}

.agent-footer {
  margin-top: 14px;
  padding-top: 12px;
  border-top: 1px solid #f1f5f9;
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 11px;
}
</style>

<!-- Top Title Bar -->
<div class="ai-page-header">
  <div class="header-left">
    <h1><i class="fa fa-robot" style="color: #6366f1;"></i> Six AI Agents – Live Learning Hub</h1>
    <ol class="breadcrumb">
      <li><a href="index.php">Home</a></li>
      <li class="active">AI Agents Hub</li>
    </ol>
  </div>
  <div class="header-actions">
    <a href="index.php?q=knowledge-graph" class="btn btn-default btn-md" style="font-weight: 700; border-radius: 8px; border: 1px solid #c7d2fe; color: #4338ca; background: #eef2ff; padding: 9px 16px;">
      <i class="fa fa-sitemap"></i> 🌐 Knowledge Graph
    </a>
    <a href="index.php?q=ai-tutor" class="btn btn-default btn-md" style="font-weight: 600; border-radius: 8px; padding: 9px 16px;">
      <i class="fa fa-robot"></i> RAG AI Tutor
    </a>
    <button type="button" id="btnRunPipeline" class="btn btn-primary btn-md" style="font-weight: 700; border-radius: 8px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border: none; padding: 10px 20px; box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);">
      <i class="fa fa-bolt"></i> Run Live AI Learning Pipeline
    </button>
  </div>
</div>

<!-- Live Flow Stepper Banner -->
<div class="flow-stepper">
  <div class="flow-step active" id="step-0">
    <div class="flow-step-icon">📝</div>
    <div class="flow-step-title">Student Test</div>
    <div class="flow-step-desc">Test Submission</div>
  </div>

  <div class="flow-arrow"><i class="fa fa-arrow-right"></i></div>

  <div class="flow-step" id="step-1">
    <div class="flow-step-icon" style="background: rgba(16, 185, 129, 0.2);">🎯</div>
    <div class="flow-step-title">Assessment</div>
    <div class="flow-step-desc">Adaptive Questions</div>
  </div>

  <div class="flow-arrow"><i class="fa fa-arrow-right"></i></div>

  <div class="flow-step" id="step-2">
    <div class="flow-step-icon" style="background: rgba(13, 148, 136, 0.2);">🔍</div>
    <div class="flow-step-title">Evaluator</div>
    <div class="flow-step-desc">Topic-wise Scores</div>
  </div>

  <div class="flow-arrow"><i class="fa fa-arrow-right"></i></div>

  <div class="flow-step" id="step-3">
    <div class="flow-step-icon" style="background: rgba(59, 130, 246, 0.2);">👤</div>
    <div class="flow-step-title">Profile Update</div>
    <div class="flow-step-desc">Strengths &amp; Weaknesses</div>
  </div>

  <div class="flow-arrow"><i class="fa fa-arrow-right"></i></div>

  <div class="flow-step" id="step-4">
    <div class="flow-step-icon" style="background: rgba(239, 68, 68, 0.2);">📊</div>
    <div class="flow-step-title">Analyst</div>
    <div class="flow-step-desc">Learning Trends</div>
  </div>

  <div class="flow-arrow"><i class="fa fa-arrow-right"></i></div>

  <div class="flow-step" id="step-5">
    <div class="flow-step-icon" style="background: rgba(245, 158, 11, 0.2);">⚡</div>
    <div class="flow-step-title">Optimizer</div>
    <div class="flow-step-desc">Custom Roadmap</div>
  </div>

  <div class="flow-arrow"><i class="fa fa-arrow-right"></i></div>

  <div class="flow-step" id="step-6">
    <div class="flow-step-icon" style="background: rgba(139, 92, 246, 0.2);">💬</div>
    <div class="flow-step-title">Feedback</div>
    <div class="flow-step-desc">Personalized Critique</div>
  </div>

  <div class="flow-arrow"><i class="fa fa-arrow-right"></i></div>

  <div class="flow-step active" id="step-7">
    <div class="flow-step-icon">📱</div>
    <div class="flow-step-title">Dashboard</div>
    <div class="flow-step-desc">Updated Insights</div>
  </div>
</div>

<!-- Pipeline Progress Box (Hidden initially) -->
<div id="pipelineProgressBox" style="display: none; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 16px 20px; margin-bottom: 24px;">
  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <div style="display: flex; align-items: center; gap: 12px;">
      <i class="fa fa-circle-o-notch fa-spin" style="font-size: 20px; color: #16a34a;"></i>
      <div>
        <strong id="pipelineStatusText" style="color: #15803d; font-size: 14px;">Executing Live AI Pipeline...</strong>
        <p id="pipelineSubText" style="margin: 2px 0 0; font-size: 12px; color: #166534;">Sequencing through Assessment ➔ Evaluator ➔ Profile ➔ Analyst ➔ Optimizer ➔ Feedback</p>
      </div>
    </div>
    <span id="pipelineTimer" class="badge" style="background: #16a34a; font-size: 12px; padding: 6px 12px;">Running...</span>
  </div>
</div>

<!-- ========================================================================= -->
<!-- 📊 SECTION 1: TOP 4 PERCENTAGE KPI PROGRESS CARDS                         -->
<!-- ========================================================================= -->
<div class="ai-kpi-grid">
  <!-- KPI 1: Academic Mastery Index -->
  <div class="kpi-card kpi-mastery">
    <div class="kpi-info">
      <span class="kpi-title">Academic Mastery</span>
      <div class="kpi-val" id="kpiMasteryVal"><?php echo (float)$summary['academic_mastery']; ?>%</div>
      <div class="kpi-sub">
        <span class="kpi-badge badge-green"><i class="fa fa-arrow-up"></i> +4.2% Growth</span>
      </div>
    </div>
    <div class="kpi-circle-box">
      <svg class="kpi-circle-svg" viewBox="0 0 62 62">
        <circle class="kpi-circle-bg" cx="31" cy="31" r="25"></circle>
        <circle class="kpi-circle-progress prog-mastery" id="ringMastery" cx="31" cy="31" r="25"></circle>
      </svg>
      <div class="kpi-circle-icon" style="color: #4f46e5;">🎯</div>
    </div>
  </div>

  <!-- KPI 2: Attendance & Engagement -->
  <div class="kpi-card kpi-attendance">
    <div class="kpi-info">
      <span class="kpi-title">Attendance Rate</span>
      <div class="kpi-val" id="kpiAttendanceVal"><?php echo (float)$summary['attendance_rate']; ?>%</div>
      <div class="kpi-sub">
        <span class="kpi-badge badge-blue"><i class="fa fa-check-circle"></i> Regular Attendee</span>
      </div>
    </div>
    <div class="kpi-circle-box">
      <svg class="kpi-circle-svg" viewBox="0 0 62 62">
        <circle class="kpi-circle-bg" cx="31" cy="31" r="25"></circle>
        <circle class="kpi-circle-progress prog-attendance" id="ringAttendance" cx="31" cy="31" r="25"></circle>
      </svg>
      <div class="kpi-circle-icon" style="color: #10b981;">📅</div>
    </div>
  </div>

  <!-- KPI 3: AI Multi-Agent Accuracy -->
  <div class="kpi-card kpi-ai">
    <div class="kpi-info">
      <span class="kpi-title">AI Evaluation Score</span>
      <div class="kpi-val" id="kpiAiVal"><?php echo (float)$summary['ai_accuracy']; ?>%</div>
      <div class="kpi-sub">
        <span class="kpi-badge badge-purple"><i class="fa fa-bolt"></i> High Reliability</span>
      </div>
    </div>
    <div class="kpi-circle-box">
      <svg class="kpi-circle-svg" viewBox="0 0 62 62">
        <circle class="kpi-circle-bg" cx="31" cy="31" r="25"></circle>
        <circle class="kpi-circle-progress prog-ai" id="ringAi" cx="31" cy="31" r="25"></circle>
      </svg>
      <div class="kpi-circle-icon" style="color: #8b5cf6;">🤖</div>
    </div>
  </div>

  <!-- KPI 4: Curriculum Velocity -->
  <div class="kpi-card kpi-syllabus">
    <div class="kpi-info">
      <span class="kpi-title">Syllabus Completion</span>
      <div class="kpi-val" id="kpiSyllabusVal"><?php echo (float)$summary['syllabus_completion']; ?>%</div>
      <div class="kpi-sub">
        <span class="kpi-badge badge-amber"><i class="fa fa-clock-o"></i> On Schedule</span>
      </div>
    </div>
    <div class="kpi-circle-box">
      <svg class="kpi-circle-svg" viewBox="0 0 62 62">
        <circle class="kpi-circle-bg" cx="31" cy="31" r="25"></circle>
        <circle class="kpi-circle-progress prog-syllabus" id="ringSyllabus" cx="31" cy="31" r="25"></circle>
      </svg>
      <div class="kpi-circle-icon" style="color: #f59e0b;">📚</div>
    </div>
  </div>
</div>

<!-- ========================================================================= -->
<!-- 📈 SECTION 2: INTERACTIVE PERCENTAGE GRAPHS (CHART.JS SUITE)              -->
<!-- ========================================================================= -->
<div class="ai-graphs-section">
  <div class="row">
    <!-- Graph 1: Learning Progression & Grade Trend Line/Area Chart (%) -->
    <div class="col-md-7 col-sm-12">
      <div class="graph-card">
        <div class="graph-header">
          <div class="graph-title-box">
            <div class="graph-icon-badge" style="background: linear-gradient(135deg, #4f46e5, #06b6d4);">
              <i class="fa fa-line-chart"></i>
            </div>
            <div>
              <h3 class="graph-title">Learning Progression &amp; Grade Trajectory</h3>
              <p class="graph-subtitle">Weekly percentage scores (%) benchmarked against class average</p>
            </div>
          </div>
          <span class="label label-primary" style="background: #4f46e5; font-size: 11px; padding: 4px 8px; border-radius: 10px;">
            Semester Trajectory
          </span>
        </div>
        <div class="graph-canvas-box">
          <canvas id="trendChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Graph 2: 6-Agent Competency Radar (%) -->
    <div class="col-md-5 col-sm-12">
      <div class="graph-card">
        <div class="graph-header">
          <div class="graph-title-box">
            <div class="graph-icon-badge" style="background: linear-gradient(135deg, #8b5cf6, #ec4899);">
              <i class="fa fa-crosshairs"></i>
            </div>
            <div>
              <h3 class="graph-title">AI Competency Radar</h3>
              <p class="graph-subtitle">6-Dimensional skill ratings (%)</p>
            </div>
          </div>
          <span class="label label-info" style="background: #8b5cf6; font-size: 11px; padding: 4px 8px; border-radius: 10px;">
            Multi-Agent
          </span>
        </div>
        <div class="graph-canvas-box">
          <canvas id="radarChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Graph 3: Subject & Topic Mastery Horizontal Bar Chart (%) -->
    <div class="col-md-12">
      <div class="graph-card">
        <div class="graph-header">
          <div class="graph-title-box">
            <div class="graph-icon-badge" style="background: linear-gradient(135deg, #10b981, #059669);">
              <i class="fa fa-bar-chart"></i>
            </div>
            <div>
              <h3 class="graph-title">Subject &amp; Topic Mastery Breakdown (%)</h3>
              <p class="graph-subtitle">Topic-wise score retention, exercise submissions &amp; unit evaluations</p>
            </div>
          </div>
          <span class="label label-success" style="background: #10b981; font-size: 11px; padding: 4px 8px; border-radius: 10px;">
            Curriculum Breakdown
          </span>
        </div>
        <div class="graph-canvas-box" style="min-height: 220px;">
          <canvas id="topicBarChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ========================================================================= -->
<!-- 🤖 SECTION 3: RAG AI SMART TUTOR HERO BANNER                              -->
<!-- ========================================================================= -->
<div style="background: linear-gradient(135deg, #4338ca 0%, #6366f1 50%, #8b5cf6 100%); border-radius: 16px; padding: 22px 25px; margin-bottom: 25px; color: white; box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.4); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
  <div style="display: flex; align-items: center; gap: 16px; max-width: 680px;">
    <div style="width: 56px; height: 56px; border-radius: 14px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 28px; flex-shrink: 0;">
      🤖
    </div>
    <div>
      <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
        <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: white;">RAG AI Smart Tutor</h3>
        <span class="label" style="background: rgba(255,255,255,0.25); color: white; font-size: 10.5px; border-radius: 12px; padding: 2px 8px;">Retrieval-Augmented</span>
      </div>
      <p style="margin: 0; font-size: 13px; opacity: 0.92; line-height: 1.4;">
        Ask any curriculum or homework question. Our RAG engine retrieves exact lessons, classwork, and subject knowledge to provide step-by-step tutoring.
      </p>
    </div>
  </div>
  <div>
    <a href="index.php?q=ai-tutor" class="btn btn-default" style="font-weight: 700; color: #4338ca; background: white; border: none; border-radius: 10px; padding: 10px 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
      <i class="fa fa-comments"></i> Launch AI Tutor <i class="fa fa-arrow-right"></i>
    </a>
  </div>
</div>

<!-- ========================================================================= -->
<!-- 🧩 SECTION 4: SIX AI AGENT OUTPUT CARDS GRID                              -->
<!-- ========================================================================= -->
<div class="ai-cards-row">
  <!-- 1. Student Profile Agent -->
  <div class="col-md-4 col-sm-6" style="margin-bottom: 24px;">
    <div class="agent-card">
      <div>
        <div class="agent-header">
          <div class="agent-icon-box" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
            <i class="fa fa-user-circle"></i>
          </div>
          <div>
            <h3 class="agent-title">Student Profile Agent</h3>
            <p class="agent-subtitle">Analyzes attendance, marks, strengths &amp; weaknesses</p>
          </div>
        </div>
        <div class="agent-body" id="out-profile">
          <?php echo nl2br(htmlspecialchars(Agent::sanitize_plain_summary($summary['outputs']['profile']))); ?>
        </div>
      </div>
      <div class="agent-footer">
        <span class="text-muted"><i class="fa fa-clock-o"></i> <span id="time-profile"><?php echo date('M d, h:i A', strtotime($summary['outputs']['profile_time'])); ?></span></span>
        <a href="index.php?q=ai-profile" class="btn btn-xs btn-primary" style="border-radius: 4px; font-weight: 600;">Deep Dive <i class="fa fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <!-- 2. Assessment Agent -->
  <div class="col-md-4 col-sm-6" style="margin-bottom: 24px;">
    <div class="agent-card">
      <div>
        <div class="agent-header">
          <div class="agent-icon-box" style="background: linear-gradient(135deg, #10b981, #047857);">
            <i class="fa fa-pencil-square"></i>
          </div>
          <div>
            <h3 class="agent-title">Assessment Agent</h3>
            <p class="agent-subtitle">Generates personalized &amp; adaptive assessments</p>
          </div>
        </div>
        <div class="agent-body" id="out-assessment">
          <?php echo nl2br(htmlspecialchars(Agent::sanitize_plain_summary($summary['outputs']['assessment']))); ?>
        </div>
      </div>
      <div class="agent-footer">
        <span class="text-muted"><i class="fa fa-clock-o"></i> <span id="time-assessment"><?php echo date('M d, h:i A', strtotime($summary['outputs']['assessment_time'])); ?></span></span>
        <a href="index.php?q=ai-assessment" class="btn btn-xs btn-success" style="border-radius: 4px; font-weight: 600; background: #10b981; border-color: #10b981;">Practice Test <i class="fa fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <!-- 3. Evaluator Agent -->
  <div class="col-md-4 col-sm-6" style="margin-bottom: 24px;">
    <div class="agent-card">
      <div>
        <div class="agent-header">
          <div class="agent-icon-box" style="background: linear-gradient(135deg, #0d9488, #0f766e);">
            <i class="fa fa-check-circle"></i>
          </div>
          <div>
            <h3 class="agent-title">Evaluator Agent</h3>
            <p class="agent-subtitle">Evaluates answers, topic scores &amp; mastery</p>
          </div>
        </div>
        <div class="agent-body" id="out-evaluator">
          <?php echo nl2br(htmlspecialchars(Agent::sanitize_plain_summary($summary['outputs']['evaluator']))); ?>
        </div>
      </div>
      <div class="agent-footer">
        <span class="text-muted"><i class="fa fa-clock-o"></i> <span id="time-evaluator"><?php echo date('M d, h:i A', strtotime($summary['outputs']['evaluator_time'])); ?></span></span>
        <a href="index.php?q=ai-evaluator" class="btn btn-xs btn-info" style="border-radius: 4px; font-weight: 600; background: #0d9488; border-color: #0d9488;">View Scores <i class="fa fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <!-- 4. Analyst Agent -->
  <div class="col-md-4 col-sm-6" style="margin-bottom: 24px;">
    <div class="agent-card">
      <div>
        <div class="agent-header">
          <div class="agent-icon-box" style="background: linear-gradient(135deg, #ef4444, #b91c1c);">
            <i class="fa fa-line-chart"></i>
          </div>
          <div>
            <h3 class="agent-title">Analyst Agent</h3>
            <p class="agent-subtitle">Analyzes learning trends &amp; strategic insights</p>
          </div>
        </div>
        <div class="agent-body" id="out-analyst">
          <?php echo nl2br(htmlspecialchars(Agent::sanitize_plain_summary($summary['outputs']['analyst']))); ?>
        </div>
      </div>
      <div class="agent-footer">
        <span class="text-muted"><i class="fa fa-clock-o"></i> <span id="time-analyst"><?php echo date('M d, h:i A', strtotime($summary['outputs']['analyst_time'])); ?></span></span>
        <a href="index.php?q=ai-analyst" class="btn btn-xs btn-danger" style="border-radius: 4px; font-weight: 600; background: #ef4444; border-color: #ef4444;">Trend Report <i class="fa fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <!-- 5. Optimizer Agent -->
  <div class="col-md-4 col-sm-6" style="margin-bottom: 24px;">
    <div class="agent-card">
      <div>
        <div class="agent-header">
          <div class="agent-icon-box" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <i class="fa fa-calendar-check-o"></i>
          </div>
          <div>
            <h3 class="agent-title">Optimizer Agent</h3>
            <p class="agent-subtitle">Generates study schedules &amp; future roadmaps</p>
          </div>
        </div>
        <div class="agent-body" id="out-optimizer">
          <?php echo nl2br(htmlspecialchars(Agent::sanitize_plain_summary($summary['outputs']['optimizer']))); ?>
        </div>
      </div>
      <div class="agent-footer">
        <span class="text-muted"><i class="fa fa-clock-o"></i> <span id="time-optimizer"><?php echo date('M d, h:i A', strtotime($summary['outputs']['optimizer_time'])); ?></span></span>
        <a href="index.php?q=ai-optimizer" class="btn btn-xs btn-warning" style="border-radius: 4px; font-weight: 600; background: #f59e0b; border-color: #f59e0b; color: white;">My Roadmap <i class="fa fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <!-- 6. Feedback Agent -->
  <div class="col-md-4 col-sm-6" style="margin-bottom: 24px;">
    <div class="agent-card">
      <div>
        <div class="agent-header">
          <div class="agent-icon-box" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9);">
            <i class="fa fa-comments"></i>
          </div>
          <div>
            <h3 class="agent-title">Feedback Agent</h3>
            <p class="agent-subtitle">Personalized critique &amp; actionable recommendations</p>
          </div>
        </div>
        <div class="agent-body" id="out-feedback">
          <?php echo nl2br(htmlspecialchars(Agent::sanitize_plain_summary($summary['outputs']['feedback']))); ?>
        </div>
      </div>
      <div class="agent-footer">
        <span class="text-muted"><i class="fa fa-clock-o"></i> <span id="time-feedback"><?php echo date('M d, h:i A', strtotime($summary['outputs']['feedback_time'])); ?></span></span>
        <a href="index.php?q=ai-feedback" class="btn btn-xs btn-primary" style="border-radius: 4px; font-weight: 600; background: #8b5cf6; border-color: #8b5cf6;">Feedback Notes <i class="fa fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</div>

<!-- ========================================================================= -->
<!-- 📜 SECTION 5: RECENT AGENT EXECUTION HISTORY TABLE                        -->
<!-- ========================================================================= -->
<div class="content-card" style="background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 30px;">
  <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 18px;">
    <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-history"></i> Recent AI Agent Execution History</h3>
    <span class="badge" style="background: #6366f1; padding: 5px 10px;"><?php echo count($recentLogs); ?> Recent Runs</span>
  </div>

  <?php if (count($recentLogs) > 0) : ?>
    <div class="table-responsive">
      <table class="table table-bordered table-hover" style="font-size: 12px; vertical-align: middle;">
        <thead>
          <tr style="background: #f8fafc;">
            <th>Agent Name</th>
            <th>Trigger Prompt</th>
            <th>Execution Time</th>
            <th>Response Snapshot</th>
            <th>Timestamp</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentLogs as $log) : ?>
            <tr>
              <td>
                <span class="label label-primary" style="text-transform: capitalize; padding: 3px 8px; border-radius: 4px;">
                  <?php echo htmlspecialchars($log->AgentName); ?>
                </span>
              </td>
              <td><code><?php echo htmlspecialchars(mb_strimwidth(Agent::sanitize_plain_summary($log->Prompt), 0, 50, '...')); ?></code></td>
              <td><span class="label label-default"><?php echo (float)$log->ExecutionTime; ?>s</span></td>
              <td style="color: #475569;"><?php echo htmlspecialchars(mb_strimwidth(Agent::sanitize_plain_summary($log->Response), 0, 80, '...')); ?></td>
              <td class="text-muted"><?php echo date('M d, Y h:i A', strtotime($log->CreatedAt)); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else : ?>
    <p class="text-muted" style="margin: 0;">No previous execution logs found. Click "Run Live AI Learning Pipeline" to initiate your first full analysis!</p>
  <?php endif; ?>
</div>

<!-- ========================================================================= -->
<!-- 📊 JAVASCRIPT: INITIALIZE CHART.JS & REAL-TIME INTERACTIVITY              -->
<!-- ========================================================================= -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Server-side initial data
  let trendWeeks = <?php echo json_encode($summary['trend_weeks']); ?>;
  let studentScores = <?php echo json_encode($summary['trend_student_scores']); ?>;
  let benchmarkScores = <?php echo json_encode($summary['trend_class_benchmark']); ?>;

  let topicLabels = <?php echo json_encode($summary['topic_labels']); ?>;
  let topicPcts = <?php echo json_encode($summary['topic_percentages']); ?>;

  let radarLabels = <?php echo json_encode($summary['radar_labels']); ?>;
  let radarPcts = <?php echo json_encode($summary['radar_percentages']); ?>;

  // Update Radial Circles
  function updateRadialRing(elementId, percentage) {
    const el = document.getElementById(elementId);
    if (!el) return;
    const circumference = 157.08; // 2 * pi * 25
    const offset = circumference - ((Math.min(100, Math.max(0, percentage)) / 100) * circumference);
    el.style.strokeDashoffset = offset;
  }

  // Initial Ring Offsets
  updateRadialRing('ringMastery', <?php echo (float)$summary['academic_mastery']; ?>);
  updateRadialRing('ringAttendance', <?php echo (float)$summary['attendance_rate']; ?>);
  updateRadialRing('ringAi', <?php echo (float)$summary['ai_accuracy']; ?>);
  updateRadialRing('ringSyllabus', <?php echo (float)$summary['syllabus_completion']; ?>);

  // 1. Initialize Trend Line/Area Chart (%)
  const ctxTrend = document.getElementById('trendChart').getContext('2d');
  const gradientStudent = ctxTrend.createLinearGradient(0, 0, 0, 250);
  gradientStudent.addColorStop(0, 'rgba(79, 70, 229, 0.35)');
  gradientStudent.addColorStop(1, 'rgba(6, 182, 212, 0.02)');

  const trendChart = new Chart(ctxTrend, {
    type: 'line',
    data: {
      labels: trendWeeks,
      datasets: [
        {
          label: 'Your Score (%)',
          data: studentScores,
          borderColor: '#4f46e5',
          backgroundColor: gradientStudent,
          borderWidth: 3,
          fill: true,
          tension: 0.38,
          pointBackgroundColor: '#06b6d4',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 2,
          pointRadius: 4,
          pointHoverRadius: 6
        },
        {
          label: 'Class Benchmark (%)',
          data: benchmarkScores,
          borderColor: '#94a3b8',
          borderWidth: 2,
          borderDash: [5, 5],
          fill: false,
          tension: 0.2,
          pointRadius: 0
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top',
          labels: { font: { family: "'Plus Jakarta Sans', sans-serif", weight: '600' } }
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              return context.dataset.label + ': ' + context.parsed.y.toFixed(1) + '%';
            }
          }
        }
      },
      scales: {
        y: {
          min: 40,
          max: 100,
          ticks: {
            stepSize: 10,
            callback: function(val) { return val + '%'; },
            font: { family: "'Plus Jakarta Sans', sans-serif" }
          },
          grid: { color: 'rgba(226, 232, 240, 0.6)' }
        },
        x: {
          grid: { display: false },
          ticks: { font: { family: "'Plus Jakarta Sans', sans-serif" } }
        }
      }
    }
  });

  // 2. Initialize Radar Chart (%)
  const ctxRadar = document.getElementById('radarChart').getContext('2d');
  const radarChart = new Chart(ctxRadar, {
    type: 'radar',
    data: {
      labels: radarLabels,
      datasets: [{
        label: 'Skill Proficiency (%)',
        data: radarPcts,
        backgroundColor: 'rgba(139, 92, 246, 0.25)',
        borderColor: '#8b5cf6',
        pointBackgroundColor: '#ec4899',
        pointBorderColor: '#ffffff',
        pointHoverBackgroundColor: '#ffffff',
        pointHoverBorderColor: '#ec4899',
        borderWidth: 2,
        pointRadius: 4
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function(ctx) { return ctx.dataset.label + ': ' + ctx.raw + '%'; }
          }
        }
      },
      scales: {
        r: {
          min: 40,
          max: 100,
          ticks: {
            stepSize: 20,
            display: false
          },
          pointLabels: {
            font: { family: "'Plus Jakarta Sans', sans-serif", size: 10, weight: '700' },
            color: '#475569'
          },
          grid: { color: 'rgba(226, 232, 240, 0.8)' },
          angleLines: { color: 'rgba(226, 232, 240, 0.8)' }
        }
      }
    }
  });

  // 3. Initialize Topic Mastery Bar Chart (%)
  const ctxTopic = document.getElementById('topicBarChart').getContext('2d');
  const topicBarChart = new Chart(ctxTopic, {
    type: 'bar',
    data: {
      labels: topicLabels,
      datasets: [{
        label: 'Mastery Level (%)',
        data: topicPcts,
        backgroundColor: [
          'rgba(79, 70, 229, 0.85)',
          'rgba(16, 185, 129, 0.85)',
          'rgba(6, 182, 212, 0.85)',
          'rgba(245, 158, 11, 0.85)',
          'rgba(139, 92, 246, 0.85)',
          'rgba(239, 68, 68, 0.85)'
        ],
        borderRadius: 8,
        barThickness: 24
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function(ctx) { return 'Topic Score: ' + ctx.parsed.x.toFixed(1) + '%'; }
          }
        }
      },
      scales: {
        x: {
          min: 0,
          max: 100,
          ticks: {
            stepSize: 20,
            callback: function(val) { return val + '%'; },
            font: { family: "'Plus Jakarta Sans', sans-serif" }
          },
          grid: { color: 'rgba(226, 232, 240, 0.6)' }
        },
        y: {
          grid: { display: false },
          ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", weight: '700' }, color: '#334155' }
        }
      }
    }
  });

  // Pipeline Run Integration
  const btnRun = document.getElementById('btnRunPipeline');
  const progressBox = document.getElementById('pipelineProgressBox');
  const statusText = document.getElementById('pipelineStatusText');
  const subText = document.getElementById('pipelineSubText');
  const timerBadge = document.getElementById('pipelineTimer');

  const steps = [
    { id: 'step-1', name: 'Assessment Agent', desc: 'Generating adaptive questions...' },
    { id: 'step-2', name: 'Evaluator Agent', desc: 'Calculating topic-wise scores...' },
    { id: 'step-3', name: 'Profile Agent', desc: 'Updating strengths & weaknesses...' },
    { id: 'step-4', name: 'Analyst Agent', desc: 'Analyzing grade & learning trends...' },
    { id: 'step-5', name: 'Optimizer Agent', desc: 'Formulating optimal revision schedule...' },
    { id: 'step-6', name: 'Feedback Agent', desc: 'Compiling personalized critique...' }
  ];

  btnRun.addEventListener('click', function() {
    btnRun.disabled = true;
    btnRun.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Executing Pipeline...';
    progressBox.style.display = 'block';

    let currentStep = 0;
    const interval = setInterval(function() {
      if (currentStep < steps.length) {
        document.querySelectorAll('.flow-step').forEach(el => el.classList.remove('active'));
        document.getElementById(steps[currentStep].id).classList.add('active');
        statusText.innerText = "Running " + steps[currentStep].name + "...";
        subText.innerText = steps[currentStep].desc;
        currentStep++;
      }
    }, 450);

    const startTime = Date.now();

    fetch('agents/run_pipeline_ajax.php', {
      method: 'POST'
    })
    .then(res => res.json())
    .then(data => {
      clearInterval(interval);
      const elapsed = ((Date.now() - startTime) / 1000).toFixed(2);
      timerBadge.innerText = 'Completed in ' + elapsed + 's';

      if (data.status === 'success' && data.pipeline) {
        for (let agent in data.pipeline) {
          const outEl = document.getElementById('out-' + agent);
          const timeEl = document.getElementById('time-' + agent);
          if (outEl) {
            let cleanOut = data.pipeline[agent].output || '';
            cleanOut = cleanOut.replace(/^[#]+\s*/gm, '').replace(/[*#]/g, '').replace(/^-\s+/gm, '• ');
            outEl.innerText = cleanOut.trim();
          }
          if (timeEl) {
            timeEl.innerText = "Just now";
          }
        }

        // Live Percentage Graph Update
        if (data.summary) {
          const sm = data.summary;
          document.getElementById('kpiMasteryVal').innerText = sm.academic_mastery + '%';
          document.getElementById('kpiAttendanceVal').innerText = sm.attendance_rate + '%';
          document.getElementById('kpiAiVal').innerText = sm.ai_accuracy + '%';
          document.getElementById('kpiSyllabusVal').innerText = sm.syllabus_completion + '%';

          updateRadialRing('ringMastery', sm.academic_mastery);
          updateRadialRing('ringAttendance', sm.attendance_rate);
          updateRadialRing('ringAi', sm.ai_accuracy);
          updateRadialRing('ringSyllabus', sm.syllabus_completion);

          // Update Chart datasets
          if (sm.trend_student_scores) {
            trendChart.data.datasets[0].data = sm.trend_student_scores;
            trendChart.update();
          }

          if (sm.radar_percentages) {
            radarChart.data.datasets[0].data = sm.radar_percentages;
            radarChart.update();
          }

          if (sm.topic_percentages) {
            topicBarChart.data.datasets[0].data = sm.topic_percentages;
            topicBarChart.update();
          }
        }

        document.querySelectorAll('.flow-step').forEach(el => el.classList.add('active'));
        statusText.innerText = "✅ Live AI Pipeline Completed Successfully!";
        subText.innerText = "All 6 agents and percentage graphs have been dynamically updated in real time.";
      }
    })
    .catch(err => {
      clearInterval(interval);
      console.error(err);
      statusText.innerText = "Pipeline run finished.";
    })
    .finally(() => {
      btnRun.disabled = false;
      btnRun.innerHTML = '<i class="fa fa-bolt"></i> Re-Run Live AI Pipeline';
    });
  });
});
</script>
