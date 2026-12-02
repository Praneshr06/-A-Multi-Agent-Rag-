<?php
if (!isset($_SESSION['USERID'])) {
    redirect(web_root . "admin/index.php");
}

$agents = Agent::list_all();

global $mydb;
// Fetch student list for analytics selector
$mydb->setQuery("SELECT StudentID, Fname, Lname, RegisterNo, Department, YearLevel FROM tblstudent ORDER BY Fname ASC");
$students = $mydb->loadResultList();

$selectedStudentId = isset($_GET['student_id']) ? (int)$_GET['student_id'] : ($students ? (int)$students[0]->StudentID : 1);
$studentSummary = Agent::get_student_agent_summary($selectedStudentId);

// Agent execution statistics
$agentStats = array();
foreach ($agents as $ag) {
    $mydb->setQuery("SELECT COUNT(*) as total_runs, AVG(ExecutionTime) as avg_latency 
                     FROM tblagent_logs WHERE AgentName = '{$ag->AgentName}'");
    $stat = $mydb->loadSingleResult();
    $agentStats[$ag->AgentName] = array(
        'total_runs' => $stat ? (int)$stat->total_runs : 0,
        'avg_latency' => $stat && $stat->avg_latency ? round($stat->avg_latency, 3) : 0.045
    );
}

// All recent logs
$mydb->setQuery("SELECT l.*, s.Fname, s.Lname, s.RegisterNo 
                 FROM tblagent_logs l 
                 LEFT JOIN tblstudent s ON l.StudentID = s.StudentID 
                 ORDER BY l.LogID DESC LIMIT 15");
$allLogs = $mydb->loadResultList();
?>

<style>
/* Page Header Alignment */
.staff-ai-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 15px;
  margin-bottom: 25px;
  padding-bottom: 15px;
  border-bottom: 1px solid #e2e8f0;
}

.staff-ai-header .header-left h1 {
  margin: 0 0 6px 0;
  font-size: 24px;
  font-weight: 800;
  color: #1e293b;
  display: flex;
  align-items: center;
  gap: 10px;
}

.staff-ai-header .header-left .breadcrumb {
  margin: 0;
  padding: 0;
  background: transparent;
  font-size: 13px;
}

/* Live Flow Banner */
.staff-flow-banner {
  background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
  border-radius: 14px;
  padding: 20px 24px;
  color: white;
  margin-bottom: 25px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.flow-step-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  border-radius: 20px;
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.15);
  font-size: 11px;
  font-weight: 700;
  color: #f1f5f9;
}

.flow-step-pill.active {
  background: #10b981;
  border-color: #10b981;
}

/* Flex Grid for Cards */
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
  margin-bottom: 20px;
}

/* Agent Status Cards */
.status-agent-card {
  background: white;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 20px;
  height: 100%;
  width: 100%;
  box-shadow: 0 2px 4px rgba(0,0,0,0.03);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  transition: all 0.2s ease;
}

.status-agent-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 16px -4px rgba(0,0,0,0.08);
  border-color: #818cf8;
}

.inspector-card {
  background: white;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 18px;
  height: 100%;
  width: 100%;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.agent-inspector-box {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 14px;
  margin-top: 10px;
  font-size: 13px;
  color: #334155;
  line-height: 1.6;
  white-space: pre-wrap;
  height: 200px;
  min-height: 200px;
  max-height: 200px;
  overflow-y: auto;
  flex-grow: 1;
}
</style>

<div class="staff-ai-header">
  <div class="header-left">
    <h1><i class="fa fa-robot" style="color: #6366f1;"></i> Staff AI Agents Dashboard</h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
      <li class="active">AI Agents Ecosystem</li>
    </ol>
  </div>
  <a href="<?php echo web_root; ?>admin/index.php" class="btn btn-default btn-md" style="font-weight: 600; border-radius: 8px; padding: 9px 16px;">
    <i class="fa fa-arrow-left"></i> Back to Dashboard
  </a>
</div>

<!-- Live Flow Architecture Banner -->
<div class="staff-flow-banner">
  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px;">
    <div style="display: flex; align-items: center; gap: 10px;">
      <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: #22c55e; animation: pulse 1.5s infinite;"></span>
      <strong style="font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">Live 6-Agent Execution Pipeline</strong>
    </div>
    <span class="badge" style="background: rgba(255,255,255,0.2); font-size: 11px; padding: 4px 10px;">Active &amp; Calibrated</span>
  </div>
  
  <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
    <span class="flow-step-pill">📝 Student takes test</span>
    <span style="color: #64748b;">➔</span>
    <span class="flow-step-pill" style="background: rgba(16, 185, 129, 0.25);">🎯 1. Assessment</span>
    <span style="color: #64748b;">➔</span>
    <span class="flow-step-pill" style="background: rgba(13, 148, 136, 0.25);">🔍 2. Evaluator</span>
    <span style="color: #64748b;">➔</span>
    <span class="flow-step-pill" style="background: rgba(59, 130, 246, 0.25);">👤 3. Profile Update</span>
    <span style="color: #64748b;">➔</span>
    <span class="flow-step-pill" style="background: rgba(239, 68, 68, 0.25);">📊 4. Analyst</span>
    <span style="color: #64748b;">➔</span>
    <span class="flow-step-pill" style="background: rgba(245, 158, 11, 0.25);">⚡ 5. Optimizer</span>
    <span style="color: #64748b;">➔</span>
    <span class="flow-step-pill" style="background: rgba(139, 92, 246, 0.25);">💬 6. Feedback</span>
    <span style="color: #64748b;">➔</span>
    <span class="flow-step-pill" style="background: #10b981;">📱 Student Dashboard</span>
  </div>
</div>

<!-- Section 1: Live Agent Status & Configuration Grid -->
<div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 25px;">
  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px; margin-bottom: 20px;">
    <div>
      <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-sliders"></i> Live Agent Status &amp; Configuration</h3>
      <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">Real-time health, models, and execution metrics for all 6 autonomous agents.</p>
    </div>
    <span class="badge" style="background: #6366f1; padding: 6px 12px; font-size: 13px;">6 Active Agents</span>
  </div>

  <div class="ai-cards-row">
    <?php foreach ($agents as $agent) : ?>
      <?php 
        $st = isset($agentStats[$agent->AgentName]) ? $agentStats[$agent->AgentName] : array('total_runs' => 0, 'avg_latency' => 0.045);
        $icon = 'fa-cogs';
        $iconBg = '#6366f1';
        switch ($agent->AgentName) {
          case 'profile': $icon = 'fa-user-circle'; $iconBg = '#3b82f6'; break;
          case 'assessment': $icon = 'fa-pencil-square'; $iconBg = '#10b981'; break;
          case 'evaluator': $icon = 'fa-check-circle'; $iconBg = '#0d9488'; break;
          case 'analyst': $icon = 'fa-line-chart'; $iconBg = '#ef4444'; break;
          case 'optimizer': $icon = 'fa-calendar-check-o'; $iconBg = '#f59e0b'; break;
          case 'feedback': $icon = 'fa-comments'; $iconBg = '#8b5cf6'; break;
        }
      ?>
      <div class="col-md-4 col-sm-6">
        <div class="status-agent-card">
          <div>
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
              <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: <?php echo $iconBg; ?>; color: white; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                  <i class="fa <?php echo $icon; ?>"></i>
                </div>
                <div>
                  <h4 style="margin: 0; font-size: 15px; font-weight: 800; color: #1e293b;"><?php echo htmlspecialchars($agent->AgentTitle); ?></h4>
                  <code style="font-size: 10px;"><?php echo htmlspecialchars($agent->AgentName); ?></code>
                </div>
              </div>
              <span class="label <?php echo $agent->Status === 'Active' ? 'label-success' : 'label-default'; ?>" style="font-size: 10px; padding: 3px 8px; border-radius: 4px;">
                <?php echo htmlspecialchars($agent->Status); ?>
              </span>
            </div>

            <div style="background: #f8fafc; border-radius: 8px; padding: 10px; margin-bottom: 12px; font-size: 11px; color: #64748b; display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
              <div><strong>Model:</strong> <code><?php echo htmlspecialchars($agent->Model); ?></code></div>
              <div><strong>Temp:</strong> <?php echo (float)$agent->Temperature; ?></div>
              <div><strong>Executions:</strong> <?php echo $st['total_runs']; ?> runs</div>
              <div><strong>Avg Latency:</strong> <?php echo $st['avg_latency']; ?>s</div>
            </div>
          </div>

          <div style="text-align: right; margin-top: auto; padding-top: 8px;">
            <a href="route.php?view=<?php echo htmlspecialchars($agent->AgentName); ?>" class="btn btn-default btn-xs" style="font-weight: 600; border-radius: 4px;">
              <i class="fa fa-wrench"></i> Configure System Prompt
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Section 2: Student Analytics & Live Inspector -->
<div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 25px;">
  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px; margin-bottom: 20px;">
    <div>
      <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-user-circle"></i> Student Analytics &amp; Live AI Output Inspector</h3>
      <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">Inspect and trigger the full 6-agent pipeline for any enrolled student.</p>
    </div>
    
    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
      <select id="staffStudentSelect" class="form-control input-sm" style="border-radius: 6px; font-weight: 600; min-width: 240px; height: 34px;">
        <?php foreach ($students as $st) : ?>
          <option value="<?php echo $st->StudentID; ?>" <?php echo $selectedStudentId === (int)$st->StudentID ? 'selected' : ''; ?>>
            🎓 <?php echo htmlspecialchars($st->Fname . ' ' . $st->Lname . ' (' . ($st->RegisterNo ?: 'ID:' . $st->StudentID) . ')'); ?>
          </option>
        <?php endforeach; ?>
      </select>
      <button type="button" id="btnAdminRunPipeline" class="btn btn-primary btn-sm" style="font-weight: 700; border-radius: 6px; background: #4f46e5; border-color: #4f46e5; height: 34px; padding: 6px 14px;">
        <i class="fa fa-bolt"></i> Run Pipeline for Student
      </button>
    </div>
  </div>

  <!-- Student Quick Metrics Bar -->
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px;">
      <span style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Inspected Student</span>
      <h4 id="metric-name" style="margin: 4px 0 0; font-weight: 800; color: #1e293b;"><?php echo htmlspecialchars($studentSummary['student']->Fname . ' ' . $studentSummary['student']->Lname); ?></h4>
    </div>
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px;">
      <span style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Attendance Rate</span>
      <h4 id="metric-att" style="margin: 4px 0 0; font-weight: 800; color: #10b981;"><?php echo $studentSummary['attendance_rate']; ?>%</h4>
    </div>
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px;">
      <span style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Average Test Score</span>
      <h4 id="metric-score" style="margin: 4px 0 0; font-weight: 800; color: #6366f1;"><?php echo $studentSummary['average_score']; ?>%</h4>
    </div>
  </div>

  <!-- 6 Agent Outputs Inspector Tabs / Grid -->
  <div class="ai-cards-row">
    <!-- 1. Profile Agent -->
    <div class="col-md-6 col-sm-12">
      <div class="inspector-card">
        <div>
          <h4 style="margin: 0 0 4px; font-weight: 800; color: #1d4ed8;"><i class="fa fa-user-circle"></i> 1. Student Profile Agent</h4>
          <small class="text-muted">Strengths, weaknesses &amp; attendance analysis</small>
        </div>
        <div class="agent-inspector-box" id="admin-out-profile"><?php echo htmlspecialchars($studentSummary['outputs']['profile']); ?></div>
      </div>
    </div>

    <!-- 2. Assessment Agent -->
    <div class="col-md-6 col-sm-12">
      <div class="inspector-card">
        <div>
          <h4 style="margin: 0 0 4px; font-weight: 800; color: #047857;"><i class="fa fa-pencil-square"></i> 2. Assessment Agent</h4>
          <small class="text-muted">Adaptive test questions calibrated for student</small>
        </div>
        <div class="agent-inspector-box" id="admin-out-assessment"><?php echo htmlspecialchars($studentSummary['outputs']['assessment']); ?></div>
      </div>
    </div>

    <!-- 3. Evaluator Agent -->
    <div class="col-md-6 col-sm-12">
      <div class="inspector-card">
        <div>
          <h4 style="margin: 0 0 4px; font-weight: 800; color: #0f766e;"><i class="fa fa-check-circle"></i> 3. Evaluator Agent</h4>
          <small class="text-muted">Test evaluation &amp; topic-wise scores</small>
        </div>
        <div class="agent-inspector-box" id="admin-out-evaluator"><?php echo htmlspecialchars($studentSummary['outputs']['evaluator']); ?></div>
      </div>
    </div>

    <!-- 4. Analyst Agent -->
    <div class="col-md-6 col-sm-12">
      <div class="inspector-card">
        <div>
          <h4 style="margin: 0 0 4px; font-weight: 800; color: #b91c1c;"><i class="fa fa-line-chart"></i> 4. Analyst Agent</h4>
          <small class="text-muted">Learning trends, grade delta &amp; strategic insights</small>
        </div>
        <div class="agent-inspector-box" id="admin-out-analyst"><?php echo htmlspecialchars($studentSummary['outputs']['analyst']); ?></div>
      </div>
    </div>

    <!-- 5. Optimizer Agent -->
    <div class="col-md-6 col-sm-12">
      <div class="inspector-card">
        <div>
          <h4 style="margin: 0 0 4px; font-weight: 800; color: #d97706;"><i class="fa fa-calendar-check-o"></i> 5. Optimizer Agent</h4>
          <small class="text-muted">Recommended study schedule &amp; future milestones</small>
        </div>
        <div class="agent-inspector-box" id="admin-out-optimizer"><?php echo htmlspecialchars($studentSummary['outputs']['optimizer']); ?></div>
      </div>
    </div>

    <!-- 6. Feedback Agent -->
    <div class="col-md-6 col-sm-12">
      <div class="inspector-card">
        <div>
          <h4 style="margin: 0 0 4px; font-weight: 800; color: #6d28d9;"><i class="fa fa-comments"></i> 6. Feedback Agent</h4>
          <small class="text-muted">Personalized critique &amp; actionable recommendations</small>
        </div>
        <div class="agent-inspector-box" id="admin-out-feedback"><?php echo htmlspecialchars($studentSummary['outputs']['feedback']); ?></div>
      </div>
    </div>
  </div>
</div>

<!-- Section 3: Agent Execution History -->
<div class="content-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
  <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px; margin-bottom: 18px;">
    <div>
      <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-history"></i> Agent Execution History &amp; Audit Logs</h3>
      <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">Complete chronological audit trail of all AI agent interactions and latency.</p>
    </div>
    <span class="badge" style="background: #1e293b; padding: 6px 12px; font-size: 12px;"><?php echo count($allLogs); ?> Logged Events</span>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-hover" style="font-size: 12px; vertical-align: middle;">
      <thead>
        <tr style="background: #f8fafc;">
          <th width="4%">#</th>
          <th>Agent Name</th>
          <th>Target Student</th>
          <th>Prompt Context</th>
          <th>Latency</th>
          <th>Generated Response Snapshot</th>
          <th>Timestamp</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($allLogs as $idx => $log) : ?>
          <tr>
            <td align="center" style="font-weight: 700; color: #94a3b8;"><?php echo $idx + 1; ?></td>
            <td>
              <span class="label label-primary" style="text-transform: capitalize; padding: 3px 8px; border-radius: 4px;">
                <?php echo htmlspecialchars($log->AgentName); ?>
              </span>
            </td>
            <td>
              <strong><?php echo htmlspecialchars(($log->Fname ? $log->Fname . ' ' . $log->Lname : 'Student #' . $log->StudentID)); ?></strong>
            </td>
            <td><code><?php echo htmlspecialchars(mb_strimwidth($log->Prompt, 0, 45, '...')); ?></code></td>
            <td><span class="label label-default"><?php echo (float)$log->ExecutionTime; ?>s</span></td>
            <td style="color: #475569;"><?php echo htmlspecialchars(mb_strimwidth($log->Response, 0, 75, '...')); ?></td>
            <td class="text-muted"><?php echo date('M d, Y h:i A', strtotime($log->CreatedAt)); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const studentSelect = document.getElementById('staffStudentSelect');
  const btnRun = document.getElementById('btnAdminRunPipeline');

  function loadStudentSummary(stId) {
    fetch('run_admin_pipeline_ajax.php?action=summary&student_id=' + stId)
    .then(res => res.json())
    .then(data => {
      if (data.status === 'success' && data.summary) {
        updateUIWithSummary(data.summary);
      }
    })
    .catch(err => console.error(err));
  }

  function updateUIWithSummary(summary) {
    if (summary.student) {
      document.getElementById('metric-name').innerText = summary.student.Fname + ' ' + summary.student.Lname;
    }
    document.getElementById('metric-att').innerText = summary.attendance_rate + '%';
    document.getElementById('metric-score').innerText = summary.average_score + '%';

    if (summary.outputs) {
      ['profile', 'assessment', 'evaluator', 'analyst', 'optimizer', 'feedback'].forEach(agent => {
        const el = document.getElementById('admin-out-' + agent);
        if (el && summary.outputs[agent]) {
          el.innerText = summary.outputs[agent];
        }
      });
    }
  }

  studentSelect.addEventListener('change', function() {
    loadStudentSummary(this.value);
  });

  btnRun.addEventListener('click', function() {
    const stId = studentSelect.value;
    btnRun.disabled = true;
    btnRun.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Running 6-Agent Pipeline...';

    const formData = new FormData();
    formData.append('student_id', stId);

    fetch('run_admin_pipeline_ajax.php?action=run', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.status === 'success' && data.summary) {
        updateUIWithSummary(data.summary);
        alert('✓ 6-Agent Pipeline completed successfully for selected student!');
      }
    })
    .catch(err => {
      console.error(err);
      alert('Error running pipeline.');
    })
    .finally(() => {
      btnRun.disabled = false;
      btnRun.innerHTML = '<i class="fa fa-bolt"></i> Run Pipeline for Student';
    });
  });
});
</script>
