<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

if (!isset($content)) {
	$queryString = http_build_query($_GET);
	redirect("route.php?view=marks" . ($queryString ? "&" . $queryString : ""));
}

require_once("../../../include/platform.php");
ensure_platform_tables();

$academicYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$term = isset($_GET['term']) ? $_GET['term'] : '1';
$classId = isset($_GET['class_id']) ? (int) $_GET['class_id'] : 0;

global $mydb;

// Get classrooms
$classrooms = Classroom::list_all();

// Build query
$whereClauses = ["m.AcademicYear = '{$academicYear}'", "m.Term = '{$term}'"];
if ($classId > 0) $whereClauses[] = "m.ClassID = '{$classId}'";

$where = implode(' AND ', $whereClauses);
$mydb->setQuery("SELECT m.*, s.Fname, s.Lname, s.STUDUSERNAME, c.ClassName 
	FROM tblstudentmarks m 
	INNER JOIN tblstudent s ON m.StudentID = s.StudentID 
	LEFT JOIN tblclassroom c ON m.ClassID = c.ClassID 
	WHERE {$where} 
	ORDER BY c.ClassName, s.Lname, s.Fname");
$marks = $mydb->loadResultList();

// Handle mark update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_marks'])) {
	foreach ($_POST['marks'] as $markId => $markData) {
		$marksObtained = (float) $markData['marks_obtained'];
		$totalMarks = (float) $markData['total_marks'];
		$percentage = ($totalMarks > 0) ? ($marksObtained / $totalMarks) * 100 : 0;
		$grade = calculate_grade($percentage);
		
		$mydb->setQuery("UPDATE tblstudentmarks 
			SET MarksObtained = '{$marksObtained}', 
			    TotalMarks = '{$totalMarks}', 
			    Percentage = '{$percentage}', 
			    Grade = '{$grade}' 
			WHERE MarkID = '{$markId}'");
		$mydb->executeQuery();
	}
	message("Marks updated successfully!", "success");
	redirect("student_marks.php?year={$academicYear}&term={$term}&class_id={$classId}");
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
    <h1><i class="fa fa-graduation-cap"></i> Student Marks</h1>
    <ol class="breadcrumb" style="margin-bottom: 0;">
      <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
      <li><a href="route.php">Sheets</a></li>
      <li class="active">Student Marks</li>
    </ol>
  </div>
  <div>
    <a href="route.php" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Sheets</a>
  </div>
</div>

<div class="content-card" style="margin-bottom: 24px;">
  <form method="GET" action="" style="margin-bottom: 20px;">
    <input type="hidden" name="view" value="marks">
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
      <div class="col-md-2">
        <input type="text" name="year" class="form-control" value="<?php echo $academicYear; ?>" placeholder="Year">
      </div>
      <div class="col-md-2">
        <select name="term" class="form-control">
          <option value="1" <?php echo $term == '1' ? 'selected' : ''; ?>>Term 1</option>
          <option value="2" <?php echo $term == '2' ? 'selected' : ''; ?>>Term 2</option>
          <option value="3" <?php echo $term == '3' ? 'selected' : ''; ?>>Term 3</option>
        </select>
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-filter"></i> Filter</button>
      </div>
    </div>
  </form>

  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3><i class="fa fa-list"></i> Marks Sheet</h3>
    <div>
      <a href="route.php?view=add_mark&year=<?php echo $academicYear; ?>&term=<?php echo $term; ?>" class="btn btn-success"><i class="fa fa-plus"></i> Add Mark</a>
      <a href="route.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>
    </div>
  </div>

  <form method="POST" action="">
    <div class="table-responsive">
      <table class="table table-striped table-bordered table-hover">
        <thead>
          <tr>
            <th>Student</th>
            <th>Classroom</th>
            <th>Exam Type</th>
            <th>Marks Obtained</th>
            <th>Total Marks</th>
            <th>Percentage</th>
            <th>Grade</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($marks as $mark) : ?>
            <tr>
              <td><?php echo htmlspecialchars($mark->Fname . ' ' . $mark->Lname); ?></td>
              <td><?php echo !empty($mark->ClassName) ? htmlspecialchars($mark->ClassName) : htmlspecialchars($mark->Subject); ?></td>
              <td><?php echo ucfirst($mark->ExamType); ?></td>
              <td>
                <input type="number" name="marks[<?php echo $mark->MarkID; ?>][marks_obtained]" 
                       class="form-control" style="width: 80px;" 
                       value="<?php echo $mark->MarksObtained; ?>" step="0.5">
              </td>
              <td>
                <input type="number" name="marks[<?php echo $mark->MarkID; ?>][total_marks]" 
                       class="form-control" style="width: 80px;" 
                       value="<?php echo $mark->TotalMarks; ?>" step="0.5">
              </td>
              <td><?php echo number_format($mark->Percentage, 2); ?>%</td>
              <td>
                <span class="label label-<?php echo in_array($mark->Grade, ['A+', 'A', 'A-']) ? 'success' : (in_array($mark->Grade, ['F', 'D']) ? 'danger' : 'warning'); ?>">
                  <?php echo $mark->Grade; ?>
                </span>
              </td>
              <td>
                <a href="controller.php?action=delete_mark&id=<?php echo $mark->MarkID; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete this mark?');">
                  <i class="fa fa-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    
    <?php if (count($marks) > 0) : ?>
      <button type="submit" name="update_marks" class="btn btn-primary">
        <i class="fa fa-save"></i> Update Marks
      </button>
    <?php endif; ?>
  </form>

  <?php if (count($marks) == 0) : ?>
    <div class="alert alert-info">
      <i class="fa fa-info-circle"></i> No marks found. <a href="add_mark.php?year=<?php echo $academicYear; ?>&term=<?php echo $term; ?>">Add your first mark entry</a>.
    </div>
  <?php endif; ?>
</div>
