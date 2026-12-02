<?php
$studentId = (int) $_SESSION['StudentID'];
$mydb->setQuery("SELECT l.LessonID, l.LessonChapter, l.LessonTitle,
    SUM(s.Score) AS TotalScore,
    SUM(s.NoItems) AS TotalItems,
    MAX(s.Submitted) AS LastSubmitted
    FROM tblscore s
    INNER JOIN tbllesson l ON s.LessonID = l.LessonID
    WHERE s.StudentID = '{$studentId}'
    GROUP BY l.LessonID, l.LessonChapter, l.LessonTitle
    ORDER BY LastSubmitted DESC");
$results = $mydb->loadResultList();
?>
<div class="page-header">
  <h1><i class="fa fa-bar-chart"></i> Results</h1>
  <p class="text-muted">Your quiz scores across all lessons.</p>
</div>

<div class="content-card">
  <?php if (count($results)) : ?>
  <div class="table-responsive">
    <table id="example" class="table table-bordered">
      <thead>
        <tr>
          <th>#</th>
          <th>Chapter</th>
          <th>Lesson</th>
          <th>Score</th>
          <th>Submitted</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($results as $index => $row) : ?>
        <tr>
          <td><?php echo $index + 1; ?></td>
          <td><?php echo htmlspecialchars($row->LessonChapter); ?></td>
          <td><?php echo htmlspecialchars($row->LessonTitle); ?></td>
          <td><strong><?php echo (int) $row->TotalScore; ?></strong> / <?php echo (int) $row->TotalItems; ?></td>
          <td><?php echo $row->LastSubmitted ? date('M d, Y', strtotime($row->LastSubmitted)) : '-'; ?></td>
          <td>
            <a href="index.php?q=quizresult&id=<?php echo (int) $row->LessonID; ?>&score=<?php echo (int) $row->TotalScore; ?>" class="btn btn-info btn-xs">
              <i class="fa fa-eye"></i> Review
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else : ?>
  <div class="alert alert-info" style="margin-bottom: 0;">
    <i class="fa fa-info-circle"></i> No quiz results yet. <a href="index.php?q=exercises">Start an exercise</a> to see your scores here.
  </div>
  <?php endif; ?>
</div>
