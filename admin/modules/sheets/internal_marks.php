<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

if (!isset($content)) {
	$queryString = http_build_query($_GET);
	redirect("route.php?view=internal" . ($queryString ? "&" . $queryString : ""));
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$academicYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$classId = isset($_GET['class_id']) ? (int) $_GET['class_id'] : 0;

global $mydb;
$classrooms = Classroom::list_all();

// Build query
$whereClauses = ["i.AcademicYear = '{$academicYear}'"];
if ($classId > 0) $whereClauses[] = "i.ClassID = '{$classId}'";

$where = implode(' AND ', $whereClauses);
$mydb->setQuery("SELECT i.*, s.Fname, s.Lname, s.STUDUSERNAME, c.ClassName 
	FROM tblinternalmarks i 
	INNER JOIN tblstudent s ON i.StudentID = s.StudentID 
	LEFT JOIN tblclassroom c ON i.ClassID = c.ClassID 
	WHERE {$where} 
	ORDER BY i.Date DESC, c.ClassName, s.Lname");
$internalMarks = $mydb->loadResultList();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_internal'])) {
	$studentId = (int) $_POST['StudentID'];
	$classId = !empty($_POST['ClassID']) ? (int) $_POST['ClassID'] : 'NULL';
	$assessmentType = $mydb->escape_value($_POST['AssessmentType']);
	$assessmentName = $mydb->escape_value(trim($_POST['AssessmentName']));
	$marksObtained = (float) $_POST['MarksObtained'];
	$totalMarks = (float) $_POST['TotalMarks'];
	$weightage = (float) $_POST['Weightage'];
	$date = $mydb->escape_value($_POST['Date']);
	$remarks = $mydb->escape_value(trim($_POST['Remarks']));
	
	$mydb->setQuery("INSERT INTO tblinternalmarks (StudentID, ClassID, AssessmentType, AssessmentName, MarksObtained, TotalMarks, Weightage, Date, Remarks, AcademicYear, CreatedBy) 
		VALUES ('{$studentId}', {$classId}, '{$assessmentType}', '{$assessmentName}', '{$marksObtained}', '{$totalMarks}', '{$weightage}', '{$date}', '{$remarks}', '{$academicYear}', '{$_SESSION['USERID']}')");
	
	if ($mydb->executeQuery()) {
		message("Internal mark added successfully!", "success");
		redirect("route.php?view=internal&year={$academicYear}&class_id={$classId}");
	} else {
		message("Error adding internal mark.", "error");
	}
}

$students = $mydb->setQuery("SELECT StudentID, Fname, Lname, STUDUSERNAME FROM tblstudent ORDER BY Lname, Fname");
$students = $mydb->loadResultList();
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
  <div>
    <h1><i class="fa fa-tasks"></i> Internal Marks</h1>
    <ol class="breadcrumb" style="margin-bottom: 0;">
      <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
      <li><a href="route.php">Sheets</a></li>
      <li class="active">Internal Marks</li>
    </ol>
  </div>
  <div>
    <a href="route.php" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Sheets</a>
  </div>
</div>

<div class="content-card" style="margin-bottom: 24px;">
  <form method="GET" action="" style="margin-bottom: 20px;">
    <input type="hidden" name="view" value="internal">
    <div class="row">
      <div class="col-md-5">
        <select name="class_id" class="form-control">
          <option value="">All Classrooms</option>
          <?php foreach ($classrooms as $class) : ?>
            <option value="<?php echo $class->ClassID; ?>" <?php echo $classId == $class->ClassID ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($class->ClassName); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <input type="text" name="year" class="form-control" value="<?php echo $academicYear; ?>" placeholder="Academic Year">
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-filter"></i> Filter</button>
      </div>
    </div>
  </form>

  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3><i class="fa fa-list"></i> Internal Assessments</h3>
    <div>
      <button class="btn btn-success" data-toggle="modal" data-target="#addInternalModal">
        <i class="fa fa-plus"></i> Add Internal Mark
      </button>
      <a href="route.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-bordered table-hover">
      <thead>
        <tr>
          <th>Student</th>
          <th>Classroom</th>
          <th>Assessment</th>
          <th>Type</th>
          <th>Marks</th>
          <th>Weightage</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($internalMarks as $mark) : ?>
          <tr>
            <td><?php echo htmlspecialchars($mark->Fname . ' ' . $mark->Lname); ?></td>
            <td><?php echo !empty($mark->ClassName) ? htmlspecialchars($mark->ClassName) : '—'; ?></td>
            <td><?php echo htmlspecialchars($mark->AssessmentName); ?></td>
            <td><?php echo ucfirst($mark->AssessmentType); ?></td>
            <td><?php echo $mark->MarksObtained; ?> / <?php echo $mark->TotalMarks; ?></td>
            <td><?php echo $mark->Weightage; ?>%</td>
            <td><?php echo date('M d, Y', strtotime($mark->Date)); ?></td>
            <td>
              <a href="controller.php?action=delete_internal&id=<?php echo $mark->InternalID; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete this internal mark?');">
                <i class="fa fa-trash"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if (count($internalMarks) == 0) : ?>
    <div class="alert alert-info">
      <i class="fa fa-info-circle"></i> No internal marks found. Click "Add Internal Mark" to add assessments.
    </div>
  <?php endif; ?>

  <div style="margin-top: 20px;">
    <a href="index.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Sheets</a>
  </div>
</div>

<!-- Add Internal Mark Modal -->
<div class="modal fade" id="addInternalModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Add Internal Mark</h4>
      </div>
      <form method="POST" action="">
        <div class="modal-body">
          <div class="form-group">
            <label>Student:</label>
            <select class="form-control" name="StudentID" required>
              <option value="">Select Student</option>
              <?php foreach ($students as $student) : ?>
                <option value="<?php echo $student->StudentID; ?>">
                  <?php echo htmlspecialchars($student->Fname . ' ' . $student->Lname); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Classroom:</label>
            <select class="form-control" name="ClassID">
              <option value="">None</option>
              <?php foreach ($classrooms as $class) : ?>
                <option value="<?php echo $class->ClassID; ?>"><?php echo htmlspecialchars($class->ClassName); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Assessment Name:</label>
            <input class="form-control" name="AssessmentName" type="text" placeholder="e.g., Lab Test 1" required>
          </div>
          <div class="form-group">
            <label>Assessment Type:</label>
            <select class="form-control" name="AssessmentType" required>
              <option value="lab">Lab</option>
              <option value="assignment">Assignment</option>
              <option value="project">Project</option>
              <option value="seminar">Seminar</option>
              <option value="quiz">Quiz</option>
            </select>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Marks Obtained:</label>
                <input class="form-control" name="MarksObtained" type="number" step="0.5" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Total Marks:</label>
                <input class="form-control" name="TotalMarks" type="number" step="0.5" value="100" required>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Weightage (%):</label>
            <input class="form-control" name="Weightage" type="number" step="0.5" value="10" required>
          </div>
          <div class="form-group">
            <label>Date:</label>
            <input class="form-control" name="Date" type="date" required>
          </div>
          <div class="form-group">
            <label>Remarks:</label>
            <textarea class="form-control" name="Remarks" rows="2"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="submit" name="add_internal" class="btn btn-primary">Add Mark</button>
        </div>
      </form>
    </div>
  </div>
</div>
