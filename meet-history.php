<?php
$studentId = (int) $_SESSION['StudentID'];
$calls = get_student_calls($studentId);
?>
<div class="page-header">
  <h1><i class="fa fa-history"></i> Meeting History</h1>
  <p class="text-muted">All class and private sessions shared with you.</p>
</div>

<div class="content-card">
  <?php if (count($calls)) : ?>
  <div class="table-responsive">
    <table id="example" class="table table-bordered">
      <thead>
        <tr>
          <th>#</th>
          <th>Type</th>
          <th>Meeting Link</th>
          <th>Posted At</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($calls as $index => $call) : ?>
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
  <?php else : ?>
  <div class="alert alert-info" style="margin-bottom: 0;">
    <i class="fa fa-info-circle"></i> No meeting history yet.
  </div>
  <?php endif; ?>
</div>
