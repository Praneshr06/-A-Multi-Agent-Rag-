<?php
if (!isset($_SESSION['USERID'])) {
    redirect(web_root . "admin/index.php");
}

$agentName = 'analyst';
$agent = Agent::get_by_name($agentName);
if (!$agent) {
    message("Agent not found.", "error");
    redirect("route.php");
}

global $mydb;

// Gather Analyst Agent Metrics
$mydb->setQuery("SELECT COUNT(*) as total_logs FROM tblagent_logs");
$totalLogsRes = $mydb->loadSingleResult();
$totalLogs = $totalLogsRes ? (int)$totalLogsRes->total_logs : 0;

$mydb->setQuery("SELECT AVG(ExecutionTime) as avg_time FROM tblagent_logs");
$avgTimeRes = $mydb->loadSingleResult();
$avgTime = $avgTimeRes ? round((float)$avgTimeRes->avg_time, 3) : 0.0;

$mydb->setQuery("SELECT COUNT(*) as overrides FROM tblagent_logs WHERE OverriddenBy > 0");
$overrideRes = $mydb->loadSingleResult();
$totalOverrides = $overrideRes ? (int)$overrideRes->overrides : 0;

// Recent Analyst logs
$mydb->setQuery("SELECT l.*, s.Fname, s.Lname 
    FROM tblagent_logs l 
    LEFT JOIN tblstudent s ON l.StudentID = s.StudentID 
    WHERE l.AgentName = '{$agentName}' 
    ORDER BY l.LogID DESC LIMIT 30");
$logs = $mydb->loadResultList();
?>
<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header">
      <?php echo htmlspecialchars($agent->AgentTitle); ?>
      <small>| <a href="route.php"><i class="fa fa-arrow-left"></i> Overview</a></small>
    </h1>
  </div>
</div>

<div class="row" style="margin-bottom: 25px;">
  <div class="col-md-4">
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); text-align: center;">
      <h4 style="margin:0; font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">Total Agent Invocations</h4>
      <h2 style="margin:10px 0 0 0; font-weight:850; color:#ef4444;"><?php echo $totalLogs; ?></h2>
    </div>
  </div>
  <div class="col-md-4">
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); text-align: center;">
      <h4 style="margin:0; font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">Average Response Latency</h4>
      <h2 style="margin:10px 0 0 0; font-weight:850; color:#3b82f6;"><?php echo $avgTime; ?>s</h2>
    </div>
  </div>
  <div class="col-md-4">
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); text-align: center;">
      <h4 style="margin:0; font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">Admin Decision Overrides</h4>
      <h2 style="margin:10px 0 0 0; font-weight:850; color:#f59e0b;"><?php echo $totalOverrides; ?></h2>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-5">
    <div class="panel panel-default">
      <div class="panel-heading">
        <h3 class="panel-title"><i class="fa fa-wrench"></i> Configure Agent Settings</h3>
      </div>
      <div class="panel-body">
        <form class="form-horizontal" action="controller.php?action=edit_config" method="POST">
          <input type="hidden" name="AgentID" value="<?php echo $agent->AgentID; ?>">
          <input type="hidden" name="AgentName" value="<?php echo $agent->AgentName; ?>">
          <input type="hidden" name="AgentTitle" value="<?php echo $agent->AgentTitle; ?>">

          <div class="form-group">
            <div class="col-md-12">
              <label class="control-label" style="margin-bottom: 5px;">Model Target:</label>
              <select name="Model" class="form-control">
                <option value="gpt-4o" <?php echo $agent->Model === 'gpt-4o' ? 'selected' : ''; ?>>gpt-4o (Default)</option>
                <option value="claude-3-5-sonnet" <?php echo $agent->Model === 'claude-3-5-sonnet' ? 'selected' : ''; ?>>claude-3-5-sonnet</option>
                <option value="gemini-1.5-pro" <?php echo $agent->Model === 'gemini-1.5-pro' ? 'selected' : ''; ?>>gemini-1.5-pro</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <div class="col-md-12">
              <label class="control-label" style="margin-bottom: 5px;">Temperature (0.0 - 1.0):</label>
              <input type="number" step="0.1" min="0" max="1" name="Temperature" class="form-control" value="<?php echo (float)$agent->Temperature; ?>" required>
            </div>
          </div>

          <div class="form-group">
            <div class="col-md-12">
              <label class="control-label" style="margin-bottom: 5px;">Status:</label>
              <select name="Status" class="form-control">
                <option value="Active" <?php echo $agent->Status === 'Active' ? 'selected' : ''; ?>>Active</option>
                <option value="Inactive" <?php echo $agent->Status === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <div class="col-md-12">
              <label class="control-label" style="margin-bottom: 5px;">System AI Instructions / Prompt:</label>
              <textarea class="form-control" name="SystemPrompt" rows="8" required><?php echo htmlspecialchars($agent->SystemPrompt); ?></textarea>
            </div>
          </div>

          <button class="btn btn-primary" type="submit" name="save" style="margin-top: 15px;"><i class="fa fa-save"></i> Save Settings</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="panel panel-default">
      <div class="panel-heading">
        <h3 class="panel-title"><i class="fa fa-history"></i> Activity Logs &amp; Manual Overrides</h3>
      </div>
      <div class="panel-body">
        <?php if (count($logs)) : ?>
          <?php foreach ($logs as $log) : ?>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; margin-bottom: 15px;">
              <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px; margin-bottom: 8px;">
                <strong>Student: <?php echo htmlspecialchars($log->Fname . ' ' . $log->Lname); ?></strong>
                <small class="text-muted"><?php echo date('M d, Y h:i A', strtotime($log->CreatedAt)); ?></small>
              </div>
              <p style="font-size:12px;"><strong>Prompt Context:</strong> <code><?php echo htmlspecialchars($log->Prompt); ?></code></p>
              
              <div style="background: white; border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px; margin-top: 5px; font-size:11px; max-height:120px; overflow-y:auto;">
                <strong>AI Response:</strong><br>
                <?php echo nl2br(htmlspecialchars($log->Response)); ?>
              </div>

              <?php if (!empty($log->OverrideResponse)) : ?>
                <div style="background: #fef3c7; border: 1px solid #fde68a; border-radius: 6px; padding: 10px; margin-top: 8px; font-size:11px;">
                  <strong style="color:#d97706;"><i class="fa fa-exclamation-triangle"></i> Override Applied:</strong><br>
                  <?php echo nl2br(htmlspecialchars($log->OverrideResponse)); ?>
                </div>
              <?php endif; ?>

              <a href="#override-form-<?php echo $log->LogID; ?>" data-toggle="collapse" style="font-size:11px; display:inline-block; margin-top:10px;"><i class="fa fa-edit"></i> Edit/Apply Override Decision</a>
              
              <div id="override-form-<?php echo $log->LogID; ?>" class="collapse" style="margin-top: 10px;">
                <form action="controller.php?action=override" method="POST">
                  <input type="hidden" name="LogID" value="<?php echo $log->LogID; ?>">
                  <input type="hidden" name="AgentName" value="<?php echo $agentName; ?>">
                  <div class="form-group">
                    <textarea class="form-control input-sm" name="OverrideResponse" rows="3" placeholder="Input corrected grading or feedback response here..." required><?php echo htmlspecialchars(!empty($log->OverrideResponse) ? $log->OverrideResponse : $log->Response); ?></textarea>
                  </div>
                  <button type="submit" name="save_override" class="btn btn-warning btn-xs"><i class="fa fa-check"></i> Apply Override</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else : ?>
          <div class="alert alert-info" style="margin-bottom: 0;">
            <i class="fa fa-info-circle"></i> No activity log entries for this agent.
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
