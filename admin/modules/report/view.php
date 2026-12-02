<?php
ensure_student_profile_columns();
global $mydb;

$studentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($studentId <= 0) {
    message("No student specified.", "error");
    redirect("index.php");
}

// 1. Fetch Student Profile
$mydb->setQuery("SELECT * FROM tblstudent WHERE StudentID = '{$studentId}' LIMIT 1");
$student = $mydb->loadSingleResult();
if (!$student) {
    message("Student not found.", "error");
    redirect("index.php");
}

$fullName = trim($student->Fname . ' ' . $student->Lname);
$regNo = !empty($student->RegisterNo) ? $student->RegisterNo : ('ID: ' . $student->StudentID);
$dept = !empty($student->Department) ? $student->Department : 'Information Technology';
$year = !empty($student->YearLevel) ? $student->YearLevel : 'IV Year';

// 2. Fetch Aggregated AI Summary & Metric Percentage Arrays
$summary = Agent::get_student_agent_summary($studentId);

// 3. Fetch All Quiz Scores
$mydb->setQuery("SELECT s.*, l.LessonTitle, l.LessonChapter, l.Category 
                 FROM tblscore s 
                 LEFT JOIN tbllesson l ON s.LessonID = l.LessonID 
                 WHERE s.StudentID = '{$studentId}' 
                 ORDER BY s.ScoreID DESC");
$quizScores = $mydb->loadResultList();

// 4. Fetch All Subject Examination Marks
$mydb->setQuery("SELECT * FROM tblstudentmarks WHERE StudentID = '{$studentId}' ORDER BY MarkID DESC");
$examMarks = $mydb->loadResultList();

// 5. Fetch Attendance History
$mydb->setQuery("SELECT * FROM tblattendance WHERE StudentID = '{$studentId}' ORDER BY AttendanceID DESC LIMIT 20");
$attendanceLogs = $mydb->loadResultList();

$mydb->setQuery("SELECT COUNT(*) as total, SUM(CASE WHEN Status='Present' THEN 1 ELSE 0 END) as present FROM tblattendance WHERE StudentID = '{$studentId}'");
$attStats = $mydb->loadSingleResult();
$attTotalSessions = (int)($attStats->total ?? 0);
$attPresentSessions = (int)($attStats->present ?? 0);
$attAbsentSessions = max(0, $attTotalSessions - $attPresentSessions);

// 6. Fetch Form Submissions
$mydb->setQuery("SELECT fs.*, f.FormTitle FROM tblformsubmission fs LEFT JOIN tblform f ON fs.FormID = f.FormID WHERE fs.StudentID = '{$studentId}' ORDER BY fs.SubmissionID DESC");
$formSubs = $mydb->loadResultList();
?>

<!-- Load Chart.js for Interactive Student Report Graphs -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* 360 Student Report Styles */
.report-profile-banner {
  background: white;
  border: 1px solid #e2e8f0;
  border-radius: 18px;
  padding: 24px 28px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.04);
  margin-bottom: 24px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 18px;
}

.profile-main-info {
  display: flex;
  align-items: center;
  gap: 18px;
}

.profile-large-avatar {
  width: 68px;
  height: 68px;
  border-radius: 18px;
  background: linear-gradient(135deg, #4f46e5, #06b6d4);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28px;
  font-weight: 800;
  box-shadow: 0 6px 16px rgba(79, 70, 229, 0.3);
  flex-shrink: 0;
}

.profile-details h2 {
  margin: 0 0 4px;
  font-size: 22px;
  font-weight: 800;
  color: #1e293b;
}

.profile-badges-row {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
  margin-top: 6px;
}

.profile-badge {
  background: #f1f5f9;
  border: 1px solid #e2e8f0;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 11.5px;
  font-weight: 700;
  color: #475569;
}

.profile-actions {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

/* 4 KPI Progress Cards */
.report-kpi-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}

.kpi-report-card {
  background: white;
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  padding: 18px 20px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: relative;
  overflow: hidden;
}

.kpi-report-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  bottom: 0;
  width: 4px;
}

.kpi-report-card.c-mastery::before { background: #4f46e5; }
.kpi-report-card.c-att::before { background: #10b981; }
.kpi-report-card.c-quiz::before { background: #3b82f6; }
.kpi-report-card.c-ai::before { background: #8b5cf6; }

.kpi-report-title {
  font-size: 11.5px;
  font-weight: 700;
  text-transform: uppercase;
  color: #64748b;
}

.kpi-report-val {
  font-size: 26px;
  font-weight: 800;
  color: #0f172a;
  line-height: 1.1;
  margin: 4px 0 2px;
}

.kpi-report-sub {
  font-size: 11.5px;
  color: #94a3b8;
}

/* Graph Section */
.report-graphs-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
  gap: 20px;
  margin-bottom: 26px;
}

.graph-report-box {
  background: white;
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  padding: 20px;
  box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03);
}

.graph-report-title {
  font-size: 14.5px;
  font-weight: 800;
  color: #1e293b;
  margin-bottom: 14px;
  border-bottom: 1px solid #f1f5f9;
  padding-bottom: 10px;
  display: flex;
  align-items: center;
  gap: 8px;
}

/* Navigation Tabs for Detailed Logs */
.report-tabs {
  margin-bottom: 20px;
}

.report-tabs .nav-tabs > li > a {
  font-weight: 700;
  border-radius: 8px 8px 0 0;
  color: #64748b;
  font-size: 13px;
}

.report-tabs .nav-tabs > li.active > a {
  color: #4f46e5 !important;
  border-top: 2px solid #4f46e5;
  font-weight: 800;
}

.tab-content {
  background: white;
  border: 1px solid #ddd;
  border-top: none;
  border-radius: 0 0 16px 16px;
  padding: 24px;
  box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03);
}

/* Agent Output Cards */
.agent-dossier-card {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 16px;
  margin-bottom: 16px;
}

.agent-dossier-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 10px;
  border-bottom: 1px solid #edf2f7;
  padding-bottom: 8px;
}

.agent-dossier-title {
  font-size: 13.5px;
  font-weight: 800;
  color: #1e293b;
  display: flex;
  align-items: center;
  gap: 8px;
}

.agent-dossier-body {
  font-size: 12.5px;
  color: #334155;
  line-height: 1.6;
  white-space: pre-wrap;
  max-height: 160px;
  overflow-y: auto;
  background: white;
  padding: 12px;
  border-radius: 8px;
  border: 1px solid #edf2f7;
}

/* Print Stylesheet */
@media print {
  body { background: white !important; color: black !important; }
  .app-header, .app-sidebar, .tf-back-bar, .profile-actions, .app-footer, .nav-tabs { display: none !important; }
  .tab-content { border: none !important; box-shadow: none !important; padding: 0 !important; }
  .tab-pane { display: block !important; opacity: 1 !important; visibility: visible !important; margin-bottom: 30px; }
  .report-profile-banner { border: 1px solid #ccc !important; box-shadow: none !important; }
  .kpi-report-card, .graph-report-box { border: 1px solid #ccc !important; box-shadow: none !important; break-inside: avoid; }
}
</style>

<!-- Profile Banner -->
<div class="report-profile-banner">
  <div class="profile-main-info">
    <div class="profile-large-avatar">
      <?php echo strtoupper(substr($student->Fname, 0, 1)); ?>
    </div>
    <div class="profile-details">
      <h2><?php echo htmlspecialchars($fullName); ?></h2>
      <div class="profile-badges-row">
        <span class="profile-badge"><i class="fa fa-id-card"></i> Reg No: <strong><?php echo htmlspecialchars($regNo); ?></strong></span>
        <span class="profile-badge"><i class="fa fa-building"></i> <?php echo htmlspecialchars($dept); ?></span>
        <span class="profile-badge"><i class="fa fa-graduation-cap"></i> <?php echo htmlspecialchars($year); ?></span>
        <span class="profile-badge"><i class="fa fa-user"></i> User: <?php echo htmlspecialchars($student->STUDUSERNAME); ?></span>
      </div>
    </div>
  </div>

  <div class="profile-actions">
    <button type="button" class="btn btn-default" onclick="window.print()" style="font-weight: 700; border-radius: 8px;">
      <i class="fa fa-print"></i> Print Transcript / Card
    </button>
    <a href="../modstudent/index.php?view=edit&id=<?php echo (int)$student->StudentID; ?>" class="btn btn-primary" style="font-weight: 700; border-radius: 8px; background: #4f46e5; border-color: #4f46e5;">
      <i class="fa fa-pencil"></i> Edit Student
    </a>
    <a href="index.php" class="btn btn-default" style="font-weight: 700; border-radius: 8px;">
      <i class="fa fa-arrow-left"></i> All Reports
    </a>
  </div>
</div>

<!-- 4 Top KPI Percentage Cards -->
<div class="report-kpi-grid">
  <div class="kpi-report-card c-mastery">
    <div>
      <span class="kpi-report-title">Academic Mastery</span>
      <div class="kpi-report-val" style="color: #4f46e5;"><?php echo (float)$summary['academic_mastery']; ?>%</div>
      <div class="kpi-report-sub"><i class="fa fa-trophy"></i> Overall Subject Index</div>
    </div>
    <div style="font-size: 32px; color: #4f46e5; opacity: 0.85;">🎯</div>
  </div>

  <div class="kpi-report-card c-att">
    <div>
      <span class="kpi-report-title">Attendance Rate</span>
      <div class="kpi-report-val" style="color: #10b981;"><?php echo (float)$summary['attendance_rate']; ?>%</div>
      <div class="kpi-report-sub">
        <?php echo $attPresentSessions; ?> Present / <?php echo $attTotalSessions; ?> Sessions
      </div>
    </div>
    <div style="font-size: 32px; color: #10b981; opacity: 0.85;">📅</div>
  </div>

  <div class="kpi-report-card c-quiz">
    <div>
      <span class="kpi-report-title">Quiz Accuracy</span>
      <div class="kpi-report-val" style="color: #3b82f6;"><?php echo (float)$summary['quiz_accuracy']; ?>%</div>
      <div class="kpi-report-sub"><?php echo count($quizScores); ?> Completed Quizzes</div>
    </div>
    <div style="font-size: 32px; color: #3b82f6; opacity: 0.85;">📝</div>
  </div>

  <div class="kpi-report-card c-ai">
    <div>
      <span class="kpi-report-title">AI Multi-Agent Score</span>
      <div class="kpi-report-val" style="color: #8b5cf6;"><?php echo (float)$summary['ai_accuracy']; ?>%</div>
      <div class="kpi-report-sub"><i class="fa fa-robot"></i> 6-Agent Competency</div>
    </div>
    <div style="font-size: 32px; color: #8b5cf6; opacity: 0.85;">🤖</div>
  </div>
</div>

<!-- Interactive Charts Row -->
<div class="report-graphs-grid">
  <!-- Chart 1: Learning Progression Line Chart -->
  <div class="graph-report-box">
    <div class="graph-report-title">
      <i class="fa fa-line-chart" style="color: #4f46e5;"></i> Learning Trajectory &amp; Score Progression (%)
    </div>
    <div style="height: 240px; position: relative;">
      <canvas id="studentTrendChart"></canvas>
    </div>
  </div>

  <!-- Chart 2: Subject Topic Mastery Bar Chart -->
  <div class="graph-report-box">
    <div class="graph-report-title">
      <i class="fa fa-bar-chart" style="color: #10b981;"></i> Subject Mastery Breakdown (%)
    </div>
    <div style="height: 240px; position: relative;">
      <canvas id="studentTopicChart"></canvas>
    </div>
  </div>

  <!-- Chart 3: 6-Agent Competency Radar -->
  <div class="graph-report-box">
    <div class="graph-report-title">
      <i class="fa fa-crosshairs" style="color: #8b5cf6;"></i> 6-Agent Skill Competency (%)
    </div>
    <div style="height: 240px; position: relative;">
      <canvas id="studentRadarChart"></canvas>
    </div>
  </div>
</div>

<!-- Tabbed In-Depth Academic Sections -->
<div class="report-tabs">
  <ul class="nav nav-tabs">
    <li class="active"><a href="#tabQuizzes" data-toggle="tab"><i class="fa fa-pencil-square-o"></i> Quizzes &amp; Exercises (<?php echo count($quizScores); ?>)</a></li>
    <li><a href="#tabMarks" data-toggle="tab"><i class="fa fa-graduation-cap"></i> Semester Exam Marks (<?php echo count($examMarks); ?>)</a></li>
    <li><a href="#tabAttendance" data-toggle="tab"><i class="fa fa-calendar-check-o"></i> Attendance History</a></li>
    <li><a href="#tabForms" data-toggle="tab"><i class="fa fa-wpforms"></i> Forms &amp; Submissions (<?php echo count($formSubs); ?>)</a></li>
    <li><a href="#tabAiAgents" data-toggle="tab"><i class="fa fa-robot"></i> AI Multi-Agent Dossier</a></li>
  </ul>

  <div class="tab-content">
    <!-- Tab 1: Quizzes & Exercises -->
    <div class="tab-pane active" id="tabQuizzes">
      <h4 style="margin-top: 0; font-weight: 700; color: #1e293b;">Lesson Quiz Submissions</h4>
      <?php if (count($quizScores) > 0) : ?>
        <div class="table-responsive">
          <table class="table table-bordered table-hover" style="font-size: 12.5px;">
            <thead>
              <tr style="background: #f8fafc;">
                <th>#</th>
                <th>Lesson / Topic Title</th>
                <th>Chapter / Category</th>
                <th style="text-align: center;">Score</th>
                <th style="text-align: center;">Percentage</th>
                <th style="text-align: center;">Performance Status</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $qIdx = 1;
              foreach ($quizScores as $sc) : 
                $pct = $sc->NoItems > 0 ? round(($sc->Score / $sc->NoItems) * 100, 1) : 0;
                $statusBadge = $pct >= 80 ? '<span class="label label-success">Mastered</span>' : ($pct >= 50 ? '<span class="label label-warning">Satisfactory</span>' : '<span class="label label-danger">Needs Review</span>');
              ?>
                <tr>
                  <td><?php echo $qIdx++; ?></td>
                  <td><strong><?php echo htmlspecialchars($sc->LessonTitle ?: 'Lesson #' . $sc->LessonID); ?></strong></td>
                  <td><?php echo htmlspecialchars($sc->LessonChapter ?: ($sc->Category ?: 'General')); ?></td>
                  <td align="center"><strong><?php echo $sc->Score; ?></strong> / <?php echo $sc->NoItems; ?></td>
                  <td align="center"><strong style="color: #4f46e5;"><?php echo $pct; ?>%</strong></td>
                  <td align="center"><?php echo $statusBadge; ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else : ?>
        <p class="text-muted">No quiz submissions recorded yet for this student.</p>
      <?php endif; ?>
    </div>

    <!-- Tab 2: Semester Exam Marks -->
    <div class="tab-pane" id="tabMarks">
      <h4 style="margin-top: 0; font-weight: 700; color: #1e293b;">Official Subject Marks</h4>
      <?php if (count($examMarks) > 0) : ?>
        <div class="table-responsive">
          <table class="table table-bordered table-hover" style="font-size: 12.5px;">
            <thead>
              <tr style="background: #f8fafc;">
                <th>Subject</th>
                <th>Exam Type</th>
                <th style="text-align: center;">Marks Obtained</th>
                <th style="text-align: center;">Total Marks</th>
                <th style="text-align: center;">Percentage</th>
                <th style="text-align: center;">Grade</th>
                <th>Faculty Remarks</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($examMarks as $m) : ?>
                <tr>
                  <td><strong><?php echo htmlspecialchars($m->Subject); ?></strong></td>
                  <td><span class="label label-default"><?php echo htmlspecialchars($m->ExamType ?: 'Semester'); ?></span></td>
                  <td align="center"><?php echo htmlspecialchars($m->MarksObtained ?: '—'); ?></td>
                  <td align="center"><?php echo htmlspecialchars($m->TotalMarks ?: '100'); ?></td>
                  <td align="center"><strong><?php echo (float)$m->Percentage; ?>%</strong></td>
                  <td align="center"><span class="badge" style="background: #4f46e5;"><?php echo htmlspecialchars($m->Grade ?: 'A'); ?></span></td>
                  <td style="color: #475569;"><?php echo htmlspecialchars($m->Remarks ?: 'Good performance'); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else : ?>
        <p class="text-muted">No subject marks recorded yet.</p>
      <?php endif; ?>
    </div>

    <!-- Tab 3: Attendance History -->
    <div class="tab-pane" id="tabAttendance">
      <h4 style="margin-top: 0; font-weight: 700; color: #1e293b;">Attendance Breakdown</h4>
      <div class="row" style="margin-bottom: 16px;">
        <div class="col-sm-4">
          <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 12px; text-align: center;">
            <span style="font-size: 11px; font-weight: 700; color: #166534; text-transform: uppercase;">Present Sessions</span>
            <h3 style="margin: 4px 0 0; color: #15803d; font-weight: 800;"><?php echo $attPresentSessions; ?></h3>
          </div>
        </div>
        <div class="col-sm-4">
          <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 12px; text-align: center;">
            <span style="font-size: 11px; font-weight: 700; color: #991b1b; text-transform: uppercase;">Absent Sessions</span>
            <h3 style="margin: 4px 0 0; color: #b91c1c; font-weight: 800;"><?php echo $attAbsentSessions; ?></h3>
          </div>
        </div>
        <div class="col-sm-4">
          <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 12px; text-align: center;">
            <span style="font-size: 11px; font-weight: 700; color: #1e40af; text-transform: uppercase;">Overall Attendance</span>
            <h3 style="margin: 4px 0 0; color: #2563eb; font-weight: 800;"><?php echo (float)$summary['attendance_rate']; ?>%</h3>
          </div>
        </div>
      </div>

      <?php if (count($attendanceLogs) > 0) : ?>
        <div class="table-responsive">
          <table class="table table-bordered table-hover" style="font-size: 12px;">
            <thead>
              <tr style="background: #f8fafc;">
                <th>Date</th>
                <th>Status</th>
                <th>Remarks / Class Record</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($attendanceLogs as $att) : 
                $attBadge = ($att->Status === 'Present') ? '<span class="label label-success">Present</span>' : '<span class="label label-danger">Absent</span>';
              ?>
                <tr>
                  <td><strong><?php echo date('M d, Y', strtotime($att->AttendanceDate ?? $att->CreatedAt ?? 'now')); ?></strong></td>
                  <td><?php echo $attBadge; ?></td>
                  <td class="text-muted"><?php echo htmlspecialchars($att->Notes ?: 'Recorded in attendance log'); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else : ?>
        <p class="text-muted">No individual attendance logs found.</p>
      <?php endif; ?>
    </div>

    <!-- Tab 4: Forms & Submissions -->
    <div class="tab-pane" id="tabForms">
      <h4 style="margin-top: 0; font-weight: 700; color: #1e293b;">Form Submissions &amp; Survey Activity</h4>
      <?php if (count($formSubs) > 0) : ?>
        <div class="table-responsive">
          <table class="table table-bordered table-hover" style="font-size: 12.5px;">
            <thead>
              <tr style="background: #f8fafc;">
                <th>Submission ID</th>
                <th>Form Title</th>
                <th>Submitted On</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($formSubs as $f) : ?>
                <tr>
                  <td><code>#<?php echo $f->SubmissionID; ?></code></td>
                  <td><strong><?php echo htmlspecialchars($f->FormTitle ?: 'Form Submission'); ?></strong></td>
                  <td><?php echo date('M d, Y h:i A', strtotime($f->SubmittedAt ?? $f->CreatedAt ?? 'now')); ?></td>
                  <td><span class="label label-success">Completed</span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else : ?>
        <p class="text-muted">No form submissions recorded yet.</p>
      <?php endif; ?>
    </div>

    <!-- Tab 5: AI Multi-Agent Dossier -->
    <div class="tab-pane" id="tabAiAgents">
      <h4 style="margin-top: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-robot"></i> AI Multi-Agent Evaluation &amp; Pedagogical Dossier</h4>
      <p class="text-muted" style="font-size: 13px; margin-bottom: 18px;">
        Synthesized reports from the 6 AI agents analyzing student strengths, weaknesses, trends, revision roadmaps, and personalized feedback.
      </p>

      <div class="row">
        <!-- 1. Profile Agent -->
        <div class="col-md-6">
          <div class="agent-dossier-card">
            <div class="agent-dossier-header">
              <span class="agent-dossier-title"><i class="fa fa-user-circle" style="color: #3b82f6;"></i> Profile Agent (Strengths &amp; Weaknesses)</span>
            </div>
            <div class="agent-dossier-body"><?php echo htmlspecialchars($summary['outputs']['profile']); ?></div>
          </div>
        </div>

        <!-- 2. Evaluator Agent -->
        <div class="col-md-6">
          <div class="agent-dossier-card">
            <div class="agent-dossier-header">
              <span class="agent-dossier-title"><i class="fa fa-check-circle" style="color: #0d9488;"></i> Evaluator Agent (Topic Mastery)</span>
            </div>
            <div class="agent-dossier-body"><?php echo htmlspecialchars($summary['outputs']['evaluator']); ?></div>
          </div>
        </div>

        <!-- 3. Analyst Agent -->
        <div class="col-md-6">
          <div class="agent-dossier-card">
            <div class="agent-dossier-header">
              <span class="agent-dossier-title"><i class="fa fa-line-chart" style="color: #ef4444;"></i> Analyst Agent (Performance Trends)</span>
            </div>
            <div class="agent-dossier-body"><?php echo htmlspecialchars($summary['outputs']['analyst']); ?></div>
          </div>
        </div>

        <!-- 4. Optimizer Agent -->
        <div class="col-md-6">
          <div class="agent-dossier-card">
            <div class="agent-dossier-header">
              <span class="agent-dossier-title"><i class="fa fa-calendar-check-o" style="color: #f59e0b;"></i> Optimizer Agent (Study Schedule &amp; Roadmap)</span>
            </div>
            <div class="agent-dossier-body"><?php echo htmlspecialchars($summary['outputs']['optimizer']); ?></div>
          </div>
        </div>

        <!-- 5. Feedback Agent -->
        <div class="col-md-6">
          <div class="agent-dossier-card">
            <div class="agent-dossier-header">
              <span class="agent-dossier-title"><i class="fa fa-comments" style="color: #8b5cf6;"></i> Feedback Agent (Personalized Notes)</span>
            </div>
            <div class="agent-dossier-body"><?php echo htmlspecialchars($summary['outputs']['feedback']); ?></div>
          </div>
        </div>

        <!-- 6. Assessment Agent -->
        <div class="col-md-6">
          <div class="agent-dossier-card">
            <div class="agent-dossier-header">
              <span class="agent-dossier-title"><i class="fa fa-pencil-square" style="color: #10b981;"></i> Assessment Agent (Adaptive Strategy)</span>
            </div>
            <div class="agent-dossier-body"><?php echo htmlspecialchars($summary['outputs']['assessment']); ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const trendWeeks = <?php echo json_encode($summary['trend_weeks']); ?>;
  const studentScores = <?php echo json_encode($summary['trend_student_scores']); ?>;
  const benchmarkScores = <?php echo json_encode($summary['trend_class_benchmark']); ?>;

  const topicLabels = <?php echo json_encode($summary['topic_labels']); ?>;
  const topicPcts = <?php echo json_encode($summary['topic_percentages']); ?>;

  const radarLabels = <?php echo json_encode($summary['radar_labels']); ?>;
  const radarPcts = <?php echo json_encode($summary['radar_percentages']); ?>;

  // 1. Trend Line Chart
  const ctxTrend = document.getElementById('studentTrendChart').getContext('2d');
  new Chart(ctxTrend, {
    type: 'line',
    data: {
      labels: trendWeeks,
      datasets: [
        {
          label: 'Score Trajectory (%)',
          data: studentScores,
          borderColor: '#4f46e5',
          backgroundColor: 'rgba(79, 70, 229, 0.15)',
          borderWidth: 2.5,
          fill: true,
          tension: 0.35,
          pointBackgroundColor: '#06b6d4',
          pointRadius: 3
        },
        {
          label: 'Class Avg (%)',
          data: benchmarkScores,
          borderColor: '#94a3b8',
          borderWidth: 1.5,
          borderDash: [4, 4],
          fill: false,
          pointRadius: 0
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: {
          min: 40,
          max: 100,
          ticks: { callback: v => v + '%' }
        },
        x: { grid: { display: false } }
      }
    }
  });

  // 2. Topic Bar Chart
  const ctxTopic = document.getElementById('studentTopicChart').getContext('2d');
  new Chart(ctxTopic, {
    type: 'bar',
    data: {
      labels: topicLabels,
      datasets: [{
        label: 'Mastery (%)',
        data: topicPcts,
        backgroundColor: [
          'rgba(79, 70, 229, 0.85)',
          'rgba(16, 185, 129, 0.85)',
          'rgba(6, 182, 212, 0.85)',
          'rgba(245, 158, 11, 0.85)',
          'rgba(139, 92, 246, 0.85)',
          'rgba(239, 68, 68, 0.85)'
        ],
        borderRadius: 6
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        x: {
          min: 0,
          max: 100,
          ticks: { callback: v => v + '%' }
        },
        y: { grid: { display: false } }
      }
    }
  });

  // 3. Radar Chart
  const ctxRadar = document.getElementById('studentRadarChart').getContext('2d');
  new Chart(ctxRadar, {
    type: 'radar',
    data: {
      labels: radarLabels,
      datasets: [{
        label: 'Competency (%)',
        data: radarPcts,
        backgroundColor: 'rgba(139, 92, 246, 0.25)',
        borderColor: '#8b5cf6',
        pointBackgroundColor: '#ec4899',
        borderWidth: 2,
        pointRadius: 3
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        r: {
          min: 40,
          max: 100,
          ticks: { display: false },
          pointLabels: { font: { size: 9, weight: '700' } }
        }
      }
    }
  });
});
</script>
