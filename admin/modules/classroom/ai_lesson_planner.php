<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

ensure_platform_tables();

$classId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!isset($content)) {
	redirect("route.php?view=ai_planner&id=" . $classId);
}

if ($classId <= 0) {
	redirect(web_root . "admin/modules/classroom/route.php");
}

$class = Classroom::single($classId);
if (!$class) {
	message("Classroom not found.", "error");
	redirect(web_root . "admin/modules/classroom/route.php");
}

// Handle AI lesson plan generation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_plan'])) {
	global $mydb;
	
	$topic = $mydb->escape_value(trim($_POST['topic']));
	$duration = (int) $_POST['duration'];
	$subject = $mydb->escape_value(trim($_POST['subject']));
	
	// Simulated AI-generated lesson plan (in production, integrate with actual AI API)
	$title = "Lesson: " . $topic;
	$objectives = "By the end of this lesson, students will be able to:\n- Understand the core concepts of " . $topic . "\n- Apply knowledge through practical exercises\n- Analyze and evaluate related problems\n- Create solutions using learned principles";
	
	$materials = "Whiteboard and markers\nProjector for presentations\nHandouts with key concepts\nOnline resources and references\nPractice worksheets\nAssessment tools";
	
	$activities = "1. Introduction (10 min): Engage students with a real-world scenario\n2. Direct Instruction (20 min): Present core concepts with examples\n3. Guided Practice (15 min): Work through problems together\n4. Independent Practice (10 min): Students work individually\n5. Assessment (5 min): Quick quiz or exit ticket";
	
	$assessment = "Formative assessment during activities\nExit ticket questions\nHomework assignment\nNext class review";
	
	$mydb->setQuery("INSERT INTO tblailessonplan (ClassID, Title, Subject, Topic, Duration, Objectives, Materials, Activities, Assessment, CreatedBy) 
		VALUES ('{$classId}', '{$title}', '{$subject}', '{$topic}', '{$duration}', '{$objectives}', '{$materials}', '{$activities}', '{$assessment}', '{$_SESSION['USERID']}')");
	
	if ($mydb->executeQuery()) {
		message("AI Lesson Plan generated successfully!", "success");
	} else {
		message("Error generating lesson plan.", "error");
	}
}

// Get existing lesson plans
global $mydb;
$mydb->setQuery("SELECT * FROM tblailessonplan WHERE ClassID = '{$classId}' ORDER BY CreatedAt DESC");
$lessonPlans = $mydb->loadResultList();
?>

<style>
  .ai-planner-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 25px 30px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
  }
  
  .ai-planner-header h1 {
    margin: 0 0 10px 0;
    font-size: 28px;
    font-weight: 700;
  }
  
  .ai-planner-header .breadcrumb {
    background: rgba(255, 255, 255, 0.1);
    margin: 0;
    padding: 8px 15px;
    border-radius: 6px;
  }
  
  .ai-planner-header .breadcrumb li a {
    color: rgba(255, 255, 255, 0.9);
  }
  
  .ai-planner-header .breadcrumb li.active {
    color: white;
  }
  
  .classroom-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
  }
  
  .classroom-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 25px;
  }
  
  .classroom-details h3 {
    margin: 0 0 8px 0;
    font-size: 22px;
    color: #2c3e50;
    font-weight: 700;
  }
  
  .classroom-details p {
    margin: 0;
    color: #6c757d;
    font-size: 14px;
  }
  
  .classroom-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: white;
  }
  
  .generate-card {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 1px solid #e9ecef;
    border-radius: 12px;
    padding: 25px;
  }
  
  .generate-card h4 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 20px;
  }
  
  .generate-card .form-group label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
  }
  
  .generate-card .form-control {
    border: 2px solid #dee2e6;
    border-radius: 8px;
    padding: 10px 15px;
    transition: all 0.3s;
  }
  
  .generate-card .form-control:focus {
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  }
  
  .btn-generate {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 12px 25px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s;
    width: 100%;
  }
  
  .btn-generate:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
  }
  
  .plan-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 15px;
    border-left: 4px solid #667eea;
    transition: all 0.3s;
  }
  
  .plan-card:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
  }
  
  .plan-card h5 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 10px;
  }
  
  .plan-card p {
    color: #6c757d;
    margin-bottom: 5px;
  }
  
  .plan-details {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    margin-top: 15px;
  }
  
  .plan-details pre {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 6px;
    padding: 12px;
    margin: 8px 0 0 0;
    white-space: pre-wrap;
    font-size: 13px;
  }
  
  .plan-actions {
    display: flex;
    gap: 8px;
    margin-top: 15px;
  }
  
  .plan-actions .btn {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
  }
  
  .empty-state {
    text-align: center;
    padding: 60px 20px;
  }
  
  .empty-state i {
    font-size: 48px;
    color: #6c757d;
    margin-bottom: 20px;
  }
  
  .empty-state h4 {
    color: #2c3e50;
    margin-bottom: 10px;
  }
  
  .empty-state p {
    color: #6c757d;
    margin: 0;
  }
</style>

<div class="ai-planner-header">
  <h1><i class="fa fa-magic" style="margin-right: 15px;"></i> AI Lesson Planner</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="route.php">Classrooms</a></li>
    <li><a href="route.php"><?php echo htmlspecialchars($class->ClassName); ?></a></li>
    <li class="active">AI Lesson Planner</li>
  </ol>
</div>

<div class="classroom-card">
  <div class="classroom-info">
    <div class="classroom-details">
      <h3><?php echo htmlspecialchars($class->ClassName); ?></h3>
      <p><strong>Class Code:</strong> <?php echo htmlspecialchars($class->ClassCode); ?></p>
    </div>
    <div class="classroom-icon">
      <i class="fa fa-graduation-cap"></i>
    </div>
  </div>

  <div class="row">
    <div class="col-md-4">
      <div class="generate-card">
        <h4><i class="fa fa-plus-circle" style="margin-right: 8px;"></i> Generate New Lesson Plan</h4>
        <form method="POST" action="">
          <div class="form-group">
            <label for="subject">Subject:</label>
            <input type="text" id="subject" name="subject" class="form-control" placeholder="e.g., Mathematics, Science" value="<?php echo htmlspecialchars($class->ClassName); ?>" required>
          </div>
          
          <div class="form-group">
            <label for="topic">Topic:</label>
            <input type="text" id="topic" name="topic" class="form-control" placeholder="e.g., Quadratic Equations, Photosynthesis" required>
          </div>
          
          <div class="form-group">
            <label for="duration">Duration (minutes):</label>
            <select id="duration" name="duration" class="form-control">
              <option value="30">30 minutes</option>
              <option value="45">45 minutes</option>
              <option value="60" selected>60 minutes</option>
              <option value="90">90 minutes</option>
              <option value="120">120 minutes</option>
            </select>
          </div>
          
          <button type="submit" name="generate_plan" class="btn-generate">
            <i class="fa fa-magic" style="margin-right: 8px;"></i> Generate AI Lesson Plan
          </button>
        </form>
      </div>
    </div>

    <div class="col-md-8">
      <h4 style="color: #2c3e50; font-weight: 700; margin-bottom: 20px;"><i class="fa fa-history" style="margin-right: 8px;"></i> Previous Lesson Plans</h4>
      
      <?php if (count($lessonPlans) > 0) : ?>
        <?php foreach ($lessonPlans as $plan) : ?>
          <div class="plan-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
              <div>
                <h5><i class="fa fa-book" style="margin-right: 8px;"></i> <?php echo htmlspecialchars($plan->Title); ?></h5>
                <p><strong>Topic:</strong> <?php echo htmlspecialchars($plan->Topic); ?></p>
                <p><strong>Duration:</strong> <?php echo $plan->Duration; ?> minutes</p>
                <small class="text-muted">Created: <?php echo date('M d, Y h:i A', strtotime($plan->CreatedAt)); ?></small>
              </div>
              <button class="btn btn-default" style="padding: 8px 12px; border-radius: 6px;" onclick="togglePlanDetails(<?php echo $plan->PlanID; ?>)">
                <i class="fa fa-eye"></i> View Details
              </button>
            </div>
            
            <div id="plan-details-<?php echo $plan->PlanID; ?>" style="display: none;" class="plan-details">
              <div style="margin-bottom: 15px;">
                <strong><i class="fa fa-bullseye" style="margin-right: 8px;"></i> Learning Objectives:</strong>
                <pre><?php echo htmlspecialchars($plan->Objectives); ?></pre>
              </div>
              
              <div style="margin-bottom: 15px;">
                <strong><i class="fa fa-cubes" style="margin-right: 8px;"></i> Materials Needed:</strong>
                <pre><?php echo htmlspecialchars($plan->Materials); ?></pre>
              </div>
              
              <div style="margin-bottom: 15px;">
                <strong><i class="fa fa-tasks" style="margin-right: 8px;"></i> Lesson Activities:</strong>
                <pre><?php echo htmlspecialchars($plan->Activities); ?></pre>
              </div>
              
              <div>
                <strong><i class="fa fa-check-square" style="margin-right: 8px;"></i> Assessment:</strong>
                <pre><?php echo htmlspecialchars($plan->Assessment); ?></pre>
              </div>
              
              <div class="plan-actions">
                <button class="btn btn-success" onclick="printPlan(<?php echo $plan->PlanID; ?>)">
                  <i class="fa fa-print"></i> Print Plan
                </button>
                <button class="btn btn-info" onclick="exportPlan(<?php echo $plan->PlanID; ?>)">
                  <i class="fa fa-download"></i> Export
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else : ?>
        <div class="empty-state">
          <i class="fa fa-magic"></i>
          <h4>No Lesson Plans Generated Yet</h4>
          <p>Use the form to create your first AI-powered lesson plan.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div style="margin-top: 25px;">
    <a href="route.php" class="btn btn-back" style="background: #6c757d; border: none; padding: 12px 25px; font-weight: 600; border-radius: 8px; transition: all 0.3s;"><i class="fa fa-arrow-left" style="margin-right: 8px;"></i> Back to Classrooms</a>
  </div>
</div>

<script>
function togglePlanDetails(planId) {
  var details = document.getElementById('plan-details-' + planId);
  if (details.style.display === 'none') {
    details.style.display = 'block';
  } else {
    details.style.display = 'none';
  }
}

function printPlan(planId) {
  var details = document.getElementById('plan-details-' + planId);
  var printContent = details.innerHTML;
  var printWindow = window.open('', '', 'width=800,height=600');
  printWindow.document.write('<html><head><title>Lesson Plan</title>');
  printWindow.document.write('<style>body { font-family: Arial, sans-serif; padding: 20px; } pre { background: #f9f9f9; padding: 10px; border-radius: 4px; }</style>');
  printWindow.document.write('</head><body>');
  printWindow.document.write(printContent);
  printWindow.document.write('</body></html>');
  printWindow.document.close();
  printWindow.print();
}

function exportPlan(planId) {
  alert('Export functionality - In production, this would generate a PDF or Word document of the lesson plan.');
}
</script>
