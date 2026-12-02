<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

ensure_platform_tables();

$classId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!isset($content)) {
	redirect("route.php?view=materials&id=" . $classId);
}

if ($classId <= 0) {
	redirect(web_root . "admin/modules/classroom/route.php");
}

$class = Classroom::single($classId);
if (!$class) {
	message("Classroom not found.", "error");
	redirect(web_root . "admin/modules/classroom/route.php");
}

// Handle material upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_material'])) {
	global $mydb;
	
	$title = $mydb->escape_value(trim($_POST['title']));
	$description = $mydb->escape_value(trim($_POST['description']));
	$materialType = $mydb->escape_value($_POST['material_type']);
	
	// Handle file upload
	$filePath = null;
	if (isset($_FILES['material_file']) && $_FILES['material_file']['error'] === UPLOAD_ERR_OK) {
		$subdir = 'classroom_materials';
		switch ($materialType) {
			case 'video':
				$subdir = 'videos';
				break;
			case 'pdf':
				$subdir = 'pdfs';
				break;
			case 'ppt':
				$subdir = 'ppts';
				break;
			case 'notes':
				$subdir = 'notes';
				break;
		}
		$filePath = upload_platform_file('material_file', $subdir);
	}
	
	if ($filePath) {
		// Add as classwork material
		$data = array(
			'ClassID' => $classId,
			'Title' => $title,
			'Description' => $description,
			'WorkType' => 'material',
			'DueDate' => null,
			'MaxMarks' => 0,
			'AttachmentPath' => $filePath,
			'CreatedBy' => $_SESSION['USERID']
		);
		
		if (Classroom::add_classwork($data)) {
			message("Material uploaded successfully!", "success");
		} else {
			message("Error uploading material.", "error");
		}
	} else {
		message("Please select a file to upload.", "error");
	}
	
	redirect("materials.php?id=" . $classId);
}

// Get existing materials
$materials = Classroom::classwork_list($classId);
$studyMaterials = array_filter($materials, function($m) {
	return $m->WorkType === 'material';
});
?>

<style>
  .materials-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 25px 30px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
  }
  
  .materials-header h1 {
    margin: 0 0 10px 0;
    font-size: 28px;
    font-weight: 700;
  }
  
  .materials-header .breadcrumb {
    background: rgba(255, 255, 255, 0.1);
    margin: 0;
    padding: 8px 15px;
    border-radius: 6px;
  }
  
  .materials-header .breadcrumb li a {
    color: rgba(255, 255, 255, 0.9);
  }
  
  .materials-header .breadcrumb li.active {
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
  
  .upload-card {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    padding: 25px;
  }
  
  .upload-card h4 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 20px;
  }
  
  .upload-card .form-group label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
  }
  
  .upload-card .form-control {
    border: px solid #dee2e6;
    border-radius: 8px;
    padding: 10px 15px;
    transition: all 0.3s;
  }
  
  .upload-card .form-control:focus {
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  }
  
  .btn-upload {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 12px 25px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s;
    width: 100%;
  }
  
  .btn-upload:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
  }
  
  .material-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 15px;
    border-left: 4px solid #667eea;
    transition: all 0.3s;
  }
  
  .material-card:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
  }
  
  .material-card h5 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 8px;
  }
  
  .material-card p {
    color: #6c757d;
    margin-bottom: 10px;
  }
  
  .material-actions {
    display: flex;
    gap: 8px;
  }
  
  .material-actions .btn {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
  }
  
  .action-bar {
    display: flex;
    gap: 15px;
    margin-top: 25px;
  }
  
  .btn-back {
    background: #6c757d;
    border: none;
    padding: 12px 25px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s;
  }
  
  .btn-back:hover {
    background: #5a6268;
  }
  
  .btn-lessons {
    background: #28a745;
    border: none;
    padding: 12px 25px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s;
  }
  
  .btn-lessons:hover {
    background: #218838;
  }
  
  .btn-attendance {
    background: #ffc107;
    border: none;
    padding: 12px 25px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s;
    color: #212529;
  }
  
  .btn-attendance:hover {
    background: #e0a800;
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

<div class="materials-header">
  <h1><i class="fa fa-folder-open" style="margin-right: 15px;"></i> Classroom Materials</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="route.php">Classrooms</a></li>
    <li><a href="route.php"><?php echo htmlspecialchars($class->ClassName); ?></a></li>
    <li class="active">Materials</li>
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
      <div class="upload-card">
        <h4><i class="fa fa-upload" style="margin-right: 8px;"></i> Upload Material</h4>
        <form method="POST" action="" enctype="multipart/form-data">
          <div class="form-group">
            <label for="material_type">Material Type:</label>
            <select id="material_type" name="material_type" class="form-control" required>
              <option value="notes">📄 Notes</option>
              <option value="ppt">📊 PPT Presentation</option>
              <option value="pdf">📕 PDF Document</option>
              <option value="video">🎥 Video</option>
            </select>
          </div>
          
          <div class="form-group">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" class="form-control" placeholder="e.g., Chapter 1 Notes" required>
          </div>
          
          <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description" class="form-control" rows="3" placeholder="Brief description of the material..."></textarea>
          </div>
          
          <div class="form-group">
            <label for="material_file">Select File:</label>
            <input type="file" id="material_file" name="material_file" class="form-control" required>
            <small class="text-muted">Supported formats: PDF, PPT, DOC, MP4, etc.</small>
          </div>
          
          <button type="submit" name="upload_material" class="btn-upload">
            <i class="fa fa-upload" style="margin-right: 8px;"></i> Upload Material
          </button>
        </form>
      </div>
    </div>

    <div class="col-md-8">
      <h4 style="color: #2c3e50; font-weight: 700; margin-bottom: 20px;"><i class="fa fa-files-o" style="margin-right: 8px;"></i> Uploaded Materials</h4>
      
      <?php if (count($studyMaterials) > 0) : ?>
        <?php foreach ($studyMaterials as $material) : ?>
          <div class="material-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
              <div style="flex: 1;">
                <h5>
                  <?php
                  $icon = 'fa-file';
                  if (strpos($material->AttachmentPath, '.pdf') !== false) $icon = 'fa-file-pdf';
                  elseif (strpos($material->AttachmentPath, '.ppt') !== false) $icon = 'fa-file-powerpoint';
                  elseif (strpos($material->AttachmentPath, '.doc') !== false) $icon = 'fa-file-word';
                  elseif (strpos($material->AttachmentPath, '.mp4') !== false || strpos($material->AttachmentPath, '.avi') !== false) $icon = 'fa-file-video';
                  ?>
                  <i class="fa <?php echo $icon; ?>" style="margin-right: 8px;"></i> 
                  <?php echo htmlspecialchars($material->Title); ?>
                </h5>
                <?php if (!empty($material->Description)) : ?>
                  <p><?php echo htmlspecialchars($material->Description); ?></p>
                <?php endif; ?>
                <small class="text-muted">
                  <i class="fa fa-calendar"></i> Uploaded: <?php echo date('M d, Y h:i A', strtotime($material->CreatedAt)); ?>
                </small>
              </div>
              <div class="material-actions">
                <a href="<?php echo web_root . htmlspecialchars($material->AttachmentPath); ?>" target="_blank" class="btn btn-success">
                  <i class="fa fa-eye"></i> View
                </a>
                <a href="<?php echo web_root . htmlspecialchars($material->AttachmentPath); ?>" download class="btn btn-primary">
                  <i class="fa fa-download"></i> Download
                </a>
                <a href="controller.php?action=delete_material&id=<?php echo $material->ClassworkID; ?>&class_id=<?php echo $classId; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this material?');">
                  <i class="fa fa-trash"></i> Delete
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else : ?>
        <div class="empty-state">
          <i class="fa fa-folder-open"></i>
          <h4>No Materials Uploaded Yet</h4>
          <p>Use the upload form to add your first study material.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="action-bar">
    <a href="route.php" class="btn btn-back"><i class="fa fa-arrow-left" style="margin-right: 8px;"></i> Back to Classrooms</a>
    <a href="lessons.php?id=<?php echo $classId; ?>" class="btn btn-lessons"><i class="fa fa-book" style="margin-right: 8px;"></i> Manage Lessons</a>
    <a href="attendance.php?id=<?php echo $classId; ?>" class="btn btn-attendance"><i class="fa fa-calendar-check-o" style="margin-right: 8px;"></i> Track Attendance</a>
  </div>
</div>
