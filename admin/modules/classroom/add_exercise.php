<?php 
if (!isset($_SESSION['USERID'])){
  redirect(web_root."admin/index.php");
}

$classId = isset($_GET['class_id']) ? (int) $_GET['class_id'] : 0;
if ($classId <= 0) {
  message("Invalid classroom ID.", "error");
  redirect("route.php");
}

$class = Classroom::single($classId);
if (!$class) {
  message("Classroom not found.", "error");
  redirect("route.php");
}

$sql = "SELECT * FROM `tbllesson` WHERE ClassID = '{$classId}'";
$mydb->setQuery($sql);
$lessons = $mydb->loadResultList();
?> 

<div class="page-header">
  <h1><i class="fa fa-graduation-cap"></i> <?php echo htmlspecialchars($class->ClassName); ?> <small>| Add Question</small></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="route.php">Classrooms</a></li>
    <li><a href="route.php?view=exercises&id=<?php echo $classId; ?>"><?php echo htmlspecialchars($class->ClassName); ?> Exercises</a></li>
    <li class="active">Add Question</li>
  </ol>
</div>

<?php if (count($lessons) == 0): ?>
  <div class="alert alert-warning">
    <i class="fa fa-warning"></i> <strong>Warning!</strong> There are no lessons created for this classroom yet. You must <a href="route.php?view=lessons&id=<?php echo $classId; ?>" class="alert-link">add a lesson</a> first before you can add questions.
  </div>
<?php endif; ?>

<form class="form-horizontal span6" action="../exercises/controller.php?action=add" method="POST" style="margin-top: 20px;"> 
  <input type="hidden" name="class_id" value="<?php echo $classId; ?>">
  
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Lesson">Lesson:</label>
      <div class="col-md-8"> 
        <select class="form-control" name="Lesson" <?php echo (count($lessons) == 0) ? 'disabled' : ''; ?>>
          <?php 
          foreach ($lessons as $res) {
            echo '<option value="'.$res->LessonID.'">'.htmlspecialchars($res->LessonChapter.' - '.$res->LessonTitle).'</option>';
          }
          ?>
        </select>
      </div>
    </div>
  </div> 
  
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Question">Question:</label>
      <div class="col-md-8">
        <textarea class="form-control input-sm" id="Question" name="Question" placeholder="Question Name" required></textarea>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ChoiceA">A:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="ChoiceA" name="ChoiceA" placeholder="" type="text" required>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ChoiceB">B:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="ChoiceB" name="ChoiceB" placeholder="" type="text" required>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ChoiceC">C:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="ChoiceC" name="ChoiceC" placeholder="" type="text" required>
      </div>
    </div>
  </div>
  
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ChoiceD">D:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="ChoiceD" name="ChoiceD" placeholder="" type="text" required>
      </div>
    </div>
  </div>
  
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Answer">Answer:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="Answer" name="Answer" placeholder="Answer" type="text" required>
      </div>
    </div>
  </div> 

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label"></label>
      <div class="col-md-8">
        <button class="btn btn-primary btn-sm" name="save" type="submit" <?php echo (count($lessons) == 0) ? 'disabled' : ''; ?>><span class="fa fa-save fw-fa"></span> Save</button> 
        <a href="route.php?view=exercises&id=<?php echo $classId; ?>" class="btn btn-default btn-sm"><span class="fa fa-arrow-left"></span> Cancel</a>
      </div>
    </div>
  </div> 
</form>
