<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

require_once("../../../include/platform.php");
ensure_platform_tables();

global $mydb;
$mydb->setQuery("SELECT q.*, c.ClassName, (SELECT COUNT(*) FROM tblquizquestion WHERE QuizID = q.QuizID) as QuestionCount 
	FROM tblquiz q 
	LEFT JOIN tblclassroom c ON q.ClassID = c.ClassID 
	ORDER BY q.CreatedAt DESC");
$quizzes = $mydb->loadResultList();
?>

<div class="page-header">
  <h1><i class="fa fa-clipboard"></i> Quiz Management</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li class="active">Quizzes</li>
  </ol>
</div>

<div class="content-card" style="margin-bottom: 24px;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3><i class="fa fa-list"></i> All Quizzes</h3>
    <a href="create.php" class="btn btn-primary"><i class="fa fa-plus-circle"></i> Create New Quiz</a>
  </div>

  <div class="table-responsive">
    <table id="example" class="table table-striped table-bordered table-hover" style="font-size:12px" cellspacing="0">
      <thead>
        <tr>
          <th width="5%">#</th>
          <th>Title</th>
          <th>Classroom</th>
          <th>Questions</th>
          <th>Duration</th>
          <th>Total Marks</th>
          <th>Status</th>
          <th width="25%">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($quizzes as $index => $quiz) : ?>
          <tr>
            <td align="center"><?php echo $index + 1; ?></td>
            <td><?php echo htmlspecialchars($quiz->Title); ?></td>
            <td><?php echo !empty($quiz->ClassName) ? htmlspecialchars($quiz->ClassName) : '<span class="text-muted">General</span>'; ?></td>
            <td><?php echo $quiz->QuestionCount; ?></td>
            <td><?php echo $quiz->Duration; ?> min</td>
            <td><?php echo $quiz->TotalMarks; ?></td>
            <td>
              <?php if ($quiz->Status == 'published') : ?>
                <span class="label label-success">Published</span>
              <?php elseif ($quiz->Status == 'draft') : ?>
                <span class="label label-warning">Draft</span>
              <?php else : ?>
                <span class="label label-default">Archived</span>
              <?php endif; ?>
            </td>
            <td align="center">
              <a href="questions.php?id=<?php echo $quiz->QuizID; ?>" class="btn btn-success btn-xs"><i class="fa fa-question-circle"></i> Questions</a>
              <a href="results.php?id=<?php echo $quiz->QuizID; ?>" class="btn btn-info btn-xs"><i class="fa fa-bar-chart"></i> Results</a>
              <a href="edit.php?id=<?php echo $quiz->QuizID; ?>" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit</a>
              <?php if ($quiz->Status == 'draft') : ?>
                <a href="controller.php?action=publish&id=<?php echo $quiz->QuizID; ?>" class="btn btn-default btn-xs" onclick="return confirm('Publish this quiz?');"><i class="fa fa-upload"></i> Publish</a>
              <?php endif; ?>
              <a href="controller.php?action=delete&id=<?php echo $quiz->QuizID; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this quiz?');"><i class="fa fa-trash"></i> Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if (count($quizzes) == 0) : ?>
<div class="content-card">
  <div class="alert alert-info" style="margin-bottom: 0;">
    <i class="fa fa-info-circle"></i> No quizzes created yet. <a href="create.php">Create your first quiz</a>.
  </div>
</div>
<?php endif; ?>
