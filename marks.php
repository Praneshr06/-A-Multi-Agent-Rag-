<?php
$studentId = (int) $_SESSION['StudentID'];
$mydb->setQuery("SELECT l.LessonChapter, l.LessonTitle, s.Score, s.NoItems, s.Submitted
    FROM tblscore s
    INNER JOIN tbllesson l ON s.LessonID = l.LessonID
    WHERE s.StudentID = '{$studentId}'
    ORDER BY s.Submitted DESC");
$marks = $mydb->loadResultList();
?>
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
  <div>
    <h1><i class="fa fa-table"></i> Marks</h1>
    <p class="text-muted" style="margin-bottom: 0;">Detailed marks for each quiz attempt.</p>
  </div>
  <div>
    <a href="index.php?q=hub-sheets" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Sheets</a>
  </div>
</div>

<div class="content-card">
  <?php if (count($marks)) : ?>
  <div class="table-responsive">
    <table id="example" class="table table-bordered">
      <thead>
        <tr>
          <th>#</th>
          <th>Chapter</th>
          <th>Lesson</th>
          <th>Marks</th>
          <th>Percentage</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($marks as $index => $row) : ?>
        <?php
        $pct = $row->NoItems > 0 ? round(($row->Score / $row->NoItems) * 100) : 0;
        ?>
        <tr>
          <td><?php echo $index + 1; ?></td>
          <td><?php echo htmlspecialchars($row->LessonChapter); ?></td>
          <td><?php echo htmlspecialchars($row->LessonTitle); ?></td>
          <td><strong><?php echo (int) $row->Score; ?></strong> / <?php echo (int) $row->NoItems; ?></td>
          <td><?php echo $pct; ?>%</td>
          <td><?php echo $row->Submitted ? date('M d, Y', strtotime($row->Submitted)) : '-'; ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else : ?>
  <div class="alert alert-info" style="margin-bottom: 0;">
    <i class="fa fa-info-circle"></i> No marks recorded yet.
  </div>
  <?php endif; ?>
</div>
