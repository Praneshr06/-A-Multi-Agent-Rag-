<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

if (!isset($content)) {
	$queryString = http_build_query($_GET);
	redirect("route.php?view=add_mark" . ($queryString ? "&" . $queryString : ""));
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$academicYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$term = isset($_GET['term']) ? $_GET['term'] : '1';

global $mydb;
$students = $mydb->setQuery("SELECT StudentID, Fname, Lname, STUDUSERNAME FROM tblstudent ORDER BY Lname, Fname");
$students = $mydb->loadResultList();
$classrooms = Classroom::list_all();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_mark'])) {
	$studentId = (int) $_POST['StudentID'];
	$classId = (int) $_POST['ClassID'];
	$classroom = Classroom::single($classId);
	$subject = $classroom ? $mydb->escape_value($classroom->ClassName) : '';
	$examType = $mydb->escape_value($_POST['ExamType']);
	$marksObtained = (float) $_POST['MarksObtained'];
	$totalMarks = (float) $_POST['TotalMarks'];
	$percentage = ($totalMarks > 0) ? ($marksObtained / $totalMarks) * 100 : 0;
	$grade = calculate_grade($percentage);
	$remarks = $mydb->escape_value(trim($_POST['Remarks']));
	
	$mydb->setQuery("INSERT INTO tblstudentmarks (StudentID, ClassID, Subject, ExamType, MarksObtained, TotalMarks, Percentage, Grade, Remarks, AcademicYear, Term, CreatedBy) 
		VALUES ('{$studentId}', '{$classId}', '{$subject}', '{$examType}', '{$marksObtained}', '{$totalMarks}', '{$percentage}', '{$grade}', '{$remarks}', '{$academicYear}', '{$term}', '{$_SESSION['USERID']}')");
	
	if ($mydb->executeQuery()) {
		message("Mark added successfully!", "success");
		redirect("route.php?view=marks&year={$academicYear}&term={$term}");
	} else {
		message("Error adding mark.", "error");
	}
}

function calculate_grade($percentage) {
	if ($percentage >= 90) return 'A+';
	if ($percentage >= 85) return 'A';
	if ($percentage >= 80) return 'A-';
	if ($percentage >= 75) return 'B+';
	if ($percentage >= 70) return 'B';
	if ($percentage >= 65) return 'B-';
	if ($percentage >= 60) return 'C+';
	if ($percentage >= 55) return 'C';
	if ($percentage >= 50) return 'C-';
	if ($percentage >= 40) return 'D';
	return 'F';
}
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
  <div>
    <h1><i class="fa fa-plus-circle"></i> Add Student Mark</h1>
    <ol class="breadcrumb" style="margin-bottom: 0;">
      <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
      <li><a href="route.php">Sheets</a></li>
      <li><a href="route.php?view=marks">Student Marks</a></li>
      <li class="active">Add Mark</li>
    </ol>
  </div>
  <div>
    <a href="route.php?view=marks" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Marks</a>
  </div>
</div>

<div class="content-card">
  <form class="form-horizontal" method="POST" action="">
    <div class="form-group">
      <label class="col-md-3 control-label" for="StudentID">Student:</label>
      <div class="col-md-9">
        <select class="form-control" id="StudentID" name="StudentID" required>
          <option value="">Select Student</option>
          <?php foreach ($students as $student) : ?>
            <option value="<?php echo $student->StudentID; ?>">
              <?php echo htmlspecialchars($student->Fname . ' ' . $student->Lname); ?> (<?php echo htmlspecialchars($student->STUDUSERNAME); ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="ClassID">Classroom:</label>
      <div class="col-md-9">
        <select class="form-control" id="ClassID" name="ClassID" required>
          <option value="">Select Classroom</option>
          <?php foreach ($classrooms as $class) : ?>
            <option value="<?php echo $class->ClassID; ?>"><?php echo htmlspecialchars($class->ClassName); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="ExamType">Exam Type:</label>
      <div class="col-md-9">
        <select class="form-control" id="ExamType" name="ExamType" required>
          <option value="midterm">Midterm</option>
          <option value="final">Final</option>
          <option value="quiz">Quiz</option>
          <option value="assignment">Assignment</option>
          <option value="practical">Practical</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="MarksObtained">Marks Obtained:</label>
      <div class="col-md-9">
        <input class="form-control" id="MarksObtained" name="MarksObtained" type="number" step="0.5" required>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="TotalMarks">Total Marks:</label>
      <div class="col-md-9">
        <input class="form-control" id="TotalMarks" name="TotalMarks" type="number" step="0.5" value="100" required>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label" for="Remarks">Remarks:</label>
      <div class="col-md-9">
        <textarea class="form-control" id="Remarks" name="Remarks" rows="3"></textarea>
      </div>
    </div>

    <div class="form-group">
      <div class="col-md-9 col-md-offset-3">
        <button class="btn btn-primary" name="add_mark" type="submit"><i class="fa fa-save"></i> Add Mark</button>
        <a href="route.php?view=marks&year=<?php echo $academicYear; ?>&term=<?php echo $term; ?>" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>
      </div>
    </div>
  </form>
</div>
