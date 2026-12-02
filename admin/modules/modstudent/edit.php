<?php
ensure_student_profile_columns();

$studentId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($studentId <= 0) {
  redirect("index.php");
}

$student = new Student();
$studentRecord = $student->single_students($studentId);

if (!$studentRecord) {
  message("Student not found.", "error");
  redirect("index.php");
}
?>
<div class="container">
  <form class="form-horizontal span6" action="controller.php?action=edit" method="POST">
    <div class="row">
      <div class="col-lg-12">
        <h1 class="page-header">Edit Student</h1>
      </div>
    </div>

    <input type="hidden" name="StudentID" value="<?php echo (int) $studentRecord->StudentID; ?>">

    <?php include 'form_fields.php'; ?>

    <div class="form-group">
      <div class="col-md-8">
        <label class="col-md-4 control-label" for="idno"></label>
        <div class="col-md-8">
          <button class="btn btn_kcctc" name="save" type="submit">Save</button>
          <a href="index.php?view=view&id=<?php echo (int) $studentRecord->StudentID; ?>" class="btn btn_kcctc"><span class="glyphicon glyphicon-arrow-right"></span>&nbsp;Student Profile</a>
          <a href="index.php" class="btn btn_kcctc"><span class="glyphicon glyphicon-arrow-left"></span>&nbsp;List</a>
        </div>
      </div>
    </div>
  </form>
</div>
