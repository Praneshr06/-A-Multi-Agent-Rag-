<?php
require_once("include/initialize.php");

if (!isset($_SESSION['StudentID'])) {
  redirect('login.php');
}

$code = isset($_GET['code']) ? strtoupper(trim($_GET['code'])) : '';
$lesson = null;
$error = '';

if ($code) {
  require_once("include/function.php");
  ensure_lesson_classroom_code();
  
  $mydb->setQuery("SELECT * FROM tbllesson WHERE ClassroomCode = '{$code}' LIMIT 1");
  $lesson = $mydb->loadSingleResult();
  
  if (!$lesson) {
    $error = "Invalid classroom code. Please check and try again.";
  }
}
?>
<div class="page-header">
  <h1><i class="fa fa-key"></i> Join Lesson by Code</h1>
  <ol class="breadcrumb">
    <li><a href="index.php">Home</a></li>
    <li><a href="index.php?q=lesson">Lessons</a></li>
    <li class="active">Join by Code</li>
  </ol>
</div>

<?php if ($error): ?>
<div class="content-card">
  <div class="alert alert-danger" style="margin-bottom: 0;">
    <i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
  </div>
</div>
<div style="margin-bottom: 20px;">
  <a href="index.php?q=lesson" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Lessons</a>
</div>
<?php elseif ($lesson): ?>
<div class="content-card">
  <h3><i class="fa fa-check-circle"></i> Lesson Found!</h3>
  <table class="table table-bordered">
    <tr>
      <th width="30%">Chapter</th>
      <td><?php echo htmlspecialchars($lesson->LessonChapter); ?></td>
    </tr>
    <tr>
      <th>Title</th>
      <td><?php echo htmlspecialchars($lesson->LessonTitle); ?></td>
    </tr>
    <tr>
      <th>Type</th>
      <td><?php echo htmlspecialchars($lesson->Category); ?></td>
    </tr>
    <tr>
      <th>Classroom Code</th>
      <td><span class="label label-success"><?php echo htmlspecialchars($lesson->ClassroomCode); ?></span></td>
    </tr>
  </table>
  
  <div style="margin-top: 20px;">
    <?php if ($lesson->Category == 'Video'): ?>
      <a href="index.php?q=playvideo&id=<?php echo $lesson->LessonID; ?>" class="btn btn-primary btn-lg">
        <i class="fa fa-play"></i> Start Video Lesson
      </a>
    <?php else: ?>
      <a href="index.php?q=viewpdf&id=<?php echo $lesson->LessonID; ?>" class="btn btn-primary btn-lg">
        <i class="fa fa-eye"></i> View PDF Lesson
      </a>
    <?php endif; ?>
    <a href="index.php?q=lesson" class="btn btn-default btn-lg">
      <i class="fa fa-arrow-left"></i> Back to Lessons
    </a>
  </div>
</div>
<?php else: ?>
<div class="content-card">
  <div class="alert alert-info" style="margin-bottom: 0;">
    <i class="fa fa-info-circle"></i> Please enter a classroom code to access a lesson.
  </div>
</div>
<div style="margin-bottom: 20px;">
  <a href="index.php?q=lesson" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Lessons</a>
</div>
<?php endif; ?>
