<?php
if (!isset($_SESSION['USERID'])){
  redirect(web_root."admin/index.php");
}

$classId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!isset($content)) {
  redirect("route.php?view=exercises&id=" . $classId);
}

if ($classId <= 0) {
  message("Invalid classroom ID.", "error");
  redirect("route.php");
}

$class = Classroom::single($classId);
if (!$class) {
  message("Classroom not found.", "error");
  redirect("route.php");
}
?>

<div class="page-header">
  <h1><i class="fa fa-graduation-cap"></i> <?php echo htmlspecialchars($class->ClassName); ?> <small>| Exercises</small></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="route.php">Classrooms</a></li>
    <li class="active"><?php echo htmlspecialchars($class->ClassName); ?> Exercises</li>
  </ol>
</div>

<div class="content-card" style="margin-bottom: 24px;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3><i class="fa fa-pencil"></i> Subject Exercises</h3>
    <a href="route.php?view=add_exercise&class_id=<?php echo $classId; ?>" class="btn btn-primary">
      <i class="fa fa-plus-circle"></i> Add Question
    </a>
  </div>

  <div class="table-responsive">
    <table id="example" class="table table-striped table-bordered table-hover" style="font-size:12px" cellspacing="0">
      <thead>
        <tr>
          <th width="5%">#</th>
          <th>Lesson/Chapter</th>
          <th>Question</th>
          <th>A</th>
          <th>B</th>
          <th>C</th>
          <th>D</th>
          <th>Answer</th>
          <th width="10%">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php  
        $mydb->setQuery("SELECT e.*, l.LessonTitle, l.LessonChapter 
                         FROM `tbllesson` l, `tblexercise` e 
                         WHERE l.`LessonID` = e.`LessonID` AND l.ClassID = '{$classId}'
                         ORDER BY e.ExerciseID DESC");
        $cur = $mydb->loadResultList();
        
        if (count($cur) > 0) :
          foreach ($cur as $index => $result) :
        ?>
            <tr>
              <td align="center"><?php echo $index + 1; ?></td>
              <td><?php echo htmlspecialchars($result->LessonChapter . ' - ' . $result->LessonTitle); ?></td>
              <td><?php echo htmlspecialchars($result->Question); ?></td>
              <td><?php echo htmlspecialchars($result->ChoiceA); ?></td>
              <td><?php echo htmlspecialchars($result->ChoiceB); ?></td>
              <td><?php echo htmlspecialchars($result->ChoiceC); ?></td>
              <td><?php echo htmlspecialchars($result->ChoiceD); ?></td>
              <td><span class="label label-success"><?php echo htmlspecialchars($result->Answer); ?></span></td>
              <td align="center">
                <a title="Edit" href="route.php?view=edit_exercise&id=<?php echo $result->ExerciseID; ?>&class_id=<?php echo $classId; ?>" class="btn btn-primary btn-xs">
                  <i class="fa fa-pencil"></i>
                </a>
                <a title="Delete" href="../exercises/controller.php?action=delete&id=<?php echo $result->ExerciseID; ?>&class_id=<?php echo $classId; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this question?');">
                  <i class="fa fa-trash"></i>
                </a>
              </td>
            </tr>
        <?php 
          endforeach;
        else :
        ?>
          <tr>
            <td colspan="9" align="center" class="text-muted">No exercises created for this subject yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  
  <div style="margin-top: 20px;">
    <a href="route.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Classrooms</a>
  </div>
</div>
