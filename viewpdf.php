<?php  
  @$id = $_GET['id'];
  if($id==''){
    redirect("index.php");
  }
  $lesson = New Lesson();
  $res = $lesson->single_lesson($id);
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
  <div>
    <h1>View PDF</h1>
    <ol class="breadcrumb" style="margin-bottom: 0;">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php?q=lesson">Lessons</a></li>
      <li class="active">PDF Viewer</li>
    </ol>
  </div>
  <div>
    <a href="index.php?q=lesson" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Lessons</a>
  </div>
</div>

<div class="content-card">
  <p style="font-size: 0.95rem; font-weight: 600; color: var(--text-muted); margin-bottom: 16px;">
    <i class="fa fa-book"></i> Chapter: <?php echo $res->LessonChapter; ?> &nbsp;|&nbsp; Title: <?php echo $res->LessonTitle; ?>
  </p>
  <embed src="<?php echo web_root.'admin/modules/lesson/'.$res->FileLocation; ?>" type="application/pdf" width="100%" height="600px" style="border-radius: 8px; border: 1px solid var(--border);" />
</div>
