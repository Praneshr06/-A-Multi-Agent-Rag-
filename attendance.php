<?php
ensure_sheet_tables();
$studentId = (int) $_SESSION['StudentID'];
$mydb->setQuery("SELECT * FROM tblattendance WHERE StudentID = '{$studentId}' ORDER BY AttendanceDate DESC");
$records = $mydb->loadResultList();

$present = 0;
$absent = 0;
$late = 0;
foreach ($records as $row) {
    $status = strtolower($row->Status);
    if ($status === 'present') $present++;
    elseif ($status === 'absent') $absent++;
    elseif ($status === 'late') $late++;
}
?>
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
  <div>
    <h1><i class="fa fa-check-square-o"></i> Attendance</h1>
    <p class="text-muted" style="margin-bottom: 0;">Your attendance record for all sessions.</p>
  </div>
  <div>
    <a href="index.php?q=hub-sheets" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Sheets</a>
  </div>
</div>

<?php if (count($records)) : ?>
<div class="card-grid" style="margin-bottom: 24px;">
  <div class="info-card">
    <div class="card-icon green"><i class="fa fa-check"></i></div>
    <h4>Present</h4>
    <p style="font-size: 1.5rem; font-weight: 700;"><?php echo $present; ?></p>
  </div>
  <div class="info-card">
    <div class="card-icon orange"><i class="fa fa-clock-o"></i></div>
    <h4>Late</h4>
    <p style="font-size: 1.5rem; font-weight: 700;"><?php echo $late; ?></p>
  </div>
  <div class="info-card">
    <div class="card-icon purple"><i class="fa fa-times"></i></div>
    <h4>Absent</h4>
    <p style="font-size: 1.5rem; font-weight: 700;"><?php echo $absent; ?></p>
  </div>
</div>
<?php endif; ?>

<div class="content-card">
  <?php if (count($records)) : ?>
  <div class="table-responsive">
    <table id="example" class="table table-bordered">
      <thead>
        <tr>
          <th>#</th>
          <th>Date</th>
          <th>Status</th>
          <th>Remarks</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($records as $index => $row) : ?>
        <tr>
          <td><?php echo $index + 1; ?></td>
          <td><?php echo date('M d, Y', strtotime($row->AttendanceDate)); ?></td>
          <td>
            <?php
            $status = strtolower($row->Status);
            $labelClass = 'label-success';
            if ($status === 'absent') $labelClass = 'label-danger';
            if ($status === 'late') $labelClass = 'label-warning';
            if ($status === 'excused') $labelClass = 'label-info';
            ?>
            <span class="label <?php echo $labelClass; ?>"><?php echo ucfirst(htmlspecialchars($row->Status)); ?></span>
          </td>
          <td><?php echo htmlspecialchars(isset($row->Notes) ? $row->Notes : (isset($row->Remarks) ? $row->Remarks : '')); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else : ?>
  <div class="alert alert-info" style="margin-bottom: 0;">
    <i class="fa fa-info-circle"></i> No attendance records yet. Your administrator will update this sheet.
  </div>
  <?php endif; ?>
</div>
