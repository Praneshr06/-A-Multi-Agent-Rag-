<?php 
if (!isset($_SESSION['USERID'])){
  redirect(web_root."admin/index.php");
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
  redirect("route.php");
}

$classId = isset($_GET['class_id']) ? (int) $_GET['class_id'] : 0;
if ($classId <= 0) {
  redirect("route.php");
}

$class = Classroom::single($classId);
if (!$class) {
  redirect("route.php");
}

$exercise = New Exercise();
$res = $exercise->single_exercise($id);
if (!$res) {
  message("Question not found.", "error");
  redirect("route.php?view=exercises&id=" . $classId);
}
?> 

<div class="page-header">
  <h1><i class="fa fa-graduation-cap"></i> <?php echo htmlspecialchars($class->ClassName); ?> <small>| Update Question</small></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="route.php">Classrooms</a></li>
    <li><a href="route.php?view=exercises&id=<?php echo $classId; ?>"><?php echo htmlspecialchars($class->ClassName); ?> Exercises</a></li>
    <li class="active">Update Question</li>
  </ol>
</div>

<form class="form-horizontal span6" action="../exercises/controller.php?action=edit" method="POST" style="margin-top: 20px;"> 
  <input type="hidden" name="class_id" value="<?php echo $classId; ?>">
  <input type="hidden" name="ExerciseID" value="<?php echo $res->ExerciseID; ?>">
  
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Lesson">Lesson:</label>
      <div class="col-md-8">
        <select class="form-control" name="Lesson">
          <?php 
          $sql = "SELECT * FROM `tbllesson` WHERE ClassID = '{$classId}'";
          $mydb->setQuery($sql);
          $cur = $mydb->loadResultList();
          foreach ($cur as $lesson) {
            $selected = ($lesson->LessonID == $res->LessonID) ? 'selected' : '';
            echo '<option value="'.$lesson->LessonID.'" '.$selected.'>'.htmlspecialchars($lesson->LessonChapter.' - '.$lesson->LessonTitle).'</option>';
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
        <textarea class="form-control input-sm" id="Question" name="Question" placeholder="Question Name" required><?php echo htmlspecialchars($res->Question); ?></textarea>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ChoiceA">A:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="ChoiceA" name="ChoiceA" placeholder="" type="text" value="<?php echo htmlspecialchars($res->ChoiceA); ?>" required>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ChoiceB">B:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="ChoiceB" name="ChoiceB" placeholder="" type="text" value="<?php echo htmlspecialchars($res->ChoiceB); ?>" required>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ChoiceC">C:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="ChoiceC" name="ChoiceC" placeholder="" type="text" value="<?php echo htmlspecialchars($res->ChoiceC); ?>" required>
      </div>
    </div>
  </div>
  
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ChoiceD">D:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="ChoiceD" name="ChoiceD" placeholder="" type="text" value="<?php echo htmlspecialchars($res->ChoiceD); ?>" required>
      </div>
    </div>
  </div>
  
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Answer">Answer:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="Answer" name="Answer" placeholder="Answer" type="text" value="<?php echo htmlspecialchars($res->Answer); ?>" required>
      </div>
    </div>
  </div> 

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label"></label>
      <div class="col-md-8">
        <button class="btn btn-primary btn-sm" name="save" type="submit"><span class="fa fa-save fw-fa"></span> Save</button> 
        <a href="route.php?view=exercises&id=<?php echo $classId; ?>" class="btn btn-default btn-sm"><span class="fa fa-arrow-left"></span> Cancel</a>
      </div>
    </div>
  </div> 
</form>
