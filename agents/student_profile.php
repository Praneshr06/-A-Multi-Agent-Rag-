<?php
if (!isset($_SESSION['StudentID'])) {
    redirect("index.php");
}
$studentId = (int)$_SESSION['StudentID'];

// Check Status of Agent
$agentConfig = Agent::get_by_name('profile');
if (!$agentConfig || $agentConfig->Status !== 'Active') {
    message("The Student Profile Agent is currently disabled.", "error");
    redirect("index.php?q=ai-hub");
}

$prompt = "Generate student profile analysis and optimized suggestions.";
$analysis = Agent::generate_response('profile', $prompt, $studentId);

$formatted = nl2br(htmlspecialchars(Agent::sanitize_plain_summary($analysis)));
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
  <div>
    <h1><i class="fa fa-user-circle" style="color: #3b82f6;"></i> Student Profile Agent</h1>
    <ol class="breadcrumb" style="margin-bottom: 0;">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php?q=ai-hub">AI Hub</a></li>
      <li class="active">Profile Analysis</li>
    </ol>
  </div>
  <a href="index.php?q=ai-hub" class="btn btn-default btn-md" style="font-weight: 600; border-radius: 8px;">
    <i class="fa fa-arrow-left"></i> Back to AI Hub
  </a>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="content-card" style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); text-align: center; margin-bottom: 20px;">
      <div style="width: 70px; height: 70px; background: #3b82f6; color: white; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; border-radius: 50%; margin: 0 auto 15px;">
        <i class="fa fa-user"></i>
      </div>
      <?php
      $profileInfo = get_student_display_profile();
      $studentUser = isset($_SESSION['USERNAME']) ? $_SESSION['USERNAME'] : '';
      ?>
      <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars($profileInfo->fullName); ?></h3>
      <p class="text-muted"><?php echo htmlspecialchars($studentUser); ?></p>
      
      <div style="border-top: 1px solid #f1f5f9; padding-top: 15px; margin-top: 15px; text-align: left;">
        <p style="margin-bottom: 8px;"><strong class="text-muted">Agent status:</strong> <span class="label label-success" style="padding: 3px 8px; border-radius: 20px;">Active</span></p>
        <p style="margin-bottom: 8px;"><strong class="text-muted">Model:</strong> <?php echo htmlspecialchars($agentConfig->Model); ?></p>
        <p style="margin-bottom: 0;"><strong class="text-muted">Temperature:</strong> <?php echo (float)$agentConfig->Temperature; ?></p>
      </div>
    </div>
  </div>
  
  <div class="col-md-8">
    <div class="content-card" style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); min-height: 250px;">
      <h3 style="margin-top: 0; font-weight: 700; color: #1e293b; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px;"><i class="fa fa-magic"></i> AI Analysis &amp; Optimization</h3>
      <div class="ai-response-container" style="color: #334155; line-height: 1.6; font-size: 14px;">
        <?php echo $formatted; ?>
      </div>
    </div>
  </div>
</div>
