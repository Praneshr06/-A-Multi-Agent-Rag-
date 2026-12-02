<div class="page-header">
  <h1><?php echo $title; ?></h1>
  <ol class="breadcrumb">
    <li><a href="index.php">Home</a></li>
    <li class="active">Lessons</li>
  </ol>
</div>

<div class="content-card" style="margin-bottom: 20px;">
  <h3><i class="fa fa-key"></i> Access Lesson by Classroom Code</h3>
  <form action="index.php" method="GET" class="form-inline">
    <input type="hidden" name="q" value="join_lesson_code">
    <div class="form-group">
      <input type="text" name="code" class="form-control" placeholder="Enter 6-character classroom code" maxlength="10" required style="text-transform: uppercase;">
    </div>
    <button type="submit" class="btn btn-primary"><i class="fa fa-sign-in"></i> Join Lesson</button>
  </form>
</div>

<?php
ensure_calls_table();

$studentId = (int) $_SESSION['StudentID'];
$mydb->setQuery("SELECT c.description, c.created_at, c.student_id,
    s.Fname, s.Lname
    FROM calls c
    LEFT JOIN tblstudent s ON s.StudentID = c.student_id
    WHERE c.student_id IS NULL OR c.student_id = '{$studentId}'
    ORDER BY c.created_at DESC
    LIMIT 10");
$liveCalls = $mydb->loadResultList();

$latestCallLink = "";
$latestCallTime = "";
$latestCallType = "broadcast";
if (!empty($liveCalls)) {
    $latestCallLink = $liveCalls[0]->description;
    $latestCallTime = $liveCalls[0]->created_at;
    $latestCallType = $liveCalls[0]->student_id ? "private" : "broadcast";
}
?>

<div class="announcement-banner">
  <span class="announce-icon"><?php echo $latestCallType === 'private' ? '📞' : '📢'; ?></span>
  <div>
    <h3><?php echo $latestCallType === 'private' ? 'Private Call For You' : 'Live Session Announcement'; ?></h3>
    <?php if (!empty($latestCallLink)) : ?>
      <p>
        Join the <?php echo $latestCallType === 'private' ? 'private session' : 'live session'; ?>:
        <a href="<?php echo htmlspecialchars($latestCallLink); ?>" target="_blank"><?php echo htmlspecialchars($latestCallLink); ?></a>
      </p>
      <p class="text-muted" style="margin-top: 6px;">
        <i class="fa fa-clock-o"></i>
        Posted on <?php echo date('M d, Y \a\t h:i A', strtotime($latestCallTime)); ?>
      </p>
    <?php else : ?>
      <p>No session link available at the moment. Check back soon!</p>
    <?php endif; ?>
  </div>
</div>

<?php if (count($liveCalls) > 1) : ?>
<div class="content-card" style="margin-bottom: 24px;">
  <h3><i class="fa fa-history"></i> Recent Live Sessions</h3>
  <div class="table-responsive">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>#</th>
          <th>Type</th>
          <th>Session Link</th>
          <th>Posted At</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($liveCalls as $index => $call) : ?>
        <tr>
          <td><?php echo $index + 1; ?></td>
          <td>
            <?php if ($call->student_id) : ?>
              <span class="label label-info"><i class="fa fa-user"></i> Private</span>
            <?php else : ?>
              <span class="label label-success"><i class="fa fa-users"></i> Class</span>
            <?php endif; ?>
          </td>
          <td><a href="<?php echo htmlspecialchars($call->description); ?>" target="_blank"><?php echo htmlspecialchars($call->description); ?></a></td>
          <td><?php echo date('M d, Y h:i A', strtotime($call->created_at)); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<div class="two-col">
  <div class="content-card">
    <h3><i class="fa fa-file-pdf-o"></i> PDF Lessons</h3>
    <div class="table-responsive">
      <table id="example" class="table table-bordered">
        <thead>
          <tr>
            <th width="2%">#</th>
            <th>Chapter</th>
            <th>Title</th>
            <th>Classroom Code</th>
            <th width="2%">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT * FROM tbllesson WHERE Category='Docs'";
          $mydb->setQuery($sql);
          $cur = $mydb->loadResultList();
          foreach ($cur as $result) {
              echo '<tr>';
              echo '<td></td>';
              echo '<td>'.$result->LessonChapter.'</td>';
              echo '<td>'.$result->LessonTitle.'</td>';
              echo '<td>'. (!empty($result->ClassroomCode) ? '<span class="label label-success">'.htmlspecialchars($result->ClassroomCode).'</span>' : '<span class="label label-default">—</span>').'</td>';
              echo '<td><a href="index.php?q=viewpdf&id='.$result->LessonID.'" class="btn btn-xs btn-info"><i class="fa fa-eye"></i> View</a></td>';
              echo '</tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="content-card">
    <h3><i class="fa fa-play-circle"></i> Video Lessons</h3>
    <div class="table-responsive">
      <table id="example2" class="table table-bordered">
        <thead>
          <tr>
            <th width="2%">#</th>
            <th>Description</th>
            <th>Classroom Code</th>
            <th width="2%">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT * FROM tbllesson WHERE Category='Video'";
          $mydb->setQuery($sql);
          $cur = $mydb->loadResultList();
          foreach ($cur as $result) {
              echo '<tr>';
              echo '<td></td>';
              echo '<td>'.$result->LessonTitle.'</td>';
              echo '<td>'. (!empty($result->ClassroomCode) ? '<span class="label label-success">'.htmlspecialchars($result->ClassroomCode).'</span>' : '<span class="label label-default">—</span>').'</td>';
              echo '<td><a href="index.php?q=playvideo&id='.$result->LessonID.'" class="btn btn-xs btn-info"><i class="fa fa-play"></i> Play</a></td>';
              echo '</tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
