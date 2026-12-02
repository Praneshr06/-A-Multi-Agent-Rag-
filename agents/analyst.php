<?php
if (!isset($_SESSION['StudentID'])) {
    redirect("index.php");
}
$studentId = (int)$_SESSION['StudentID'];

// Check Status of Agent
$agentConfig = Agent::get_by_name('analyst');
if (!$agentConfig || $agentConfig->Status !== 'Active') {
    message("The Analyst Agent is currently disabled.", "error");
    redirect("index.php?q=ai-hub");
}

$prompt = "Generate student metrics trend reports.";
$analysis = Agent::generate_response('analyst', $prompt, $studentId);

$formatted = nl2br(htmlspecialchars(Agent::sanitize_plain_summary($analysis)));
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
  <div>
    <h1><i class="fa fa-line-chart" style="color: #ef4444;"></i> Analyst Agent</h1>
    <ol class="breadcrumb" style="margin-bottom: 0;">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php?q=ai-hub">AI Hub</a></li>
      <li class="active">Performance Analytics</li>
    </ol>
  </div>
  <a href="index.php?q=ai-hub" class="btn btn-default btn-md" style="font-weight: 600; border-radius: 8px;">
    <i class="fa fa-arrow-left"></i> Back to AI Hub
  </a>
</div>

<div class="row">
  <div class="col-md-12" style="margin-bottom: 25px;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">
      <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); text-align: center;">
        <span style="font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase;">Average Grade</span>
        <h2 style="color: #10b981; font-weight: 800; margin: 10px 0 0 0;">85%</h2>
        <span style="font-size: 11px; color: #10b981; font-weight: 600;"><i class="fa fa-arrow-up"></i> +5.0% from last term</span>
      </div>
      
      <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); text-align: center;">
        <span style="font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase;">Attendance Rate</span>
        <h2 style="color: #3b82f6; font-weight: 800; margin: 10px 0 0 0;">92.5%</h2>
        <span style="font-size: 11px; color: #3b82f6; font-weight: 600;"><i class="fa fa-check"></i> Consistent attendance</span>
      </div>

      <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); text-align: center;">
        <span style="font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase;">Completed Tasks</span>
        <h2 style="color: #8b5cf6; font-weight: 800; margin: 10px 0 0 0;">12 Modules</h2>
        <span style="font-size: 11px; color: #8b5cf6; font-weight: 600;"><i class="fa fa-bolt"></i> Speed rate is Normal</span>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="content-card" style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 20px;">
      <h3 style="margin-top: 0; font-weight: 700; color: #1e293b; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px;"><i class="fa fa-info-circle"></i> Analyst Info</h3>
      
      <p style="margin-top: 15px;"><strong>Description:</strong> Aggregates grades, test metrics, and attendance data to isolate high-level academic performance trends.</p>
      
      <div style="border-top: 1px solid #f1f5f9; padding-top: 15px; margin-top: 15px;">
        <p style="margin-bottom: 8px;"><strong class="text-muted">Status:</strong> <span class="label label-success" style="padding: 3px 8px; border-radius: 20px;">Active</span></p>
        <p style="margin-bottom: 8px;"><strong class="text-muted">Model:</strong> <?php echo htmlspecialchars($agentConfig->Model); ?></p>
        <p style="margin-bottom: 0;"><strong class="text-muted">Temperature:</strong> <?php echo (float)$agentConfig->Temperature; ?></p>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="content-card" style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); min-height: 250px;">
      <h3 style="margin-top: 0; font-weight: 700; color: #1e293b; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px;"><i class="fa fa-bar-chart"></i> Trends &amp; Reports</h3>
      
      <div class="ai-response-container" style="color: #334155; line-height: 1.6; font-size: 14px;">
        <?php echo $formatted; ?>
      </div>
    </div>
  </div>
</div>
