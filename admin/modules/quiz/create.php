<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

// Get classrooms for dropdown
$classrooms = Classroom::list_all();
?>

<div class="page-header">
  <h1><i class="fa fa-plus-circle"></i> Create New Quiz</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="index.php">Quizzes</a></li>
    <li class="active">New Quiz</li>
  </ol>
</div>

<div class="content-card">
  <form class="form-horizontal" action="controller.php?action=create" method="POST">
    <div class="form-group">
      <label class="col-md-3 control-label" for="Title">Quiz Title:</label>
      <div class="col-md-9">
        <input class="form-control" id="Title" name="Title" placeholder="e.g., Mathematics Chapter 1 Quiz" type="text" required>
        <small class="text-muted">Enter a descriptive title for your quiz</small>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="Description">Description:</label>
      <div class="col-md-9">
        <textarea class="form-control" id="Description" name="Description" rows="3" placeholder="Brief description of the quiz..."></textarea>
        <small class="text-muted">Provide instructions or description for students</small>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="ClassID">Classroom (Optional):</label>
      <div class="col-md-9">
        <select class="form-control" id="ClassID" name="ClassID">
          <option value="">General Quiz (not linked to classroom)</option>
          <?php foreach ($classrooms as $class) : ?>
            <option value="<?php echo $class->ClassID; ?>"><?php echo htmlspecialchars($class->ClassName); ?></option>
          <?php endforeach; ?>
        </select>
        <small class="text-muted">Link to a specific classroom or leave blank for general quiz</small>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="Duration">Duration (minutes):</label>
      <div class="col-md-9">
        <input class="form-control" id="Duration" name="Duration" type="number" value="30" min="5" required>
        <small class="text-muted">Time limit for completing the quiz</small>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="TotalMarks">Total Marks:</label>
      <div class="col-md-9">
        <input class="form-control" id="TotalMarks" name="TotalMarks" type="number" value="100" min="1" step="0.5" required>
        <small class="text-muted">Total points for the entire quiz</small>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="PassingMarks">Passing Marks:</label>
      <div class="col-md-9">
        <input class="form-control" id="PassingMarks" name="PassingMarks" type="number" value="40" min="0" step="0.5" required>
        <small class="text-muted">Minimum marks required to pass</small>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="AttemptsAllowed">Attempts Allowed:</label>
      <div class="col-md-9">
        <input class="form-control" id="AttemptsAllowed" name="AttemptsAllowed" type="number" value="1" min="1" required>
        <small class="text-muted">Number of times students can attempt this quiz</small>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label">Quiz Settings:</label>
      <div class="col-md-9">
        <div class="checkbox">
          <label>
            <input type="checkbox" name="RandomizeQuestions" value="1">
            Randomize question order for each attempt
          </label>
        </div>
        <div class="checkbox">
          <label>
            <input type="checkbox" name="ShowResults" value="1" checked>
            Show results to students after completion
          </label>
        </div>
        <div class="checkbox">
          <label>
            <input type="checkbox" name="ShowCorrectAnswers" value="1">
            Show correct answers after completion
          </label>
        </div>
      </div>
    </div>

    <div class="form-group">
      <div class="col-md-9 col-md-offset-3">
        <button class="btn btn-primary" name="save" type="submit"><i class="fa fa-save"></i> Create Quiz</button>
        <a href="index.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>
      </div>
    </div>
  </form>
</div>
