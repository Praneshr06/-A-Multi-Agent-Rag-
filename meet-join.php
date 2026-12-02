<?php
$studentId = (int) $_SESSION['StudentID'];
$calls = get_student_calls($studentId, 1);
$latestCall = !empty($calls) ? $calls[0] : null;
?>
<div class="page-header">
  <h1><i class="fa fa-video-camera"></i> Join Meeting</h1>
  <p class="text-muted">Connect to your latest live or private session.</p>
</div>

<?php if ($latestCall) : ?>
<div class="content-card" style="text-align: center; padding: 40px 24px;">
  <div class="card-icon purple" style="margin: 0 auto 20px;"><i class="fa fa-video-camera"></i></div>
  <h3><?php echo $latestCall->student_id ? 'Private Session' : 'Class Session'; ?></h3>
  <p class="text-muted" style="margin-bottom: 24px;">
    <i class="fa fa-clock-o"></i>
    Posted on <?php echo date('M d, Y \a\t h:i A', strtotime($latestCall->created_at)); ?>
  </p>
  <a href="<?php echo htmlspecialchars($latestCall->description); ?>" target="_blank" class="btn btn-primary btn-lg">
    <i class="fa fa-sign-in"></i> Join Now
  </a>
</div>
<?php else : ?>
<div class="content-card">
  <div class="alert alert-info" style="margin-bottom: 0;">
    <i class="fa fa-info-circle"></i> No active meeting is available right now. Check <a href="index.php?q=meet-upcoming">Upcoming Meetings</a> or try again later.
  </div>
</div>
<?php endif; ?>
