<?php
$studentId = (int) $_SESSION['StudentID'];
$calls = get_student_calls($studentId);
$upcoming = array();
$now = time();
foreach ($calls as $call) {
    $posted = strtotime($call->created_at);
    if (($now - $posted) <= 86400) {
        $upcoming[] = $call;
    }
}
?>
<div class="page-header">
  <h1><i class="fa fa-calendar"></i> Upcoming Meetings</h1>
  <p class="text-muted">Sessions posted in the last 24 hours.</p>
</div>

<div class="content-card">
  <?php if (count($upcoming)) : ?>
  <div class="table-responsive">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>#</th>
          <th>Type</th>
          <th>Meeting Link</th>
          <th>Posted At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($upcoming as $index => $call) : ?>
        <tr>
          <td><?php echo $index + 1; ?></td>
          <td>
            <?php if ($call->student_id) : ?>
              <span class="label label-info"><i class="fa fa-user"></i> Private</span>
            <?php else : ?>
              <span class="label label-success"><i class="fa fa-users"></i> Class</span>
            <?php endif; ?>
          </td>
          <td><?php echo htmlspecialchars($call->description); ?></td>
          <td><?php echo date('M d, Y h:i A', strtotime($call->created_at)); ?></td>
          <td>
            <a href="<?php echo htmlspecialchars($call->description); ?>" target="_blank" class="btn btn-primary btn-xs">
              <i class="fa fa-sign-in"></i> Join
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else : ?>
  <div class="alert alert-info" style="margin-bottom: 0;">
    <i class="fa fa-info-circle"></i> No upcoming meetings in the last 24 hours.
  </div>
  <?php endif; ?>
</div>
