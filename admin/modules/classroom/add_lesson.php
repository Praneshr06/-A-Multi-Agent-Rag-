<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$classId = isset($_GET['class_id']) ? (int) $_GET['class_id'] : 0;
if (!isset($content)) {
	redirect("route.php?view=add_lesson&class_id=" . $classId);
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

ensure_lesson_classroom_code();
?>

<div class="page-header">
  <h1><i class="fa fa-graduation-cap"></i> <?php echo htmlspecialchars($class->ClassName); ?> <small>| Add Lesson</small></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="route.php">Classrooms</a></li>
    <li><a href="route.php?view=lessons&id=<?php echo $classId; ?>"><?php echo htmlspecialchars($class->ClassName); ?> Lessons</a></li>
    <li class="active">Add Lesson</li>
  </ol>
</div>

<form class="form-horizontal span6" action="../lesson/controller.php?action=add" method="POST" enctype="multipart/form-data">
  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header">Add Lesson to <?php echo htmlspecialchars($class->ClassName); ?></h1>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-11">
      <label class="col-md-2 control-label" for="ClassID">Classroom:</label>
      <div class="col-md-10">
        <input class="form-control input-sm" id="ClassID" name="ClassID" type="text" value="<?php echo $class->ClassName; ?> (<?php echo $class->ClassCode; ?>)" readonly>
        <input type="hidden" name="ClassID" value="<?php echo $class->ClassID; ?>">
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-11">
      <label class="col-md-2 control-label" for="LessonChapter">Chapter:</label>
      <div class="col-md-10">
        <input name="deptid" type="hidden" value="">
         <input class="form-control input-sm" id="LessonChapter" name="LessonChapter" placeholder="Chapter" type="text" value="">
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-11">
      <label class="col-md-2 control-label" for="LessonTitle">Title:</label>
      <div class="col-md-10">
        <input name="deptid" type="hidden" value="">
         <input class="form-control input-sm" id="LessonTitle" name="LessonTitle" placeholder="Title" type="text" value="">
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-11">
      <label class="col-md-2 control-label" for="Category">Select File Type:</label>
      <div class="col-md-10">
        <input name="deptid" type="hidden" value="">
         <select class="form-control input-sm" id="Category" name="Category" >
            <option>Docs</option>
            <option>Video</option>
         </select>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-11">
      <label class="col-md-2" align = "right"for="file">Upload File:</label>
      <div class="col-md-10">
      <input type="file" name="file"/>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-11">
      <label class="col-md-2 control-label" for="idno"></label>
      <div class="col-md-10">
        <button class="btn btn-primary btn-sm" name="save" type="submit"><span class="fa fa-save fw-fa"></span> Save Lesson</button>
        <a href="route.php?view=lessons&id=<?php echo $class->ClassID; ?>" class="btn btn-default btn-sm"><span class="fa fa-arrow-left"></span> Back to Lessons</a>
      </div>
    </div>
  </div>
</form>
