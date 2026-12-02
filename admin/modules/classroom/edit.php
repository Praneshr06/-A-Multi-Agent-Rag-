<?php
if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
	redirect("route.php");
}

$class = Classroom::single($id);
if (!$class) {
	message("Classroom not found.", "error");
	redirect("route.php");
}
?>

<div class="page-header">
  <h1><i class="fa fa-edit"></i> Edit Classroom</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="route.php">Classrooms</a></li>
    <li class="active">Edit Classroom</li>
  </ol>
</div>

<div class="content-card">
  <form class="form-horizontal" action="controller.php?action=edit" method="POST">
    <div class="form-group">
      <label class="col-md-3 control-label" for="ClassID">Classroom ID:</label>
      <div class="col-md-9">
        <input class="form-control" id="ClassID" name="ClassID" type="text" value="<?php echo $class->ClassID; ?>" readonly>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="ClassName">Classroom Name:</label>
      <div class="col-md-9">
        <input class="form-control" id="ClassName" name="ClassName" type="text" value="<?php echo htmlspecialchars($class->ClassName); ?>" required>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="ClassCode">Class Code:</label>
      <div class="col-md-9">
        <div class="input-group">
          <input class="form-control" id="ClassCode" name="ClassCode" type="text" value="<?php echo htmlspecialchars($class->ClassCode); ?>" readonly>
          <span class="input-group-btn">
            <a href="controller.php?action=regenerate&id=<?php echo $class->ClassID; ?>" class="btn btn-default"><i class="fa fa-refresh"></i> Regenerate</a>
          </span>
        </div>
        <small class="text-muted">Share this code with students to join this classroom</small>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="Description">Description:</label>
      <div class="col-md-9">
        <textarea class="form-control" id="Description" name="Description" rows="4"><?php echo htmlspecialchars($class->Description); ?></textarea>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="Status">Status:</label>
      <div class="col-md-9">
        <select class="form-control" id="Status" name="Status">
          <option value="Active" <?php echo $class->Status == 'Active' ? 'selected' : ''; ?>>Active</option>
          <option value="Inactive" <?php echo $class->Status == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <div class="col-md-9 col-md-offset-3">
        <button class="btn btn-primary" name="save" type="submit"><i class="fa fa-save"></i> Save Changes</button>
        <a href="route.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>
      </div>
    </div>
  </form>
</div>
