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
    <h1><?php echo $title; ?></h1>
    <ol class="breadcrumb" style="margin-bottom: 0;">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php?q=lesson">Lessons</a></li>
      <li class="active">Play Video</li>
    </ol>
  </div>
  <div>
    <a href="index.php?q=lesson" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Lessons</a>
  </div>
</div>

<div class="content-card">
  <video style="width: 100%; max-width: 800px; border-radius: 12px; display: block; margin: 0 auto;" controls>
    <source src="<?php echo web_root.'admin/modules/lesson/'.$res->FileLocation; ?>" type="video/mp4">
    <source src="<?php echo web_root.'admin/modules/lesson/'.$res->FileLocation; ?>" type="video/ogg">
  </video>

  <div style="margin-top: 24px;">
    <div class="info-card" style="margin-bottom: 0;">
      <h4><i class="fa fa-info-circle"></i> Lesson Details</h4>
      <p><strong>Chapter:</strong> <?php echo $res->LessonChapter; ?></p>
      <p><strong>Title:</strong> <?php echo $res->LessonTitle; ?></p>
    </div>
  </div>
</div>
