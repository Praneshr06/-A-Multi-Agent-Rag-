<?php
if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}
?>

<div class="page-header">
  <h1><i class="fa fa-plus-circle"></i> Create New Classroom</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="route.php">Classrooms</a></li>
    <li class="active">New Classroom</li>
  </ol>
</div>

<div class="content-card">
  <form class="form-horizontal" action="controller.php?action=add" method="POST">
    <div class="form-group">
      <label class="col-md-3 control-label" for="ClassName">Classroom Name:</label>
      <div class="col-md-9">
        <input class="form-control" id="ClassName" name="ClassName" placeholder="e.g., Mathematics, Physics, Chemistry" type="text" required>
        <small class="text-muted">Enter the subject name for this classroom</small>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="Description">Description:</label>
      <div class="col-md-9">
        <textarea class="form-control" id="Description" name="Description" rows="4" placeholder="Brief description of this subject/classroom"></textarea>
        <small class="text-muted">Provide a description to help students understand this classroom</small>
      </div>
    </div>

    <div class="form-group">
      <div class="col-md-9 col-md-offset-3">
        <button class="btn btn-primary" name="save" type="submit"><i class="fa fa-save"></i> Create Classroom</button>
        <a href="route.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>
      </div>
    </div>
  </form>
</div>
