<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

ensure_platform_tables();

$classId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!isset($content)) {
	redirect("route.php?view=lessons&id=" . $classId);
}

if ($classId <= 0) {
	message("Invalid classroom ID.", "error");
	redirect("route.php");
}

$class = Classroom::single($classId);
if (!$class) {
	message("Classroom not found.", "error");
	redirect("route.php");
}

ensure_lesson_classroom_code();
$mydb->setQuery("SELECT * FROM tbllesson WHERE ClassID = '{$classId}' ORDER BY LessonID DESC");
$lessons = $mydb->loadResultList();

ensure_calls_table();
$mydb->setQuery("SELECT * FROM calls WHERE class_id = '{$classId}' ORDER BY created_at DESC");
$classroomCalls = $mydb->loadResultList();
?>

<style>
  .lessons-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 25px 30px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
  }
  
  .lessons-header h1 {
    margin: 0 0 10px 0;
    font-size: 28px;
    font-weight: 700;
  }
  
  .lessons-header .breadcrumb {
    background: rgba(255, 255, 255, 0.1);
    margin: 0;
    padding: 8px 15px;
    border-radius: 6px;
  }
  
  .lessons-header .breadcrumb li a {
    color: rgba(255, 255, 255, 0.9);
  }
  
  .lessons-header .breadcrumb li.active {
    color: white;
  }
  
  .classroom-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
  }
  
  .classroom-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
  }
  
  .classroom-details h3 {
    margin: 0 0 8px 0;
    font-size: 22px;
    color: #2c3e50;
    font-weight: 700;
  }
  
  .classroom-details p {
    margin: 0;
    color: #6c757d;
    font-size: 14px;
  }
  
  .classroom-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: white;
  }
  
  .action-bar {
    display: flex;
    gap: 15px;
    margin-bottom: 25px;
  }
  
  .btn-add {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 12px 25px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s;
  }
  
  .btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
  }
  
  .btn-back {
    background: #6c757d;
    border: none;
    padding: 12px 25px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s;
  }
  
  .btn-back:hover {
    background: #5a6268;
  }
  
  .lessons-table {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
  }
  
  .lessons-table .table {
    margin: 0;
  }
  
  .lessons-table thead th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 15px;
    border: none;
  }
  
  .lessons-table tbody tr {
    transition: background-color 0.3s;
  }
  
  .lessons-table tbody tr:hover {
    background-color: #f8f9fa;
  }
  
  .lessons-table tbody td {
    padding: 15px;
    vertical-align: middle;
    border-bottom: 1px solid #e9ecef;
  }
  
  .lessons-table tbody tr:last-child td {
    border-bottom: none;
  }
  
  .type-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
  }
  
  .type-badge.video {
    background: #e3f2fd;
    color: #1976d2;
  }
  
  .type-badge.pdf {
    background: #e8f5e9;
    color: #388e3c;
  }
  
  .code-badge {
    background: #fff3e0;
    color: #f57c00;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
  }
  
  .empty-state {
    text-align: center;
    padding: 60px 20px;
  }
  
  .empty-state i {
    font-size: 48px;
    color: #6c757d;
    margin-bottom: 20px;
  }
  
  .empty-state h4 {
    color: #2c3e50;
    margin-bottom: 10px;
  }
  
  .empty-state p {
    color: #6c757d;
    margin: 0;
  }
</style>

<div class="lessons-header">
  <h1><i class="fa fa-book" style="margin-right: 15px;"></i> Lessons for <?php echo htmlspecialchars($class->ClassName); ?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li><a href="route.php">Classrooms</a></li>
    <li><a href="lessons.php?id=<?php echo $classId; ?>"><?php echo htmlspecialchars($class->ClassName); ?></a></li>
    <li class="active">Lessons</li>
  </ol>
</div>

<div class="classroom-card">
  <div class="classroom-info">
    <div class="classroom-details">
      <h3><?php echo htmlspecialchars($class->ClassName); ?></h3>
      <p><strong>Class Code:</strong> <span class="code-badge"><?php echo htmlspecialchars($class->ClassCode); ?></span></p>
      <p><?php echo htmlspecialchars($class->Description); ?></p>
    </div>
    <div class="classroom-icon">
      <i class="fa fa-graduation-cap"></i>
    </div>
  </div>

  <div class="action-bar" style="display: flex; gap: 10px; align-items: center; margin-bottom: 20px;">
    <a href="route.php?view=add_lesson&class_id=<?php echo $classId; ?>" class="btn btn-add"><i class="fa fa-plus-circle" style="margin-right: 8px;"></i> Add Lesson</a>
    <button onclick="openClassCallModal()" class="btn btn-info" style="font-weight: 600; padding: 10px 20px; border-radius: 8px; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; height: 42px; border: none; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; box-shadow: 0 4px 6px rgba(50, 50, 93, 0.11); cursor: pointer;"><i class="fa fa-video-camera" style="margin-right: 8px;"></i> Create Subject Call</button>
    <a href="route.php" class="btn btn-back" style="margin-left: auto;"><i class="fa fa-arrow-left" style="margin-right: 8px;"></i> Back to Classrooms</a>
  </div>

  <div class="lessons-table">
    <table class="table">
      <thead>
        <tr>
          <th width="5%">#</th>
          <th>Chapter</th>
          <th>Title</th>
          <th>Type</th>
          <th width="25%">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lessons as $index => $lesson) : ?>
          <tr>
            <td align="center" style="font-weight: 600; color: #6c757d;"><?php echo $index + 1; ?></td>
            <td style="color: #495057;"><?php echo htmlspecialchars($lesson->LessonChapter); ?></td>
            <td style="font-weight: 600; color: #2c3e50;"><?php echo htmlspecialchars($lesson->LessonTitle); ?></td>
            <td>
              <?php if ($lesson->Category == 'Video') : ?>
                <span class="type-badge video"><i class="fa fa-play-circle" style="margin-right: 5px;"></i> Video</span>
              <?php else : ?>
                <span class="type-badge pdf"><i class="fa fa-file-pdf" style="margin-right: 5px;"></i> PDF</span>
              <?php endif; ?>
            </td>
            <td align="center">
              <a href="../lesson/index.php?view=edit&id=<?php echo $lesson->LessonID; ?>" class="btn btn-primary btn-sm" style="padding: 6px 12px; border-radius: 6px;"><i class="fa fa-edit"></i> Edit</a>
              <button onclick="openMeetingModal(<?php echo $lesson->LessonID; ?>, '<?php echo htmlspecialchars($lesson->LessonTitle); ?>', '<?php echo !empty($lesson->MeetingLink) ? htmlspecialchars($lesson->MeetingLink) : ''; ?>')" class="btn btn-info btn-sm" style="padding: 6px 12px; border-radius: 6px;"><i class="fa fa-video-camera"></i> Video Call</button>
              <a href="../lesson/controller.php?action=delete&id=<?php echo $lesson->LessonID; ?>" class="btn btn-danger btn-sm" style="padding: 6px 12px; border-radius: 6px;" onclick="return confirm('Are you sure you want to delete this lesson?');"><i class="fa fa-trash"></i> Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="classroom-card" style="margin-top: 30px;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #e9ecef;">
    <h3 style="margin: 0; font-size: 20px; font-weight: 700; color: #2c3e50;"><i class="fa fa-video-camera" style="margin-right: 10px; color: #10b981;"></i> Subject-wide Live Call Sessions</h3>
    <button onclick="openClassCallModal()" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Create Subject Call</button>
  </div>
  
  <div class="lessons-table">
    <table class="table">
      <thead>
        <tr>
          <th>Meeting Title</th>
          <th>Meeting Link</th>
          <th>Scheduled Time</th>
          <th>Date Created</th>
          <th width="15%" style="text-align: center;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($classroomCalls) > 0) : ?>
          <?php foreach ($classroomCalls as $call) : ?>
            <tr>
              <td style="font-weight: 600; color: #2c3e50;"><?php echo htmlspecialchars($call->title); ?></td>
              <td><a href="<?php echo htmlspecialchars($call->description); ?>" target="_blank" style="color: #667eea; word-break: break-all; font-weight: 500;"><?php echo htmlspecialchars($call->description); ?></a></td>
              <td>
                <?php if (!empty($call->scheduled_at)) : ?>
                  <span class="type-badge pdf"><i class="fa fa-calendar"></i> <?php echo date('M d, Y h:i A', strtotime($call->scheduled_at)); ?></span>
                <?php else : ?>
                  <span class="type-badge video"><i class="fa fa-flash"></i> Instant Call</span>
                <?php endif; ?>
              </td>
              <td><?php echo date('M d, Y h:i A', strtotime($call->created_at)); ?></td>
              <td align="center">
                <a href="delete_classroom_call.php?call_id=<?php echo $call->id; ?>&class_id=<?php echo $classId; ?>" class="btn btn-danger btn-sm" style="padding: 6px 12px; border-radius: 6px;" onclick="return confirm('Are you sure you want to remove this meeting session?');"><i class="fa fa-trash"></i> Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="5" align="center" style="color: #94a3b8; padding: 30px;">
              <i class="fa fa-video-camera" style="font-size: 32px; margin-bottom: 10px; display: block; color: #cbd5e1;"></i>
              No subject-wide live call sessions created yet.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>


<!-- Video Call Modal -->
<div id="meetingModal" class="modal" style="display: none;">
  <div class="modal-dialog" style="margin: 50px auto;">
    <div class="modal-content" style="border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.3);">
      <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 12px 12px 0 0;">
        <h4 style="margin: 0; font-weight: 700;"><i class="fa fa-video-camera" style="margin-right: 10px;"></i> Video Call Setup</h4>
        <button type="button" onclick="closeMeetingModal()" style="background: none; border: none; color: white; font-size: 20px; cursor: pointer; float: right;">&times;</button>
      </div>
      <div class="modal-body" style="padding: 25px;">
        <form id="meetingForm" action="save_meeting_link.php?id=<?php echo $classId; ?>" method="POST">
          <input type="hidden" id="lessonId" name="lesson_id">
          <div class="form-group" style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: #2c3e50; margin-bottom: 8px; display: block;">Lesson Title</label>
            <input type="text" id="lessonTitle" class="form-control" readonly style="background: #f8f9fa; border: 1px solid #e9ecef; padding: 10px 15px; border-radius: 6px;">
          </div>
          <div class="form-group" style="margin-bottom: 20px;">
            <label for="meetingLink" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px; display: block;">Meeting Link (Zoom, Google Meet, etc.)</label>
            <input type="url" id="meetingLink" name="meeting_link" class="form-control" placeholder="https://meet.google.com/xxx-xxxx-xxx" style="border: 2px solid #dee2e6; padding: 10px 15px; border-radius: 6px;">
            <small class="text-muted" style="margin-top: 5px; display: block;">Enter the video conferencing link for this lesson</small>
          </div>
          <div class="form-group">
            <label for="meetingTime" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px; display: block;">Meeting Time (Optional)</label>
            <input type="datetime-local" id="meetingTime" name="meeting_time" class="form-control" style="border: 2px solid #dee2e6; padding: 10px 15px; border-radius: 6px;">
          </div>
          <div style="margin-top: 25px; text-align: right;">
            <button type="button" onclick="closeMeetingModal()" class="btn btn-default" style="padding: 10px 20px; border-radius: 6px; margin-right: 10px;">Cancel</button>
            <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 10px 20px; border-radius: 6px; font-weight: 600;"><i class="fa fa-save" style="margin-right: 8px;"></i> Save Meeting</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Classroom Call Modal -->
<div id="classCallModal" class="modal" style="display: none;">
  <div class="modal-dialog" style="margin: 50px auto;">
    <div class="modal-content" style="border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.3);">
      <div class="modal-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 20px; border-radius: 12px 12px 0 0;">
        <h4 style="margin: 0; font-weight: 700; color: white;"><i class="fa fa-video-camera" style="margin-right: 10px;"></i> Create Classroom Video Call</h4>
        <button type="button" onclick="closeClassCallModal()" style="background: none; border: none; color: white; font-size: 20px; cursor: pointer; float: right;">&times;</button>
      </div>
      <div class="modal-body" style="padding: 25px;">
        <form id="classCallForm" action="save_classroom_call.php" method="POST">
          <input type="hidden" name="class_id" value="<?php echo $classId; ?>">
          <div class="form-group" style="margin-bottom: 20px;">
            <label for="callTitle" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px; display: block;">Meeting Title</label>
            <input type="text" id="callTitle" name="title" class="form-control" placeholder="e.g. Weekly Live Q&A" required style="border: 2px solid #dee2e6; padding: 10px 15px; border-radius: 6px;">
          </div>
          <div class="form-group" style="margin-bottom: 20px;">
            <label for="callLink" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px; display: block;">Meeting Link (Zoom, Google Meet, etc.)</label>
            <input type="url" id="callLink" name="meeting_link" class="form-control" placeholder="https://meet.google.com/xxx-xxxx-xxx" required style="border: 2px solid #dee2e6; padding: 10px 15px; border-radius: 6px;">
          </div>
          <div class="form-group" style="margin-bottom: 25px;">
            <label for="callTime" style="font-weight: 600; color: #2c3e50; margin-bottom: 8px; display: block;">Meeting Time (Optional)</label>
            <input type="datetime-local" id="callTime" name="meeting_time" class="form-control" style="border: 2px solid #dee2e6; padding: 10px 15px; border-radius: 6px;">
          </div>
          <div style="text-align: right;">
            <button type="button" class="btn btn-default" onclick="closeClassCallModal()" style="padding: 10px 20px; border-radius: 6px; margin-right: 10px;">Cancel</button>
            <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none; padding: 10px 25px; border-radius: 6px; font-weight: 600; box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);"><i class="fa fa-save" style="margin-right: 8px;"></i> Save Call</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
  .modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9999;
  }
  
  .modal-dialog {
    max-width: 500px;
    width: 90%;
  }
  
  .modal-content {
    background: white;
  }
</style>

<script>
function openMeetingModal(lessonId, lessonTitle, existingLink) {
  document.getElementById('lessonId').value = lessonId;
  document.getElementById('lessonTitle').value = lessonTitle;
  document.getElementById('meetingLink').value = existingLink || '';
  document.getElementById('meetingModal').style.display = 'block';
}

function closeMeetingModal() {
  document.getElementById('meetingModal').style.display = 'none';
}

function openClassCallModal() {
  document.getElementById('classCallModal').style.display = 'block';
}

function closeClassCallModal() {
  document.getElementById('classCallModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
  const modal = document.getElementById('meetingModal');
  const classModal = document.getElementById('classCallModal');
  if (event.target == modal) {
    closeMeetingModal();
  }
  if (event.target == classModal) {
    closeClassCallModal();
  }
}
</script>

<?php if (count($lessons) == 0) : ?>
<div class="classroom-card">
  <div class="empty-state">
    <i class="fa fa-book"></i>
    <h4>No Lessons Posted Yet</h4>
    <p>Start by adding your first lesson to this classroom.</p>
    <a href="add_lesson.php?class_id=<?php echo $classId; ?>" class="btn btn-add" style="margin-top: 15px;"><i class="fa fa-plus-circle" style="margin-right: 8px;"></i> Add Your First Lesson</a>
  </div>
</div>
<?php endif; ?>
