<?php
ensure_sheet_tables();
$mydb->setQuery("SELECT * FROM tbltimetable ORDER BY FIELD(DayOfWeek, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), StartTime ASC");
$entries = $mydb->loadResultList();

$days = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
$grouped = array();
foreach ($days as $day) {
    $grouped[$day] = array();
}
foreach ($entries as $entry) {
    if (isset($grouped[$entry->DayOfWeek])) {
        $grouped[$entry->DayOfWeek][] = $entry;
    }
}
?>
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
  <div>
    <h1><i class="fa fa-calendar-o"></i> Timetable</h1>
    <p class="text-muted" style="margin-bottom: 0;">Your weekly class schedule.</p>
  </div>
  <div>
    <a href="index.php?q=hub-sheets" class="btn btn-default btn-sm" style="border-radius: 6px; font-weight: 600;"><i class="fa fa-arrow-left"></i> Back to Sheets</a>
  </div>
</div>

<?php if (count($entries)) : ?>
<?php foreach ($days as $day) : ?>
  <?php if (count($grouped[$day])) : ?>
  <div class="content-card" style="margin-bottom: 20px;">
    <h3><i class="fa fa-calendar"></i> <?php echo $day; ?></h3>
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Time</th>
            <th>Subject</th>
            <th>Room</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($grouped[$day] as $slot) : ?>
          <tr>
            <td><?php echo date('h:i A', strtotime($slot->StartTime)); ?> – <?php echo date('h:i A', strtotime($slot->EndTime)); ?></td>
            <td><?php echo htmlspecialchars($slot->Subject); ?></td>
            <td><?php echo htmlspecialchars($slot->Room); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>
<?php endforeach; ?>
<?php else : ?>
<div class="content-card">
  <div class="alert alert-info" style="margin-bottom: 0;">
    <i class="fa fa-info-circle"></i> No timetable has been published yet.
  </div>
</div>
<?php endif; ?>
